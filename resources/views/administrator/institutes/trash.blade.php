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

		<div class="card">
			<div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
				<div class="card-title mb-0">
					<h5 class="mb-1 text-danger"><i class="bx bx-trash me-2"></i>Trashed Institutes</h5>
					<small class="text-muted">{{ count($institutes) }} trashed record(s) found</small>
				</div>
				<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
					<a href="{{ route('admin-institutes') }}" class="btn btn-outline-secondary">
						<i class="bx bx-arrow-back me-1"></i> Back to Institutes
					</a>
					@if(count($institutes) > 0)
						<form action="{{ route('institute.restore-all') }}" method="POST" onsubmit="return confirm('Are you sure you want to restore all trashed institutes?')">
							@csrf
							<button type="submit" class="btn btn-success">
								<i class="bx bx-undo me-1"></i> Restore All
							</button>
						</form>
					@endif
				</div>
			</div>

			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-striped table-hover">
						<thead>
							<tr>
								<th>Institute</th>
								<th>Subdomain</th>
								<th>Email</th>
								<th>Phone</th>
								<th>Deleted At</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							@forelse ($institutes as $value)
								<tr>
									<td>
										<div class="d-flex align-items-center gap-2">
											<div class="avatar avatar-sm">
												<span class="avatar-initial rounded-circle bg-label-danger">{{ strtoupper(substr($value->name, 0, 2)) }}</span>
											</div>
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
									<td>{{ $value->deleted_at ? $value->deleted_at->format('d M, Y H:i') : 'N/A' }}</td>
									<td>
										<form action="{{ route('institute.restore') }}" method="POST" class="d-inline">
											@csrf
											<input type="hidden" name="uuid" value="{{ $value->uuid }}">
											<button type="submit" class="btn btn-sm btn-success">
												<i class="bx bx-undo me-1"></i> Restore
											</button>
										</form>
									</td>
								</tr>
							@empty
								<tr>
									<td colspan="6" class="text-center py-4">
										<div class="text-muted">No trashed institutes found.</div>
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
