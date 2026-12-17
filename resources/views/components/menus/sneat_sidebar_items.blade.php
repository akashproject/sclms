@php
    $isSubmenu = $isSubmenu ?? false;
    $subdomainParam = $subdomainParam ?? null;
@endphp

@foreach ($items as $item)
    @if (! $isSubmenu && $item->isSectionHeader())
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">{{ $item->title }}</span>
        </li>
    @else
        @php
            $children = $item->resolvedVisibleChildren();
            $hasChildren = $children->isNotEmpty();
            $isActive = $item->isActive($subdomainParam);
            $href = $hasChildren && $item->isPlaceholderToggle()
                ? 'javascript:void(0);'
                : $item->resolveHref($subdomainParam);
            $liClass = 'menu-item'.($isActive ? ' active'.($hasChildren ? ' open' : '') : '').($item->custom_class ? ' '.$item->custom_class : '');
        @endphp
        <li class="{{ $liClass }}" @if ($item->custom_id) id="{{ $item->custom_id }}" @endif>
            <a href="{{ $href }}"
               class="menu-link {{ $hasChildren ? 'menu-toggle' : '' }}"
               @if ($item->target === '_blank') target="_blank" rel="noopener noreferrer" @endif>
                @if (! $isSubmenu && ! empty($item->icon_class))
                    <i class="menu-icon tf-icons {{ $item->icon_class }}"></i>
                @endif
                <div data-i18n="{{ $item->title }}">{{ $item->title }}</div>
            </a>

            @if ($hasChildren)
                <ul class="menu-sub">
                    @include('components.menus.sneat_sidebar_items', [
                        'items' => $children,
                        'subdomainParam' => $subdomainParam,
                        'isSubmenu' => true,
                    ])
                </ul>
            @endif
        </li>
    @endif
@endforeach
