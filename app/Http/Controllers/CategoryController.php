<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function getCategories()
    {
        $categories = Category::where('is_active', true)->get();

        // خريطة الأيقونات
        $iconMap = [
            'كاميرات المراقبة' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>',

            'أجهزة اللابتوب' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M2 20h20"/></svg>',

            'أجهزة DVR / NVR' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="6" width="18" height="12" rx="2"/><circle cx="7" cy="12" r="1.5"/><path d="M12 10h6M12 14h6"/></svg>',

            'أنظمة الأمان' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 2L3 7v6c0 5 3.5 7.5 9 9 5.5-1.5 9-4 9-9V7l-9-5z"/></svg>',

            'خدمات الصيانة' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M14.7 6.3a4 4 0 00-5.4 5.4l-6 6 2.6 2.6 6-6a4 4 0 005.4-5.4l-2.5 2.5-1.7-.4-.4-1.7 2.5-2.5z"/></svg>',

            'شبكات و راوتر' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 17l6-6-6-6M12 19h8"/></svg>',

            'لوازم حاسوب' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>',

            'الكابلات والتمديد' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M9 3v18M15 3v18M3 9h18M3 15h18"/></svg>',

            'اجهزة بصمة دوام' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="4"/><path d="M4.5 18v-3a7.5 7.5 0 0115 0v3"/><path d="M8 18v-2a4 4 0 018 0v2"/><circle cx="12" cy="18" r="1.5"/></svg>',
            ];

        // إضافة الأيقونة لكل تصنيف
        foreach ($categories as $category) {
            $category->icon = $iconMap[$category->name] ?? '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>';
        }

        return response()->json($categories);
    }

    public function index()
    {
        return $this->getCategories();
    }


    
}
