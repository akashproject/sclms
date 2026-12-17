@php
    $subdomainParam = $subdomainParam ?? null;
@endphp

@foreach ($items as $item)
    @if ($item->isSectionHeader())
        @continue
    @endif

    @php
        $children = $item->resolvedVisibleChildren()->reject(fn ($child) => $child->isSectionHeader());
        $hasChildren = $children->isNotEmpty();
        $isActive = $item->isActive($subdomainParam);
        $href = $item->resolveHref($subdomainParam);
        $itemClass = trim('nav-item'.($hasChildren ? ' dropdown' : '').($item->custom_class ? ' '.$item->custom_class : ''));
    @endphp

    <li class="{{ $itemClass }}" @if ($item->custom_id) id="{{ $item->custom_id }}" @endif>
        @if ($hasChildren)
            <a class="nav-link dropdown-toggle {{ $isActive ? 'active' : '' }}"
               href="{{ $href }}"
               role="button"
               data-bs-toggle="dropdown"
               aria-expanded="false">
                @if (! empty($item->icon_class))
                    <i class="{{ $item->icon_class }} me-1"></i>
                @endif
                {{ $item->title }}
            </a>
            <ul class="dropdown-menu">
                @foreach ($children as $child)
                    @php
                        $childHref = $child->resolveHref($subdomainParam);
                        $childActive = $child->isActive($subdomainParam);
                    @endphp
                    <li>
                        <a class="dropdown-item {{ $childActive ? 'active' : '' }} {{ $child->custom_class }}"
                           href="{{ $childHref }}"
                           @if ($child->custom_id) id="{{ $child->custom_id }}" @endif
                           @if ($child->target === '_blank') target="_blank" rel="noopener noreferrer" @endif>
                            @if (! empty($child->icon_class))
                                <i class="{{ $child->icon_class }} me-1"></i>
                            @endif
                            {{ $child->title }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <a class="nav-link {{ $isActive ? 'active' : '' }}"
               href="{{ $href }}"
               @if ($item->target === '_blank') target="_blank" rel="noopener noreferrer" @endif>
                @if (! empty($item->icon_class))
                    <i class="{{ $item->icon_class }} me-1"></i>
                @endif
                {{ $item->title }}
            </a>
        @endif
    </li>
@endforeach
