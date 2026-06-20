@extends('admin.layout')

@section('title', 'عروض الهيدر (السلايدر)')

@section('content')
  <div class="card">
    <div class="card-head">
      <h2>شرائح الهيدر ({{ $slides->count() }})</h2>
      <a href="{{ route('admin.hero.create') }}" class="btn btn-sm">+ إضافة عرض</a>
    </div>

    <div class="table-wrap">
      <table class="data responsive">
        <thead>
          <tr>
            <th>الصورة</th>
            <th>العنوان</th>
            <th>المنتج</th>
            <th>السعر</th>
            <th>ينتهي العد التنازلي</th>
            <th>الترتيب</th>
            <th>الحالة</th>
            <th>إجراءات</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($slides as $slide)
            <tr style="cursor:default;">
              <td data-label="الصورة">
                <img class="thumb" src="{{ $slide->image ?: 'https://via.placeholder.com/60?text=—' }}" alt="{{ $slide->title }}">
              </td>
              <td data-label="العنوان" class="cell-strong">{{ $slide->title }}</td>
              <td data-label="المنتج">{{ $slide->product_name ?? '—' }}</td>
              <td data-label="السعر">
                @if ($slide->price)
                  ${{ number_format($slide->price, 2) }}
                  @if ($slide->old_price) <span style="color:var(--gray);text-decoration:line-through;">${{ number_format($slide->old_price, 2) }}</span> @endif
                @else — @endif
              </td>
              <td data-label="ينتهي العد التنازلي">{{ optional($slide->countdown_end_at)->format('Y-m-d H:i') ?? '—' }}</td>
              <td data-label="الترتيب">{{ $slide->sort_order }}</td>
              <td data-label="الحالة">
                <span class="badge {{ $slide->is_active ? 'on' : 'off' }}">{{ $slide->is_active ? 'ظاهر' : 'مخفي' }}</span>
              </td>
              <td data-label="إجراءات">
                <div style="display:flex;gap:8px;">
                  <a href="{{ route('admin.hero.edit', $slide) }}" class="btn btn-light btn-sm">تعديل</a>
                  <form method="POST" action="{{ route('admin.hero.destroy', $slide) }}" onsubmit="return confirm('حذف هذا العرض؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="8"><div class="empty">لا توجد عروض. اضغط «إضافة عرض» لإضافة شريحة للسلايدر.</div></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
