@extends('layouts.admin')
@section('title', 'Edit Chat Response')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.chat-responses.update', $chatResponse->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Tipe <span class="text-danger">*</span></label>
                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                    <option value="">-- Pilih Tipe --</option>
                    <option value="welcome" {{ old('type', $chatResponse->type) === 'welcome' ? 'selected' : '' }}>Sambutan</option>
                    <option value="response" {{ old('type', $chatResponse->type) === 'response' ? 'selected' : '' }}>Respons</option>
                </select>
                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Konten <span class="text-danger">*</span></label>
                <textarea name="content" class="form-control @error('content') is-invalid @enderror"
                          rows="4" required>{{ old('content', $chatResponse->content) }}</textarea>
                @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('admin.chat-responses.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
