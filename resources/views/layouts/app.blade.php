<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SDN Cikokol 1 Tangerang')</title>
    @vite(['resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-danger shadow-sm py-3">
        <div class="container d-flex justify-content-between align-items-center">
            <!-- Judul -->
            <a class="navbar-brand text-white fw-bold m-0" href="{{ route('home') }}">
                🏫 SDN CIKOKOL 1
            </a>

            <!-- Menu -->
            <ul class="navbar-nav d-flex flex-row gap-3 m-0">
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold {{ request()->routeIs('home') ? 'active text-decoration-underline' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold {{ request()->routeIs('about') ? 'active text-decoration-underline' : '' }}" href="{{ route('about') }}">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold {{ request()->routeIs('layanan.*') ? 'active text-decoration-underline' : '' }}" href="{{ route('layanan.index') }}">Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold {{ request()->routeIs('contact') ? 'active text-decoration-underline' : '' }}" href="{{ route('contact') }}">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold" href="{{ session('admin_logged_in') ? route('admin.dashboard') : route('login') }}">Admin</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Content Utama -->
    <main class="py-4">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} SDN Cikokol 1 Tangerang. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>
