@php
    $sidebarUser = $loggedInUser ?? auth()->user();
    $routeInstitute = request()->route('institute');
    $subdomainParam = ($currentInstitute ?? null)?->subdomain
        ?? request()->institute()?->subdomain
        ?? $sidebarUser?->institute?->subdomain
        ?? ($routeInstitute instanceof \App\Models\Institute ? $routeInstitute->subdomain : (is_string($routeInstitute) ? $routeInstitute : null));
    $sidebarInstituteId = $institute_id
        ?? ($currentInstitute ?? null)?->id
        ?? request()->instituteId()
        ?? $sidebarUser?->institute_id;
    $dynamicInstituteMenuItems = app(\App\Services\MenuService::class)->getInstituteSidebarItems(
        $sidebarUser,
        $sidebarInstituteId !== null ? (int) $sidebarInstituteId : null
    );
@endphp

<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
   <div class="app-brand demo">
      <a href="{{ $subdomainParam ? route('institute-dashboard', ['institute' => $subdomainParam]) : route('admin-dashboard') }}" class="app-brand-link">
      </a>
      <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
         <i class="bx bx-chevron-left bx-sm align-middle"></i>
      </a>
   </div>
   <div class="menu-inner-shadow"></div>
   <ul class="menu-inner py-1">
      @include('components.menus.sneat_sidebar_items', [
          'items' => $dynamicInstituteMenuItems,
          'subdomainParam' => $subdomainParam,
      ])
   </ul>
</aside>
<!-- / Menu -->
