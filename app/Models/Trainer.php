<?php

namespace App\Models;

use Database\Factories\TrainerFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trainer extends Model
{
    /** @use HasFactory<TrainerFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    /**
     * Default model attribute values.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'active',
        'login_enabled' => false,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'institute_id',
        'center_id',
        'user_id',
        'login_enabled',
        'code',
        'name',
        'slug',
        'email',
        'mobile',
        'designation',
        'specialization',
        'qualification',
        'experience',
        'bio',
        'photo',
        'address',
        'state',
        'city',
        'pincode',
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
     * Get the institute that owns this trainer.
     *
     * @return BelongsTo<Institute, $this>
     */
    public function institute(): BelongsTo
    {
        return $this->belongsTo(Institute::class);
    }

    /**
     * Get the center assigned to this trainer inside the institute.
     *
     * @return BelongsTo<Center, $this>
     */
    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class);
    }

    /**
     * Get the optional user account linked to this trainer.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope query to only active trainers.
     *
     * @param  Builder<Trainer>  $query
     * @return Builder<Trainer>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope query to trainers belonging to a specific institute.
     *
     * @param  Builder<Trainer>  $query
     * @return Builder<Trainer>
     */
    public function scopeForInstitute(Builder $query, int $instituteId): Builder
    {
        return $query->where('institute_id', $instituteId);
    }

    /**
     * Scope query to trainers belonging to a specific center.
     *
     * @param  Builder<Trainer>  $query
     * @return Builder<Trainer>
     */
    public function scopeForCenter(Builder $query, int $centerId): Builder
    {
        return $query->where('center_id', $centerId);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'login_enabled' => 'boolean',
        ];
    }
}
