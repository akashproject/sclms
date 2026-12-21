@php
    $selectedScope = old('scope', $menu->scope ?? 'global');
    $selectedLocation = old('location', $menu->location ?? 'sidebar');
    $selectedInstituteId = old('institute_id', $menu->institute_id ?? '');
    $selectedRoles = old('roles', $menu->roles ?? []);
    if (! is_array($selectedRoles)) {
        $selectedRoles = [];
    }
    $selectedStatus = (string) old('status', $menu->status ?? '1');
@endphp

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

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label fw-semibold">Menu Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $menu->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="machine_name" class="form-label fw-semibold">Machine Name (Slug) <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('machine_name') is-invalid @enderror" id="machine_name" name="machine_name" value="{{ old('machine_name', $menu->machine_name ?? '') }}" required>
        @error('machine_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <small class="text-muted">Use lowercase letters, numbers, underscores or hyphens (e.g. institute_sidebar).</small>
    </div>

    <div class="col-md-4">
        <label for="scope" class="form-label fw-semibold">Target Scope <span class="text-danger">*</span></label>
        <select class="form-select @error('scope') is-invalid @enderror" id="scope" name="scope" required onchange="toggleInstituteField()">
            @foreach ($scopeLabels as $key => $label)
                <option value="{{ $key }}" {{ $selectedScope === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('scope')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="location" class="form-label fw-semibold">Placement Location <span class="text-danger">*</span></label>
        <select class="form-select @error('location') is-invalid @enderror" id="location" name="location" required>
            @foreach ($locationLabels as $key => $label)
                <option value="{{ $key }}" {{ $selectedLocation === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4" id="institute-field-wrapper">
        <label for="institute_id" class="form-label fw-semibold">Specific Institute (Optional)</label>
        <select class="form-select @error('institute_id') is-invalid @enderror" id="institute_id" name="institute_id">
            <option value="">All / Shared across scope</option>
            @foreach ($institutes as $inst)
                <option value="{{ $inst->id }}" {{ (string) $selectedInstituteId === (string) $inst->id ? 'selected' : '' }}>
                    {{ $inst->name }} ({{ $inst->subdomain }})
                </option>
            @endforeach
        </select>
        @error('institute_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-8">
        <label for="description" class="form-label fw-semibold">Description</label>
        <textarea class="form-control editor @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Optional description of where this menu appears">{{ old('description', $menu->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label fw-semibold">Status</label>
        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
            <option value="1" {{ $selectedStatus === '1' ? 'selected' : '' }}>Active</option>
            <option value="0" {{ $selectedStatus === '0' ? 'selected' : '' }}>Deactive</option>
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold d-block">Menu Visibility Roles</label>
        <small class="text-muted d-block mb-2">Leave unchecked to show this menu to all users within the selected scope (individual items can further restrict roles).</small>
        <div class="d-flex flex-wrap gap-3 p-3 border rounded bg-light">
            @foreach ($availableRoles as $roleKey => $roleTitle)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $roleKey }}" id="menu_role_{{ $roleKey }}"
                        {{ in_array($roleKey, $selectedRoles, true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="menu_role_{{ $roleKey }}">
                        {{ $roleTitle }}
                    </label>
                </div>
            @endforeach
        </div>
    </div>
</div>

@section('script')
<script>
    function toggleInstituteField() {
        var scopeEl = document.getElementById('scope');
        var wrapper = document.getElementById('institute-field-wrapper');
        var selectEl = document.getElementById('institute_id');
        if (!scopeEl || !wrapper || !selectEl) return;

        if (scopeEl.value === 'global') {
            wrapper.style.opacity = '0.5';
            selectEl.value = '';
        } else {
            wrapper.style.opacity = '1';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        toggleInstituteField();

        var nameInput = document.getElementById('name');
        var machineInput = document.getElementById('machine_name');
        if (nameInput && machineInput && machineInput.value === '') {
            nameInput.addEventListener('input', function () {
                machineInput.value = nameInput.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9]+/g, '_')
                    .replace(/^_+|_+$/g, '');
            });
        }
    });
</script>
@endsection
