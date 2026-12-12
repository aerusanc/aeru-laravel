<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'type', 'badge', 'price', 'stock', 'description',
        'details', 'sizes', 'color', 'product_code', 'material', 'image', 'is_special', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'details'    => 'array',
            'sizes'      => 'array',
            'is_special' => 'boolean',
            'is_active'  => 'boolean',
            'price'      => 'integer',
            'stock'      => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** URL gambar: upload admin (storage) atau aset bawaan (public/assets). */
    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset('assets/product.png');
        }
        if (str_starts_with($this->image, 'products/')) {
            return asset('storage/' . $this->image);
        }
        return asset($this->image);
    }

    public function getAvailableSizesAttribute(): array
    {
        return $this->sizes ?: config('shop.sizes');
    }

    public function getInStockAttribute(): bool
    {
        return $this->stock > 0;
    }
}
