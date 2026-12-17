@extends('institute.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    @if (session('success') || session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="bx bx-check-circle me-2 fs-4"></i>
                <div>{{ session('success') ?? session('message') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-start justify-content-between">
                    <div>
                        <span class="text-heading">Total Modules</span>
                        <h4 class="mb-0 mt-2">{{ $stats['total'] }}</h4>
                        <small class="text-muted">All curriculum modules</small>
                    </div>
                    <span class="avatar-initial rounded bg-label-primary p-2"><i class="bx bx-layer fs-4"></i></span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-start justify-content-between">
                    <div>
                        <span class="text-heading">Active Modules</span>
                        <h4 class="mb-0 mt-2 text-success">{{ $stats['active'] }}</h4>
                        <small class="text-muted">Ready for courses</small>
                    </div>
                    <span class="avatar-initial rounded bg-label-success p-2"><i class="bx bx-check-circle fs-4"></i></span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-start justify-content-between">
                    <div>
                        <span class="text-heading">Total Chapters</span>
                        <h4 class="mb-0 mt-2 text-info">{{ $stats['chapters'] }}</h4>
                        <small class="text-muted">PDF &amp; Video chapters</small>
                    </div>
                    <span class="avatar-initial rounded bg-label-info p-2"><i class="bx bx-collection fs-4"></i></span>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-start justify-content-between">
                    <div>
                        <span class="text-heading">Trashed</span>
                        <h4 class="mb-0 mt-2 text-danger">{{ $stats['trashed'] }}</h4>
                        <small class="text-muted">Deleted modules</small>
                    </div>
                    <span class="avatar-initial rounded bg-label-danger p-2"><i class="bx bx-trash fs-4"></i></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Modules List Card -->
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom">
            <div class="card-title mb-0">
                <h5 class="mb-1 d-flex align-items-center gap-2">
                    <i class="bx bx-layer text-primary"></i> Modules &amp; Chapters Library
                </h5>
                <small class="text-muted">Manage modules with PDF/Video chapters. Every active module automatically works both individually as a Single-Module Course and inside Multi-Module Courses.</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('institute-trash-modules', ['institute' => $subdomainParam]) }}" class="btn btn-outline-danger">
                    <i class="bx bx-trash me-1"></i> Trash ({{ $stats['trashed'] }})
                </a>
                <a href="{{ route('institute-add-module', ['institute' => $subdomainParam]) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i> Add New Module
                </a>
            </div>
        </div>

        <div class="card-body mt-3">
            <form method="GET" action="{{ url()->current() }}" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-5">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-search"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Search module title or code..." value="{{ request('search') }}">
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
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Module</th>
                            <th>Chapters (PDF/Video)</th>
                            <th>Courses Linked</th>
                            <th>Standalone Course</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($modules as $module)
                            <tr>
                                <td>
                                    <span class="fw-semibold d-block text-heading">{{ $module->title }}</span>
                                    @if ($module->code)
                                        <code class="text-muted">{{ $module->code }}</code>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('institute-view-module', ['institute' => $subdomainParam, 'uuid' => $module->uuid, 'tab' => 'chapters']) }}" class="badge bg-label-info text-decoration-none">
                                        <i class="bx bx-collection me-1"></i>{{ $module->chapters_count }} {{ Str::plural('Chapter', $module->chapters_count) }}
                                    </a>
                                </td>
                                <td>
                                    <span class="badge bg-label-secondary">{{ $module->courses_count }} {{ Str::plural('Course', $module->courses_count) }}</span>
                                </td>
                                <td>
                                    @if ($module->standaloneCourse)
                                        <a href="{{ route('institute-view-course', ['institute' => $subdomainParam, 'uuid' => $module->standaloneCourse->uuid]) }}" class="badge bg-label-primary text-decoration-none">
                                            <i class="bx bx-book me-1"></i>Single-Module Course ({{ $module->standaloneCourse->price > 0 ? number_format((float) $module->standaloneCourse->price, 2) : 'Free' }})
                                        </a>
                                    @else
                                        <span class="badge bg-label-secondary">Active</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-label-{{ $module->status === 'active' ? 'success' : 'warning' }}">{{ ucfirst($module->status) }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('institute-view-module', ['institute' => $subdomainParam, 'uuid' => $module->uuid, 'tab' => 'chapters']) }}" class="btn btn-sm btn-outline-info" title="Manage Chapters">
                                            <i class="bx bx-list-plus me-1"></i> Chapters
                                        </a>
                                        <a href="{{ route('institute-view-module', ['institute' => $subdomainParam, 'uuid' => $module->uuid]) }}" class="btn btn-sm btn-icon btn-outline-primary" title="Edit Module">
                                            <i class="bx bx-edit-alt"></i>
                                        </a>
                                        <form action="{{ route('institute-delete-module', ['institute' => $subdomainParam]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this module?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="uuid" value="{{ $module->uuid }}">
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete Module">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    No modules found. Click "Add New Module" to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($modules->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <small class="text-muted">Showing {{ $modules->firstItem() }} to {{ $modules->lastItem() }} of {{ $modules->total() }} modules</small>
                    <div>{{ $modules->withQueryString()->links() }}</div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
