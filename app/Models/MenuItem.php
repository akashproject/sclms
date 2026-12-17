<?php

namespace App\Models;

use Database\Factories\MenuItemFactory;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;

/**
 * @property int $id
 * @property string $uuid
 * @property int $menu_id
 * @property int|null $parent_id
 * @property string $title
 * @property string|null $url
 * @property string|null $route_name
 * @property array<int, string>|null $active_patterns
 * @property string $type
 * @property string $target
 * @property string|null $icon_class
 * @property string|null $custom_class
 * @property string|null $custom_id
 * @property array<int, string>|null $roles
 * @property string|null $permission
 * @property int $order
 * @property string $status
 */
class MenuItem extends Model
{
    /** @use HasFactory<MenuItemFactory> */
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'menu_id',
        'parent_id',
        'title',
        'url',
        'route_name',
        'active_patterns',
        'type',
        'target',
        'icon_class',
        'custom_class',
        'custom_id',
        'roles',
        'permission',
        'order',
        'status',
    ];

    /**
     * Get the columns that should receive a unique identifier.
     *
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'roles' => 'array',
            'active_patterns' => 'array',
            'order' => 'integer',
        ];
    }

    /**
     * Get the parent menu for this item.
     *
     * @return BelongsTo<Menu, $this>
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    /**
     * Get the parent menu item if nested.
     *
     * @return BelongsTo<MenuItem, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    /**
     * Get direct child items ordered sequentially.
     *
     * @return HasMany<MenuItem, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('order')->orderBy('id');
    }

    /**
     * Recursively eager load nested children.
     *
     * @return HasMany<MenuItem, $this>
     */
    public function childrenRecursive(): HasMany
    {
        return $this->children()->with('childrenRecursive');
    }

    /**
     * Get already-filtered visible children collection or fall back to children.
     *
     * @return Collection<int, MenuItem>
     */
    public function resolvedVisibleChildren(): Collection
    {
        if ($this->relationLoaded('visibleChildren')) {
            /** @var Collection<int, MenuItem> $visible */
            $visible = $this->getRelation('visibleChildren');

            return $visible;
        }

        if ($this->relationLoaded('childrenRecursive')) {
            /** @var EloquentCollection<int, MenuItem> $children */
            $children = $this->getRelation('childrenRecursive');

            return $children;
        }

        return collect();
    }

    /**
     * Determine whether this item is a section header rather than a navigable link.
     */
    public function isSectionHeader(): bool
    {
        return $this->type === 'header';
    }

    /**
     * Determine whether this item only serves as a collapsible dropdown toggle without a real target URL.
     */
    public function isPlaceholderToggle(): bool
    {
        if ($this->isSectionHeader()) {
            return false;
        }

        if (! empty($this->route_name)) {
            return false;
        }

        $url = trim((string) $this->url);

        return $url === '' || $url === '#' || $url === 'javascript:void(0);' || $url === 'javascript:void(0)';
    }

    /**
     * Determine whether the given user is allowed to see this menu item.
     */
    public function isVisibleTo(?User $user): bool
    {
        if ((string) $this->status !== '1') {
            return false;
        }

        if (! empty($this->permission) && ($user === null || ! $user->hasNamedPermission($this->permission))) {
            return false;
        }

        return Menu::rolesPermit($this->roles, $user);
    }

    /**
     * Resolve the target URL for this item using its named route (when valid) or explicit URL.
     */
    public function resolveHref(?string $subdomain = null): string
    {
        if (! empty($this->route_name) && Route::has($this->route_name)) {
            if ($this->route_name === 'website' && $subdomain !== null && $subdomain !== '') {
                $appUrl = config('app.url', '/');

                return is_string($appUrl) && $appUrl !== '' ? $appUrl : '/';
            }

            $route = Route::getRoutes()->getByName($this->route_name);
            $paramNames = $route !== null ? $route->parameterNames() : [];

            if (in_array('institute', $paramNames, true)) {
                if ($subdomain !== null && $subdomain !== '') {
                    return route($this->route_name, ['institute' => $subdomain]);
                }
            } elseif ($paramNames === []) {
                return route($this->route_name);
            }
        }

        $rawUrl = trim((string) $this->url);

        return $rawUrl !== '' ? $rawUrl : 'javascript:void(0);';
    }

    /**
     * Determine whether this item or any visible descendant matches the active request route/URL.
     */
    public function isActive(?string $subdomain = null): bool
    {
        foreach ($this->resolvedVisibleChildren() as $child) {
            if ($child->isActive($subdomain)) {
                return true;
            }
        }

        $patterns = $this->active_patterns ?? [];
        if ($patterns !== [] && request()->routeIs(...$patterns)) {
            return true;
        }

        if (! empty($this->route_name)) {
            return request()->routeIs($this->route_name);
        }

        $href = $this->resolveHref($subdomain);
        if (! in_array($href, ['#', 'javascript:void(0);', 'javascript:void(0)'], true)) {
            $targetPath = trim((string) parse_url($href, PHP_URL_PATH), '/');
            $currentPath = trim(request()->path(), '/');

            if ($targetPath === $currentPath && url()->current() === url($href)) {
                return true;
            }
        }

        return false;
    }
}
