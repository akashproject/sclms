<?php

use App\Models\Center;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Institute;
use App\Models\Module;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Trainer;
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
        'name' => 'Other Institute',
        'subdomain' => 'other-inst',
        'is_active' => true,
    ]);

    Role::firstOrCreate(['name' => 'super-admin']);
    Role::firstOrCreate(['name' => 'institute-admin']);

    $this->instituteAdmin = User::factory()->create([
        'name' => 'Pinaki Owner',
        'institute_id' => $this->institute->id,
    ]);
    setPermissionsTeamId($this->institute->id);
    $this->instituteAdmin->assignRole('institute-admin');
    setPermissionsTeamId(null);

    $this->superAdmin = User::factory()->create(['institute_id' => null]);
    $this->superAdmin->assignRole('super-admin');
});

test('institute admin sees business reports grid, cards, charts, and tables scoped to their institute', function () {
    $centerOne = Center::create([
        'institute_id' => $this->institute->id,
        'name' => 'Salt Lake Branch',
        'slug' => 'salt-lake-branch',
        'code' => 'CTR-SL',
        'city' => 'Kolkata',
        'state' => 'West Bengal',
        'status' => 'active',
    ]);

    $centerTwo = Center::create([
        'institute_id' => $this->institute->id,
        'name' => 'Gariahat Branch',
        'slug' => 'gariahat-branch',
        'code' => 'CTR-GH',
        'status' => 'inactive',
    ]);

    // Unrelated foreign institute center must NOT leak into reports
    Center::create([
        'institute_id' => $this->otherInstitute->id,
        'name' => 'Foreign Hidden Center',
        'slug' => 'foreign-hidden-center',
        'code' => 'CTR-FOR',
        'status' => 'active',
    ]);

    $teacherUser = User::factory()->create([
        'institute_id' => $this->institute->id,
        'name' => 'Prof. Sen',
        'email' => 'sen@ica.edu',
    ]);
    Teacher::create([
        'institute_id' => $this->institute->id,
        'user_id' => $teacherUser->id,
        'designation' => 'Senior CA Faculty',
        'phone' => '9830011223',
        'status' => 'active',
    ]);

    Trainer::factory()->withLogin()->create([
        'institute_id' => $this->institute->id,
        'center_id' => $centerOne->id,
        'name' => 'Rohan Das',
        'code' => 'TRN-01',
        'specialization' => 'Tally & GST',
        'status' => 'active',
    ]);

    $studentUserActive = User::factory()->create([
        'institute_id' => $this->institute->id,
        'name' => 'Ananya Bose',
        'email' => 'ananya@student.edu',
        'mobile' => '9876500001',
    ]);
    Student::factory()->create([
        'institute_id' => $this->institute->id,
        'user_id' => $studentUserActive->id,
        'code' => 'STU-101',
        'first_name' => 'Ananya',
        'last_name' => 'Bose',
        'status' => 'active',
    ]);

    $studentUserInactive = User::factory()->create([
        'institute_id' => $this->institute->id,
        'name' => 'Debajit Pal',
    ]);
    Student::factory()->create([
        'institute_id' => $this->institute->id,
        'user_id' => $studentUserInactive->id,
        'code' => 'STU-102',
        'first_name' => 'Debajit',
        'last_name' => 'Pal',
        'status' => 'inactive',
    ]);

    Student::factory()->create([
        'institute_id' => $this->otherInstitute->id,
        'code' => 'STU-FOREIGN',
        'first_name' => 'Foreign',
        'last_name' => 'Student',
    ]);

    $module = Module::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'GST Practice',
    ]);
    Chapter::factory()->pdf()->create(['module_id' => $module->id]);
    Chapter::factory()->create(['module_id' => $module->id]);

    $course = Course::factory()->create([
        'institute_id' => $this->institute->id,
        'title' => 'Accounts Course',
        'code' => 'CRS-ACC',
        'course_type' => Course::TYPE_MULTI_MODULE,
        'price' => 12999.00,
        'status' => 'published',
    ]);
    $course->modules()->attach($module->id, ['order' => 1]);

    $response = $this->actingAs($this->instituteAdmin)
        ->get('http://icaeduskillls.sclms.local/');

    $response->assertSuccessful()
        ->assertViewIs('institute.dashboard')
        ->assertViewHas('dashboardRole', 'institute')
        ->assertViewHas('dashboardView', 'institute.dashboards.institute')
        ->assertViewHas('isInstituteAdminDashboard', true)
        ->assertViewHas('stats', function (array $stats): bool {
            return $stats['centers']['total'] === 2
                && $stats['centers']['active'] === 1
                && $stats['centers']['staffed'] === 1
                && $stats['centers']['coverage_rate'] === 50
                && $stats['teachers']['total'] === 1
                && $stats['trainers']['total'] === 1
                && $stats['trainers']['login_enabled'] === 1
                && $stats['faculty']['total'] === 2
                && $stats['students']['total'] === 2
                && $stats['students']['active'] === 1
                && $stats['students']['active_rate'] === 50
                && $stats['courses']['published'] === 1
                && (int) $stats['courses']['catalog_value'] === 12999
                && $stats['courses']['modules'] === 1
                && $stats['courses']['chapters'] === 2;
        })
        ->assertSee('ICA Edu Skills')
        ->assertSee('Business Overview')
        ->assertSee('instituteGrowthBarChart')
        ->assertSee('instituteOverviewDonutChart')
        ->assertSee('centerStaffingChart')
        ->assertSee('Salt Lake Branch')
        ->assertSee('Prof. Sen')
        ->assertSee('Rohan Das')
        ->assertSee('Ananya Bose')
        ->assertSee('Accounts Course')
        ->assertDontSee('Foreign Hidden Center')
        ->assertDontSee('STU-FOREIGN');
});

