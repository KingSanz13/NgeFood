<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'kategori',
        'gambar',
        'tersedia',
        'prep_time',
        'is_featured',
        'badge',
    ];

    protected $casts = [
        'tersedia' => 'boolean',
        'is_featured' => 'boolean',
        'prep_time' => 'integer',
    ];

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function getAverageRatingAttribute(): ?float
    {
        if (array_key_exists('reviews_avg_rating', $this->attributes)) {
            $avg = $this->attributes['reviews_avg_rating'];
            return $avg !== null ? round((float) $avg, 1) : null;
        }

        $avg = $this->reviews()->avg('rating');
        return $avg !== null ? round((float) $avg, 1) : null;
    }

    public function getReviewsTotalAttribute(): int
    {
        if (array_key_exists('reviews_count', $this->attributes)) {
            return (int) $this->attributes['reviews_count'];
        }

        return $this->reviews()->count();
    }

    public function getSoldTotalAttribute(): int
    {
        if (array_key_exists('order_details_sum_jumlah', $this->attributes)) {
            return (int) ($this->attributes['order_details_sum_jumlah'] ?? 0);
        }

        return (int) $this->orderDetails()->sum('jumlah');
    }
}
