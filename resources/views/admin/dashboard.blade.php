@extends('admin.layouts.admin')

@section('title', 'Dashboard Admin - SDN Cikokol 1')
@section('page-title', 'Dashboard Administrator')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
            <div class="text-muted small">Total Layanan Admin</div>
            <div class="fs-2 fw-bold text-danger">{{ $totalLayanan }}</div>
            <a href="{{ Route::has('admin.layanan.index') ? route('admin.layanan.index') : '#' }}" class="small text-decoration-none">Kelola Layanan &rarr;</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
            <div class="text-muted small">Total Artikel / Berita</div>
            <div class="fs-2 fw-bold text-primary">{{ $totalArtikel }}</div>
            <a href="{{ Route::has('admin.artikel.index') ? route('admin.artikel.index') : '#' }}" class="small text-decoration-none">Kelola Artikel &rarr;</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
            <div class="text-muted small">Total Foto Galeri</div>
            <div class="fs-2 fw-bold text-success">{{ $totalGaleri }}</div>
            <a href="{{ Route::has('admin.galeri.index') ? route('admin.galeri.index') : '#' }}" class="small text-decoration-none">Kelola Galeri &rarr;</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
            <div class="text-muted small">Akreditasi Sekolah</div>
            <div class="fs-2 fw-bold text-dark">{{ $profil->akreditasi ?? 'A' }}</div>
            <a href="{{ Route::has('admin.profil.edit') ? route('admin.profil.edit') : '#' }}" class="small text-decoration-none">Edit Profil &rarr;</a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <h6 class="fw-bold mb-3">Layanan Terbaru</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($layananTerbaru as $item)
                        <tr>
                            <td>{{ $item->title }}</td>
                            <td><span class="badge bg-secondary">{{ $item->kategori }}</span></td>
                            <td><span class="badge {{ $item->status == 'Aktif' ? 'bg-success' : 'bg-dark' }}">{{ $item->status }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <h6 class="fw-bold mb-3">Artikel Terbaru</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Judul</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($artikelTerbaru as $item)
                        <tr>
                            <td>{{ Str::limit($item->judul, 40) }}</td>
                            <td>{{ $item->tanggal_publikasi }}</td>
                            <td><span class="badge {{ $item->status == 'Terbit' ? 'bg-primary' : 'bg-secondary' }}">{{ $item->status }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection