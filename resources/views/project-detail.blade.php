@extends('layouts.app')

@section('title', $project->title . ' - SDN Cikokol 1')

@section('content')
<div class="container py-3">
    <a href="{{ route('project.index') }}" class="btn btn-outline-secondary mb-4">
        &larr; Kembali
    </a>

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="row g-0">
            <!-- Gambar dari public/images/ -->
            <div class="col-md-5">
                <img src="{{ asset('images/' . $project->image) }}" class="img-fluid h-100 w-100" alt="{{ $project->title }}" style="object-fit: cover; min-height: 320px;">
            </div>

            <!-- Detail Informasi -->
            <div class="col-md-7 p-4 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-danger fs-6">{{ $project->kategori }}</span>
                        <span class="badge {{ $project->status == 'Selesai' ? 'bg-success' : 'bg-dark' }} fs-6">
                            {{ $project->status }}
                        </span>
                    </div>

                    <h2 class="fw-bold text-dark mb-3">{{ $project->title }}</h2>

                    <h6 class="fw-bold text-muted mb-2">Deskripsi Lengkap:</h6>
                    <p class="text-secondary leading-relaxed mb-4">
                        {{ $project->description }}
                    </p>

                    <hr class="my-3">

                    <div class="row text-dark">
                        <div class="col-6 mb-2">
                            <small class="text-muted d-block">Teknologi Digunakan:</small>
                            <strong class="fs-6">{{ $project->teknologi }}</strong>
                        </div>
                        <div class="col-6 mb-2">
                            <small class="text-muted d-block">Kategori Sistem:</small>
                            <strong class="fs-6">{{ $project->kategori }}</strong>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <small class="text-muted">SDN Cikokol 1 Tangerang &bull; Sistem Informasi & Pengolahan Data Akademik</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
