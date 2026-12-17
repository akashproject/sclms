@php
    $currentCenterId = (string) old('center_id', $trainer?->center_id ?? ($selectedCenterId ?? ''));
    $currentState = old('state', $trainer?->state);
    $currentCity = old('city', $trainer?->city);
    $currentStatus = old('status', $trainer?->status ?? 'active');
    $hasLinkedUser = $trainer?->user_id !== null;
    $loginEnabled = (bool) old('enable_login', $trainer?->login_enabled ?? false);
    $defaultAvatar = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='150' height='150' viewBox='0 0 150 150'%3E%3Crect width='150' height='150' fill='%23e2e8f0'/%3E%3Ctext x='50%25' y='52%25' dominant-baseline='middle' text-anchor='middle' fill='%23475569' font-family='sans-serif' font-size='14' font-weight='600'%3ETrainer Photo%3C/text%3E%3C/svg%3E";
    $previewSrc = ! empty($trainer?->photo) ? asset($trainer->photo) : $defaultAvatar;
@endphp

<div class="row">
    <!-- Left Column: Primary Details (Same layout as Student) -->
    <div class="col-lg-8 col-md-12">
        <!-- Personal & Center Information -->
        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="mb-0 text-primary"><i class="bx bx-id-card me-2"></i>Personal &amp; Center Information</h5>
            </div>
            <div class="card-body pt-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="center_id" class="form-label fw-semibold">Assigned Center <span class="text-muted small">(Optional inside Institute)</span></label>
                        <select name="center_id" id="center_id" class="form-select @error('center_id') is-invalid @enderror">
                            <option value="">Institute Level (No Specific Center)</option>
                            @foreach ($centers as $center)
                                <option value="{{ $center->id }}" {{ $currentCenterId === (string) $center->id ? 'selected' : '' }}>
                                    {{ $center->name }} ({{ $center->code }}){{ $center->status === 'inactive' ? ' [Inactive]' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @if ($centers->isEmpty())
                            <small class="text-muted">No centers created yet. <a href="{{ route('institute-add-center', ['institute' => $subdomainParam]) }}">Add a center</a> to assign trainers to branches.</small>
                        @else
                            <small class="text-muted">Assign this trainer to a branch center within the institute</small>
                        @endif
                        @error('center_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="code" class="form-label fw-semibold">Trainer Code</label>
                        <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $trainer?->code) }}" placeholder="e.g. TRN-2026-001">
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $trainer?->name) }}" placeholder="e.g. Rajesh Kumar" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="slug" class="form-label fw-semibold">Slug <span class="text-muted small">(Auto-generated if blank)</span></label>
                        <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $trainer?->slug) }}" placeholder="e.g. rajesh-kumar" @if (! empty($trainer?->slug)) data-manually-edited="true" @endif>
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">
                            Email Address <span class="text-danger login-required-star {{ $loginEnabled ? '' : 'd-none' }}">*</span>
                        </label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $trainer?->email) }}" placeholder="trainer@example.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="mobile" class="form-label fw-semibold">
                            Mobile / Phone Number <span class="text-danger login-required-star {{ $loginEnabled ? '' : 'd-none' }}">*</span>
                        </label>
                        <input type="tel" name="mobile" id="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $trainer?->mobile) }}" placeholder="9876543210">
                        <small class="text-muted">10-digit mobile number enables OTP login.</small>
                        @error('mobile')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Professional & Expertise Details -->
        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="mb-0 text-primary"><i class="bx bx-book-bookmark me-2"></i>Professional &amp; Expertise Details</h5>
            </div>
            <div class="card-body pt-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="designation" class="form-label fw-semibold">Designation</label>
                        <input type="text" name="designation" id="designation" class="form-control @error('designation') is-invalid @enderror" value="{{ old('designation', $trainer?->designation) }}" placeholder="e.g. Senior Technical Trainer">
                        @error('designation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="specialization" class="form-label fw-semibold">Specialization / Domain</label>
                        <input type="text" name="specialization" id="specialization" class="form-control @error('specialization') is-invalid @enderror" value="{{ old('specialization', $trainer?->specialization) }}" placeholder="e.g. Tally, Accounting & GST">
                        @error('specialization')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="qualification" class="form-label fw-semibold">Qualification</label>
                        <input type="text" name="qualification" id="qualification" class="form-control @error('qualification') is-invalid @enderror" value="{{ old('qualification', $trainer?->qualification) }}" placeholder="e.g. M.Com, B.Tech, MBA">
                        @error('qualification')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="experience" class="form-label fw-semibold">Experience</label>
                        <input type="text" name="experience" id="experience" class="form-control @error('experience') is-invalid @enderror" value="{{ old('experience', $trainer?->experience) }}" placeholder="e.g. 5 Years">
                        @error('experience')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="bio" class="form-label fw-semibold">Trainer Bio / Profile Summary</label>
                        <textarea name="bio" id="bio" rows="3" class="form-control @error('bio') is-invalid @enderror" placeholder="Short biography, certifications, teaching background...">{{ old('bio', $trainer?->bio) }}</textarea>
                        @error('bio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Address & Contact Information -->
        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="mb-0 text-primary"><i class="bx bx-map me-2"></i>Address &amp; Contact Details</h5>
            </div>
            <div class="card-body pt-4">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="address" class="form-label fw-semibold">Residential Address</label>
                        <textarea name="address" id="address" rows="3" class="form-control @error('address') is-invalid @enderror" placeholder="Enter street address, apartment, etc.">{{ old('address', $trainer?->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="state" class="form-label fw-semibold">State</label>
                        <select name="state" id="state" class="form-select @error('state') is-invalid @enderror" data-cities-url="{{ route('institute-get-cities', ['institute' => $subdomainParam]) }}">
                            <option value="">Select State</option>
                            @foreach ($states as $st)
                                <option value="{{ $st->name }}" data-id="{{ $st->id }}" {{ $currentState === $st->name ? 'selected' : '' }}>
                                    {{ $st->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('state')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="city" class="form-label fw-semibold">City</label>
                        <select name="city" id="city" class="form-select @error('city') is-invalid @enderror" data-selected="{{ $currentCity }}">
                            <option value="">Select City</option>
                            @if (! empty($currentCity))
                                <option value="{{ $currentCity }}" selected>{{ $currentCity }}</option>
                            @endif
                        </select>
                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="pincode" class="form-label fw-semibold">Pincode / Zip Code</label>
                        <input type="text" name="pincode" id="pincode" class="form-control @error('pincode') is-invalid @enderror" value="{{ old('pincode', $trainer?->pincode) }}" placeholder="e.g. 700001">
                        @error('pincode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Profile Image, Account & Login, Controls (Same layout as Student) -->
    <div class="col-lg-4 col-md-12">
        <!-- Profile Image Card -->
        <div class="card mb-4 text-center">
            <div class="card-header border-bottom">
                <h5 class="mb-0 text-primary"><i class="bx bx-image me-2"></i>Profile Image</h5>
            </div>
            <div class="card-body pt-4">
                <div class="mb-3">
                    <img src="{{ $previewSrc }}" alt="Profile Preview" id="profile_preview" class="img-thumbnail rounded-circle mb-3" style="width: 130px; height: 130px; object-fit: cover;">
                </div>
                <div>
                    <input class="form-control @error('photo') is-invalid @enderror" type="file" id="photo" name="photo" accept="image/*" onchange="previewImage(this)">
                    <small class="text-muted d-block mt-1">Allowed JPG, PNG, GIF or WebP. Max size 2MB.</small>
                    @error('photo')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Account & Password Card (Login option like Student) -->
        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="mb-0 text-primary"><i class="bx bx-shield-quarter me-2"></i>Account &amp; Password</h5>
            </div>
            <div class="card-body pt-4">
                <input type="hidden" name="enable_login" value="0">
                <div class="form-check form-switch mb-3">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        role="switch"
                        id="enable_login"
                        name="enable_login"
                        value="1"
                        data-has-linked-user="{{ $hasLinkedUser ? '1' : '0' }}"
                        {{ $loginEnabled ? 'checked' : '' }}
                    >
                    <label class="form-check-label fw-semibold" for="enable_login">Enable Login Access</label>
                    <small class="text-muted d-block">Allow this trainer to log in using mobile OTP or password.</small>
                </div>

                <div id="login_credentials_fields" class="{{ $loginEnabled ? '' : 'd-none' }}">
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">
                            Password
                            @if (! $hasLinkedUser)
                                <span class="text-danger login-password-star">*</span>
                            @endif
                        </label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••">
                        @if ($hasLinkedUser)
                            <small class="text-muted">Leave blank to keep the existing password.</small>
                        @else
                            <small class="text-muted">Minimum 8 characters.</small>
                        @endif
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-semibold">
                            Confirm Password
                            @if (! $hasLinkedUser)
                                <span class="text-danger login-password-star">*</span>
                            @endif
                        </label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="••••••••">
                    </div>
                </div>

                <div class="mb-0">
                    <label for="status" class="form-label fw-semibold">Account Status <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="active" {{ $currentStatus === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $currentStatus === 'inactive' ? 'selected' : '' }}>Inactive / Pending</option>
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
                    <i class="bx bx-save me-1"></i> {{ $submitLabel }}
                </button>
                @if ($trainer === null)
                    <button type="reset" class="btn btn-outline-secondary w-100 py-2">
                        <i class="bx bx-refresh me-1"></i> Reset Form
                    </button>
                @else
                    <a href="{{ route('institute-trainers', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary w-100 py-2">
                        <i class="bx bx-arrow-back me-1"></i> Cancel
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
