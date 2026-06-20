@extends('admin.layout')

@section('title', 'المنتجات')

@section('content')
  <div class="card">
    <div class="card-head">
      <h2>كل المنتجات ({{ $products->total() }})</h2>
      <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
        <form method="GET" action="{{ route('admin.products.index') }}">
          <input type="text" name="q" value="{{ request('q') }}" placeholder="بحث بالاسم / SKU"
                 style="border:1.5px solid var(--border);border-radius:10px;padding:9px 14px;font-size:14px;min-width:200px;">
        </form>
        <a href="{{ route('admin.products.create') }}" class="btn btn-sm">+ إضافة منتج</a>
      </div>
    </div>

    <div class="table-wrap">
      <table class="data responsive">
        <thead>
          <tr>
            <th>الصورة</th>
            <th>الاسم</th>
            <th>SKU</th>
            <th>الصنف</th>
            <th>السعر</th>
            <th>المخزون</th>
            <th>الحالة</th>
            <th>إجراءات</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($products as $product)
            <tr style="cursor:default;">
              <td data-label="الصورة">
                <img class="thumb" src="{{ $product->image ?: 'https://via.placeholder.com/60?text=—' }}" alt="{{ $product->name }}">
              </td>
              <td data-label="الاسم" class="cell-strong">{{ $product->name }}</td>
              <td data-label="SKU">{{ $product->sku ?? '—' }}</td>
              <td data-label="الصنف">{{ $product->category ?? optional($product->categoryRelation)->name ?? '—' }}</td>
              <td data-label="السعر" class="cell-strong">${{ number_format($product->price, 2) }}</td>
              <td data-label="المخزون">{{ $product->stock }}</td>
              <td data-label="الحالة">
                <span class="badge {{ $product->is_active ? 'on' : 'off' }}">{{ $product->is_active ? 'مفعّل' : 'مخفي' }}</span>
              </td>
              <td data-label="إجراءات">
                <div style="display:flex;gap:8px;">
                  <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-light btn-sm">تعديل</a>
                  <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="8"><div class="empty">لا توجد منتجات. اضغط «إضافة منتج» للبدء.</div></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

{{ $products->links('vendor.pagination.custom') }}

@endsection