@extends('admin.layout')

@section('title', 'الطلبات')

@section('content')
  <div class="card">
    <div class="card-head">
      <h2>كل الطلبات ({{ $orders->total() }})</h2>
      <form method="GET" action="{{ route('admin.orders.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;">
        <input class="field-inline" type="text" name="q" value="{{ request('q') }}" placeholder="بحث برقم الطلب / الاسم / الهاتف"
               style="border:1.5px solid var(--border);border-radius:10px;padding:9px 14px;font-size:14px;min-width:220px;">
        <select name="status" style="border:1.5px solid var(--border);border-radius:10px;padding:9px 14px;font-size:14px;">
          <option value="">كل الحالات</option>
          @foreach (\App\Models\Order::STATUSES as $st)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
          @endforeach
        </select>
        <button class="btn btn-sm" type="submit">بحث</button>
      </form>
    </div>

    <div class="table-wrap">
      <table class="data responsive">
        <thead>
          <tr>
            <th>رقم الطلب</th>
            <th>الاسم</th>
            <th>الهاتف</th>
            <th>المدينة</th>
            <th>الإجمالي</th>
            <th>الدفع</th>
            <th>الحالة</th>
            <th>التاريخ</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($orders as $order)
            <tr onclick="window.location='{{ route('admin.orders.show', $order) }}'">
              <td data-label="رقم الطلب" class="cell-strong">{{ $order->order_number }}</td>
              <td data-label="الاسم">{{ $order->full_name }}</td>
              <td data-label="الهاتف">{{ $order->phone }}</td>
              <td data-label="المدينة">{{ $order->city ?? '—' }}</td>
              <td data-label="الإجمالي" class="cell-strong">JOD{{ number_format($order->total, 2) }}</td>
              <td data-label="الدفع">{{ $order->payment_method }}</td>
              <td data-label="الحالة">@include('admin.partials.status', ['status' => $order->status])</td>
              <td data-label="التاريخ">{{ $order->created_at->format('Y-m-d') }}</td>
            </tr>
          @empty
            <tr><td colspan="8"><div class="empty">لا توجد طلبات حتى الآن.</div></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

{{ $orders->links('vendor.pagination.custom') }}
@endsection
