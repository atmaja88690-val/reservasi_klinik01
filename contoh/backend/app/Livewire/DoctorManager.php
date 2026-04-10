<?php

namespace App\Livewire;

use App\Models\Doctor;
use Livewire\Component;
use Livewire\WithPagination;

class DoctorManager extends Component
{
    use WithPagination;

    public ?int $editingId = null;
    public string $name           = '';
    public string $specialization = '';
    public string $contact        = '';
    public bool $showForm         = false;

    protected $rules = [
        'name'           => 'required|string|max:255',
        'specialization' => 'required|string|max:255',
        'contact'        => 'required|string|max:255',
    ];

    public function openCreate(): void
    {
        $this->reset(['editingId', 'name', 'specialization', 'contact']);
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $doctor = Doctor::findOrFail($id);
        $this->editingId      = $id;
        $this->name           = $doctor->name;
        $this->specialization = $doctor->specialization;
        $this->contact        = $doctor->contact;
        $this->showForm       = true;
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editingId) {
            Doctor::findOrFail($this->editingId)->update([
                'name'           => $this->name,
                'specialization' => $this->specialization,
                'contact'        => $this->contact,
            ]);
            session()->flash('message', 'Dokter berhasil diperbarui.');
        } else {
            Doctor::create([
                'name'           => $this->name,
                'specialization' => $this->specialization,
                'contact'        => $this->contact,
            ]);
            session()->flash('message', 'Dokter berhasil ditambahkan.');
        }

        $this->reset(['editingId', 'name', 'specialization', 'contact', 'showForm']);
    }

    public function delete(int $id): void
    {
        $doctor = Doctor::findOrFail($id);

        $hasFuture = $doctor->appointments()
            ->whereHas('slot', fn ($q) => $q->whereDate('date', '>=', today()))
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($hasFuture) {
            session()->flash('error', 'Tidak dapat menghapus dokter yang memiliki appointment aktif.');
            return;
        }

        $doctor->delete();
        session()->flash('message', 'Dokter berhasil dihapus.');
    }

    public function cancel(): void
    {
        $this->reset(['editingId', 'name', 'specialization', 'contact', 'showForm']);
    }

    public function render()
    {
        return view('livewire.doctor-manager', [
            'doctors' => Doctor::orderBy('name')->paginate(15),
        ]);
    }
}
