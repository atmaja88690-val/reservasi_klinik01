<div>
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    {{-- Filters --}}
    <div class="form-row" style="margin-bottom:16px;">
        <div class="form-group">
            <label>Status</label>
            <select wire:model.live="filterStatus" class="form-control">
                <option value="">Semua Status</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="cancelled">Cancelled</option>
                <option value="completed">Completed</option>
            </select>
        </div>
        <div class="form-group">
            <label>Dokter</label>
            <select wire:model.live="filterDoctorId" class="form-control">
                <option value="">Semua Dokter</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Dari Tanggal</label>
            <input type="date" wire:model.live="filterDateFrom" class="form-control">
        </div>
        <div class="form-group">
            <label>Sampai Tanggal</label>
            <input type="date" wire:model.live="filterDateTo" class="form-control">
        </div>
    </div>

    {{-- Table --}}
    <table class="tbl">
        <thead>
            <tr>
                <th>#</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($appointments as $appointment)
                <tr>
                    <td style="color:#94a3b8; font-size:12px;">{{ $appointment->id }}</td>
                    <td style="font-weight:500;">{{ $appointment->patient->name ?? '-' }}</td>
                    <td>{{ $appointment->slot->doctor->name ?? '-' }}</td>
                    <td>{{ $appointment->slot->date?->format('d/m/Y') ?? '-' }}</td>
                    <td style="font-size:13px; color:#475569;">
                        {{ $appointment->slot->start_time ?? '' }} – {{ $appointment->slot->end_time ?? '' }}
                    </td>
                    <td>
                        <span class="badge badge-{{ $appointment->status }}">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    </td>
                    <td>
                        @if ($appointment->status === 'pending')
                            <button wire:click="updateStatus({{ $appointment->id }}, 'confirmed')"
                                class="btn btn-success btn-sm">Konfirmasi</button>
                            <button wire:click="updateStatus({{ $appointment->id }}, 'cancelled')"
                                wire:confirm="Batalkan appointment ini?"
                                class="btn btn-danger btn-sm">Batalkan</button>
                        @elseif ($appointment->status === 'confirmed')
                            <button wire:click="updateStatus({{ $appointment->id }}, 'completed')"
                                class="btn btn-info btn-sm">Selesai</button>
                            <button wire:click="updateStatus({{ $appointment->id }}, 'cancelled')"
                                wire:confirm="Batalkan appointment ini?"
                                class="btn btn-danger btn-sm">Batalkan</button>
                        @else
                            <span style="color:#94a3b8; font-size:12px;">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; color:#94a3b8; padding:28px;">
                        Tidak ada appointment ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $appointments->links() }}
    </div>
</div>
