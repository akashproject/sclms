@extends('administrator.layouts.admin')

@section('content')
<style>
    .menu-item-list { list-style: none; padding: 0; }
    .menu-item-list ul { list-style: none; padding-left: 24px; }
    .menu-item { border: 1px solid #d9dee3; margin-bottom: 10px; background: #fff; padding: 12px; border-radius: 6px; }
    .menu-item-header { display: flex; justify-content: space-between; align-items: center; gap: 10px; cursor: grab; }
    .menu-item-body { display: none; margin-top: 12px; padding-top: 12px; border-top: 1px solid #eceef1; }
    .nested-list { min-height: 16px; border: 1px dashed #d9dee3; margin-top: 10px; padding: 6px; border-radius: 4px; background: #fafbfc; }
</style>

@if (session('success') || session('message'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        {{ session('success') ?? session('message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h4 class="fw-bold mb-1">Menu Builder: {{ $menu->name }}</h4>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <code>{{ $menu->machine_name }}</code>
                <span class="badge bg-label-primary">{{ $scopeLabels[$menu->scope] ?? $menu->scope }}</span>
                <span class="badge bg-label-info">{{ $locationLabels[$menu->location] ?? $menu->location }}</span>
                @if ($menu->institute)
                    <span class="badge bg-label-dark">{{ $menu->institute->name }}</span>
                @endif
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin-view-menu', $menu->id) }}" class="btn btn-outline-primary btn-sm">Menu Settings</a>
            <a href="{{ route('admin-menus') }}" class="btn btn-outline-secondary btn-sm">All Menus</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card mb-4">
            <h5 class="card-header">Add Menu Item</h5>
            <div class="card-body">
                <form action="{{ route('admin-create-menu-item') }}" method="POST">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" value="{{ old('title') }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Item Type</label>
                            <select class="form-select" name="type">
                                <option value="link" {{ old('type', 'link') === 'link' ? 'selected' : '' }}>Link / Dropdown</option>
                                <option value="header" {{ old('type') === 'header' ? 'selected' : '' }}>Section Header</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select class="form-select" name="status">
                                <option value="1" selected>Active</option>
                                <option value="0">Hidden</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Named Route Preset</label>
                        <select class="form-select" name="route_name">
                            @foreach ($availableRoutes as $routeKey => $routeLabel)
                                <option value="{{ $routeKey }}" {{ old('route_name') === $routeKey ? 'selected' : '' }}>{{ $routeLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">URL (Optional / Fallback)</label>
                        <input type="text" class="form-control" name="url" value="{{ old('url') }}" placeholder="e.g. /courses or https://...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Active Route Patterns</label>
                        <input type="text" class="form-control" name="active_patterns" value="{{ old('active_patterns') }}" placeholder="e.g. institute-courses*,institute-add-course">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Target</label>
                            <select class="form-select" name="target">
                                <option value="_self">Same Window (_self)</option>
                                <option value="_blank">New Window (_blank)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Icon Class</label>
                            <input type="text" class="form-control" name="icon_class" value="{{ old('icon_class') }}" placeholder="bx bx-book">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Custom Class</label>
                            <input type="text" class="form-control" name="custom_class" value="{{ old('custom_class') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Custom ID</label>
                            <input type="text" class="form-control" name="custom_id" value="{{ old('custom_id') }}">
                        </div>
                    </div>
                    @if (! empty($permissions))
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Required Permission (Optional)</label>
                            <select class="form-select" name="permission">
                                <option value="">None</option>
                                @foreach ($permissions as $perm)
                                    <option value="{{ $perm }}">{{ $perm }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Visible To Roles</label>
                        <small class="text-muted d-block mb-2">Leave empty to show to all users allowed by this menu.</small>
                        <div class="border rounded p-2 bg-light" style="max-height: 180px; overflow-y: auto;">
                            @foreach ($availableRoles as $roleKey => $roleTitle)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $roleKey }}" id="add_item_role_{{ $roleKey }}">
                                    <label class="form-check-label small" for="add_item_role_{{ $roleKey }}">
                                        {{ $roleTitle }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Add Item</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Menu Structure</h5>
                    <small class="text-muted">Drag items to reorder or nest under parent links, then click Save Order.</small>
                </div>
                <button class="btn btn-success btn-sm" type="button" id="save-order">
                    <i class="bx bx-save me-1"></i> Save Order
                </button>
            </div>
            <div class="card-body">
                <ul class="menu-item-list nested-sortable" id="menu-items-container">
                    @include('administrator.menus.partials.menu_item', [
                        'items' => $menu->parentItems,
                        'availableRoles' => $availableRoles,
                        'permissions' => $permissions,
                        'availableRoutes' => $availableRoutes,
                    ])
                </ul>
                @if ($menu->parentItems->isEmpty())
                    <p class="text-muted text-center py-4 mb-0">No items added yet. Use the form on the left to add items.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const nestedSortables = document.querySelectorAll('.nested-sortable');

        function initSortable(el) {
            new Sortable(el, {
                group: 'nested',
                animation: 150,
                fallbackOnBody: true,
                swapThreshold: 0.65
            });
        }

        nestedSortables.forEach(initSortable);

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.toggle-menu-item');
            if (!btn) return;
            const body = btn.closest('.menu-item').querySelector('.menu-item-body');
            if (body) {
                body.style.display = body.style.display === 'block' ? 'none' : 'block';
            }
        });

        document.getElementById('save-order').addEventListener('click', function () {
            const container = document.getElementById('menu-items-container');
            const serialized = serializeMenu(container);

            fetch("{{ route('admin-order-menu-item') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    menu_id: {{ $menu->id }},
                    order: JSON.stringify(serialized)
                })
            }).then(res => res.json()).then(data => {
                alert(data.message);
            });
        });

        function serializeMenu(container) {
            let items = [];
            const children = container.children;
            for (let i = 0; i < children.length; i++) {
                const li = children[i];
                if (!li.classList.contains('menu-item')) continue;
                let item = { id: parseInt(li.dataset.id, 10) };
                const nestedList = li.querySelector(':scope > .nested-list');
                if (nestedList && nestedList.children.length > 0) {
                    item.children = serializeMenu(nestedList);
                }
                items.push(item);
            }
            return items;
        }
    });
</script>
@endsection
