<?php

use App\Models\Institute;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Student;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->instituteA = Institute::create([
        'name' => 'ICA Edu Skills',
        'subdomain' => 'icaeduskillls',
        'is_active' => true,
    ]);

    $this->instituteB = Institute::create([
        'name' => 'Apex Learning',
        'subdomain' => 'apex-learning',
        'is_active' => true,
    ]);

    Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'institute-admin', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'trainer', 'guard_name' => 'web', 'institute_id' => null]);
    Role::firstOrCreate(['name' => 'Student', 'guard_name' => 'web', 'institute_id' => null]);

    $this->superAdmin = User::factory()->create([
        'name' => 'Root Super Admin',
        'institute_id' => null,
    ]);
    $this->superAdmin->assignRole('super-admin');

    $this->platformAdmin = User::factory()->create([
        'name' => 'Platform Admin',
        'institute_id' => null,
    ]);
    $this->platformAdmin->assignRole('admin');

    $this->instituteAAdmin = User::factory()->create([
        'name' => 'ICA Owner',
        'institute_id' => $this->instituteA->id,
    ]);
    setPermissionsTeamId($this->instituteA->id);
    $this->instituteAAdmin->assignRole('institute-admin');
    setPermissionsTeamId(null);

    $this->instituteBAdmin = User::factory()->create([
        'name' => 'Apex Owner',
        'institute_id' => $this->instituteB->id,
    ]);
    setPermissionsTeamId($this->instituteB->id);
    $this->instituteBAdmin->assignRole('institute-admin');
    setPermissionsTeamId(null);
});

test('default seeded menus exist and render dynamically in admin sidebar, institute sidebar, student sidebar, and main header', function () {
    expect(Menu::where('machine_name', 'admin_sidebar')->exists())->toBeTrue()
        ->and(Menu::where('machine_name', 'institute_sidebar')->exists())->toBeTrue()
        ->and(Menu::where('machine_name', 'student_sidebar')->exists())->toBeTrue()
        ->and(Menu::where('machine_name', 'main_header')->exists())->toBeTrue();

    // Super Admin sees full admin sidebar including Roles & Permissions
    $this->actingAs($this->superAdmin)
        ->get(route('admin-dashboard'))
        ->assertSuccessful()
        ->assertSee('Institutes')
        ->assertSee('Menus')
        ->assertSee('Roles & Permissions');

    // Non-super-admin admin sees admin sidebar links EXCEPT super-admin-only Roles & Permissions
    $this->actingAs($this->platformAdmin)
        ->get(route('admin-dashboard'))
        ->assertSuccessful()
        ->assertSee('Institutes')
        ->assertSee('Menus')
        ->assertDontSee('Roles & Permissions');

    // Institute sidebar renders institute navigation from DB
    $this->actingAs($this->instituteAAdmin)
        ->get('http://icaeduskillls.sclms.local/')
        ->assertSuccessful()
        ->assertSee('Centers')
        ->assertSee('Trainers')
        ->assertSee('Courses')
        ->assertSee('Modules')
        ->assertSee('Students');

    // Website landing page renders dynamic main_header items (after logging out from subdomain)
    $this->post('http://sclms.local/logout');

    $this->get('http://sclms.local/')
        ->assertSuccessful()
        ->assertSee('Home')
        ->assertSee('About Us')
        ->assertSee('Features')
        ->assertSee('Contact');
});

test('only authorized superadmin middleware users can manage menus in administrator menu builder', function () {
    $this->actingAs($this->instituteAAdmin)
        ->get(route('admin-menus'))
        ->assertForbidden();

    $this->actingAs($this->superAdmin)
        ->get(route('admin-menus'))
        ->assertSuccessful()
        ->assertSee('Dynamic Menu Builder')
        ->assertSee('Admin Sidebar')
        ->assertSee('Institute Sidebar');
});

