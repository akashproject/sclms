@extends('administrator.layouts.admin')
@section('content')
    <div class="row g-6">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if(session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
        @endif
        @foreach ($AllRoles as $role)
            <div class="col-xl-4 col-lg-6 col-md-6 mb-2">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h6 class="fw-normal mb-0 text-body">Total 4 users</h6>
                            <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                                <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                    class="avatar pull-up" aria-label="Vinnie Mostowy" data-bs-original-title="Vinnie Mostowy">
                                    <div class="avatar avatar-sm me-4">
                                        <span class="avatar-initial rounded-circle bg-label-primary">
                                            TR
                                        </span>
                                    </div>
                                </li>
                                <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                    class="avatar pull-up" aria-label="Vinnie Mostowy" data-bs-original-title="Vinnie Mostowy">
                                    <div class="avatar avatar-sm me-4">
                                        <span class="avatar-initial rounded-circle bg-label-primary">
                                            TR
                                        </span>
                                    </div>
                                </li>
                                <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                    class="avatar pull-up" aria-label="Vinnie Mostowy" data-bs-original-title="Vinnie Mostowy">
                                    <div class="avatar avatar-sm me-4">
                                        <span class="avatar-initial rounded-circle bg-label-primary">
                                            TR
                                        </span>
                                    </div>
                                </li>
                                <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                    class="avatar pull-up" aria-label="Vinnie Mostowy" data-bs-original-title="Vinnie Mostowy">
                                    <div class="avatar avatar-sm me-4">
                                        <span class="avatar-initial rounded-circle bg-label-primary">
                                            TR
                                        </span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="d-flex justify-content-between align-items-end">
                            <div class="role-heading">
                                <h5 class="mb-1">{{ $role->name }}</h5>
                                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#editRoleModal_{{ $role->id }}"
                                    class="role-edit-modal"><span>Edit Role</span></a>
                            </div>
                            <a href="javascript:void(0);"><i class="icon-base bx bx-copy icon-md text-body-secondary"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card h-100">
                <div class="row h-100">
                    <div class="col-sm-5">
                        <div class="d-flex align-items-end h-100 justify-content-center mt-sm-0 mt-4 ps-6">
                            <img src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/illustrations/lady-with-laptop-light.png"
                                class="img-fluid" alt="Image" width="120"
                                data-app-light-img="illustrations/lady-with-laptop-light.png"
                                data-app-dark-img="illustrations/lady-with-laptop-dark.png" style="visibility: visible;">
                        </div>
                    </div>
                    <div class="col-sm-7">
                        <div class="card-body text-sm-end text-center ps-sm-0">
                            <button data-bs-target="#addRoleModal" data-bs-toggle="modal"
                                class="btn btn-sm btn-primary mb-4 text-nowrap add-new-role">Add New Role</button>
                            <p class="mb-0">
                                Add new role, <br>
                                if it doesn't exist.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <h4 class="mt-6 mb-1">Total users with their roles</h4>
            <p class="mb-0">Find all of your company’s administrator accounts and their associate roles.</p>
        </div>
    </div>
    <div class="row g-6 mt-5">
        @if($users)
            <div class="card">
                <form id="filterForm" method="GET" action="">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3 pb-2 mb-2">
                        <div class="card-title mb-0 me-1">
                            <h5 class="mb-0 text-primary fw-bold"><i class="bx bx-group me-1"></i> {{ count($users) }} Records
                                found</h5>
                        </div>
                        <div class="">
                            <div class="dt-buttons btn-group flex-wrap d-flex gap-4 mb-md-0 mb-6">
                                <a href="javascript:void(0)" data-bs-target="#createNewUser" data-bs-toggle="modal"
                                    class="btn btn-primary mb-4 text-nowrap add-new-role"><i
                                        class="icon-base bx bx-plus icon-sm me-0 me-sm-2"></i> Add New User</a>

                            </div>
                        </div>
                    </div>
                    <div class="table-responsive mb-5">
                        <table id="zero_config" class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Mobile</th>
                                    <th>Role</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $value)
                                    <tr>
                                        <td>
                                            <div class="d-flex justify-content-start align-items-center user-name">
                                                <div class="avatar-wrapper">
                                                    <div class="avatar avatar-sm me-4">
                                                        <span class="avatar-initial rounded-circle bg-label-primary">
                                                            AD
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <a href="javascript:void(0)" class="text-heading text-truncate">
                                                        <span class="fw-medium"> {{ $value->name }}</span>
                                                    </a>
                                                    <small>{{ $value->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $value->mobile }}</td>
                                        <td>
                                            <select class="form-select form-select-sm update_user_role" name="role" data-user-id="{{ $value->id }}">
                                                <option value="">Select Role</option>
                                                @foreach ($AllRoles as $role)
                                                    <option value="{{ $role->name }}" {{ $value->hasRole($role->name) ? 'selected' : '' }}>
                                                        {{ $role->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>{{ date('d M, Y', strtotime($value->created_at)) }}</td>
                                        <td>
                                            <a href="{{ route('user.show',$value->uuid) }}" class="btn btn-sm btn-icon">
                                                <i class="bx bx-show"></i>
                                            </a>
                                            <a href="javascript:void(0)" class="bs-tooltip-right" data-bs-toggle="tooltip"
                                                data-bs-placement="right" title="" data-bs-original-title="Edit user">
                                                <i class="icon-base bx bx-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        @endif
    </div>
    <div class="modal fade" id="addRoleModal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg modal-simple modal-dialog-centered modal-add-new-role">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="text-center mb-6">
                        <h4 class="role-title mb-2">Add New Role</h4>
                        <p>Set role permissions</p>
                    </div>
                    <!-- Add role form -->
                    <form class="" action="{{ route('admin-create-role') }}" method="POST">
                        @csrf
                        <div class="col-12 form-control-validation fv-plugins-icon-container">
                            <label class="form-label" for="name">Role Name</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter a role name"
                                tabindex="-1">
                            <div
                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                            </div>
                        </div>
                        <div class="col-12 mt-5">
                            <h5 class="mb-6">Role Permissions</h5>
                            <!-- Permission table -->
                            <div class="table-responsive">
                                <table class="table table-flush-spacing mb-0 border-top">
                                    <tbody>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-heading">Administrator Access <i
                                                    class="icon-base bx bx-info-circle" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" aria-label="Allows a full access to the system"
                                                    data-bs-original-title="Allows a full access to the system"></i></td>
                                            <td>
                                                <div class="d-flex justify-content-end">
                                                    <div class="form-check mb-0">
                                                        <input class="form-check-input" type="checkbox" name="all"
                                                            id="selectAll" value="all">
                                                        <label class="form-check-label" for="selectAll"> Select All </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <!-- <tr>
                                            <td class="text-nowrap fw-medium text-heading">User Management</td>
                                            <td>
                                                <div class="d-flex justify-content-end">
                                                    <div class="form-check mb-0 me-4 me-lg-12">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="userManagementRead">
                                                        <label class="form-check-label" for="userManagementRead"> Read
                                                        </label>
                                                    </div>
                                                    <div class="form-check mb-0 me-4 me-lg-12">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="userManagementWrite">
                                                        <label class="form-check-label" for="userManagementWrite"> Write
                                                        </label>
                                                    </div>
                                                    <div class="form-check mb-0">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="userManagementCreate">
                                                        <label class="form-check-label" for="userManagementCreate"> Create
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr> -->
                                        @foreach ($permissions as $permission)
                                            <tr>
                                                <td class="text-nowrap fw-medium text-heading">{{ $permission->name }}</td>
                                                <td>
                                                    <div class="d-flex justify-content-end">
                                                        <div class="form-check mb-0 me-4 me-lg-12">
                                                            <input class="form-check-input" type="checkbox" name="permission[]"
                                                                id="permission_{{ $permission->id }}"
                                                                value="{{ $permission->id }}">
                                                            <label class="form-check-label"
                                                                for="permission_{{ $permission->id }}">
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Permission table -->
                        </div>
                        <div class="col-12 text-center mt-5">
                            <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                                aria-label="Close">Cancel</button>
                        </div>
                        <input type="hidden">
                    </form>
                    <!--/ Add role form -->
                </div>
            </div>
        </div>
    </div>
    @foreach ($AllRoles as $role)
    <div class="modal fade" id="editRoleModal_{{ $role->id }}" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg modal-simple modal-dialog-centered modal-edit-role">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="text-center mb-6">
                        <h4 class="role-title mb-2">Edit Role</h4>
                        <p>Set role permissions</p>
                    </div>
                    <!-- Edit role form -->
                    <form action="{{ route('admin-update-role', $role->id) }}" method="POST">
                        @csrf
                        <div class="col-12 form-control-validation fv-plugins-icon-container">
                            <label class="form-label" for="name_{{ $role->id }}">Role Name</label>
                            <input type="text" id="name_{{ $role->id }}" name="name" class="form-control" value="{{ $role->name }}">
                        </div>
                        <div class="col-12 mt-5">
                            <h5 class="mb-6">Role Permissions</h5>
                            <!-- Permission table -->
                            <div class="table-responsive">
                                <table class="table table-flush-spacing mb-0 border-top">
                                    <tbody>
                                        <tr>
                                            <td class="text-nowrap fw-medium text-heading">Administrator Access <i
                                                    class="icon-base bx bx-info-circle" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" aria-label="Allows a full access to the system"></i></td>
                                            <td>
                                                <div class="d-flex justify-content-end">
                                                    <div class="form-check mb-0">
                                                        <input class="form-check-input" type="checkbox" name="all"
                                                            id="selectAll_{{ $role->id }}" value="all">
                                                        <label class="form-check-label" for="selectAll_{{ $role->id }}"> Select All </label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @foreach ($permissions as $permission)
                                            <tr>
                                                <td class="text-nowrap fw-medium text-heading">{{ $permission->name }}</td>
                                                <td>
                                                    <div class="d-flex justify-content-end">
                                                        <div class="form-check mb-0 me-4 me-lg-12">
                                                            <input class="form-check-input" type="checkbox" name="permission[]"
                                                                id="edit_permission_{{ $role->id }}_{{ $permission->id }}"
                                                                value="{{ $permission->id }}"
                                                                {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                                            <label class="form-check-label"
                                                                for="edit_permission_{{ $role->id }}_{{ $permission->id }}">
                                                            </label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-12 text-center mt-5">
                            <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                                aria-label="Close">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    <div class="modal fade" id="createNewUser" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-simple modal-dialog-centered modal-add-new-role">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="text-center mb-6">
                        <h4 class="role-title mb-2">Add New User</h4>
                    </div>
                    <!-- Add role form -->
                    <form id="formAuthentication" class="mb-3" action="{{ route('admin-create-user') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">{{ __('Name') }}</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('Email Address') }}</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}" required autocomplete="email">

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="mobile" class="form-label">{{ __('Mobile Number') }}</label>
                            <input id="mobile" type="number" class="form-control @error('mobile') is-invalid @enderror"
                                name="mobile" value="{{ old('mobile') }}" required autocomplete="mobile">

                            @error('mobile')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-group input-group-merge">
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password" required
                                    autocomplete="new-password">
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 form-password-toggle">
                            <label class="form-label" for="password-confirm">{{ __('Confirm Password') }}</label>
                            <div class="input-group input-group-merge">
                                <input id="password-confirm" type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    name="password_confirmation" required autocomplete="new-password">
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 form-password-toggle">
                            <label class="form-label" for="assign-role">{{ __('Assign Role') }}</label>
                            <div class="input-group input-group-merge">
                                <select id="assign-role" class="form-control @error('assign-role') is-invalid @enderror"
                                    name="assign-role" required autocomplete="assign-role">
                                    @foreach ($AllRoles as $role)
                                        <option value="{{ $role->name }}">
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('assign-role')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <button class="btn btn-primary d-grid w-100">{{ __('Register') }}</button>
                    </form>
                    <!--/ Add role form -->
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
<script>
    $(document).ready(function() {
        $('.update_user_role').on('focus', function () {
            $(this).data('prev', $(this).val());
        }).on('change', function() {
            var selectElement = $(this);
            var userId = selectElement.data('user-id');
            var role = selectElement.val();
            
            if (confirm('Are you sure to change the role?')) {
                $.ajax({
                    url: "{{ route('admin-assign-user-role') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        user_id: userId,
                        role: role
                    },
                    success: function(response) {
                        if(response.status === 'success') {
                            alert(response.message);
                            selectElement.data('prev', role);
                        } else {
                            alert(response.message);
                            selectElement.val(selectElement.data('prev'));
                        }
                    },
                    error: function(xhr) {
                        alert('An error occurred while updating the role.');
                        selectElement.val(selectElement.data('prev'));
                    }
                });
            } else {
                selectElement.val(selectElement.data('prev'));
            }
        });
    });
</script>
@endsection