@extends('admin.layouts.admin')

@section('title', 'Edit Galeri - SDN Cikokol 1')
@section('page-title', 'Edit Foto Galeri')

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-4">
    <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Judul Kegiatan</label>
            <input type="text" name="judul" value="{{ old('judul', $galeri->judul) }}" class="form-control @error('judul') is-invalid @enderror" required>
            @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori', $galeri->kategori) }}" class="form-control @error('kategori') is-invalid @enderror" required>
                @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Tanggal Kegiatan</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $galeri->tanggal) }}" class="form-control @error('tanggal') is-invalid @enderror" required>
                @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi (Opsional)</label>
            <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Ganti Foto (Opsional)</label>
            <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror">
            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="mt-2">
                <img src="{{ str_contains($galeri->gambar, '/') ? asset($galeri->gambar) : asset('images/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}" style="height: 80px;" class="rounded border">
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success fw-semibold px-4">Update Galeri</button>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection