<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cafe extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'address',
        'city',
        'maps_url',
        'phone',
        'description',
        'average_rating',
        'review_count',
        'price_range',
        'vibe',
        'opening_hours',
        'is_24_hours',
        'opening_time',
        'closing_time',
        'image',
        'status',
    ];

    protected $casts = [
        'average_rating' => 'decimal:2',
        'is_24_hours' => 'boolean',
        'opening_time' => 'string',
        'closing_time' => 'string',
    ];

    /**
     * Get formatted opening hours display text.
     * Returns "24 Jam" if is_24_hours is true.
     * Otherwise returns "HH:MM - HH:MM".
     */
    public function getOpeningHoursDisplayAttribute(): string
    {
        if ($this->is_24_hours) {
            return '24 Jam';
        }

        if ($this->opening_time && $this->closing_time) {
            return substr($this->opening_time, 0, 5) . ' - ' . substr($this->closing_time, 0, 5);
        }

        return $this->opening_hours ?? 'Tidak diketahui';
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class)->ordered();
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(CafeGallery::class)->orderBy('sort_order')->orderBy('id');
    }

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function getVibeArrayAttribute(): array
    {
        return $this->vibe ? array_map('trim', explode(',', $this->vibe)) : [];
    }

    public function getFormattedPriceRangeAttribute(): string
    {
        return match ($this->price_range) {
            '$', '<Rp25.000' => 'Rp. 10rb - 25rb',
            '$$', 'Rp25.000-Rp50.000' => 'Rp. 25rb - 50rb',
            '$$$', 'Rp50.000-Rp100.000' => 'Rp. 50rb - 100rb',
            '$$$$', '>Rp100.000' => '> Rp. 100rb',
            default => $this->price_range ?? 'Rp. 25rb - 50rb',
        };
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

    public function getMapsEmbedUrlAttribute(): ?string
    {
        if (!$this->maps_url) {
            return null;
        }

        if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $this->maps_url, $m)) {
            return "https://www.google.com/maps?q={$m[1]},{$m[2]}&hl=id&z=16&output=embed";
        }

        if (preg_match('/[?&]q=([^&]+)/', $this->maps_url, $m)) {
            return 'https://www.google.com/maps?q=' . urlencode(urldecode($m[1])) . '&hl=id&z=16&output=embed';
        }

        if (preg_match('#/place/([^/?]+)#', $this->maps_url, $m)) {
            return 'https://www.google.com/maps?q=' . urlencode(urldecode($m[1])) . '&hl=id&z=16&output=embed';
        }

        return 'https://www.google.com/maps?q=' . urlencode($this->address . ', ' . $this->city) . '&hl=id&z=16&output=embed';
    }

    public function calculateRating(): void
    {
        // Ambil semua review approved dalam 1 query untuk efisiensi
        $reviews = $this->reviews()->where('status', 'approved')->get(['rating']);

        $count = $reviews->count();
        $avg = $count > 0 ? round((float) $reviews->avg('rating'), 2) : 0.00;

        // Hanya update jika ada perubahan nilai (optimasi DB)
        $currentAvg = (float) $this->average_rating;
        $needsUpdate = abs($currentAvg - $avg) >= 0.01 || (int) $this->review_count !== $count;

        if ($needsUpdate) {
            $this->average_rating = $avg;
            $this->review_count = $count;
            $this->save();
        }
    }
}