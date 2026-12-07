@extends('layouts.app')

@section('title', 'Layanan Administrasi - SDN Cikokol 1')

@section('content')
<div class="container py-2">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-dark">Layanan Administrasi Sekolah</h2>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @foreach($layanans as $layanan)
        <div class="col d-flex">
            <div class="card w-100 shadow-sm border-0 rounded-3 d-flex flex-column justify-content-between">
                <div>
                    <img src="{{ asset('images/' . $layanan->image) }}" class="card-img-top p-2 rounded-4" alt="{{ $layanan->title }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body pb-0">
                        <h5 class="card-title fw-bold text-dark mb-2 fs-6">{{ $layanan->title }}</h5>

                        <span class="badge mb-2 {{ $layanan->status == 'Aktif' ? 'bg-danger' : 'bg-dark' }}">
                            {{ $layanan->status }}
                        </span>

                        <p class="card-text text-secondary small mb-3">
                            {{ Str::limit($layanan->description, 70) }}
                        </p>

                        <p class="card-text small text-dark mb-2">
                            <strong>Sistem :</strong> {{ $layanan->teknologi }}
                        </p>
                    </div>
                </div>

                <div class="p-3 pt-0 mt-2">
                    <a href="{{ route('layanan.show', $layanan->id) }}" class="btn btn-danger w-100 fw-semibold text-white text-decoration-none">
                        Lihat Detail Layanan
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $layanans->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
