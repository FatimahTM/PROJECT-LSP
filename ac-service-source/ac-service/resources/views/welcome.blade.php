@extends('layouts.app')
@section('title', 'Service AC - Pemesanan Jasa Service AC')

@section('content')
<section class="hero mb-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-6 position-relative" style="z-index:1">
            <span class="hero-badge"><i class="bi bi-patch-check-fill"></i> Teknisi berpengalaman</span>
            <h1 class="display-5 mb-3">Service AC cepat, rapi, dan terpercaya</h1>
            <p class="lead mb-4">Pesan cuci AC, isi freon, atau bongkar pasang dari rumah. Teknisi datang sesuai jadwal Anda.</p>
            @guest
                <a href="{{ route('register') }}" class="btn btn-light btn-lg me-2">Daftar Sekarang</a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Login</a>
            @else
                <a href="{{ auth()->user()->isAdmin() ? route('admin.users.index') : route('pesanan.index') }}" class="btn btn-light btn-lg">Buka Dashboard</a>
            @endguest
        </div>
        <div class="col-lg-6">
            {{-- Multimedia: video --}}
            <video class="w-100" controls preload="metadata" poster="{{ asset('img/cuci-ac.svg') }}">
                <source src="{{ asset('video/profil.mp4') }}" type="video/mp4">
                Browser Anda tidak mendukung video.
            </video>
        </div>
    </div>
</section>

<section class="mb-5">
    <div class="text-center mb-4">
        <h2 class="section-title">Layanan Kami</h2>
        <p class="section-sub mb-0">Pilih layanan sesuai kebutuhan AC Anda</p>
    </div>
    <div class="row g-4">
        @foreach($services as $service)
            <div class="col-md-4">
                <div class="card service-card h-100 hover-lift">
                    {{-- Multimedia: gambar --}}
                    <img src="{{ asset($service->image) }}" class="card-img-top" alt="{{ $service->name }}">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold">{{ $service->name }}</h5>
                        <p class="card-text text-muted">{{ $service->description }}</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 px-4 pb-4 pt-0">
                        <span class="price-tag">Rp {{ number_format($service->price, 0, ',', '.') }} / unit</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="mb-5">
    <div class="text-center mb-4">
        <h2 class="section-title">Cara Pemesanan</h2>
        <p class="section-sub mb-0">Empat langkah mudah</p>
    </div>
    <div class="row g-4">
        @foreach([
            ['bi-person-plus', 'Daftar Akun', 'Isi data diri, lalu tunggu verifikasi admin.'],
            ['bi-calendar-check', 'Pesan Jasa', 'Pilih layanan, tanggal, dan jumlah unit AC.'],
            ['bi-credit-card', 'Bayar', 'Transfer setelah pesanan diterima, unggah buktinya.'],
            ['bi-tools', 'Teknisi Datang', 'Teknisi mengerjakan AC sesuai jadwal.'],
        ] as [$icon, $title, $text])
            <div class="col-6 col-lg-3">
                <div class="card step-card h-100 hover-lift">
                    <div class="step-icon"><i class="bi {{ $icon }}"></i></div>
                    <h6 class="fw-bold">{{ $title }}</h6>
                    <p class="small text-muted mb-0">{{ $text }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section>
    <h2 class="section-title mb-3">Pengumuman Terbaru</h2>
    @forelse($announcements as $a)
        <div class="card announce-card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between flex-wrap">
                    <h6 class="fw-bold mb-1"><i class="bi bi-megaphone text-primary"></i> {{ $a->title }}</h6>
                    <small class="text-muted">{{ $a->created_at->format('d M Y') }}</small>
                </div>
                <p class="mb-0 text-muted">{{ $a->content }}</p>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada pengumuman.</p>
    @endforelse
</section>
@endsection