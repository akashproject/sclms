@extends('administrator.layouts.admin')



@section('content')

	<div class="col-12">
		<div class="card">
			<form class="form-horizontal" method="post" action="{{ route('admin-update-page') }}">
				@csrf
				@method('PUT')
				<div class="card-body">
					<h4 class="card-title"> General Options </h4>
					@if ($errors->any())
						<div class="alert alert-danger">
							<ul>
								@foreach ($errors->all() as $error)
									<li>{{ $error }}</li>
								@endforeach
							</ul>
						</div>
					@endif

					@if(session()->has('message'))
						<div class="alert alert-success">
							{{ session()->get('message') }}
						</div>
					@endif

					<div class="row">
						<div class="col-md-7">
							<div class="mb-3 row">
								<label for="name" class="col-sm-3 text-right control-label col-form-label">Name</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="name" id="name" placeholder="Name Here"
										value="{{ $page->name }}">
								</div>
							</div>
							<div class="mb-3 row">
								<label for="slug" class="col-sm-3 text-right control-label col-form-label">Slug</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="slug" id="slug" placeholder="Slug Here"
										value="{{ $page->slug }}">
								</div>
							</div>

							<div class="form-group row mb-2">
								<label for="excerpt" class="col-sm-3 text-right control-label col-form-label">Exerpt</label>
								<div class="col-sm-9">
									<textarea class="form-control" name="excerpt" id="excerpt"
										placeholder="Enter excerpt Here">{{ $page->excerpt }}</textarea>
								</div>
							</div>

							<div class="mb-3 row">
								<label for="description"
									class="col-sm-3 text-right control-label col-form-label">Description</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="description" id="description"
										placeholder="Enter description Here">{{ $page->description }}</textarea>
								</div>
							</div>
						</div>

						<div class="col-md-5">
							<div class="mb-3 row">
								<label for="template"
									class="col-sm-3 text-right control-label col-form-label">Template</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="template" id="template"
										placeholder="Template Here" value="{{ $page->template }}">
								</div>
							</div>

							<div class="mb-3 row">
								<label for="state" class="col-sm-3 text-right control-label col-form-label">Enable
									OTP</label>
								<div class="col-sm-9">
									<select name="enable_otp" id="enable_otp" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Enable Otp</option>
										<option value="1" {{ ($page->enable_otp == '1') ? 'selected' : '' }}> Yes</option>
										<option value="0" {{ ($page->enable_otp == '0') ? 'selected' : '' }}> No </option>
									</select>
								</div>
							</div>
							<div class="mb-3 row">
								<label for="state" class="col-sm-3 text-right control-label col-form-label">Status</label>
								<div class="col-sm-9">
									<select name="status" id="status" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Update Status</option>
										<option value="1" {{ ($page->status == '1') ? 'selected' : '' }}> Publish</option>
										<option value="0" {{ ($page->status == '0') ? 'selected' : '' }}> Private </option>
									</select>
								</div>
							</div>
						</div>
					</div>

					<h4 class="card-title"> Search Engine Options </h4>

					<div class="row">
						<div class="col-md-7">
							<div class="mb-3 row">

								<label for="title" class="col-sm-3 text-right control-label col-form-label">Title</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="title" id="title" placeholder="Title Here"
										value="{{ $page->title }}">

								</div>

							</div>
							<div class="mb-3 row">

								<label for="meta_description" class="col-sm-3 text-right control-label col-form-label">Meta
									Description</label>

								<div class="col-sm-9">

									<textarea class="form-control" name="meta_description" id="meta_description"
										placeholder="Enter Meta Description Here">{{ $page->meta_description }}</textarea>

								</div>

							</div>
							<div class="mb-3 row">

								<label for="schema" class="col-sm-3 text-right control-label col-form-label">Schema
									Code</label>

								<div class="col-sm-9">

									<textarea class="form-control" name="schema" id="schema"
										placeholder="Enter Schema Code">{{ $page->schema }}</textarea>

								</div>

							</div>
							<div class="mb-3 row">

								<label for="utm_campaign"
									class="col-sm-3 text-right control-label col-form-label">Campaign</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="utm_campaign" id="utm_campaign"
										placeholder="Enter Utm Campaign Here" value="{{ $page->utm_campaign }}">

								</div>

							</div>
							<div class="mb-3 row">

								<label for="lead_type"
									class="col-sm-3 text-right control-label col-form-label">Communication Medium</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="lead_type" id="lead_type"
										placeholder="Enter Utm Campaign Here" value="{{ $page->lead_type }}">

								</div>

							</div>
							<div class="mb-3 row">

								<label for="utm_source"
									class="col-sm-3 text-right control-label col-form-label">Source</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="utm_source" id="utm_source"
										placeholder="Enter Utm Source Here" value="{{ $page->utm_source }}">

								</div>

							</div>
							<div class="mb-3 row">

								<label for="robots" class="col-sm-3 text-right control-label col-form-label">Robots
									Content</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="robots" id="robots"
										placeholder="Enter Center Pincode Here" value="{{ $page->robots }}">

								</div>

							</div>
							<div class="mb-3 row">
								<label for="canonical" class="col-sm-3 text-right control-label col-form-label">Cronical
									Url</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="canonical" id="canonical"
										placeholder="Enter Center Pincode Here" value="{{ $page->canonical }}">
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="border-top">
					<div class="card-body">
						<button type="submit" class="btn btn-primary">Submit</button>
						<input type="hidden" name="uuid" id="uuid" value="{{ $page->uuid }}">
					</div>
				</div>
			</form>
		</div>
	</div>
@endsection
@section('script')
@endsection