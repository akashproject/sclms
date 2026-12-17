<!-- Executive Header Banner -->
<div class="card mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h4 class="fw-bold mb-0">{{ $resolvedInstitute->name ?? 'Institute' }} &mdash; Business Overview</h4>
                <span class="badge bg-label-{{ ($resolvedInstitute->is_active ?? true) ? 'success' : 'danger' }}">
                    {{ ($resolvedInstitute->is_active ?? true) ? 'Operational' : 'Inactive' }}
                </span>
            </div>
            <p class="text-muted mb-0">
                Consolidated performance across centers, faculty (teachers &amp; trainers), student enrollments, and course offerings.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('institute-add-center', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-outline-primary">
                <i class="bx bx-plus me-1"></i> Add Center
            </a>
            <a href="{{ route('institute-add-trainer', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-outline-info">
                <i class="bx bx-plus me-1"></i> Add Trainer
            </a>
            <a href="{{ route('institute-add-course', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-outline-success">
                <i class="bx bx-plus me-1"></i> Add Course
            </a>
            <a href="{{ route('institute-add-student', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-primary">
                <i class="bx bx-user-plus me-1"></i> Add Student
            </a>
        </div>
    </div>
</div>

@if (! empty($stats))
    <!-- Business KPI Cards Grid -->
    <div class="row g-4 mb-4">
        <!-- Total Centers -->
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <span class="text-heading fw-medium d-block">Total Centers</span>
                            <h3 class="mb-0 mt-1 fw-bold">{{ $stats['centers']['total'] }}</h3>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="bx bx-building-house fs-4"></i>
                            </span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center small mt-3">
                        <span class="text-success fw-medium">{{ $stats['centers']['active'] }} Active</span>
                        <span class="text-muted">{{ $stats['centers']['inactive'] }} Inactive</span>
                    </div>
                    <div class="progress mt-2" style="height: 6px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $stats['centers']['coverage_rate'] }}%;" aria-valuenow="{{ $stats['centers']['coverage_rate'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted">{{ $stats['centers']['staffed'] }}/{{ $stats['centers']['total'] }} centers staffed ({{ $stats['centers']['coverage_rate'] }}%)</small>
                        <a href="{{ route('institute-centers', ['institute' => $subdomainParam]) }}" class="small fw-semibold">Manage</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Teachers & Trainers -->
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <span class="text-heading fw-medium d-block">Teachers &amp; Trainers</span>
                            <h3 class="mb-0 mt-1 fw-bold">{{ $stats['faculty']['total'] }}</h3>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-info">
                                <i class="bx bx-chalkboard fs-4"></i>
                            </span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between small mt-3">
                        <span class="text-info fw-medium">Teachers: {{ $stats['teachers']['total'] }}</span>
                        <span class="text-primary fw-medium">Trainers: {{ $stats['trainers']['total'] }}</span>
                    </div>
                    <div class="mt-2 pt-1 border-top d-flex justify-content-between align-items-center">
                        <small class="text-muted">{{ $stats['faculty']['active'] }} active &middot; {{ $stats['trainers']['login_enabled'] }} portal logins</small>
                        <a href="{{ route('institute-trainers', ['institute' => $subdomainParam]) }}" class="small fw-semibold">View</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Students -->
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <span class="text-heading fw-medium d-block">Total Students</span>
                            <h3 class="mb-0 mt-1 fw-bold">{{ $stats['students']['total'] }}</h3>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="bx bx-group fs-4"></i>
                            </span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center small mt-3">
                        <span class="text-success fw-medium">{{ $stats['students']['active'] }} Active ({{ $stats['students']['active_rate'] }}%)</span>
                        <span class="badge bg-label-success">+{{ $stats['students']['recent_30d'] }} (30d)</span>
                    </div>
                    <div class="progress mt-2" style="height: 6px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $stats['students']['active_rate'] }}%;" aria-valuenow="{{ $stats['students']['active_rate'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted">{{ $stats['students']['inactive'] }} inactive students</small>
                        <a href="{{ route('institute-students', ['institute' => $subdomainParam]) }}" class="small fw-semibold">Directory</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Courses & Catalog Value -->
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <span class="text-heading fw-medium d-block">Published Catalog Value</span>
                            <h3 class="mb-0 mt-1 fw-bold text-primary">&#8377;{{ number_format((float) $stats['courses']['catalog_value'], 0) }}</h3>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-warning">
                                <i class="bx bx-book-open fs-4"></i>
                            </span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between small mt-3">
                        <span class="text-success fw-medium">{{ $stats['courses']['published'] }} Published</span>
                        <span class="text-warning">{{ $stats['courses']['draft'] }} Draft</span>
                    </div>
                    <div class="mt-2 pt-1 border-top d-flex justify-content-between align-items-center">
                        <small class="text-muted">{{ $stats['courses']['modules'] }} Modules &middot; {{ $stats['courses']['chapters'] }} Chapters</small>
                        <a href="{{ route('institute-courses', ['institute' => $subdomainParam]) }}" class="small fw-semibold">Catalog</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Business Analytics Charts Row 1 -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
                    <div>
                        <h5 class="card-title mb-0"><i class="bx bx-bar-chart-alt-2 me-2 text-primary"></i>6-Month Institute Onboarding Growth</h5>
                        <small class="text-muted">Monthly additions of Students, Faculty (Teachers &amp; Trainers), and Centers</small>
                    </div>
                </div>
                <div class="card-body pt-3">
                    <div id="instituteGrowthBarChart" style="min-height: 290px;"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header border-bottom">
                    <h5 class="card-title mb-0"><i class="bx bx-pie-chart-alt-2 me-2 text-primary"></i>Institute Resource Mix</h5>
                    <small class="text-muted">Distribution across operational units</small>
                </div>
                <div class="card-body pt-3 d-flex flex-column justify-content-between">
                    <div id="instituteOverviewDonutChart" style="min-height: 220px;"></div>
                    <ul class="list-unstyled mb-0 mt-3 pt-2 border-top small">
                        <li class="d-flex justify-content-between mb-1">
                            <span><i class="bx bxs-circle text-primary me-1"></i>Centers</span>
                            <span class="fw-semibold">{{ $stats['centers']['total'] }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-1">
                            <span><i class="bx bxs-circle text-info me-1"></i>Teachers + Trainers</span>
                            <span class="fw-semibold">{{ $stats['teachers']['total'] }} + {{ $stats['trainers']['total'] }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-1">
                            <span><i class="bx bxs-circle text-success me-1"></i>Students</span>
                            <span class="fw-semibold">{{ $stats['students']['total'] }}</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span><i class="bx bxs-circle text-warning me-1"></i>Courses (Multi / Single)</span>
                            <span class="fw-semibold">{{ $stats['courses']['multi_module'] }} / {{ $stats['courses']['single_module'] }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Business Analytics Charts Row 2 -->
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h5 class="card-title mb-0"><i class="bx bx-network-chart me-2 text-primary"></i>Center Staffing Breakdown</h5>
                        <small class="text-muted">Assigned trainers per branch center</small>
                    </div>
                    <a href="{{ route('institute-centers', ['institute' => $subdomainParam]) }}" class="btn btn-xs btn-outline-primary">All Centers</a>
                </div>
                <div class="card-body pt-3">
                    <div id="centerStaffingChart" style="min-height: 240px;"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header border-bottom">
                    <h5 class="card-title mb-0"><i class="bx bx-briefcase me-2 text-primary"></i>Business Health Snapshot</h5>
                    <small class="text-muted">Key operational metrics for institute leadership</small>
                </div>
                <div class="card-body pt-3">
                    <div class="d-flex align-items-center justify-content-between p-3 rounded bg-lighter mb-3">
                        <div>
                            <div class="fw-semibold text-heading">Branch Staffing Coverage</div>
                            <small class="text-muted">{{ $stats['centers']['staffed'] }} of {{ $stats['centers']['total'] }} centers have trainers assigned</small>
                        </div>
                        <span class="badge bg-label-primary fs-6">{{ $stats['centers']['coverage_rate'] }}%</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between p-3 rounded bg-lighter mb-3">
                        <div>
                            <div class="fw-semibold text-heading">Student Active Retention</div>
                            <small class="text-muted">{{ $stats['students']['active'] }} active out of {{ $stats['students']['total'] }} enrolled</small>
                        </div>
                        <span class="badge bg-label-success fs-6">{{ $stats['students']['active_rate'] }}%</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between p-3 rounded bg-lighter">
                        <div>
                            <div class="fw-semibold text-heading">Course Structure Readiness</div>
                            <small class="text-muted">{{ $stats['courses']['multi_module'] }} Multi-Module &middot; {{ $stats['courses']['single_module'] }} Single-Module</small>
                        </div>
                        <span class="badge bg-label-info fs-6">{{ $stats['courses']['chapters'] }} Chapters</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Operational Reports Grid (Tabbed Table View) -->
    @php
        $hasStudentFilters = request()->filled('search') || request()->filled('status') || request()->has('page');
        $activeReportTab = $hasStudentFilters
            ? 'students'
            : (in_array(request('report_tab'), ['centers', 'faculty', 'students', 'courses'], true)
                ? request('report_tab')
                : 'centers');
    @endphp

    <div class="nav-align-top mb-4">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <button type="button" class="nav-link {{ $activeReportTab === 'centers' ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#report-centers" aria-selected="{{ $activeReportTab === 'centers' ? 'true' : 'false' }}">
                    <i class="bx bx-building-house me-1"></i> Centers Details
                    <span class="badge rounded-pill bg-label-primary ms-1">{{ $stats['centers']['total'] }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link {{ $activeReportTab === 'faculty' ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#report-faculty" aria-selected="{{ $activeReportTab === 'faculty' ? 'true' : 'false' }}">
                    <i class="bx bx-chalkboard me-1"></i> Teachers &amp; Trainers
                    <span class="badge rounded-pill bg-label-info ms-1">{{ $stats['faculty']['total'] }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link {{ $activeReportTab === 'students' ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#report-students" aria-selected="{{ $activeReportTab === 'students' ? 'true' : 'false' }}">
                    <i class="bx bx-group me-1"></i> Students Details
                    <span class="badge rounded-pill bg-label-success ms-1">{{ $stats['students']['total'] }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link {{ $activeReportTab === 'courses' ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#report-courses" aria-selected="{{ $activeReportTab === 'courses' ? 'true' : 'false' }}">
                    <i class="bx bx-book-open me-1"></i> Courses Summary
                    <span class="badge rounded-pill bg-label-warning ms-1">{{ $stats['courses']['total'] }}</span>
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Report Tab 1: Centers Table -->
            <div class="tab-pane fade {{ $activeReportTab === 'centers' ? 'show active' : '' }}" id="report-centers" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 fw-semibold">Branch Centers Report</h6>
                    <a href="{{ route('institute-centers', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-outline-primary">Manage All Centers</a>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Center &amp; Code</th>
                                <th>Location</th>
                                <th>Contact Info</th>
                                <th>Assigned Trainers</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($centersReport ?? collect() as $center)
                                <tr>
                                    <td>
                                        <span class="fw-semibold d-block text-heading">{{ $center->name }}</span>
                                        <code class="text-muted">{{ $center->code }}</code>
                                    </td>
                                    <td>{{ implode(', ', array_filter([$center->city, $center->state])) ?: '—' }}</td>
                                    <td>
                                        <div class="small">
                                            @if ($center->email)
                                                <div>{{ $center->email }}</div>
                                            @endif
                                            @if ($center->mobile)
                                                <div class="text-muted">{{ $center->mobile }}</div>
                                            @endif
                                            @if (! $center->email && ! $center->mobile)
                                                <span class="text-muted">&mdash;</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('institute-trainers', ['institute' => $subdomainParam, 'center_id' => $center->id]) }}" class="badge bg-label-info text-decoration-none">
                                            {{ $center->trainers_count }} {{ Str::plural('Trainer', $center->trainers_count) }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-{{ $center->status === 'active' ? 'success' : 'warning' }}">{{ ucfirst($center->status) }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('institute-view-center', ['institute' => $subdomainParam, 'uuid' => $center->uuid]) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No centers created yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Report Tab 2: Teachers & Trainers Table -->
            <div class="tab-pane fade {{ $activeReportTab === 'faculty' ? 'show active' : '' }}" id="report-faculty" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 fw-semibold">Teachers &amp; Trainers Directory</h6>
                    <a href="{{ route('institute-trainers', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-outline-primary">Manage Trainers</a>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Role Type</th>
                                <th>Center / Assignment</th>
                                <th>Designation &amp; Specialization</th>
                                <th>Contact</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($teachersReport ?? collect() as $teacher)
                                <tr>
                                    <td>
                                        <span class="fw-semibold d-block text-heading">{{ $teacher->user->name ?? 'Teacher' }}</span>
                                        <small class="text-muted">{{ $teacher->user->email ?? '' }}</small>
                                    </td>
                                    <td><span class="badge bg-label-primary">Teacher</span></td>
                                    <td><span class="text-muted small">Institute Faculty</span></td>
                                    <td>{{ $teacher->designation ?? '—' }}</td>
                                    <td>{{ $teacher->phone ?? $teacher->user->mobile ?? '—' }}</td>
                                    <td><span class="badge bg-label-{{ $teacher->status === 'active' ? 'success' : 'warning' }}">{{ ucfirst($teacher->status) }}</span></td>
                                </tr>
                            @endforeach
                            @foreach ($trainersReport ?? collect() as $trainer)
                                <tr>
                                    <td>
                                        <a href="{{ route('institute-view-trainer', ['institute' => $subdomainParam, 'uuid' => $trainer->uuid]) }}" class="fw-semibold d-block text-heading">
                                            {{ $trainer->name }}
                                        </a>
                                        @if ($trainer->code)
                                            <code class="text-muted">{{ $trainer->code }}</code>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-label-info">Trainer</span>
                                        @if ($trainer->login_enabled)
                                            <span class="badge bg-label-primary ms-1">Login</span>
                                        @endif
                                    </td>
                                    <td>{{ $trainer->center->name ?? 'Institute Level' }}</td>
                                    <td>{{ implode(' · ', array_filter([$trainer->designation, $trainer->specialization])) ?: '—' }}</td>
                                    <td>
                                        <div class="small">
                                            @if ($trainer->email)
                                                <div>{{ $trainer->email }}</div>
                                            @endif
                                            @if ($trainer->mobile)
                                                <div class="text-muted">{{ $trainer->mobile }}</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td><span class="badge bg-label-{{ $trainer->status === 'active' ? 'success' : 'warning' }}">{{ ucfirst($trainer->status) }}</span></td>
                                </tr>
                            @endforeach
                            @if (($teachersReport ?? collect())->isEmpty() && ($trainersReport ?? collect())->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No teachers or trainers registered yet.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Report Tab 3: Students Details Table -->
            <div class="tab-pane fade {{ $activeReportTab === 'students' ? 'show active' : '' }}" id="report-students" role="tabpanel">
                <form method="GET" action="{{ url()->current() }}" class="mb-4">
                    <input type="hidden" name="report_tab" value="students">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-search"></i></span>
                                <input type="text" name="search" class="form-control" placeholder="Search student name, email, phone, or code..." value="{{ request('search') }}">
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
                                <a href="{{ url()->current() }}?report_tab=students" class="btn btn-outline-secondary"><i class="bx bx-refresh me-1"></i> Reset</a>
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
                                <th>Phone / Mobile</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Registered Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $student)
                                <tr>
                                    <td>
                                        <span class="fw-semibold d-block text-heading">{{ $student->user->name ?? trim(($student->first_name ?? '').' '.($student->last_name ?? '')) }}</span>
                                        <small class="text-muted">{{ $student->email ?? $student->user->email ?? 'No email' }}</small>
                                    </td>
                                    <td><code>{{ $student->code ?? '—' }}</code></td>
                                    <td>{{ $student->phone ?? $student->user->mobile ?? '—' }}</td>
                                    <td>{{ implode(', ', array_filter([$student->city, $student->state])) ?: '—' }}</td>
                                    <td>
                                        <span class="badge bg-label-{{ $student->status === 'active' ? 'success' : 'danger' }}">{{ ucfirst($student->status) }}</span>
                                    </td>
                                    <td><span class="text-muted">{{ $student->created_at ? $student->created_at->format('d M, Y') : '—' }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No students registered yet.</td>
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

            <!-- Report Tab 4: Courses & Catalog Table -->
            <div class="tab-pane fade {{ $activeReportTab === 'courses' ? 'show active' : '' }}" id="report-courses" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 fw-semibold">Courses &amp; Curriculum Report</h6>
                    <a href="{{ route('institute-courses', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-outline-primary">Manage Courses</a>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Course</th>
                                <th>Structure</th>
                                <th>Modules &amp; Chapters</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($coursesReport ?? collect() as $course)
                                <tr>
                                    <td>
                                        <span class="fw-semibold d-block text-heading">{{ $course->title }}</span>
                                        @if ($course->code)
                                            <code class="text-muted">{{ $course->code }}</code>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-label-{{ $course->isSingleModule() ? 'info' : 'primary' }}">
                                            {{ $course->isSingleModule() ? 'Single Module' : 'Multi-Module' }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $course->modules_count }} {{ Str::plural('Module', $course->modules_count) }}
                                        &middot;
                                        {{ $course->modules->sum('chapters_count') }} Chapters
                                    </td>
                                    <td>
                                        @if (is_numeric($course->price) && $course->price > 0)
                                            &#8377;{{ number_format((float) $course->price, 2) }}
                                        @else
                                            <span class="badge bg-label-info">Free</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-label-{{ $course->status === 'published' ? 'success' : 'warning' }}">{{ ucfirst($course->status) }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('institute-view-course', ['institute' => $subdomainParam, 'uuid' => $course->uuid, 'tab' => 'curriculum']) }}" class="btn btn-sm btn-outline-primary">Curriculum</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No courses created yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif

@if (! empty($charts))
@push('dashboard-scripts')
<script>
    (function () {
        if (typeof ApexCharts === 'undefined') {
            return;
        }

        const chartData = @json($charts);
        const palette = (typeof config !== 'undefined' && config.colors) ? config.colors : {
            primary: '#696cff',
            info: '#03c3ec',
            success: '#71dd37',
            warning: '#ffab00',
            secondary: '#8592a3',
            headingColor: '#566a7f',
            axisColor: '#a1acb8',
            borderColor: '#eceef1',
            cardColor: '#fff'
        };

        const growthEl = document.querySelector('#instituteGrowthBarChart');
        if (growthEl && chartData.monthly_growth) {
            new ApexCharts(growthEl, {
                series: [
                    { name: 'Students', data: chartData.monthly_growth.students },
                    { name: 'Faculty (Teachers & Trainers)', data: chartData.monthly_growth.faculty },
                    { name: 'Centers', data: chartData.monthly_growth.centers }
                ],
                chart: { height: 290, type: 'bar', toolbar: { show: false } },
                plotOptions: { bar: { horizontal: false, columnWidth: '42%', borderRadius: 6 } },
                colors: [palette.success, palette.info, palette.primary],
                dataLabels: { enabled: false },
                legend: { position: 'top', horizontalAlign: 'left', labels: { colors: palette.axisColor } },
                grid: { borderColor: palette.borderColor },
                xaxis: { categories: chartData.monthly_growth.labels, labels: { style: { colors: palette.axisColor } } },
                yaxis: { min: 0, forceNiceScale: true, labels: { formatter: (val) => Math.round(val), style: { colors: palette.axisColor } } }
            }).render();
        }

        const donutEl = document.querySelector('#instituteOverviewDonutChart');
        if (donutEl && chartData.entity_mix) {
            const totalMix = chartData.entity_mix.series.reduce((sum, val) => sum + Number(val || 0), 0);
            if (totalMix > 0) {
                new ApexCharts(donutEl, {
                    series: chartData.entity_mix.series,
                    labels: chartData.entity_mix.labels,
                    chart: { type: 'donut', height: 220 },
                    colors: [palette.primary, palette.info, palette.secondary, palette.success, palette.warning],
                    stroke: { width: 4, colors: [palette.cardColor] },
                    dataLabels: { enabled: false },
                    legend: { show: false },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '72%',
                                labels: {
                                    show: true,
                                    name: { offsetY: 14, color: palette.axisColor },
                                    value: { offsetY: -14, fontSize: '18px', fontWeight: 600, color: palette.headingColor },
                                    total: {
                                        show: true,
                                        label: 'Total Records',
                                        color: palette.axisColor,
                                        formatter: () => totalMix
                                    }
                                }
                            }
                        }
                    }
                }).render();
            } else {
                donutEl.innerHTML = '<div class="text-center text-muted py-5 small">No records created yet for resource mix chart.</div>';
            }
        }

        const staffingEl = document.querySelector('#centerStaffingChart');
        if (staffingEl && chartData.center_staffing) {
            if (chartData.center_staffing.labels.length > 0) {
                new ApexCharts(staffingEl, {
                    series: [{ name: 'Assigned Trainers', data: chartData.center_staffing.trainers }],
                    chart: { type: 'bar', height: 240, toolbar: { show: false } },
                    plotOptions: { bar: { horizontal: true, borderRadius: 5, barHeight: '45%' } },
                    colors: [palette.primary],
                    dataLabels: { enabled: true },
                    grid: { borderColor: palette.borderColor },
                    xaxis: {
                        categories: chartData.center_staffing.labels,
                        min: 0,
                        forceNiceScale: true,
                        labels: { formatter: (val) => Math.round(val), style: { colors: palette.axisColor } }
                    },
                    yaxis: { labels: { style: { colors: palette.axisColor } } }
                }).render();
            } else {
                staffingEl.innerHTML = '<div class="text-center text-muted py-5 small">Add branch centers to visualize trainer staffing breakdown.</div>';
            }
        }
    })();
</script>
@endpush
@endif
