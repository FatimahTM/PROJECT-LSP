<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Service AC')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/modern.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg app-nav sticky-top">
    <div class="container">
        <a class="navbar-brand fs-4" href="{{ route('home') }}"><i class="bi bi-snow2"></i> Service AC</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto ms-lg-3 gap-lg-1">
                @auth
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i> Pendaftaran</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}"><i class="bi bi-clipboard-check"></i> Pesanan</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}"><i class="bi bi-cash-stack"></i> Pembayaran</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}" href="{{ route('admin.pengumuman.index') }}"><i class="bi bi-megaphone"></i> Pengumuman</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('akun.status') ? 'active' : '' }}" href="{{ route('akun.status') }}"><i class="bi bi-person-check"></i> Status Akun</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('pesanan.*', 'pembayaran.*') ? 'active' : '' }}" href="{{ route('pesanan.index') }}"><i class="bi bi-bag-check"></i> Pesanan Saya</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('pengumuman') ? 'active' : '' }}" href="{{ route('pengumuman') }}"><i class="bi bi-megaphone"></i> Pengumuman</a></li>
                    @endif
                @endauth
            </ul>
            <ul class="navbar-nav align-items-lg-center gap-2">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="btn btn-primary btn-sm" href="{{ route('register') }}">Daftar</a></li>
                @else
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('profil*') ? 'active' : '' }}" href="{{ route('profil') }}"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-primary btn-sm">Logout</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4 py-md-5">
    @yield('content')
</main>

<footer class="app-footer text-center py-4 small">&copy; {{ date('Y') }} Service AC &middot; Proyek uji kompetensi Web Developer</footer>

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
@stack('scripts')
</body>
</html>