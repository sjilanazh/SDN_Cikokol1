@extends('admin.layouts.admin')

@section('title', 'Edit Layanan - SDN Cikokol 1')
@section('page-title', 'Edit Data Layanan')

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-4">
    <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Layanan</label>
            <input type="text" name="title" value="{{ old('title', $layanan->title) }}" class="form-control @error('title') is-invalid @enderror" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori', $layanan->kategori) }}" class="form-control @error('kategori') is-invalid @enderror" required>
                @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Teknologi / Sistem</label>
                <input type="text" name="teknologi" value="{{ old('teknologi', $layanan->teknologi) }}" class="form-control @error('teknologi') is-invalid @enderror" required>
                @error('teknologi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="Aktif" {{ old('status', $layanan->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Proses" {{ old('status', $layanan->status) == 'Proses' ? 'selected' : '' }}>Proses</option>
                    <option value="Nonaktif" {{ old('status', $layanan->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $layanan->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="mt-2">
                <small class="text-muted d-block mb-1">Gambar saat ini:</small>
                <img src="{{ str_contains($layanan->image, '/') ? asset($layanan->image) : asset('images/' . $layanan->image) }}" alt="{{ $layanan->title }}" width="65" height="45" style="object-fit: cover;" class="rounded">
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-danger fw-semibold px-4">Update Layanan</button>
            <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection