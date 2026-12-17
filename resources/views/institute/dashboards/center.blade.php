<!-- Center Operations Header -->
<div class="card mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h4 class="fw-bold mb-1"><i class="bx bx-building-house me-2 text-primary"></i>{{ $resolvedInstitute->name ?? 'Institute' }} &mdash; Center Workspace</h4>
            <p class="text-muted mb-0">Manage branch centers, assigned trainers, and center-level student activity.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('institute-add-trainer', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-outline-primary">
                <i class="bx bx-plus me-1"></i> Add Trainer
            </a>
            <a href="{{ route('institute-add-student', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-primary">
                <i class="bx bx-user-plus me-1"></i> Add Student
            </a>
        </div>
    </div>
</div>

@php
    $cSummary = $centerSummary ?? [
        'total_centers' => 0,
        'active_centers' => 0,
        'total_trainers' => 0,
        'active_trainers' => 0,
        'published_courses' => 0,
    ];
@endphp

<!-- Center Summary KPI Cards -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-start justify-content-between">
                <div>
                    <span class="text-heading">Total Centers</span>
                    <h4 class="mb-0 mt-2">{{ $cSummary['total_centers'] }}</h4>
                    <small class="text-success">{{ $cSummary['active_centers'] }} Active</small>
                </div>
                <div class="avatar">
                    <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-building-house fs-4"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-start justify-content-between">
                <div>
                    <span class="text-heading">Center Trainers</span>
                    <h4 class="mb-0 mt-2">{{ $cSummary['total_trainers'] }}</h4>
                    <small class="text-success">{{ $cSummary['active_trainers'] }} Active</small>
                </div>
                <div class="avatar">
                    <span class="avatar-initial rounded bg-label-info"><i class="bx bx-id-card fs-4"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-start justify-content-between">
                <div>
                    <span class="text-heading">Total Students</span>
                    <h4 class="mb-0 mt-2">{{ $students->total() }}</h4>
                    <small class="text-muted">Enrolled in institute</small>
                </div>
                <div class="avatar">
                    <span class="avatar-initial rounded bg-label-success"><i class="bx bx-group fs-4"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-start justify-content-between">
                <div>
                    <span class="text-heading">Published Courses</span>
                    <h4 class="mb-0 mt-2">{{ $cSummary['published_courses'] }}</h4>
                    <small class="text-muted">Available to teach</small>
                </div>
                <div class="avatar">
                    <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-book-open fs-4"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Centers & Assigned Trainers Tables -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                <h5 class="mb-0"><i class="bx bx-building me-1 text-primary"></i> Centers Overview</h5>
                <a href="{{ route('institute-centers', ['institute' => $subdomainParam]) }}" class="btn btn-xs btn-outline-primary">All Centers</a>
            </div>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Center</th>
                            <th>Trainers</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($centersReport ?? collect() as $center)
                            <tr>
                                <td>
                                    <span class="fw-semibold d-block">{{ $center->name }}</span>
                                    <code class="text-muted">{{ $center->code }}</code>
                                </td>
                                <td><span class="badge bg-label-info">{{ $center->trainers_count }} Trainers</span></td>
                                <td><span class="badge bg-label-{{ $center->status === 'active' ? 'success' : 'warning' }}">{{ ucfirst($center->status) }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">No centers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                <h5 class="mb-0"><i class="bx bx-id-card me-1 text-primary"></i> Recent Trainers</h5>
                <a href="{{ route('institute-trainers', ['institute' => $subdomainParam]) }}" class="btn btn-xs btn-outline-primary">All Trainers</a>
            </div>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Trainer</th>
                            <th>Center</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($trainersReport ?? collect() as $trainer)
                            <tr>
                                <td>
                                    <span class="fw-semibold d-block">{{ $trainer->name }}</span>
                                    <small class="text-muted">{{ $trainer->specialization ?? '—' }}</small>
                                </td>
                                <td>{{ $trainer->center->name ?? 'Institute Level' }}</td>
                                <td><span class="badge bg-label-{{ $trainer->status === 'active' ? 'success' : 'warning' }}">{{ ucfirst($trainer->status) }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">No trainers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Students Table -->
<div class="card">
    <div class="card-header border-bottom">
        <h5 class="mb-0"><i class="bx bx-group me-1 text-primary"></i> Students List</h5>
    </div>
    <div class="card-body mt-3">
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
    </div>
</div>
