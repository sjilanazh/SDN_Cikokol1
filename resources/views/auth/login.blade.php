<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SDN Cikokol 1</title>
    @vite(['resources/js/app.js'])
    <style>
        .login-bg {
            background-image: linear-gradient(rgba(0, 0, 0, 0.45), rgba(0, 0, 0, 0.45)), url("{{ asset('images/sekolah.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body class="login-bg d-flex align-items-center justify-content-center min-vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-8 col-md-5 col-lg-4">
                <div class="card border-0 shadow-lg rounded-3 overflow-hidden">
                    <!-- Header -->
                    <div class="bg-danger text-center py-3">
                        <h4 class="fw-bold text-white mb-0">Admin Login</h4>
                    </div>

                    <!-- Body Card -->
                    <div class="card-body p-4 bg-white">
                        @if(session('error') || $errors->any())
                            <div class="alert alert-danger py-2 px-3 small mb-3">
                                <ul class="mb-0 ps-3">
                                    @if(session('error'))
                                        <li>{{ session('error') }}</li>
                                    @endif
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success py-2 px-3 small mb-3">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label text-secondary small mb-1">Email address</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                    class="form-control" required autofocus>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label text-secondary small mb-1">Password</label>
                                <input type="password" name="password" id="password"
                                    class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-danger w-100 fw-bold text-white py-2">
                                Login
                            </button>
                        </form>
                        
                        <div class="text-center mt-2">
                            <a href="{{ route('home') }}" class="text-decoration-none small text-secondary">&larr; Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>