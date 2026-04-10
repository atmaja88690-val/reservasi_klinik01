<div>
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <div class="card-title" style="margin:0;">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
            Daftar Dokter
        </div>
        <button wire:click="openCreate" class="btn btn-primary btn-sm">+ Tambah Dokter</button>
    </div>

    {{-- Form --}}
    @if ($showForm)
        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:20px; margin-bottom:20px;">
            <div style="font-weight:600; margin-bottom:14px; font-size:14px;">
                {{ $editingId ? 'Edit Dokter' : 'Tambah Dokter Baru' }}
            </div>
            <div class="form-row">
                <div class="form-group" style="flex:1; min-width:180px;">
                    <label>Nama Dokter</label>
                    <input wire:model="name" type="text" class="form-control" placeholder="dr. Nama Lengkap">
                    @error('name') <span style="color:red;font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1; min-width:180px;">
                    <label>Spesialisasi</label>
                    <input wire:model="specialization" type="text" class="form-control" placeholder="Umum, Gigi, dll">
                    @error('specialization') <span style="color:red;font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="flex:1; min-width:180px;">
                    <label>Kontak</label>
                    <input wire:model="contact" type="text" class="form-control" placeholder="08xx / email">
                    @error('contact') <span style="color:red;font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group" style="justify-content:flex-end; flex-direction:row; gap:8px; align-items:flex-end;">
                    <button wire:click="save" class="btn btn-success btn-sm">Simpan</button>
                    <button wire:click="cancel" class="btn btn-secondary btn-sm">Batal</button>
                </div>
            </div>
        </div>
    @endif

    {{-- Table --}}
    <table class="tbl">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Spesialisasi</th>
                <th>Kontak</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($doctors as $doctor)
                <tr>
                    <td style="color:#94a3b8;">{{ $doctor->id }}</td>
                    <td style="font-weight:500;">{{ $doctor->name }}</td>
                    <td>{{ $doctor->specialization }}</td>
                    <td>{{ $doctor->contact }}</td>
                    <td style="display:flex; gap:6px;">
                        <button wire:click="openEdit({{ $doctor->id }})" class="btn btn-info btn-sm">Edit</button>
                        <button wire:click="delete({{ $doctor->id }})"
                            wire:confirm="Yakin hapus dokter ini?"
                            class="btn btn-danger btn-sm">Hapus</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center; color:#94a3b8; padding:24px;">
                        Belum ada dokter. Klik "Tambah Dokter" untuk memulai.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $doctors->links() }}
    </div>
</div>
