<?php

namespace App\Models;

use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    public const TYPE_SINGLE_MODULE = 'single_module';

    public const TYPE_MULTI_MODULE = 'multi_module';

    /**
     * Default model attribute values.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'course_type' => self::TYPE_MULTI_MODULE,
        'status' => 'draft',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'institute_id',
        'code',
        'course_type',
        'title',
        'slug',
        'excerpt',
        'description',
        'featured_image',
        'banner_image',
        'cover_image',
        'teacher_id',
        'author_type',
        'author_id',
        'author_name',
        'price',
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
     * Get the institute that owns this course.
     *
     * @return BelongsTo<Institute, $this>
     */
    public function institute(): BelongsTo
    {
        return $this->belongsTo(Institute::class);
    }

    /**
     * Get the teacher associated with this course.
     *
     * @return BelongsTo<Teacher, $this>
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the polymorphic author for this course.
     *
     * @return MorphTo<Model, $this>
     */
    public function author(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the ordered modules attached to this course.
     *
     * @return BelongsToMany<Module, $this>
     */
    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'course_modules')
            ->withPivot('order')
            ->withTimestamps()
            ->orderByPivot('order');
    }

    /**
     * Get the pivot records linking this course to its modules.
     *
     * @return HasMany<CourseModule, $this>
     */
    public function courseModules(): HasMany
    {
        return $this->hasMany(CourseModule::class)->orderBy('order');
    }

    /**
     * Determine whether this course contains a single standalone module.
     */
    public function isSingleModule(): bool
    {
        return $this->course_type === self::TYPE_SINGLE_MODULE;
    }

    /**
     * Get displayable author name for course.
     */
    public function getAuthorDisplayAttribute(): string
    {
        if (! empty($this->author_name)) {
            return $this->author_name;
        }

        if ($this->teacher_id && $this->relationLoaded('teacher') && $this->teacher) {
            return $this->teacher->user->name ?? 'Teacher';
        }

        if ($this->author_type === 'institute' && $this->relationLoaded('institute') && $this->institute) {
            return $this->institute->name;
        }

        $institute = $this->institute;

        return $institute !== null ? $institute->name : 'Institute';
    }
}
