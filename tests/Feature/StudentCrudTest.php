<?php

use App\Models\Institute;
use App\Models\Student;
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
    Role::firstOrCreate(['name' => 'institute-admin', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'Student', 'guard_name' => 'web', 'institute_id' => null]);

    $this->instituteAdmin = User::factory()->create([
        'name' => 'ICA Owner',
        'institute_id' => $this->institute->id,
    ]);
    setPermissionsTeamId($this->institute->id);
    $this->instituteAdmin->assignRole('institute-admin');
    setPermissionsTeamId(null);

    $this->superAdmin = User::factory()->create([
        'name' => 'Platform Admin',
        'institute_id' => null,
    ]);
    $this->superAdmin->assignRole('super-admin');
});

test('students index displays student records with edit and delete actions and supports filtering', function () {
    $studentUserOne = User::factory()->create([
        'name' => 'Aarav Chatterjee',
        'email' => 'aarav@ica.edu',
        'mobile' => '9830011001',
        'institute_id' => $this->institute->id,
    ]);

    $studentOne = Student::create([
        'institute_id' => $this->institute->id,
        'user_id' => $studentUserOne->id,
        'code' => 'STU-101',
        'first_name' => 'Aarav',
        'last_name' => 'Chatterjee',
        'email' => 'aarav@ica.edu',
        'phone' => '9830011001',
        'city' => 'Kolkata',
        'state' => 'West Bengal',
        'status' => 'active',
    ]);

    $studentUserTwo = User::factory()->create([
        'name' => 'Sonia Roy',
        'email' => 'sonia@ica.edu',
        'mobile' => '9830011002',
        'institute_id' => $this->institute->id,
    ]);

    $studentTwo = Student::create([
        'institute_id' => $this->institute->id,
        'user_id' => $studentUserTwo->id,
        'code' => 'STU-102',
        'first_name' => 'Sonia',
        'last_name' => 'Roy',
        'email' => 'sonia@ica.edu',
        'phone' => '9830011002',
        'status' => 'inactive',
    ]);

    $foreignUser = User::factory()->create([
        'name' => 'Hidden Foreign',
        'institute_id' => $this->otherInstitute->id,
    ]);
    Student::create([
        'institute_id' => $this->otherInstitute->id,
        'user_id' => $foreignUser->id,
        'code' => 'STU-999',
        'first_name' => 'Hidden',
        'last_name' => 'Foreign',
        'status' => 'active',
    ]);

    $editUrl = route('institute-view-student', ['institute' => 'icaeduskillls', 'uuid' => $studentOne->uuid]);
    $deleteUrl = route('institute-delete-student', ['institute' => 'icaeduskillls']);

    $this->actingAs($this->instituteAdmin)
        ->get('http://icaeduskillls.sclms.local/students')
        ->assertSuccessful()
        ->assertSee('Aarav Chatterjee')
        ->assertSee('STU-101')
        ->assertSee('Kolkata, West Bengal')
        ->assertSee('Sonia Roy')
        ->assertSee('STU-102')
        ->assertSee($editUrl, false)
        ->assertSee($deleteUrl, false)
        ->assertSee('value="'.$studentOne->uuid.'"', false)
        ->assertDontSee('Hidden Foreign');

    // Search & status filters work properly
    $this->actingAs($this->instituteAdmin)
        ->get('http://icaeduskillls.sclms.local/students?search=Aarav&status=active')
        ->assertSuccessful()
        ->assertSee('Aarav Chatterjee')
        ->assertDontSee('Sonia Roy');

    // Super-admin can also inspect the institute's students index
    $this->actingAs($this->superAdmin)
        ->get('http://icaeduskillls.sclms.local/students')
        ->assertSuccessful()
        ->assertSee('Aarav Chatterjee')
        ->assertSee($editUrl, false);
});

