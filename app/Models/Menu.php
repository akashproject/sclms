<?php

namespace App\Models;

use Database\Factories\MenuFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

/**
 * @property int $id
 * @property string $uuid
 * @property string $name
 * @property string $machine_name
 * @property string $scope
 * @property string $location
 * @property int|null $institute_id
 * @property array<int, string>|null $roles
 * @property string|null $description
 * @property string $status
 */
class Menu extends Model
{
    /** @use HasFactory<MenuFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    public const SCOPE_GLOBAL = 'global';

    public const SCOPE_INSTITUTE = 'institute';

    public const SCOPE_STUDENT = 'student';

    public const LOCATION_SIDEBAR = 'sidebar';

    public const LOCATION_HEADER = 'header';

    public const LOCATION_BOTH = 'both';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'name',
        'machine_name',
        'scope',
        'location',
        'institute_id',
        'roles',
        'description',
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
        ];
    }

    /**
     * Get the institute that this menu belongs to, if institute-specific.
     *
     * @return BelongsTo<Institute, $this>
     */
    public function institute(): BelongsTo
    {
        return $this->belongsTo(Institute::class);
    }

    /**
     * Get all items belonging to this menu ordered sequentially.
     *
     * @return HasMany<MenuItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(MenuItem::class)->orderBy('order')->orderBy('id');
    }

    /**
     * Get top-level parent items belonging to this menu.
     *
     * @return HasMany<MenuItem, $this>
     */
    public function parentItems(): HasMany
    {
        return $this->hasMany(MenuItem::class)
            ->whereNull('parent_id')
            ->orderBy('order')
            ->orderBy('id');
    }

    /**
     * Backward-compatible accessor for parent items in menu builder views.
     *
     * @return EloquentCollection<int, MenuItem>
     */
    public function getParentItemsAttribute(): EloquentCollection
    {
        return $this->parentItems()->with('childrenRecursive')->get();
    }

    /**
     * Scope query to active menus.
     *
     * @param  Builder<Menu>  $query
     * @return Builder<Menu>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', '1');
    }

    /**
     * Determine whether a user satisfies an allowed-roles array.
     *
     * @param  array<int, string>|null  $allowedRoles
     */
    public static function rolesPermit(?array $allowedRoles, ?User $user): bool
    {
        $normalized = array_values(array_unique(array_filter(array_map(
            static fn (string $role): string => strtolower(trim($role)),
            $allowedRoles ?? []
        ), static fn (string $role): bool => $role !== '')));

        if ($normalized === []) {
            return true;
        }

        if ($user === null) {
            return in_array('guest', $normalized, true) || in_array('public', $normalized, true);
        }

        if (in_array('authenticated', $normalized, true)) {
            return true;
        }

        return $user->hasAnyRoleName($normalized);
    }

    /**
     * Determine whether this entire menu is visible to the given user.
     */
    public function isVisibleTo(?User $user): bool
    {
        if ((string) $this->status !== '1') {
            return false;
        }

        return self::rolesPermit($this->roles, $user);
    }

    /**
     * Build the filtered menu item tree visible to the given user.
     *
     * @return Collection<int, MenuItem>
     */
    public function visibleTreeFor(?User $user): Collection
    {
        if (! $this->isVisibleTo($user)) {
            return collect();
        }

        $rootItems = $this->relationLoaded('parentItems')
            ? $this->getRelation('parentItems')
            : $this->parentItems()->with('childrenRecursive')->get();

        return $this->filterItemsForUser($rootItems, $user);
    }

    /**
     * Recursively filter a collection of menu items according to user visibility.
     *
     * @param  Collection<int, MenuItem>  $items
     * @return Collection<int, MenuItem>
     */
    private function filterItemsForUser(Collection $items, ?User $user): Collection
    {
        $visible = collect();

        foreach ($items as $item) {
            if (! $item->isVisibleTo($user)) {
                continue;
            }

            $children = $item->relationLoaded('childrenRecursive')
                ? $item->getRelation('childrenRecursive')
                : ($item->relationLoaded('children') ? $item->getRelation('children') : $item->children()->with('childrenRecursive')->get());

            $filteredChildren = $children->isNotEmpty()
                ? $this->filterItemsForUser($children, $user)
                : collect();

            $item->setRelation('visibleChildren', $filteredChildren);

            if ($item->isPlaceholderToggle() && $filteredChildren->isEmpty()) {
                continue;
            }

            $visible->push($item);
        }

        return $visible;
    }

    /**
     * Available scope labels mapped by key.
     *
     * @return array<string, string>
     */
    public static function scopeLabels(): array
    {
        return [
            self::SCOPE_GLOBAL => 'Global',
            self::SCOPE_INSTITUTE => 'Institute',
            self::SCOPE_STUDENT => 'Student',
        ];
    }

    /**
     * Available placement location labels mapped by key.
     *
     * @return array<string, string>
     */
    public static function locationLabels(): array
    {
        return [
            self::LOCATION_SIDEBAR => 'Sidebar Menu',
            self::LOCATION_HEADER => 'Header Menu',
            self::LOCATION_BOTH => 'Sidebar & Header',
        ];
    }
}
