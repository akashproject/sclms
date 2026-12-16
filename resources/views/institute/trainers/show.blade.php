@extends('institute.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <!-- Header Card -->
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-1"><i class="bx bx-edit-alt me-2 text-primary"></i>Edit Trainer: {{ $trainer->name }}</h4>
                <p class="text-muted mb-0">Update trainer details, center assignment inside the institute, or status.</p>
            </div>
            <a href="{{ route('institute-trainers', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i> Back to Trainers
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

    <!-- Form Card -->
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('institute-update-trainer', ['institute' => $subdomainParam]) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="uuid" value="{{ $trainer->uuid }}">

                @include('institute.trainers._form', [
                    'trainer' => $trainer,
                    'submitLabel' => 'Update Trainer',
                ])
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.getElementById('name')?.addEventListener('input', function () {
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

    document.getElementById('slug')?.addEventListener('input', function () {
        this.dataset.manuallyEdited = this.value.trim() !== '' ? 'true' : '';
    });
</script>
@endsection