test('trainer role user renders dedicated trainer dashboard view without business owner charts', function () {
    $trainerRole = Role::firstOrCreate(['name' => 'Trainer', 'guard_name' => 'web', 'institute_id' => null]);

    $center = Center::factory()->create([
        'institute_id' => $this->institute->id,
        'name' => 'Park Street Branch',
    ]);

    $trainerUser = User::factory()->create([
        'institute_id' => $this->institute->id,
        'name' => 'John Trainer',
    ]);
    setPermissionsTeamId($this->institute->id);
    $trainerUser->assignRole($trainerRole);
    setPermissionsTeamId(null);

    Trainer::factory()->create([
        'institute_id' => $this->institute->id,
        'center_id' => $center->id,
        'user_id' => $trainerUser->id,
        'name' => 'John Trainer',
        'specialization' => 'SAP FICO',
    ]);

    $response = $this->actingAs($trainerUser)
        ->get('http://icaeduskillls.sclms.local/');

    $response->assertSuccessful()
        ->assertViewIs('institute.dashboard')
        ->assertViewHas('dashboardRole', 'trainer')
        ->assertViewHas('dashboardView', 'institute.dashboards.trainer')
        ->assertViewHas('isInstituteAdminDashboard', false)
        ->assertSee('Park Street Branch')
        ->assertSee('SAP FICO')
        ->assertDontSee('Published Catalog Value')
        ->assertDontSee('instituteGrowthBarChart')
        ->assertSee('Students List');
});

test('center role user renders dedicated center dashboard view', function () {
    $centerRole = Role::firstOrCreate(['name' => 'center', 'guard_name' => 'web', 'institute_id' => null]);

    Center::factory()->create([
        'institute_id' => $this->institute->id,
        'name' => 'Center Workspace Branch',
    ]);

    $centerUser = User::factory()->create([
        'institute_id' => $this->institute->id,
    ]);
    setPermissionsTeamId($this->institute->id);
    $centerUser->assignRole($centerRole);
    setPermissionsTeamId(null);

    $response = $this->actingAs($centerUser)
        ->get('http://icaeduskillls.sclms.local/');

    $response->assertSuccessful()
        ->assertViewIs('institute.dashboard')
        ->assertViewHas('dashboardRole', 'center')
        ->assertViewHas('dashboardView', 'institute.dashboards.center')
        ->assertViewHas('isInstituteAdminDashboard', false)
        ->assertSee('Center Workspace')
        ->assertSee('Center Workspace Branch')
        ->assertDontSee('Published Catalog Value');
});

test('super-admin entering institute portal also gets business reports overview and can filter students', function () {
    Student::factory()->create([
        'institute_id' => $this->institute->id,
        'code' => 'STU-ACTIVE',
        'first_name' => 'Suman',
        'last_name' => 'Ghosh',
        'status' => 'active',
    ]);

    Student::factory()->create([
        'institute_id' => $this->institute->id,
        'code' => 'STU-INACTIVE',
        'first_name' => 'Kiran',
        'last_name' => 'Verma',
        'status' => 'inactive',
    ]);

    $this->actingAs($this->superAdmin)
        ->get('http://icaeduskillls.sclms.local/?search=Suman&status=active')
        ->assertSuccessful()
        ->assertViewHas('isInstituteAdminDashboard', true)
        ->assertSee('STU-ACTIVE')
        ->assertDontSee('STU-INACTIVE');
});
