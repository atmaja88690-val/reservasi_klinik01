@extends('layouts.admin')
@section('title', 'Manajemen Banner')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Daftar Banner</h5>
    <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">Tambah Banner</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Subtitle</th>
                    <th>CTA</th>
                    <th>Harga Asli</th>
                    <th>Harga Diskon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($banners as $i => $banner)
                <tr>
                    <td>{{ $banners->firstItem() + $i }}</td>
                    <td>{{ $banner->title }}</td>
                    <td>{{ $banner->subtitle ?? '-' }}</td>
                    <td>{{ $banner->cta ?? '-' }}</td>
                    <td>{{ $banner->original_price ?? '-' }}</td>
                    <td>{{ $banner->discount_price ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.banners.edit', $banner->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteModal{{ $banner->id }}">
                            Hapus
                        </button>

                        <div class="modal fade" id="deleteModal{{ $banner->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        Yakin ingin menghapus banner <strong>{{ $banner->title }}</strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <form method="POST" action="{{ route('admin.banners.destroy', $banner->id) }}">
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
                    <td colspan="7" class="text-center text-muted py-3">Belum ada banner.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($banners->hasPages())
    <div class="card-footer">
        {{ $banners->links() }}
    </div>
    @endif
</div>
@endsection
