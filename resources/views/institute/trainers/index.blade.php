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

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span class="text-heading">Total Trainers</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2">{{ $stats['total'] }}</h4>
                            </div>
                            <small class="text-muted">All registered trainers</small>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="bx bx-id-card fs-4"></i>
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
                            <span class="text-heading">Active Trainers</span>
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
                            <small class="text-muted">Paused trainers</small>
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

    <!-- Main Content Table Card -->
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom">
            <div class="card-title mb-0">
                <h5 class="mb-1 d-flex align-items-center gap-2">
                    <i class="bx bx-id-card text-primary"></i> Trainers Management
                </h5>
                <small class="text-muted">Manage trainers, center assignments within your institute, and trainer profiles</small>
            </div>
            <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
                <a href="{{ route('institute-trash-trainers', ['institute' => $subdomainParam]) }}" class="btn btn-outline-danger">
                    <i class="bx bx-trash me-1"></i> Trash ({{ $stats['trashed'] }})
                </a>
                <a href="{{ route('institute-add-trainer', ['institute' => $subdomainParam, 'center_id' => is_numeric(request('center_id')) ? request('center_id') : null]) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i> Add New Trainer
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
                            <input type="text" name="search" class="form-control" placeholder="Search by name, code, specialization..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <select name="center_id" class="form-select" onchange="this.form.submit()">
                            <option value="">All Centers</option>
                            <option value="unassigned" {{ request('center_id') === 'unassigned' ? 'selected' : '' }}>Institute Level (No Center)</option>
                            @foreach ($centers as $center)
                                <option value="{{ $center->id }}" {{ (string) request('center_id') === (string) $center->id ? 'selected' : '' }}>
                                    {{ $center->name }} ({{ $center->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-12 col-lg-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-filter-alt me-1"></i> Filter
                        </button>
                        @if (request('search') || request('status') || request('center_id'))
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
                            <th>Trainer</th>
                            <th>Assigned Center</th>
                            <th>Contact Info</th>
                            <th>Expertise</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($trainers as $trainer)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if (! empty($trainer->photo))
                                            <img src="{{ asset($trainer->photo) }}" alt="{{ $trainer->name }}" class="rounded-circle" width="38" height="38" style="object-fit: cover;">
                                        @else
                                            <div class="avatar avatar-sm">
                                                <span class="avatar-initial rounded-circle bg-label-primary">
                                                    {{ strtoupper(substr($trainer->name, 0, 1)) }}
                                                </span>
                                            </div>
                                        @endif
                                        <div>
                                            <span class="fw-semibold d-block text-heading">{{ $trainer->name }}</span>
                                            <div class="small text-muted">
                                                @if ($trainer->code)
                                                    <code class="text-muted">{{ $trainer->code }}</code>
                                                @endif
                                                @if ($trainer->designation)
                                                    <span class="{{ $trainer->code ? 'ms-1' : '' }}">{{ $trainer->designation }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($trainer->center)
                                        <a href="{{ route('institute-view-center', ['institute' => $subdomainParam, 'uuid' => $trainer->center->uuid]) }}" class="badge bg-label-info text-decoration-none">
                                            <i class="bx bx-building-house me-1"></i>{{ $trainer->center->name }}
                                        </a>
                                    @else
                                        <span class="badge bg-label-secondary">Institute Level</span>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        @if ($trainer->email)
                                            <div class="text-body small"><i class="bx bx-envelope me-1"></i>{{ $trainer->email }}</div>
                                        @endif
                                        @if ($trainer->mobile)
                                            <div class="text-muted small"><i class="bx bx-phone me-1"></i>{{ $trainer->mobile }}</div>
                                        @endif
                                        @if (! $trainer->email && ! $trainer->mobile)
                                            <span class="text-muted">&mdash;</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        @if ($trainer->specialization)
                                            <span class="fw-medium d-block">{{ $trainer->specialization }}</span>
                                        @endif
                                        @if ($trainer->qualification || $trainer->experience)
                                            <small class="text-muted">{{ implode(' · ', array_filter([$trainer->qualification, $trainer->experience])) }}</small>
                                        @endif
                                        @if (! $trainer->specialization && ! $trainer->qualification && ! $trainer->experience)
                                            <span class="text-muted">&mdash;</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if ($trainer->status === 'active')
                                        <span class="badge bg-label-success">Active</span>
                                    @else
                                        <span class="badge bg-label-warning">Inactive</span>
                                    @endif
                                    @if ($trainer->login_enabled)
                                        <div>
                                            <span class="badge bg-label-primary mt-1">
                                                <i class="bx bx-key me-1"></i>Login Enabled
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-muted">
                                        {{ $trainer->created_at ? $trainer->created_at->format('d M, Y') : '—' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('institute-view-trainer', ['institute' => $subdomainParam, 'uuid' => $trainer->uuid]) }}" class="btn btn-sm btn-icon btn-outline-primary" title="Edit Trainer">
                                            <i class="bx bx-edit-alt"></i>
                                        </a>

                                        <form action="{{ route('institute-delete-trainer', ['institute' => $subdomainParam]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this trainer?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="uuid" value="{{ $trainer->uuid }}">
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete Trainer">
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
                                                <i class="bx bx-id-card"></i>
                                            </span>
                                        </div>
                                        <h6 class="mb-1 text-secondary">No trainers found</h6>
                                        <p class="text-muted small mb-3">You haven't added any trainers yet or no trainers match your search criteria.</p>
                                        <a href="{{ route('institute-add-trainer', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-primary">
                                            <i class="bx bx-plus me-1"></i> Add First Trainer
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($trainers->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <small class="text-muted">
                        Showing {{ $trainers->firstItem() }} to {{ $trainers->lastItem() }} of {{ $trainers->total() }} trainers
                    </small>
                    <div>
                        {{ $trainers->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
