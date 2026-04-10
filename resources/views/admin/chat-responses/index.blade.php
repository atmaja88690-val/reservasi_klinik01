@extends('layouts.admin')
@section('title', 'Manajemen Chat Response')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Daftar Chat Response</h5>
    <a href="{{ route('admin.chat-responses.create') }}" class="btn btn-primary">Tambah Chat Response</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tipe</th>
                    <th>Konten</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($chatResponses as $i => $cr)
                <tr>
                    <td>{{ $chatResponses->firstItem() + $i }}</td>
                    <td>
                        @if($cr->type === 'welcome')
                            <span class="badge bg-info text-dark">Sambutan</span>
                        @else
                            <span class="badge bg-secondary">Respons</span>
                        @endif
                    </td>
                    <td>{{ Str::limit($cr->content, 80) }}</td>
                    <td>
                        <a href="{{ route('admin.chat-responses.edit', $cr->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteModal{{ $cr->id }}">
                            Hapus
                        </button>

                        <div class="modal fade" id="deleteModal{{ $cr->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        Yakin ingin menghapus chat response ini?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <form method="POST" action="{{ route('admin.chat-responses.destroy', $cr->id) }}">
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
                    <td colspan="4" class="text-center text-muted py-3">Belum ada chat response.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($chatResponses->hasPages())
    <div class="card-footer">
        {{ $chatResponses->links() }}
    </div>
    @endif
</div>
@endsection
