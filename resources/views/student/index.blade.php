@extends('layouts.main')

@section('content')
@php
    $portalUser = $loggedInUser ?? auth()->user();
    $portalInstitute = $institute ?? ($currentInstitute ?? null) ?? $portalUser?->institute;
    $portalSubdomain = $portalInstitute?->subdomain;
    $studentSidebarItems = app(\App\Services\MenuService::class)->getStudentSidebarItems(
        $portalUser,
        $portalInstitute?->id
    );
@endphp

<div class="container py-5">
    <div class="row g-4">
        @if ($studentSidebarItems->isNotEmpty())
            <div class="col-lg-3">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white fw-semibold">
                        Student Menu
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach ($studentSidebarItems as $item)
                            @if ($item->isSectionHeader())
                                <div class="list-group-item bg-light text-uppercase small fw-bold text-muted">
                                    {{ $item->title }}
                                </div>
                            @else
                                @php
                                    $itemChildren = $item->resolvedVisibleChildren()->reject(fn ($child) => $child->isSectionHeader());
                                    $href = $item->resolveHref($portalSubdomain);
                                    $isActive = $item->isActive($portalSubdomain);
                                @endphp
                                <a href="{{ $href }}"
                                   class="list-group-item list-group-item-action {{ $isActive ? 'active' : '' }} {{ $item->custom_class }}"
                                   @if ($item->custom_id) id="{{ $item->custom_id }}" @endif
                                   @if ($item->target === '_blank') target="_blank" rel="noopener noreferrer" @endif>
                                    @if (! empty($item->icon_class))
                                        <i class="{{ $item->icon_class }} me-2"></i>
                                    @endif
                                    {{ $item->title }}
                                </a>
                                @foreach ($itemChildren as $child)
                                    <a href="{{ $child->resolveHref($portalSubdomain) }}"
                                       class="list-group-item list-group-item-action ps-4 small {{ $child->isActive($portalSubdomain) ? 'active' : '' }}"
                                       @if ($child->target === '_blank') target="_blank" rel="noopener noreferrer" @endif>
                                        {{ $child->title }}
                                    </a>
                                @endforeach
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <div class="{{ $studentSidebarItems->isNotEmpty() ? 'col-lg-9' : 'col-12' }}">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Welcome, {{ $portalUser?->name ?? 'Student' }}</h4>
                    <p class="text-muted mb-0">
                        {{ $portalInstitute?->name ?? 'Student Learning Portal' }}
                        @if ($student && $student->code)
                            <span class="badge bg-primary ms-2">{{ $student->code }}</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
