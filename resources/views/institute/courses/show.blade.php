@extends('institute.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <!-- Header Card -->
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-1"><i class="bx bx-book-content me-2 text-primary"></i>Edit Course</h4>
                <p class="text-muted mb-0">Update course details, images, author, and description.</p>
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
            <form method="POST" action="{{ route('institute-update-course', ['institute' => $subdomainParam]) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="uuid" value="{{ $course->uuid }}">

                <div class="row g-3">
                    <!-- Course Title -->
                    <div class="col-md-6">
                        <label for="title" class="form-label">Course Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $course->title) }}" placeholder="e.g. Full Stack Web Development" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Course Slug -->
                    <div class="col-md-6">
                        <label for="slug" class="form-label">Course Slug <span class="text-muted small">(URL identifier)</span></label>
                        <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $course->slug) }}" placeholder="e.g. full-stack-web-development">
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Course Code -->
                    <div class="col-md-4">
                        <label for="code" class="form-label">Course Code</label>
                        <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $course->code) }}" placeholder="e.g. CRS-101">
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Author Selection (Optional: Institute or Teacher List) -->
                    @php
                        $selectedAuthor = '';
                        if ($course->teacher_id) {
                            $selectedAuthor = 'teacher:' . $course->teacher_id;
                        } elseif ($course->author_type === 'institute') {
                            $selectedAuthor = 'institute:' . $course->author_id;
                        }
                    @endphp
                    <div class="col-md-4">
                        <label for="author" class="form-label">Author <span class="text-muted small">(Optional)</span></label>
                        <select name="author" id="author" class="form-select @error('author') is-invalid @enderror">
                            <option value="">Select Author (Optional)</option>
                            @if (!empty($institute))
                                <optgroup label="Institute">
                                    <option value="institute:{{ $institute->id }}" {{ old('author', $selectedAuthor) === 'institute:'.$institute->id ? 'selected' : '' }}>
                                        {{ $institute->name }} (Institute)
                                    </option>
                                </optgroup>
                            @endif
                            @if (!empty($teachers) && $teachers->isNotEmpty())
                                <optgroup label="Teachers">
                                    @foreach ($teachers as $teacher)
                                        <option value="teacher:{{ $teacher->id }}" {{ old('author', $selectedAuthor) === 'teacher:'.$teacher->id ? 'selected' : '' }}>
                                            {{ $teacher->user->name ?? 'Teacher' }} {{ $teacher->designation ? '('.$teacher->designation.')' : '' }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                        </select>
                        <small class="text-muted">Choose parent institute or a faculty member</small>
                        @error('author')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Price -->
                    <div class="col-md-4">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" min="0" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $course->price) }}" placeholder="0.00">
                        <small class="text-muted">Set 0 for free courses</small>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-md-4">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="draft" {{ old('status', $course->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $course->status) === 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Excerpt -->
                    <div class="col-12">
                        <label for="excerpt" class="form-label">Short Excerpt</label>
                        <textarea name="excerpt" id="excerpt" rows="2" class="form-control @error('excerpt') is-invalid @enderror" placeholder="Brief summary of the course...">{{ old('excerpt', $course->excerpt) }}</textarea>
                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description (Rich Text Editor) -->
                    <div class="col-12">
                        <label for="description" class="form-label">Course Description <span class="text-muted small">(Rich Text Editor)</span></label>
                        <textarea name="description" id="description" rows="8" class="form-control editor @error('description') is-invalid @enderror">{{ old('description', $course->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Featured Image -->
                    <div class="col-md-6">
                        <label for="featured_image" class="form-label">Featured Image</label>
                        @if (!empty($course->featured_image))
                            <div class="mb-2">
                                <img src="{{ asset($course->featured_image) }}" alt="Featured Image" class="rounded img-fluid" style="max-height: 120px; object-fit: cover;">
                            </div>
                        @endif
                        <input type="file" name="featured_image" id="featured_image" class="form-control @error('featured_image') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">Upload a new image to replace current featured image</small>
                        @error('featured_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Banner Image -->
                    <div class="col-md-6">
                        <label for="banner_image" class="form-label">Banner Image</label>
                        @if (!empty($course->banner_image))
                            <div class="mb-2">
                                <img src="{{ asset($course->banner_image) }}" alt="Banner Image" class="rounded img-fluid" style="max-height: 120px; object-fit: cover;">
                            </div>
                        @endif
                        <input type="file" name="banner_image" id="banner_image" class="form-control @error('banner_image') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">Upload a new image to replace current header banner</small>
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
                        <i class="bx bx-check me-1"></i> Update Course
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
