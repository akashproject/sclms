@extends('administrator.layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Add New Menu</h5>
                <a href="{{ route('admin-menus') }}" class="btn btn-outline-secondary btn-sm">Back to Menus</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin-create-menu') }}" method="POST">
                    @csrf
                    @include('administrator.menus.partials._menu_form')
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Save & Open Builder</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
