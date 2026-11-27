@extends('layouts.app')
@section('title', 'Status Akun')

@section('content')
@php
    $s = $user->status;
    $steps = [
        ['t' => 'Mendaftar',        'd' => 'Akun Anda sudah dibuat.',           'st' => 'done'],
        ['t' => 'Verifikasi admin', 'd' => 'Admin memeriksa data pendaftaran.', 'st' => $s === 'menunggu' ? 'now' : ($s === 'ditolak' ? 'fail' : 'done')],
        ['t' => 'Siap memesan',     'd' => 'Anda bisa memesan jasa service.',   'st' => $s === 'diterima' ? 'done' : 'idle'],
    ];
    $icons = ['done' => 'bi-check-lg', 'now' => 'bi-hourglass-split', 'fail' => 'bi-x-lg', 'idle' => 'bi-lock'];
@endphp

<div class="acc-hero">
    <div class="acc-av">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</div>
    <div class="acc-info">
        <h1>{{ $user->name }}</h1>
        <div class="m"><i class="bi bi-envelope"></i>{{ $user->email }}</div>
        @if($user->phone)
            <div class="m"><i class="bi bi-telephone"></i>{{ $user->phone }}</div>
        @endif
        @if($user->address)
            <div class="m"><i class="bi bi-geo-alt"></i>{{ $user->address }}</div>
        @endif
        <div class="m"><i class="bi bi-calendar-event"></i>Mendaftar {{ $user->created_at->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') }}</div>
    </div>
    <span class="status-chip st-{{ $s }}">{{ ucfirst($s) }}</span>
</div>

<div class="stepper">
    @foreach($steps as $i => $step)
        <div class="acc-step {{ $step['st'] }}">
            <span class="n">{{ $i + 1 }}</span>
            <div class="step-ico"><i class="bi {{ $icons[$step['st']] }}"></i></div>
            <h3>{{ $step['t'] }}</h3>
            <p>{{ $step['d'] }}</p>
        </div>
    @endforeach
</div>

@if($s === 'menunggu')
    <div class="acc-note">
        <i class="bi bi-hourglass-split big" style="color:#9a6700"></i>
        <div class="txt">
            <b>Akun Anda sedang diverifikasi admin</b>
            <span>Fitur pemesanan terbuka setelah akun diterima. Cek halaman ini lagi nanti.</span>
        </div>
        <div class="acts">
            <a href="{{ route('pengumuman') }}" class="btn btn-light-soft">Lihat Pengumuman</a>
        </div>
    </div>
@elseif($s === 'ditolak')
    <div class="acc-note">
        <i class="bi bi-x-circle big" style="color:#b42318"></i>
        <div class="txt">
            <b>Pendaftaran Anda ditolak</b>
            <span>Silakan hubungi admin Service AC untuk informasi lebih lanjut.</span>
        </div>
    </div>
@else
    <div class="acc-note">
        <i class="bi bi-patch-check big" style="color:#157347"></i>
        <div class="txt">
            <b>Akun Anda sudah diterima</b>
            <span>Pilih layanan, tentukan jadwal, lalu konfirmasi pembayaran.</span>
        </div>
        <div class="acts">
            <a href="{{ route('pesanan.create') }}" class="btn btn-main">Pesan Jasa Service</a>
            <a href="{{ route('pesanan.index') }}" class="btn btn-light-soft">Pesanan Saya</a>
        </div>
    </div>
@endif
@endsection
