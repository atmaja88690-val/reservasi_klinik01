@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas klinik')

@section('content')

    {{-- Stats row --}}
    @php
        $totalAppointments = \App\Models\Appointment::count();
        $pendingCount      = \App\Models\Appointment::where('status', 'pending')->count();
        $todayCount        = \App\Models\Appointment::whereHas('slot', fn($q) => $q->whereDate('date', today()))->count();
        $doctorCount       = \App\Models\Doctor::count();
        $chatCount         = \App\Models\ChatSession::count();
    @endphp

    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-label">Total Appointment</div>
            <div class="stat-value">{{ $totalAppointments }}</div>
            <div class="stat-sub">Semua waktu</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Menunggu Konfirmasi</div>
            <div class="stat-value" style="color:#d97706;">{{ $pendingCount }}</div>
            <div class="stat-sub">Status pending</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Appointment Hari Ini</div>
            <div class="stat-value" style="color:#3b82f6;">{{ $todayCount }}</div>
            <div class="stat-sub">{{ today()->format('d M Y') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Dokter Terdaftar</div>
            <div class="stat-value" style="color:#10b981;">{{ $doctorCount }}</div>
            <div class="stat-sub">Aktif</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Sesi Chat</div>
            <div class="stat-value" style="color:#8b5cf6;">{{ $chatCount }}</div>
            <div class="stat-sub">Dari pasien</div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        {{-- Statistics --}}
        <div class="card">
            <div class="card-title">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M18 20V10M12 20V4M6 20v-6"/>
                </svg>
                Statistik Booking
            </div>
            @livewire('appointment-statistics')
        </div>

        {{-- Recent appointments --}}
        <div class="card">
            <div class="card-title">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
                Appointment Terbaru
            </div>
            @php
                $recent = \App\Models\Appointment::with(['patient','slot.doctor'])
                    ->orderByDesc('created_at')->limit(5)->get();
            @endphp
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Pasien</th><th>Dokter</th><th>Tanggal</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent as $a)
                        <tr>
                            <td>{{ $a->patient->name ?? '-' }}</td>
                            <td>{{ $a->slot->doctor->name ?? '-' }}</td>
                            <td>{{ $a->slot->date?->format('d/m/Y') ?? '-' }}</td>
                            <td><span class="badge badge-{{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center;color:#94a3b8;padding:20px;">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top:12px;">
                <a href="{{ route('admin.appointments') }}" class="btn btn-secondary btn-sm">Lihat semua →</a>
            </div>
        </div>
    </div>

@endsection
