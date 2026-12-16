@extends('administrator.layouts.admin')

@section('content')
	<div class="col-12">
		@if (session()->has('message'))
			<div class="alert alert-success alert-dismissible fade show" role="alert">
				{{ session()->get('message') }}
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		@endif

		@if ($errors->any())
			<div class="alert alert-danger alert-dismissible fade show" role="alert">
				<ul class="mb-0">
					@foreach ($errors->all() as $error)
						<li>{{ $error }}</li>
					@endforeach
				</ul>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		@endif

		<!-- Stats Cards -->
		<div class="row g-4 mb-4">
			<div class="col-sm-6 col-xl-3">
				<div class="card">
					<div class="card-body">
						<div class="d-flex align-items-start justify-content-between">
							<div class="content-left">
								<span>Total Institutes</span>
								<div class="d-flex align-items-end mt-2">
									<h4 class="mb-0 me-2">{{ $stats['total'] ?? 0 }}</h4>
								</div>
							</div>
							<div class="avatar">
								<span class="avatar-initial rounded bg-label-primary">
									<i class="bx bx-building fs-4"></i>
								</span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-6 col-xl-3">
				<div class="card">
					<div class="card-body">
						<div class="d-flex align-items-start justify-content-between">
							<div class="content-left">
								<span>Active</span>
								<div class="d-flex align-items-end mt-2">
									<h4 class="mb-0 me-2 text-success">{{ $stats['active'] ?? 0 }}</h4>
								</div>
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
				<div class="card">
					<div class="card-body">
						<div class="d-flex align-items-start justify-content-between">
							<div class="content-left">
								<span>Inactive</span>
								<div class="d-flex align-items-end mt-2">
									<h4 class="mb-0 me-2 text-warning">{{ $stats['inactive'] ?? 0 }}</h4>
								</div>
							</div>
							<div class="avatar">
								<span class="avatar-initial rounded bg-label-warning">
									<i class="bx bx-x-circle fs-4"></i>
								</span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-6 col-xl-3">
				<div class="card">
					<div class="card-body">
						<div class="d-flex align-items-start justify-content-between">
							<div class="content-left">
								<span>Trashed</span>
								<div class="d-flex align-items-end mt-2">
									<h4 class="mb-0 me-2 text-danger">{{ $stats['trashed'] ?? 0 }}</h4>
								</div>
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

		<!-- Main Card -->
		<div class="card">
			<div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
				<div class="card-title mb-0">
					<h5 class="mb-1"><i class="bx bx-building me-2"></i>Institutes</h5>
					<small class="text-muted">Manage registered educational institutes</small>
				</div>
				<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
					<a class="btn btn-primary" href="{{ route('institute.add') }}">
						<span class="d-flex align-items-center gap-2">
							<i class="bx bx-plus"></i>
							<span>Add New Institute</span>
						</span>
					</a>
					<a class="btn btn-outline-danger" href="{{ route('admin-institutes.trash') }}">
						<span class="d-flex align-items-center gap-2">
							<i class="bx bx-trash"></i>
							<span>Trash ({{ $stats['trashed'] ?? 0 }})</span>
						</span>
					</a>
				</div>
			</div>

			<div class="card-body">
				<!-- Search and Filter Bar -->
				<form method="GET" action="{{ route('admin-institutes') }}" class="mb-4">
					<div class="row g-3">
						<div class="col-md-5">
							<div class="input-group input-group-merge">
								<span class="input-group-text"><i class="bx bx-search"></i></span>
								<input type="text" name="search" class="form-control" placeholder="Search by name, subdomain, email or phone..." value="{{ request('search') }}">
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
							<button type="submit" class="btn btn-primary">Filter</button>
							@if(request('search') || request('status'))
								<a href="{{ route('admin-institutes') }}" class="btn btn-outline-secondary">Reset</a>
							@endif
						</div>
					</div>
				</form>

				<div class="table-responsive">
					<table class="table table-striped table-hover">
						<thead>
							<tr>
								<th>Institute</th>
								<th>Subdomain</th>
								<th>Email</th>
								<th>Phone</th>
								<th>Status</th>
								<th>Created At</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							@forelse ($institutes as $value)
								<tr>
									<td>
										<div class="d-flex align-items-center gap-2">
											@if($value->logo)
												<img src="{{ asset($value->logo) }}" alt="{{ $value->name }}" class="rounded-circle" width="36" height="36">
											@else
												<div class="avatar avatar-sm">
													<span class="avatar-initial rounded-circle bg-label-primary">{{ strtoupper(substr($value->name, 0, 2)) }}</span>
												</div>
											@endif
											<div>
												<strong class="d-block">{{ $value->name }}</strong>
											</div>
										</div>
									</td>
									<td>
										@if($value->subdomain)
											<code>{{ $value->subdomain }}</code>
										@else
											<span class="text-muted">N/A</span>
										@endif
									</td>
									<td>{{ $value->email ?? 'N/A' }}</td>
									<td>{{ $value->phone ?? 'N/A' }}</td>
									<td>
										@if ($value->is_active)
											<span class="badge bg-label-success">Active</span>
										@else
											<span class="badge bg-label-warning">Inactive</span>
										@endif
									</td>
									<td>{{ $value->created_at ? $value->created_at->format('d M, Y') : 'N/A' }}</td>
									<td>
										<div class="d-flex align-items-center gap-2">
											<a href="http://{{ $value->subdomain }}.{{ request()->getHost() }}" class="btn btn-sm btn-icon btn-outline-primary" title="View Institute" target="_blank">
												<i class="bx bx-show"></i>
											</a>
											<a href="{{ route('institute.show', $value->uuid) }}" class="btn btn-sm btn-icon btn-outline-primary" title="Edit / View Details">
												<i class="bx bx-edit"></i>
											</a>
											<form action="{{ route('institute.delete') }}" method="POST" onsubmit="return confirm('Are you sure you want to move this institute to trash?')">
												@csrf
												@method('DELETE')
												<input type="hidden" name="uuid" value="{{ $value->uuid }}">
												<button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Trash Institute">
													<i class="bx bx-trash"></i>
												</button>
											</form>
										</div>
									</td>
								</tr>
							@empty
								<tr>
									<td colspan="7" class="text-center py-4">
										<div class="text-muted">No institutes found matching your criteria.</div>
									</td>
								</tr>
							@endforelse
						</tbody>
					</table>
				</div>

				<div class="mt-3">
					{{ $institutes->links() }}
				</div>
			</div>
		</div>
	</div>
@endsection
