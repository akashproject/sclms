<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'institute_id',
        'code',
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

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function institute(): BelongsTo
    {
        return $this->belongsTo(Institute::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function author(): MorphTo
    {
        return $this->morphTo();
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

        return $this->institute?->name ?? 'Institute';
    }
}
