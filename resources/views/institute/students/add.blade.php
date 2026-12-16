@extends(view()->exists('institute.layouts.institute') ? 'institute.layouts.institute' : (view()->exists('institute.layouts.app') ? 'institute.layouts.app' : 'administrator.layouts.admin'))

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12">
            <!-- Header Card -->
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="fw-bold mb-1"><i class="bx bx-user-plus me-2 text-primary"></i>Add New Student</h4>
                        <p class="text-muted mb-0">Fill in the details below to register a new student under the institute.</p>
                    </div>
                </div>
            </div>

            @php
                $subdomainParam = $loggedInUser->institute->subdomain ?? (is_object(request()->route('institute')) ? request()->route('institute')->subdomain : request()->route('institute'));
            @endphp
            <!-- Form Card -->
            <form class="form-horizontal" method="POST" action="{{ route('institute-create-student', ['institute' => $subdomainParam]) }}" enctype="multipart/form-data">
                @csrf
                
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h6 class="alert-heading fw-bold mb-1"><i class="bx bx-error-circle me-1"></i> Please fix the following errors:</h6>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session()->has('message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bx bx-check-circle me-1"></i> {{ session()->get('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row">
                    <!-- Left Column: Primary Details -->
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
                                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name') }}" placeholder="e.g. Rahul" required>
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="last_name" class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name') }}" placeholder="e.g. Sharma" required>
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="student@example.com" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="mobile" class="form-label fw-semibold">Mobile / Phone Number <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control @error('mobile') is-invalid @enderror" id="mobile" name="mobile" value="{{ old('mobile') }}" placeholder="+91 9876543210" required>
                                        @error('mobile')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="dob" class="form-label fw-semibold">Date of Birth</label>
                                        <input type="date" class="form-control @error('dob') is-invalid @enderror" id="dob" name="dob" value="{{ old('dob') }}">
                                        @error('dob')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="gender" class="form-label fw-semibold">Gender</label>
                                        <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender">
                                            <option value="">Select Gender</option>
                                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-12">
                                        <label for="father_name" class="form-label fw-semibold">Father's / Guardian's Name</label>
                                        <input type="text" class="form-control @error('father_name') is-invalid @enderror" id="father_name" name="father_name" value="{{ old('father_name') }}" placeholder="Enter Guardian Name">
                                        @error('father_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Academic & Course Info -->
                        <div class="card mb-4">
                            <div class="card-header border-bottom">
                                <h5 class="mb-0 text-primary"><i class="bx bx-book-bookmark me-2"></i>Enrollment & Course Details</h5>
                            </div>
                            <div class="card-body pt-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="course_id" class="form-label fw-semibold">Enrolled Course <span class="text-danger">*</span></label>
                                        <select class="form-select select2 @error('course_id') is-invalid @enderror" id="course_id" name="course_id" required>
                                            <option value="">Select Course</option>
                                            @if(isset($courses) && count($courses) > 0)
                                                @foreach($courses as $c)
                                                    <option value="{{ $c->id }}" {{ old('course_id') == $c->id ? 'selected' : '' }}>{{ $c->name ?? $c->title }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('course_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="roll_number" class="form-label fw-semibold">Roll / Registration Number</label>
                                        <input type="text" class="form-control @error('roll_number') is-invalid @enderror" id="roll_number" name="roll_number" value="{{ old('roll_number') }}" placeholder="e.g. STU-2026-001">
                                        @error('roll_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="admission_date" class="form-label fw-semibold">Admission Date</label>
                                        <input type="date" class="form-control @error('admission_date') is-invalid @enderror" id="admission_date" name="admission_date" value="{{ old('admission_date', date('Y-m-d')) }}">
                                        @error('admission_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="batch_name" class="form-label fw-semibold">Batch</label>
                                        <input type="text" class="form-control @error('batch_name') is-invalid @enderror" id="batch_name" name="batch_name" value="{{ old('batch_name') }}" placeholder="e.g. Morning Batch A1">
                                        @error('batch_name')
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
                                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" placeholder="Enter street address, apartment, etc.">{{ old('address') }}</textarea>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="city" class="form-label fw-semibold">City</label>
                                        <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city') }}" placeholder="e.g. Kolkata">
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="state" class="form-label fw-semibold">State</label>
                                        <input type="text" class="form-control @error('state') is-invalid @enderror" id="state" name="state" value="{{ old('state') }}" placeholder="e.g. West Bengal">
                                        @error('state')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="pincode" class="form-label fw-semibold">Pincode / Zip Code</label>
                                        <input type="text" class="form-control @error('pincode') is-invalid @enderror" id="pincode" name="pincode" value="{{ old('pincode') }}" placeholder="e.g. 700001">
                                        @error('pincode')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Sidebar / Status & Account Controls -->
                    <div class="col-lg-4 col-md-12">
                        <!-- Profile Image Card -->
                        <div class="card mb-4 text-center">
                            <div class="card-header border-bottom">
                                <h5 class="mb-0 text-primary"><i class="bx bx-image me-2"></i>Profile Image</h5>
                            </div>
                            <div class="card-body pt-4">
                                <div class="mb-3">
                                    <img src="https://dummyimage.com/150x150/e2e8f0/475569.png&text=Student+Photo" alt="Profile Preview" id="profile_preview" class="img-thumbnail rounded-circle mb-3" style="width: 130px; height: 130px; object-fit: cover;">
                                </div>
                                <div>
                                    <input class="form-control @error('profile_image') is-invalid @enderror" type="file" id="profile_image" name="profile_image" accept="image/*" onchange="previewImage(this)">
                                    <small class="text-muted d-block mt-1">Allowed JPG, PNG or GIF. Max size 2MB.</small>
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
                                    <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label fw-semibold">Account Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive / Pending</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Action Controls Card -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <button type="submit" class="btn btn-primary w-100 mb-2 py-2 fw-bold">
                                    <i class="bx bx-save me-1"></i> Save Student
                                </button>
                                <button type="reset" class="btn btn-outline-secondary w-100 py-2">
                                    <i class="bx bx-refresh me-1"></i> Reset Form
                                </button>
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
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
