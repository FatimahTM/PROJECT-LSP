@extends('layouts.app')
@section('title', 'Service AC - Pemesanan Jasa Service AC')

@section('content')
@php
    $user = auth()->user();
    $orderUrl = ! $user ? route('register') : ($user->isAdmin() ? route('admin.orders.index') : route('pesanan.create'));

    if (! $user) {
        $quick = [
            ['Daftar', 'bi-person-plus', route('register')],
            ['Login', 'bi-box-arrow-in-right', route('login')],
        ];
    } elseif ($user->isAdmin()) {
        $quick = [
            ['Pendaftaran', 'bi-people', route('admin.users.index')],
            ['Pesanan', 'bi-clipboard-check', route('admin.orders.index')],
            ['Pembayaran', 'bi-wallet2', route('admin.payments.index')],
            ['Pengumuman', 'bi-megaphone', route('admin.pengumuman.index')],
        ];
    } else {
        $quick = [
            ['Pesan Baru', 'bi-plus-circle', route('pesanan.create')],
            ['Pesanan Saya', 'bi-clipboard-check', route('pesanan.index')],
            ['Pengumuman', 'bi-megaphone', route('pengumuman')],
            ['Profil', 'bi-person', route('profil')],
        ];
    }
@endphp

<p class="greet mb-1">{{ $user ? 'Halo,' : 'Selamat datang di' }}</p>
<h1 class="greet-name mb-3">{{ $user ? $user->name : 'Service AC' }}</h1>

{{-- Kartu utama navy + video --}}
<section class="hero-navy mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-6">
            <span class="chip-light mb-3"><i class="bi bi-patch-check"></i> Teknisi berpengalaman</span>
            <h2 class="hero-title">Service AC cepat, rapi, bergaransi</h2>
            <p class="hero-sub">Pesan cuci AC, isi freon, dan bongkar pasang dari rumah. Teknisi datang sesuai jadwal Anda.</p>
            @guest
                <a href="{{ route('register') }}" class="btn btn-white">Daftar Sekarang <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('login') }}" class="btn btn-ghost">Login</a>
            @else
                <a href="{{ $orderUrl }}" class="btn btn-white">{{ $user->isAdmin() ? 'Kelola Pesanan' : 'Pesan Layanan' }} <i class="bi bi-arrow-right"></i></a>
            @endguest
        </div>
        <div class="col-lg-6">
            {{-- Multimedia: video --}}
            <video class="hero-video" autoplay muted loop playsinline poster="{{ asset('img/cuci-ac.svg') }}">
                <source src="{{ asset('video/profil.mp4') }}" type="video/mp4">
                Browser Anda tidak mendukung video.
            </video>
        </div>
    </div>
</section>

{{-- Akses cepat --}}
<section class="app-card mb-4">
    <h2 class="section-title">Akses Cepat</h2>
    <div class="quick-grid">
        @foreach($quick as [$label, $icon, $url])
            <a href="{{ $url }}" class="quick-item">
                <span class="quick-icon"><i class="bi {{ $icon }}"></i></span>
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </div>
</section>

{{-- Layanan --}}
<h2 class="section-title">Layanan Kami</h2>
<div class="row g-3 mb-4">
    @foreach($services as $service)
        <div class="col-md-4">
            <a href="{{ $orderUrl }}" class="service-tile">
                {{-- Multimedia: gambar --}}
                <img src="{{ asset($service->image) }}" alt="{{ $service->name }}">
                <span class="tile-go"><i class="bi bi-arrow-right"></i></span>
                <div class="tile-body">
                    <h3>{{ $service->name }}</h3>
                    <p>{{ $service->description }}</p>
                    <strong>Rp {{ number_format($service->price, 0, ',', '.') }} <small>/ unit</small></strong>
                </div>
            </a>
        </div>
    @endforeach
</div>

{{-- Cara pemesanan --}}
<section class="app-card mb-4">
    <h2 class="section-title">Cara Memesan</h2>
    <div class="steps">
        <div><b>1</b><span>Daftar &amp; tunggu akun diterima admin</span></div>
        <div><b>2</b><span>Pesan layanan, pilih tanggal</span></div>
        <div><b>3</b><span>Konfirmasi pembayaran</span></div>
        <div><b>4</b><span>Teknisi datang &amp; konfirmasi selesai</span></div>
    </div>
</section>

{{-- Pengumuman --}}
<h2 class="section-title">Pengumuman Terbaru</h2>
@forelse($announcements as $a)
    <div class="info-card mb-2">
        <span class="info-icon"><i class="bi bi-megaphone"></i></span>
        <div>
            <strong>{{ $a->title }}</strong>
            <div>{{ $a->content }}</div>
            <small class="text-muted">{{ $a->created_at->format('d M Y') }}</small>
        </div>
    </div>
@empty
    <p class="text-muted">Belum ada pengumuman.</p>
@endforelse
@endsection
