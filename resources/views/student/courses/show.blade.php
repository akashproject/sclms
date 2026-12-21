@extends('layouts.main')

@section('style')
<style>
    .student-course-detail-hero {
        background: linear-gradient(135deg, #1c2859 0%, #13a789 100%);
    }
    .student-sidebar-card .student-menu-active {
        background-color: #13a789;
        border-color: #13a789;
        color: #ffffff;
    }
    .text-primary-dark {
        color: #1c2859;
    }
    .text-teal {
        color: #13a789;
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
    $coverImage = $course->banner_image ?? $course->featured_image ?? $course->cover_image;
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
            <div class="mb-3">
                <a href="{{ route('institute-courses', ['institute' => $portalSubdomain]) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back to Courses Grid
                </a>
            </div>

            <!-- Course Banner Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                @if (! empty($coverImage))
                    <img src="{{ asset($coverImage) }}" alt="{{ $course->title }}" class="w-100" style="max-height: 260px; object-fit: cover;">
                @else
                    <div class="student-course-detail-hero text-white p-4">
                        <span class="text-uppercase small fw-semibold opacity-75">{{ $portalInstitute?->name ?? 'Course Syllabus' }}</span>
                    </div>
                @endif

                <div class="card-body p-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge {{ $course->isSingleModule() ? 'bg-info text-dark' : 'bg-primary' }} rounded-pill px-3 py-2">
                                {{ $course->isSingleModule() ? 'Single-Module Course' : 'Multi-Module Course' }}
                            </span>
                            @if (! empty($course->code))
                                <span class="badge bg-light text-dark border font-monospace px-3 py-2">{{ $course->code }}</span>
                            @endif
                        </div>

                        <div>
                            @if (is_numeric($course->price) && (float) $course->price > 0)
                                <span class="fs-4 fw-bold text-primary-dark">${{ number_format((float) $course->price, 2) }}</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold">Free</span>
                            @endif
                        </div>
                    </div>

                    <h3 class="fw-bold text-primary-dark mb-2">{{ $course->title }}</h3>

                    @if (! empty($course->excerpt))
                        <p class="text-muted mb-3">{{ $course->excerpt }}</p>
                    @endif

                    <div class="d-flex flex-wrap gap-4 text-muted small border-top border-bottom py-3 mb-3">
                        <span><i class="fa-solid fa-chalkboard-user text-teal me-1"></i> {{ $course->author_display }}</span>
                        <span><i class="fa-solid fa-layer-group text-teal me-1"></i> {{ $course->modules->count() }} {{ Str::plural('Module', $course->modules->count()) }}</span>
                        <span><i class="fa-regular fa-file-lines text-teal me-1"></i> {{ $totalChapters }} {{ Str::plural('Chapter', $totalChapters) }}</span>
                        @if ($totalDurationMinutes > 0)
                            <span><i class="fa-regular fa-clock text-teal me-1"></i> {{ $totalDurationMinutes }} mins total</span>
                        @endif
                    </div>

                    @if (! empty($course->description))
                        <div class="course-description text-secondary">
                            {!! $course->description !!}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Course Curriculum Accordion -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-primary-dark mb-0">
                        <i class="fa-solid fa-list-check text-teal me-2"></i> Course Curriculum
                    </h5>
                    <span class="badge bg-light text-dark border">{{ $course->modules->count() }} {{ Str::plural('Module', $course->modules->count()) }}</span>
                </div>
                <div class="card-body p-4">
                    @if ($course->modules->isNotEmpty())
                        <div class="accordion" id="studentCourseModulesAccordion">
                            @foreach ($course->modules as $moduleIndex => $module)
                                @php
                                    $collapseId = 'studentModuleCollapse'.$module->id;
                                    $headingId = 'studentModuleHeading'.$module->id;
                                @endphp
                                <div class="accordion-item border rounded-3 mb-3 overflow-hidden">
                                    <h2 class="accordion-header" id="{{ $headingId }}">
                                        <button class="accordion-button {{ $moduleIndex === 0 ? '' : 'collapsed' }} fw-semibold text-primary-dark bg-light"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#{{ $collapseId }}"
                                                aria-expanded="{{ $moduleIndex === 0 ? 'true' : 'false' }}"
                                                aria-controls="{{ $collapseId }}">
                                            <span class="badge bg-primary me-2">Module {{ $moduleIndex + 1 }}</span>
                                            <span class="me-auto">{{ $module->title }}</span>
                                            <span class="badge bg-white text-muted border ms-2 me-2">
                                                {{ $module->chapters->count() }} {{ Str::plural('Chapter', $module->chapters->count()) }}
                                            </span>
                                        </button>
                                    </h2>
                                    <div id="{{ $collapseId }}"
                                         class="accordion-collapse collapse {{ $moduleIndex === 0 ? 'show' : '' }}"
                                         aria-labelledby="{{ $headingId }}"
                                         data-bs-parent="#studentCourseModulesAccordion">
                                        <div class="accordion-body">
                                            @if (! empty($module->description))
                                                <div class="small text-muted mb-3">
                                                    {!! $module->description !!}
                                                </div>
                                            @endif

                                            @if ($module->chapters->isNotEmpty())
                                                <div class="list-group list-group-flush">
                                                    @foreach ($module->chapters as $chapterIndex => $chapter)
                                                        @php
                                                            $chapterThumb = $chapter->thumbnailUrl();
                                                            $chapterSource = $chapter->contentSource();
                                                        @endphp
                                                        <div class="list-group-item px-0 py-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
                                                            <div class="d-flex align-items-start gap-3">
                                                                @if ($chapterThumb)
                                                                    <img src="{{ $chapterThumb }}" alt="{{ $chapter->title }}" class="rounded" width="64" height="44" style="object-fit: cover;">
                                                                @else
                                                                    <span class="badge rounded-3 p-2 {{ $chapter->isPdf() ? 'bg-danger bg-opacity-10 text-danger' : 'bg-info bg-opacity-10 text-info' }}">
                                                                        <i class="fa-solid {{ $chapter->isPdf() ? 'fa-file-pdf' : 'fa-circle-play' }} fs-5"></i>
                                                                    </span>
                                                                @endif
                                                                <div>
                                                                    <div class="fw-semibold text-primary-dark">
                                                                        {{ $chapterIndex + 1 }}. {{ $chapter->title }}
                                                                        <span class="badge ms-1 {{ $chapter->isPdf() ? 'bg-danger bg-opacity-10 text-danger' : 'bg-primary bg-opacity-10 text-primary' }}">
                                                                            {{ strtoupper($chapter->type) }}
                                                                        </span>
                                                                        @if ($chapter->duration_minutes)
                                                                            <span class="text-muted small ms-1">
                                                                                <i class="fa-regular fa-clock me-1"></i>{{ $chapter->duration_minutes }}m
                                                                            </span>
                                                                        @endif
                                                                    </div>
                                                                    @if (! empty($chapter->description))
                                                                        <div class="small text-muted mt-1">
                                                                            {{ Str::limit(trim(html_entity_decode(strip_tags($chapter->description))), 140) }}
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>

                                                            @if (! empty($chapterSource))
                                                                <a href="{{ str_starts_with($chapterSource, 'http') ? $chapterSource : asset($chapterSource) }}"
                                                                   target="_blank"
                                                                   rel="noopener noreferrer"
                                                                   class="btn btn-sm btn-teal rounded-pill px-3">
                                                                    <i class="fa-solid {{ $chapter->isPdf() ? 'fa-file-arrow-down' : 'fa-play' }} me-1"></i>
                                                                    {{ $chapter->isPdf() ? 'Open PDF' : 'Watch Video' }}
                                                                </a>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <p class="text-muted small mb-0">No chapters added to this module yet.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">Curriculum modules are being prepared for this course.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
