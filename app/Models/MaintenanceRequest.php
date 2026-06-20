<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRequest extends Model
{
    use HasFactory;

        const STATUSES = [
        'pending' => 'في الانتظار',
        'accepted' => 'مقبول',
        'in_progress' => 'جاري العمل',
        'completed' => 'مكتمل',
        'rejected' => 'مرفوض',
    ];
    
    protected $fillable = [
        'reference_number', 'request_type', 'camera_count', 'details',
        'name', 'phone', 'email', 'city', 'address', 'status',
    ];
}