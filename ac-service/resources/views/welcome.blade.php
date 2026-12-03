@extends('layouts.app')
@section('title', 'Service AC - Pemesanan Jasa Service AC')

@section('content')
@php
    $user = auth()->user();
    $orderUrl = ! $user ? route('register') : ($user->isAdmin() ? route('admin.orders.index') : route('pesanan.create'));

    // [label, ikon, tujuan, angka penanda (jumlah yang perlu ditindaklanjuti)]
    if (! $user) {
        // Pengunjung: pintasan ke bagian halaman ini (Daftar/Login sudah ada di atas)
        $quick = [
            ['Layanan & Harga', 'bi-tags', '#layanan', 0],
            ['Cara Memesan', 'bi-list-check', '#cara-pesan', 0],
            ['Pengumuman', 'bi-megaphone', '#pengumuman', 0],
        ];
    } elseif ($user->isAdmin()) {
        $quick = [
            ['Pendaftaran', 'bi-people', route('admin.users.index'), $badges['pendaftaran']],
            ['Pesanan', 'bi-clipboard-check', route('admin.orders.index'), $badges['pesanan']],
            ['Pembayaran', 'bi-wallet2', route('admin.payments.index'), $badges['pembayaran']],
            ['Pengumuman', 'bi-megaphone', route('admin.pengumuman.index'), 0],
        ];
    } else {
        $quick = [
            ['Pesan Baru', 'bi-plus-circle', route('pesanan.create'), 0],
            ['Pesanan Saya', 'bi-clipboard-check', route('pesanan.index'), $badges['pesanan_saya']],
            ['Pengumuman', 'bi-megaphone', route('pengumuman'), 0],
            ['Profil', 'bi-person', route('profil'), 0],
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
            <video class="hero-video" autoplay muted loop playsinline poster="{{ asset('img/cuci-ac.jpg') }}">
                <source src="{{ asset('video/profil.mp4') }}" type="video/mp4">
                Browser Anda tidak mendukung video.
            </video>
        </div>
    </div>
</section>

{{-- Akses cepat --}}
<section class="app-card mb-4">
    <h2 class="section-title">{{ $user ? 'Akses Cepat' : 'Jelajahi' }}</h2>
    <div class="quick-grid">
        @foreach($quick as [$label, $icon, $url, $count])
            <a href="{{ $url }}" class="quick-item">
                <span class="quick-icon">
                    <i class="bi {{ $icon }}"></i>
                    @if($count > 0)
                        <span class="quick-badge" title="{{ $count }} perlu ditindaklanjuti">{{ $count > 99 ? '99+' : $count }}</span>
                    @endif
                </span>
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </div>
</section>

{{-- Layanan --}}
<h2 class="section-title" id="layanan">Layanan Kami</h2>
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
<section class="app-card mb-4" id="cara-pesan">
    <h2 class="section-title">Cara Memesan</h2>
    <div class="steps">
        <div><b>1</b><span>Daftar &amp; tunggu akun diterima admin</span></div>
        <div><b>2</b><span>Pesan layanan, pilih tanggal</span></div>
        <div><b>3</b><span>Konfirmasi pembayaran</span></div>
        <div><b>4</b><span>Teknisi datang &amp; konfirmasi selesai</span></div>
    </div>
</section>

{{-- Pengumuman --}}
<h2 class="section-title" id="pengumuman">Pengumuman Terbaru</h2>
@if($announcements->isEmpty())
    <p class="text-muted">Belum ada pengumuman.</p>
@else
    <div class="announce-grid">
        @foreach($announcements as $a)
            <div class="info-card announce-card">
                {{-- Gambar mengikuti bentuk ikon; tanpa gambar tampil ikon megaphone --}}
                @if($a->image)
                    <img src="{{ $a->image_url }}" class="info-icon announce-icon-img" alt="{{ $a->title }}" data-zoom="{{ $a->title }}" title="Klik untuk memperbesar">
                @else
                    <span class="info-icon"><i class="bi bi-megaphone"></i></span>
                @endif
                <div class="announce-body">
                    <strong>{{ $a->title }}</strong>
                    <p title="{{ $a->content }}">{{ $a->content }}</p>
                    <small class="text-muted">{{ $a->created_at->format('d M Y') }}</small>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
