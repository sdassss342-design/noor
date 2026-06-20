@extends('admin.layout')

@section('title', $category->exists ? 'تعديل الصنف' : 'إضافة صنف')

@php
    $isEdit = $category->exists;
    $action = $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store');
@endphp

@section('content')
  <a href="{{ route('admin.categories.index') }}" class="btn btn-light btn-sm" style="margin-bottom:18px;">&rarr; رجوع للأصناف</a>

  <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="card">
      <div class="card-head"><h2>{{ $isEdit ? 'تعديل الصنف' : 'صنف جديد' }}</h2></div>
      <div class="card-body">
        <div class="form-grid">
          <div class="field">
            <label>اسم الصنف *</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required>
            @error('name') <div class="field-error">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label>الرابط (slug)</label>
            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" placeholder="يُنشأ تلقائياً إذا تُرك فارغاً">
          </div>
          <div class="field full">
            <label>الوصف</label>
            <textarea name="description">{{ old('description', $category->description) }}</textarea>
          </div>
          <div class="field">
            <label>الصورة</label>
            @if ($category->image)
              <img class="thumb" src="{{ $category->image }}" alt="" style="margin-bottom:8px;width:70px;height:70px;">
            @endif
            <input type="file" name="image" accept="image/*">
          </div>
          <div class="field" style="align-self:end;">
            <div class="checkbox-row">
              <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $category->exists ? $category->is_active : true))>
              <label for="is_active" style="margin:0">الصنف مفعّل</label>
            </div>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn">{{ $isEdit ? 'حفظ التعديلات' : 'إضافة الصنف' }}</button>
          <a href="{{ route('admin.categories.index') }}" class="btn btn-light">إلغاء</a>
        </div>
      </div>
    </div>
  </form>
@endsection
