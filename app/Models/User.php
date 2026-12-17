<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $uuid
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'mobile', 'featured_image', 'status', 'password', 'institute_id'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, HasUuids, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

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
     * Get the institute assigned to this user.
     *
     * @return BelongsTo<Institute, $this>
     */
    public function institute(): BelongsTo
    {
        return $this->belongsTo(Institute::class);
    }

    /**
     * Determine whether this user belongs to the given institute.
     */
    public function belongsToInstitute(Institute $institute): bool
    {
        if ($this->institute_id !== null) {
            return (int) $this->institute_id === (int) $institute->id;
        }

        return $this->student()->where('institute_id', $institute->id)->exists()
            || $this->trainer()->where('institute_id', $institute->id)->exists()
            || $this->teacher()->where('institute_id', $institute->id)->exists();
    }

    /**
     * Determine if the user is a super-admin or admin.
     */
    public function isSuperAdminOrAdmin(): bool
    {
        if ($this->hasRole('super-admin') || $this->hasRole('superadmin') || $this->hasRole('admin')) {
            return true;
        }

        return $this->hasNamedRole(['super-admin', 'superadmin', 'admin']);
    }

    /**
     * Determine if the user holds the Student role (case-insensitive across teams).
     */
    public function isStudent(): bool
    {
        return $this->hasNamedRole(['student']);
    }

    /**
     * Get the trainer profile linked to this user, if any.
     *
     * @return HasOne<Trainer, $this>
     */
    public function trainer(): HasOne
    {
        return $this->hasOne(Trainer::class);
    }

    /**
     * Get the student profile linked to this user, if any.
     *
     * @return HasOne<Student, $this>
     */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Get the teacher profile linked to this user, if any.
     *
     * @return HasOne<Teacher, $this>
     */
    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }

    /**
     * Determine if the user holds an Institute Admin role across global or team scope.
     */
    public function isInstituteAdmin(): bool
    {
        if ($this->hasRole('institute-admin') || $this->hasRole('institute')) {
            return true;
        }

        return $this->hasNamedRole(['institute-admin', 'institute']);
    }

    /**
     * Determine if the user holds a Center management role across teams.
     */
    public function isCenterUser(): bool
    {
        return $this->hasNamedRole(['center', 'center-admin', 'center-manager']);
    }

    /**
     * Determine if the user holds a Trainer role across teams.
     */
    public function isTrainer(): bool
    {
        return $this->hasNamedRole(['trainer']);
    }

    /**
     * Resolve human-readable role labels assigned to this user across global and institute scopes.
     *
     * @return list<string>
     */
    public function assignedRoleLabels(): array
    {
        $roleNames = DB::table('model_has_roles')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_id', $this->id)
            ->where('model_has_roles.model_type', $this->getMorphClass())
            ->orderBy('roles.id')
            ->pluck('roles.name')
            ->map(static fn (mixed $name): string => Str::headline(is_scalar($name) ? (string) $name : ''))
            ->filter(static fn (string $label): bool => $label !== '')
            ->unique()
            ->all();

        return $roleNames !== [] ? array_values($roleNames) : ['User'];
    }

    /**
     * Resolve which dashboard partial key applies to this user within an institute portal.
     */
    public function resolveInstituteDashboardRole(): string
    {
        if ($this->isInstituteAdmin() || $this->isSuperAdminOrAdmin()) {
            return 'institute';
        }

        if ($this->isCenterUser()) {
            return 'center';
        }

        return 'trainer';
    }

    /**
     * Determine whether the user holds any of the given role names (case-insensitive across teams).
     *
     * @param  list<string>  $roleNames
     */
    public function hasAnyRoleName(array $roleNames): bool
    {
        $lowercase = array_values(array_unique(array_filter(array_map(
            static fn (string $name): string => strtolower(trim($name)),
            $roleNames
        ), static fn (string $name): bool => $name !== '')));

        if ($lowercase === []) {
            return false;
        }

        return $this->hasNamedRole($lowercase);
    }

    /**
     * Determine whether the user holds the named permission directly or via an assigned role across teams.
     */
    public function hasNamedPermission(string $permissionName): bool
    {
        $lowercasePermission = strtolower(trim($permissionName));
        if ($lowercasePermission === '') {
            return false;
        }

        if ($this->can($permissionName)) {
            return true;
        }

        $hasDirect = DB::table('model_has_permissions')
            ->join('permissions', 'permissions.id', '=', 'model_has_permissions.permission_id')
            ->where('model_has_permissions.model_id', $this->id)
            ->where('model_has_permissions.model_type', $this->getMorphClass())
            ->whereRaw('LOWER(permissions.name) = ?', [$lowercasePermission])
            ->exists();

        if ($hasDirect) {
            return true;
        }

        return DB::table('model_has_roles')
            ->join('role_has_permissions', 'role_has_permissions.role_id', '=', 'model_has_roles.role_id')
            ->join('permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
            ->where('model_has_roles.model_id', $this->id)
            ->where('model_has_roles.model_type', $this->getMorphClass())
            ->whereRaw('LOWER(permissions.name) = ?', [$lowercasePermission])
            ->exists();
    }

    /**
     * Check whether the user holds any of the given case-insensitive role names.
     *
     * @param  list<string>  $lowercaseNames
     */
    private function hasNamedRole(array $lowercaseNames): bool
    {
        return DB::table('model_has_roles')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_id', $this->id)
            ->where('model_has_roles.model_type', $this->getMorphClass())
            ->whereIn(DB::raw('LOWER(roles.name)'), $lowercaseNames)
            ->exists();
    }

    /**
     * Get the user's dashboard URL based on role or assigned institute.
     */
    public function dashboardUrl(): string
    {
        if ($this->isSuperAdminOrAdmin()) {
            return route('admin-dashboard');
        }

        $institute = $this->institute_id ? ($this->institute ?? Institute::find($this->institute_id)) : null;
        $subdomain = $institute?->subdomain;

        if ($this->isStudent() && ! $this->hasNamedRole(['institute-admin', 'institute'])) {
            if (! empty($subdomain)) {
                return route('institute-dashboard', ['institute' => $subdomain]);
            }

            return route('dashboard');
        }

        if ($this->hasRole('institute-admin')) {
            return route('institute-dashboard', ['institute' => $subdomain ?? 'default']);
        }

        if ($this->institute_id && $institute !== null) {
            return route('institute-dashboard', ['institute' => $subdomain ?? 'default']);
        }

        return route('dashboard');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }
}
