<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin - SDN Cikokol 1')</title>
    @vite(['resources/js/app.js'])
</head>
<body class="bg-light">

<div class="d-flex min-vh-100">
    <!-- Sidebar -->
    <aside class="bg-dark text-white d-flex flex-column p-3" style="width: 250px; min-height: 100vh;">
        <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none fw-bold fs-5 mb-4 pb-3 border-bottom border-secondary">
            🏫 Admin SDN 1
        </a>

        <ul class="nav nav-pills flex-column gap-1 mb-auto">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'bg-danger' : '' }}">
                    📊 Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ Route::has('admin.profil.edit') ? route('admin.profil.edit') : '#' }}" class="nav-link text-white {{ request()->routeIs('admin.profil.*') ? 'bg-danger' : '' }}">
                    🏛️ Profil Sekolah
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ Route::has('admin.layanan.index') ? route('admin.layanan.index') : '#' }}" class="nav-link text-white {{ request()->routeIs('admin.layanan.*') ? 'bg-danger' : '' }}">
                    💼 Layanan Admin
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ Route::has('admin.artikel.index') ? route('admin.artikel.index') : '#' }}" class="nav-link text-white {{ request()->routeIs('admin.artikel.*') ? 'bg-danger' : '' }}">
                    📰 Artikel / Berita
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ Route::has('admin.galeri.index') ? route('admin.galeri.index') : '#' }}" class="nav-link text-white {{ request()->routeIs('admin.galeri.*') ? 'bg-danger' : '' }}">
                    🖼️ Galeri Kegiatan
                </a>
            </li>
            <li class="nav-item mt-3 pt-3 border-top border-secondary">
                <a href="{{ Route::has('admin.layanan.pdf') ? route('admin.layanan.pdf') : '#' }}" target="_blank" class="nav-link text-warning fw-semibold">
                    📄 Cetak PDF Layanan
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('home') }}" target="_blank" class="nav-link text-info">
                    🌐 Lihat Website
                </a>
            </li>
        </ul>

        <div class="pt-3 border-top border-secondary">
            <div class="small text-secondary mb-2">
                Login: <strong class="text-white">{{ session('admin_name', 'Admin') }}</strong>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-semibold">
                    🚪 Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-grow-1 d-flex flex-column">
        <header class="bg-white shadow-sm px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">@yield('page-title', 'Dashboard Administrator')</h5>
            <span class="badge bg-danger">SDN Cikokol 1 Tangerang</span>
        </header>

        <main class="p-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

</body>
</html>