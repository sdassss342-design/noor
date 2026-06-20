<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Mail\OrderConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'area' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'payment_method' => ['required', 'in:cod'],
            'shipping' => ['required', 'numeric', 'min:0'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'total' => ['required', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.sku' => ['nullable', 'string', 'max:100'],
            'items.*.cat' => ['nullable', 'string', 'max:100'],
            'items.*.img' => ['nullable', 'string', 'max:1000'],
        ]);

        $shipping = (float) $data['shipping'];
        $subtotal = (float) $data['subtotal'];
        $total = (float) $data['total'];

        if (round($subtotal + $shipping, 2) !== round($total, 2)) {
            return response()->json(['message' => 'Order totals do not match.'], 422);
        }

        $orderNumber = 'UL-' . now()->format('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $order = DB::transaction(function () use ($data, $orderNumber, $subtotal, $shipping, $total) {
            $order = Order::create([
                'order_number' => $orderNumber,
                'full_name' => $data['full_name'],
                'phone' => $data['phone'],
                'email' => $data['email'] ?? null,
                'city' => $data['city'],
                'area' => $data['area'],
                'address' => $data['address'],
                'notes' => $data['notes'] ?? null,
                'payment_method' => $data['payment_method'],
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $total,
                'status' => 'pending',
            ]);

            foreach ($data['items'] as $item) {
                $product = Product::where('sku', $item['sku'])->orWhere('name', $item['name'])->first();
                $order->items()->create([
                    'product_id' => $product?->id,
                    'sku' => $item['sku'] ?? $product?->sku,
                    'name' => $item['name'],
                    'price' => (float) $item['price'],
                    'quantity' => (int) $item['quantity'],
                    'total' => round($item['price'] * $item['quantity'], 2),
                ]);
            }

            return $order;
        });

        // ✅ أرسل الإيميل
        try {
            // للمستخدم
            if ($order->email) {
                Mail::to($order->email)
                    ->send(new OrderConfirmation($order));
            }
            
            // للـ Admin
            Mail::to(env('MAINTENANCE_NOTIFY_EMAIL', 'info@ultralens.com'))
                ->send(new OrderConfirmation($order));
                
            Log::info('تم إرسال إيميل تأكيد الطلب: ' . $order->order_number);
            
        } catch (\Throwable $e) {
            Log::error('فشل إرسال إيميل الطلب: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Order created successfully.',
            'order_number' => $order->order_number,
            'order_id' => $order->id,
        ], 201);
    }
    
}