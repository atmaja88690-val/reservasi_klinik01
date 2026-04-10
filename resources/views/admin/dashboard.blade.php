@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="row row-cols-1 row-cols-md-4 g-3 mb-4">
    <div class="col">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <h6 class="card-title">Total Appointment</h6>
                <h2 class="mb-0">{{ $totalAppointments }}</h2>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <h6 class="card-title">Appointment Hari Ini</h6>
                <h2 class="mb-0">{{ $todayAppointments }}</h2>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card bg-warning h-100">
            <div class="card-body">
                <h6 class="card-title">Total User</h6>
                <h2 class="mb-0">{{ $totalUsers }}</h2>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card bg-danger text-white h-100">
            <div class="card-body">
                <h6 class="card-title">Total Service</h6>
                <h2 class="mb-0">{{ $totalServices }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">5 Appointment Terbaru</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Pasien</th>
                    <th>Service</th>
                    <th>Tanggal</th>
                    <th>Time Slot</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentAppointments as $appt)
                <tr>
                    <td>{{ $appt->user_name }}</td>
                    <td>{{ $appt->service->name ?? '-' }}</td>
                    <td>{{ $appt->date }}</td>
                    <td>{{ $appt->time_slot }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">Belum ada appointment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
