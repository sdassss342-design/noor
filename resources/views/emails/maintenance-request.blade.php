<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"></head>
<body style="font-family: Tahoma, Arial, sans-serif;">
  <h2>طلب جديد — {{ $maintenanceRequest->reference_number }}</h2>
  <p><strong>نوع الطلب:</strong> {{ $maintenanceRequest->request_type === 'install' ? 'تركيب كاميرات' : 'صيانة' }}</p>

  @if($maintenanceRequest->request_type === 'install')
    <p><strong>عدد الكاميرات:</strong> {{ $maintenanceRequest->camera_count }}</p>
  @else
    <p><strong>تفاصيل المشكلة:</strong> {{ $maintenanceRequest->details }}</p>
  @endif

  <hr>
  <p><strong>الاسم:</strong> {{ $maintenanceRequest->name }}</p>
  <p><strong>الهاتف:</strong> {{ $maintenanceRequest->phone }}</p>
  <p><strong>البريد الإلكتروني:</strong> {{ $maintenanceRequest->email ?: '—' }}</p>
  <p><strong>المدينة:</strong> {{ $maintenanceRequest->city }}</p>
  <p><strong>العنوان:</strong> {{ $maintenanceRequest->address ?: '—' }}</p>
</body>
</html>