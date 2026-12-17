<?php

namespace App\Models;

use Database\Factories\ModuleFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Module extends Model
{
    /** @use HasFactory<ModuleFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    /**
     * Default model attribute values.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'active',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'institute_id',
        'code',
        'title',
        'slug',
        'description',
        'status',
        'standalone_course_id',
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
     * Get the institute that owns this module.
     *
     * @return BelongsTo<Institute, $this>
     */
    public function institute(): BelongsTo
    {
        return $this->belongsTo(Institute::class);
    }

    /**
     * Get the courses that include this module.
     *
     * @return BelongsToMany<Course, $this>
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_modules')
            ->withPivot('order')
            ->withTimestamps();
    }

    /**
     * Get the standalone course generated from this single module, if any.
     *
     * @return BelongsTo<Course, $this>
     */
    public function standaloneCourse(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'standalone_course_id');
    }

    /**
     * Get the ordered chapters belonging to this module.
     *
     * @return HasMany<Chapter, $this>
     */
    public function chapters(): HasMany
    {
        return $this->hasMany(Chapter::class)->orderBy('order');
    }

    /**
     * Determine whether this module is published as its own standalone course.
     */
    public function isStandaloneCourse(): bool
    {
        return $this->standalone_course_id !== null;
    }

    /**
     * Scope query to active modules.
     *
     * @param  Builder<Module>  $query
     * @return Builder<Module>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope query to modules belonging to a specific institute.
     *
     * @param  Builder<Module>  $query
     * @return Builder<Module>
     */
    public function scopeForInstitute(Builder $query, int $instituteId): Builder
    {
        return $query->where('institute_id', $instituteId);
    }
}
