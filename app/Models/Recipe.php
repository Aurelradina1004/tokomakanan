<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'subtitle',
        'summary',
        'difficulty',
        'prep_time_minutes',
        'cook_time_minutes',
        'additional_time_minutes',
        'total_time_minutes',
        'servings',
        'calories_per_serving',
        'cover_image_path',
        'gallery_paths',
        'ingredients',
        'instructions',
        'tips',
        'is_published',
        'published_at',
        'average_rating',
        'reviews_count',
        'view_count',
    ];

    protected $casts = [
        'gallery_paths' => 'array',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'average_rating' => 'float',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<User, Recipe>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsToMany<Category, Recipe>
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)
            ->withTimestamps();
    }

    /**
     * @return BelongsToMany<User, Recipe>
     */
    public function savedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_recipes')
            ->withTimestamps();
    }

    /**
     * @return HasMany<Review>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * @return HasMany<Gallery>
     */
    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    /**
     * Scope to only published recipes ordered by latest publish date.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->withCount(['savedBy as saves_count'])
            ->orderByDesc('published_at');
    }

    /**
     * Scope recipes by difficulty level.
     */
    public function scopeDifficulty(Builder $query, ?string $difficulty): Builder
    {
        if (empty($difficulty)) {
            return $query;
        }

        return $query->where('difficulty', $difficulty);
    }

    /**
     * Full-text like search across title, summary, and ingredients.
     */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if (empty($keyword)) {
            return $query;
        }

        return $query->where(function (Builder $builder) use ($keyword) {
            $builder->where('title', 'like', "%{$keyword}%")
                ->orWhere('summary', 'like', "%{$keyword}%")
                ->orWhere('ingredients', 'like', "%{$keyword}%");
        });
    }
}
