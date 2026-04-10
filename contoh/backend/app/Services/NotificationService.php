<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Notification;

class NotificationService
{
    /**
     * Create a notification record for an appointment status change.
     */
    public function createNotification(Appointment $appointment): Notification
    {
        $appointment->loadMissing(['slot.doctor']);

        $doctor = $appointment->slot->doctor;
        $date   = $appointment->slot->date->format('d M Y');
        $status = $appointment->status;

        $message = "Your appointment with Dr. {$doctor->name} on {$date} has been {$status}.";
        $type    = "appointment_{$status}";

        return Notification::create([
            'recipient_id' => $appointment->patient_id,
            'message'      => $message,
            'type'         => $type,
            'is_read'      => false,
        ]);
    }
}
