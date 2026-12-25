<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['category_id', 'name', 'slug', 'description', 'allergens', 'price', 'stock', 'image', 'is_available'])]
class Product extends Model
{
    use HasFactory;

    // Stok sampai angka ini dianggap menipis, di semua halaman admin
    public const LOW_STOCK = 10;

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
        'stock' => 'integer'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function canBeReviewedBy(User $user): bool
    {
        return $this->orderItems()
            ->whereHas('order', fn ($q) => $q->where('user_id', $user->id)->where('status', 'completed'))
            ->exists();
    }
}