test('administrator can create, edit, build nested items, reorder, and delete menus', function () {
    // Open create page
    $this->actingAs($this->superAdmin)
        ->get(route('admin-add-menu'))
        ->assertSuccessful()
        ->assertSee('Add New Menu');

    // Create a custom menu for Institute A sidebar
    $createResponse = $this->actingAs($this->superAdmin)
        ->post(route('admin-create-menu'), [
            'name' => 'ICA Custom Quick Links',
            'machine_name' => 'ica_custom_quick_links',
            'scope' => Menu::SCOPE_INSTITUTE,
            'location' => Menu::LOCATION_SIDEBAR,
            'institute_id' => $this->instituteA->id,
            'roles' => ['institute-admin', 'trainer'],
            'status' => '1',
        ]);

    $menu = Menu::where('machine_name', 'ica_custom_quick_links')->firstOrFail();
    $createResponse->assertRedirect(route('admin-menu-builder', $menu->id));

    expect($menu->scope)->toBe('institute')
        ->and($menu->location)->toBe('sidebar')
        ->and($menu->institute_id)->toBe($this->instituteA->id)
        ->and($menu->roles)->toBe(['institute-admin', 'trainer']);

    // Add parent and child item with role restriction
    $this->actingAs($this->superAdmin)
        ->post(route('admin-create-menu-item'), [
            'menu_id' => $menu->id,
            'title' => 'Branch Operations',
            'url' => 'javascript:void(0);',
            'icon_class' => 'bx bx-briefcase',
            'roles' => ['institute-admin', 'trainer'],
            'status' => '1',
        ])
        ->assertRedirect(route('admin-menu-builder', $menu->id));

    $parentItem = MenuItem::where('menu_id', $menu->id)->where('title', 'Branch Operations')->firstOrFail();

    $this->actingAs($this->superAdmin)
        ->post(route('admin-create-menu-item'), [
            'menu_id' => $menu->id,
            'title' => 'Trainer Payouts',
            'url' => '/trainer-payouts',
            'roles' => ['trainer'],
            'status' => '1',
        ])
        ->assertRedirect(route('admin-menu-builder', $menu->id));

    $childItem = MenuItem::where('menu_id', $menu->id)->where('title', 'Trainer Payouts')->firstOrFail();

    // Drag-and-drop nested ordering endpoint nests child under parent
    $this->actingAs($this->superAdmin)
        ->postJson(route('admin-order-menu-item'), [
            'menu_id' => $menu->id,
            'order' => json_encode([
                [
                    'id' => $parentItem->id,
                    'children' => [
                        ['id' => $childItem->id],
                    ],
                ],
            ]),
        ])
        ->assertOk()
        ->assertJsonPath('success', true);

    $childItem->refresh();
    expect($childItem->parent_id)->toBe($parentItem->id)
        ->and($childItem->order)->toBe(0);

    // Update menu item visibility and details
    $this->actingAs($this->superAdmin)
        ->put(route('admin-update-menu-item'), [
            'id' => $childItem->id,
            'title' => 'Trainer Schedules Only',
            'url' => '/trainer-schedules',
            'roles' => ['trainer'],
            'status' => '1',
        ])
        ->assertRedirect(route('admin-menu-builder', $menu->id));

    expect($childItem->fresh()->title)->toBe('Trainer Schedules Only');

    // View & update menu settings
    $this->actingAs($this->superAdmin)
        ->get(route('admin-view-menu', $menu->id))
        ->assertSuccessful()
        ->assertSee('ICA Custom Quick Links');

    $this->actingAs($this->superAdmin)
        ->put(route('admin-update-menu'), [
            'id' => $menu->id,
            'name' => 'ICA Custom Quick Links Updated',
            'machine_name' => 'ica_custom_quick_links',
            'scope' => Menu::SCOPE_INSTITUTE,
            'location' => Menu::LOCATION_SIDEBAR,
            'institute_id' => $this->instituteA->id,
            'roles' => ['institute-admin', 'trainer'],
            'status' => '1',
        ])
        ->assertRedirect(route('admin-menus'));

    expect($menu->fresh()->name)->toBe('ICA Custom Quick Links Updated');

    // Delete item and delete menu
    $this->actingAs($this->superAdmin)
        ->delete(route('admin-delete-menu-item'), ['id' => $childItem->id])
        ->assertRedirect(route('admin-menu-builder', $menu->id));

    expect(MenuItem::find($childItem->id))->toBeNull();

    $this->actingAs($this->superAdmin)
        ->delete(route('admin-delete-menu'), ['id' => $menu->id])
        ->assertRedirect(route('admin-menus'));

    $this->assertSoftDeleted('menus', ['id' => $menu->id]);
});

