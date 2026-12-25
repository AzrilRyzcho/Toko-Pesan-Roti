<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'user_id',
    'order_code',
    'total_amount',
    'shipping_fee',
    'shipping_address',
    'status',
    'payment_status',
    'payment_method',
    'payment_proof',
    'notes'
])]
class Order extends Model
{
    use HasFactory;

    protected $casts = [
        'total_amount' => 'decimal:2',
        'shipping_fee' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->withDefault(['name' => 'Akun dihapus']);
    }

    public function scopeSold($query)
    {
        return $query->where('payment_status', 'paid')->where('status', '!=', 'cancelled');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Sudah pernah unggah bukti = mungkin sudah transfer, jadi harus lewat toko
    public function getIsCancellableAttribute(): bool
    {
        return $this->status === 'pending' && $this->payment_status === 'unpaid' && !$this->payment_proof;
    }

    public function getIsPickupAttribute(): bool
    {
        return str_starts_with($this->shipping_address, 'Ambil di toko: ');
    }

    // Status helpers for views
    public function getProgressLabelAttribute(): string
    {
        return match (true) {
            $this->status === 'completed' => 'Selesai',
            $this->status === 'processing' => 'Sedang Diproses',
            $this->payment_status === 'waiting_verification' => 'Menunggu Verifikasi Pembayaran',
            $this->payment_status === 'unpaid' => 'Menunggu Pembayaran',
            default => 'Menunggu Diproses',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu',
            'processing' => 'Diproses',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => $this->status,
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'unpaid' => 'Belum Dibayar',
            'waiting_verification' => 'Menunggu Verifikasi',
            'paid' => 'Lunas',
            default => $this->payment_status,
        };
    }

    public function getStatusBadgeClassAttribute()
    {
        return match ($this->status) {
            'pending' => 'bg-warning text-dark',
            'processing' => 'bg-info text-dark',
            'completed' => 'bg-success text-white',
            'cancelled' => 'bg-danger text-white',
            default => 'bg-secondary text-white',
        };
    }

    public function getPaymentStatusBadgeClassAttribute()
    {
        return match ($this->payment_status) {
            'unpaid' => 'bg-danger text-white',
            'paid' => 'bg-success text-white',
            'waiting_verification' => 'bg-warning text-dark',
            default => 'bg-secondary text-white',
        };
    }
}
