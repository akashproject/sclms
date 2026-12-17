<?php

use App\Models\Center;
use App\Models\Institute;
use App\Models\Student;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->instituteA = Institute::create([
        'name' => 'ICA Edu Skills',
        'subdomain' => 'icaeduskillls',
        'is_active' => true,
    ]);

    $this->instituteB = Institute::create([
        'name' => 'Apex Academy',
        'subdomain' => 'apex-academy',
        'is_active' => true,
    ]);

    $this->inactiveInstitute = Institute::create([
        'name' => 'Suspended Institute',
        'subdomain' => 'suspended-inst',
        'is_active' => false,
    ]);

    Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'institute-admin', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'trainer', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web', 'institute_id' => null]);

    $this->superAdmin = User::factory()->create([
        'name' => 'Global Super Admin',
        'mobile' => '9000000001',
        'institute_id' => null,
        'status' => '1',
    ]);
    $this->superAdmin->assignRole('super-admin');

    $this->adminUser = User::factory()->create([
        'name' => 'Global Admin',
        'mobile' => '9000000002',
        'institute_id' => null,
        'status' => '1',
    ]);
    $this->adminUser->assignRole('admin');

    $this->regularUser = User::factory()->create([
        'name' => 'Main Site User',
        'mobile' => '9000000003',
        'institute_id' => null,
        'status' => '1',
    ]);
    $this->regularUser->assignRole('user');

    $this->instituteAAdmin = User::factory()->create([
        'name' => 'ICA Owner',
        'mobile' => '9830010001',
        'institute_id' => $this->instituteA->id,
        'status' => '1',
    ]);
    setPermissionsTeamId($this->instituteA->id);
    $this->instituteAAdmin->assignRole('institute-admin');
    setPermissionsTeamId(null);

    $this->instituteBStudent = User::factory()->create([
        'name' => 'Apex Student',
        'mobile' => '9830020001',
        'institute_id' => $this->instituteB->id,
        'status' => '1',
    ]);
    setPermissionsTeamId($this->instituteB->id);
    $this->instituteBStudent->assignRole('student');
    setPermissionsTeamId(null);
});

test('subdomain login page shows institute branding and allows OTP send and login for user belonging to that institute', function () {
    $this->get('http://icaeduskillls.sclms.local/login')
        ->assertSuccessful()
        ->assertSee('ICA Edu Skills');

    $sendResponse = $this->from('http://icaeduskillls.sclms.local/login')
        ->post('http://icaeduskillls.sclms.local/login/otp/send', [
            'mobile' => '9830010001',
        ]);

    $sendResponse->assertRedirect('http://icaeduskillls.sclms.local/login')
        ->assertSessionHas('otp_code')
        ->assertSessionHas('otp_mobile', '9830010001')
        ->assertSessionHas('otp_institute_id', $this->instituteA->id);

    $otp = session('otp_code');

    $verifyResponse = $this->post('http://icaeduskillls.sclms.local/login/otp/verify', [
        'mobile' => '9830010001',
        'otp' => $otp,
    ]);

    $this->assertAuthenticatedAs($this->instituteAAdmin);
    $verifyResponse->assertRedirect(route('institute-dashboard', ['institute' => 'icaeduskillls']));
});

test('trainer and student belonging to the institute can send OTP and login via respective subdomain', function () {
    $center = Center::create([
        'institute_id' => $this->instituteA->id,
        'name' => 'Salt Lake Center',
        'slug' => 'salt-lake-center',
        'code' => 'CTR-01',
        'status' => 'active',
    ]);

    $trainer = Trainer::factory()->withLogin()->create([
        'institute_id' => $this->instituteA->id,
        'center_id' => $center->id,
        'name' => 'Trainer One',
        'mobile' => '9830010002',
    ]);
    $trainer->user->update([
        'mobile' => '9830010002',
        'institute_id' => $this->instituteA->id,
    ]);
    setPermissionsTeamId($this->instituteA->id);
    $trainer->user->assignRole('trainer');
    setPermissionsTeamId(null);

    $jsonSend = $this->postJson('http://icaeduskillls.sclms.local/login/otp/send', [
        'mobile' => '9830010002',
    ]);

    $jsonSend->assertOk()
        ->assertJsonPath('success', true);

    $otp = $jsonSend->json('otp');

    $this->postJson('http://icaeduskillls.sclms.local/login/otp/verify', [
        'mobile' => '9830010002',
        'otp' => $otp,
    ])
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('redirect', route('institute-dashboard', ['institute' => 'icaeduskillls']));

    $this->assertAuthenticatedAs($trainer->user);
    $this->post(route('logout'));

    // Student belonging to institute A
    $studentUser = User::factory()->create([
        'name' => 'Student One',
        'mobile' => '9830010003',
        'institute_id' => $this->instituteA->id,
        'status' => '1',
    ]);
    setPermissionsTeamId($this->instituteA->id);
    $studentUser->assignRole('student');
    setPermissionsTeamId(null);

    Student::create([
        'institute_id' => $this->instituteA->id,
        'user_id' => $studentUser->id,
        'code' => 'STU-A-01',
        'first_name' => 'Student',
        'last_name' => 'One',
        'email' => 'student.a@ica.edu',
        'phone' => '9830010003',
        'status' => 'active',
    ]);

    $this->post('http://icaeduskillls.sclms.local/login', ['mobile' => '9830010003'])
        ->assertSessionHas('otp_code');

    $this->post('http://icaeduskillls.sclms.local/login/otp/verify', [
        'mobile' => '9830010003',
        'otp' => session('otp_code'),
    ])->assertRedirect(route('institute-dashboard', ['institute' => 'icaeduskillls']));

    $this->assertAuthenticatedAs($studentUser);
});

