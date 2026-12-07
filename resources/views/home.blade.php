@extends('layouts.app')

@section('title', 'Beranda - SDN Cikokol 1')

@section('content')
<div class="container text-center py-5">
    <div class="p-5 bg-white rounded-3 shadow-sm">
        <h1 class="display-5 fw-bold text-dark">Selamat Datang di Portal SDN Cikokol 1</h1>
        <p class="lead text-secondary mt-3">Profil Sekolah &amp; Layanan Administrasi Akademik SDN Cikokol 1.</p>
        <a href="{{ route('layanan.index') }}" class="btn btn-danger btn-lg mt-3 fw-semibold px-4">Lihat Layanan Admin</a>
    </div>
</div>
@endsection
