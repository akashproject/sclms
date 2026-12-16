@foreach($items as $item)
    <li class="menu-item" data-id="{{ $item->id }}">
        <div class="menu-item-header">
            <span>
                <i class="bx bx-move"></i> {{ $item->title }}
                <small class="text-muted">({{ $item->url }})</small>
            </span>
            <div>
                <button type="button" class="btn btn-sm btn-icon toggle-menu-item"><i class="bx bx-chevron-down"></i></button>
                <form action="{{ route('admin-delete-menu-item') }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this item?')">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="id" value="{{ $item->id }}">
                    <button type="submit" class="btn btn-sm btn-icon text-danger"><i class="bx bx-trash"></i></button>
                </form>
            </div>
        </div>
        <div class="menu-item-body">
            <form action="{{ route('admin-update-menu-item') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $item->id }}">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label>Title</label>
                        <input type="text" class="form-control form-control-sm" name="title" value="{{ $item->title }}" required>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label>URL</label>
                        <input type="text" class="form-control form-control-sm" name="url" value="{{ $item->url }}">
                    </div>
                    <div class="col-md-6 mb-2">
                        <label>Target</label>
                        <select class="form-select form-select-sm" name="target">
                            <option value="_self" {{ $item->target == '_self' ? 'selected' : '' }}>_self</option>
                            <option value="_blank" {{ $item->target == '_blank' ? 'selected' : '' }}>_blank</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label>Icon Class</label>
                        <input type="text" class="form-control form-control-sm" name="icon_class" value="{{ $item->icon_class }}">
                    </div>
                    <div class="col-md-6 mb-2">
                        <label>Custom Class</label>
                        <input type="text" class="form-control form-control-sm" name="custom_class" value="{{ $item->custom_class }}">
                    </div>
                    <div class="col-md-6 mb-2">
                        <label>Custom ID</label>
                        <input type="text" class="form-control form-control-sm" name="custom_id" value="{{ $item->custom_id }}">
                    </div>
                </div>
                <button type="submit" class="btn btn-sm btn-primary">Update</button>
            </form>
        </div>
        <ul class="nested-list nested-sortable">
            @if($item->children->count())
                @include('administrator.menus.partials.menu_item', ['items' => $item->children])
            @endif
        </ul>
    </li>
@endforeach
