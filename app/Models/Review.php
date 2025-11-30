<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'recipe_id',
        'user_id',
        'rating',
        'comment',
        'is_public',
        'is_pinned',
        'author_reply',
        'author_replied_at',
        'approved_at',
        'flagged_at',
        'moderation_status',
        'moderated_by_id',
        'moderation_notes',
        'hidden_at',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'is_pinned' => 'boolean',
        'author_replied_at' => 'datetime',
        'approved_at' => 'datetime',
        'flagged_at' => 'datetime',
        'hidden_at' => 'datetime',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    /**
     * @return BelongsTo<Recipe, Review>
     */
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }

    /**
     * @return BelongsTo<User, Review>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by_id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_public', true);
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
