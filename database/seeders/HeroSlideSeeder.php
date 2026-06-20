<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        HeroSlide::create([
            'title' => 'عروض الشهر|الخاصة',
            'subtitle' => 'أفضل أنظمة المراقبة بأسعار لا تُقاوم',
            'product_name' => 'كاميرا مراقبة Ultra Lens 4K بدقة عالية ورؤية ليلية',
            'price' => 120,
            'old_price' => 180,
            'image' => '/images/cctv-camera.png',
            'countdown_end_at' => now()->addDays(3),
            'sort_order' => 1,
            'is_active' => true,
        ]);

        HeroSlide::create([
            'title' => 'صيانة|اللابتوب',
            'subtitle' => 'خدمات صيانة احترافية وقطع غيار أصلية',
            'product_name' => 'صيانة شاملة للابتوب مع فحص مجاني وضمان على الخدمة',
            'price' => 25,
            'old_price' => 40,
            'image' => '/images/laptop.png',
            'countdown_end_at' => now()->addDays(3),
            'sort_order' => 2,
            'is_active' => true,
        ]);

        HeroSlide::create([
            'title' => 'أنظمة|DVR/NVR',
            'subtitle' => 'تسجيل ومراقبة على مدار الساعة',
            'product_name' => 'جهاز تسجيل NVR بـ 8 قنوات مع دعم التخزين السحابي',
            'price' => 95,
            'old_price' => 140,
            'image' => '/images/dvr.png',
            'countdown_end_at' => now()->addDays(3),
            'sort_order' => 3,
            'is_active' => true,
        ]);
    }
}
