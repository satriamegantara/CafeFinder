<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CafeGallery extends Model
{
    protected $fillable = [
        'cafe_id',
        'image',
        'caption',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function cafe(): BelongsTo
    {
        return $this->belongsTo(Cafe::class);
    }

    public function getImageUrlAttribute(): string
    {
        $path = $this->image;
        if (!$path) {
            return 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800';
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        return \Illuminate\Support\Facades\Storage::url($path);
    }
}
