@extends('admin.layouts.admin')

@section('title', 'Kelola Galeri - SDN Cikokol 1')
@section('page-title', 'Data Galeri Kegiatan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.galeri.create') }}" class="btn btn-success fw-semibold">+ Upload Foto Galeri</a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Judul Kegiatan</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($galeris as $index => $galeri)
                <tr>
                    <td>{{ $galeris->firstItem() + $index }}</td>
                    <td>
                        <img src="{{ str_contains($galeri->gambar, '/') ? asset($galeri->gambar) : asset('images/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}" width="70" height="48" style="object-fit: cover;" class="rounded">
                    </td>
                    <td class="fw-semibold">{{ $galeri->judul }}</td>
                    <td><span class="badge bg-secondary">{{ $galeri->kategori }}</span></td>
                    <td class="small">{{ $galeri->tanggal }}</td>
                    <td>
                        <a href="{{ route('admin.galeri.edit', $galeri->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.galeri.destroy', $galeri->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus foto galeri ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada foto galeri.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $galeris->links('pagination::bootstrap-5') }}
</div>
@endsection