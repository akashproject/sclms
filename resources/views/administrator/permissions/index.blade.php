@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($permissions)
			<div class="card">
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1"> {{ count($permissions) }} Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3">
						<div class="position-relative">
							<button class="btn add-new btn-primary" tabindex="0" aria-controls="DataTables_Table_0"
								type="button" data-bs-toggle="modal" data-bs-target="#addPermissionModal">
								<span><i class="icon-base bx bx-plus icon-xs me-0 me-sm-2"></i>
									<span class="d-none d-sm-inline-block">Add Permission</span>
								</span>
							</button>
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3">
						<div class="position-relative">
							<div class="input-group input-group-merge">
								<span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search"></i></span>
								<input type="text" class="form-control" placeholder="Search..." aria-label="Search...">
							</div>
						</div>
					</div>
					<div class="table-responsive">
						<table id="" class="table table-striped">
							<thead>
								<tr>
									<th>Name</th>
									<th>Guard Name</th>
									<th>Created At</th>
									<th>Actions</th>
								</tr>
							</thead>

							<tbody>
								@foreach ($permissions as $permission)
									<tr>
										<td>{{ $permission->name }}</td>
										<td>{{ $permission->guard_name }}</td>
										<td>{{ $permission->created_at->format("d M, Y") }}</td>
										<td>
											<div class="d-inline-block text-nowrap d-flex">
												@can('update')
													<a href="{{ route('admin-view-page', $permission->id) }}"
														class="btn btn-sm btn-icon">
														<i class="bx bx-edit"></i>
													</a>
												@endcan
												@can('delete')
													<form action="{{ route('admin-delete-page', $permission->id) }}" method="POST"
														onsubmit="return confirm('Are you sure to delete this record?')">
														@csrf
														@method('DELETE')
														<input type="hidden" name="id" value="{{ $permission->id }}">
														<button type="submit" class="btn btn-sm btn-icon delete-record">
															<i class="bx bx-trash"></i>
														</button>
													</form>
												@endcan
											</div>
										</td>
									</tr>
								@endforeach
							</tbody>
						</table>
					</div>
				</div>
			</div>
		@endif
	</div>
	<div class="modal fade" id="addPermissionModal" tabindex="-1" aria-modal="true" role="dialog">
		<div class="modal-dialog modal-dialog-centered modal-simple">
			<div class="modal-content">
				<div class="modal-body">
					<button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
					<div class="text-center mb-6">
						<h4 class="mb-2">Add New Permission</h4>
						<p>Permissions you may use and assign to your users.</p>
					</div>
					<form class="" action="{{ route('admin-create-permission') }}" method="POST">
						@csrf
						<div class="col-12 form-control-validation mb-4 fv-plugins-icon-container">
							<label class="form-label" for="name">Permission Name</label>
							<input type="text" id="name" name="name" class="form-control" placeholder="Permission Name"
								autofocus="">
							<div
								class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
							</div>
						</div>
						<div class="col-12 text-center demo-vertical-spacing">
							<button type="submit" class="btn btn-primary me-sm-4 me-1">Create Permission</button>
						</div>
						<input type="hidden" name="guard_name" value="web">
					</form>
				</div>
			</div>
		</div>
	</div>
@endsection
@section('script')
	<!-- ============================================================== -->
	<!-- CHARTS -->
@endsection