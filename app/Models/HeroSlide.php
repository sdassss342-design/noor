<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = [
        'title', 'subtitle', 'image', 'product_name',
        'price', 'old_price', 'countdown_end_at', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active'        => 'boolean',
        'countdown_end_at' => 'datetime',
        'price'            => 'decimal:2',
        'old_price'        => 'decimal:2',
    ];
}
