@extends('layouts.admin')
@section('title', 'Manajemen Appointment')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.appointments.index') }}" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label mb-0">Tanggal</label>
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary ms-1">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Pasien</th>
                    <th>Nama Service</th>
                    <th>Tanggal</th>
                    <th>Time Slot</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $i => $appt)
                <tr>
                    <td>{{ $appointments->firstItem() + $i }}</td>
                    <td>{{ $appt->user_name }}</td>
                    <td>{{ $appt->service->name ?? '-' }}</td>
                    <td>{{ $appt->date }}</td>
                    <td>{{ $appt->time_slot }}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteModal{{ $appt->id }}">
                            Hapus
                        </button>

                        <!-- Delete Modal -->
                        <div class="modal fade" id="deleteModal{{ $appt->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        Yakin ingin menghapus appointment <strong>{{ $appt->user_name }}</strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <form method="POST" action="{{ route('admin.appointments.destroy', $appt->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">Tidak ada appointment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($appointments->hasPages())
    <div class="card-footer">
        {{ $appointments->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
