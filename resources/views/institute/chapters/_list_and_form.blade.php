@php
    $returnUrl = $returnTo ?? url()->current();
@endphp

<!-- Chapters List for Module -->
<div class="table-responsive text-nowrap mb-4">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th style="width: 70px;">Order</th>
                <th>Chapter</th>
                <th style="width: 110px;">Type</th>
                <th>Media / Source</th>
                <th style="width: 110px;">Duration</th>
                <th class="text-end" style="width: 120px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($module->chapters as $chapter)
                @php
                    $thumbUrl = $chapter->thumbnailUrl();
                @endphp
                <tr>
                    <td>
                        <span class="badge bg-label-secondary">#{{ $chapter->order }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            @if ($thumbUrl !== null)
                                <img src="{{ $thumbUrl }}" alt="{{ $chapter->title }}" class="rounded border flex-shrink-0" style="width: 56px; height: 40px; object-fit: cover;">
                            @else
                                <div class="rounded border bg-light d-flex align-items-center justify-content-center flex-shrink-0 text-muted" style="width: 56px; height: 40px;">
                                    <i class="bx {{ $chapter->isPdf() ? 'bxs-file-pdf text-danger' : 'bx-video text-info' }}"></i>
                                </div>
                            @endif
                            <div>
                                <div class="fw-semibold text-heading">{{ $chapter->title }}</div>
                                @if (! empty($chapter->description))
                                    <small class="text-muted d-block text-wrap" style="max-width: 340px;">{{ Str::limit(trim(html_entity_decode(strip_tags($chapter->description))), 80) }}</small>
                                @endif
                                @if ($chapter->is_preview)
                                    <div><span class="badge bg-label-success mt-1">Free Preview</span></div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        @if ($chapter->isPdf())
                            <span class="badge bg-label-danger">
                                <i class="bx bxs-file-pdf me-1"></i>PDF
                            </span>
                        @else
                            <span class="badge bg-label-info">
                                <i class="bx bx-video me-1"></i>Video
                            </span>
                        @endif
                    </td>
                    <td>
                        @if ($chapter->isPdf() && ! empty($chapter->content_path))
                            <a href="{{ asset($chapter->content_path) }}" target="_blank" class="btn btn-xs btn-outline-danger">
                                <i class="bx bx-link-external me-1"></i> View PDF
                            </a>
                        @elseif ($chapter->isVideo())
                            @if (! empty($chapter->content_path))
                                <a href="{{ asset($chapter->content_path) }}" target="_blank" class="btn btn-xs btn-outline-info">
                                    <i class="bx bx-play-circle me-1"></i> Uploaded Video
                                </a>
                            @endif
                            @if (! empty($chapter->video_url))
                                <a href="{{ $chapter->video_url }}" target="_blank" class="btn btn-xs btn-outline-primary {{ ! empty($chapter->content_path) ? 'ms-1' : '' }}">
                                    <i class="bx bx-link me-1"></i> Video URL
                                </a>
                            @endif
                        @else
                            <span class="text-muted">&mdash;</span>
                        @endif
                    </td>
                    <td>
                        @if (! empty($chapter->duration_minutes))
                            <span class="text-muted small">{{ $chapter->duration_minutes }} min</span>
                        @else
                            <span class="text-muted">&mdash;</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <button
                                type="button"
                                class="btn btn-sm btn-icon btn-outline-primary"
                                data-bs-toggle="collapse"
                                data-bs-target="#edit-chapter-{{ $chapter->uuid }}"
                                title="Edit Chapter"
                            >
                                <i class="bx bx-edit-alt"></i>
                            </button>
                            <form method="POST" action="{{ route('institute-delete-chapter', ['institute' => $subdomainParam, 'uuid' => $chapter->uuid]) }}" class="d-inline" onsubmit="return confirm('Delete this chapter?')">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="return_to" value="{{ $returnUrl }}">
                                <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete Chapter">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <tr class="collapse bg-light" id="edit-chapter-{{ $chapter->uuid }}">
                    <td colspan="6" class="p-3">
                        <form method="POST" action="{{ route('institute-update-chapter', ['institute' => $subdomainParam, 'uuid' => $chapter->uuid]) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="return_to" value="{{ $returnUrl }}">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control form-control-sm" value="{{ $chapter->title }}" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-semibold">Type (PDF / Video) <span class="text-danger">*</span></label>
                                    <select name="type" class="form-select form-select-sm chapter-type-select" data-target="edit-fields-{{ $chapter->uuid }}" required>
                                        <option value="video" {{ $chapter->isVideo() ? 'selected' : '' }}>Video</option>
                                        <option value="pdf" {{ $chapter->isPdf() ? 'selected' : '' }}>PDF</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-semibold">Order</label>
                                    <input type="number" name="order" min="0" class="form-control form-control-sm" value="{{ $chapter->order }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-semibold">Duration (min)</label>
                                    <input type="number" name="duration_minutes" min="1" class="form-control form-control-sm" value="{{ $chapter->duration_minutes }}">
                                </div>
                                <div class="col-md-2">
                                    <div class="form-check form-switch mb-1">
                                        <input type="hidden" name="is_preview" value="0">
                                        <input type="checkbox" name="is_preview" value="1" class="form-check-input" id="preview-{{ $chapter->uuid }}" {{ $chapter->is_preview ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="preview-{{ $chapter->uuid }}">Free Preview</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-2 mt-2" id="edit-fields-{{ $chapter->uuid }}">
                                <div class="col-md-6 chapter-pdf-group {{ $chapter->isPdf() ? '' : 'd-none' }}">
                                    <label class="form-label small fw-semibold">Replace PDF File <span class="text-muted">(.pdf only)</span></label>
                                    <input type="file" name="content_file" class="form-control form-control-sm" accept="application/pdf,.pdf" {{ $chapter->isPdf() ? '' : 'disabled' }}>
                                </div>
                                <div class="col-md-3 chapter-video-group {{ $chapter->isVideo() ? '' : 'd-none' }}">
                                    <label class="form-label small fw-semibold">Video URL</label>
                                    <input type="url" name="video_url" class="form-control form-control-sm" value="{{ $chapter->video_url }}" placeholder="https://..." {{ $chapter->isVideo() ? '' : 'disabled' }}>
                                </div>
                                <div class="col-md-3 chapter-video-group {{ $chapter->isVideo() ? '' : 'd-none' }}">
                                    <label class="form-label small fw-semibold">Or Upload Video</label>
                                    <input type="file" name="content_file" class="form-control form-control-sm" accept="video/mp4,video/webm,video/ogg,video/quicktime" {{ $chapter->isVideo() ? '' : 'disabled' }}>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Thumbnail Image</label>
                                    <div class="d-flex align-items-center gap-2">
                                        <img
                                            src="{{ $thumbUrl ?? '' }}"
                                            alt="{{ $chapter->title }}"
                                            id="thumb-preview-{{ $chapter->uuid }}"
                                            class="rounded border {{ $thumbUrl === null ? 'd-none' : '' }}"
                                            style="width: 48px; height: 34px; object-fit: cover;"
                                        >
                                        <input
                                            type="file"
                                            name="thumbnail_image"
                                            class="form-control form-control-sm chapter-thumbnail-input"
                                            data-preview-target="thumb-preview-{{ $chapter->uuid }}"
                                            accept="image/*"
                                        >
                                    </div>
                                </div>
                            </div>

                            <div class="row g-2 mt-2 align-items-end">
                                <div class="col-md-10">
                                    <label for="chapter-edit-description-{{ $chapter->uuid }}" class="form-label small fw-semibold">Description <span class="text-muted">(Rich Text Editor)</span></label>
                                    <textarea id="chapter-edit-description-{{ $chapter->uuid }}" name="description" rows="4" class="form-control form-control-sm editor" placeholder="Enter chapter description...">{{ $chapter->description }}</textarea>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-sm btn-primary w-100">Update Chapter</button>
                                </div>
                            </div>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-3 text-muted small">
                        No chapters added to this module yet. Add a PDF or Video chapter below.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add New Chapter Form (PDF or Video ONLY) -->
<div class="border rounded p-3 bg-light">
    <h6 class="fw-semibold mb-3"><i class="bx bx-plus-circle me-1 text-primary"></i>Add Chapter to "{{ $module->title }}" <small class="text-muted">(PDF or Video Only)</small></h6>
    <form method="POST" action="{{ route('institute-create-chapter', ['institute' => $subdomainParam, 'uuid' => $module->uuid]) }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="return_to" value="{{ $returnUrl }}">

        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Chapter Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control form-control-sm" placeholder="e.g. Lesson 1: Introduction" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Chapter Type <span class="text-danger">*</span></label>
                <select name="type" class="form-select form-select-sm chapter-type-select" data-target="add-fields-{{ $module->uuid }}" required>
                    <option value="video" selected>Video</option>
                    <option value="pdf">PDF Document</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Order</label>
                <input type="number" name="order" min="0" class="form-control form-control-sm" value="{{ $module->chapters->count() + 1 }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Duration (min)</label>
                <input type="number" name="duration_minutes" min="1" class="form-control form-control-sm" placeholder="e.g. 15">
            </div>
        </div>

        <div class="row g-3 mt-1" id="add-fields-{{ $module->uuid }}">
            <div class="col-md-6 chapter-pdf-group d-none">
                <label class="form-label small fw-semibold">PDF File <span class="text-danger">*</span></label>
                <input type="file" name="content_file" class="form-control form-control-sm" accept="application/pdf,.pdf" disabled>
                <small class="text-muted">Upload a PDF document (max 20MB).</small>
            </div>
            <div class="col-md-3 chapter-video-group">
                <label class="form-label small fw-semibold">Video URL</label>
                <input type="url" name="video_url" class="form-control form-control-sm" placeholder="https://example.com/lesson.mp4">
            </div>
            <div class="col-md-3 chapter-video-group">
                <label class="form-label small fw-semibold">Or Upload Video</label>
                <input type="file" name="content_file" class="form-control form-control-sm" accept="video/mp4,video/webm,video/ogg,video/quicktime">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Thumbnail Image</label>
                <div class="d-flex align-items-center gap-2">
                    <img
                        src=""
                        alt="Chapter thumbnail preview"
                        id="add-thumb-preview-{{ $module->uuid }}"
                        class="rounded border d-none"
                        style="width: 48px; height: 34px; object-fit: cover;"
                    >
                    <input
                        type="file"
                        name="thumbnail_image"
                        class="form-control form-control-sm chapter-thumbnail-input"
                        data-preview-target="add-thumb-preview-{{ $module->uuid }}"
                        accept="image/*"
                    >
                </div>
                <small class="text-muted">Optional JPG, PNG, GIF or WebP (max 5MB).</small>
            </div>
        </div>

        <div class="row g-3 mt-1 align-items-end">
            <div class="col-md-8">
                <label for="chapter-add-description-{{ $module->uuid }}" class="form-label small fw-semibold">Description <span class="text-muted">(Rich Text Editor)</span></label>
                <textarea id="chapter-add-description-{{ $module->uuid }}" name="description" rows="4" class="form-control form-control-sm editor" placeholder="Enter chapter description..."></textarea>
            </div>
            <div class="col-md-2 d-flex align-items-center pb-1">
                <div class="form-check form-switch">
                    <input type="hidden" name="is_preview" value="0">
                    <input type="checkbox" name="is_preview" value="1" class="form-check-input" id="add-preview-{{ $module->uuid }}">
                    <label class="form-check-label small" for="add-preview-{{ $module->uuid }}">Free Preview</label>
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-primary w-100">
                    <i class="bx bx-plus me-1"></i> Add Chapter
                </button>
            </div>
        </div>
    </form>
</div>
