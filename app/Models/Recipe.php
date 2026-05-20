<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'ingredients',
        'instructions',
        'cooking_time',
        'difficulty',
        'cuisine_type',
        'image',
        'likes_count',
    ];

    protected $casts = [
        'ingredients' => 'array',
        'instructions' => 'array',
    ];

    // Auto-generate slug from title
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($recipe) {
            if (empty($recipe->slug)) {
                $recipe->slug = Str::slug($recipe->title) . '-' . Str::random(6);
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    // Computed: average rating
    public function getAverageRatingAttribute(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    // Computed: total reviews
    public function getReviewCountAttribute(): int
    {
        return $this->reviews()->count();
    }

    // Image URL helper
    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            // Already a full URL (seeded Unsplash images)
            if (str_starts_with($this->image, 'http')) {
                return $this->image;
            }
            // Uploaded file stored on disk
            return asset('storage/' . $this->image);
        }
        // Generic fallback (should rarely be used now)
        return 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&auto=format&fit=crop&q=80';
    }

    // Cooking time formatted
    public function getFormattedTimeAttribute(): string
    {
        $mins = $this->cooking_time;
        if ($mins < 60) return $mins . 'm';
        $h = intdiv($mins, 60);
        $m = $mins % 60;
        return $m > 0 ? "{$h}h {$m}m" : "{$h}h";
    }

    // Route model binding by slug
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
