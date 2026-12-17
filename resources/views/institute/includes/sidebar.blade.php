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
      @php
         $subdomainParam = $currentInstitute->subdomain ?? request()->institute()?->subdomain ?? $loggedInUser->institute?->subdomain ?? (is_object(request()->route('institute')) ? request()->route('institute')->subdomain : request()->route('institute'));
      @endphp
      <li class="menu-header small text-uppercase"><span class="menu-header-text">Apparence</span></li>
      <li class="menu-item {{ request()->routeIs('institute-centers*') || request()->routeIs('institute-add-center') || request()->routeIs('institute-view-center') || request()->routeIs('institute-trash-centers') ? 'active' : '' }}">
         <a href="{{ route('institute-centers', ['institute' => $subdomainParam]) }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-building-house"></i>
            <div data-i18n="Centers">Centers</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('institute-trainers*') || request()->routeIs('institute-add-trainer') || request()->routeIs('institute-view-trainer') || request()->routeIs('institute-trash-trainers') ? 'active' : '' }}">
         <a href="{{ route('institute-trainers', ['institute' => $subdomainParam]) }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-id-card"></i>
            <div data-i18n="Trainers">Trainers</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('institute-courses*') || request()->routeIs('institute-add-course') || request()->routeIs('institute-view-course') || request()->routeIs('institute-trash-courses') ? 'active' : '' }}">
         <a href="{{ route('institute-courses', ['institute' => $subdomainParam]) }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-book"></i>
            <div data-i18n="Courses">Courses</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('institute-modules*') || request()->routeIs('institute-add-module') || request()->routeIs('institute-view-module') || request()->routeIs('institute-trash-modules') ? 'active' : '' }}">
         <a href="{{ route('institute-modules', ['institute' => $subdomainParam]) }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-layer"></i>
            <div data-i18n="Modules">Modules</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('institute-students', ['institute' => $subdomainParam]) }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-user"></i>
            <div data-i18n="Students">Students</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-settings') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-cog"></i>
            <div data-i18n="Settings">Settings</div>
         </a>
      </li>
   </ul>
</aside>
<!-- / Menu -->