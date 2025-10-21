<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-tamu">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Judul halaman, bisa dibuat dinamis nanti --}}
    <title>Buku Tamu Digital</title>

    {{-- PENTING: Ini adalah cara yang benar untuk memuat CSS dan JS --}}
    {{-- di project Laravel yang menggunakan Vite. --}}
    @vite(['resources/css/app.scss', 'resources/js/app.js'])

</head>
<body class="bg-light">
    <div id="app">
        {{-- Navbar (Menu Navigasi Atas) menggunakan Bootstrap --}}
        <nav class="navbar navbar-expand-md navbar-dark bg-dark shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    Buku Tamu Digital
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Menu Navigasi Sebelah Kiri -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            {{-- Link ke halaman utama daftar tamu --}}
                            <a class="nav-link" href="{{ route('tamu.home') }}">Daftar Tamu</a>
                        </li>
                        <li class="nav-item">
                            {{-- Link ke halaman admin --}}
                            <a class="nav-link" href="{{ url('/admin') }}">Halaman Admin</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        {{-- Konten utama dari setiap halaman akan dimuat di sini --}}
        <main class="container py-4">
            @yield('content')
        </main>

        {{-- Footer Sederhana --}}
        <footer class="footer mt-auto py-3 bg-white border-top">
            <div class="container">
                <span class="text-muted">© {{ date('Y') }} Buku Tamu Digital.</span>
            </div>
        </footer>
    </div>
</body>
</html>
