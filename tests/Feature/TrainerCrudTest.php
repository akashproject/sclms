<?php

use App\Models\Center;
use App\Models\Institute;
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
        'name' => 'Apex Learning',
        'subdomain' => 'apex',
    ]);

    $this->otherInstitute = Institute::create([
        'name' => 'Zenith Academy',
        'subdomain' => 'zenith',
    ]);

    Role::firstOrCreate(['name' => 'super-admin']);
    Role::firstOrCreate(['name' => 'admin']);
    Role::firstOrCreate(['name' => 'institute-admin']);

    $this->superAdmin = User::factory()->create(['institute_id' => null]);
    $this->superAdmin->assignRole('super-admin');

    $this->admin = User::factory()->create(['institute_id' => null]);
    $this->admin->assignRole('admin');

    $this->instituteAdmin = User::factory()->create([
        'institute_id' => $this->institute->id,
    ]);
    $this->instituteAdmin->assignRole('institute-admin');

    $this->center = Center::create([
        'institute_id' => $this->institute->id,
        'name' => 'Salt Lake Branch',
        'slug' => 'salt-lake-branch',
        'code' => 'CTR-SL-01',
        'status' => 'active',
    ]);

    $this->otherCenter = Center::create([
        'institute_id' => $this->otherInstitute->id,
        'name' => 'Zenith Foreign Center',
        'slug' => 'zenith-foreign-center',
        'code' => 'CTR-ZF-01',
        'status' => 'active',
    ]);
});

test('authorized roles can view trainers list and add trainer form scoped to institute centers', function (string $roleProperty, string $trainersPath, string $addPath) {
    $actor = $this->{$roleProperty};

    $this->actingAs($actor)
        ->get("http://apex.sclms.local{$trainersPath}")
        ->assertSuccessful()
        ->assertSee('Trainers Management')
        ->assertSee('Salt Lake Branch')
        ->assertDontSee('Zenith Foreign Center');

    $this->actingAs($actor)
        ->get("http://apex.sclms.local{$addPath}")
        ->assertSuccessful()
        ->assertSee('Add New Trainer')
        ->assertSee('Profile Image')
        ->assertSee('Account &amp; Password', false)
        ->assertSee('Enable Login Access')
        ->assertSee('Salt Lake Branch')
        ->assertDontSee('Zenith Foreign Center');
})->with([
    'institute-admin default routes' => ['instituteAdmin', '/trainers', '/add-trainer'],
    'super-admin default routes' => ['superAdmin', '/trainers', '/add-trainer'],
    'admin prefixed routes' => ['admin', '/institute/trainers', '/institute/add-trainer'],
]);

test('can create a trainer assigned to a center inside the institute and verify eloquent relations', function () {
    Storage::fake('public');

    $photo = UploadedFile::fake()->image('trainer.jpg');

    $response = $this->actingAs($this->instituteAdmin)
        ->post('http://apex.sclms.local/create-trainer', [
            'center_id' => $this->center->id,
            'code' => 'TRN-001',
            'name' => 'Rajesh Kumar',
            'email' => 'rajesh@apex.edu',
            'mobile' => '9876543210',
            'designation' => 'Lead Trainer',
            'specialization' => 'Tally & GST',
            'qualification' => 'M.Com',
            'experience' => '6 Years',
            'bio' => 'Experienced corporate accounting trainer.',
            'address' => 'Sector V, Salt Lake',
            'state' => 'West Bengal',
            'city' => 'Kolkata',
            'pincode' => '700091',
            'photo' => $photo,
            'status' => 'active',
        ]);

    $response->assertRedirect(route('institute-trainers', ['institute' => 'apex']));

    $trainer = Trainer::where('code', 'TRN-001')->first();
    expect($trainer)->not->toBeNull();
    $this->assertModelExists($trainer);

    expect($trainer->institute_id)->toBe($this->institute->id)
        ->and($trainer->center_id)->toBe($this->center->id)
        ->and($trainer->slug)->toBe('rajesh-kumar')
        ->and($trainer->photo)->not->toBeNull()
        ->and($trainer->center->is($this->center))->toBeTrue()
        ->and($trainer->institute->is($this->institute))->toBeTrue()
        ->and($this->center->trainers()->whereKey($trainer->id)->exists())->toBeTrue()
        ->and($this->institute->trainers()->whereKey($trainer->id)->exists())->toBeTrue();

    $storedRelativePath = str_replace('/storage/', '', (string) $trainer->photo);
    Storage::disk('public')->assertExists($storedRelativePath);
});

