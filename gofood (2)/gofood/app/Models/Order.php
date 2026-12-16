<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'subtotal',
        'voucher_code',
        'diskon',
        'total_harga',
        'status',
        'alamat',
        'catatan',
        'metode_pembayaran',
        'status_pembayaran',
        'bukti_pembayaran',
        'dibayar_at',
        'estimasi_menit',
    ];

    public const METODE_PEMBAYARAN = [
        'cod' => 'Bayar di Tempat (COD)',
        'transfer' => 'Transfer Bank',
    ];

    public const STATUS_PEMBAYARAN = [
        'belum_bayar' => 'Belum Dibayar',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'lunas' => 'Lunas',
        'ditolak' => 'Ditolak',
    ];

    protected $casts = [
        'dibayar_at' => 'datetime',
        'subtotal' => 'float',
        'diskon' => 'float',
        'total_harga' => 'float',
        'estimasi_menit' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getMetodeLabelAttribute(): string
    {
        return self::METODE_PEMBAYARAN[$this->metode_pembayaran] ?? ucfirst((string) $this->metode_pembayaran);
    }

    public function getPaymentLabelAttribute(): string
    {
        return self::STATUS_PEMBAYARAN[$this->status_pembayaran] ?? ucfirst((string) $this->status_pembayaran);
    }

    public function getPaymentClassAttribute(): string
    {
        return match ($this->status_pembayaran) {
            'belum_bayar' => 'bg-slate-100 text-slate-700 border border-slate-200',
            'menunggu_verifikasi' => 'bg-amber-50 text-amber-800 border border-amber-200',
            'lunas' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
            'ditolak' => 'bg-rose-50 text-rose-700 border border-rose-200',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    // Bukti transfer hanya boleh diunggah untuk pesanan transfer yang belum lunas dan tidak dibatalkan
    public function bisaUploadBukti(): bool
    {
        return $this->metode_pembayaran === 'transfer'
            && in_array($this->status_pembayaran, ['belum_bayar', 'ditolak'], true)
            && $this->status !== 'dibatalkan';
    }

    public function bisaDibatalkan(): bool
    {
        return in_array($this->status, ['pending', 'menunggu'], true)
            && $this->status_pembayaran !== 'lunas';
    }

    // Label status yang dipakai di semua tampilan ('pending' tampil sebagai 'Menunggu')
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending', 'menunggu' => 'Menunggu',
            default => ucfirst((string) $this->status),
        };
    }

    // Warna badge status
    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            'pending', 'menunggu' => 'bg-amber-50 text-amber-800 border border-amber-200',
            'diproses' => 'bg-denim-100 text-denim-800 border border-denim-200',
            'dikirim' => 'bg-sky-50 text-sky-700 border border-sky-200',
            'selesai' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
            'dibatalkan' => 'bg-rose-50 text-rose-700 border border-rose-200',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    public function getProgressStepAttribute(): int
    {
        return match ($this->status) {
            'pending', 'menunggu' => 1,
            'diproses' => 2,
            'dikirim' => 3,
            'selesai' => 4,
            default => 0,
        };
    }
}
