@extends('admin.layouts.admin')

@section('title', 'Kelola Profil Sekolah - SDN Cikokol 1')
@section('page-title', 'Kelola Profil Sekolah')

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-4">
    <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Sekolah</label>
                <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah', $profil->nama_sekolah) }}" class="form-control @error('nama_sekolah') is-invalid @enderror" required>
                @error('nama_sekolah') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">NPSN</label>
                <input type="text" name="npsn" value="{{ old('npsn', $profil->npsn) }}" class="form-control @error('npsn') is-invalid @enderror">
                @error('npsn') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Akreditasi</label>
                <input type="text" name="akreditasi" value="{{ old('akreditasi', $profil->akreditasi) }}" class="form-control @error('akreditasi') is-invalid @enderror" required>
                @error('akreditasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kepala Sekolah</label>
                <input type="text" name="kepala_sekolah" value="{{ old('kepala_sekolah', $profil->kepala_sekolah) }}" class="form-control @error('kepala_sekolah') is-invalid @enderror" required>
                @error('kepala_sekolah') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $profil->telepon) }}" class="form-control @error('telepon') is-invalid @enderror" required>
                @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Email Sekolah</label>
                <input type="email" name="email" value="{{ old('email', $profil->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Alamat Lengkap</label>
                <input type="text" name="alamat" value="{{ old('alamat', $profil->alamat) }}" class="form-control @error('alamat') is-invalid @enderror" required>
                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi Sekolah</label>
                <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $profil->deskripsi) }}</textarea>
                @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Visi Sekolah</label>
                <textarea name="visi" rows="4" class="form-control @error('visi') is-invalid @enderror" required>{{ old('visi', $profil->visi) }}</textarea>
                @error('visi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Misi Sekolah</label>
                <textarea name="misi" rows="4" class="form-control @error('misi') is-invalid @enderror" required>{{ old('misi', $profil->misi) }}</textarea>
                @error('misi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Logo Sekolah (Opsional, JPG/PNG)</label>
                <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror">
                @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @if($profil->logo)
                    <div class="mt-2">
                        <img src="{{ asset($profil->logo) }}" alt="Logo" style="height: 60px;" class="rounded border">
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-danger fw-semibold px-4">Simpan Perubahan Profil</button>
        </div>
    </form>
</div>
@endsection