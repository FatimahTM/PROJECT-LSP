@extends('layouts.app')
@section('title', 'Service AC - Pemesanan Jasa Service AC')

@section('content')
<div class="p-4 p-md-5 mb-4 bg-white rounded-3 shadow-sm">
    <div class="row align-items-center g-4">
        <div class="col-md-6">
            <h1 class="display-6 fw-bold">Service AC cepat, rapi, bergaransi</h1>
            <p class="lead">Pesan jasa cuci AC, isi freon, dan bongkar pasang dari rumah. Teknisi datang sesuai jadwal Anda.</p>
            @guest
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Daftar Sekarang</a>
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">Login</a>
            @endguest
        </div>
        <div class="col-md-6">
            {{-- Multimedia: video --}}
            <video class="w-100 rounded" controls preload="metadata" poster="{{ asset('img/cuci-ac.svg') }}">
                <source src="{{ asset('video/profil.mp4') }}" type="video/mp4">
                Browser Anda tidak mendukung video.
            </video>
        </div>
    </div>
</div>

<h2 class="h4 mb-3">Layanan Kami</h2>
<div class="row g-3 mb-4">
    @foreach($services as $service)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                {{-- Multimedia: gambar --}}
                <img src="{{ asset($service->image) }}" class="card-img-top" alt="{{ $service->name }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $service->name }}</h5>
                    <p class="card-text">{{ $service->description }}</p>
                </div>
                <div class="card-footer bg-white fw-bold">Rp {{ number_format($service->price, 0, ',', '.') }} / unit</div>
            </div>
        </div>
    @endforeach
</div>

<h2 class="h4 mb-3">Pengumuman Terbaru</h2>
@forelse($announcements as $a)
    <div class="alert alert-info">
        <strong>{{ $a->title }}</strong>
        <div>{{ $a->content }}</div>
        <small class="text-muted">{{ $a->created_at->format('d M Y') }}</small>
    </div>
@empty
    <p class="text-muted">Belum ada pengumuman.</p>
@endforelse
@endsection
