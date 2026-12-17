@extends('institute.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <!-- Success & Error Alerts -->
    @if (session('success') || session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="bx bx-check-circle me-2 fs-4"></i>
                <div>{{ session('success') ?? session('message') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="bx bx-error-circle me-2 fs-4"></i>
                <div>{{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="bx bx-error me-2 fs-4"></i>
                <div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Header & Statistics -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span class="text-heading">Total Courses</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2">{{ $courses->total() }}</h4>
                            </div>
                            <small class="text-muted">All registered courses</small>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="bx bx-book-open fs-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span class="text-heading">Published</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2 text-success">
                                    {{ $courses->getCollection()->where('status', 'published')->count() }}
                                </h4>
                            </div>
                            <small class="text-muted">Live courses</small>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="bx bx-check-shield fs-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span class="text-heading">Drafts</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2 text-warning">
                                    {{ $courses->getCollection()->where('status', 'draft')->count() }}
                                </h4>
                            </div>
                            <small class="text-muted">In progress</small>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-warning">
                                <i class="bx bx-edit-alt fs-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span class="text-heading">Page Items</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2 text-info">{{ $courses->count() }}</h4>
                            </div>
                            <small class="text-muted">Showing on page</small>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-info">
                                <i class="bx bx-list-ul fs-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Course Table Card -->
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom">
            <div class="card-title mb-0">
                <h5 class="mb-1 d-flex align-items-center gap-2">
                    <i class="bx bx-book-content text-primary"></i> Courses List
                </h5>
                <small class="text-muted">Manage, edit, and organize all courses offered by your institute</small>
            </div>
            <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
                @php
                    $subdomainParam = $currentInstitute->subdomain ?? request()->institute()?->subdomain ?? $loggedInUser->institute?->subdomain ?? (is_object(request()->route('institute')) ? request()->route('institute')->subdomain : request()->route('institute'));
                @endphp
                <a class="btn btn-primary" href="{{ route('institute-add-course', ['institute' => $subdomainParam]) }}">
                    <i class="bx bx-plus me-1"></i> Add New Course
                </a>
            </div>
        </div>

        <div class="card-body mt-3">
            <!-- Search & Filter Bar -->
            <form method="GET" action="{{ url()->current() }}" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-4 col-lg-4">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-search"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Search by course title, code or slug..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3 col-lg-3">
                        <select name="course_type" class="form-select" onchange="this.form.submit()">
                            <option value="">All Structures</option>
                            <option value="multi_module" {{ request('course_type') === 'multi_module' ? 'selected' : '' }}>Multi-Module Course</option>
                            <option value="single_module" {{ request('course_type') === 'single_module' ? 'selected' : '' }}>Single-Module Course</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-lg-2">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">All Statuses</option>
                            <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-lg-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-filter-alt me-1"></i> Filter
                        </button>
                        @if (request('search') || request('status') || request('course_type'))
                            <a href="{{ url()->current() }}" class="btn btn-outline-secondary">
                                <i class="bx bx-refresh me-1"></i> Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive text-nowrap">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Course</th>
                            <th>Structure &amp; Curriculum</th>
                            <th>Code</th>
                            <th>Author</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($courses as $course)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @php
                                            $thumb = $course->featured_image ?? $course->cover_image;
                                        @endphp
                                        @if (!empty($thumb))
                                            <img src="{{ asset($thumb) }}" alt="{{ $course->title }}" class="rounded" width="48" height="36" style="object-fit: cover;">
                                        @else
                                            <div class="avatar avatar-sm">
                                                <span class="avatar-initial rounded bg-label-primary">
                                                    <i class="bx bx-book fs-5"></i>
                                                </span>
                                            </div>
                                        @endif
                                        <div>
                                            <span class="fw-semibold d-block text-heading">{{ $course->title }}</span>
                                            @if (!empty($course->excerpt))
                                                <small class="text-muted">{{ Str::limit($course->excerpt, 45) }}</small>
                                            @elseif (!empty($course->description))
                                                <small class="text-muted">{{ Str::limit(strip_tags($course->description), 45) }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $chapterTotal = $course->modules->sum('chapters_count');
                                    @endphp
                                    <a href="{{ route('institute-view-course', ['institute' => $subdomainParam, 'uuid' => $course->uuid, 'tab' => 'curriculum']) }}" class="text-decoration-none">
                                        <span class="badge bg-label-{{ $course->isSingleModule() ? 'info' : 'primary' }} d-inline-block mb-1">
                                            {{ $course->isSingleModule() ? 'Single Module' : 'Multi-Module' }}
                                        </span>
                                        <div class="small text-muted">
                                            {{ $course->modules_count }} {{ Str::plural('Module', $course->modules_count) }}
                                            &middot;
                                            {{ $chapterTotal }} {{ Str::plural('Chapter', $chapterTotal) }}
                                        </div>
                                    </a>
                                </td>
                                <td>
                                    @if ($course->code)
                                        <span class="badge bg-label-secondary font-monospace">{{ $course->code }}</span>
                                    @else
                                        <span class="text-muted">&mdash;</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($course->teacher)
                                        <span class="badge bg-label-info">
                                            <i class="bx bx-user me-1"></i>{{ $course->teacher->user->name ?? 'Teacher' }}
                                        </span>
                                    @elseif ($course->author_type === 'institute' || $course->author_name)
                                        <span class="badge bg-label-primary">
                                            <i class="bx bx-building me-1"></i>{{ $course->author_display }}
                                        </span>
                                    @else
                                        <span class="text-muted">&mdash;</span>
                                    @endif
                                </td>
                                <td>
                                    @if (is_numeric($course->price) && $course->price > 0)
                                        <span class="fw-medium text-dark">${{ number_format($course->price, 2) }}</span>
                                    @else
                                        <span class="badge bg-label-info">Free</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($course->status === 'published')
                                        <span class="badge bg-label-success">Published</span>
                                    @else
                                        <span class="badge bg-label-warning">Draft</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-muted">
                                        {{ $course->created_at ? $course->created_at->format('d M, Y') : '&mdash;' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @php
                                        $editRoute = route('institute-view-course', ['institute' => $subdomainParam, 'uuid' => $course->uuid]);
                                        $deleteRoute = route('institute-delete-course', ['institute' => $subdomainParam]);
                                    @endphp
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('institute-view-course', ['institute' => $subdomainParam, 'uuid' => $course->uuid, 'tab' => 'curriculum']) }}" class="btn btn-sm btn-outline-info" title="Manage Modules &amp; Chapters">
                                            <i class="bx bx-layer me-1"></i> Curriculum
                                        </a>
                                        <a href="{{ $editRoute }}" class="btn btn-sm btn-icon btn-outline-primary" title="Edit Course">
                                            <i class="bx bx-edit-alt"></i>
                                        </a>

                                        <form action="{{ $deleteRoute }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this course?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="uuid" value="{{ $course->uuid }}">
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete Course">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="avatar avatar-xl mb-3">
                                            <span class="avatar-initial rounded-circle bg-label-secondary fs-2">
                                                <i class="bx bx-book-open"></i>
                                            </span>
                                        </div>
                                        <h6 class="mb-1 text-secondary">No courses found</h6>
                                        <p class="text-muted small mb-3">You haven't created any courses yet or no courses match your filter.</p>
                                        <a href="{{ route('institute-add-course', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-primary">
                                            <i class="bx bx-plus me-1"></i> Create First Course
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($courses->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <small class="text-muted">
                        Showing {{ $courses->firstItem() }} to {{ $courses->lastItem() }} of {{ $courses->total() }} courses
                    </small>
                    <div>
                        {{ $courses->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('script')
@endsection