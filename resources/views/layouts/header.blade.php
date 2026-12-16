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
                    <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                </ul>
            </div>
            <div class="d-none d-lg-flex align-items-center gap-3">
                @auth
                    @php
                        $user = auth()->user();
                        $dashboardRoute = route('dashboard');
                        if (method_exists($user, 'hasRole')) {
                            if ($user->hasRole('super-admin') || $user->hasRole('superadmin')) {
                                $dashboardRoute = route('admin-dashboard');
                            } elseif ($user->hasRole('institute-admin') || !is_null($user->institute_id)) {
                                $subdomain = $user->institute->subdomain ?? 'default';
                                $dashboardRoute = route('institute-dashboard', ['institute' => $subdomain]);
                            }
                        }
                    @endphp
                    <a href="{{ $dashboardRoute }}" class="btn btn-teal rounded-pill px-4">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary-dark rounded-pill px-4">Login</a>
                @endauth
            </div>
        </div>
    </nav>

</header>