@extends('institute.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <!-- Header Card -->
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h4 class="fw-bold mb-1"><i class="bx bx-book-content me-2 text-primary"></i>Edit Course: {{ $course->title }}</h4>
                <p class="text-muted mb-0">
                    Structure:
                    <span class="badge bg-label-{{ $course->isSingleModule() ? 'info' : 'primary' }}">
                        {{ $course->isSingleModule() ? 'Single-Module Course' : 'Multi-Module Course' }}
                    </span>
                </p>
            </div>
            <a href="{{ route('institute-courses', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i> Back to Courses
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
        $hasCurriculumError = $errors->hasAny(['module_id', 'content_file', 'video_url', 'type', 'thumbnail_image', 'description']);
        $activeTab = ($hasCurriculumError || request('tab') === 'curriculum') ? 'curriculum' : 'details';
        $totalChapters = $course->modules->sum(fn ($mod) => $mod->chapters->count());
        $canAddAnotherModule = ! $course->isSingleModule() || $course->modules->isEmpty();
        $courseReturnUrl = route('institute-view-course', ['institute' => $subdomainParam, 'uuid' => $course->uuid, 'tab' => 'curriculum']);
    @endphp

    <div class="nav-align-top mb-4">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <button
                    type="button"
                    class="nav-link {{ $activeTab === 'details' ? 'active' : '' }}"
                    role="tab"
                    data-bs-toggle="tab"
                    data-bs-target="#course-details-pane"
                    aria-controls="course-details-pane"
                    aria-selected="{{ $activeTab === 'details' ? 'true' : 'false' }}"
                >
                    <i class="tf-icons bx bx-edit-alt me-1"></i> Course Details
                </button>
            </li>
            <li class="nav-item">
                <button
                    type="button"
                    class="nav-link {{ $activeTab === 'curriculum' ? 'active' : '' }}"
                    role="tab"
                    data-bs-toggle="tab"
                    data-bs-target="#course-curriculum-pane"
                    aria-controls="course-curriculum-pane"
                    aria-selected="{{ $activeTab === 'curriculum' ? 'true' : 'false' }}"
                >
                    <i class="tf-icons bx bx-layer me-1"></i> Modules &amp; Chapters
                    <span class="badge rounded-pill bg-label-primary ms-1">{{ $course->modules->count() }} Mod &middot; {{ $totalChapters }} Ch</span>
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Tab 1: Course Details -->
            <div class="tab-pane fade {{ $activeTab === 'details' ? 'show active' : '' }}" id="course-details-pane" role="tabpanel">
                <form method="POST" action="{{ route('institute-update-course', ['institute' => $subdomainParam]) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="uuid" value="{{ $course->uuid }}">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="title" class="form-label">Course Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $course->title) }}" placeholder="e.g. Full Stack Web Development" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="slug" class="form-label">Course Slug <span class="text-muted small">(URL identifier)</span></label>
                            <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $course->slug) }}" placeholder="e.g. full-stack-web-development">
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="code" class="form-label">Course Code</label>
                            <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $course->code) }}" placeholder="e.g. CRS-101">
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="course_type" class="form-label">Course Structure</label>
                            <select name="course_type" id="course_type" class="form-select @error('course_type') is-invalid @enderror">
                                <option value="multi_module" {{ old('course_type', $course->course_type) === 'multi_module' ? 'selected' : '' }}>Multi-Module Course</option>
                                <option value="single_module" {{ old('course_type', $course->course_type) === 'single_module' ? 'selected' : '' }}>Single-Module Course</option>
                            </select>
                            @error('course_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @php
                            $selectedAuthor = '';
                            if ($course->teacher_id) {
                                $selectedAuthor = 'teacher:' . $course->teacher_id;
                            } elseif ($course->author_type === 'institute') {
                                $selectedAuthor = 'institute:' . $course->author_id;
                            }
                        @endphp
                        <div class="col-md-3">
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
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" step="0.01" min="0" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $course->price) }}" placeholder="0.00">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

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

                        <div class="col-12">
                            <label for="excerpt" class="form-label">Short Excerpt</label>
                            <textarea name="excerpt" id="excerpt" rows="2" class="form-control @error('excerpt') is-invalid @enderror" placeholder="Brief summary of the course...">{{ old('excerpt', $course->excerpt) }}</textarea>
                            @error('excerpt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">Course Description <span class="text-muted small">(Rich Text Editor)</span></label>
                            <textarea name="description" id="description" rows="8" class="form-control editor @error('description') is-invalid @enderror">{{ old('description', $course->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="featured_image" class="form-label">Featured Image</label>
                            @if (!empty($course->featured_image))
                                <div class="mb-2">
                                    <img src="{{ asset($course->featured_image) }}" alt="Featured Image" class="rounded img-fluid" style="max-height: 120px; object-fit: cover;">
                                </div>
                            @endif
                            <input type="file" name="featured_image" id="featured_image" class="form-control @error('featured_image') is-invalid @enderror" accept="image/*">
                            @error('featured_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="banner_image" class="form-label">Banner Image</label>
                            @if (!empty($course->banner_image))
                                <div class="mb-2">
                                    <img src="{{ asset($course->banner_image) }}" alt="Banner Image" class="rounded img-fluid" style="max-height: 120px; object-fit: cover;">
                                </div>
                            @endif
                            <input type="file" name="banner_image" id="banner_image" class="form-control @error('banner_image') is-invalid @enderror" accept="image/*">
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

            <!-- Tab 2: Modules & Chapters Curriculum -->
            <div class="tab-pane fade {{ $activeTab === 'curriculum' ? 'show active' : '' }}" id="course-curriculum-pane" role="tabpanel">
                @if ($course->isSingleModule() && $course->modules->isNotEmpty())
                    <div class="alert alert-info d-flex align-items-center mb-4">
                        <i class="bx bx-info-circle me-2 fs-4"></i>
                        <div>
                            This course is configured as a <strong>Single-Module Course</strong>. Manage the PDF or Video chapters inside its module below (or switch Course Structure to Multi-Module in Course Details to add more modules).
                        </div>
                    </div>
                @endif

                @if ($canAddAnotherModule)
                    <div class="row g-3 mb-4">
                        <!-- Attach Existing Module -->
                        <div class="col-lg-5">
                            <div class="card border shadow-none h-100">
                                <div class="card-body">
                                    <h6 class="fw-semibold mb-3"><i class="bx bx-link me-1 text-primary"></i>Attach Existing Module</h6>
                                    <form method="POST" action="{{ route('institute-course-attach-module', ['institute' => $subdomainParam, 'uuid' => $course->uuid]) }}">
                                        @csrf
                                        <div class="mb-2">
                                            <label class="form-label small fw-semibold">Choose Module</label>
                                            <select name="module_id" class="form-select form-select-sm" required>
                                                <option value="">Select Module...</option>
                                                @foreach ($availableModules as $availMod)
                                                    @if (! $course->modules->contains('id', $availMod->id))
                                                        <option value="{{ $availMod->id }}">
                                                            {{ $availMod->title }} ({{ $availMod->chapters_count }} chapters)
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="row g-2 align-items-end">
                                            <div class="col-5">
                                                <label class="form-label small fw-semibold">Order</label>
                                                <input type="number" name="order" min="0" class="form-control form-control-sm" value="{{ $course->modules->count() + 1 }}">
                                            </div>
                                            <div class="col-7">
                                                <button type="submit" class="btn btn-sm btn-outline-primary w-100">
                                                    <i class="bx bx-link me-1"></i> Attach Module
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Create & Attach New Module -->
                        <div class="col-lg-7">
                            <div class="card border shadow-none h-100">
                                <div class="card-body">
                                    <h6 class="fw-semibold mb-3"><i class="bx bx-plus-circle me-1 text-primary"></i>Create New Module in This Course</h6>
                                    <form method="POST" action="{{ route('institute-course-create-module', ['institute' => $subdomainParam, 'uuid' => $course->uuid]) }}">
                                        @csrf
                                        <input type="hidden" name="status" value="active">
                                        <div class="row g-2">
                                            <div class="col-md-8">
                                                <label class="form-label small fw-semibold">Module Title <span class="text-danger">*</span></label>
                                                <input type="text" name="title" class="form-control form-control-sm" placeholder="e.g. Module 1: Fundamentals" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small fw-semibold">Code</label>
                                                <input type="text" name="code" class="form-control form-control-sm" placeholder="MOD-01">
                                            </div>
                                            <div class="col-12">
                                                <label for="course-inline-module-description-{{ $course->uuid }}" class="form-label small fw-semibold">Description <span class="text-muted">(Rich Text Editor)</span></label>
                                                <textarea id="course-inline-module-description-{{ $course->uuid }}" name="description" rows="3" class="form-control form-control-sm editor" placeholder="Module overview..."></textarea>
                                            </div>
                                            <div class="col-md-4 d-flex align-items-end">
                                                <button type="submit" class="btn btn-sm btn-primary w-100">
                                                    <i class="bx bx-plus me-1"></i> Create &amp; Attach
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Attached Modules & Their PDF/Video Chapters -->
                @forelse ($course->modules as $module)
                    <div class="card border shadow-none mb-4">
                        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 bg-lighter border-bottom">
                            <div>
                                <h5 class="mb-0 fw-bold text-heading">
                                    <span class="badge bg-label-primary me-2">Module #{{ $module->pivot->order ?? 1 }}</span>
                                    {{ $module->title }}
                                </h5>
                                @if (! empty($module->description))
                                    <small class="text-muted d-block mt-1">{{ Str::limit(trim(html_entity_decode(strip_tags($module->description))), 120) }}</small>
                                @endif
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <form method="POST" action="{{ route('institute-course-module-order', ['institute' => $subdomainParam, 'uuid' => $course->uuid]) }}" class="d-inline-flex align-items-center gap-1">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="module_id" value="{{ $module->id }}">
                                    <input type="number" name="order" min="0" value="{{ $module->pivot->order ?? 1 }}" class="form-control form-control-sm" style="width: 72px;">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Update Order">Order</button>
                                </form>

                                <a href="{{ route('institute-view-module', ['institute' => $subdomainParam, 'uuid' => $module->uuid]) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bx bx-edit-alt me-1"></i> Edit Module
                                </a>

                                <form method="POST" action="{{ route('institute-course-detach-module', ['institute' => $subdomainParam, 'uuid' => $course->uuid]) }}" class="d-inline" onsubmit="return confirm('Detach this module from the course?')">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="module_id" value="{{ $module->id }}">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bx bx-unlink me-1"></i> Detach
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="card-body pt-3">
                            @include('institute.chapters._list_and_form', [
                                'module' => $module,
                                'subdomainParam' => $subdomainParam,
                                'returnTo' => $courseReturnUrl,
                            ])
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted border rounded">
                        <i class="bx bx-layer fs-1 mb-2"></i>
                        <h6 class="text-secondary">No modules attached to this course yet</h6>
                        <p class="small mb-0">Attach an existing module or create a new module above, then add PDF or Video chapters inside it.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
@include('institute.chapters._scripts')
@endsection
