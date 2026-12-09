@extends('admin.layouts.admin')

@section('title', 'Kelola Artikel - SDN Cikokol 1')
@section('page-title', 'Data Artikel & Berita Sekolah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary fw-semibold">+ Tambah Artikel</a>
    <a href="{{ route('admin.artikel.pdf') }}" target="_blank" class="btn btn-warning fw-semibold">📄 Cetak Report PDF</a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul Artikel</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($artikels as $index => $artikel)
                <tr>
                    <td>{{ $artikels->firstItem() + $index }}</td>
                    <td>
                        <img src="{{ str_contains($artikel->gambar, '/') ? asset($artikel->gambar) : asset('images/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}" width="65" height="45" style="object-fit: cover;" class="rounded">
                    </td>
                    <td class="fw-semibold">{{ Str::limit($artikel->judul, 45) }}</td>
                    <td><span class="badge bg-secondary">{{ $artikel->kategori }}</span></td>
                    <td class="small">{{ $artikel->tanggal_publikasi }}</td>
                    <td><span class="badge {{ $artikel->status == 'Terbit' ? 'bg-success' : 'bg-secondary' }}">{{ $artikel->status }}</span></td>
                    <td>
                        <a href="{{ route('admin.artikel.edit', $artikel->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.artikel.destroy', $artikel->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data artikel.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $artikels->links('pagination::bootstrap-5') }}
</div>
@endsection