<?php

namespace App\Models;

use Database\Factories\ChapterFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Chapter extends Model
{
    /** @use HasFactory<ChapterFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    public const TYPE_PDF = 'pdf';

    public const TYPE_VIDEO = 'video';

    /**
     * Supported chapter content formats.
     *
     * @var list<string>
     */
    public const ALLOWED_TYPES = [
        self::TYPE_PDF,
        self::TYPE_VIDEO,
    ];

    /**
     * Default model attribute values.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'type' => self::TYPE_VIDEO,
        'order' => 0,
        'is_preview' => false,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'module_id',
        'title',
        'type',
        'description',
        'thumbnail_image',
        'content_path',
        'video_url',
        'duration_minutes',
        'order',
        'is_preview',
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
     * Get the parent module that contains this chapter.
     *
     * @return BelongsTo<Module, $this>
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    /**
     * Determine whether this chapter delivers a PDF document.
     */
    public function isPdf(): bool
    {
        return $this->type === self::TYPE_PDF;
    }

    /**
     * Determine whether this chapter delivers a Video.
     */
    public function isVideo(): bool
    {
        return $this->type === self::TYPE_VIDEO;
    }

    /**
     * Resolve the accessible media source for this chapter (uploaded path or external video URL).
     */
    public function contentSource(): ?string
    {
        if (! empty($this->content_path)) {
            return $this->content_path;
        }

        if ($this->isVideo() && ! empty($this->video_url)) {
            return $this->video_url;
        }

        return null;
    }

    /**
     * Resolve the accessible thumbnail image path if one was uploaded.
     */
    public function thumbnailUrl(): ?string
    {
        if (! empty($this->thumbnail_image)) {
            return asset($this->thumbnail_image);
        }

        return null;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'order' => 'integer',
            'duration_minutes' => 'integer',
            'is_preview' => 'boolean',
        ];
    }
}
