@php
    $labels = [
        'pending'     => 'قيد الانتظار',
        'confirmed'   => 'مؤكد',
        'scheduled'   => 'مجدول',
        'shipped'     => 'تم الشحن',
        'in_progress' => 'قيد التنفيذ',
        'delivered'   => 'تم التسليم',
        'completed'   => 'مكتمل',
        'cancelled'   => 'ملغي',
    ];
@endphp
<span class="badge {{ $status }}">{{ $labels[$status] ?? $status }}</span>
