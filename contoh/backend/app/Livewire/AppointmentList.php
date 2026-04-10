<?php

namespace App\Livewire;

use App\Events\AppointmentStatusChanged;
use App\Models\Appointment;
use App\Models\Doctor;
use Livewire\Component;
use Livewire\WithPagination;

class AppointmentList extends Component
{
    use WithPagination;

    public string $filterStatus = '';
    public string $filterDoctorId = '';
    public string $filterDateFrom = '';
    public string $filterDateTo = '';

    protected $queryString = [
        'filterStatus'   => ['except' => ''],
        'filterDoctorId' => ['except' => ''],
        'filterDateFrom' => ['except' => ''],
        'filterDateTo'   => ['except' => ''],
    ];

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingFilterDoctorId(): void
    {
        $this->resetPage();
    }

    public function updatingFilterDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatingFilterDateTo(): void
    {
        $this->resetPage();
    }

    public function updateStatus(int $appointmentId, string $status): void
    {
        $allowed = ['pending', 'confirmed', 'cancelled', 'completed'];

        if (! in_array($status, $allowed)) {
            return;
        }

        $appointment = Appointment::findOrFail($appointmentId);

        // Release slot capacity when cancelling
        if ($status === 'cancelled' && $appointment->status !== 'cancelled') {
            $slot = $appointment->slot;
            if ($slot && $slot->booked_count > 0) {
                $slot->decrement('booked_count');
                $slot->update(['is_available' => true]);
            }
        }

        $appointment->update(['status' => $status]);

        event(new AppointmentStatusChanged($appointment->fresh()));

        session()->flash('message', "Appointment #{$appointmentId} updated to {$status}.");
    }

    public function render()
    {
        $query = Appointment::with(['slot.doctor', 'patient'])
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterDoctorId, fn ($q) => $q->whereHas('slot', fn ($sq) => $sq->where('doctor_id', $this->filterDoctorId)))
            ->when($this->filterDateFrom, fn ($q) => $q->whereHas('slot', fn ($sq) => $sq->whereDate('date', '>=', $this->filterDateFrom)))
            ->when($this->filterDateTo, fn ($q) => $q->whereHas('slot', fn ($sq) => $sq->whereDate('date', '<=', $this->filterDateTo)))
            ->orderByDesc('created_at');

        $appointments = $query->paginate(15);
        $doctors = Doctor::orderBy('name')->get();

        return view('livewire.appointment-list', compact('appointments', 'doctors'));
    }
}
