<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'level',
        'action',
        'subject_type',
        'subject_id',
        'description',
        'context',
    ];

    protected $casts = [
        'context' => AsArrayObject::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @param Builder<SystemLog> $query
     */
    public function scopeLevel(Builder $query, ?string $level): Builder
    {
        return $level ? $query->where('level', $level) : $query;
    }

    /**
     * @param Builder<SystemLog> $query
     */
    public function scopeAction(Builder $query, ?string $action): Builder
    {
        return $action ? $query->where('action', $action) : $query;
    }

    /**
     * @param Builder<SystemLog> $query
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($search) {
            $query->where('description', 'like', "%{$search}%")
                ->orWhere('action', 'like', "%{$search}%");
        });
    }

    public static function record(array $attributes): self
    {
        return self::create($attributes);
    }
}
