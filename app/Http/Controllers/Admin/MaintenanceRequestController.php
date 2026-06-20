<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaintenanceRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = MaintenanceRequest::query();

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($type = $request->input('type')) {
            $query->where('request_type', $type);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $requests = $query->latest()->paginate(20)->withQueryString();

        return view('admin.maintenance.index', compact('requests'));
    }

    public function show(MaintenanceRequest $maintenance)
    {
        return view('admin.maintenance.show', ['request' => $maintenance]);
    }

    public function updateStatus(Request $request, MaintenanceRequest $maintenance)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(MaintenanceRequest::STATUSES)],
        ]);

        $maintenance->update($data);

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح.');
    }
}
