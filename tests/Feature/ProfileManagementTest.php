<?php

use App\Models\Center;
use App\Models\Institute;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->institute = Institute::create([
        'name' => 'ICA Edu Skills',
        'subdomain' => 'icaeduskillls',
        'is_active' => true,
    ]);

    $this->otherInstitute = Institute::create([
        'name' => 'Other Institute',
        'subdomain' => 'other-inst',
        'is_active' => true,
    ]);

    Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'institute-admin', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'trainer', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web', 'institute_id' => null]);

    $this->superAdmin = User::factory()->create([
        'name' => 'Super User',
        'email' => 'super@example.com',
        'mobile' => '9000000001',
        'institute_id' => null,
        'password' => Hash::make('OldPassword123!'),
    ]);
    $this->superAdmin->assignRole('super-admin');

    $this->instituteAdmin = User::factory()->create([
        'name' => 'Institute Owner',
        'email' => 'owner@ica.edu',
        'mobile' => '9000000002',
        'institute_id' => $this->institute->id,
        'password' => Hash::make('OwnerPass123!'),
    ]);
    setPermissionsTeamId($this->institute->id);
    $this->instituteAdmin->assignRole('institute-admin');
    setPermissionsTeamId(null);
});

test('guests are redirected to login when accessing profile routes', function () {
    $this->get(route('my-profile'))->assertRedirect(route('login'));

    $this->get('http://icaeduskillls.sclms.local/profile')
        ->assertRedirect();
});

test('administrator navbar links My Profile to my-profile and super admin can update info photo and password', function () {
    Storage::fake('public');

    // Administrator dashboard navbar links My Profile and Settings
    $this->actingAs($this->superAdmin)
        ->get(route('admin-dashboard'))
        ->assertSuccessful()
        ->assertSee(route('my-profile'), false)
        ->assertSee('My Profile')
        ->assertSee(route('admin-settings'), false);

    // Super-admin views /my-profile
    $this->actingAs($this->superAdmin)
        ->get(route('my-profile'))
        ->assertSuccessful()
        ->assertSee('My Profile')
        ->assertSee('Personal Information')
        ->assertSee('Change Password')
        ->assertSee('User Role')
        ->assertSee('value="Super Admin" readonly disabled', false)
        ->assertSee('Super User');

    $firstPhoto = UploadedFile::fake()->image('first-avatar.jpg', 120, 120);

    // Update name, email, mobile, and avatar photo
    $this->actingAs($this->superAdmin)
        ->put(route('my-profile.update'), [
            'name' => 'Updated Super Admin',
            'email' => 'updated.super@example.com',
            'mobile' => '9988776655',
            'featured_image' => $firstPhoto,
        ])
        ->assertRedirect(route('my-profile'))
        ->assertSessionHas('success');

    $this->superAdmin->refresh();
    expect($this->superAdmin->name)->toBe('Updated Super Admin')
        ->and($this->superAdmin->email)->toBe('updated.super@example.com')
        ->and($this->superAdmin->mobile)->toBe('9988776655')
        ->and($this->superAdmin->email_verified_at)->toBeNull()
        ->and($this->superAdmin->featured_image)->toStartWith('/storage/profiles/');

    $firstStoredRelative = substr((string) $this->superAdmin->featured_image, 9);
    Storage::disk('public')->assertExists($firstStoredRelative);

    // Replace photo removes previous file on public disk
    $secondPhoto = UploadedFile::fake()->image('second-avatar.png', 120, 120);

    $this->actingAs($this->superAdmin)
        ->put(route('my-profile.update'), [
            'name' => 'Updated Super Admin',
            'email' => 'updated.super@example.com',
            'mobile' => '9988776655',
            'featured_image' => $secondPhoto,
        ])
        ->assertRedirect(route('my-profile'));

    $this->superAdmin->refresh();
    $secondStoredRelative = substr((string) $this->superAdmin->featured_image, 9);
    Storage::disk('public')->assertMissing($firstStoredRelative);
    Storage::disk('public')->assertExists($secondStoredRelative);

    // Wrong current password is rejected
    $this->actingAs($this->superAdmin)
        ->put(route('my-profile.password'), [
            'current_password' => 'WrongPassword1!',
            'password' => 'NewSecret123!',
            'password_confirmation' => 'NewSecret123!',
        ])
        ->assertSessionHasErrors('current_password');

    // Valid password change updates hash
    $this->actingAs($this->superAdmin)
        ->put(route('my-profile.password'), [
            'current_password' => 'OldPassword123!',
            'password' => 'NewSecret123!',
            'password_confirmation' => 'NewSecret123!',
        ])
        ->assertRedirect(route('my-profile'))
        ->assertSessionHas('success');

    $this->superAdmin->refresh();
    expect(Hash::check('NewSecret123!', (string) $this->superAdmin->password))->toBeTrue();
});