test('cannot assign a trainer to a center belonging to another institute or soft deleted center', function () {
    $response = $this->actingAs($this->instituteAdmin)
        ->post('http://apex.sclms.local/create-trainer', [
            'center_id' => $this->otherCenter->id,
            'name' => 'Cross Tenant Trainer',
            'status' => 'active',
        ]);

    $response->assertSessionHasErrors('center_id');
    expect(Trainer::where('name', 'Cross Tenant Trainer')->exists())->toBeFalse();

    $this->center->delete();

    $deletedCenterResponse = $this->actingAs($this->instituteAdmin)
        ->post('http://apex.sclms.local/create-trainer', [
            'center_id' => $this->center->id,
            'name' => 'Deleted Center Trainer',
            'status' => 'active',
        ]);

    $deletedCenterResponse->assertSessionHasErrors('center_id');
});

test('trainer code must be unique within the same institute but can repeat across institutes', function () {
    Trainer::factory()->create([
        'institute_id' => $this->institute->id,
        'center_id' => $this->center->id,
        'code' => 'TRN-DUP',
    ]);

    $duplicateResponse = $this->actingAs($this->instituteAdmin)
        ->post('http://apex.sclms.local/create-trainer', [
            'center_id' => $this->center->id,
            'code' => 'TRN-DUP',
            'name' => 'Duplicate Code Same Institute',
            'status' => 'active',
        ]);

    $duplicateResponse->assertSessionHasErrors('code');

    $otherInstituteResponse = $this->actingAs($this->superAdmin)
        ->post('http://zenith.sclms.local/create-trainer', [
            'center_id' => $this->otherCenter->id,
            'code' => 'TRN-DUP',
            'name' => 'Same Code Different Institute',
            'status' => 'active',
        ]);

    $otherInstituteResponse->assertRedirect(route('institute-trainers', ['institute' => 'zenith']));

    expect(Trainer::where('institute_id', $this->otherInstitute->id)->where('code', 'TRN-DUP')->exists())->toBeTrue();
});

test('can create institute-level trainer without a center and filter trainers by center, unassigned, status, and search', function () {
    $branchTrainer = Trainer::factory()->create([
        'institute_id' => $this->institute->id,
        'center_id' => $this->center->id,
        'name' => 'Ananya Sen',
        'specialization' => 'Web Development',
        'status' => 'active',
    ]);

    $unassignedResponse = $this->actingAs($this->superAdmin)
        ->post('http://apex.sclms.local/create-trainer', [
            'center_id' => '',
            'name' => 'Vikram Mehta',
            'specialization' => 'Cloud Architecture',
            'status' => 'inactive',
        ]);

    $unassignedResponse->assertRedirect(route('institute-trainers', ['institute' => 'apex']));

    $unassignedTrainer = Trainer::where('name', 'Vikram Mehta')->first();
    expect($unassignedTrainer)->not->toBeNull()
        ->and($unassignedTrainer->center_id)->toBeNull();

    // Filter by specific center
    $this->actingAs($this->instituteAdmin)
        ->get("http://apex.sclms.local/trainers?center_id={$this->center->id}")
        ->assertSuccessful()
        ->assertSee($branchTrainer->name)
        ->assertDontSee($unassignedTrainer->name);

    // Filter unassigned
    $this->actingAs($this->instituteAdmin)
        ->get('http://apex.sclms.local/trainers?center_id=unassigned')
        ->assertSuccessful()
        ->assertSee($unassignedTrainer->name)
        ->assertDontSee($branchTrainer->name);

    // Filter by status & search by center name
    $this->actingAs($this->instituteAdmin)
        ->get('http://apex.sclms.local/trainers?search=Salt+Lake&status=active')
        ->assertSuccessful()
        ->assertSee($branchTrainer->name)
        ->assertDontSee($unassignedTrainer->name);
});

