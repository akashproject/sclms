<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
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
     * Determine if the user is a super-admin or admin.
     */
    public function isSuperAdminOrAdmin(): bool
    {
        if (method_exists($this, 'hasRole')) {
            if ($this->hasRole('super-admin') || $this->hasRole('superadmin') || $this->hasRole('admin')) {
                return true;
            }
        }

        return DB::table('model_has_roles')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_id', $this->id)
            ->whereIn('roles.name', ['super-admin', 'superadmin', 'admin'])
            ->exists();
    }

    /**
     * Get the user's dashboard URL based on role or assigned institute.
     */
    public function dashboardUrl(): string
    {
        if (method_exists($this, 'hasRole')) {
            if ($this->isSuperAdminOrAdmin()) {
                return route('admin-dashboard');
            }

            if ($this->hasRole('institute-admin')) {
                $subdomain = $this->institute->subdomain ?? 'default';

                return route('institute-dashboard', ['institute' => $subdomain]);
            }
        }

        if ($this->institute_id && $this->institute) {
            return route('institute-dashboard', ['institute' => $this->institute->subdomain]);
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
