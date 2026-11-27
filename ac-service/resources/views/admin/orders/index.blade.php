@extends('layouts.app')
@section('title', 'Verifikasi Pesanan')

@section('content')
@php
    // Waktu disimpan dalam UTC, ditampilkan dalam WIB
    $wib = fn ($d, $f) => $d->timezone('Asia/Jakarta')->locale('id')->translatedFormat($f);
@endphp
<div class="page-head">
    <div>
        <h1>Verifikasi Pesanan</h1>
        <p>Terima atau tolak pemesanan jasa service.</p>
    </div>
    <div class="filter-chips">
        <button class="active" data-f="all">Semua</button>
        <button data-f="menunggu">Menunggu</button>
        <button data-f="diterima">Diterima</button>
        <button data-f="selesai">Selesai</button>
        <button data-f="ditolak">Ditolak</button>
    </div>
</div>

@forelse($orders as $o)
    <div class="list-card" data-status="{{ $o->status }}">
        <div class="avatar-lg"><i class="bi bi-wrench-adjustable"></i></div>
        <div class="lc-body">
            <div class="lc-title">#{{ $o->id }} &middot; {{ $o->service->name }} <span class="text-muted fw-normal">&times; {{ $o->quantity }} unit</span></div>
            <div class="lc-meta"><i class="bi bi-person"></i>{{ $o->user->name }}</div>
            <div class="lc-meta"><i class="bi bi-calendar-event"></i>{{ $o->service_date->format('d M Y') }} &nbsp;<i class="bi bi-geo-alt"></i>{{ $o->address }}</div>
        </div>
        <div class="lc-side">
            <div class="lc-price">Rp {{ number_format($o->total, 0, ',', '.') }}</div>
            <span class="status-chip st-{{ $o->status }}">{{ ucfirst($o->status) }}</span>
            @if($o->completed_at)
                <small class="text-muted">Dikonfirmasi pelanggan<br>{{ $wib($o->completed_at, 'd M Y, H:i') }} WIB</small>
            @endif
            @if($o->status === 'menunggu')
                <div class="lc-actions">
                    <form method="POST" action="{{ route('admin.orders.update', $o) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="diterima">
                        <button class="btn btn-accept">Terima</button>
                    </form>
                    <form method="POST" action="{{ route('admin.orders.update', $o) }}" data-confirm="Tolak pesanan #{{ $o->id }}?">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="ditolak">
                        <button class="btn btn-reject">Tolak</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@empty
    <div class="empty-state"><i class="bi bi-clipboard-check"></i>Belum ada pesanan.</div>
@endforelse
<div class="empty-state" id="filter-empty" style="display:none"><i class="bi bi-funnel"></i>Tidak ada data untuk filter ini.</div>

<div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection
