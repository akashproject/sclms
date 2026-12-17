@extends('institute.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    @if (session('success') || session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <div>{{ session('success') ?? session('message') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <div>
                <h5 class="mb-1 text-danger"><i class="bx bx-trash me-1"></i>Trashed Courses</h5>
                <small class="text-muted">Restore deleted courses</small>
            </div>
            <div class="d-flex gap-2">
                @if ($trashedCourses->count() > 0)
                    <form action="{{ route('institute-restore-all-course', ['institute' => $subdomainParam]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-outline-success"><i class="bx bx-refresh me-1"></i> Restore All</button>
                    </form>
                @endif
                <a href="{{ route('institute-courses', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">Back to Active Courses</a>
            </div>
        </div>

        <div class="card-body mt-3">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Course</th>
                            <th>Deleted At</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($trashedCourses as $course)
                            <tr>
                                <td>
                                    <span class="fw-semibold d-block">{{ $course->title }}</span>
                                    @if ($course->code)
                                        <code class="text-muted">{{ $course->code }}</code>
                                    @endif
                                </td>
                                <td>{{ $course->deleted_at?->format('d M, Y H:i') ?? '—' }}</td>
                                <td class="text-end">
                                    <form action="{{ route('institute-restore-course', ['institute' => $subdomainParam]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="uuid" value="{{ $course->uuid }}">
                                        <button type="submit" class="btn btn-sm btn-success"><i class="bx bx-undo me-1"></i> Restore</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">No trashed courses.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($trashedCourses->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <small class="text-muted">Showing {{ $trashedCourses->firstItem() }} to {{ $trashedCourses->lastItem() }} of {{ $trashedCourses->total() }} courses</small>
                    <div>{{ $trashedCourses->links() }}</div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
