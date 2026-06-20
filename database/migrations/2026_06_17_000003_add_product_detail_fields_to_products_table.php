<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('short_description')->nullable()->after('description');
            $table->unsignedInteger('stock')->default(0)->after('short_description');
            $table->boolean('is_available')->default(true)->after('stock');
            $table->string('availability_note')->nullable()->after('is_available');
            $table->decimal('discount_price', 10, 2)->nullable()->after('old_price');
            $table->dateTime('discount_start_at')->nullable()->after('discount_price');
            $table->dateTime('discount_end_at')->nullable()->after('discount_start_at');
            $table->string('image_2')->nullable()->after('image');
            $table->string('image_3')->nullable()->after('image_2');
            $table->string('image_4')->nullable()->after('image_3');
            $table->string('image_5')->nullable()->after('image_4');
            $table->decimal('weight', 10, 2)->nullable()->after('image_5');
            $table->decimal('length', 10, 2)->nullable()->after('weight');
            $table->decimal('width', 10, 2)->nullable()->after('length');
            $table->decimal('height', 10, 2)->nullable()->after('width');
            $table->string('brand')->nullable()->after('height');
            $table->boolean('allow_reviews')->default(true)->after('brand');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'short_description',
                'stock',
                'is_available',
                'availability_note',
                'discount_price',
                'discount_start_at',
                'discount_end_at',
                'image_2',
                'image_3',
                'image_4',
                'image_5',
                'weight',
                'length',
                'width',
                'height',
                'brand',
                'allow_reviews',
            ]);
        });
    }
};
