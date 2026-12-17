@extends('institute.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <!-- Flash Messages -->
    @if (session('success') || session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="bx bx-check-circle me-2 fs-4"></i>
                <div>{{ session('success') ?? session('message') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Main Content Table Card -->
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom">
            <div class="card-title mb-0">
                <h5 class="mb-1 d-flex align-items-center gap-2 text-danger">
                    <i class="bx bx-trash text-danger"></i> Trashed Students
                </h5>
                <small class="text-muted">Restore soft-deleted student records or restore all at once</small>
            </div>
            <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
                @if ($trashedStudents->count() > 0)
                    <form action="{{ route('institute-restore-all-student', ['institute' => $subdomainParam]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to restore all trashed students?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-outline-success">
                            <i class="bx bx-refresh me-1"></i> Restore All
                        </button>
                    </form>
                @endif
                <a href="{{ route('institute-students', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">
                    <i class="bx bx-arrow-back me-1"></i> Back to Active Students
                </a>
            </div>
        </div>

        <div class="card-body mt-3">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Student</th>
                            <th>Student Code</th>
                            <th>Contact Info</th>
                            <th>Deleted At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($trashedStudents as $student)
                            @php
                                $fullName = trim(($student->first_name ?? '').' '.($student->last_name ?? ''));
                                $displayName = $fullName !== '' ? $fullName : ($student->user?->name ?? 'Student');
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar avatar-sm">
                                            <span class="avatar-initial rounded-circle bg-label-danger">
                                                {{ strtoupper(substr($displayName, 0, 1)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <span class="fw-semibold d-block text-heading">{{ $displayName }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-label-secondary">{{ $student->code }}</span>
                                </td>
                                <td>
                                    <div>
                                        @if ($student->email ?? $student->user?->email)
                                            <div class="text-body small"><i class="bx bx-envelope me-1"></i>{{ $student->email ?? $student->user?->email }}</div>
                                        @endif
                                        @if ($student->phone ?? $student->user?->mobile)
                                            <div class="text-muted small"><i class="bx bx-phone me-1"></i>{{ $student->phone ?? $student->user?->mobile }}</div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="text-muted">
                                        {{ $student->deleted_at ? $student->deleted_at->format('d M, Y H:i') : '—' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('institute-restore-student', ['institute' => $subdomainParam]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="uuid" value="{{ $student->uuid }}">
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bx bx-undo me-1"></i> Restore
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="avatar avatar-xl mb-3">
                                            <span class="avatar-initial rounded-circle bg-label-secondary fs-2">
                                                <i class="bx bx-trash"></i>
                                            </span>
                                        </div>
                                        <h6 class="mb-1 text-secondary">No trashed students</h6>
                                        <p class="text-muted small mb-0">Trash folder is empty.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($trashedStudents->hasPages())
                <div class="mt-4 pt-3 border-top">
                    {{ $trashedStudents->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
