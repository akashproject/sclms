@php
    $portalUser = $portalUser ?? ($loggedInUser ?? auth()->user());
    $portalInstitute = $portalInstitute ?? ($institute ?? ($currentInstitute ?? null) ?? $portalUser?->institute);
    $portalSubdomain = $portalSubdomain ?? $portalInstitute?->subdomain;
    $studentRecord = $student ?? null;
    $studentSidebarItems = $studentSidebarItems ?? app(\App\Services\MenuService::class)->getStudentSidebarItems(
        $portalUser,
        $portalInstitute?->id
    );

    $resolveFrontendIcon = static function (?string $iconClass): string {
        $raw = trim((string) $iconClass);
        if ($raw === '') {
            return '';
        }

        if (str_contains($raw, 'fa-')) {
            return $raw;
        }

        return match (true) {
            str_contains($raw, 'bx-home') => 'fa-solid fa-house',
            str_contains($raw, 'bx-book-open') => 'fa-solid fa-book-open',
            str_contains($raw, 'bx-book') => 'fa-solid fa-book',
            str_contains($raw, 'bx-user') => 'fa-solid fa-user',
            str_contains($raw, 'bx-award') || str_contains($raw, 'bx-certification') => 'fa-solid fa-award',
            str_contains($raw, 'bx-layer') => 'fa-solid fa-layer-group',
            default => 'fa-solid fa-circle-dot',
        };
    };
@endphp

@if ($studentSidebarItems->isNotEmpty())
    <div class="col-lg-3">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden student-sidebar-card">
            <div class="card-header bg-white border-bottom py-3 px-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="fw-bold text-primary-dark small text-uppercase tracking-wide">Student Menu</div>
                    @if ($studentRecord && $studentRecord->code)
                        <span class="badge bg-light text-primary border mt-1">{{ $studentRecord->code }}</span>
                    @endif
                </div>
                <i class="fa-solid fa-graduation-cap text-teal fs-5"></i>
            </div>
            <div class="list-group list-group-flush">
                @foreach ($studentSidebarItems as $item)
                    @if ($item->isSectionHeader())
                        <div class="list-group-item bg-light text-uppercase small fw-bold text-muted py-2">
                            {{ $item->title }}
                        </div>
                    @else
                        @php
                            $itemChildren = $item->resolvedVisibleChildren()->reject(fn ($child) => $child->isSectionHeader());
                            $href = $item->resolveHref($portalSubdomain);
                            $isActive = $item->isActive($portalSubdomain);
                            $icon = $resolveFrontendIcon($item->icon_class);
                        @endphp
                        <a href="{{ $href }}"
                           class="list-group-item list-group-item-action py-3 px-3 {{ $isActive ? 'active student-menu-active' : '' }} {{ $item->custom_class }}"
                           @if ($item->custom_id) id="{{ $item->custom_id }}" @endif
                           @if ($item->target === '_blank') target="_blank" rel="noopener noreferrer" @endif>
                            @if ($icon !== '')
                                <i class="{{ $icon }} me-2"></i>
                            @endif
                            <span>{{ $item->title }}</span>
                        </a>
                        @foreach ($itemChildren as $child)
                            @php
                                $childIcon = $resolveFrontendIcon($child->icon_class);
                            @endphp
                            <a href="{{ $child->resolveHref($portalSubdomain) }}"
                               class="list-group-item list-group-item-action ps-4 py-2 small {{ $child->isActive($portalSubdomain) ? 'active student-menu-active' : '' }} {{ $child->custom_class }}"
                               @if ($child->custom_id) id="{{ $child->custom_id }}" @endif
                               @if ($child->target === '_blank') target="_blank" rel="noopener noreferrer" @endif>
                                @if ($childIcon !== '')
                                    <i class="{{ $childIcon }} me-2"></i>
                                @endif
                                <span>{{ $child->title }}</span>
                            </a>
                        @endforeach
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@endif
