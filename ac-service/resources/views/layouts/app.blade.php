<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Service AC')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/editorial.css') }}" rel="stylesheet">
</head>
@php
    $isLogin = auth()->check();
    if ($isLogin && auth()->user()->isAdmin()) {
        $nav = [
            ['p' => ['admin.users.*'],      'r' => 'admin.users.index',      'i' => 'bi-people',          'l' => 'Pendaftaran'],
            ['p' => ['admin.orders.*'],     'r' => 'admin.orders.index',     'i' => 'bi-clipboard-check', 'l' => 'Pesanan'],
            ['p' => ['admin.payments.*'],   'r' => 'admin.payments.index',   'i' => 'bi-wallet2',         'l' => 'Pembayaran'],
            ['p' => ['admin.pengumuman.*'], 'r' => 'admin.pengumuman.index', 'i' => 'bi-megaphone',       'l' => 'Pengumuman'],
        ];
    } elseif ($isLogin) {
        $nav = [
            ['p' => ['akun.status'],                  'r' => 'akun.status',   'i' => 'bi-person-check', 'l' => 'Akun'],
            ['p' => ['pesanan.*', 'pembayaran.*'],    'r' => 'pesanan.index', 'i' => 'bi-bag-check',    'l' => 'Pesanan'],
            ['p' => ['pengumuman'],                   'r' => 'pengumuman',    'i' => 'bi-megaphone',    'l' => 'Pengumuman'],
        ];
    } else {
        $nav = [];
    }
@endphp
<body class="{{ $isLogin ? 'has-bottom' : '' }}">

<header class="topbar">
    <div class="wrap nav">
        <a href="{{ route('home') }}" class="logo"><i class="bi bi-snow2"></i> Service AC</a>

        <nav class="nav-pills-ed">
            <a href="{{ route('home') }}">Beranda</a>
            @foreach($nav as $n)
                <a href="{{ route($n['r']) }}" class="{{ request()->routeIs(...$n['p']) ? 'active' : '' }}">{{ $n['l'] }}</a>
            @endforeach
        </nav>

        <div class="nav-actions">
            @guest
                <a href="{{ route('login') }}" class="btn-pill">Masuk</a>
                <a href="{{ route('register') }}" class="btn-pill dark">Daftar</a>
            @else
                <a href="{{ route('profil') }}" class="user-chip">
                    <span class="av">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn-pill">Keluar</button>
                </form>
            @endguest
        </div>
    </div>
</header>

<main class="wrap page">
    @yield('content')
</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot-big">Service AC</div>
        <div class="foot-links">
            <a href="{{ route('home') }}">Beranda</a>
            @guest
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endguest
        </div>
        <small>&copy; {{ date('Y') }} Service AC &middot; Proyek uji kompetensi Web Developer</small>
    </div>
</footer>

@auth
<nav class="bottom-nav">
    @foreach($nav as $n)
        <a href="{{ route($n['r']) }}" class="{{ request()->routeIs(...$n['p']) ? 'active' : '' }}">
            <i class="bi {{ $n['i'] }}"></i>{{ $n['l'] }}
        </a>
    @endforeach
    <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil*') ? 'active' : '' }}">
        <i class="bi bi-person-circle"></i>Profil
    </a>
</nav>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Alert saat aksi berhasil / aplikasi bermasalah / validasi gagal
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
