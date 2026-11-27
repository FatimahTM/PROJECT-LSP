@extends('layouts.app')
@section('title', 'Verifikasi Pesanan')

@section('content')
@php
    // Waktu disimpan dalam UTC, ditampilkan dalam WIB
    $wib = fn ($d, $f) => $d->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat($f);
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

<div class="stat-row">
    <div class="stat"><small>Total pesanan</small><b>{{ $stats['total'] }}</b></div>
    <div class="stat {{ $stats['menunggu'] > 0 ? 'hot' : '' }}"><small>Perlu diverifikasi</small><b>{{ $stats['menunggu'] }}</b></div>
    <div class="stat"><small>Sedang dikerjakan</small><b>{{ $stats['diterima'] }}</b></div>
    <div class="stat"><small>Selesai</small><b>{{ $stats['selesai'] }}</b></div>
</div>

@forelse($orders as $o)
    <div class="list-card order-card" data-status="{{ $o->status }}">
        <div class="oc-main">
            {{-- Multimedia: foto layanan --}}
            <img class="oc-photo" src="{{ asset($o->service->image) }}" alt="{{ $o->service->name }}">
            <div class="oc-body">
                <div class="oc-top">
                    <span class="oc-no">PESANAN #{{ $o->id }}</span>
                    <span class="status-chip st-{{ $o->status }}">{{ ucfirst($o->status) }}</span>
                </div>
                <h3>{{ $o->service->name }} <small>&times; {{ $o->quantity }} unit</small></h3>
                <div class="lc-meta"><i class="bi bi-person"></i>{{ $o->user->name }} &middot; {{ $o->user->phone }}</div>
                <div class="lc-meta"><i class="bi bi-calendar-event"></i>{{ $o->service_date->format('d M Y') }} &nbsp;<i class="bi bi-geo-alt"></i>{{ $o->address }}</div>
                @if($o->completed_at)
                    <div class="lc-meta"><i class="bi bi-check2-circle"></i>Dikonfirmasi pelanggan {{ $wib($o->completed_at, 'd M Y, H:i') }} WIB</div>
                @endif
            </div>
            <div class="oc-price">
                <small>TOTAL</small>
                Rp {{ number_format($o->total, 0, ',', '.') }}
            </div>
        </div>

        @include('partials.order-track', ['o' => $o])

        @if($o->status === 'menunggu')
            <div class="oc-foot">
                <form method="POST" action="{{ route('admin.orders.update', $o) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="diterima">
                    <button class="btn btn-accept">Terima Pesanan</button>
                </form>
                <form method="POST" action="{{ route('admin.orders.update', $o) }}" data-confirm="Tolak pesanan #{{ $o->id }}?">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="ditolak">
                    <button class="btn btn-reject">Tolak</button>
                </form>
            </div>
        @endif
        @if($o->status === 'ditolak')
            <div class="oc-foot">
                <form method="POST" action="{{ route('admin.orders.destroy', $o) }}" data-confirm="Hapus pesanan #{{ $o->id }}? Data tidak bisa dikembalikan.">
                    @csrf @method('DELETE')
                    <button class="btn btn-reject">Hapus Pesanan</button>
                </form>
            </div>
        @endif
    </div>
@empty
    <div class="empty-state"><i class="bi bi-clipboard-check"></i>Belum ada pesanan.</div>
@endforelse
<div class="empty-state" id="filter-empty" style="display:none"><i class="bi bi-funnel"></i>Tidak ada data untuk filter ini.</div>

<div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection
