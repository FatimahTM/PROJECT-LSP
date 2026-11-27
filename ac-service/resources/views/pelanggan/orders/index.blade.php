@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
@php
    // Waktu disimpan dalam UTC, ditampilkan dalam WIB
    $wib = fn ($d, $f) => $d->timezone('Asia/Jakarta')->locale('id')->translatedFormat($f);
@endphp
<div class="page-head">
    <div>
        <h1>Pesanan Saya</h1>
        <p>Pantau status pesanan dan pembayaran Anda.</p>
    </div>
    <a href="{{ route('pesanan.create') }}" class="btn btn-main"><i class="bi bi-plus-lg"></i> Pesan Baru</a>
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
    <div class="list-card" data-status="{{ $o->status }}">
        <div class="avatar-lg"><i class="bi bi-snow2"></i></div>
        <div class="lc-body">
            <div class="lc-title">{{ $o->service->name }} <span class="text-muted fw-normal">&times; {{ $o->quantity }} unit</span></div>
            <div class="lc-meta"><i class="bi bi-hash"></i>Pesanan {{ $o->id }} &nbsp;<i class="bi bi-calendar-event"></i>{{ $o->service_date->format('d M Y') }}</div>
            <div class="lc-meta"><i class="bi bi-geo-alt"></i>{{ $o->address }}</div>
            @if($o->completed_at)
                <div class="lc-meta"><i class="bi bi-check2-circle"></i>Selesai {{ $wib($o->completed_at, 'd M Y, H:i') }} WIB</div>
            @endif
        </div>
        <div class="lc-side">
            <div class="lc-price">Rp {{ number_format($o->total, 0, ',', '.') }}</div>
            <div class="d-flex gap-1 flex-wrap justify-content-end">
                <span class="status-chip st-{{ $o->status }}">Pesanan {{ $o->status }}</span>
                @if($pay)
                    <span class="status-chip st-{{ $pay->status }}">Bayar {{ $pay->status }}</span>
                @else
                    <span class="status-chip st-belum">Belum bayar</span>
                @endif
            </div>
            <div class="lc-actions">
                @if($o->canBePaid())
                    <a href="{{ route('pembayaran.create', $o) }}" class="btn btn-accept">Konfirmasi Bayar</a>
                @endif
                @if($o->canBeCompleted())
                    <form method="POST" action="{{ route('pesanan.selesai', $o) }}" data-confirm="Teknisi sudah datang dan pekerjaan sudah selesai?">
                        @csrf @method('PATCH')
                        <button class="btn btn-main">Konfirmasi Selesai</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="empty-state"><i class="bi bi-clipboard-check"></i>Belum ada pesanan.</div>
@endforelse
<div class="empty-state" id="filter-empty" style="display:none"><i class="bi bi-funnel"></i>Tidak ada data untuk filter ini.</div>

<div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection
