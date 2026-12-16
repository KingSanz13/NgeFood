<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'code',
        'nama',
        'deskripsi',
        'type',
        'value',
        'min_order',
        'max_discount',
        'quota',
        'used_count',
        'is_active',
        'expires_at',
    ];

    protected $casts = [
        'value' => 'float',
        'min_order' => 'float',
        'max_discount' => 'float',
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function setCodeAttribute(?string $value): void
    {
        $this->attributes['code'] = strtoupper(trim((string) $value));
    }

    public function isValidFor(float $subtotal): array
    {
        if (! $this->is_active) {
            return [false, 'Voucher sedang tidak aktif.'];
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return [false, 'Voucher sudah kedaluwarsa.'];
        }

        if ($this->quota !== null && $this->used_count >= $this->quota) {
            return [false, 'Kuota voucher sudah habis.'];
        }

        if ($subtotal < (float) $this->min_order) {
            return [false, 'Minimal belanja untuk voucher ini Rp ' . number_format($this->min_order, 0, ',', '.') . '.'];
        }

        return [true, null];
    }

    public function calculateDiscount(float $subtotal): float
    {
        [$valid] = $this->isValidFor($subtotal);
        if (! $valid || $subtotal <= 0) {
            return 0.0;
        }

        if ($this->type === 'percent') {
            $discount = $subtotal * ((float) $this->value / 100);
            if ($this->max_discount !== null && (float) $this->max_discount > 0) {
                $discount = min($discount, (float) $this->max_discount);
            }
        } else {
            $discount = (float) $this->value;
        }

        return round(min($discount, $subtotal), 2);
    }

    public function getDiscountSummaryAttribute(): string
    {
        if ($this->type === 'percent') {
            $text = 'Diskon ' . rtrim(rtrim(number_format($this->value, 2, '.', ''), '0'), '.') . '%';
            if ($this->max_discount) {
                $text .= ' (maks Rp ' . number_format($this->max_discount, 0, ',', '.') . ')';
            }
            return $text;
        }

        return 'Potongan Rp ' . number_format($this->value, 0, ',', '.');
    }
}
