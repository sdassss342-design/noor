@extends('admin.layout')

@section('title', 'تفاصيل الطلب ' . $order->order_number)

@section('content')
  <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-light btn-sm">&rarr; رجوع للطلبات</a>
    <form method="POST" action="{{ route('admin.orders.status', $order) }}" style="display:flex;gap:10px;align-items:center;">
      @csrf
      @method('PATCH')
      <select name="status" style="border:1.5px solid var(--border);border-radius:10px;padding:9px 14px;font-size:14px;">
        @foreach (\App\Models\Order::STATUSES as $st)
          <option value="{{ $st }}" @selected($order->status === $st)>{{ $st }}</option>
        @endforeach
      </select>
      <button class="btn btn-sm" type="submit">تحديث الحالة</button>
    </form>
  </div>

  <div class="card" style="margin-bottom:20px;">
    <div class="card-head">
      <h2>طلب رقم {{ $order->order_number }}</h2>
      @include('admin.partials.status', ['status' => $order->status])
    </div>
    <div class="card-body">
      <div class="detail-grid">
        <div class="row"><span class="k">المعرّف (ID)</span><span class="v">{{ $order->id }}</span></div>
        <div class="row"><span class="k">رقم الطلب</span><span class="v">{{ $order->order_number }}</span></div>
        <div class="row"><span class="k">الاسم الكامل</span><span class="v">{{ $order->full_name }}</span></div>
        <div class="row"><span class="k">الهاتف</span><span class="v">{{ $order->phone }}</span></div>
        <div class="row"><span class="k">البريد الإلكتروني</span><span class="v">{{ $order->email ?? '—' }}</span></div>
        <div class="row"><span class="k">المدينة</span><span class="v">{{ $order->city ?? '—' }}</span></div>
        <div class="row"><span class="k">المنطقة</span><span class="v">{{ $order->area ?? '—' }}</span></div>
        <div class="row"><span class="k">طريقة الدفع</span><span class="v">{{ $order->payment_method }}</span></div>
        <div class="row"><span class="k">العنوان</span><span class="v">{{ $order->address ?? '—' }}</span></div>
        <div class="row"><span class="k">ملاحظات</span><span class="v">{{ $order->notes ?? '—' }}</span></div>
        <div class="row"><span class="k">المجموع الفرعي</span><span class="v">JOD{{ number_format($order->subtotal, 2) }}</span></div>
        <div class="row"><span class="k">الشحن</span><span class="v">JOD{{ number_format($order->shipping, 2) }}</span></div>
        <div class="row"><span class="k">الإجمالي</span><span class="v" style="color:var(--red);font-weight:900;">JOD{{ number_format($order->total, 2) }}</span></div>
        <div class="row"><span class="k">تاريخ الإنشاء</span><span class="v">{{ $order->created_at->format('Y-m-d H:i') }}</span></div>
        <div class="row"><span class="k">آخر تحديث</span><span class="v">{{ $order->updated_at->format('Y-m-d H:i') }}</span></div>
      </div>
    </div>
  </div>

  @if (!empty($order->items))
    <div class="card">
      <div class="card-head"><h2>عناصر الطلب</h2></div>
      <div class="table-wrap">
        <table class="data responsive">
          <thead>
            <tr><th>المنتج</th><th>السعر</th><th>الكمية</th><th>المجموع</th></tr>
          </thead>
          <tbody>
            @foreach ($order->items as $item)
              <tr style="cursor:default;">
                <td data-label="المنتج" class="cell-strong">{{ $item['name'] ?? '—' }}</td>
                <td data-label="السعر">JOD{{ number_format($item['price'] ?? 0, 2) }}</td>
                <td data-label="الكمية">{{ $item['qty'] ?? $item['quantity'] ?? 1 }}</td>
                <td data-label="المجموع">JOD{{ number_format(($item['price'] ?? 0) * ($item['qty'] ?? $item['quantity'] ?? 1), 2) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif
@endsection
