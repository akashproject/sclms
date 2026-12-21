@extends('layouts.main')

@section('style')
<style>
    .student-courses-hero {
        background: linear-gradient(135deg, #1c2859 0%, #13a789 100%);
    }
    .student-course-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .student-course-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 1rem 2rem rgba(28, 40, 89, 0.12) !important;
    }
    .student-course-cover {
        height: 190px;
        width: 100%;
        object-fit: cover;
    }
    .student-course-placeholder {
        height: 190px;
        background: linear-gradient(135deg, rgba(28, 40, 89, 0.92) 0%, rgba(19, 167, 137, 0.88) 100%);
    }
    .student-sidebar-card .student-menu-active {
        background-color: #13a789;
        border-color: #13a789;
        color: #ffffff;
    }
    .btn-teal {
        background-color: #13a789;
        border-color: #13a789;
        color: #ffffff;
    }
    .btn-teal:hover {
        background-color: #0e8c72;
        border-color: #0e8c72;
        color: #ffffff;
    }
    .text-primary-dark {
        color: #1c2859;
    }
    .text-teal {
        color: #13a789;
    }
</style>
@endsection

@section('content')
@php
    $portalUser = $loggedInUser ?? auth()->user();
    $portalInstitute = $institute ?? ($currentInstitute ?? null) ?? $portalUser?->institute;
    $portalSubdomain = $subdomainParam ?? $portalInstitute?->subdomain;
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
            <!-- Header Banner -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 student-courses-hero text-white">
                <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <span class="text-uppercase small fw-semibold opacity-75 d-block mb-1">
                            {{ $portalInstitute?->name ?? 'Learning Portal' }}
                        </span>
                        <h3 class="fw-bold mb-1">Explore Courses</h3>
                        <p class="mb-0 opacity-75 small">
                            Browse published multi-module and single-module courses tailored for your institute.
                        </p>
                    </div>
                    <div class="bg-white bg-opacity-10 rounded-3 px-4 py-3 text-center">
                        <div class="fs-3 fw-bold lh-1">{{ $totalPublishedCourses }}</div>
                        <div class="small opacity-75 mt-1">{{ Str::plural('Published Course', $totalPublishedCourses) }}</div>
                    </div>
                </div>
            </div>

            <!-- Search & Structure Filter -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-3">
                    <form method="GET" action="{{ url()->current() }}" class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </span>
                                <input type="text"
                                       name="search"
                                       class="form-control border-start-0"
                                       placeholder="Search courses by title, code or author..."
                                       value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select name="course_type" class="form-select" onchange="this.form.submit()">
                                <option value="">All Course Types</option>
                                <option value="multi_module" {{ request('course_type') === 'multi_module' ? 'selected' : '' }}>Multi-Module Courses</option>
                                <option value="single_module" {{ request('course_type') === 'single_module' ? 'selected' : '' }}>Single-Module Courses</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-teal flex-grow-1">
                                <i class="fa-solid fa-filter me-1"></i> Filter
                            </button>
                            @if (request('search') || request('course_type'))
                                <a href="{{ url()->current() }}" class="btn btn-outline-secondary" title="Reset filters">
                                    <i class="fa-solid fa-rotate-left"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Courses Grid -->
            @if ($courses->isNotEmpty())
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
                    @foreach ($courses as $course)
                        @php
                            $thumb = $course->featured_image ?? $course->banner_image ?? $course->cover_image;
                            $chapterTotal = (int) $course->modules->sum('chapters_count');
                            $durationMinutes = (int) $course->modules->sum('chapters_duration_minutes');
                            $summaryText = Str::limit(
                                trim(html_entity_decode(strip_tags((string) ($course->excerpt ?: $course->description)))),
                                95
                            );
                        @endphp
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden student-course-card d-flex flex-column">
                                <div class="position-relative">
                                    @if (! empty($thumb))
                                        <img src="{{ asset($thumb) }}"
                                             alt="{{ $course->title }}"
                                             class="card-img-top student-course-cover">
                                    @else
                                        <div class="student-course-placeholder d-flex flex-column align-items-center justify-content-center text-white p-3 text-center">
                                            <i class="fa-solid fa-graduation-cap fs-1 mb-2 opacity-75"></i>
                                            @if (! empty($course->code))
                                                <span class="badge bg-white text-dark fw-semibold font-monospace">{{ $course->code }}</span>
                                            @endif
                                        </div>
                                    @endif

                                    <span class="badge {{ $course->isSingleModule() ? 'bg-info text-dark' : 'bg-dark bg-opacity-75 text-white' }} position-absolute top-0 start-0 m-3 rounded-pill px-3 py-2">
                                        {{ $course->isSingleModule() ? 'Single Module' : 'Multi-Module' }}
                                    </span>

                                    @if (! empty($thumb) && ! empty($course->code))
                                        <span class="badge bg-white text-dark position-absolute top-0 end-0 m-3 rounded-pill px-2 py-1 font-monospace shadow-sm">
                                            {{ $course->code }}
                                        </span>
                                    @endif
                                </div>

                                <div class="card-body p-4 d-flex flex-column">
                                    <h5 class="card-title fw-bold text-primary-dark mb-2">
                                        {{ $course->title }}
                                    </h5>

                                    @if ($summaryText !== '')
                                        <p class="card-text text-muted small mb-3">
                                            {{ $summaryText }}
                                        </p>
                                    @endif

                                    <div class="d-flex flex-wrap gap-3 text-muted small mb-3 mt-auto">
                                        <span>
                                            <i class="fa-solid fa-layer-group text-teal me-1"></i>
                                            {{ $course->modules_count }} {{ Str::plural('Module', $course->modules_count) }}
                                        </span>
                                        <span>
                                            <i class="fa-regular fa-file-lines text-teal me-1"></i>
                                            {{ $chapterTotal }} {{ Str::plural('Chapter', $chapterTotal) }}
                                        </span>
                                        @if ($durationMinutes > 0)
                                            <span>
                                                <i class="fa-regular fa-clock text-teal me-1"></i>
                                                {{ $durationMinutes }} mins
                                            </span>
                                        @endif
                                    </div>

                                    <div class="small text-muted mb-3">
                                        <i class="fa-solid fa-chalkboard-user me-1"></i>
                                        {{ $course->author_display }}
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                        <div>
                                            @if (is_numeric($course->price) && (float) $course->price > 0)
                                                <span class="fs-5 fw-bold text-primary-dark">${{ number_format((float) $course->price, 2) }}</span>
                                            @else
                                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold">Free</span>
                                            @endif
                                        </div>

                                        <a href="{{ route('student-courses.show', ['institute' => $portalSubdomain, 'uuid' => $course->uuid]) }}"
                                           class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                            View Course <i class="fa-solid fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($courses->hasPages())
                    <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <small class="text-muted">
                            Showing {{ $courses->firstItem() }} to {{ $courses->lastItem() }} of {{ $courses->total() }} courses
                        </small>
                        <div>
                            {{ $courses->withQueryString()->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            @else
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center py-5">
                        <div class="mb-3">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-teal" style="width: 72px; height: 72px;">
                                <i class="fa-solid fa-book-open-reader fs-2"></i>
                            </span>
                        </div>
                        <h5 class="fw-bold text-primary-dark mb-1">No Published Courses Available</h5>
                        <p class="text-muted small mb-3">
                            @if (request('search') || request('course_type'))
                                No courses matched your current filter criteria.
                            @else
                                Your institute has not published any courses yet. Please check back soon.
                            @endif
                        </p>
                        @if (request('search') || request('course_type'))
                            <a href="{{ route('institute-courses', ['institute' => $portalSubdomain]) }}" class="btn btn-teal rounded-pill px-4">
                                Show All Courses
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
