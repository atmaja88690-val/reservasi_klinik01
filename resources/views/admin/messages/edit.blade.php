@extends('layouts.admin')
@section('title', 'Edit Pesan')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.messages.update', $message->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $message->title) }}" required>
                @if($errors->has('title')) <div class="invalid-feedback d-block">{{ $errors->first('title') }}</div> @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Preview</label>
                <input type="text" name="preview" class="form-control @error('preview') is-invalid @enderror"
                       value="{{ old('preview', $message->preview) }}">
                @if($errors->has('preview')) <div class="invalid-feedback d-block">{{ $errors->first('preview') }}</div> @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
                       value="{{ old('date', $message->date) }}">
                @if($errors->has('date')) <div class="invalid-feedback d-block">{{ $errors->first('date') }}</div> @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Konten <span class="text-danger">*</span></label>
                <textarea name="content" class="form-control @error('content') is-invalid @enderror"
                          rows="5" required>{{ old('content', $message->content) }}</textarea>
                @if($errors->has('content')) <div class="invalid-feedback d-block">{{ $errors->first('content') }}</div> @endif
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('admin.messages.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
