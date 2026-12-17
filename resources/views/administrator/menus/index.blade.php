@extends('administrator.layouts.admin')

@section('content')
<div class="col-12">
    @if (session('success') || session('message'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') ?? session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom">
            <div class="card-title mb-0">
                <h5 class="mb-1"><i class="bx bx-list-ul text-primary me-1"></i> Dynamic Menu Builder</h5>
                <small class="text-muted">Manage menus and role-based visibility for Global, Institute, and Student portals ({{ $menus->count() }} found)</small>
            </div>
            <div>
                <a class="btn btn-primary" href="{{ route('admin-add-menu') }}">
                    <i class="bx bx-plus me-1"></i> Add New Menu
                </a>
            </div>
        </div>

        <div class="card-body mt-3">
            <!-- Filters -->
            <form method="GET" action="{{ route('admin-menus') }}" class="row g-3 mb-4">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search by name or machine name..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="scope" class="form-select">
                        <option value="">All Scopes</option>
                        @foreach ($scopeLabels as $key => $label)
                            <option value="{{ $key }}" {{ request('scope') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="location" class="form-select">
                        <option value="">All Locations</option>
                        @foreach ($locationLabels as $key => $label)
                            <option value="{{ $key }}" {{ request('location') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                    @if (request('search') || request('scope') || request('location'))
                        <a href="{{ route('admin-menus') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name & Machine Name</th>
                            <th>Scope & Institute</th>
                            <th>Location</th>
                            <th>Visible Roles</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menus as $value)
                            @php
                                $menuRoles = $value->roles ?? [];
                            @endphp
                            <tr>
                                <td>
                                    <span class="fw-semibold d-block text-heading">{{ $value->name }}</span>
                                    <code class="small text-muted">{{ $value->machine_name }}</code>
                                </td>
                                <td>
                                    <span class="badge bg-label-{{ $value->scope === 'global' ? 'primary' : ($value->scope === 'institute' ? 'info' : 'warning') }}">
                                        {{ $scopeLabels[$value->scope] ?? ucfirst($value->scope) }}
                                    </span>
                                    @if ($value->institute)
                                        <small class="d-block text-muted mt-1">{{ $value->institute->name }}</small>
                                    @elseif ($value->scope !== 'global')
                                        <small class="d-block text-muted mt-1">All {{ ucfirst($value->scope) }}s</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-label-secondary">
                                        {{ $locationLabels[$value->location] ?? ucfirst($value->location) }}
                                    </span>
                                </td>
                                <td>
                                    @if (empty($menuRoles))
                                        <span class="badge bg-label-success">All Roles</span>
                                    @else
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($menuRoles as $roleName)
                                                <span class="badge bg-label-dark">{{ $roleName }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-label-primary">{{ $value->items_count ?? $value->items()->count() }}</span>
                                </td>
                                <td>
                                    @if ((string) $value->status === '1')
                                        <span class="badge bg-label-success">Active</span>
                                    @else
                                        <span class="badge bg-label-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin-menu-builder', $value->id) }}" class="btn btn-sm btn-primary" title="Open Menu Builder">
                                            <i class="bx bx-list-ul me-1"></i> Builder
                                        </a>
                                        <a href="{{ route('admin-view-menu', $value->id) }}" class="btn btn-sm btn-icon btn-outline-secondary" title="Edit Menu Settings">
                                            <i class="bx bx-edit-alt"></i>
                                        </a>
                                        <form action="{{ route('admin-delete-menu') }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure to delete this menu and its items?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $value->id }}">
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger delete-record" title="Delete Menu">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No menus found matching your filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