test('institute, student, and global role visibility rules apply cleanly on sidebars and headers', function () {
    // Permission used on permission-gated item
    $publishPerm = Permission::firstOrCreate(['name' => 'view_audit_reports', 'guard_name' => 'web']);

    // 1. Institute A custom sidebar + header menu
    $instMenu = Menu::create([
        'name' => 'ICA Portal Extras',
        'machine_name' => 'ica_portal_extras',
        'scope' => Menu::SCOPE_INSTITUTE,
        'location' => Menu::LOCATION_BOTH,
        'institute_id' => $this->instituteA->id,
        'roles' => [],
        'status' => '1',
    ]);

    MenuItem::create([
        'menu_id' => $instMenu->id,
        'title' => 'ICA Trainer Hub',
        'url' => '/trainer-hub',
        'roles' => ['trainer'],
        'order' => 0,
        'status' => '1',
    ]);

    MenuItem::create([
        'menu_id' => $instMenu->id,
        'title' => 'ICA Audit Reports',
        'url' => '/audit-reports',
        'roles' => ['institute-admin'],
        'permission' => 'view_audit_reports',
        'order' => 1,
        'status' => '1',
    ]);

    // 2. Global header menu item visible ONLY to guests and trainers
    $mainHeader = Menu::where('machine_name', 'main_header')->firstOrFail();
    MenuItem::create([
        'menu_id' => $mainHeader->id,
        'title' => 'Public Prospectus',
        'url' => '/prospectus',
        'roles' => ['guest'],
        'order' => 10,
        'status' => '1',
    ]);
    MenuItem::create([
        'menu_id' => $mainHeader->id,
        'title' => 'Trainer Handbook',
        'url' => '/trainer-handbook',
        'roles' => ['trainer'],
        'order' => 11,
        'status' => '1',
    ]);

    // 3. Student-scoped sidebar + header menu
    $studentSidebar = Menu::where('machine_name', 'student_sidebar')->firstOrFail();
    MenuItem::create([
        'menu_id' => $studentSidebar->id,
        'title' => 'My Certificates',
        'url' => '/certificates',
        'roles' => ['student'],
        'order' => 5,
        'status' => '1',
    ]);
    MenuItem::create([
        'menu_id' => $studentSidebar->id,
        'title' => 'Admin Only Hidden Item',
        'url' => '/hidden-admin',
        'roles' => ['super-admin'],
        'order' => 6,
        'status' => '1',
    ]);

    $studentHeader = Menu::create([
        'name' => 'Student Portal Header',
        'machine_name' => 'student_portal_header',
        'scope' => Menu::SCOPE_STUDENT,
        'location' => Menu::LOCATION_HEADER,
        'institute_id' => $this->instituteA->id,
        'roles' => ['student'],
        'status' => '1',
    ]);
    MenuItem::create([
        'menu_id' => $studentHeader->id,
        'title' => 'Student Exam Corner',
        'url' => '/student/exams',
        'roles' => ['student'],
        'order' => 0,
        'status' => '1',
    ]);

    // Create Trainer and Student in Institute A
    $trainer = Trainer::factory()->withLogin()->create([
        'institute_id' => $this->instituteA->id,
        'name' => 'Faculty Roy',
    ]);
    $trainer->user->update(['institute_id' => $this->instituteA->id]);
    setPermissionsTeamId($this->instituteA->id);
    $trainer->user->assignRole('trainer');
    setPermissionsTeamId(null);

    $studentUser = User::factory()->create([
        'name' => 'Ananya Sen',
        'institute_id' => $this->instituteA->id,
    ]);
    setPermissionsTeamId($this->instituteA->id);
    $studentUser->assignRole('Student');
    setPermissionsTeamId(null);
    Student::create([
        'institute_id' => $this->instituteA->id,
        'user_id' => $studentUser->id,
        'code' => 'STU-MENU-01',
        'first_name' => 'Ananya',
        'last_name' => 'Sen',
        'status' => 'active',
    ]);

    // Guest sees Public Prospectus in website header, not Trainer Handbook or Student Exam Corner
    $this->get('http://sclms.local/')
        ->assertSuccessful()
        ->assertSee('Public Prospectus')
        ->assertDontSee('Trainer Handbook')
        ->assertDontSee('Student Exam Corner');

    // Trainer on Institute A sees ICA Trainer Hub in both sidebar & header navbar, NOT Audit Reports
    $this->actingAs($trainer->user)
        ->get('http://icaeduskillls.sclms.local/')
        ->assertSuccessful()
        ->assertSee('ICA Trainer Hub')
        ->assertDontSee('ICA Audit Reports');

    // Trainer on website sees Trainer Handbook, NOT Public Prospectus (guest-only)
    $this->actingAs($trainer->user)
        ->get('http://sclms.local/')
        ->assertSuccessful()
        ->assertSee('Trainer Handbook')
        ->assertDontSee('Public Prospectus');

    // Institute A Admin WITHOUT permission does NOT see ICA Audit Reports; AFTER granting permission, sees it
    $this->actingAs($this->instituteAAdmin)
        ->get('http://icaeduskillls.sclms.local/')
        ->assertSuccessful()
        ->assertDontSee('ICA Trainer Hub')
        ->assertDontSee('ICA Audit Reports');

    $this->instituteAAdmin->givePermissionTo($publishPerm);

    $this->actingAs($this->instituteAAdmin)
        ->get('http://icaeduskillls.sclms.local/')
        ->assertSuccessful()
        ->assertSee('ICA Audit Reports')
        ->assertDontSee('ICA Trainer Hub');

    // Institute B Admin on Institute B must NOT see Institute A's menu items
    $this->actingAs($this->instituteBAdmin)
        ->get('http://apex-learning.sclms.local/')
        ->assertSuccessful()
        ->assertDontSee('ICA Audit Reports')
        ->assertDontSee('ICA Trainer Hub');

    // Student on Institute A root portal renders dynamic student sidebar AND student header links, not admin-only items
    $this->actingAs($studentUser)
        ->get('http://icaeduskillls.sclms.local/')
        ->assertSuccessful()
        ->assertViewIs('student.index')
        ->assertSee('My Certificates')
        ->assertSee('Student Exam Corner')
        ->assertDontSee('Admin Only Hidden Item');
});
