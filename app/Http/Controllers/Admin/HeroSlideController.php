<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;

class HeroSlideController extends Controller
{
    public function index(Request $request)
    {
        $query = HeroSlide::query();

        if ($search = $request->input('q')) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%")
                  ->orWhere('product_name', 'like', "%{$search}%");
        }

        $slides = $query->orderBy('sort_order')->paginate(20)->withQueryString();

        return view('admin.hero.index', compact('slides'));
    }

    public function create()
    {
        $slide = new HeroSlide();
        return view('admin.hero.form', compact('slide'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data = $this->handleImage($request, $data);
        $data['is_active'] = $request->boolean('is_active');

        HeroSlide::create($data);

        return redirect()->route('admin.hero.index')->with('success', 'تم إضافة الشريحة بنجاح.');
    }

    public function edit(HeroSlide $slide)
    {
        return view('admin.hero.form', compact('slide'));
    }

    public function update(Request $request, HeroSlide $slide)
    {
        $data = $this->validateData($request);
        $data = $this->handleImage($request, $data, $slide);
        $data['is_active'] = $request->boolean('is_active');

        $slide->update($data);

        return redirect()->route('admin.hero.index')->with('success', 'تم تحديث الشريحة بنجاح.');
    }

    public function destroy(HeroSlide $slide)
    {
        $slide->delete();
        return back()->with('success', 'تم حذف الشريحة.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'title'              => ['required', 'string', 'max:255'],
            'subtitle'           => ['nullable', 'string', 'max:255'],
            'product_name'       => ['nullable', 'string', 'max:255'],
            'price'              => ['nullable', 'numeric', 'min:0'],
            'old_price'          => ['nullable', 'numeric', 'min:0'],
            'countdown_end_at'   => ['nullable', 'date'],
            'image'              => ['nullable', 'image', 'max:4096'],
            'sort_order'         => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function handleImage(Request $request, array $data, ?HeroSlide $slide = null): array
    {
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($slide && $slide->image) {
                $oldPath = public_path(str_replace('/storage/', 'storage/', $slide->image));
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $data['image'] = '/storage/' . $request->file('image')->store('hero', 'public');
        } else {
            unset($data['image']);
        }

        return $data;
    }
}
