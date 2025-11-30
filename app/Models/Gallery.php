<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'recipe_id',
        'title',
        'slug',
        'description',
        'image_path',
        'tags',
        'is_public',
        'published_at',
        'approved_at',
        'flagged_at',
        'moderation_status',
        'moderated_by_id',
        'moderation_notes',
        'featured_at',
    ];

    protected $casts = [
        'tags' => 'array',
        'is_public' => 'boolean',
        'published_at' => 'datetime',
        'approved_at' => 'datetime',
        'flagged_at' => 'datetime',
        'featured_at' => 'datetime',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by_id');
    }

    public function scopePublic(Builder $query): Builder
    {
        return $query->where('is_public', true)
            ->whereNotNull('published_at');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('moderation_status', self::STATUS_PENDING);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('moderation_status', self::STATUS_APPROVED);
    }
}
