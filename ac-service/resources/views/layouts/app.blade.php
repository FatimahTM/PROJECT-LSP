<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Service AC')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:ital,wght@0,600;0,700;0,800;1,700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/modern.css') }}" rel="stylesheet">
</head>
<body>
@php
    // [label, ikon, route tujuan, pola route yang membuat menu aktif]
    $nav = [];
    if (auth()->check() && auth()->user()->isAdmin()) {
        $nav = [
            ['Laporan', 'bi-graph-up-arrow', 'admin.reports.index', ['admin.reports.*']],
            ['Pendaftaran', 'bi-people', 'admin.users.index', ['admin.users.*']],
            ['Pesanan', 'bi-clipboard-check', 'admin.orders.index', ['admin.orders.*']],
            ['Pembayaran', 'bi-wallet2', 'admin.payments.index', ['admin.payments.*']],
            ['Pengumuman', 'bi-megaphone', 'admin.pengumuman.index', ['admin.pengumuman.*']],
        ];
    } elseif (auth()->check()) {
        $nav = [
            ['Beranda', 'bi-house-door', 'home', ['home']],
            ['Pesanan', 'bi-clipboard-check', 'pesanan.index', ['pesanan.*', 'pembayaran.*']],
            ['Info', 'bi-megaphone', 'pengumuman', ['pengumuman']],
            ['Akun', 'bi-person', 'akun.status', ['akun.*']],
        ];
    }
@endphp

<header class="topbar">
    <div class="container d-flex align-items-center justify-content-between gap-3">
        <a class="brand" href="{{ route('home') }}"><span class="brand-icon"><i class="bi bi-snow2"></i></span> Service AC</a>

        @auth
            <nav class="pill-nav d-none d-md-flex">
                @foreach($nav as [$label, $icon, $route, $patterns])
                    <a href="{{ route($route) }}" class="{{ request()->routeIs(...$patterns) ? 'active' : '' }}">
                        <i class="bi {{ $icon }}"></i> {{ $label }}
                    </a>
                @endforeach
            </nav>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('profil') }}" class="user-chip" title="Profil">
                    <span class="avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-light-soft" title="Logout"><i class="bi bi-box-arrow-right"></i></button>
                </form>
            </div>
        @else
            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-sm btn-light-soft">Login</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-navy">Daftar</a>
            </div>
        @endauth
    </div>
</header>

<main class="container py-4 main-wrap">
    @yield('content')
    <footer class="text-center text-muted py-4 small">&copy; {{ date('Y') }} Service AC &middot; Proyek uji kompetensi Web Developer</footer>
</main>

@auth
    <nav class="bottom-nav d-md-none">
        @foreach($nav as [$label, $icon, $route, $patterns])
            <a href="{{ route($route) }}" class="{{ request()->routeIs(...$patterns) ? 'active' : '' }}">
                <i class="bi {{ $icon }}"></i><span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Alert saat aplikasi dianggap bermasalah / aksi berhasil / validasi gagal
    @if(session('success'))
        Swal.fire({icon: 'success', title: 'Berhasil', text: @json(session('success'))});
    @endif
    @if(session('error'))
        Swal.fire({icon: 'error', title: 'Terjadi masalah', text: @json(session('error'))});
    @endif
    @if($errors->any())
        Swal.fire({icon: 'warning', title: 'Periksa isian Anda', html: @json(implode('<br>', array_map('e', $errors->all())))});
    @endif

    // Konfirmasi sebelum aksi berbahaya (hapus, tolak)
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                icon: 'question', title: 'Yakin?', text: form.dataset.confirm,
                showCancelButton: true, confirmButtonText: 'Ya', cancelButtonText: 'Batal'
            }).then(function (r) { if (r.isConfirmed) form.submit(); });
        });
    });
</script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
