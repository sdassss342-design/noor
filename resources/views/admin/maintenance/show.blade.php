@extends('admin.layout')

@section('title', 'تفاصيل الطلب ' . $request->reference_number)

@section('content')
  <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
    <a href="{{ route('admin.maintenance.index') }}" class="btn btn-light btn-sm">&rarr; رجوع للطلبات</a>
    <form method="POST" action="{{ route('admin.maintenance.status', $request) }}" style="display:flex;gap:10px;align-items:center;">
      @csrf
      @method('PATCH')
      <select name="status" style="border:1.5px solid var(--border);border-radius:10px;padding:9px 14px;font-size:14px;">
        @foreach (\App\Models\MaintenanceRequest::STATUSES as $st)
          <option value="{{ $st }}" @selected($request->status === $st)>{{ $st }}</option>
        @endforeach
      </select>
      <button class="btn btn-sm" type="submit">تحديث الحالة</button>
    </form>
  </div>

  <div class="card">
    <div class="card-head">
      <h2>طلب {{ $request->request_type === 'camera_installation' ? 'تركيب' : 'صيانة' }} — {{ $request->reference_number }}</h2>
      @include('admin.partials.status', ['status' => $request->status])
    </div>
    <div class="card-body">
      <div class="detail-grid">
        <div class="row"><span class="k">المعرّف (ID)</span><span class="v">{{ $request->id }}</span></div>
        <div class="row"><span class="k">الرقم المرجعي</span><span class="v">{{ $request->reference_number }}</span></div>
        <div class="row"><span class="k">نوع الطلب</span><span class="v">{{ $request->request_type === 'camera_installation' ? 'تركيب كاميرات' : 'صيانة' }}</span></div>
        <div class="row"><span class="k">عدد الكاميرات</span><span class="v">{{ $request->camera_count ?? '—' }}</span></div>
        <div class="row"><span class="k">الاسم</span><span class="v">{{ $request->name }}</span></div>
        <div class="row"><span class="k">الهاتف</span><span class="v">{{ $request->phone }}</span></div>
        <div class="row"><span class="k">البريد الإلكتروني</span><span class="v">{{ $request->email ?? '—' }}</span></div>
        <div class="row"><span class="k">المدينة</span><span class="v">{{ $request->city ?? '—' }}</span></div>
        <div class="row"><span class="k">العنوان</span><span class="v">{{ $request->address ?? '—' }}</span></div>
        <div class="row"><span class="k">تاريخ الإنشاء</span><span class="v">{{ $request->created_at->format('Y-m-d H:i') }}</span></div>
        <div class="row"><span class="k">آخر تحديث</span><span class="v">{{ $request->updated_at->format('Y-m-d H:i') }}</span></div>
        <div class="row" style="grid-column:1/-1;"><span class="k">التفاصيل</span><span class="v">{{ $request->details ?? '—' }}</span></div>
      </div>
    </div>
  </div>
@endsection
