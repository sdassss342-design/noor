<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"></head>
<body style="font-family: Tahoma, Arial, sans-serif; background: #f5f5f5; padding: 20px;">
  <div style="max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px;">
    
    <h2 style="color: #333; margin-bottom: 20px;">تم استلام طلبك بنجاح! 🎉</h2>
    
    <p style="color: #666; font-size: 16px; line-height: 1.6;">
      شكراً لك على الطلب. إليك تفاصيل طلبك:
    </p>

    <div style="background: #f9f9f9; padding: 15px; border-radius: 6px; margin: 20px 0; border-right: 4px solid #16a34a;">
      <p style="margin: 5px 0;"><strong>رقم الطلب:</strong> {{ $order->order_number }}</p>
      <p style="margin: 5px 0;"><strong>التاريخ:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
      <p style="margin: 5px 0;"><strong>الحالة:</strong> قيد المعالجة</p>
    </div>

    <h3 style="color: #333; margin-top: 25px; margin-bottom: 15px;">معلومات التوصيل:</h3>
    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
      <tr>
        <td style="padding: 8px; color: #666;"><strong>الاسم:</strong></td>
        <td style="padding: 8px; color: #333;">{{ $order->full_name }}</td>
      </tr>
      <tr style="background: #f9f9f9;">
        <td style="padding: 8px; color: #666;"><strong>الهاتف:</strong></td>
        <td style="padding: 8px; color: #333;">{{ $order->phone }}</td>
      </tr>
      <tr>
        <td style="padding: 8px; color: #666;"><strong>المدينة/المنطقة:</strong></td>
        <td style="padding: 8px; color: #333;">{{ $order->city }} - {{ $order->area }}</td>
      </tr>
      <tr style="background: #f9f9f9;">
        <td style="padding: 8px; color: #666;"><strong>العنوان:</strong></td>
        <td style="padding: 8px; color: #333;">{{ $order->address }}</td>
      </tr>
    </table>

    <h3 style="color: #333; margin-top: 25px; margin-bottom: 15px;">تفاصيل المنتجات:</h3>
    <table style="width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 20px;">
      <thead>
        <tr style="background: #f0f0f0; border-bottom: 2px solid #ddd;">
          <th style="padding: 10px; text-align: right; color: #333;">المنتج</th>
          <th style="padding: 10px; text-align: center; color: #333;">الكمية</th>
          <th style="padding: 10px; text-align: center; color: #333;">السعر</th>
          <th style="padding: 10px; text-align: center; color: #333;">الإجمالي</th>
        </tr>
      </thead>
      <tbody>
        @foreach($order->items as $item)
          <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 10px; color: #333;">{{ $item->name }}</td>
            <td style="padding: 10px; text-align: center; color: #666;">{{ $item->quantity }}</td>
            <td style="padding: 10px; text-align: center; color: #666;">${{ $item->price }}</td>
            <td style="padding: 10px; text-align: center; color: #333; font-weight: bold;">${{ $item->total }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <div style="background: #f9f9f9; padding: 15px; border-radius: 6px; text-align: right;">
      <p style="margin: 5px 0; color: #666;"><strong>المجموع الفرعي:</strong> ${{ $order->subtotal }}</p>
      <p style="margin: 5px 0; color: #666;"><strong>رسوم التوصيل:</strong> ${{ $order->shipping }}</p>
      <p style="margin: 10px 0; font-size: 18px; color: #333;"><strong>الإجمالي الكلي: ${{ $order->total }}</strong></p>
    </div>

    <p style="color: #666; font-size: 14px; margin-top: 20px; line-height: 1.6;">
      <strong>طريقة الدفع:</strong> الدفع عند الاستلام (COD)<br>
      سيتواصل معك فريقنا قريباً لتأكيد الطلب والموعد المناسب للتوصيل.
    </p>

    @if($order->notes)
      <div style="background: #fff3cd; padding: 12px; border-radius: 6px; margin-top: 15px; border-right: 4px solid #ffc107;">
        <p style="margin: 0; color: #856404; font-size: 14px;">
          <strong>ملاحظات:</strong> {{ $order->notes }}
        </p>
      </div>
    @endif

    <hr style="border: none; border-top: 1px solid #ddd; margin: 25px 0;">

    <p style="color: #999; font-size: 12px; text-align: center;">
      شكراً لتعاملك مع Ultra Lens. للتواصل: info@ultralens.com | 0798XXXXXXX
    </p>
  </div>
</body>
</html>