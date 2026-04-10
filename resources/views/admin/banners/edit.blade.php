@extends('layouts.admin')
@section('title', 'Edit Banner')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.banners.update', $banner->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $banner->title) }}" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Subtitle</label>
                <input type="text" name="subtitle" class="form-control @error('subtitle') is-invalid @enderror"
                       value="{{ old('subtitle', $banner->subtitle) }}">
                @error('subtitle') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">CTA</label>
                <input type="text" name="cta" class="form-control @error('cta') is-invalid @enderror"
                       value="{{ old('cta', $banner->cta) }}">
                @error('cta') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Asli</label>
                <input type="text" name="original_price" class="form-control @error('original_price') is-invalid @enderror"
                       value="{{ old('original_price', $banner->original_price) }}">
                @error('original_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Diskon</label>
                <input type="text" name="discount_price" class="form-control @error('discount_price') is-invalid @enderror"
                       value="{{ old('discount_price', $banner->discount_price) }}">
                @error('discount_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Catatan</label>
                <input type="text" name="note" class="form-control @error('note') is-invalid @enderror"
                       value="{{ old('note', $banner->note) }}">
                @error('note') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Image</label>
                <input type="text" name="image" class="form-control @error('image') is-invalid @enderror"
                       value="{{ old('image', $banner->image) }}">
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Warna</label>
                <input type="text" name="color" class="form-control @error('color') is-invalid @enderror"
                       value="{{ old('color', $banner->color) }}">
                @error('color') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
