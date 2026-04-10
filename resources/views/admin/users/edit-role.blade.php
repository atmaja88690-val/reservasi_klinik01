@extends('layouts.admin')
@section('title', 'Ubah Role User')

@section('content')
<div class="card" style="max-width: 480px;">
    <div class="card-body">
        <p class="mb-1"><strong>Nama:</strong> {{ $user->name }}</p>
        <p class="mb-3"><strong>Email:</strong> {{ $user->email }}</p>

        <form method="POST" action="{{ route('admin.users.update-role', $user->id) }}">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label class="form-label">Role <span class="text-danger">*</span></label>
                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                    <option value="Pasien"  {{ old('role', $user->role) === 'Pasien'  ? 'selected' : '' }}>Pasien</option>
                    <option value="Admin"   {{ old('role', $user->role) === 'Admin'   ? 'selected' : '' }}>Admin</option>
                    <option value="Dokter"  {{ old('role', $user->role) === 'Dokter'  ? 'selected' : '' }}>Dokter</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
