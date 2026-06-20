<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $categories = [
            ['name' => 'كاميرات المراقبة', 'description' => 'كاميرات مراقبة احترافية وذكية', 'image' => '/images/cctv-camera.png'],
            ['name' => 'أجهزة اللابتوب', 'description' => 'أجهزة لابتوب بمواصفات عالية', 'image' => '/images/laptop.png'],
            ['name' => 'أجهزة DVR / NVR', 'description' => 'أجهزة تسجيل وحفظ الفيديو', 'image' => '/images/dvr.png'],
            ['name' => 'أنظمة الأمان', 'description' => 'أنظمة أمان ومراقبة متكاملة', 'image' => '/images/kit.png'],
            ['name' => 'خدمات الصيانة', 'description' => 'خدمات صيانة واحترافية', 'image' => '/images/laptop.png'],
            ['name' => 'الشبكات', 'description' => 'معدات شبكات واتصالات', 'image' => '/images/switch.png'],
            ['name' => 'الإكسسوارات', 'description' => 'إكسسوارات وملحقات متنوعة', 'image' => '/images/hdd.png'],
            ['name' => 'الكابلات والتمديد', 'description' => 'كابلات وتمديدات عالية الجودة', 'image' => '/images/cable.png'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                [
                    'slug' => Str::slug($category['name']),
                    'description' => $category['description'],
                    'image' => $category['image'],
                    'is_active' => true,
                ]
            );
        }
    }
}