test('institute dashboard navbar links My Profile to subdomain profile route and institute admin updates profile', function () {
    $expectedSubdomainProfileUrl = route('institute-profile', ['institute' => 'icaeduskillls']);

    $this->actingAs($this->instituteAdmin)
        ->get('http://icaeduskillls.sclms.local/')
        ->assertSuccessful()
        ->assertSee($expectedSubdomainProfileUrl, false)
        ->assertSee('My Profile');

    $this->actingAs($this->instituteAdmin)
        ->get('http://icaeduskillls.sclms.local/profile')
        ->assertSuccessful()
        ->assertSee('Institute Owner')
        ->assertSee('ICA Edu Skills')
        ->assertSee('value="Institute Admin" readonly disabled', false);

    $this->actingAs($this->instituteAdmin)
        ->put('http://icaeduskillls.sclms.local/profile', [
            'name' => 'Updated Institute Owner',
            'email' => 'owner.updated@ica.edu',
            'mobile' => '9112233445',
        ])
        ->assertRedirect('http://icaeduskillls.sclms.local/profile')
        ->assertSessionHas('success');

    $this->instituteAdmin->refresh();
    expect($this->instituteAdmin->name)->toBe('Updated Institute Owner')
        ->and($this->instituteAdmin->email)->toBe('owner.updated@ica.edu')
        ->and($this->instituteAdmin->mobile)->toBe('9112233445');

    // Cross-institute access on another subdomain is denied
    $this->actingAs($this->instituteAdmin)
        ->get('http://other-inst.sclms.local/profile')
        ->assertForbidden();
});

