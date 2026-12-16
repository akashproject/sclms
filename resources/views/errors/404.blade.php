@extends('layouts.main')

@section('content')
<!-- Hero Header Section -->
<section class="about-hero">
    <div class="container text-center py-4">
        <nav aria-label="breadcrumb" class="d-flex justify-content-center mb-3">
            <ol class="breadcrumb breadcrumb-custom mb-0">
                <li class="breadcrumb-item"><a href="{{ route('website') }}"><i class="fa-solid fa-house me-1"></i> Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">404 Not Found</li>
            </ol>
        </nav>
        <span class="text-uppercase text-teal fw-bold tracking-wide fs-7 d-block mb-2">Page Not Found</span>
        <h1 class="display-4 fw-bold text-white mb-2">404 - Page Not Found</h1>
        <p class="lead text-white-50 mx-auto fs-6" style="max-width: 650px;">
            The page or resource you are looking for could not be located.
        </p>
    </div>
</section>

<!-- Error Details Section -->
<section class="py-5 bg-light-gray">
    <div class="container py-5 text-center">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <div class="card border-0 shadow-sm rounded-4 p-5 bg-white">
                    <div class="mb-4">
                        <div class="bg-light-blue text-primary-dark rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 90px; height: 90px;">
                            <i class="fa-solid fa-compass-drafting fa-3x"></i>
                        </div>
                    </div>
                    <span class="text-uppercase text-teal fw-bold tracking-wide fs-7 d-block mb-2">Lost Your Way?</span>
                    <h2 class="fw-bold text-primary-dark mb-3">Page Not Found</h2>
                    <p class="text-muted fs-6 mb-4 mx-auto" style="max-width: 500px;">
                        {{ $exception->getMessage() ?: 'The page you requested might have been moved, renamed, or is temporarily unavailable.' }}
                    </p>
                    <div class="d-flex justify-content-center flex-wrap gap-3">
                        <button onclick="window.history.back()" class="btn btn-outline-primary-dark rounded-pill px-4 py-2.5 fw-semibold">
                            <i class="fa-solid fa-arrow-left me-2"></i> Go Back
                        </button>
                        <a href="{{ route('website') }}" class="btn btn-teal rounded-pill px-4 py-2.5 fw-semibold">
                            <i class="fa-solid fa-house me-2"></i> Return Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
