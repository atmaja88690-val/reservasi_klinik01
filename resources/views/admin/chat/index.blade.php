@extends('layouts.admin')
@section('title', 'Chat Pasien')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Daftar Sesi Chat</h5>
</div>

@if($sessions->isEmpty())
    <div class="text-muted">Belum ada sesi chat dari pasien.</div>
@else
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Pasien</th>
                    <th>Email</th>
                    <th>Jumlah Pesan</th>
                    <th>Terakhir Update</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sessions as $session)
                <tr>
                    <td>{{ $session->id }}</td>
                    <td>{{ $session->patient->name ?? '-' }}</td>
                    <td>{{ $session->patient->email ?? '-' }}</td>
                    <td>{{ $session->chat_messages_count }}</td>
                    <td>{{ $session->updated_at->diffForHumans() }}</td>
                    <td>
                        <a href="{{ route('admin.chat.show', $session->id) }}"
                           class="btn btn-sm btn-primary">Buka Chat</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $sessions->links() }}</div>
@endif
@endsection
