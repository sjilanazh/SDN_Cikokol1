@extends('layouts.app')

@section('title', 'Tentang Kami - SDN Cikokol 1')

@section('content')
<div class="container py-2">
    <!-- Tentang sekolah -->
    <div class="text-center mb-5">
        <h2 class="fw-bold text-danger">Tentang SDN Cikokol 1</h2>
        <p class="text-muted fs-5">Mengenal lebih dekat profil, visi misi, dan fasilitas sekolah kami.</p>
    </div>

    <!-- Profil Sekolah -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 p-4">
        <h4 class="fw-bold text-danger mb-3">Profil Sekolah</h4>
        <p class="text-secondary leading-relaxed mb-0">
            <strong>SDN Cikokol 1 Tangerang</strong> adalah sekolah dasar negeri di Kota Tangerang yang berkomitmen dalam memberikan pendidikan dasar berkualitas. Kami memadukan Kurikulum Merdeka dengan penguatan karakter peserta didik serta penataan administrasi akademik yang tertata rapi.
        </p>
    </div>

    <!-- Visi & Misi -->
    <div class="row g-4 mb-4">
        <!-- Visi -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-3 h-100 p-4 bg-danger text-white">
                <h4 class="fw-bold mb-3">Visi Sekolah</h4>
                <p class="fs-5 fst-italic mb-0">
                    "Terwujudnya Peserta Didik yang Berakhlah Mulia, Mandiri, Berwawasan IPTEK dan Berprestasi serta Peduli Lingkungan."
                </p>
            </div>
        </div>

        <!-- Misi -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-3 h-100 p-4">
                <h4 class="fw-bold text-danger mb-3">Misi Sekolah</h4>
                <ul class="text-secondary mb-0 ps-3">
                    <li class="mb-2">1. Membangun lingkungan sekolah yang membentuk peserta didik memiliki akhlak mulia melalui rutinitas kegiatan keagamaan dan menerapkan ajaran agama.</li>
                    <li class="mb-2">2. Mengembangkan kemandirian dan nalar kritis, kreatifitas yang memfasilitasi keragaman minat dan bakat peserta didik.</li>
                    <li class="mb-2">3. Memfasilitasi kegiatan berbasis teknologi dan informasi.</li>
                    <li class="mb-2">4. Mengembangkan dan memfasilitasi peningkatan prestasi peserta didik dalam bidang akademik dan non akademik melalui proses pendampingan.</li>
                    <li class="mb-2">5. Menciptakan lingkungan yang aman, nyaman, dan ramah lingkungan sebagai sarana pembelajaran.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Fasilitas Sekolah -->
    <div class="card border-0 shadow-sm rounded-3 p-4">
        <h4 class="fw-bold text-danger mb-3">🏢 Fasilitas Sekolah</h4>
        <div class="row row-cols-2 row-cols-md-4 g-3 text-center">
            <div class="col">
                <div class="p-3 border rounded-3 bg-white">
                    <div class="fs-3 mb-1">🏫</div>
                    <span class="fw-semibold text-dark small">Ruang Kelas Belajar</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 border rounded-3 bg-white">
                    <div class="fs-3 mb-1">💼</div>
                    <span class="fw-semibold text-dark small">Ruang Guru & TU</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 border rounded-3 bg-white">
                    <div class="fs-3 mb-1">⚽</div>
                    <span class="fw-semibold text-dark small">Lapangan Olahraga</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 border rounded-3 bg-white">
                    <div class="fs-3 mb-1">🕌</div>
                    <span class="fw-semibold text-dark small">Musala / Area Ibadah</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
