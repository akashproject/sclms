@extends('institute.layouts.app')

@section('content')
@php
    $studentName = trim(($student->first_name ?? '').' '.($student->last_name ?? ''));
    $defaultAvatar = 'https://dummyimage.com/150x150/e2e8f0/475569.png&text=Student+Photo';
    $avatarSrc = ! empty($student->avator)
        ? asset($student->avator)
        : (! empty($student->user?->featured_image) ? asset($student->user->featured_image) : $defaultAvatar);
    $dobValue = $student->dob ? \Illuminate\Support\Carbon::parse($student->dob)->format('Y-m-d') : '';
@endphp

<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12">
            <!-- Header Card -->
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h4 class="fw-bold mb-1"><i class="bx bx-edit-alt me-2 text-primary"></i>Edit Student: {{ $studentName !== '' ? $studentName : ($student->user?->name ?? $student->code) }}</h4>
                        <p class="text-muted mb-0">Update student registration details, contact information, and login status.</p>
                    </div>
                    <a href="{{ route('institute-students', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back me-1"></i> Back to Students
                    </a>
                </div>
            </div>

            <!-- Form -->
            <form class="form-horizontal" method="POST" action="{{ route('institute-update-student', ['institute' => $subdomainParam]) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="uuid" value="{{ $student->uuid }}">

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        <h6 class="alert-heading fw-bold mb-1"><i class="bx bx-error-circle me-1"></i> Please fix the following errors:</h6>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row">
                    <!-- Left Column -->
                    <div class="col-lg-8 col-md-12">
                        <!-- Personal Information -->
                        <div class="card mb-4">
                            <div class="card-header border-bottom">
                                <h5 class="mb-0 text-primary"><i class="bx bx-id-card me-2"></i>Personal Information</h5>
                            </div>
                            <div class="card-body pt-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="first_name" class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name', $student->first_name) }}" required>
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="last_name" class="form-label fw-semibold">Last Name</label>
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name', $student->last_name) }}">
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $student->email ?? $student->user?->email) }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="mobile" class="form-label fw-semibold">Mobile / Phone Number <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control @error('mobile') is-invalid @enderror" id="mobile" name="mobile" value="{{ old('mobile', $student->phone ?? $student->user?->mobile) }}" required>
                                        @error('mobile')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="dob" class="form-label fw-semibold">Date of Birth</label>
                                        <input type="date" class="form-control @error('dob') is-invalid @enderror" id="dob" name="dob" value="{{ old('dob', $dobValue) }}">
                                        @error('dob')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="gender" class="form-label fw-semibold">Gender</label>
                                        <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender">
                                            <option value="">Select Gender</option>
                                            <option value="male" {{ old('gender', $student->gender) === 'male' ? 'selected' : '' }}>Male</option>
                                            <option value="female" {{ old('gender', $student->gender) === 'female' ? 'selected' : '' }}>Female</option>
                                            <option value="other" {{ old('gender', $student->gender) === 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="student_code" class="form-label fw-semibold">Roll / Registration Number <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('student_code') is-invalid @enderror @error('code') is-invalid @enderror" id="student_code" name="student_code" value="{{ old('student_code', $student->code) }}" required>
                                        @error('student_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        @error('code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Address Information -->
                        <div class="card mb-4">
                            <div class="card-header border-bottom">
                                <h5 class="mb-0 text-primary"><i class="bx bx-map me-2"></i>Address & Contact Details</h5>
                            </div>
                            <div class="card-body pt-4">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="address" class="form-label fw-semibold">Residential Address</label>
                                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3">{{ old('address', $student->address) }}</textarea>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="city" class="form-label fw-semibold">City</label>
                                        <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $student->city) }}">
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="state" class="form-label fw-semibold">State</label>
                                        <input type="text" class="form-control @error('state') is-invalid @enderror" id="state" name="state" value="{{ old('state', $student->state) }}">
                                        @error('state')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="pincode" class="form-label fw-semibold">Pincode / Zip Code</label>
                                        <input type="text" class="form-control @error('pincode') is-invalid @enderror" id="pincode" name="pincode" value="{{ old('pincode', $student->pincode) }}">
                                        @error('pincode')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-lg-4 col-md-12">
                        <!-- Profile Image -->
                        <div class="card mb-4 text-center">
                            <div class="card-header border-bottom">
                                <h5 class="mb-0 text-primary"><i class="bx bx-image me-2"></i>Profile Image</h5>
                            </div>
                            <div class="card-body pt-4">
                                <div class="mb-3">
                                    <img src="{{ $avatarSrc }}" alt="Profile Preview" id="profile_preview" class="img-thumbnail rounded-circle mb-3" style="width: 130px; height: 130px; object-fit: cover;">
                                </div>
                                <div>
                                    <input class="form-control @error('profile_image') is-invalid @enderror" type="file" id="profile_image" name="profile_image" accept="image/*" onchange="previewImage(this)">
                                    <small class="text-muted d-block mt-1">Allowed JPG, PNG, GIF or WebP. Max size 2MB.</small>
                                    @error('profile_image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Account & Security -->
                        <div class="card mb-4">
                            <div class="card-header border-bottom">
                                <h5 class="mb-0 text-primary"><i class="bx bx-shield-quarter me-2"></i>Account & Password</h5>
                            </div>
                            <div class="card-body pt-4">
                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold">New Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Leave blank to keep unchanged">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password">
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label fw-semibold">Account Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="active" {{ old('status', $student->status) === 'active' || old('status', $student->status) === '1' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status', $student->status) === 'inactive' || old('status', $student->status) === '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Submit Controls -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <button type="submit" class="btn btn-primary w-100 mb-2 py-2 fw-bold">
                                    <i class="bx bx-save me-1"></i> Update Student
                                </button>
                                <a href="{{ route('institute-students', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary w-100 py-2">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profile_preview').src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
