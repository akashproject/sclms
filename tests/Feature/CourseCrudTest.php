<?php

use App\Models\Course;
use App\Models\Institute;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->institute = Institute::create([
        'name' => 'Apex Learning',
        'subdomain' => 'apex',
    ]);

    Role::firstOrCreate(['name' => 'super-admin']);
    Role::firstOrCreate(['name' => 'admin']);
    Role::firstOrCreate(['name' => 'institute-admin']);

    $this->superAdmin = User::factory()->create(['institute_id' => null]);
    $this->superAdmin->assignRole('super-admin');

    $this->admin = User::factory()->create(['institute_id' => null]);
    $this->admin->assignRole('admin');

    $this->instituteAdmin = User::factory()->create(['institute_id' => $this->institute->id]);
    $this->instituteAdmin->assignRole('institute-admin');

    $teacherUser = User::factory()->create(['institute_id' => $this->institute->id, 'name' => 'Prof. Alan Turing']);
    $this->teacher = Teacher::create([
        'institute_id' => $this->institute->id,
        'user_id' => $teacherUser->id,
        'designation' => 'Lead Computer Scientist',
        'status' => 'active',
    ]);
});

test('super-admin can view institute courses list page and add course form with institute and teacher options', function () {
    $this->actingAs($this->superAdmin)
        ->get('http://apex.sclms.local/courses')
        ->assertStatus(200);

    $this->actingAs($this->superAdmin)
        ->get('http://apex.sclms.local/add-course')
        ->assertStatus(200)
        ->assertSee('Add New Course')
        ->assertSee('Apex Learning (Institute)')
        ->assertSee('Prof. Alan Turing');

    $this->actingAs($this->superAdmin)
        ->get('http://apex.sclms.local/institute/add-course')
        ->assertStatus(200)
        ->assertSee('Add New Course');
});

test('super-admin can create course with all fields including code, excerpt, editor description, images, and teacher author', function () {
    Storage::fake('public');

    $featuredFile = UploadedFile::fake()->image('featured.jpg');
    $bannerFile = UploadedFile::fake()->image('banner.jpg');

    $response = $this->actingAs($this->superAdmin)
        ->post('http://apex.sclms.local/create-course', [
            'code' => 'CS-101',
            'title' => 'Mastering Algorithms & Data Structures',
            'slug' => 'custom-algo-slug',
            'author' => 'teacher:'.$this->teacher->id,
            'price' => 49.99,
            'status' => 'published',
            'excerpt' => 'A comprehensive introduction to computer science algorithms.',
            'description' => '<p>Rich editor description with <strong>formatting</strong>.</p>',
            'featured_image' => $featuredFile,
            'banner_image' => $bannerFile,
        ]);

    $response->assertRedirect(route('institute-courses', ['institute' => 'apex']));

    $this->assertDatabaseHas('courses', [
        'institute_id' => $this->institute->id,
        'code' => 'CS-101',
        'title' => 'Mastering Algorithms & Data Structures',
        'slug' => 'custom-algo-slug',
        'teacher_id' => $this->teacher->id,
        'author_type' => 'teacher',
        'author_id' => $this->teacher->id,
        'author_name' => 'Prof. Alan Turing',
        'status' => 'published',
    ]);

    $course = Course::where('code', 'CS-101')->first();
    expect($course)->not->toBeNull();
    expect($course->featured_image)->not->toBeNull();
    expect($course->banner_image)->not->toBeNull();
    expect($course->author_display)->toBe('Prof. Alan Turing');
});

test('admin can create course with parent institute as author', function () {
    $response = $this->actingAs($this->admin)
        ->post('http://apex.sclms.local/create-course', [
            'code' => 'PHP-80',
            'title' => 'PHP 8 Advanced Features',
            'author' => 'institute:'.$this->institute->id,
            'price' => 29.00,
            'status' => 'draft',
            'excerpt' => 'Deep dive into modern PHP 8 features.',
            'description' => '<p>Detailed description.</p>',
        ]);

    $response->assertRedirect(route('institute-courses', ['institute' => 'apex']));

    $this->assertDatabaseHas('courses', [
        'institute_id' => $this->institute->id,
        'code' => 'PHP-80',
        'title' => 'PHP 8 Advanced Features',
        'author_type' => 'institute',
        'author_id' => $this->institute->id,
        'author_name' => 'Apex Learning',
        'status' => 'draft',
    ]);

    $course = Course::where('code', 'PHP-80')->first();
    expect($course->author_display)->toBe('Apex Learning');
});

test('institute-admin can also create course for their institute', function () {
    $response = $this->actingAs($this->instituteAdmin)
        ->post('http://apex.sclms.local/create-course', [
            'title' => 'Institute Biology 101',
            'price' => 0,
            'status' => 'published',
            'description' => 'Basics of Biology.',
        ]);

    $response->assertRedirect(route('institute-courses', ['institute' => 'apex']));

    $this->assertDatabaseHas('courses', [
        'institute_id' => $this->institute->id,
        'title' => 'Institute Biology 101',
    ]);
});

test('super-admin and admin can view edit form, update and delete course with all fields', function () {
    Storage::fake('public');

    $course = Course::create([
        'institute_id' => $this->institute->id,
        'code' => 'MATH-01',
        'title' => 'Initial Mathematics',
        'price' => 10.00,
        'status' => 'draft',
        'excerpt' => 'Initial excerpt',
        'description' => '<p>Initial description.</p>',
    ]);

    // Super admin views edit form
    $this->actingAs($this->superAdmin)
        ->get(route('institute-view-course', ['institute' => 'apex', 'uuid' => $course->uuid]))
        ->assertStatus(200)
        ->assertSee('Initial Mathematics')
        ->assertSee('MATH-01');

    $newFeatured = UploadedFile::fake()->image('updated_featured.png');

    // Admin updates course
    $updateResponse = $this->actingAs($this->admin)
        ->put('http://apex.sclms.local/update-course', [
            'uuid' => $course->uuid,
            'code' => 'MATH-02',
            'title' => 'Updated Advanced Mathematics',
            'author' => 'teacher:'.$this->teacher->id,
            'price' => 25.00,
            'status' => 'published',
            'excerpt' => 'Updated excerpt',
            'description' => '<p>Updated description.</p>',
            'featured_image' => $newFeatured,
        ]);

    $updateResponse->assertRedirect(route('institute-courses', ['institute' => 'apex']));

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'code' => 'MATH-02',
        'title' => 'Updated Advanced Mathematics',
        'teacher_id' => $this->teacher->id,
        'status' => 'published',
    ]);

    // Admin deletes course
    $deleteResponse = $this->actingAs($this->admin)
        ->delete('http://apex.sclms.local/delete-course', [
            'uuid' => $course->uuid,
        ]);

    $deleteResponse->assertRedirect(route('institute-courses', ['institute' => 'apex']));
    $this->assertSoftDeleted('courses', ['id' => $course->id]);
});
