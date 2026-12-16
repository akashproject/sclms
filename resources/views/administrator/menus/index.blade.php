@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($menus)
			<div class="card">
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1"> {{ count($menus) }} Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3">
						<div class="position-relative">
							<a class="btn create-new btn-primary" href="{{ route('admin-add-menu') }} ">
								<span>
									<span class="d-flex align-items-center gap-2">
										<i class="icon-base bx bx-plus icon-sm"></i>
										<span class="d-none d-sm-inline-block">Add New Record</span>
									</span>
								</span>
							</a>
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table id="" class="table table-striped">
							<thead>
								<tr>
									<th>Name</th>
									<th>Machine Name</th>
									<th>Status</th>
									<th>Created At</th>
									<th>Actions</th>
								</tr>
							</thead>

							<tbody>
								@foreach ($menus as $value)
									<tr>
										<td>{{ $value->name }}</td>
										<td>{{ $value->machine_name }}</td>
										<td>{{ ($value->status == "1") ? 'Active' : 'Deactive' }}</td>
										<td>{{ $value->created_at->format("d M, Y") }}</td>
										<td>
											<div class="d-inline-block text-nowrap d-flex">
												<a href="{{ route('admin-menu-builder', $value->id) }}" class="btn btn-sm btn-icon btn-primary me-2" title="Builder">
													<i class="bx bx-list-ul"></i>
												</a>
												@can('update')
													<a href="{{ route('admin-view-menu', $value->id) }}" class="btn btn-sm btn-icon">
														<i class="bx bx-edit"></i>
													</a>
												@endcan
												@can('delete')
													<form action="{{ route('admin-delete-menu') }}" method="POST"
														onsubmit="return confirm('Are you sure to delete this record?')">
														@csrf
														@method('DELETE')
														<input type="hidden" name="id" value="{{ $value->id }}">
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
@endsection
