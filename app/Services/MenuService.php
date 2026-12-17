<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class MenuService
{
    /**
     * Resolve visible sidebar items for the administrator panel.
     *
     * @return Collection<int, MenuItem>
     */
    public function getAdminSidebarItems(?User $user): Collection
    {
        return $this->collectVisibleItems(
            scopes: [Menu::SCOPE_GLOBAL],
            locations: [Menu::LOCATION_SIDEBAR, Menu::LOCATION_BOTH],
            user: $user,
            instituteId: null,
            preferredFirstMachineName: 'admin_sidebar',
        );
    }

    /**
     * Resolve visible sidebar items for an institute portal.
     *
     * @return Collection<int, MenuItem>
     */
    public function getInstituteSidebarItems(?User $user, ?int $instituteId): Collection
    {
        return $this->collectVisibleItems(
            scopes: [Menu::SCOPE_INSTITUTE],
            locations: [Menu::LOCATION_SIDEBAR, Menu::LOCATION_BOTH],
            user: $user,
            instituteId: $instituteId,
            preferredFirstMachineName: 'institute_sidebar',
        );
    }

    /**
     * Resolve visible sidebar items for the student learning portal.
     *
     * @return Collection<int, MenuItem>
     */
    public function getStudentSidebarItems(?User $user, ?int $instituteId): Collection
    {
        return $this->collectVisibleItems(
            scopes: [Menu::SCOPE_STUDENT],
            locations: [Menu::LOCATION_SIDEBAR, Menu::LOCATION_BOTH],
            user: $user,
            instituteId: $instituteId,
            preferredFirstMachineName: 'student_sidebar',
        );
    }

    /**
     * Resolve visible header menu items for website, institute landing, and student headers.
     *
     * @return Collection<int, MenuItem>
     */
    public function getHeaderMenuItems(?User $user, ?int $instituteId): Collection
    {
        $scopes = [Menu::SCOPE_GLOBAL];

        if ($instituteId !== null) {
            $scopes[] = Menu::SCOPE_INSTITUTE;
        }

        if ($user !== null && $user->isStudent()) {
            $scopes[] = Menu::SCOPE_STUDENT;
        }

        return $this->collectVisibleItems(
            scopes: $scopes,
            locations: [Menu::LOCATION_HEADER, Menu::LOCATION_BOTH],
            user: $user,
            instituteId: $instituteId,
            preferredFirstMachineName: 'main_header',
        );
    }

    /**
     * Resolve visible custom header links for the backend dashboard top navbar.
     *
     * @return Collection<int, MenuItem>
     */
    public function getDashboardNavbarItems(?User $user, string $portalScope, ?int $instituteId = null): Collection
    {
        $scopes = $portalScope === Menu::SCOPE_INSTITUTE
            ? ($user !== null && $user->isStudent() ? [Menu::SCOPE_INSTITUTE, Menu::SCOPE_STUDENT] : [Menu::SCOPE_INSTITUTE])
            : [Menu::SCOPE_GLOBAL];

        $excluded = $portalScope === Menu::SCOPE_GLOBAL ? ['main_header'] : [];

        return $this->collectVisibleItems(
            scopes: $scopes,
            locations: [Menu::LOCATION_HEADER, Menu::LOCATION_BOTH],
            user: $user,
            instituteId: $instituteId,
            preferredFirstMachineName: null,
            excludedMachineNames: $excluded,
        );
    }

    /**
     * Query matching active menus and collect the user-visible item hierarchy.
     *
     * @param  list<string>  $scopes
     * @param  list<string>  $locations
     * @param  list<string>  $excludedMachineNames
     * @return Collection<int, MenuItem>
     */
    private function collectVisibleItems(
        array $scopes,
        array $locations,
        ?User $user,
        ?int $instituteId,
        ?string $preferredFirstMachineName = null,
        array $excludedMachineNames = [],
    ): Collection {
        try {
            if (! Schema::hasTable('menus') || ! Schema::hasTable('menu_items')) {
                return collect();
            }

            $query = Menu::query()
                ->active()
                ->whereIn('scope', $scopes)
                ->whereIn('location', $locations)
                ->where(function ($q) use ($instituteId): void {
                    $q->whereNull('institute_id');
                    if ($instituteId !== null) {
                        $q->orWhere('institute_id', $instituteId);
                    }
                })
                ->with(['parentItems.childrenRecursive']);

            if ($excludedMachineNames !== []) {
                $query->whereNotIn('machine_name', $excludedMachineNames);
            }

            $menus = $query->orderBy('id')->get();

            if ($menus->isEmpty()) {
                return collect();
            }

            $sortedMenus = $menus->sortBy(function (Menu $menu) use ($preferredFirstMachineName): string {
                $isPreferred = $preferredFirstMachineName !== null && $menu->machine_name === $preferredFirstMachineName ? '0' : '1';
                $scopeOrder = match ($menu->scope) {
                    Menu::SCOPE_GLOBAL => '0',
                    Menu::SCOPE_INSTITUTE => '1',
                    Menu::SCOPE_STUDENT => '2',
                    default => '9',
                };
                $tenantPriority = $menu->institute_id === null ? '0' : '1';

                return $isPreferred.'_'.$scopeOrder.'_'.$tenantPriority.'_'.str_pad((string) $menu->id, 10, '0', STR_PAD_LEFT);
            })->values();

            $items = collect();

            foreach ($sortedMenus as $menu) {
                foreach ($menu->visibleTreeFor($user) as $visibleItem) {
                    $items->push($visibleItem);
                }
            }

            return $items;
        } catch (\Throwable) {
            return collect();
        }
    }
}
