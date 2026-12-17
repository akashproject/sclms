@extends('institute.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <!-- Header Card -->
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-1"><i class="bx bx-book-add me-2 text-primary"></i>Add New Course</h4>
                <p class="text-muted mb-0">Fill in the details below to register a single-module or multi-module course for {{ $institute->name ?? 'the institute' }}.</p>
            </div>
            <a href="{{ route('institute-courses', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i> Back to Courses
            </a>
        </div>
    </div>

    <!-- Error Alerts -->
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

    <!-- Form Card -->
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('institute-create-course', ['institute' => $subdomainParam]) }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <!-- Course Title -->
                    <div class="col-md-6">
                        <label for="title" class="form-label">Course Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="e.g. Full Stack Web Development" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Course Slug -->
                    <div class="col-md-6">
                        <label for="slug" class="form-label">Course Slug <span class="text-muted small">(URL identifier, auto-generated if blank)</span></label>
                        <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug') }}" placeholder="e.g. full-stack-web-development">
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Course Code -->
                    <div class="col-md-3">
                        <label for="code" class="form-label">Course Code</label>
                        <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code') }}" placeholder="e.g. CRS-101">
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Course Structure Type -->
                    <div class="col-md-3">
                        <label for="course_type" class="form-label">Course Structure <span class="text-danger">*</span></label>
                        <select name="course_type" id="course_type" class="form-select @error('course_type') is-invalid @enderror">
                            <option value="multi_module" {{ old('course_type', 'multi_module') === 'multi_module' ? 'selected' : '' }}>Multi-Module Course</option>
                            <option value="single_module" {{ old('course_type') === 'single_module' ? 'selected' : '' }}>Single-Module Course</option>
                        </select>
                        <small class="text-muted">1 course with many modules, or 1 standalone module</small>
                        @error('course_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Author Selection -->
                    <div class="col-md-3">
                        <label for="author" class="form-label">Author <span class="text-muted small">(Optional)</span></label>
                        <select name="author" id="author" class="form-select @error('author') is-invalid @enderror">
                            <option value="">Select Author (Optional)</option>
                            @if (!empty($institute))
                                <optgroup label="Institute">
                                    <option value="institute:{{ $institute->id }}" {{ old('author') === 'institute:'.$institute->id ? 'selected' : '' }}>
                                        {{ $institute->name }} (Institute)
                                    </option>
                                </optgroup>
                            @endif
                            @if (!empty($teachers) && $teachers->isNotEmpty())
                                <optgroup label="Teachers">
                                    @foreach ($teachers as $teacher)
                                        <option value="teacher:{{ $teacher->id }}" {{ old('author') === 'teacher:'.$teacher->id ? 'selected' : '' }}>
                                            {{ $teacher->user->name ?? 'Teacher' }} {{ $teacher->designation ? '('.$teacher->designation.')' : '' }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                        </select>
                        @error('author')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Price -->
                    <div class="col-md-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" min="0" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', '0.00') }}" placeholder="0.00">
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Single Module Selection -->
                    <div class="col-12 {{ old('course_type') === 'single_module' ? '' : 'd-none' }}" id="single_module_selector">
                        <div class="border rounded p-3 bg-light">
                            <label for="single_module_id" class="form-label fw-semibold">Single Module Assignment</label>
                            <select name="single_module_id" id="single_module_id" class="form-select @error('single_module_id') is-invalid @enderror">
                                <option value="">Auto-create a new matching module for this course</option>
                                @foreach ($modules ?? collect() as $module)
                                    <option value="{{ $module->id }}" {{ (string) old('single_module_id') === (string) $module->id ? 'selected' : '' }}>
                                        {{ $module->title }} ({{ $module->chapters_count }} chapters)
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Select an existing module or leave blank to automatically create a single module for PDF/Video chapters.</small>
                            @error('single_module_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Multi-Module Selection -->
                    <div class="col-12 {{ old('course_type', 'multi_module') === 'multi_module' ? '' : 'd-none' }}" id="multi_module_selector">
                        @if (! empty($modules) && $modules->isNotEmpty())
                            <div class="border rounded p-3 bg-light">
                                <label class="form-label fw-semibold d-block mb-2">Attach Existing Modules <span class="text-muted small">(Optional &mdash; you can also add/reorder modules in Curriculum tab after saving)</span></label>
                                <div class="row g-2">
                                    @foreach ($modules as $module)
                                        <div class="col-md-4 col-sm-6">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="module_ids[]" value="{{ $module->id }}" id="add_mod_{{ $module->id }}" {{ in_array($module->id, (array) old('module_ids', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label small" for="add_mod_{{ $module->id }}">
                                                    {{ $module->title }} <span class="text-muted">({{ $module->chapters_count }} ch)</span>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Status -->
                    <div class="col-md-4">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Excerpt -->
                    <div class="col-12">
                        <label for="excerpt" class="form-label">Short Excerpt</label>
                        <textarea name="excerpt" id="excerpt" rows="2" class="form-control @error('excerpt') is-invalid @enderror" placeholder="Brief summary of the course (1-2 sentences)...">{{ old('excerpt') }}</textarea>
                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description (Rich Text Editor) -->
                    <div class="col-12">
                        <label for="description" class="form-label">Course Description <span class="text-muted small">(Rich Text Editor)</span></label>
                        <textarea name="description" id="description" rows="8" class="form-control editor @error('description') is-invalid @enderror" placeholder="Detailed course description, curriculum, prerequisites, etc.">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Featured Image -->
                    <div class="col-md-6">
                        <label for="featured_image" class="form-label">Featured Image</label>
                        <input type="file" name="featured_image" id="featured_image" class="form-control @error('featured_image') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">Thumbnail displayed in course cards (JPG, PNG, WebP up to 5MB)</small>
                        @error('featured_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Banner Image -->
                    <div class="col-md-6">
                        <label for="banner_image" class="form-label">Banner Image</label>
                        <input type="file" name="banner_image" id="banner_image" class="form-control @error('banner_image') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">Wide header banner on course overview page</small>
                        @error('banner_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('institute-courses', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-check me-1"></i> Create Course
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.getElementById('title')?.addEventListener('input', function() {
        const slugInput = document.getElementById('slug');
        if (slugInput && !slugInput.dataset.manuallyEdited) {
            slugInput.value = this.value
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }
    });

    document.getElementById('slug')?.addEventListener('input', function() {
        this.dataset.manuallyEdited = true;
    });

    document.getElementById('course_type')?.addEventListener('change', function() {
        const isSingle = this.value === 'single_module';
        document.getElementById('single_module_selector')?.classList.toggle('d-none', !isSingle);
        document.getElementById('multi_module_selector')?.classList.toggle('d-none', isSingle);
    });
</script>
@endsection