test('can view edit page, update trainer center assignment and photo, and isolate trainers across institutes', function () {
    Storage::fake('public');

    $secondCenter = Center::create([
        'institute_id' => $this->institute->id,
        'name' => 'Park Street Center',
        'slug' => 'park-street-center',
        'code' => 'CTR-PS-02',
        'status' => 'active',
    ]);

    $oldPhotoPath = UploadedFile::fake()->image('old.jpg')->store('trainers/photos', 'public');

    $trainer = Trainer::factory()->create([
        'institute_id' => $this->institute->id,
        'center_id' => $this->center->id,
        'code' => 'TRN-EDIT',
        'name' => 'Initial Trainer',
        'photo' => '/storage/'.$oldPhotoPath,
        'status' => 'active',
    ]);

    $foreignTrainer = Trainer::factory()->create([
        'institute_id' => $this->otherInstitute->id,
        'center_id' => $this->otherCenter->id,
        'name' => 'Foreign Trainer',
    ]);

    // Cross-institute view/update/delete return 404
    $this->actingAs($this->superAdmin)
        ->get("http://apex.sclms.local/view-trainer/{$foreignTrainer->uuid}")
        ->assertNotFound();

    $this->actingAs($this->superAdmin)
        ->put('http://apex.sclms.local/update-trainer', [
            'uuid' => $foreignTrainer->uuid,
            'name' => 'Hijacked Name',
            'status' => 'active',
        ])
        ->assertNotFound();

    // Valid edit page
    $this->actingAs($this->admin)
        ->get("http://apex.sclms.local/view-trainer/{$trainer->uuid}")
        ->assertSuccessful()
        ->assertSee('Initial Trainer')
        ->assertSee('Park Street Center');

    $newPhoto = UploadedFile::fake()->image('updated.png');

    $updateResponse = $this->actingAs($this->admin)
        ->put('http://apex.sclms.local/update-trainer', [
            'uuid' => $trainer->uuid,
            'center_id' => $secondCenter->id,
            'code' => 'TRN-EDIT',
            'name' => 'Updated Trainer Name',
            'slug' => 'custom-updated-slug',
            'status' => 'inactive',
            'photo' => $newPhoto,
        ]);

    $updateResponse->assertRedirect(route('institute-trainers', ['institute' => 'apex']));

    $trainer->refresh();
    expect($trainer->name)->toBe('Updated Trainer Name')
        ->and($trainer->slug)->toBe('custom-updated-slug')
        ->and($trainer->center_id)->toBe($secondCenter->id)
        ->and($trainer->status)->toBe('inactive');

    Storage::disk('public')->assertMissing($oldPhotoPath);
    Storage::disk('public')->assertExists(str_replace('/storage/', '', (string) $trainer->photo));
});

