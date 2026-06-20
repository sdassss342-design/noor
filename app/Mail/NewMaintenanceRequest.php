<?php

namespace App\Mail;

use App\Models\MaintenanceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewMaintenanceRequest extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public MaintenanceRequest $maintenanceRequest) {}

    public function build()
    {
        $typeLabel = $this->maintenanceRequest->request_type === 'camera_installation' ? 'تركيب كاميرات' : 'صيانة';

        return $this->subject("طلب جديد ({$typeLabel}) - {$this->maintenanceRequest->reference_number}")
            ->view('emails.maintenance-request');
    }
}
