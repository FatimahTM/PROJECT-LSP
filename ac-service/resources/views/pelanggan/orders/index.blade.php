@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
@php
    // Waktu disimpan dalam UTC, ditampilkan dalam WIB
    $wib = fn ($d, $f) => $d->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat($f);
@endphp

<div class="page-head">
    <div>
        <h1>Pesanan Saya</h1>
        <p>Pantau status pesanan dan pembayaran Anda.</p>
    </div>
    <a href="{{ route('pesanan.create') }}" class="btn btn-main"><i class="bi bi-plus-lg"></i> Pesan Baru</a>
</div>

<div class="stat-row">
    <div class="stat"><small>Total pesanan</small><b>{{ $stats['total'] }}</b></div>
    <div class="stat"><small>Sedang berjalan</small><b>{{ $stats['aktif'] }}</b></div>
    <div class="stat"><small>Selesai</small><b>{{ $stats['selesai'] }}</b></div>
    <div class="stat dk"><small>Total belanja</small><b>Rp {{ number_format($stats['belanja'], 0, ',', '.') }}</b></div>
</div>

<div class="filter-chips mb-3">
    <button class="active" data-f="all">Semua</button>
    <button data-f="menunggu">Menunggu</button>
    <button data-f="diterima">Diterima</button>
    <button data-f="selesai">Selesai</button>
    <button data-f="ditolak">Ditolak</button>
</div>

@forelse($orders as $o)
    @php $pay = $o->payments->sortByDesc('id')->first(); @endphp

    <div class="list-card order-card" data-status="{{ $o->status }}">
        <div class="oc-main">
            {{-- Multimedia: foto layanan --}}
            <img class="oc-photo" src="{{ asset($o->service->image) }}" alt="{{ $o->service->name }}">
            <div class="oc-body">
                <div class="oc-top">
                    <span class="oc-no">PESANAN #{{ $o->id }}</span>
                    <span class="status-chip st-{{ $o->status }}">{{ ucfirst($o->status) }}</span>
                    @if($pay)
                        <span class="status-chip st-{{ $pay->status }}">Bayar {{ $pay->status }}</span>
                    @else
                        <span class="status-chip st-belum">Belum bayar</span>
                    @endif
                </div>
                <h3>{{ $o->service->name }} <small>&times; {{ $o->quantity }} unit</small></h3>
                <div class="lc-meta"><i class="bi bi-calendar-event"></i>{{ $o->service_date->format('d M Y') }}</div>
                <div class="lc-meta"><i class="bi bi-geo-alt"></i>{{ $o->address }}</div>
                @if($o->completed_at)
                    <div class="lc-meta"><i class="bi bi-check2-circle"></i>Selesai {{ $wib($o->completed_at, 'd M Y, H:i') }} WIB</div>
                @endif
            </div>
            <div class="oc-price">
                <small>TOTAL</small>
                Rp {{ number_format($o->total, 0, ',', '.') }}
            </div>
        </div>

        @include('partials.order-track', ['o' => $o])

        @if($o->canBePaid() || $o->canBeCompleted() || $o->canBeCancelled())
            <div class="oc-foot">
                @if($o->canBePaid())
                    <a href="{{ route('pembayaran.create', $o) }}" class="btn btn-accept">Konfirmasi Bayar</a>
                @endif
                @if($o->canBeCompleted())
                    <form method="POST" action="{{ route('pesanan.selesai', $o) }}" data-confirm="Teknisi sudah datang dan pekerjaan sudah selesai?">
                        @csrf @method('PATCH')
                        <button class="btn btn-main">Konfirmasi Selesai</button>
                    </form>
                @endif
                @if($o->canBeCancelled())
                    <form method="POST" action="{{ route('pesanan.batal', $o) }}" data-confirm="Batalkan pesanan #{{ $o->id }}? Pesanan akan dihapus.">
                        @csrf @method('DELETE')
                        <button class="btn btn-reject">Batalkan Pesanan</button>
                    </form>
                @endif
            </div>
        @endif
    </div>
@empty
    <div class="empty-state"><i class="bi bi-clipboard-check"></i>Belum ada pesanan.</div>
@endforelse
<div class="empty-state" id="filter-empty" style="display:none"><i class="bi bi-funnel"></i>Tidak ada data untuk filter ini.</div>

<div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection
