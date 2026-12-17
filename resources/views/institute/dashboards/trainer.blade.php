@php
    $tSummary = $trainerSummary ?? [
        'published_courses' => 0,
        'active_modules' => 0,
        'total_chapters' => 0,
        'center_name' => 'Institute Level',
    ];
@endphp

<!-- Trainer Welcome Banner -->
<div class="card mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h4 class="fw-bold mb-1"><i class="bx bx-chalkboard me-2 text-primary"></i>Welcome, {{ $loggedInUser->name ?? 'Trainer' }}</h4>
            <p class="text-muted mb-0">
                {{ $resolvedInstitute->name ?? 'Institute' }} &middot;
                Assigned Center: <span class="badge bg-label-info">{{ $tSummary['center_name'] }}</span>
                @if (! empty($trainerProfile?->specialization))
                    &middot; Specialization: <strong>{{ $trainerProfile->specialization }}</strong>
                @endif
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('institute-courses', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-outline-primary">
                <i class="bx bx-book me-1"></i> Browse Courses
            </a>
            <a href="{{ route('institute-modules', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-primary">
                <i class="bx bx-layer me-1"></i> View Modules
            </a>
        </div>
    </div>
</div>

<!-- Trainer Workspace KPI Cards -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-start justify-content-between">
                <div>
                    <span class="text-heading">Assigned Center</span>
                    <h6 class="mb-0 mt-2 fw-bold text-primary">{{ $tSummary['center_name'] }}</h6>
                    <small class="text-muted">Training location</small>
                </div>
                <div class="avatar">
                    <span class="avatar-initial rounded bg-label-info"><i class="bx bx-building-house fs-4"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-start justify-content-between">
                <div>
                    <span class="text-heading">Active Courses</span>
                    <h4 class="mb-0 mt-2">{{ $tSummary['published_courses'] }}</h4>
                    <small class="text-muted">Published curriculum</small>
                </div>
                <div class="avatar">
                    <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-book-open fs-4"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-start justify-content-between">
                <div>
                    <span class="text-heading">Modules &amp; Chapters</span>
                    <h4 class="mb-0 mt-2">{{ $tSummary['active_modules'] }} <small class="fs-6 text-muted">/ {{ $tSummary['total_chapters'] }} ch</small></h4>
                    <small class="text-muted">PDF &amp; Video lessons</small>
                </div>
                <div class="avatar">
                    <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-layer fs-4"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-start justify-content-between">
                <div>
                    <span class="text-heading">Students</span>
                    <h4 class="mb-0 mt-2">{{ $students->total() }}</h4>
                    <small class="text-success">{{ $students->getCollection()->where('status', 'active')->count() }} Active on page</small>
                </div>
                <div class="avatar">
                    <span class="avatar-initial rounded bg-label-success"><i class="bx bx-group fs-4"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Courses & Curriculum Summary -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center border-bottom">
        <div>
            <h5 class="mb-0"><i class="bx bx-book-open me-1 text-primary"></i> Courses &amp; Training Material</h5>
            <small class="text-muted">Published courses and modular chapters available for instruction</small>
        </div>
    </div>
    <div class="table-responsive text-nowrap">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Course</th>
                    <th>Structure</th>
                    <th>Modules &amp; Chapters</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($coursesReport ?? collect() as $course)
                    <tr>
                        <td>
                            <span class="fw-semibold d-block">{{ $course->title }}</span>
                            @if ($course->code)
                                <code class="text-muted">{{ $course->code }}</code>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-label-{{ $course->isSingleModule() ? 'info' : 'primary' }}">
                                {{ $course->isSingleModule() ? 'Single Module' : 'Multi-Module' }}
                            </span>
                        </td>
                        <td>{{ $course->modules_count }} {{ Str::plural('Module', $course->modules_count) }} &middot; {{ $course->modules->sum('chapters_count') }} Chapters</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-muted">No published courses available yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Students List -->
<div class="card">
    <div class="card-header border-bottom">
        <h5 class="mb-1"><i class="bx bx-group text-primary me-1"></i> Students List</h5>
        <small class="text-muted">Registered students for your institute</small>
    </div>
    <div class="card-body mt-3">
        <form method="GET" action="{{ url()->current() }}" class="mb-4">
            <div class="row g-3">
                <div class="col-md-5">
                    <div class="input-group input-group-merge">
                        <span class="input-group-text"><i class="bx bx-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search name, email, phone, or code..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                    @if (request('search') || request('status'))
                        <a href="{{ url()->current() }}" class="btn btn-outline-secondary"><i class="bx bx-refresh me-1"></i> Reset</a>
                    @endif
                </div>
            </div>
        </form>

        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Student</th>
                        <th>Code</th>
                        <th>Phone</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>{{ $student->user->name ?? trim(($student->first_name ?? '').' '.($student->last_name ?? '')) }}</td>
                            <td><code>{{ $student->code ?? '—' }}</code></td>
                            <td>{{ $student->phone ?? $student->user->mobile ?? '—' }}</td>
                            <td><span class="badge bg-label-{{ $student->status === 'active' ? 'success' : 'danger' }}">{{ ucfirst($student->status) }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">No students found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($students->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                <small class="text-muted">Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of {{ $students->total() }} students</small>
                <div>{{ $students->withQueryString()->links() }}</div>
            </div>
        @endif
    </div>
</div>
