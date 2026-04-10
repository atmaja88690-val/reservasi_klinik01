<?php

namespace App\Events;

use App\Models\Appointment;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AppointmentNotification implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public readonly Appointment $appointment)
    {
    }

    public function broadcastOn(): Channel
    {
        return new PrivateChannel("patient.{$this->appointment->patient_id}");
    }

    public function broadcastAs(): string
    {
        return 'appointment.notification';
    }

    public function broadcastWith(): array
    {
        $slot   = $this->appointment->slot;
        $doctor = $slot?->doctor;

        return [
            'appointment_id' => $this->appointment->id,
            'status'         => $this->appointment->status,
            'doctor_name'    => $doctor?->name,
            'slot_datetime'  => $slot ? $slot->date->toDateString() . ' ' . $slot->start_time : null,
        ];
    }
}
