<?php

namespace App\Models;

use App\Support\PublicMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'image',
        'is_featured',
        'is_available',
        'preparation_time',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_available' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getImageUrlAttribute(): string
    {
        return PublicMedia::url($this->image, 'images/placeholders/menu-item.svg');
    }

    public function relatedItems(int $limit = 4): Collection
    {
        $limit = max(1, $limit);

        $related = static::query()
            ->with('category')
            ->where('is_available', true)
            ->where('category_id', $this->category_id)
            ->whereKeyNot($this->id)
            ->latest()
            ->take($limit)
            ->get();

        if ($related->count() >= $limit) {
            return $related;
        }

        $excludedIds = $related->pluck('id')
            ->push($this->id)
            ->all();

        $fallback = static::query()
            ->with('category')
            ->where('is_available', true)
            ->whereNotIn('id', $excludedIds)
            ->orderByDesc('is_featured')
            ->latest()
            ->take($limit - $related->count())
            ->get();

        return $related->concat($fallback);
    }
}
