@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($pages)
			<div class="card">
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1"> {{ count($pages) }} Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3">
						<div class="dt-buttons btn-group flex-wrap mb-0 gap-3">
							<form method="post" action="{{ route('admin-restore-all-page') }} "
								onsubmit="return confirm('are you sure to restore all records?')">
								@csrf
								@method('PUT')
								<button type="submit" class="btn create-new btn-primary">
									<span class="d-flex align-items-center gap-2">
										<i class="icon-base bx bx-refresh icon-sm"></i>
										<span class="d-none d-sm-inline-block">Restore all</span>
									</span>
								</button>
							</form>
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
									<th>Slug</th>
									<th>Status</th>
									<th>Actions</th>
								</tr>
							</thead>

							<tbody>
								@foreach ($pages as $value)
									<tr>
										<td>{{ $value->name }}</td>
										<td>{{ $value->slug }}</td>
										<td>{{ ($value->status == "1") ? 'Active' : 'Deactive' }}</td>
										<td>
											<div class="d-inline-block text-nowrap d-flex">
												@can('update')
													<form method="post" action="{{ route('admin-restore-page') }}"
														onsubmit="return confirm('Do you really want to restore this record?')">
														@csrf
														@method('PUT')
														<input type="hidden" name="uuid" value="{{ $value->uuid }}">
														<button class="btn btn-sm btn-icon">
															<i class="bx bx-refresh"></i>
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
@section('script')
	<!-- ============================================================== -->
	<!-- CHARTS -->
@endsection