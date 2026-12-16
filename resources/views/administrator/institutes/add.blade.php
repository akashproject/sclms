@extends('administrator.layouts.admin')

@section('content')
	<div class="col-12">
		<div class="card">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h5 class="mb-0"><i class="bx bx-plus-circle me-2"></i>Add New Institute</h5>
				<a href="{{ route('admin-institutes') }}" class="btn btn-outline-secondary btn-sm">
					<i class="bx bx-arrow-back me-1"></i> Back to List
				</a>
			</div>

			<form class="form-horizontal" method="POST" action="{{ route('institute.store') }}">
				@csrf
				<div class="card-body">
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

					@if (session()->has('message'))
						<div class="alert alert-success alert-dismissible fade show" role="alert">
							{{ session()->get('message') }}
							<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
						</div>
					@endif

					<h6 class="text-primary mb-3"><i class="bx bx-building me-1"></i> Institute Details</h6>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label for="name" class="form-label">Institute Name <span class="text-danger">*</span></label>
							<input name="name" class="form-control @error('name') is-invalid @enderror" type="text" id="name" value="{{ old('name') }}" placeholder="e.g. Apex Academy" required>
							@error('name')
								<div class="invalid-feedback">{{ $message }}</div>
							@enderror
						</div>

						<div class="col-md-6 mb-3">
							<label for="subdomain" class="form-label">Subdomain</label>
							<div class="input-group">
								<input name="subdomain" class="form-control @error('subdomain') is-invalid @enderror" type="text" id="subdomain" value="{{ old('subdomain') }}" placeholder="e.g. apex">
								<span class="input-group-text">.learnersmall.com</span>
							</div>
							@error('subdomain')
								<div class="invalid-feedback d-block">{{ $message }}</div>
							@enderror
						</div>

						<div class="col-md-6 mb-3">
							<label for="email" class="form-label">Institute Email</label>
							<input name="email" class="form-control @error('email') is-invalid @enderror" type="email" id="email" value="{{ old('email') }}" placeholder="contact@apex.com">
							@error('email')
								<div class="invalid-feedback">{{ $message }}</div>
							@enderror
						</div>

						<div class="col-md-6 mb-3">
							<label for="phone" class="form-label">Institute Phone</label>
							<input name="phone" class="form-control @error('phone') is-invalid @enderror" type="text" id="phone" value="{{ old('phone') }}" placeholder="+91 9876543210">
							@error('phone')
								<div class="invalid-feedback">{{ $message }}</div>
							@enderror
						</div>

						<div class="col-md-6 mb-3">
							<label for="logo" class="form-label">Logo URL</label>
							<input name="logo" class="form-control @error('logo') is-invalid @enderror" type="text" id="logo" value="{{ old('logo') }}" placeholder="/assets/images/logo.png">
							@error('logo')
								<div class="invalid-feedback">{{ $message }}</div>
							@enderror
						</div>

						<div class="col-md-6 mb-3">
							<label for="is_active" class="form-label">Status</label>
							<select name="is_active" id="is_active" class="form-select">
								<option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
								<option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
							</select>
						</div>
					</div>

					<hr class="my-4">

					<h6 class="text-primary mb-3"><i class="bx bx-user-check me-1"></i> Institute Admin Account</h6>
					<div class="row">
						<div class="col-md-4 mb-3">
							<label for="admin_name" class="form-label">Admin Name <span class="text-danger">*</span></label>
							<input name="admin_name" class="form-control @error('admin_name') is-invalid @enderror" type="text" id="admin_name" value="{{ old('admin_name') }}" placeholder="John Doe" required>
							@error('admin_name')
								<div class="invalid-feedback">{{ $message }}</div>
							@enderror
						</div>

						<div class="col-md-4 mb-3">
							<label for="admin_mobile" class="form-label">Admin Mobile Number <span class="text-danger">*</span></label>
							<input name="admin_mobile" class="form-control @error('admin_mobile') is-invalid @enderror" type="text" id="admin_mobile" value="{{ old('admin_mobile') }}" placeholder="9876543210" required>
							@error('admin_mobile')
								<div class="invalid-feedback">{{ $message }}</div>
							@enderror
						</div>

						<div class="col-md-4 mb-3">
							<label for="admin_password" class="form-label">Password <span class="text-danger">*</span></label>
							<input name="admin_password" class="form-control @error('admin_password') is-invalid @enderror" type="password" id="admin_password" placeholder="Minimum 8 characters" required>
							@error('admin_password')
								<div class="invalid-feedback">{{ $message }}</div>
							@enderror
						</div>
					</div>
				</div>

				<div class="card-footer d-flex justify-content-end gap-2">
					<a href="{{ route('admin-institutes') }}" class="btn btn-outline-secondary">Cancel</a>
					<button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i> Save Institute</button>
				</div>
			</form>
		</div>
	</div>
@endsection
