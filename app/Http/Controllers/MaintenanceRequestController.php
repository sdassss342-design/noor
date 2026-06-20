<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Mail\NewMaintenanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class MaintenanceRequestController extends Controller
{
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'request_type' => ['required', 'in:maintenance,camera_installation'],
                'camera_count' => ['nullable', 'string', 'max:20', 'required_if:request_type,camera_installation'],
                'details'      => ['nullable', 'string', 'max:2000', 'required_if:request_type,maintenance'],
                'name'         => ['required', 'string', 'max:255'],
                'phone'        => ['required', 'string', 'max:30'],
                'email'        => ['nullable', 'email', 'max:255'],
                'city'         => ['required', 'string', 'max:255'],
                'address'      => ['nullable', 'string', 'max:1000'],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error:', $e->errors());
            return response()->json([
                'message' => 'خطأ في البيانات المرسلة',
                'errors'  => $e->errors(),
            ], 422);
        }

        $reference = 'MR-' . now()->format('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $maintenanceRequest = MaintenanceRequest::create([
            'reference_number' => $reference,
            'request_type'     => $data['request_type'],
            'camera_count'     => $data['camera_count'] ?? null,
            'details'          => $data['details'] ?? null,
            'name'             => $data['name'],
            'phone'            => $data['phone'],
            'email'            => $data['email'] ?? null,
            'city'             => $data['city'],
            'address'          => $data['address'] ?? null,
            'status'           => 'pending',
        ]);

        try {
            Mail::to(env('MAINTENANCE_NOTIFY_EMAIL', 'info@ultralens.com'))
                ->send(new NewMaintenanceRequest($maintenanceRequest));
        } catch (\Throwable $e) {
            Log::error('فشل إرسال إيميل طلب الصيانة: ' . $e->getMessage());
        }

        return response()->json([
            'message'           => 'تم استلام طلبك بنجاح.',
            'reference_number'  => $maintenanceRequest->reference_number,
        ], 201);
    }
}
