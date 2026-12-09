@extends('admin.layouts.admin')

@section('title', 'Kelola Layanan - SDN Cikokol 1')
@section('page-title', 'Data Layanan Administrasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.layanan.create') }}" class="btn btn-danger fw-semibold">+ Tambah Layanan</a>
    <a href="{{ route('admin.layanan.pdf') }}" target="_blank" class="btn btn-warning fw-semibold">📄 Cetak Report PDF</a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Layanan</th>
                    <th>Kategori</th>
                    <th>Teknologi</th>
                    <th>Status</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($layanans as $index => $layanan)
                <tr>
                    <td>{{ $layanans->firstItem() + $index }}</td>
                    <td>
                        <img src="{{ str_contains($layanan->image, '/') ? asset($layanan->image) : asset('images/' . $layanan->image) }}" alt="{{ $layanan->title }}" width="65" height="45" style="object-fit: cover;" class="rounded">
                    </td>
                    <td class="fw-semibold">{{ $layanan->title }}</td>
                    <td><span class="badge bg-secondary">{{ $layanan->kategori }}</span></td>
                    <td class="small">{{ $layanan->teknologi }}</td>
                    <td><span class="badge {{ $layanan->status == 'Aktif' ? 'bg-success' : 'bg-dark' }}">{{ $layanan->status }}</span></td>
                    <td>
                        <a href="{{ route('admin.layanan.edit', $layanan->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.layanan.destroy', $layanan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data layanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $layanans->links('pagination::bootstrap-5') }}
</div>
@endsection