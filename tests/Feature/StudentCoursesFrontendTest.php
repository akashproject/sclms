<?php

use App\Models\Chapter;
use App\Models\Course;
use App\Models\Institute;
use App\Models\Module;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->institute = Institute::create([
        'name' => 'ICA Edu Skills',
        'subdomain' => 'icaeduskillls',
        'is_active' => true,
    ]);

    $this->otherInstitute = Institute::create([
        'name' => 'Apex Learning',
        'subdomain' => 'apex-learning',
        'is_active' => true,
    ]);

    Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'institute-admin', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'Student', 'guard_name' => 'web', 'institute_id' => null]);

    $this->superAdmin = User::factory()->create([
        'institute_id' => null,
        'status' => '1',
    ]);
    $this->superAdmin->assignRole('super-admin');

    $this->instituteAdmin = User::factory()->create([
        'institute_id' => $this->institute->id,
        'status' => '1',
    ]);
    setPermissionsTeamId($this->institute->id);
    $this->instituteAdmin->assignRole('institute-admin');
    setPermissionsTeamId(null);

    $this->studentUser = User::factory()->create([
        'name' => 'Riya Sen',
        'institute_id' => $this->institute->id,
        'status' => '1',
    ]);
    setPermissionsTeamId($this->institute->id);
    $this->studentUser->assignRole('Student');
    setPermissionsTeamId(null);

    $this->studentProfile = Student::create([
        'institute_id' => $this->institute->id,
        'user_id' => $this->studentUser->id,
        'code' => 'STU-GRID-01',
        'first_name' => 'Riya',
        'last_name' => 'Sen',
        'status' => 'active',
    ]);
});

test('student visiting institute subdomain courses renders dedicated frontend grid view with only published institute courses', function () {
    $module = Module::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'GST Filing Module',
    ]);

    Chapter::factory()->create([
        'module_id' => $module->id,
        'title' => 'GSTR-1 Filing Demo',
        'type' => Chapter::TYPE_VIDEO,
        'duration_minutes' => 30,
    ]);

    $publishedMulti = Course::factory()->create([
        'institute_id' => $this->institute->id,
        'code' => 'CRS-ACC-01',
        'course_type' => Course::TYPE_MULTI_MODULE,
        'title' => 'Accounts Career Program',
        'excerpt' => 'Complete GST, Tally and Excel mastery.',
        'price' => 499.00,
        'status' => 'published',
    ]);
    $publishedMulti->modules()->attach($module->id, ['order' => 1]);

    $publishedSingle = Course::factory()->singleModule()->create([
        'institute_id' => $this->institute->id,
        'code' => 'CRS-XLS-01',
        'title' => 'Advance Excel Sprint',
        'price' => 0.00,
        'status' => 'published',
    ]);

    $draftCourse = Course::factory()->create([
        'institute_id' => $this->institute->id,
        'code' => 'CRS-DRAFT-99',
        'title' => 'Internal Draft Course',
        'status' => 'draft',
    ]);

    $otherInstituteCourse = Course::factory()->create([
        'institute_id' => $this->otherInstitute->id,
        'code' => 'CRS-OTHER-01',
        'title' => 'Other Institute Secret Course',
        'status' => 'published',
    ]);

    $response = $this->actingAs($this->studentUser)
        ->get('http://icaeduskillls.sclms.local/courses')
        ->assertSuccessful()
        ->assertViewIs('student.courses.index')
        ->assertSee('row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4', false)
        ->assertSee('student-course-card', false)
        ->assertSee('Accounts Career Program')
        ->assertSee('Advance Excel Sprint')
        ->assertSee('CRS-ACC-01')
        ->assertSee('1 Module')
        ->assertSee('1 Chapter')
        ->assertSee('30 mins')
        ->assertSee('Free')
        ->assertSee('Courses')
        ->assertDontSee('Internal Draft Course')
        ->assertDontSee('Other Institute Secret Course')
        ->assertDontSee('Add New Course');

    // Filter grid by single_module type
    $this->actingAs($this->studentUser)
        ->get('http://icaeduskillls.sclms.local/courses?course_type=single_module')
        ->assertSuccessful()
        ->assertViewIs('student.courses.index')
        ->assertSee('Advance Excel Sprint')
        ->assertDontSee('Accounts Career Program');

    // Search grid by title/code
    $this->actingAs($this->studentUser)
        ->get('http://icaeduskillls.sclms.local/courses?search=CRS-ACC-01')
        ->assertSuccessful()
        ->assertSee('Accounts Career Program')
        ->assertDontSee('Advance Excel Sprint');
});

test('student can open published course curriculum detail page from grid view and is blocked from drafts or other institutes', function () {
    $module = Module::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'TallyPrime Basics',
    ]);

    Chapter::factory()->pdf()->create([
        'module_id' => $module->id,
        'title' => 'Voucher Entry Handbook',
        'duration_minutes' => 20,
    ]);

    $publishedCourse = Course::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'Certified Accountant Track',
        'status' => 'published',
    ]);
    $publishedCourse->modules()->attach($module->id, ['order' => 1]);

    $draftCourse = Course::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'Unpublished Track',
        'status' => 'draft',
    ]);

    $otherCourse = Course::factory()->create([
        'institute_id' => $this->otherInstitute->id,
        'title' => 'Foreign Published Track',
        'status' => 'published',
    ]);

    $this->actingAs($this->studentUser)
        ->get("http://icaeduskillls.sclms.local/courses/{$publishedCourse->uuid}")
        ->assertSuccessful()
        ->assertViewIs('student.courses.show')
        ->assertSee('Certified Accountant Track')
        ->assertSee('TallyPrime Basics')
        ->assertSee('Voucher Entry Handbook')
        ->assertSee('Open PDF');

    // Student cannot view draft courses or courses from another institute
    $this->actingAs($this->studentUser)
        ->get("http://icaeduskillls.sclms.local/courses/{$draftCourse->uuid}")
        ->assertNotFound();

    $this->actingAs($this->studentUser)
        ->get('http://apex-learning.sclms.local/courses')
        ->assertForbidden()
        ->assertSee('Invalid access.');

    $this->actingAs($this->studentUser)
        ->get("http://apex-learning.sclms.local/courses/{$otherCourse->uuid}")
        ->assertForbidden()
        ->assertSee('Invalid access.');
});

test('institute admin and super-admin continue seeing institute admin courses management view on courses url', function () {
    Course::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'Draft Admin Syllabus',
        'status' => 'draft',
    ]);

    $this->actingAs($this->instituteAdmin)
        ->get('http://icaeduskillls.sclms.local/courses')
        ->assertSuccessful()
        ->assertViewIs('institute.courses.index')
        ->assertSee('Courses List')
        ->assertSee('Add New Course')
        ->assertSee('Draft Admin Syllabus');

    $this->actingAs($this->superAdmin)
        ->get('http://icaeduskillls.sclms.local/courses')
        ->assertSuccessful()
        ->assertViewIs('institute.courses.index')
        ->assertSee('Courses List')
        ->assertSee('Draft Admin Syllabus');
});
