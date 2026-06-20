@extends('admin.layout')

@section('title', 'الأصناف')

@section('content')
  <div class="card">
    <div class="card-head">
      <h2>كل الأصناف ({{ $categories->total() }})</h2>
      <a href="{{ route('admin.categories.create') }}" class="btn btn-sm">+ إضافة صنف</a>
    </div>

    <div class="table-wrap">
      <table class="data responsive">
        <thead>
          <tr>
            <th>الصورة</th>
            <th>الاسم</th>
            <th>الرابط (slug)</th>
            <th>عدد المنتجات</th>
            <th>الحالة</th>
            <th>إجراءات</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($categories as $category)
            <tr style="cursor:default;">
              <td data-label="الصورة">
                <img class="thumb" src="{{ $category->image ?: 'https://via.placeholder.com/60?text=—' }}" alt="{{ $category->name }}">
              </td>
              <td data-label="الاسم" class="cell-strong">{{ $category->name }}</td>
              <td data-label="الرابط">{{ $category->slug }}</td>
              <td data-label="عدد المنتجات">{{ $category->products_count }}</td>
              <td data-label="الحالة">
                <span class="badge {{ $category->is_active ? 'on' : 'off' }}">{{ $category->is_active ? 'مفعّل' : 'مخفي' }}</span>
              </td>
              <td data-label="إجراءات">
                <div style="display:flex;gap:8px;">
                  <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-light btn-sm">تعديل</a>
                  <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('حذف هذا الصنف؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6"><div class="empty">لا توجد أصناف بعد.</div></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

{{ $categories->links('vendor.pagination.custom') }}
@endsection
