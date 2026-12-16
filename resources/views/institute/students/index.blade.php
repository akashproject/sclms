@extends('institute.layouts.app')
@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <!-- Success & Error Alerts -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @php
        $subdomainParam = $loggedInUser->institute->subdomain ?? (is_object(request()->route('institute')) ? request()->route('institute')->subdomain : request()->route('institute'));
    @endphp

    <!-- Filter Form -->
    <form method="GET" action="{{ route('institute-students', ['institute' => $subdomainParam]) }}" class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Search (Code, Phone, Name)</label>
                    <input type="text" name="search" id="search" class="form-control"
                        placeholder="Search by student code, phone, or name..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('institute-students', ['institute' => $subdomainParam]) }}" class="btn btn-outline-secondary">Clear</a>
                </div>
            </div>
        </div>
    </form>

    <!-- Students List -->
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col">
                    <h5 class="card-title mb-0">Students</h5>
                    <p class="text-muted small mt-1">Showing {{ $students->firstItem() }} to {{ $students->lastItem() }}
                        of {{ $students->total() }} students</p>
                </div>
                <div class="col-auto">
                    <a href="{{ route('institute-add-student', ['institute' => $subdomainParam]) }}" class="btn btn-primary">Add Student</a>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Student Code</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>
                                <div class="avatar">
                                    <img src="{{ $student->user->profile_picture_url }}" alt="Avatar"
                                        class="w-px-40 h-auto rounded-circle">
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <strong>{{ $student->user->name }}</strong>
                                    <small class="text-muted">{{ $student->user->email }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-label-primary">{{ $student->student_code }}</span>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <strong>{{ $student->user->mobile }}</strong>
                                    @if ($student->phone)
                                        <small class="text-muted">{{ $student->phone }}</small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span
                                    class="badge bg-{{ $student->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($student->status) }}</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('institute.students.edit', $student) }}" class="btn btn-sm btn-icon"
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('institute.students.destroy', $student) }}"
                                        onsubmit="return confirm('Are you sure you want to delete this student?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon"
                                            data-bs-toggle="tooltip" data-bs-placement="top" title="Delete">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="badge bg-label-secondary rounded-pill mb-2">No students found</div>
                                    <h6 class="mb-1">No students match your search</h6>
                                    <p class="text-muted mb-0">Try adjusting your search filters or add a new student</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($students->hasPages())
            <div class="card-footer border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0">Showing
                            <strong>{{ $students->firstItem() }}</strong> to
                            <strong>{{ $students->lastItem() }}</strong> of
                            <strong>{{ $students->total() }}</strong> results
                        </p>
                    </div>
                    <div>
                        {{ $students->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('script')
@endsection