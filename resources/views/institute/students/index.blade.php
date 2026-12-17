@extends('institute.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <!-- Flash Messages -->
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

    @php
        $subdomainParam = $subdomainParam ?? ($currentInstitute->subdomain ?? request()->institute()?->subdomain ?? $loggedInUser?->institute?->subdomain ?? (is_object(request()->route('institute')) ? request()->route('institute')->subdomain : request()->route('institute')));
    @endphp

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span class="text-heading">Total Students</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2">{{ $stats['total'] }}</h4>
                            </div>
                            <small class="text-muted">All registered students</small>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="bx bx-user fs-4"></i>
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
                            <span class="text-heading">Active Students</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2 text-success">{{ $stats['active'] }}</h4>
                            </div>
                            <small class="text-muted">Currently active</small>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="bx bx-check-circle fs-4"></i>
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
                            <span class="text-heading">Inactive</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2 text-warning">{{ $stats['inactive'] }}</h4>
                            </div>
                            <small class="text-muted">Disabled accounts</small>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-warning">
                                <i class="bx bx-pause-circle fs-4"></i>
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
                            <span class="text-heading">Trashed</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2 text-danger">{{ $stats['trashed'] }}</h4>
                            </div>
                            <small class="text-muted">Deleted records</small>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-danger">
                                <i class="bx bx-trash fs-4"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Students List -->
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom">
            <div class="card-title mb-0">
                <h5 class="mb-1 d-flex align-items-center gap-2">
                    <i class="bx bx-user text-primary"></i> Students Management
                </h5>
                <small class="text-muted">
                    Showing {{ $students->firstItem() ?? 0 }} to {{ $students->lastItem() ?? 0 }} of {{ $students->total() }} students
                </small>
            </div>
            <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
                <a href="{{ route('institute-trash-students', ['institute' => $subdomainParam]) }}" class="btn btn-outline-danger">
                    <i class="bx bx-trash me-1"></i> Trash ({{ $stats['trashed'] }})
                </a>
                <a href="{{ route('institute-add-student', ['institute' => $subdomainParam]) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i> Add Student
                </a>
            </div>
        </div>

        <div class="card-body mt-3">
            <!-- Filter Form -->
            <form method="GET" action="{{ url()->current() }}" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-5 col-lg-5">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-search"></i></span>
                            <input type="text" name="search" id="search" class="form-control"
                                placeholder="Search by student code, phone, email, or name..."
                                value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="col-md-4 col-lg-3">
                        <select name="status" id="status" class="form-select" onchange="this.form.submit()">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-3 col-lg-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-filter-alt me-1"></i> Filter
                        </button>
                        @if (request('search') || request('status'))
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
                            <th>Student</th>
                            <th>Student Code</th>
                            <th>Contact Info</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Joined At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            @php
                                $fullName = trim(($student->first_name ?? '').' '.($student->last_name ?? ''));
                                $displayName = $fullName !== '' ? $fullName : ($student->user?->name ?? 'Student');
                                $displayEmail = $student->email ?? $student->user?->email;
                                $displayPhone = $student->phone ?? $student->user?->mobile;
                                $avatarPath = $student->avator ?: $student->user?->featured_image;
                                $location = implode(', ', array_filter([$student->city, $student->state]));
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if (! empty($avatarPath))
                                            <img src="{{ asset($avatarPath) }}" alt="{{ $displayName }}" class="rounded-circle" width="38" height="38" style="object-fit: cover;">
                                        @else
                                            <div class="avatar avatar-sm">
                                                <span class="avatar-initial rounded-circle bg-label-primary">
                                                    {{ strtoupper(substr($displayName, 0, 1)) }}
                                                </span>
                                            </div>
                                        @endif
                                        <div>
                                            <span class="fw-semibold d-block text-heading">{{ $displayName }}</span>
                                            @if ($displayEmail)
                                                <small class="text-muted">{{ $displayEmail }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-label-primary">{{ $student->code }}</span>
                                </td>
                                <td>
                                    <div>
                                        @if ($displayPhone)
                                            <div class="text-body small"><i class="bx bx-phone me-1"></i>{{ $displayPhone }}</div>
                                        @endif
                                        @if ($displayEmail)
                                            <div class="text-muted small"><i class="bx bx-envelope me-1"></i>{{ $displayEmail }}</div>
                                        @endif
                                        @if (! $displayPhone && ! $displayEmail)
                                            <span class="text-muted">&mdash;</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if ($location !== '')
                                        <span class="text-body small">{{ $location }}</span>
                                    @else
                                        <span class="text-muted">&mdash;</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($student->status === 'active')
                                        <span class="badge bg-label-success">Active</span>
                                    @else
                                        <span class="badge bg-label-warning">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-muted">
                                        {{ $student->created_at ? $student->created_at->format('d M, Y') : '—' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('institute-view-student', ['institute' => $subdomainParam, 'uuid' => $student->uuid]) }}" class="btn btn-sm btn-icon btn-outline-primary" title="Edit Student">
                                            <i class="bx bx-edit-alt"></i>
                                        </a>

                                        <form method="POST" action="{{ route('institute-delete-student', ['institute' => $subdomainParam]) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this student?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="uuid" value="{{ $student->uuid }}">
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete Student">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="avatar avatar-xl mb-3">
                                            <span class="avatar-initial rounded-circle bg-label-secondary fs-2">
                                                <i class="bx bx-user"></i>
                                            </span>
                                        </div>
                                        <h6 class="mb-1 text-secondary">No students found</h6>
                                        <p class="text-muted small mb-3">Try adjusting your search filters or add a new student.</p>
                                        <a href="{{ route('institute-add-student', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-primary">
                                            <i class="bx bx-plus me-1"></i> Add First Student
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($students->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <small class="text-muted">
                        Showing <strong>{{ $students->firstItem() }}</strong> to <strong>{{ $students->lastItem() }}</strong> of <strong>{{ $students->total() }}</strong> students
                    </small>
                    <div>
                        {{ $students->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('script')
@endsection