test('subdomain OTP send and login display user not found for users of another institute', function () {
    $response = $this->from('http://icaeduskillls.sclms.local/login')
        ->followingRedirects()
        ->post('http://icaeduskillls.sclms.local/login/otp/send', [
            'mobile' => '9830020001',
        ]);

    $response->assertSuccessful()
        ->assertSee('User not found. Please check your mobile number or sign up.');

    expect(session('otp_code'))->toBeNull();
    $this->assertGuest();

    // JSON / AJAX send returns 404 User not found
    $this->postJson('http://icaeduskillls.sclms.local/login/otp/send', [
        'mobile' => '9830020001',
    ])
        ->assertStatus(404)
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'User not found. Please check your mobile number or sign up.');

    // Direct verifyOtp attempt (even with master OTP) is denied as User not found
    $this->post('http://icaeduskillls.sclms.local/login/otp/verify', [
        'mobile' => '9830020001',
        'otp' => '123456',
    ])->assertSessionHasErrors([
        'mobile' => 'User not found. Please check your mobile number or sign up.',
    ]);

    $this->assertGuest();

    $this->postJson('http://icaeduskillls.sclms.local/login/otp/verify', [
        'mobile' => '9830020001',
        'otp' => '123456',
    ])
        ->assertStatus(404)
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'User not found. Please check your mobile number or sign up.');

    $this->assertGuest();
});

test('super-admin, admin, and unassigned users receive user not found on institute subdomains but can log in on main domain', function (string $mobile) {
    $this->from('http://icaeduskillls.sclms.local/login')
        ->post('http://icaeduskillls.sclms.local/login/otp/send', ['mobile' => $mobile])
        ->assertRedirect('http://icaeduskillls.sclms.local/login')
        ->assertSessionHasErrors(['mobile' => 'User not found. Please check your mobile number or sign up.'])
        ->assertSessionMissing('otp_code');

    $this->post('http://icaeduskillls.sclms.local/login/otp/verify', [
        'mobile' => $mobile,
        'otp' => '123456',
    ])->assertSessionHasErrors(['mobile' => 'User not found. Please check your mobile number or sign up.']);

    $this->assertGuest();

    // Main domain login still works normally
    $this->post('http://sclms.local/login/otp/send', ['mobile' => $mobile])
        ->assertSessionHas('otp_code');

    expect(session('otp_institute_id'))->toBeNull();

    $this->post('http://sclms.local/login/otp/verify', [
        'mobile' => $mobile,
        'otp' => session('otp_code'),
    ]);

    $this->assertAuthenticated();
})->with([
    'super-admin' => ['9000000001'],
    'admin' => ['9000000002'],
    'regular user' => ['9000000003'],
]);

test('inactive or nonexistent institute subdomain displays user not found and blocks OTP and login', function () {
    $suspendedUser = User::factory()->create([
        'name' => 'Suspended User',
        'mobile' => '9830030001',
        'institute_id' => $this->inactiveInstitute->id,
        'status' => '1',
    ]);

    foreach (['http://unknown-inst.sclms.local', 'http://suspended-inst.sclms.local'] as $host) {
        $this->from($host.'/login')
            ->post($host.'/login/otp/send', ['mobile' => $suspendedUser->mobile])
            ->assertRedirect($host.'/login')
            ->assertSessionHasErrors(['mobile' => 'User not found. Please check your mobile number or sign up.'])
            ->assertSessionMissing('otp_code');

        $this->post($host.'/login/otp/verify', [
            'mobile' => $suspendedUser->mobile,
            'otp' => '123456',
        ])->assertSessionHasErrors(['mobile' => 'User not found. Please check your mobile number or sign up.']);

        $this->assertGuest();
    }
});

test('otp requested on main domain cannot be used to verify session OTP on an institute subdomain', function () {
    $this->post('http://sclms.local/login/otp/send', [
        'mobile' => '9830010001',
    ])->assertSessionHas('otp_code');

    $mainDomainOtp = session('otp_code');
    if ($mainDomainOtp === '123456') {
        session(['otp_code' => '654321']);
        $mainDomainOtp = '654321';
    }

    $this->from('http://icaeduskillls.sclms.local/login')
        ->post('http://icaeduskillls.sclms.local/login/otp/verify', [
            'mobile' => '9830010001',
            'otp' => $mainDomainOtp,
        ])
        ->assertRedirect('http://icaeduskillls.sclms.local/login')
        ->assertSessionHasErrors(['otp' => 'Invalid or expired OTP code. Please try again.']);

    $this->assertGuest();
});
