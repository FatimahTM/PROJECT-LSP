<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Service AC')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-snow2"></i> Service AC</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                @auth
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}">Pendaftaran</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders.index') }}">Pesanan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.payments.index') }}">Pembayaran</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.pengumuman.index') }}">Pengumuman</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('akun.status') }}">Status Akun</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('pesanan.index') }}">Pesanan Saya</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('pengumuman') }}">Pengumuman</a></li>
                    @endif
                @endauth
            </ul>
            <ul class="navbar-nav">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Daftar</a></li>
                @else
                    <li class="nav-item"><span class="navbar-text me-3">{{ auth()->user()->name }}</span></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @yield('content')
</main>

<footer class="text-center text-muted py-3 small">&copy; {{ date('Y') }} Service AC &middot; Proyek uji kompetensi Web Developer</footer>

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