test('institute admin can create, view edit page, and update a student with photo and user account sync', function () {
    Storage::fake('public');

    $photo = UploadedFile::fake()->image('student-one.jpg', 120, 120);

    $this->actingAs($this->instituteAdmin)
        ->post('http://icaeduskillls.sclms.local/create-student', [
            'first_name' => 'Neha',
            'last_name' => 'Kapoor',
            'email' => 'neha.kapoor@ica.edu',
            'mobile' => '9876511100',
            'roll_number' => 'STU-201',
            'dob' => '2003-04-15',
            'gender' => 'female',
            'address' => '18 Park Street',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'pincode' => '700016',
            'profile_image' => $photo,
            'password' => 'StudentPass123!',
            'password_confirmation' => 'StudentPass123!',
            'status' => '1',
        ])
        ->assertRedirect(route('institute-students', ['institute' => 'icaeduskillls']))
        ->assertSessionHas('success');

    $student = Student::with('user')->where('code', 'STU-201')->firstOrFail();
    expect($student->avator)->toStartWith('/storage/students/')
        ->and($student->user->featured_image)->toBe($student->avator);

    $firstPhotoRelative = substr((string) $student->avator, 9);
    Storage::disk('public')->assertExists($firstPhotoRelative);

    // Edit screen renders pre-filled values
    $this->actingAs($this->instituteAdmin)
        ->get("http://icaeduskillls.sclms.local/view-student/{$student->uuid}")
        ->assertSuccessful()
        ->assertSee('Edit Student: Neha Kapoor')
        ->assertSee('neha.kapoor@ica.edu')
        ->assertSee('9876511100')
        ->assertSee('STU-201');

    // Update student record + replace photo + change password & status
    $newPhoto = UploadedFile::fake()->image('student-two.png', 120, 120);

    $this->actingAs($this->instituteAdmin)
        ->put('http://icaeduskillls.sclms.local/update-student', [
            'uuid' => $student->uuid,
            'first_name' => 'Neha',
            'last_name' => 'Sharma',
            'email' => 'neha.sharma@ica.edu',
            'mobile' => '9876511199',
            'student_code' => 'STU-201-REV',
            'address' => '22 Salt Lake Sector V',
            'city' => 'Bidhannagar',
            'state' => 'West Bengal',
            'pincode' => '700091',
            'profile_image' => $newPhoto,
            'password' => 'UpdatedPass123!',
            'password_confirmation' => 'UpdatedPass123!',
            'status' => 'inactive',
        ])
        ->assertRedirect(route('institute-students', ['institute' => 'icaeduskillls']))
        ->assertSessionHas('success');

    $student->refresh();
    $student->load('user');

    expect($student->first_name)->toBe('Neha')
        ->and($student->last_name)->toBe('Sharma')
        ->and($student->code)->toBe('STU-201-REV')
        ->and($student->email)->toBe('neha.sharma@ica.edu')
        ->and($student->phone)->toBe('9876511199')
        ->and($student->city)->toBe('Bidhannagar')
        ->and($student->status)->toBe('inactive')
        ->and($student->user->name)->toBe('Neha Sharma')
        ->and($student->user->email)->toBe('neha.sharma@ica.edu')
        ->and($student->user->mobile)->toBe('9876511199')
        ->and((string) $student->user->status)->toBe('0')
        ->and(Hash::check('UpdatedPass123!', (string) $student->user->password))->toBeTrue();

    Storage::disk('public')->assertMissing($firstPhotoRelative);
    Storage::disk('public')->assertExists(substr((string) $student->avator, 9));
});

