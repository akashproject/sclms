@foreach ($items as $item)
    @php
        $itemRoles = $item->roles ?? [];
        $itemPatterns = is_array($item->active_patterns) ? implode(', ', $item->active_patterns) : '';
    @endphp
    <li class="menu-item" data-id="{{ $item->id }}">
        <div class="menu-item-header">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <i class="bx bx-move text-muted"></i>
                @if ($item->icon_class)
                    <i class="{{ $item->icon_class }} text-primary"></i>
                @endif
                <strong>{{ $item->title }}</strong>
                @if ($item->type === 'header')
                    <span class="badge bg-label-secondary">Header</span>
                @endif
                @if ($item->route_name)
                    <small class="text-muted">[route: {{ $item->route_name }}]</small>
                @elseif ($item->url)
                    <small class="text-muted">({{ $item->url }})</small>
                @endif
                @if (! empty($itemRoles))
                    @foreach ($itemRoles as $r)
                        <span class="badge bg-label-info">{{ $r }}</span>
                    @endforeach
                @else
                    <span class="badge bg-label-success">All Roles</span>
                @endif
                @if ($item->permission)
                    <span class="badge bg-label-warning">perm: {{ $item->permission }}</span>
                @endif
                @if ((string) $item->status !== '1')
                    <span class="badge bg-label-danger">Hidden</span>
                @endif
            </div>
            <div class="d-flex align-items-center gap-1">
                <button type="button" class="btn btn-sm btn-icon toggle-menu-item" title="Configure Item">
                    <i class="bx bx-chevron-down"></i>
                </button>
                <form action="{{ route('admin-delete-menu-item') }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this menu item?')">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="id" value="{{ $item->id }}">
                    <button type="submit" class="btn btn-sm btn-icon text-danger" title="Delete Item">
                        <i class="bx bx-trash"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="menu-item-body">
            <form action="{{ route('admin-update-menu-item') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $item->id }}">
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Title</label>
                        <input type="text" class="form-control form-control-sm" name="title" value="{{ $item->title }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Type</label>
                        <select class="form-select form-select-sm" name="type">
                            <option value="link" {{ $item->type === 'link' ? 'selected' : '' }}>Link</option>
                            <option value="header" {{ $item->type === 'header' ? 'selected' : '' }}>Header</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Status</label>
                        <select class="form-select form-select-sm" name="status">
                            <option value="1" {{ (string) $item->status === '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ (string) $item->status === '0' ? 'selected' : '' }}>Hidden</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Named Route</label>
                        <select class="form-select form-select-sm" name="route_name">
                            @foreach ($availableRoutes as $routeKey => $routeLabel)
                                <option value="{{ $routeKey }}" {{ $item->route_name === $routeKey ? 'selected' : '' }}>{{ $routeLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">URL</label>
                        <input type="text" class="form-control form-control-sm" name="url" value="{{ $item->url }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Active Patterns (comma-separated)</label>
                        <input type="text" class="form-control form-control-sm" name="active_patterns" value="{{ $itemPatterns }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Target</label>
                        <select class="form-select form-select-sm" name="target">
                            <option value="_self" {{ $item->target === '_self' ? 'selected' : '' }}>_self</option>
                            <option value="_blank" {{ $item->target === '_blank' ? 'selected' : '' }}>_blank</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Icon Class</label>
                        <input type="text" class="form-control form-control-sm" name="icon_class" value="{{ $item->icon_class }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Custom Class</label>
                        <input type="text" class="form-control form-control-sm" name="custom_class" value="{{ $item->custom_class }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Custom ID</label>
                        <input type="text" class="form-control form-control-sm" name="custom_id" value="{{ $item->custom_id }}">
                    </div>
                    @if (! empty($permissions))
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Required Permission</label>
                            <select class="form-select form-select-sm" name="permission">
                                <option value="">None</option>
                                @foreach ($permissions as $perm)
                                    <option value="{{ $perm }}" {{ $item->permission === $perm ? 'selected' : '' }}>{{ $perm }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="col-12 mt-2">
                        <label class="form-label small fw-semibold d-block">Visible To Roles (leave all unchecked for unrestricted)</label>
                        <div class="d-flex flex-wrap gap-3 p-2 border rounded bg-light">
                            @foreach ($availableRoles as $roleKey => $roleTitle)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $roleKey }}"
                                        id="item_{{ $item->id }}_role_{{ $roleKey }}"
                                        {{ in_array($roleKey, $itemRoles, true) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="item_{{ $item->id }}_role_{{ $roleKey }}">
                                        {{ $roleTitle }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-sm btn-primary">Update Item</button>
                </div>
            </form>
        </div>

        <ul class="nested-list nested-sortable">
            @if ($item->childrenRecursive->count())
                @include('administrator.menus.partials.menu_item', [
                    'items' => $item->childrenRecursive,
                    'availableRoles' => $availableRoles,
                    'permissions' => $permissions,
                    'availableRoutes' => $availableRoutes,
                ])
            @endif
        </ul>
    </li>
@endforeach
