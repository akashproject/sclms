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
      <li class="menu-item active">
         <a href="{{ route('admin-dashboard') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home-circle"></i>
            <div data-i18n="Analytics">Dashboard</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('website') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-globe"></i>
            <div data-i18n="globe">Visit Site</div>
         </a>
      </li>
      <li class="menu-header small text-uppercase"><span class="menu-header-text">Apparence</span></li>
      <li class="menu-item {{ request()->routeIs('admin-institutes*') || request()->routeIs('institute.*') ? 'active' : '' }}">
         <a href="{{ route('admin-institutes') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-building"></i>
            <div data-i18n="Institutes">Institutes</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-pages*') ? 'active' : '' }}">
         <a href="{{ route('admin-pages') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="Page">Pages</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-settings') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-cog"></i>
            <div data-i18n="Settings">Settings</div>
         </a>
      </li>
      <li
         class="menu-item {{ request()->routeIs('admin-menus') || request()->routeIs('admin-add-menu') || request()->routeIs('admin-view-menu') || request()->routeIs('admin-menu-builder') ? 'active' : '' }}">
         <a href="{{ route('admin-menus') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-list-ul"></i>
            <div data-i18n="Menus">Menus</div>
         </a>
      </li>
      @if(auth()->user()->hasRole('super-admin'))
         <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
               <i class="menu-icon icon-base bx bx-check-shield"></i>
               <div data-i18n="Roles &amp; Permissions">Roles &amp; Permissions</div>
            </a>
            <ul class="menu-sub">
               <li class="menu-item">
                  <a href="{{ route('admin-roles') }}" class="menu-link">
                     <div data-i18n="Roles">Roles</div>
                  </a>
               </li>
               <li class="menu-item">
                  <a href="{{ route('admin-permissions') }}" class="menu-link">
                     <div data-i18n="Permission">Permissions</div>
                  </a>
               </li>
            </ul>
         </li>
      @endif
   </ul>
</aside>
<!-- / Menu -->