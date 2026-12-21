<?php

use App\Http\Responses\LoginResponse;
use App\Models\Institute;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->institute = Institute::create([
        'name' => 'ICA Edu Skills',
        'subdomain' => 'icaeduskillls',
    ]);

    $this->otherInstitute = Institute::create([
        'name' => 'Other Institute',
        'subdomain' => 'other-inst',
    ]);

    Role::firstOrCreate(['name' => 'super-admin']);
    Role::firstOrCreate(['name' => 'institute-admin']);

    $this->instituteAdmin = User::factory()->create([
        'institute_id' => $this->institute->id,
    ]);
    $this->instituteAdmin->assignRole('institute-admin');
});

test('creating a student assigns the Student role and redirects list cleanly', function () {
    $response = $this->actingAs($this->instituteAdmin)
        ->post('http://icaeduskillls.sclms.local/create-student', [
            'first_name' => 'Rahul',
            'last_name' => 'Sharma',
            'email' => 'rahul.sharma@example.com',
            'mobile' => '9876501234',
            'roll_number' => 'STU-101',
            'password' => 'StudentPass123!',
            'password_confirmation' => 'StudentPass123!',
            'status' => '1',
        ]);

    $response->assertRedirect(route('institute-students', ['institute' => 'icaeduskillls']));

    $student = Student::with('user')->where('code', 'STU-101')->first();
    expect($student)->not->toBeNull()
        ->and($student->institute_id)->toBe($this->institute->id)
        ->and($student->first_name)->toBe('Rahul')
        ->and($student->last_name)->toBe('Sharma')
        ->and($student->status)->toBe('active')
        ->and($student->user)->not->toBeNull()
        ->and($student->user->institute_id)->toBe($this->institute->id)
        ->and($student->user->isStudent())->toBeTrue();

    // Institute admin can render students listing with newly created student
    $this->actingAs($this->instituteAdmin)
        ->get('http://icaeduskillls.sclms.local/students')
        ->assertSuccessful()
        ->assertSee('Rahul Sharma')
        ->assertSee('STU-101');
});

test('student logs in via otp and redirects to their institute student portal index url', function (string $roleName, bool $teamScoped) {
    $role = Role::firstOrCreate([
        'name' => $roleName,
        'guard_name' => 'web',
        'institute_id' => null,
    ]);

    $studentUser = User::factory()->create([
        'name' => 'Ankita Roy',
        'mobile' => '9876511122',
        'institute_id' => $this->institute->id,
        'status' => '1',
    ]);

    setPermissionsTeamId($teamScoped ? $this->institute->id : null);
    $studentUser->assignRole($role);
    setPermissionsTeamId(null);

    // Send OTP on main domain login
    $this->post(route('login.otp.send'), ['mobile' => '9876511122'])
        ->assertSessionHas('otp_code');

    $otp = session('otp_code');

    // Verify OTP redirects straight to http://{subdomain}.sclms.local/ (same institute URL)
    $verifyResponse = $this->post(route('login.otp.verify'), [
        'mobile' => '9876511122',
        'otp' => $otp,
    ]);

    $this->assertAuthenticatedAs($studentUser);
    $verifyResponse->assertRedirect(route('institute-dashboard', ['institute' => 'icaeduskillls']));

    // Visiting /login while authenticated also redirects to same institute URL
    $this->get(route('login'))
        ->assertRedirect(route('institute-dashboard', ['institute' => 'icaeduskillls']));

    // Accessing http://{subdomain}.sclms.local/ renders Student Portal directly on root URL
    $this->get('http://icaeduskillls.sclms.local/')
        ->assertSuccessful()
        ->assertViewIs('student.index');

    // Legacy /student alias redirects to root institute URL
    $this->get('http://icaeduskillls.sclms.local/student')
        ->assertRedirect(route('institute-dashboard', ['institute' => 'icaeduskillls']));
})->with([
    'Student titlecase team-scoped role' => ['Student', true],
    'student lowercase global role' => ['student', false],
]);

test('fortify LoginResponse redirects student user to respective institute student portal url', function () {
    $role = Role::firstOrCreate([
        'name' => 'Student',
        'guard_name' => 'web',
        'institute_id' => null,
    ]);

    $studentUser = User::factory()->create([
        'institute_id' => $this->institute->id,
        'status' => '1',
    ]);

    setPermissionsTeamId($this->institute->id);
    $studentUser->assignRole($role);
    setPermissionsTeamId(null);

    Auth::login($studentUser);

    $response = app(LoginResponse::class)->toResponse(Request::create('/login', 'POST'));

    expect($response->getTargetUrl())->toBe(route('institute-dashboard', ['institute' => 'icaeduskillls']));
});

test('students are blocked from institute-admin CRUD routes and cross-institute student portals', function (string $forbiddenPath) {
    $role = Role::firstOrCreate([
        'name' => 'Student',
        'guard_name' => 'web',
        'institute_id' => null,
    ]);

    $studentUser = User::factory()->create([
        'institute_id' => $this->institute->id,
        'status' => '1',
    ]);

    setPermissionsTeamId($this->institute->id);
    $studentUser->assignRole($role);
    setPermissionsTeamId(null);

    // Same-institute admin routes are forbidden for students
    $this->actingAs($studentUser)
        ->get("http://icaeduskillls.sclms.local{$forbiddenPath}")
        ->assertForbidden()
        ->assertSee('Invalid access.');
})->with([
    'institute admin prefix root' => ['/institute'],
    'institute admin prefix centers' => ['/institute/centers'],
    'institute admin prefix courses' => ['/institute/courses'],
    'centers index' => ['/centers'],
    'add course' => ['/add-course'],
    'modules index' => ['/modules'],
    'students index' => ['/students'],
    'trainers index' => ['/trainers'],
]);

test('student cannot access another institute student portal url and non-students cannot enter student portal', function () {
    $role = Role::firstOrCreate([
        'name' => 'Student',
        'guard_name' => 'web',
        'institute_id' => null,
    ]);

    $studentUser = User::factory()->create([
        'institute_id' => $this->institute->id,
        'status' => '1',
    ]);

    setPermissionsTeamId($this->institute->id);
    $studentUser->assignRole($role);
    setPermissionsTeamId(null);

    // Cross-institute student access rejected on root and /student
    $this->actingAs($studentUser)
        ->get('http://other-inst.sclms.local/')
        ->assertForbidden()
        ->assertSee('Invalid access.');

    $this->actingAs($studentUser)
        ->get('http://other-inst.sclms.local/student')
        ->assertForbidden()
        ->assertSee('Invalid access.');

    // Institute admin without Student role rejected on /student portal
    $this->actingAs($this->instituteAdmin)
        ->get('http://icaeduskillls.sclms.local/student')
        ->assertForbidden()
        ->assertSee('Invalid access.');
});
