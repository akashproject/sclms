@extends('institute.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12">
            <!-- Header Card -->
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="fw-bold mb-1"><i class="bx bx-user-plus me-2 text-primary"></i>Add New Trainer</h4>
                        <p class="text-muted mb-0">Fill in the details below to register a new trainer under the institute.</p>
                    </div>
                    <a href="{{ route('institute-trainers', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back me-1"></i> Back to Trainers
                    </a>
                </div>
            </div>

            <!-- Form -->
            <form class="form-horizontal" method="POST" action="{{ route('institute-create-trainer', ['institute' => $subdomainParam]) }}" enctype="multipart/form-data">
                @csrf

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

                @if (session('success') || session('message'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        <i class="bx bx-check-circle me-1"></i> {{ session('success') ?? session('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @include('institute.trainers._form', [
                    'trainer' => null,
                    'submitLabel' => 'Save Trainer',
                ])
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
@include('institute.trainers._scripts')
@endsection
