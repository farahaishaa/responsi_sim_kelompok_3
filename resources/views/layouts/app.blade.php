<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('petcare.nama'))</title>
    <meta name="description" content="Penitipan kucing, anjing, dan kelinci dengan catatan kondisi harian.">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E🐾%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @stack('head')
    <link href="{{ asset('assets/ui.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/style.css') }}" rel="stylesheet">
</head>
@php
    // Menandai menu yang sedang aktif berdasarkan nama route
    $aktif = fn(string ...$pola) => request()->routeIs(...$pola) ? ' active' : '';
    $admin = ($pengguna['role'] ?? '') === 'admin';
    // Sidebar hanya dipakai di halaman admin
    $sidebar = $admin && request()->routeIs('admin.*');
@endphp
<body class="{{ $sidebar ? 'pakai-sidebar' : '' }}">
<nav class="navbar navbar-expand-lg navbar-pc sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('beranda') }}"><span aria-hidden="true">🐾</span> PetCare</a>
        <input type="checkbox" id="buka-menu" class="buka-menu" aria-label="Buka menu">
        <label class="navbar-toggler" for="buka-menu"><span class="navbar-toggler-icon"></span></label>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                @unless ($sidebar)
                    <li class="nav-item"><a class="nav-link{{ $aktif('beranda') }}" href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link{{ $aktif('panduan') }}" href="{{ route('panduan') }}">Panduan</a></li>
                    <li class="nav-item"><a class="nav-link{{ $aktif('layanan', 'pesan*', 'bayar*', 'sukses') }}" href="{{ route('layanan') }}">Layanan</a></li>
                @endunless
                @if ($pengguna && $admin && ! $sidebar)
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Panel admin</a></li>
                @elseif ($pengguna && $admin)
                    <li class="nav-item"><a class="nav-link{{ $aktif('admin.dashboard') }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link{{ $aktif('admin.layanan*') }}" href="{{ route('admin.layanan') }}">Kelola layanan</a></li>
                    <li class="nav-item"><a class="nav-link{{ $aktif('admin.reservasi*') }}" href="{{ route('admin.reservasi') }}">Reservasi</a></li>
                    <li class="nav-item"><a class="nav-link{{ $aktif('admin.catatan*') }}" href="{{ route('admin.catatan') }}">Catatan hewan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('beranda') }}">Lihat situs</a></li>
                @elseif ($pengguna)
                    <li class="nav-item"><a class="nav-link{{ $aktif('riwayat', 'catatan') }}" href="{{ route('riwayat') }}">Riwayat pemesanan</a></li>
                @endif
            </ul>
            <ul class="navbar-nav align-items-lg-center gap-lg-2">
                @if ($pengguna)
                    <li class="nav-item"><span class="navbar-text me-lg-2">{{ $pengguna['nama'] }}{{ $admin ? ' (admin)' : '' }}</span></li>
                    <li class="nav-item">
                        <form method="post" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-primary btn-sm">Keluar</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link{{ $aktif('login') }}" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-accent btn-sm" href="{{ route('register') }}">Buat akun</a></li>
                @endif
            </ul>
        </div>
    </div>
</nav>

@if (session('pesan') || $t->sheetError())
    <div class="container pt-3">
        @if (session('pesan'))
            <div class="alert alert-{{ session('tipe', 'success') }} mb-2" role="alert">
                {{ session('pesan') }}
            </div>
        @endif
        @if ($t->sheetError())
            <div class="alert alert-danger mb-2" role="alert">
                <strong>Data dari spreadsheet belum bisa dimuat.</strong> {{ $t->sheetError() }}
            </div>
        @endif
    </div>
@endif

<main id="konten">
    @yield('content')
</main>

@unless ($sidebar)
<footer class="footer-pc">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="footer-merek"><span aria-hidden="true">🐾</span> PetCare</div>
                <p class="mb-0">Penitipan kucing, anjing, dan kelinci.</p>
                <p class="mb-0">Setiap hari ada catatan kondisi yang bisa kamu baca dari mana saja.</p>
            </div>
            <div class="col-6 col-md-3">
                <h2 class="footer-judul">Jelajahi</h2>
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ route('beranda') }}">Beranda</a></li>
                    <li><a href="{{ route('layanan') }}">Layanan</a></li>
                    <li><a href="{{ route('riwayat') }}">Riwayat pemesanan</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <h2 class="footer-judul">Hubungi kami</h2>
                <ul class="list-unstyled mb-0">
                    <li>{{ config('petcare.alamat') }}</li>
                    <li>{{ config('petcare.telepon') }}</li>
                    <li>{{ config('petcare.email') }}</li>
                    <li>{{ config('petcare.jam_buka') }}</li>
                </ul>
            </div>
        </div>
        <p class="footer-hak">&copy; {{ date('Y') }} PetCare.</p>
    </div>
</footer>
@endunless
@stack('scripts')
</body>
</html>