<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'sku',
        'name',
        'category',
        'tag',
        'badge',
        'image',
        'image_2',
        'image_3',
        'image_4',
        'image_5',
        'price',
        'old_price',
        'discount_price',
        'discount_start_at',
        'discount_end_at',
        'stock',
        'is_available',
        'availability_note',
        'short_description',
        'description',
        'weight',
        'length',
        'width',
        'height',
        'brand',
        'rating',
        'reviews',
        'allow_reviews',
        'features',
        'specs',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'discount_start_at' => 'datetime',
        'discount_end_at' => 'datetime',
        'stock' => 'integer',
        'is_available' => 'boolean',
        'rating' => 'integer',
        'reviews' => 'integer',
        'allow_reviews' => 'boolean',
        'features' => 'array',
        'specs' => 'array',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
