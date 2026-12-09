@extends('admin.layouts.admin')

@section('title', 'Edit Artikel - SDN Cikokol 1')
@section('page-title', 'Edit Artikel / Berita')

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-4">
    <form action="{{ route('admin.artikel.update', $artikel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Judul Artikel</label>
            <input type="text" name="judul" value="{{ old('judul', $artikel->judul) }}" class="form-control @error('judul') is-invalid @enderror" required>
            @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Penulis</label>
                <input type="text" name="penulis" value="{{ old('penulis', $artikel->penulis) }}" class="form-control @error('penulis') is-invalid @enderror" required>
                @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori', $artikel->kategori) }}" class="form-control @error('kategori') is-invalid @enderror" required>
                @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Publikasi</label>
                <input type="date" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', $artikel->tanggal_publikasi) }}" class="form-control @error('tanggal_publikasi') is-invalid @enderror" required>
                @error('tanggal_publikasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="Terbit" {{ old('status', $artikel->status) == 'Terbit' ? 'selected' : '' }}>Terbit</option>
                    <option value="Draft" {{ old('status', $artikel->status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Isi Artikel</label>
            <textarea name="isi" rows="6" class="form-control @error('isi') is-invalid @enderror" required>{{ old('isi', $artikel->isi) }}</textarea>
            @error('isi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
            <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror">
            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="mt-2">
                <img src="{{ str_contains($artikel->gambar, '/') ? asset($artikel->gambar) : asset('images/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}" style="height: 80px;" class="rounded border">
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary fw-semibold px-4">Update Artikel</button>
            <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection