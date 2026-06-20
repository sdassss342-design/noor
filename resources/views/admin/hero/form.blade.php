@extends('admin.layout')

@section('title', $slide->exists ? 'تعديل العرض' : 'إضافة عرض')

@php
    $isEdit = $slide->exists;
    $action = $isEdit ? route('admin.hero.update', $slide) : route('admin.hero.store');
@endphp

@section('content')
  <a href="{{ route('admin.hero.index') }}" class="btn btn-light btn-sm" style="margin-bottom:18px;">&rarr; رجوع للعروض</a>

  <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="card">
      <div class="card-head"><h2>{{ $isEdit ? 'تعديل العرض' : 'عرض جديد للسلايدر' }}</h2></div>
      <div class="card-body">
        <div class="form-grid">
          <div class="field full">
            <label>العنوان * (يدعم سطرين بفاصل |)</label>
            <input type="text" name="title" value="{{ old('title', $slide->title) }}" required placeholder="عروض الشهر|الخاصة">
            @error('title') <div class="field-error">{{ $message }}</div> @enderror
            <div class="hint">استخدم الرمز | للفصل بين سطري العنوان.</div>
          </div>
          <div class="field full">
            <label>الوصف الفرعي</label>
            <input type="text" name="subtitle" value="{{ old('subtitle', $slide->subtitle) }}" placeholder="أفضل أنظمة المراقبة بأسعار لا تُقاوم">
          </div>
          <div class="field">
            <label>اسم المنتج المعروض</label>
            <input type="text" name="product_name" value="{{ old('product_name', $slide->product_name) }}">
          </div>
          <div class="field">
            <label>نهاية العد التنازلي</label>
            <input type="datetime-local" name="countdown_end_at" value="{{ old('countdown_end_at', optional($slide->countdown_end_at)->format('Y-m-d\TH:i')) }}">
          </div>
          <div class="field">
            <label>السعر الحالي</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $slide->price) }}">
          </div>
          <div class="field">
            <label>السعر القديم</label>
            <input type="number" step="0.01" name="old_price" value="{{ old('old_price', $slide->old_price) }}">
          </div>
          <div class="field">
            <label>صورة العرض</label>
            @if ($slide->image)
              <img class="thumb" src="{{ $slide->image }}" alt="" style="margin-bottom:8px;width:70px;height:70px;">
            @endif
            <input type="file" name="image" accept="image/*">
          </div>
          <div class="field">
            <label>ترتيب العرض</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $slide->sort_order ?? 0) }}">
          </div>
          <div class="field" style="align-self:end;">
            <div class="checkbox-row">
              <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $slide->exists ? $slide->is_active : true))>
              <label for="is_active" style="margin:0">العرض ظاهر بالسلايدر</label>
            </div>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn">{{ $isEdit ? 'حفظ التعديلات' : 'إضافة العرض' }}</button>
          <a href="{{ route('admin.hero.index') }}" class="btn btn-light">إلغاء</a>
        </div>
      </div>
    </div>
  </form>
@endsection
