@php
    $headerUser = $loggedInUser ?? auth()->user();
    $routeInstitute = request()->route('institute');
    $headerSubdomain = ($currentInstitute ?? null)?->subdomain
        ?? request()->institute()?->subdomain
        ?? $headerUser?->institute?->subdomain
        ?? ($routeInstitute instanceof \App\Models\Institute ? $routeInstitute->subdomain : (is_string($routeInstitute) ? $routeInstitute : null));
    $headerInstituteId = ($institute_id ?? null)
        ?? ($currentInstitute ?? null)?->id
        ?? request()->instituteId()
        ?? $headerUser?->institute_id;
    $dynamicHeaderMenuItems = app(\App\Services\MenuService::class)->getHeaderMenuItems(
        $headerUser,
        $headerInstituteId !== null ? (int) $headerInstituteId : null
    );
@endphp

<header>
    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold text-primary-dark" href="{{ route('website') }}">
                <img src="{{ asset('/assets/logo.png') }}" alt="Logo" width="100">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav fw-medium">
                    @include('components.menus.header_items', [
                        'items' => $dynamicHeaderMenuItems,
                        'subdomainParam' => $headerSubdomain,
                    ])
                </ul>
            </div>
            <a href="javascript:void(0)" class="btn btn-outline-primary-dark rounded-pill px-4">Book Demo</a>
        </div>
    </nav>

</header>
