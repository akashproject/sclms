<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Seed default dynamic menus for global, institute, and student sidebars and headers.
     */
    public function run(): void
    {
        $definitions = [
            [
                'machine_name' => 'admin_sidebar',
                'name' => 'Admin Sidebar',
                'scope' => Menu::SCOPE_GLOBAL,
                'location' => Menu::LOCATION_SIDEBAR,
                'roles' => ['super-admin', 'admin'],
                'description' => 'Primary sidebar menu for Super Admin and Administrator portals.',
                'items' => [
                    [
                        'title' => 'Dashboard',
                        'route_name' => 'admin-dashboard',
                        'active_patterns' => ['admin-dashboard'],
                        'icon_class' => 'bx bx-home-circle',
                        'roles' => ['super-admin', 'admin'],
                    ],
                    [
                        'title' => 'Visit Site',
                        'route_name' => 'website',
                        'url' => '/',
                        'icon_class' => 'bx bx-globe',
                        'roles' => ['super-admin', 'admin'],
                    ],
                    [
                        'title' => 'Appearance',
                        'type' => 'header',
                        'roles' => ['super-admin', 'admin'],
                    ],
                    [
                        'title' => 'Institutes',
                        'route_name' => 'admin-institutes',
                        'active_patterns' => ['admin-institutes*', 'institute.*'],
                        'icon_class' => 'bx bx-building',
                        'roles' => ['super-admin', 'admin'],
                    ],
                    [
                        'title' => 'Pages',
                        'route_name' => 'admin-pages',
                        'active_patterns' => ['admin-pages*'],
                        'icon_class' => 'bx bx-file',
                        'roles' => ['super-admin', 'admin'],
                    ],
                    [
                        'title' => 'Settings',
                        'route_name' => 'admin-settings',
                        'active_patterns' => ['admin-settings'],
                        'icon_class' => 'bx bx-cog',
                        'roles' => ['super-admin', 'admin'],
                    ],
                    [
                        'title' => 'Menus',
                        'route_name' => 'admin-menus',
                        'active_patterns' => ['admin-menus', 'admin-add-menu', 'admin-view-menu', 'admin-menu-builder'],
                        'icon_class' => 'bx bx-list-ul',
                        'roles' => ['super-admin', 'admin'],
                    ],
                    [
                        'title' => 'Roles & Permissions',
                        'url' => 'javascript:void(0);',
                        'active_patterns' => ['admin-roles', 'admin-permissions'],
                        'icon_class' => 'bx bx-check-shield',
                        'roles' => ['super-admin'],
                        'children' => [
                            [
                                'title' => 'Roles',
                                'route_name' => 'admin-roles',
                                'active_patterns' => ['admin-roles'],
                                'roles' => ['super-admin'],
                            ],
                            [
                                'title' => 'Permissions',
                                'route_name' => 'admin-permissions',
                                'active_patterns' => ['admin-permissions'],
                                'roles' => ['super-admin'],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'machine_name' => 'institute_sidebar',
                'name' => 'Institute Sidebar',
                'scope' => Menu::SCOPE_INSTITUTE,
                'location' => Menu::LOCATION_SIDEBAR,
                'roles' => [],
                'description' => 'Default sidebar navigation for institute portals.',
                'items' => [
                    [
                        'title' => 'Dashboard',
                        'route_name' => 'institute-dashboard',
                        'url' => '/administrator',
                        'active_patterns' => ['institute-dashboard'],
                        'icon_class' => 'bx bx-home-circle',
                        'roles' => [],
                    ],
                    [
                        'title' => 'Visit Site',
                        'route_name' => 'website',
                        'url' => '/',
                        'icon_class' => 'bx bx-globe',
                        'roles' => [],
                    ],
                    [
                        'title' => 'Apparence',
                        'type' => 'header',
                        'roles' => [],
                    ],
                    [
                        'title' => 'Centers',
                        'route_name' => 'institute-centers',
                        'active_patterns' => ['institute-centers*', 'institute-add-center', 'institute-view-center', 'institute-trash-centers'],
                        'icon_class' => 'bx bx-building-house',
                        'roles' => [],
                    ],
                    [
                        'title' => 'Trainers',
                        'route_name' => 'institute-trainers',
                        'active_patterns' => ['institute-trainers*', 'institute-add-trainer', 'institute-view-trainer', 'institute-trash-trainers'],
                        'icon_class' => 'bx bx-id-card',
                        'roles' => [],
                    ],
                    [
                        'title' => 'Courses',
                        'route_name' => 'institute-courses',
                        'active_patterns' => ['institute-courses*', 'institute-add-course', 'institute-view-course', 'institute-trash-courses'],
                        'icon_class' => 'bx bx-book',
                        'roles' => [],
                    ],
                    [
                        'title' => 'Modules',
                        'route_name' => 'institute-modules',
                        'active_patterns' => ['institute-modules*', 'institute-add-module', 'institute-view-module', 'institute-trash-modules'],
                        'icon_class' => 'bx bx-layer',
                        'roles' => [],
                    ],
                    [
                        'title' => 'Students',
                        'route_name' => 'institute-students',
                        'active_patterns' => ['institute-students*', 'institute-add-student', 'institute-view-student', 'institute-trash-students'],
                        'icon_class' => 'bx bx-user',
                        'roles' => [],
                    ],
                    [
                        'title' => 'Settings',
                        'route_name' => 'admin-settings',
                        'active_patterns' => ['admin-settings'],
                        'icon_class' => 'bx bx-cog',
                        'roles' => ['super-admin', 'admin'],
                    ],
                ],
            ],
            [
                'machine_name' => 'student_sidebar',
                'name' => 'Student Portal Sidebar',
                'scope' => Menu::SCOPE_STUDENT,
                'location' => Menu::LOCATION_SIDEBAR,
                'roles' => ['student'],
                'description' => 'Sidebar navigation inside the student learning portal.',
                'items' => [
                    [
                        'title' => 'Dashboard',
                        'route_name' => 'institute-dashboard',
                        'url' => '/',
                        'active_patterns' => ['institute-dashboard', 'student-dashboard'],
                        'icon_class' => 'bx bx-home-circle',
                        'roles' => ['student'],
                    ],
                    [
                        'title' => 'Courses',
                        'route_name' => 'institute-courses',
                        'url' => '/courses',
                        'active_patterns' => ['institute-courses', 'student-courses*'],
                        'icon_class' => 'fa-solid fa-book-open',
                        'roles' => ['student'],
                    ],
                    [
                        'title' => 'My Profile',
                        'route_name' => 'institute-profile',
                        'url' => '/my-profile',
                        'active_patterns' => ['institute-profile', 'my-profile'],
                        'icon_class' => 'bx bx-user',
                        'roles' => ['student'],
                    ],
                ],
            ],
            [
                'machine_name' => 'main_header',
                'name' => 'Main Header Menu',
                'scope' => Menu::SCOPE_GLOBAL,
                'location' => Menu::LOCATION_HEADER,
                'roles' => [],
                'description' => 'Primary top header navigation bar across public pages and portals.',
                'items' => [
                    [
                        'title' => 'Home',
                        'route_name' => 'website',
                        'url' => '#',
                        'active_patterns' => ['website'],
                        'roles' => [],
                    ],
                    [
                        'title' => 'About Us',
                        'url' => '#',
                        'roles' => [],
                    ],
                    [
                        'title' => 'Features',
                        'url' => '#',
                        'roles' => [],
                    ],
                    [
                        'title' => 'Contact',
                        'url' => '#',
                        'roles' => [],
                    ],
                ],
            ],
        ];

        foreach ($definitions as $definition) {
            $menu = Menu::firstOrCreate(
                ['machine_name' => $definition['machine_name']],
                [
                    'name' => $definition['name'],
                    'scope' => $definition['scope'],
                    'location' => $definition['location'],
                    'institute_id' => null,
                    'roles' => $definition['roles'],
                    'description' => $definition['description'],
                    'status' => '1',
                ]
            );

            if ($menu->items()->exists()) {
                continue;
            }

            $this->seedItems($menu, $definition['items']);
        }
    }

    /**
     * Recursively create seeded menu items for a menu.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    private function seedItems(Menu $menu, array $items, ?int $parentId = null): void
    {
        foreach (array_values($items) as $index => $itemData) {
            $children = $itemData['children'] ?? [];
            unset($itemData['children']);

            $item = MenuItem::create([
                'menu_id' => $menu->id,
                'parent_id' => $parentId,
                'title' => (string) $itemData['title'],
                'url' => $itemData['url'] ?? null,
                'route_name' => $itemData['route_name'] ?? null,
                'active_patterns' => $itemData['active_patterns'] ?? null,
                'type' => (string) ($itemData['type'] ?? 'link'),
                'target' => (string) ($itemData['target'] ?? '_self'),
                'icon_class' => $itemData['icon_class'] ?? null,
                'custom_class' => $itemData['custom_class'] ?? null,
                'custom_id' => $itemData['custom_id'] ?? null,
                'roles' => $itemData['roles'] ?? [],
                'permission' => $itemData['permission'] ?? null,
                'order' => $index,
                'status' => (string) ($itemData['status'] ?? '1'),
            ]);

            if (is_array($children) && $children !== []) {
                $this->seedItems($menu, $children, $item->id);
            }
        }
    }
}
