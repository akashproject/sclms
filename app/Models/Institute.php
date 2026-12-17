<?php

namespace App\Models;

use Database\Factories\InstituteFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;

class Institute extends Model
{
    /** @use HasFactory<InstituteFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'subdomain',
        'email',
        'phone',
        'logo',
        'is_active',
    ];

    public function getRouteKeyName(): string
    {
        return 'subdomain';
    }

    /**
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * @return HasMany<Center, $this>
     */
    public function centers(): HasMany
    {
        return $this->hasMany(Center::class);
    }

    /**
     * Get the trainers belonging to this institute.
     *
     * @return HasMany<Trainer, $this>
     */
    public function trainers(): HasMany
    {
        return $this->hasMany(Trainer::class);
    }

    /**
     * Get the courses offered by this institute.
     *
     * @return HasMany<Course, $this>
     */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    /**
     * Get the curriculum modules belonging to this institute.
     *
     * @return HasMany<Module, $this>
     */
    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    /**
     * Extract the tenant subdomain slug from the request host, ignoring www and root hosts.
     */
    public static function extractHostSubdomain(Request $request): ?string
    {
        $host = $request->getHost();
        $configuredDomain = config('app.domain');
        $appUrlHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        $baseDomain = is_string($configuredDomain) && $configuredDomain !== ''
            ? $configuredDomain
            : (is_string($appUrlHost) && $appUrlHost !== '' ? $appUrlHost : null);

        if ($baseDomain !== null) {
            if ($host === $baseDomain || $host === 'www.'.$baseDomain) {
                return null;
            }

            if (str_ends_with($host, '.'.$baseDomain)) {
                $subdomain = substr($host, 0, -strlen('.'.$baseDomain));
                if ($subdomain !== '' && $subdomain !== 'www') {
                    return $subdomain;
                }
            }
        }

        if (! filter_var($host, FILTER_VALIDATE_IP)) {
            $parts = explode('.', $host);
            if (count($parts) === 2 && end($parts) === 'localhost' && $parts[0] !== 'www') {
                return $parts[0];
            }
            if (count($parts) >= 3 && $parts[0] !== 'www') {
                return $parts[0];
            }
        }

        return null;
    }
}
