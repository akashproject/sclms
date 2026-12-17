@extends($layoutView)

@section('content')
@php
    $defaultAvatar = url('assets/administrator/img/avatars/1.png');
    $avatarSrc = ! empty($user->featured_image) ? asset($user->featured_image) : $defaultAvatar;
    $hasTrainerProfile = $user->trainer !== null;
    $hasStudentProfile = $user->student !== null;
    $hasTeacherProfile = $user->teacher !== null;
@endphp

<div class="container-fluid flex-grow-1 container-p-y py-4">
    <!-- Header Card -->
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h4 class="fw-bold mb-1">My Profile</h4>
                <p class="text-muted mb-0">
                    Manage your personal account information, contact details, and password.
                    <span class="badge bg-label-primary ms-1">{{ $roleLabel }}</span>
                    @if ($user->institute)
                        <span class="badge bg-label-info ms-1">{{ $user->institute->name }}</span>
                    @endif
                </p>
            </div>
            <a href="{{ $dashboardBackUrl }}" class="btn btn-outline-secondary">
                Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Flash & Validation Messages -->
    @if (session('success') || session('message'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') ?? session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <h6 class="alert-heading fw-bold mb-1">Please fix the following errors:</h6>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Left Column: Account & Role Information -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header border-bottom">
                    <h5 class="mb-0 text-primary">Personal Information</h5>
                </div>
                <div class="card-body pt-4">
                    <form method="POST" action="{{ $profileUpdateRoute }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="d-flex align-items-center gap-4 mb-4 pb-3 border-bottom">
                            <img src="{{ $avatarSrc }}" alt="{{ $user->name }}" id="my_profile_preview" class="rounded-circle border" style="width: 90px; height: 90px; object-fit: cover;">
                            <div>
                                <label for="featured_image" class="form-label fw-semibold d-block">Profile Photo</label>
                                <input type="file" name="featured_image" id="featured_image" class="form-control form-control-sm @error('featured_image') is-invalid @enderror" accept="image/*" onchange="previewMyProfilePhoto(this)">
                                <small class="text-muted">JPG, PNG, GIF or WebP (max 2MB)</small>
                                @error('featured_image')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="mobile" class="form-label fw-semibold">Mobile / Phone Number <span class="text-danger">*</span></label>
                                <input type="text" name="mobile" id="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $user->mobile) }}" required>
                                @error('mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="user_role" class="form-label fw-semibold">User Role</label>
                                <input type="text" id="user_role" class="form-control bg-light" value="{{ $roleLabel }}" readonly disabled aria-readonly="true">
                                <small class="text-muted">Assigned role is read-only.</small>
                            </div>

                            @if ($user->institute)
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Institute</label>
                                    <input type="text" class="form-control" value="{{ $user->institute->name }}" disabled>
                                </div>
                            @endif

                            @if ($hasTrainerProfile || $hasTeacherProfile)
                                @php
                                    $linkedDesignation = $user->trainer?->designation ?? $user->teacher?->designation;
                                    $linkedBio = $user->trainer?->bio ?? $user->teacher?->bio;
                                @endphp
                                <div class="col-md-6">
                                    <label for="designation" class="form-label fw-semibold">Designation</label>
                                    <input type="text" name="designation" id="designation" class="form-control" value="{{ old('designation', $linkedDesignation) }}">
                                </div>
                            @endif

                            @if ($hasTrainerProfile)
                                <div class="col-md-6">
                                    <label for="specialization" class="form-label fw-semibold">Specialization</label>
                                    <input type="text" name="specialization" id="specialization" class="form-control" value="{{ old('specialization', $user->trainer->specialization) }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="qualification" class="form-label fw-semibold">Qualification</label>
                                    <input type="text" name="qualification" id="qualification" class="form-control" value="{{ old('qualification', $user->trainer->qualification) }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="experience" class="form-label fw-semibold">Experience</label>
                                    <input type="text" name="experience" id="experience" class="form-control" value="{{ old('experience', $user->trainer->experience) }}">
                                </div>
                            @endif

                            @if ($hasTrainerProfile || $hasTeacherProfile)
                                <div class="col-12">
                                    <label for="bio" class="form-label fw-semibold">Bio / Profile Summary</label>
                                    <textarea name="bio" id="bio" rows="3" class="form-control">{{ old('bio', $linkedBio) }}</textarea>
                                </div>
                            @endif

                            @if ($hasTrainerProfile || $hasStudentProfile)
                                @php
                                    $linkedAddress = $user->trainer?->address ?? $user->student?->address;
                                    $linkedCity = $user->trainer?->city ?? $user->student?->city;
                                    $linkedState = $user->trainer?->state ?? $user->student?->state;
                                    $linkedPincode = $user->trainer?->pincode ?? $user->student?->pincode;
                                @endphp
                                <div class="col-12">
                                    <label for="address" class="form-label fw-semibold">Address</label>
                                    <textarea name="address" id="address" rows="2" class="form-control">{{ old('address', $linkedAddress) }}</textarea>
                                </div>
                                <div class="col-md-4">
                                    <label for="city" class="form-label fw-semibold">City</label>
                                    <input type="text" name="city" id="city" class="form-control" value="{{ old('city', $linkedCity) }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="state" class="form-label fw-semibold">State</label>
                                    <input type="text" name="state" id="state" class="form-control" value="{{ old('state', $linkedState) }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="pincode" class="form-label fw-semibold">Pincode</label>
                                    <input type="text" name="pincode" id="pincode" class="form-control" value="{{ old('pincode', $linkedPincode) }}">
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column: Security & Password -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header border-bottom">
                    <h5 class="mb-0 text-primary">Change Password</h5>
                </div>
                <div class="card-body pt-4">
                    <form method="POST" action="{{ $passwordUpdateRoute }}">
                        @csrf
                        @method('PUT')

                        @if ($hasPassword)
                            <div class="mb-3">
                                <label for="current_password" class="form-label fw-semibold">Current Password <span class="text-danger">*</span></label>
                                <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">New Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label fw-semibold">Confirm New Password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-outline-primary w-100">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function previewMyProfilePhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const preview = document.getElementById('my_profile_preview');
                if (preview && e.target && typeof e.target.result === 'string') {
                    preview.src = e.target.result;
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