test('institute admin can soft delete, view trash, and restore individual or all students', function () {
    $studentUserA = User::factory()->create([
        'name' => 'Student Alpha',
        'mobile' => '9830090001',
        'institute_id' => $this->institute->id,
        'status' => '1',
    ]);
    $studentA = Student::create([
        'institute_id' => $this->institute->id,
        'user_id' => $studentUserA->id,
        'code' => 'STU-A',
        'first_name' => 'Student',
        'last_name' => 'Alpha',
        'email' => 'alpha@ica.edu',
        'phone' => '9830090001',
        'status' => 'active',
    ]);

    $studentUserB = User::factory()->create([
        'name' => 'Student Beta',
        'mobile' => '9830090002',
        'institute_id' => $this->institute->id,
        'status' => '1',
    ]);
    $studentB = Student::create([
        'institute_id' => $this->institute->id,
        'user_id' => $studentUserB->id,
        'code' => 'STU-B',
        'first_name' => 'Student',
        'last_name' => 'Beta',
        'email' => 'beta@ica.edu',
        'phone' => '9830090002',
        'status' => 'active',
    ]);

    // Soft delete student A
    $this->actingAs($this->instituteAdmin)
        ->delete('http://icaeduskillls.sclms.local/delete-student', [
            'uuid' => $studentA->uuid,
        ])
        ->assertRedirect(route('institute-students', ['institute' => 'icaeduskillls']))
        ->assertSessionHas('success');

    $this->assertSoftDeleted('students', ['id' => $studentA->id]);
    expect((string) $studentUserA->fresh()->status)->toBe('0');

    // Trash lists deleted student A
    $this->actingAs($this->instituteAdmin)
        ->get('http://icaeduskillls.sclms.local/trash-students')
        ->assertSuccessful()
        ->assertSee('Student Alpha')
        ->assertSee('STU-A');

    // Restore student A
    $this->actingAs($this->instituteAdmin)
        ->put('http://icaeduskillls.sclms.local/restore-student', [
            'uuid' => $studentA->uuid,
        ])
        ->assertRedirect(route('institute-trash-students', ['institute' => 'icaeduskillls']));

    expect(Student::find($studentA->id))->not->toBeNull()
        ->and((string) $studentUserA->fresh()->status)->toBe('1');

    // Delete both and restore all
    $this->actingAs($this->instituteAdmin)
        ->delete('http://icaeduskillls.sclms.local/delete-student', ['uuid' => $studentA->uuid]);
    $this->actingAs($this->instituteAdmin)
        ->delete('http://icaeduskillls.sclms.local/delete-student', ['uuid' => $studentB->uuid]);

    $this->actingAs($this->instituteAdmin)
        ->put('http://icaeduskillls.sclms.local/restore-all-student')
        ->assertRedirect(route('institute-trash-students', ['institute' => 'icaeduskillls']));

    expect(Student::find($studentA->id))->not->toBeNull()
        ->and(Student::find($studentB->id))->not->toBeNull()
        ->and((string) $studentUserA->fresh()->status)->toBe('1')
        ->and((string) $studentUserB->fresh()->status)->toBe('1');
});

test('students cannot be viewed, updated, or deleted across different institutes', function () {
    $foreignUser = User::factory()->create(['institute_id' => $this->otherInstitute->id]);
    $foreignStudent = Student::create([
        'institute_id' => $this->otherInstitute->id,
        'user_id' => $foreignUser->id,
        'code' => 'STU-FOR-01',
        'first_name' => 'Foreign',
        'last_name' => 'Student',
        'status' => 'active',
    ]);

    $this->actingAs($this->instituteAdmin)
        ->get("http://icaeduskillls.sclms.local/view-student/{$foreignStudent->uuid}")
        ->assertNotFound();

    $this->actingAs($this->instituteAdmin)
        ->put('http://icaeduskillls.sclms.local/update-student', [
            'uuid' => $foreignStudent->uuid,
            'first_name' => 'Hacked',
            'mobile' => '9999988888',
            'status' => 'active',
        ])
        ->assertNotFound();

    $this->actingAs($this->instituteAdmin)
        ->delete('http://icaeduskillls.sclms.local/delete-student', [
            'uuid' => $foreignStudent->uuid,
        ])
        ->assertNotFound();

    expect($foreignStudent->fresh()->deleted_at)->toBeNull();
});
