@php
    $currentCenterId = (string) old('center_id', $trainer?->center_id ?? ($selectedCenterId ?? ''));
    $currentState = old('state', $trainer?->state);
    $currentCity = old('city', $trainer?->city);
    $currentStatus = old('status', $trainer?->status ?? 'active');
@endphp

<div class="row g-3">
    <!-- Center Relation Inside Institute -->
    <div class="col-md-6">
        <label for="center_id" class="form-label">Assigned Center <span class="text-muted small">(Optional inside Institute)</span></label>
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

    <!-- Trainer Code -->
    <div class="col-md-6">
        <label for="code" class="form-label">Trainer Code</label>
        <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $trainer?->code) }}" placeholder="e.g. TRN-001">
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Full Name -->
    <div class="col-md-6">
        <label for="name" class="form-label">Trainer Name <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $trainer?->name) }}" placeholder="e.g. Rajesh Kumar" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Slug -->
    <div class="col-md-6">
        <label for="slug" class="form-label">Slug <span class="text-muted small">(Auto-generated if blank)</span></label>
        <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $trainer?->slug) }}" placeholder="e.g. rajesh-kumar" @if (! empty($trainer?->slug)) data-manually-edited="true" @endif>
        @error('slug')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email -->
    <div class="col-md-6">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $trainer?->email) }}" placeholder="trainer@example.com">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Mobile -->
    <div class="col-md-6">
        <label for="mobile" class="form-label">Mobile / Phone</label>
        <input type="text" name="mobile" id="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $trainer?->mobile) }}" placeholder="+91 9876543210">
        @error('mobile')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Designation -->
    <div class="col-md-4">
        <label for="designation" class="form-label">Designation</label>
        <input type="text" name="designation" id="designation" class="form-control @error('designation') is-invalid @enderror" value="{{ old('designation', $trainer?->designation) }}" placeholder="e.g. Senior Technical Trainer">
        @error('designation')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Specialization -->
    <div class="col-md-4">
        <label for="specialization" class="form-label">Specialization / Domain</label>
        <input type="text" name="specialization" id="specialization" class="form-control @error('specialization') is-invalid @enderror" value="{{ old('specialization', $trainer?->specialization) }}" placeholder="e.g. Tally, Accounting & GST">
        @error('specialization')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Qualification -->
    <div class="col-md-4">
        <label for="qualification" class="form-label">Qualification</label>
        <input type="text" name="qualification" id="qualification" class="form-control @error('qualification') is-invalid @enderror" value="{{ old('qualification', $trainer?->qualification) }}" placeholder="e.g. M.Com, B.Tech, MBA">
        @error('qualification')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Experience -->
    <div class="col-md-6">
        <label for="experience" class="form-label">Experience</label>
        <input type="text" name="experience" id="experience" class="form-control @error('experience') is-invalid @enderror" value="{{ old('experience', $trainer?->experience) }}" placeholder="e.g. 5 Years">
        @error('experience')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Status -->
    <div class="col-md-6">
        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="active" {{ $currentStatus === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ $currentStatus === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Address -->
    <div class="col-12">
        <label for="address" class="form-label">Address</label>
        <textarea name="address" id="address" rows="2" class="form-control @error('address') is-invalid @enderror" placeholder="Full street address...">{{ old('address', $trainer?->address) }}</textarea>
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- State, City, Pincode -->
    <div class="col-md-4">
        <label for="state" class="form-label">State</label>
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
        <label for="city" class="form-label">City</label>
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
        <label for="pincode" class="form-label">Pincode / Zip Code</label>
        <input type="text" name="pincode" id="pincode" class="form-control @error('pincode') is-invalid @enderror" value="{{ old('pincode', $trainer?->pincode) }}" placeholder="e.g. 700001">
        @error('pincode')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Bio -->
    <div class="col-md-8">
        <label for="bio" class="form-label">Trainer Bio / Profile Summary</label>
        <textarea name="bio" id="bio" rows="3" class="form-control @error('bio') is-invalid @enderror" placeholder="Short biography, certifications, teaching background...">{{ old('bio', $trainer?->bio) }}</textarea>
        @error('bio')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Photo -->
    <div class="col-md-4">
        <label for="photo" class="form-label">Profile Photo</label>
        @if (! empty($trainer?->photo))
            <div class="mb-2">
                <img src="{{ asset($trainer->photo) }}" alt="{{ $trainer->name }}" class="rounded-circle border" width="64" height="64" style="object-fit: cover;">
            </div>
        @endif
        <input type="file" name="photo" id="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
        <small class="text-muted">JPG, PNG, GIF or WebP up to 2MB</small>
        @error('photo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
        <a href="{{ route('institute-trainers', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="bx bx-check me-1"></i> {{ $submitLabel }}</button>
    </div>
</div>
