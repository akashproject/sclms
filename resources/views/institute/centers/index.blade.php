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

    @php
        $subdomainParam = $currentInstitute->subdomain ?? request()->institute()?->subdomain ?? $loggedInUser->institute?->subdomain ?? (is_object(request()->route('institute')) ? request()->route('institute')->subdomain : request()->route('institute'));
    @endphp

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span class="text-heading">Total Centers</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2">{{ $stats['total'] }}</h4>
                            </div>
                            <small class="text-muted">All registered centers</small>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="bx bx-building-house fs-4"></i>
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
                            <span class="text-heading">Active Centers</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2 text-success">{{ $stats['active'] }}</h4>
                            </div>
                            <small class="text-muted">Operational centers</small>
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
                            <small class="text-muted">Paused operations</small>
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
                    <i class="bx bx-building-house text-primary"></i> Centers Management
                </h5>
                <small class="text-muted">Manage center locations, contact details, and operational statuses</small>
            </div>
            <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
                <a href="{{ route('institute-trash-centers', ['institute' => $subdomainParam]) }}" class="btn btn-outline-danger">
                    <i class="bx bx-trash me-1"></i> Trash ({{ $stats['trashed'] }})
                </a>
                <a href="{{ route('institute-add-center', ['institute' => $subdomainParam]) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i> Add New Center
                </a>
            </div>
        </div>

        <div class="card-body mt-3">
            <!-- Search & Filter Bar -->
            <form method="GET" action="{{ url()->current() }}" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-search"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Search by name, code, city, email..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-lg-4 d-flex gap-2">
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
                            <th>Center Name & Code</th>
                            <th>Contact Info</th>
                            <th>Location</th>
                            <th>Trainers</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($centers as $center)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar avatar-sm">
                                            <span class="avatar-initial rounded bg-label-primary">
                                                <i class="bx bx-building fs-5"></i>
                                            </span>
                                        </div>
                                        <div>
                                            <span class="fw-semibold d-block text-heading">{{ $center->name }}</span>
                                            <code class="text-muted">{{ $center->code }}</code>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        @if($center->email)
                                            <div class="text-body small"><i class="bx bx-envelope me-1"></i>{{ $center->email }}</div>
                                        @endif
                                        @if($center->mobile)
                                            <div class="text-muted small"><i class="bx bx-phone me-1"></i>{{ $center->mobile }}</div>
                                        @endif
                                        @if(!$center->email && !$center->mobile)
                                            <span class="text-muted">&mdash;</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        @if($center->city || $center->state)
                                            <span class="fw-medium">{{ implode(', ', array_filter([$center->city, $center->state])) }}</span>
                                        @endif
                                        @if($center->pincode)
                                            <small class="text-muted d-block">{{ $center->pincode }}</small>
                                        @endif
                                        @if(!$center->city && !$center->state && !$center->pincode)
                                            <span class="text-muted">&mdash;</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('institute-trainers', ['institute' => $subdomainParam, 'center_id' => $center->id]) }}" class="badge bg-label-info text-decoration-none">
                                        <i class="bx bx-id-card me-1"></i>{{ $center->trainers_count }} {{ Str::plural('Trainer', $center->trainers_count) }}
                                    </a>
                                </td>
                                <td>
                                    @if ($center->status === 'active')
                                        <span class="badge bg-label-success">Active</span>
                                    @else
                                        <span class="badge bg-label-warning">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-muted">
                                        {{ $center->created_at ? $center->created_at->format('d M, Y') : '&mdash;' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('institute-view-center', ['institute' => $subdomainParam, 'uuid' => $center->uuid]) }}" class="btn btn-sm btn-icon btn-outline-primary" title="Edit Center">
                                            <i class="bx bx-edit-alt"></i>
                                        </a>

                                        <form action="{{ route('institute-delete-center', ['institute' => $subdomainParam]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this center?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="uuid" value="{{ $center->uuid }}">
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete Center">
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
                                                <i class="bx bx-building-house"></i>
                                            </span>
                                        </div>
                                        <h6 class="mb-1 text-secondary">No centers found</h6>
                                        <p class="text-muted small mb-3">You haven't added any centers yet or no centers match your search criteria.</p>
                                        <a href="{{ route('institute-add-center', ['institute' => $subdomainParam]) }}" class="btn btn-sm btn-primary">
                                            <i class="bx bx-plus me-1"></i> Add First Center
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($centers->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <small class="text-muted">
                        Showing {{ $centers->firstItem() }} to {{ $centers->lastItem() }} of {{ $centers->total() }} centers
                    </small>
                    <div>
                        {{ $centers->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