test('can soft delete, view trash, restore, and restore all trainers, and center views show assigned trainers', function () {
    $trainer1 = Trainer::factory()->create([
        'institute_id' => $this->institute->id,
        'center_id' => $this->center->id,
        'name' => 'Trash Trainer One',
    ]);

    $trainer2 = Trainer::factory()->create([
        'institute_id' => $this->institute->id,
        'center_id' => $this->center->id,
        'name' => 'Trash Trainer Two',
    ]);

    // Center index and edit page reflect assigned trainers
    $this->actingAs($this->instituteAdmin)
        ->get('http://apex.sclms.local/centers')
        ->assertSuccessful()
        ->assertSee('2 Trainers');

    $this->actingAs($this->instituteAdmin)
        ->get(route('institute-view-center', ['institute' => 'apex', 'uuid' => $this->center->uuid]))
        ->assertSuccessful()
        ->assertSee('center-details-pane')
        ->assertSee('center-trainers-pane')
        ->assertSee('Assigned Trainers (2)')
        ->assertSee('Trash Trainer One')
        ->assertSee('Trash Trainer Two');

    // Soft delete first trainer
    $this->actingAs($this->instituteAdmin)
        ->delete('http://apex.sclms.local/delete-trainer', ['uuid' => $trainer1->uuid])
        ->assertRedirect(route('institute-trainers', ['institute' => 'apex']));

    $this->assertSoftDeleted('trainers', ['id' => $trainer1->id]);

    // Trash view shows trashed trainer
    $this->actingAs($this->instituteAdmin)
        ->get('http://apex.sclms.local/trash-trainers')
        ->assertSuccessful()
        ->assertSee('Trash Trainer One');

    // Single restore
    $this->actingAs($this->instituteAdmin)
        ->put('http://apex.sclms.local/restore-trainer', ['uuid' => $trainer1->uuid])
        ->assertRedirect(route('institute-trash-trainers', ['institute' => 'apex']));

    $this->assertNotSoftDeleted('trainers', ['id' => $trainer1->id]);

    // Soft delete both & restore all
    $trainer1->delete();
    $trainer2->delete();

    $this->actingAs($this->instituteAdmin)
        ->put('http://apex.sclms.local/restore-all-trainer')
        ->assertRedirect(route('institute-trash-trainers', ['institute' => 'apex']));

    $this->assertNotSoftDeleted('trainers', ['id' => $trainer1->id]);
    $this->assertNotSoftDeleted('trainers', ['id' => $trainer2->id]);
});

test('trainer with login enabled creates linked user account, renders student-like edit view, and can log in via otp', function () {
    Storage::fake('public');

    // Validation requires email, mobile, and confirmed password when enable_login is checked
    $invalidResponse = $this->actingAs($this->instituteAdmin)
        ->post('http://apex.sclms.local/create-trainer', [
            'center_id' => $this->center->id,
            'name' => 'Missing Credentials',
            'status' => 'active',
            'enable_login' => '1',
        ]);

    $invalidResponse->assertSessionHasErrors(['email', 'mobile', 'password']);

    $photo = UploadedFile::fake()->image('login_trainer.jpg');

    $createResponse = $this->actingAs($this->instituteAdmin)
        ->post('http://apex.sclms.local/create-trainer', [
            'center_id' => $this->center->id,
            'code' => 'TRN-LOGIN-1',
            'name' => 'Sourav Chatterjee',
            'email' => 'sourav.trainer@apex.edu',
            'mobile' => '9876500112',
            'specialization' => 'Full Stack PHP',
            'status' => 'active',
            'photo' => $photo,
            'enable_login' => '1',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
        ]);

    $createResponse->assertRedirect(route('institute-trainers', ['institute' => 'apex']));

    $trainer = Trainer::where('code', 'TRN-LOGIN-1')->with('user')->first();
    expect($trainer)->not->toBeNull()
        ->and($trainer->login_enabled)->toBeTrue()
        ->and($trainer->user)->not->toBeNull()
        ->and($trainer->user->institute_id)->toBe($this->institute->id)
        ->and($trainer->user->email)->toBe('sourav.trainer@apex.edu')
        ->and($trainer->user->mobile)->toBe('9876500112')
        ->and($trainer->user->status)->toBe('1')
        ->and($trainer->user->featured_image)->toBe($trainer->photo)
        ->and(Hash::check('SecretPass123!', $trainer->user->password))->toBeTrue();

    setPermissionsTeamId($this->institute->id);
    expect($trainer->user->hasRole('trainer'))->toBeTrue();
    setPermissionsTeamId(null);

    // Index page displays Login Enabled badge
    $this->actingAs($this->instituteAdmin)
        ->get('http://apex.sclms.local/trainers')
        ->assertSuccessful()
        ->assertSee('Login Enabled');

    // Edit page displays Student-like sidebar sections
    $this->actingAs($this->instituteAdmin)
        ->get("http://apex.sclms.local/view-trainer/{$trainer->uuid}")
        ->assertSuccessful()
        ->assertSee('Profile Image')
        ->assertSee('Account &amp; Password', false)
        ->assertSee('Enable Login Access')
        ->assertSee('Leave blank to keep the existing password.');

    // Trainer logs in using 10-digit mobile OTP as a guest
    auth()->logout();
    $this->post(route('login.otp.send'), ['mobile' => '9876500112'])
        ->assertSessionHas('otp_code');

    $otp = session('otp_code');

    $verifyResponse = $this->post(route('login.otp.verify'), [
        'mobile' => '9876500112',
        'otp' => $otp,
    ]);

    $this->assertAuthenticatedAs($trainer->user);
    $verifyResponse->assertRedirect(route('institute-dashboard', ['institute' => 'apex']));
});

