@extends('administrator.layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Menu: {{ $menu->name }}</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin-menu-builder', $menu->id) }}" class="btn btn-outline-primary btn-sm">Open Builder</a>
                    <a href="{{ route('admin-menus') }}" class="btn btn-outline-secondary btn-sm">Back to Menus</a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('admin-update-menu') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" value="{{ $menu->id }}">
                    @include('administrator.menus.partials._menu_form', ['menu' => $menu])
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Update Menu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
