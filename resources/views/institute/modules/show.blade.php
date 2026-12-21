@extends('institute.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h4 class="fw-bold mb-1"><i class="bx bx-layer me-2 text-primary"></i>{{ $module->title }}</h4>
                <p class="text-muted mb-0">Manage module details, pricing/visibility as a Single-Module Course, and PDF / Video chapters.</p>
            </div>
            <div class="d-flex gap-2">
                @if ($module->standaloneCourse)
                    <a href="{{ route('institute-view-course', ['institute' => $subdomainParam, 'uuid' => $module->standaloneCourse->uuid]) }}" class="btn btn-outline-primary">
                        <i class="bx bx-book-open me-1"></i> Open Single-Module Course
                    </a>
                @endif
                <a href="{{ route('institute-modules', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">
                    <i class="bx bx-arrow-back me-1"></i> Back to Modules
                </a>
            </div>
        </div>
    </div>

    @if (session('success') || session('message'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bx bx-check-circle me-1 fs-4"></i> {{ session('success') ?? session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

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

    @php
        $hasChapterError = $errors->hasAny(['content_file', 'video_url', 'type', 'thumbnail_image', 'description']);
        $activeTab = ($hasChapterError || request('tab') === 'chapters') ? 'chapters' : 'details';
    @endphp

    <div class="nav-align-top mb-4">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <button type="button" class="nav-link {{ $activeTab === 'details' ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#module-details-pane" aria-selected="{{ $activeTab === 'details' ? 'true' : 'false' }}">
                    <i class="tf-icons bx bx-edit-alt me-1"></i> Module Details
                </button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link {{ $activeTab === 'chapters' ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#module-chapters-pane" aria-selected="{{ $activeTab === 'chapters' ? 'true' : 'false' }}">
                    <i class="tf-icons bx bx-collection me-1"></i> Chapters (PDF / Video)
                    <span class="badge rounded-pill bg-label-primary ms-1">{{ $module->chapters->count() }}</span>
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade {{ $activeTab === 'details' ? 'show active' : '' }}" id="module-details-pane" role="tabpanel">
                <form method="POST" action="{{ route('institute-update-module', ['institute' => $subdomainParam]) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="uuid" value="{{ $module->uuid }}">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="title" class="form-label fw-semibold">Module Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $module->title) }}" required>
                        </div>

                        <div class="col-md-3">
                            <label for="code" class="form-label fw-semibold">Module Code</label>
                            <input type="text" name="code" id="code" class="form-control" value="{{ old('code', $module->code) }}">
                        </div>

                        <div class="col-md-3">
                            <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="active" {{ old('status', $module->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $module->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="slug" class="form-label fw-semibold">Slug</label>
                            <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $module->slug) }}">
                        </div>

                        <div class="col-md-3">
                            <label for="standalone_price" class="form-label fw-semibold">Single-Module Course Price</label>
                            <input type="number" step="0.01" min="0" name="standalone_price" id="standalone_price" class="form-control" value="{{ old('standalone_price', $module->standaloneCourse?->price ?? '0.00') }}">
                        </div>

                        <div class="col-md-3">
                            <label for="standalone_status" class="form-label fw-semibold">Course Visibility</label>
                            <select name="standalone_status" id="standalone_status" class="form-select">
                                <option value="published" {{ old('standalone_status', $module->standaloneCourse?->status ?? 'published') === 'published' ? 'selected' : '' }}>Published</option>
                                <option value="draft" {{ old('standalone_status', $module->standaloneCourse?->status ?? 'published') === 'draft' ? 'selected' : '' }}>Draft</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold">Module Description <span class="text-muted small">(Rich Text Editor)</span></label>
                            <textarea name="description" id="description" rows="6" class="form-control editor">{{ old('description', $module->description) }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i> Update Module</button>
                    </div>
                </form>
            </div>

            <div class="tab-pane fade {{ $activeTab === 'chapters' ? 'show active' : '' }}" id="module-chapters-pane" role="tabpanel">
                @include('institute.chapters._list_and_form', [
                    'module' => $module,
                    'subdomainParam' => $subdomainParam,
                    'returnTo' => route('institute-view-module', ['institute' => $subdomainParam, 'uuid' => $module->uuid, 'tab' => 'chapters']),
                ])
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
@include('institute.chapters._scripts')
@endsection