test('updating trainer keeps existing password when omitted and disabling login blocks otp sign in', function () {
    $trainer = Trainer::factory()->withLogin()->create([
        'institute_id' => $this->institute->id,
        'center_id' => $this->center->id,
        'name' => 'Login Toggle Trainer',
        'email' => 'toggle.trainer@apex.edu',
        'mobile' => '9876500999',
        'status' => 'active',
    ]);

    $originalHash = $trainer->user->password;

    // Update profile while keeping login enabled and leaving password blank
    $this->actingAs($this->instituteAdmin)
        ->put('http://apex.sclms.local/update-trainer', [
            'uuid' => $trainer->uuid,
            'center_id' => $this->center->id,
            'name' => 'Login Toggle Updated',
            'email' => 'toggle.trainer@apex.edu',
            'mobile' => '9876500999',
            'status' => 'active',
            'enable_login' => '1',
            'password' => '',
            'password_confirmation' => '',
        ])
        ->assertRedirect(route('institute-trainers', ['institute' => 'apex']));

    $trainer->refresh();
    expect($trainer->user->name)->toBe('Login Toggle Updated')
        ->and($trainer->user->password)->toBe($originalHash)
        ->and($trainer->user->status)->toBe('1');

    // Turn off login access
    $this->actingAs($this->instituteAdmin)
        ->put('http://apex.sclms.local/update-trainer', [
            'uuid' => $trainer->uuid,
            'center_id' => $this->center->id,
            'name' => 'Login Toggle Updated',
            'email' => 'toggle.trainer@apex.edu',
            'mobile' => '9876500999',
            'status' => 'active',
            'enable_login' => '0',
        ])
        ->assertRedirect(route('institute-trainers', ['institute' => 'apex']));

    $trainer->refresh();
    expect($trainer->login_enabled)->toBeFalse()
        ->and($trainer->user->status)->toBe('0');

    // Disabled trainer cannot request OTP login
    auth()->logout();
    $this->post(route('login.otp.send'), ['mobile' => '9876500999'])
        ->assertSessionHasErrors('mobile');

    // Re-enabling login restores active user status cleanly without unique constraint conflicts
    $this->actingAs($this->instituteAdmin)
        ->put('http://apex.sclms.local/update-trainer', [
            'uuid' => $trainer->uuid,
            'center_id' => $this->center->id,
            'name' => 'Login Toggle Restored',
            'email' => 'toggle.trainer@apex.edu',
            'mobile' => '9876500999',
            'status' => 'active',
            'enable_login' => '1',
        ])
        ->assertRedirect(route('institute-trainers', ['institute' => 'apex']));

    $trainer->refresh();
    expect($trainer->login_enabled)->toBeTrue()
        ->and($trainer->user->status)->toBe('1');
});

test('soft deleting and restoring login-enabled trainer toggles linked user login status', function () {
    $trainer = Trainer::factory()->withLogin()->create([
        'institute_id' => $this->institute->id,
        'center_id' => $this->center->id,
        'mobile' => '9876500777',
        'status' => 'active',
    ]);

    $this->actingAs($this->instituteAdmin)
        ->delete('http://apex.sclms.local/delete-trainer', ['uuid' => $trainer->uuid])
        ->assertRedirect(route('institute-trainers', ['institute' => 'apex']));

    expect($trainer->user->fresh()->status)->toBe('0');

    $this->actingAs($this->instituteAdmin)
        ->put('http://apex.sclms.local/restore-trainer', ['uuid' => $trainer->uuid])
        ->assertRedirect(route('institute-trash-trainers', ['institute' => 'apex']));

    expect($trainer->user->fresh()->status)->toBe('1');
});
