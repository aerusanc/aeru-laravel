<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public const TYPES = [
        'news'  => 'Berita Terbaru',
        'event' => 'Acara Mendatang',
        'promo' => 'Promosi',
    ];

    protected $fillable = ['title', 'slug', 'type', 'excerpt', 'body', 'image', 'published_at'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getImageUrlAttribute(): string
    {
        return asset($this->image ?: 'assets/card1.jpg');
    }
}