test('trainer manages own profile on institute subdomain and syncs linked trainer details', function () {
    Storage::fake('public');

    $center = Center::create([
        'institute_id' => $this->institute->id,
        'name' => 'Salt Lake Center',
        'slug' => 'salt-lake-center',
        'code' => 'CTR-01',
        'status' => 'active',
    ]);

    $trainer = Trainer::factory()->withLogin()->create([
        'institute_id' => $this->institute->id,
        'center_id' => $center->id,
        'name' => 'Arjun Sen',
        'email' => 'arjun.trainer@ica.edu',
        'mobile' => '9830012345',
        'designation' => 'Faculty',
        'specialization' => 'Tally Prime',
    ]);

    $trainerUser = $trainer->user;
    $trainerUser->update([
        'name' => 'Arjun Sen',
        'email' => 'arjun.trainer@ica.edu',
        'mobile' => '9830012345',
        'institute_id' => $this->institute->id,
    ]);
    setPermissionsTeamId($this->institute->id);
    $trainerUser->assignRole('trainer');
    setPermissionsTeamId(null);

    $this->actingAs($trainerUser)
        ->get('http://icaeduskillls.sclms.local/profile')
        ->assertSuccessful()
        ->assertSee('Specialization')
        ->assertSee('Qualification')
        ->assertSee('Experience')
        ->assertSee('Tally Prime')
        ->assertSee('value="Trainer" readonly disabled', false);

    $trainerPhoto = UploadedFile::fake()->image('trainer.jpg', 120, 120);

    $this->actingAs($trainerUser)
        ->put('http://icaeduskillls.sclms.local/profile', [
            'name' => 'Arjun Sen Senior',
            'email' => 'arjun.senior@ica.edu',
            'mobile' => '9830099999',
            'role' => 'super-admin',
            'featured_image' => $trainerPhoto,
            'designation' => 'Lead Trainer',
            'specialization' => 'SAP FICO & GST',
            'qualification' => 'M.Com, CA Inter',
            'experience' => '9 Years',
            'bio' => 'Specialized in accounting and taxation courses.',
            'address' => '12 Sector V, Salt Lake',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'pincode' => '700091',
        ])
        ->assertRedirect('http://icaeduskillls.sclms.local/profile')
        ->assertSessionHas('success');

    $trainerUser->refresh();
    $trainer->refresh();

    expect($trainerUser->isSuperAdminOrAdmin())->toBeFalse()
        ->and($trainerUser->assignedRoleLabels())->toBe(['Trainer']);

    expect($trainerUser->name)->toBe('Arjun Sen Senior')
        ->and($trainerUser->email)->toBe('arjun.senior@ica.edu')
        ->and($trainerUser->mobile)->toBe('9830099999')
        ->and($trainer->name)->toBe('Arjun Sen Senior')
        ->and($trainer->email)->toBe('arjun.senior@ica.edu')
        ->and($trainer->mobile)->toBe('9830099999')
        ->and($trainer->designation)->toBe('Lead Trainer')
        ->and($trainer->specialization)->toBe('SAP FICO & GST')
        ->and($trainer->qualification)->toBe('M.Com, CA Inter')
        ->and($trainer->experience)->toBe('9 Years')
        ->and($trainer->bio)->toBe('Specialized in accounting and taxation courses.')
        ->and($trainer->address)->toBe('12 Sector V, Salt Lake')
        ->and($trainer->city)->toBe('Kolkata')
        ->and($trainer->state)->toBe('West Bengal')
        ->and($trainer->pincode)->toBe('700091')
        ->and($trainer->photo)->toBe($trainerUser->featured_image);
});

test('student portal header shows My Profile and student updates sync linked student record', function () {
    Storage::fake('public');

    $studentUser = User::factory()->create([
        'name' => 'Riya Mukherjee',
        'email' => 'riya@student.edu',
        'mobile' => '9876500111',
        'institute_id' => $this->institute->id,
    ]);
    setPermissionsTeamId($this->institute->id);
    $studentUser->assignRole('student');
    setPermissionsTeamId(null);

    $student = Student::create([
        'institute_id' => $this->institute->id,
        'user_id' => $studentUser->id,
        'code' => 'STU-2026-01',
        'first_name' => 'Riya',
        'last_name' => 'Mukherjee',
        'email' => 'riya@student.edu',
        'phone' => '9876500111',
        'status' => 'active',
    ]);

    $this->actingAs($studentUser)
        ->get('http://icaeduskillls.sclms.local/')
        ->assertSuccessful()
        ->assertViewIs('student.index');

    $this->actingAs($studentUser)
        ->get('http://icaeduskillls.sclms.local/profile')
        ->assertSuccessful()
        ->assertSee('Riya Mukherjee')
        ->assertSee('Address')
        ->assertSee('value="Student" readonly disabled', false);

    $avatar = UploadedFile::fake()->image('student.jpg', 100, 100);

    $this->actingAs($studentUser)
        ->put('http://icaeduskillls.sclms.local/profile', [
            'name' => 'Riya Das Gupta',
            'email' => 'riya.das@student.edu',
            'mobile' => '9876500222',
            'featured_image' => $avatar,
            'address' => '45 Park Street',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'pincode' => '700016',
        ])
        ->assertRedirect('http://icaeduskillls.sclms.local/profile')
        ->assertSessionHas('success');

    $studentUser->refresh();
    $student->refresh();

    expect($studentUser->name)->toBe('Riya Das Gupta')
        ->and($student->first_name)->toBe('Riya')
        ->and($student->last_name)->toBe('Das Gupta')
        ->and($student->email)->toBe('riya.das@student.edu')
        ->and($student->phone)->toBe('9876500222')
        ->and($student->address)->toBe('45 Park Street')
        ->and($student->city)->toBe('Kolkata')
        ->and($student->state)->toBe('West Bengal')
        ->and($student->pincode)->toBe('700016')
        ->and($student->avator)->toBe($studentUser->featured_image);

    // Cross-institute student access is forbidden
    $this->actingAs($studentUser)
        ->get('http://other-inst.sclms.local/profile')
        ->assertForbidden();
});

