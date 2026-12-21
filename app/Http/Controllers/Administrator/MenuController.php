<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Institute;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class MenuController extends Controller
{
    /**
     * Display the dynamic menus management table.
     */
    public function index(Request $request): View
    {
        $query = Menu::query()
            ->with('institute')
            ->withCount('items');

        $scope = $request->input('scope');
        if (is_string($scope) && in_array($scope, array_keys(Menu::scopeLabels()), true)) {
            $query->where('scope', $scope);
        }

        $location = $request->input('location');
        if (is_string($location) && in_array($location, array_keys(Menu::locationLabels()), true)) {
            $query->where('location', $location);
        }

        $search = $request->input('search');
        if (is_string($search) && trim($search) !== '') {
            $term = trim($search);
            $query->where(function ($q) use ($term): void {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('machine_name', 'like', "%{$term}%");
            });
        }

        $menus = $query->orderBy('id')->get();
        $scopeLabels = Menu::scopeLabels();
        $locationLabels = Menu::locationLabels();

        return view('administrator.menus.index', compact('menus', 'scopeLabels', 'locationLabels'));
    }

    /**
     * Show the create menu form.
     */
    public function add(): View
    {
        $institutes = Institute::query()->orderBy('name')->get(['id', 'name', 'subdomain']);
        $availableRoles = $this->availableRoleOptions();
        $scopeLabels = Menu::scopeLabels();
        $locationLabels = Menu::locationLabels();

        return view('administrator.menus.add', compact('institutes', 'availableRoles', 'scopeLabels', 'locationLabels'));
    }

    /**
     * Persist a newly created menu and redirect to its builder.
     */
    public function create(Request $request): RedirectResponse
    {
        $validated = $this->validateMenuPayload($request);
        $menu = Menu::create($this->buildMenuData($validated));

        return redirect()->route('admin-menu-builder', $menu->id)
            ->with('success', 'Menu created successfully. Add menu items below.');
    }

    /**
     * Show the edit menu form.
     */
    public function show(int $id): View
    {
        $menu = Menu::query()->findOrFail($id);
        $institutes = Institute::query()->orderBy('name')->get(['id', 'name', 'subdomain']);
        $availableRoles = $this->availableRoleOptions();
        $scopeLabels = Menu::scopeLabels();
        $locationLabels = Menu::locationLabels();

        return view('administrator.menus.show', compact('menu', 'institutes', 'availableRoles', 'scopeLabels', 'locationLabels'));
    }

    /**
     * Update an existing menu configuration.
     */
    public function update(Request $request): RedirectResponse
    {
        $menu = Menu::query()->findOrFail((int) $request->input('id'));
        $validated = $this->validateMenuPayload($request, $menu->id);
        $menu->update($this->buildMenuData($validated));

        return redirect()->route('admin-menus')
            ->with('success', 'Menu updated successfully.');
    }

    /**
     * Delete an existing menu.
     */
    public function delete(Request $request): RedirectResponse
    {
        $request->validate([
            'id' => ['required', 'integer', 'exists:menus,id'],
        ]);

        $menu = Menu::query()->findOrFail((int) $request->input('id'));
        $menu->delete();

        return redirect()->route('admin-menus')
            ->with('success', 'Menu deleted successfully.');
    }

    /**
     * Display the drag-and-drop builder and role visibility editor for a menu.
     */
    public function builder(int $id): View
    {
        $menu = Menu::query()
            ->with(['institute', 'parentItems.childrenRecursive'])
            ->findOrFail($id);

        $availableRoles = $this->availableRoleOptions();
        $permissions = Permission::query()->orderBy('name')->pluck('name')->unique()->values()->all();
        $availableRoutes = $this->availableRoutePresets();
        $scopeLabels = Menu::scopeLabels();
        $locationLabels = Menu::locationLabels();

        return view('administrator.menus.builder', compact(
            'menu',
            'availableRoles',
            'permissions',
            'availableRoutes',
            'scopeLabels',
            'locationLabels',
        ));
    }

    /**
     * Add a new menu item under the target menu.
     */
    public function createItem(Request $request): RedirectResponse
    {
        $validated = $this->validateMenuItemPayload($request, isCreate: true);
        $menuId = (int) $validated['menu_id'];
        $parentId = isset($validated['parent_id']) ? (int) $validated['parent_id'] : null;

        if ($parentId !== null) {
            MenuItem::query()
                ->where('id', $parentId)
                ->where('menu_id', $menuId)
                ->firstOrFail();
        }

        $nextOrder = (int) MenuItem::query()
            ->where('menu_id', $menuId)
            ->when(
                $parentId !== null,
                fn ($q) => $q->where('parent_id', $parentId),
                fn ($q) => $q->whereNull('parent_id')
            )
            ->max('order');

        $payload = $this->buildMenuItemData($validated);
        $payload['menu_id'] = $menuId;
        $payload['parent_id'] = $parentId;
        $payload['order'] = $nextOrder + 1;

        MenuItem::create($payload);

        return redirect()->route('admin-menu-builder', $menuId)
            ->with('success', 'Menu item added successfully.');
    }

    /**
     * Update an existing menu item configuration and role visibility.
     */
    public function updateItem(Request $request): RedirectResponse
    {
        $item = MenuItem::query()->findOrFail((int) $request->input('id'));
        $validated = $this->validateMenuItemPayload($request, isCreate: false);

        $item->update($this->buildMenuItemData($validated));

        return redirect()->route('admin-menu-builder', $item->menu_id)
            ->with('success', 'Menu item updated successfully.');
    }

    /**
     * Remove a menu item and its nested children.
     */
    public function deleteItem(Request $request): RedirectResponse
    {
        $request->validate([
            'id' => ['required', 'integer', 'exists:menu_items,id'],
        ]);

        $item = MenuItem::query()->findOrFail((int) $request->input('id'));
        $menuId = $item->menu_id;
        $item->delete();

        return redirect()->route('admin-menu-builder', $menuId)
            ->with('success', 'Menu item deleted successfully.');
    }

    /**
     * Save nested ordering and hierarchy of items within a menu.
     */
    public function orderItems(Request $request): JsonResponse
    {
        $rawOrder = $request->input('order');
        $decoded = is_string($rawOrder) ? json_decode($rawOrder, true) : $rawOrder;

        if (! is_array($decoded)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid menu hierarchy payload.',
            ], 422);
        }

        $menuId = $request->filled('menu_id') ? (int) $request->input('menu_id') : null;

        DB::transaction(function () use ($decoded, $menuId): void {
            $this->persistTreeOrder($decoded, null, $menuId);
        });

        return response()->json([
            'success' => true,
            'message' => 'Menu order saved successfully.',
        ]);
    }

    /**
     * Recursively persist parent relationships and sequential order indices.
     *
     * @param  array<int, mixed>  $nodes
     */
    private function persistTreeOrder(array $nodes, ?int $parentId, ?int $menuId): void
    {
        $position = 0;

        foreach ($nodes as $node) {
            if (! is_array($node) || ! isset($node['id']) || ! is_numeric($node['id'])) {
                continue;
            }

            $itemId = (int) $node['id'];
            if ($parentId !== null && $itemId === $parentId) {
                continue;
            }

            $query = MenuItem::query()->where('id', $itemId);
            if ($menuId !== null) {
                $query->where('menu_id', $menuId);
            }

            $item = $query->first();
            if ($item === null) {
                continue;
            }

            $item->update([
                'parent_id' => $parentId,
                'order' => $position++,
            ]);

            if (isset($node['children']) && is_array($node['children'])) {
                $this->persistTreeOrder($node['children'], $item->id, $menuId ?? $item->menu_id);
            }
        }
    }

    /**
     * Validate menu creation or update input.
     *
     * @return array<string, mixed>
     */
    private function validateMenuPayload(Request $request, ?int $ignoreMenuId = null): array
    {
        $machineSlug = Str::slug((string) ($request->input('machine_name') ?: $request->input('name', '')), '_');
        $request->merge(['machine_name' => $machineSlug]);

        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'machine_name' => [
                'required',
                'string',
                'max:150',
                'alpha_dash',
                Rule::unique('menus', 'machine_name')->ignore($ignoreMenuId),
            ],
            'scope' => ['required', Rule::in(array_keys(Menu::scopeLabels()))],
            'location' => ['required', Rule::in(array_keys(Menu::locationLabels()))],
            'institute_id' => ['nullable', 'integer', 'exists:institutes,id'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', 'max:60'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['0', '1', 0, 1])],
        ]);
    }

    /**
     * Build clean Menu attribute array from validated input.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildMenuData(array $validated): array
    {
        $scope = (string) $validated['scope'];
        $instituteId = $scope === Menu::SCOPE_GLOBAL || empty($validated['institute_id'])
            ? null
            : (int) $validated['institute_id'];

        return [
            'name' => (string) $validated['name'],
            'machine_name' => (string) $validated['machine_name'],
            'scope' => $scope,
            'location' => (string) $validated['location'],
            'institute_id' => $instituteId,
            'roles' => $this->normalizeRoleInput($validated['roles'] ?? []),
            'description' => isset($validated['description']) ? (string) $validated['description'] : null,
            'status' => (string) $validated['status'] === '1' ? '1' : '0',
        ];
    }

    /**
     * Validate menu item creation or update input.
     *
     * @return array<string, mixed>
     */
    private function validateMenuItemPayload(Request $request, bool $isCreate): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:150'],
            'url' => ['nullable', 'string', 'max:500'],
            'route_name' => ['nullable', 'string', 'max:150'],
            'active_patterns' => ['nullable', 'string', 'max:500'],
            'type' => ['nullable', Rule::in(['link', 'header'])],
            'target' => ['nullable', Rule::in(['_self', '_blank'])],
            'icon_class' => ['nullable', 'string', 'max:150'],
            'custom_class' => ['nullable', 'string', 'max:150'],
            'custom_id' => ['nullable', 'string', 'max:150'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', 'max:60'],
            'permission' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', Rule::in(['0', '1', 0, 1])],
        ];

        if ($isCreate) {
            $rules['menu_id'] = ['required', 'integer', 'exists:menus,id'];
            $rules['parent_id'] = ['nullable', 'integer', 'exists:menu_items,id'];
        } else {
            $rules['id'] = ['required', 'integer', 'exists:menu_items,id'];
        }

        return $request->validate($rules);
    }

    /**
     * Build clean MenuItem attribute array from validated input.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildMenuItemData(array $validated): array
    {
        $rawPatterns = isset($validated['active_patterns']) ? (string) $validated['active_patterns'] : '';
        $patterns = array_values(array_filter(array_map(
            static fn (string $pattern): string => trim($pattern),
            explode(',', $rawPatterns)
        ), static fn (string $pattern): bool => $pattern !== ''));

        $routeName = isset($validated['route_name']) && trim((string) $validated['route_name']) !== ''
            ? trim((string) $validated['route_name'])
            : null;

        $permission = isset($validated['permission']) && trim((string) $validated['permission']) !== ''
            ? trim((string) $validated['permission'])
            : null;

        return [
            'title' => (string) $validated['title'],
            'url' => isset($validated['url']) && trim((string) $validated['url']) !== '' ? trim((string) $validated['url']) : null,
            'route_name' => $routeName,
            'active_patterns' => $patterns !== [] ? $patterns : null,
            'type' => (string) ($validated['type'] ?? 'link'),
            'target' => (string) ($validated['target'] ?? '_self'),
            'icon_class' => isset($validated['icon_class']) && trim((string) $validated['icon_class']) !== '' ? trim((string) $validated['icon_class']) : null,
            'custom_class' => isset($validated['custom_class']) && trim((string) $validated['custom_class']) !== '' ? trim((string) $validated['custom_class']) : null,
            'custom_id' => isset($validated['custom_id']) && trim((string) $validated['custom_id']) !== '' ? trim((string) $validated['custom_id']) : null,
            'roles' => $this->normalizeRoleInput($validated['roles'] ?? []),
            'permission' => $permission,
            'status' => isset($validated['status']) && (string) $validated['status'] === '0' ? '0' : '1',
        ];
    }

    /**
     * Normalize role input strings into clean deduplicated lowercase names.
     *
     * @param  array<int, mixed>  $roles
     * @return list<string>
     */
    private function normalizeRoleInput(array $roles): array
    {
        return array_values(array_unique(array_filter(array_map(
            static fn (mixed $role): string => strtolower(trim(is_scalar($role) ? (string) $role : '')),
            $roles
        ), static fn (string $role): bool => $role !== '')));
    }

    /**
     * Collect distinct selectable role identifiers from the roles table and platform defaults.
     *
     * @return array<string, string>
     */
    private function availableRoleOptions(): array
    {
        $defaults = [
            'super-admin',
            'admin',
            'institute-admin',
            'center',
            'trainer',
            'teacher',
            'student',
            'user',
            'moderator',
            'guest',
        ];

        $dbRoles = Role::query()
            ->pluck('name')
            ->map(static fn (mixed $name): string => strtolower(trim(is_scalar($name) ? (string) $name : '')))
            ->filter(static fn (string $name): bool => $name !== '')
            ->all();

        $merged = array_values(array_unique(array_merge($defaults, $dbRoles)));
        $options = [];

        foreach ($merged as $roleKey) {
            $options[$roleKey] = $roleKey === 'guest'
                ? 'Guest (Public Visitor)'
                : Str::headline($roleKey);
        }

        return $options;
    }

    /**
     * Provide curated route presets to simplify linking LMS endpoints in the builder.
     *
     * @return array<string, string>
     */
    private function availableRoutePresets(): array
    {
        return [
            '' => '-- Custom URL Only --',
            'website' => 'Public Website Home (website)',
            'login' => 'Login Page (login)',
            'my-profile' => 'My Profile - Main (my-profile)',
            'admin-dashboard' => 'Admin Dashboard (admin-dashboard)',
            'admin-institutes' => 'Admin Institutes (admin-institutes)',
            'admin-pages' => 'Admin Pages (admin-pages)',
            'admin-menus' => 'Admin Menus (admin-menus)',
            'admin-roles' => 'Admin Roles (admin-roles)',
            'admin-permissions' => 'Admin Permissions (admin-permissions)',
            'admin-settings' => 'Admin Settings (admin-settings)',
            'institute-dashboard' => 'Institute Dashboard (institute-dashboard)',
            'institute-centers' => 'Institute Centers (institute-centers)',
            'institute-trainers' => 'Institute Trainers (institute-trainers)',
            'institute-courses' => 'Institute Courses (institute-courses)',
            'institute-modules' => 'Institute Modules (institute-modules)',
            'institute-students' => 'Institute Students (institute-students)',
            'institute-profile' => 'Institute/Student My Profile (institute-profile)',
            'student-dashboard' => 'Student Dashboard (student-dashboard)',
        ];
    }
}
