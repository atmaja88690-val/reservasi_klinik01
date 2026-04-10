<?php

namespace App\Livewire;

use App\Models\Appointment;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class AppointmentStatistics extends Component
{
    public function render()
    {
        $perDay = Appointment::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'desc')
            ->get();

        $perDoctor = Appointment::select(
                'doctors.name as doctor_name',
                DB::raw('COUNT(appointments.id) as total')
            )
            ->join('slots', 'appointments.slot_id', '=', 'slots.id')
            ->join('doctors', 'slots.doctor_id', '=', 'doctors.id')
            ->where('appointments.status', '!=', 'cancelled')
            ->groupBy('doctors.id', 'doctors.name')
            ->orderByDesc('total')
            ->get();

        return view('livewire.appointment-statistics', compact('perDay', 'perDoctor'));
    }
}
