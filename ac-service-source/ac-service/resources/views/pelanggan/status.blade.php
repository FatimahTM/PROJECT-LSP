@extends('layouts.app')
@section('title', 'Status Akun')

@php
    $badge = ['menunggu' => 'warning', 'diterima' => 'success', 'ditolak' => 'danger'][$user->status];
@endphp

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h1 class="h4">Status Pendaftaran Akun</h1>
        <p class="mb-1">Nama: <strong>{{ $user->name }}</strong></p>
        <p class="mb-3">Email: <strong>{{ $user->email }}</strong></p>
        <p>Status: <span class="badge text-bg-{{ $badge }} fs-6">{{ ucfirst($user->status) }}</span></p>

        @if($user->status === 'menunggu')
            <div class="alert alert-warning mb-0">Akun Anda sedang diverifikasi admin. Fitur pemesanan terbuka setelah akun diterima.</div>
        @elseif($user->status === 'ditolak')
            <div class="alert alert-danger mb-0">Pendaftaran Anda ditolak. Silakan hubungi admin.</div>
        @else
            <a href="{{ route('pesanan.create') }}" class="btn btn-primary">Pesan Jasa Service</a>
        @endif
    </div>
</div>
@endsection
