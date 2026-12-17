@php
    $sidebarUser = $loggedInUser ?? auth()->user();
    $dynamicAdminMenuItems = app(\App\Services\MenuService::class)->getAdminSidebarItems($sidebarUser);
@endphp

<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
   <div class="app-brand demo">
      <a href="{{ route('admin-dashboard') }}" class="app-brand-link">
      </a>
      <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
         <i class="bx bx-chevron-left bx-sm align-middle"></i>
      </a>
   </div>
   <div class="menu-inner-shadow"></div>
   <ul class="menu-inner py-1">
      @include('components.menus.sneat_sidebar_items', [
          'items' => $dynamicAdminMenuItems,
          'subdomainParam' => null,
      ])
   </ul>
</aside>
<!-- / Menu -->
