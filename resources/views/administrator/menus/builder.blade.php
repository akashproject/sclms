@extends('administrator.layouts.admin')
@section('content')
<style>
    .menu-item-list { list-style: none; padding: 0; }
    .menu-item-list ul { list-style: none; padding-left: 20px; }
    .menu-item { border: 1px solid #ddd; margin-bottom: 10px; background: #fff; padding: 10px; border-radius: 5px; }
    .menu-item-header { display: flex; justify-content: space-between; align-items: center; cursor: grab; }
    .menu-item-body { display: none; margin-top: 10px; padding-top: 10px; border-top: 1px solid #eee; }
    .nested-list { min-height: 20px; border: 1px dashed #ccc; margin-top: 10px; padding: 5px; }
</style>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <h5 class="card-header">Add Menu Item</h5>
            <div class="card-body">
                <form action="{{ route('admin-create-menu-item') }}" method="POST">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL</label>
                        <input type="text" class="form-control" name="url">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Target</label>
                        <select class="form-select" name="target">
                            <option value="_self">Same Window (_self)</option>
                            <option value="_blank">New Window (_blank)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Icon Class</label>
                        <input type="text" class="form-control" name="icon_class">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Custom Class</label>
                        <input type="text" class="form-control" name="custom_class">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Custom ID</label>
                        <input type="text" class="form-control" name="custom_id">
                    </div>
                    <button type="submit" class="btn btn-primary">Add Item</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Menu Items for: {{ $menu->name }}</h5>
                <button class="btn btn-success btn-sm" id="save-order">Save Order</button>
            </div>
            <div class="card-body">
                <ul class="menu-item-list nested-sortable" id="menu-items-container">
                    @include('administrator.menus.partials.menu_item', ['items' => $menu->parent_items])
                </ul>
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

        document.querySelectorAll('.toggle-menu-item').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const body = e.target.closest('.menu-item').querySelector('.menu-item-body');
                body.style.display = body.style.display === 'block' ? 'none' : 'block';
            });
        });

        document.getElementById('save-order').addEventListener('click', function() {
            const container = document.getElementById('menu-items-container');
            const serialized = serializeMenu(container);
            
            fetch("{{ route('admin-order-menu-item') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ order: JSON.stringify(serialized) })
            }).then(res => res.json()).then(data => {
                alert(data.message);
            });
        });

        function serializeMenu(container) {
            let items = [];
            const children = container.children;
            for(let i=0; i<children.length; i++) {
                const li = children[i];
                if(!li.classList.contains('menu-item')) continue;
                let item = { id: li.dataset.id };
                const nestedList = li.querySelector('.nested-list');
                if(nestedList && nestedList.children.length > 0) {
                    item.children = serializeMenu(nestedList);
                }
                items.push(item);
            }
            return items;
        }
    });
</script>
@endsection
