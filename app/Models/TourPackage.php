<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'title',
    'slug',
    'category',
    'duration_days',
    'price',
    'location',
    'summary',
    'description',
    'highlights',
    'cover_image',
    'gallery_images',
    'is_featured',
    'is_published',
    'published_at',
    'user_id',
])]
class TourPackage extends Model
{
    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'gallery_images' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'price' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
