@extends('layouts.app')

@section('title', 'Portofolio Project - SDN Cikokol 1')

@section('content')
<div class="container py-2">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-dark">Portofolio Project</h2>
    </div>

    <!-- Grid -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @foreach($projects as $project)
        <div class="col d-flex">
            <div class="card w-100 shadow-sm border-0 rounded-3 d-flex flex-column justify-content-between">
                <div>
                    <img src="{{ asset('images/' . $project->image) }}" class="card-img-top p-2 rounded-4" alt="{{ $project->title }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body pb-0">
                        <h5 class="card-title fw-bold text-dark mb-2 fs-6">{{ $project->title }}</h5>

                        <span class="badge mb-2 {{ $project->status == 'Selesai' ? 'bg-danger' : 'bg-dark' }}">
                            {{ $project->status }}
                        </span>

                        <p class="card-text text-secondary small mb-3">
                            {{ Str::limit($project->description, 70) }}
                        </p>

                        <p class="card-text small text-dark mb-2">
                            <strong>Tech :</strong> {{ $project->teknologi }}
                        </p>
                    </div>
                </div>

                <!-- Footer Tombol Selalu Rata Bawah -->
                <div class="p-3 pt-0 mt-2">
                    <a href="{{ route('project.show', $project->id) }}" class="btn btn-danger w-100 fw-semibold text-white text-decoration-none">
                        Lihat Detail Proyek
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-5">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
