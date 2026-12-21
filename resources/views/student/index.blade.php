@extends('layouts.main')

@section('content')
@php
    $portalUser = $loggedInUser ?? auth()->user();
    $portalInstitute = $institute ?? ($currentInstitute ?? null) ?? $portalUser?->institute;
    $portalSubdomain = $portalInstitute?->subdomain;
    $studentSidebarItems = app(\App\Services\MenuService::class)->getStudentSidebarItems(
        $portalUser,
        $portalInstitute?->id
    );
@endphp

<div class="container py-5">
    <div class="row g-4">
        @include('student.partials.sidebar', [
            'portalUser' => $portalUser,
            'portalInstitute' => $portalInstitute,
            'portalSubdomain' => $portalSubdomain,
            'student' => $student ?? null,
            'studentSidebarItems' => $studentSidebarItems,
        ])

        <div class="{{ $studentSidebarItems->isNotEmpty() ? 'col-lg-9' : 'col-12' }}">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <h4 class="fw-bold text-primary-dark mb-1">Welcome, {{ $portalUser?->name ?? 'Student' }}</h4>
                        <p class="text-muted mb-0">
                            {{ $portalInstitute?->name ?? 'Student Learning Portal' }}
                            @if ($student && $student->code)
                                <span class="badge bg-primary ms-2">{{ $student->code }}</span>
                            @endif
                        </p>
                    </div>
                    @if ($portalSubdomain)
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('institute-courses', ['institute' => $portalSubdomain]) }}" class="btn btn-teal rounded-pill px-4">
                                <i class="fa-solid fa-book-open me-2"></i> Browse Courses
                            </a>
                            <a href="{{ route('institute-profile', ['institute' => $portalSubdomain]) }}" class="btn btn-outline-primary-dark rounded-pill px-4">
                                <i class="fa-solid fa-user me-2"></i> My Profile
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
