<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(
            Product::select(
                'products.id',
                'products.category_id',
                'products.sku',
                'products.name',
                'products.tag',
                'products.badge',
                'products.brand',
                'products.image',
                'products.image_2',
                'products.image_3',
                'products.image_4',
                'products.image_5',
                'products.price',
                'products.old_price',
                'products.discount_price',
                'products.discount_start_at',
                'products.discount_end_at',
                'products.stock',
                'products.is_available',
                'products.availability_note',
                'products.short_description',
                'products.description',
                'products.weight',
                'products.length',
                'products.width',
                'products.height',
                'products.rating',
                'products.reviews',
                'products.allow_reviews',
                'products.features',
                'products.specs',
                'products.category as category_name'
            )
            ->where('products.is_active', true)
            ->orderBy('products.id')
            ->get()
        );
    }

    public function show(Product $product)
    {
        // تأكد المنتج نشط
        if (!$product->is_active) {
            return response()->json(['message' => 'المنتج غير موجود'], 404);
        }

        return response()->json([
            'id'                => $product->id,
            'category_id'       => $product->category_id,
            'sku'               => $product->sku,
            'name'              => $product->name,
            'tag'               => $product->tag,
            'badge'             => $product->badge,
            'brand'             => $product->brand,
            'image'             => $product->image,
            'image_2'           => $product->image_2,
            'image_3'           => $product->image_3,
            'image_4'           => $product->image_4,
            'image_5'           => $product->image_5,
            'price'             => $product->price,
            'old_price'         => $product->old_price,
            'discount_price'    => $product->discount_price,
            'stock'             => $product->stock,
            'is_available'      => $product->is_available,
            'availability_note' => $product->availability_note,
            'short_description' => $product->short_description,
            'description'       => $product->description,
            'rating'            => $product->rating,
            'reviews'           => $product->reviews,
            'allow_reviews'     => $product->allow_reviews,
            'features'          => $product->features,
            'specs'             => $product->specs,
            'category_name'     => $product->category ?? '',
        ]);
    }
}