test('teacher record fields stay synced when teacher user updates own profile', function () {
    $teacherUser = User::factory()->create([
        'name' => 'Prof. Ghosh',
        'email' => 'ghosh@ica.edu',
        'mobile' => '9830044455',
        'institute_id' => $this->institute->id,
    ]);
    $teacher = Teacher::create([
        'institute_id' => $this->institute->id,
        'user_id' => $teacherUser->id,
        'designation' => 'Lecturer',
        'phone' => '9830044455',
        'status' => 'active',
    ]);

    $this->actingAs($teacherUser)
        ->put('http://icaeduskillls.sclms.local/profile', [
            'name' => 'Dr. Ghosh',
            'email' => 'ghosh.dr@ica.edu',
            'mobile' => '9830044499',
            'designation' => 'Senior Professor',
            'bio' => 'Head of Finance Department.',
        ])
        ->assertRedirect('http://icaeduskillls.sclms.local/profile')
        ->assertSessionHas('success');

    $teacher->refresh();
    expect($teacher->phone)->toBe('9830044499')
        ->and($teacher->designation)->toBe('Senior Professor')
        ->and($teacher->bio)->toBe('Head of Finance Department.');
});

test('otp user without existing password can set a password without current password', function () {
    $otpUser = User::factory()->create([
        'name' => 'OTP User',
        'email' => 'otp@example.com',
        'mobile' => '9777711111',
        'password' => null,
        'institute_id' => null,
    ]);
    $otpUser->assignRole('user');

    $this->actingAs($otpUser)
        ->get(route('my-profile'))
        ->assertSuccessful()
        ->assertDontSee('Current Password');

    $this->actingAs($otpUser)
        ->put(route('my-profile.password'), [
            'password' => 'FirstPass123!',
            'password_confirmation' => 'FirstPass123!',
        ])
        ->assertRedirect(route('my-profile'))
        ->assertSessionHas('success');

    $otpUser->refresh();
    expect(Hash::check('FirstPass123!', (string) $otpUser->password))->toBeTrue();
});

test('profile update rejects duplicate email or mobile belonging to another user and blocks unassigned users on institute subdomains', function () {
    $regularUser = User::factory()->create([
        'name' => 'Main User',
        'email' => 'main.user@example.com',
        'mobile' => '9555511111',
        'institute_id' => null,
    ]);
    $regularUser->assignRole('user');

    // Duplicate email and mobile validation
    $this->actingAs($regularUser)
        ->put(route('my-profile.update'), [
            'name' => 'Main User',
            'email' => 'super@example.com',
            'mobile' => '9000000001',
        ])
        ->assertSessionHasErrors(['email', 'mobile']);

    // Unassigned non-admin user cannot view institute subdomain profile
    $this->actingAs($regularUser)
        ->get('http://icaeduskillls.sclms.local/profile')
        ->assertForbidden();

    // Super-admin CAN access an institute portal profile if needed
    $this->actingAs($this->superAdmin)
        ->get('http://icaeduskillls.sclms.local/profile')
        ->assertSuccessful()
        ->assertSee('Super User');
});
