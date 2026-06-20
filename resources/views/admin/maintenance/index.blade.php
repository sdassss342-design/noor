@extends('admin.layout')

@section('title', 'طلبات الصيانة والتركيب')

@section('content')
  <div class="card">
    <div class="card-head">
      <h2>كل الطلبات ({{ $requests->total() }})</h2>
      <form method="GET" action="{{ route('admin.maintenance.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="بحث بالرقم المرجعي / الاسم / الهاتف"
               style="border:1.5px solid var(--border);border-radius:10px;padding:9px 14px;font-size:14px;min-width:220px;">
        <select name="type" style="border:1.5px solid var(--border);border-radius:10px;padding:9px 14px;font-size:14px;">
          <option value="">كل الأنواع</option>
          <option value="maintenance" @selected(request('type')==='maintenance')>صيانة</option>
          <option value="camera_installation" @selected(request('type')==='camera_installation')>تركيب</option>
        </select>
        <button class="btn btn-sm" type="submit">بحث</button>
      </form>
    </div>

    <div class="table-wrap">
      <table class="data responsive">
        <thead>
          <tr>
            <th>الرقم المرجعي</th>
            <th>النوع</th>
            <th>عدد الكاميرات</th>
            <th>الاسم</th>
            <th>الهاتف</th>
            <th>المدينة</th>
            <th>الحالة</th>
            <th>التاريخ</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($requests as $req)
            <tr onclick="window.location='{{ route('admin.maintenance.show', $req) }}'">
              <td data-label="الرقم المرجعي" class="cell-strong">{{ $req->reference_number }}</td>
              <td data-label="النوع">{{ $req->request_type === 'camera_installation' ? 'تركيب' : 'صيانة' }}</td>
              <td data-label="عدد الكاميرات">{{ $req->camera_count ?? '—' }}</td>
              <td data-label="الاسم">{{ $req->name }}</td>
              <td data-label="الهاتف">{{ $req->phone }}</td>
              <td data-label="المدينة">{{ $req->city ?? '—' }}</td>
              <td data-label="الحالة">@include('admin.partials.status', ['status' => $req->status])</td>
              <td data-label="التاريخ">{{ $req->created_at->format('Y-m-d') }}</td>
            </tr>
          @empty
            <tr><td colspan="8"><div class="empty">لا توجد طلبات صيانة أو تركيب حتى الآن.</div></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

{{ $requests->links('vendor.pagination.custom') }}
@endsection
