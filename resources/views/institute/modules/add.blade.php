@extends('institute.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-1"><i class="bx bx-layer me-2 text-primary"></i>Add New Module</h4>
                <p class="text-muted mb-0">Every active module automatically works as its own Single-Module Course and can also be combined inside Multi-Module Courses.</p>
            </div>
            <a href="{{ route('institute-modules', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i> Back to Modules
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('institute-create-module', ['institute' => $subdomainParam]) }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label fw-semibold">Module Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="e.g. Advance Excel / Tally / GST / SAP" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="code" class="form-label fw-semibold">Module Code</label>
                        <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code') }}" placeholder="e.g. MOD-01">
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="slug" class="form-label fw-semibold">Slug <span class="text-muted small">(Auto-generated if blank)</span></label>
                        <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug') }}" placeholder="e.g. advance-excel">
                    </div>

                    <div class="col-md-3">
                        <label for="standalone_price" class="form-label fw-semibold">Single-Module Course Price</label>
                        <input type="number" step="0.01" min="0" name="standalone_price" id="standalone_price" class="form-control" value="{{ old('standalone_price', '0.00') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="standalone_status" class="form-label fw-semibold">Course Visibility</label>
                        <select name="standalone_status" id="standalone_status" class="form-select">
                            <option value="published" {{ old('standalone_status', 'published') === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ old('standalone_status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">Module Description <span class="text-muted small">(Rich Text Editor)</span></label>
                        <textarea name="description" id="description" rows="6" class="form-control editor @error('description') is-invalid @enderror" placeholder="Overview of topics covered in this module...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('institute-modules', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i> Create Module &amp; Add Chapters</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
