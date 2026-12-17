@extends('institute.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <!-- Header Card -->
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-1"><i class="bx bx-edit-alt me-2 text-primary"></i>Edit Center: {{ $center->name }}</h4>
                <p class="text-muted mb-0">Update center details, contact information, or operational status.</p>
            </div>
            <a href="{{ route('institute-centers', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i> Back to Centers
            </a>
        </div>
    </div>

    <!-- Flash & Error Alerts -->
    @if (session('success') || session('message'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bx bx-check-circle me-1 fs-4"></i> {{ session('success') ?? session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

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

    @php
        $activeTab = request('tab') === 'trainers' && ! $errors->any() ? 'trainers' : 'details';
    @endphp

    <!-- Center Tabs -->
    <div class="nav-align-top mb-4">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <button
                    type="button"
                    class="nav-link {{ $activeTab === 'details' ? 'active' : '' }}"
                    role="tab"
                    data-bs-toggle="tab"
                    data-bs-target="#center-details-pane"
                    aria-controls="center-details-pane"
                    aria-selected="{{ $activeTab === 'details' ? 'true' : 'false' }}"
                >
                    <i class="tf-icons bx bx-building-house me-1"></i> Center Details
                </button>
            </li>
            <li class="nav-item">
                <button
                    type="button"
                    class="nav-link {{ $activeTab === 'trainers' ? 'active' : '' }}"
                    role="tab"
                    data-bs-toggle="tab"
                    data-bs-target="#center-trainers-pane"
                    aria-controls="center-trainers-pane"
                    aria-selected="{{ $activeTab === 'trainers' ? 'true' : 'false' }}"
                >
                    <i class="tf-icons bx bx-id-card me-1"></i> Assigned Trainers
                    <span class="badge rounded-pill bg-label-primary ms-1">{{ $center->trainers->count() }}</span>
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Center Details Tab -->
            <div class="tab-pane fade {{ $activeTab === 'details' ? 'show active' : '' }}" id="center-details-pane" role="tabpanel">
                <form method="POST" action="{{ route('institute-update-center', ['institute' => $subdomainParam]) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="uuid" value="{{ $center->uuid }}">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Center Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $center->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="code" class="form-label">Center Code <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $center->code) }}" required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $center->email) }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="mobile" class="form-label">Mobile / Phone</label>
                            <input type="text" name="mobile" id="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $center->mobile) }}">
                            @error('mobile')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">Address</label>
                            <textarea name="address" id="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $center->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="state" class="form-label">State</label>
                            <select name="state" id="state" class="form-select @error('state') is-invalid @enderror" data-cities-url="{{ route('institute-get-cities', ['institute' => $subdomainParam]) }}">
                                <option value="">Select State</option>
                                @foreach ($states as $st)
                                    <option value="{{ $st->name }}" data-id="{{ $st->id }}" {{ old('state', $center->state) == $st->name ? 'selected' : '' }}>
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
                            <select name="city" id="city" class="form-select @error('city') is-invalid @enderror" data-selected="{{ old('city', $center->city) }}">
                                <option value="">Select City</option>
                            </select>
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="pincode" class="form-label">Pincode / Zip Code</label>
                            <input type="text" name="pincode" id="pincode" class="form-control @error('pincode') is-invalid @enderror" value="{{ old('pincode', $center->pincode) }}">
                            @error('pincode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="active" {{ old('status', $center->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $center->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('institute-centers', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary"><i class="bx bx-check me-1"></i> Update Center</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Assigned Trainers Tab -->
            <div class="tab-pane fade {{ $activeTab === 'trainers' ? 'show active' : '' }}" id="center-trainers-pane" role="tabpanel">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                    <div>
                        <h5 class="mb-0"><i class="bx bx-id-card me-2 text-primary"></i>Assigned Trainers ({{ $center->trainers->count() }})</h5>
                        <small class="text-muted">Trainers currently assigned to this center</small>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('institute-trainers', ['institute' => $subdomainParam, 'center_id' => $center->id]) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bx bx-list-ul me-1"></i> View All in Trainers
                        </a>
                        <a href="{{ route('institute-add-trainer', ['institute' => $subdomainParam, 'center_id' => $center->id]) }}" class="btn btn-sm btn-primary">
                            <i class="bx bx-plus me-1"></i> Add Trainer to Center
                        </a>
                    </div>
                </div>

                <div class="table-responsive text-nowrap">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Trainer</th>
                                <th>Contact</th>
                                <th>Specialization</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($center->trainers as $trainer)
                                <tr>
                                    <td>
                                        <span class="fw-semibold d-block text-heading">{{ $trainer->name }}</span>
                                        @if ($trainer->code)
                                            <code class="text-muted">{{ $trainer->code }}</code>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small">
                                            @if ($trainer->email)
                                                <div>{{ $trainer->email }}</div>
                                            @endif
                                            @if ($trainer->mobile)
                                                <div class="text-muted">{{ $trainer->mobile }}</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{{ $trainer->specialization ?? '—' }}</td>
                                    <td>
                                        @if ($trainer->status === 'active')
                                            <span class="badge bg-label-success">Active</span>
                                        @else
                                            <span class="badge bg-label-warning">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('institute-view-trainer', ['institute' => $subdomainParam, 'uuid' => $trainer->uuid]) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bx bx-edit-alt me-1"></i> Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        No trainers assigned to this center yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
