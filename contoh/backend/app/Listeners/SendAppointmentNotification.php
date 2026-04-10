<?php

namespace App\Listeners;

use App\Events\AppointmentStatusChanged;
use App\Models\FailedNotification;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Throwable;

class SendAppointmentNotification implements ShouldQueue
{
    /**
     * Number of times the job may be attempted.
     */
    public int $tries = 3;

    public function __construct(private readonly NotificationService $notificationService)
    {
    }

    /**
     * Handle the event.
     * Creates a DB notification record and broadcasts via Reverb for realtime delivery.
     * If patient is offline, the queued job will deliver when they reconnect.
     * Requirements: 5.1, 5.2, 5.3
     */
    public function handle(AppointmentStatusChanged $event): void
    {
        $this->notificationService->createNotification($event->appointment);

        // Broadcast realtime notification via Reverb WebSocket
        $event->appointment->loadMissing(['slot.doctor']);
        broadcast(new \App\Events\AppointmentNotification($event->appointment));
    }

    /**
     * Handle a job failure — log to failed_notifications table.
     */
    public function failed(AppointmentStatusChanged $event, Throwable $exception): void
    {
        FailedNotification::create([
            'notification_id' => null,
            'recipient_id'    => $event->appointment->patient_id,
            'reason'          => $exception->getMessage(),
        ]);
    }
}
