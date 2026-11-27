@extends('layouts.app')
@section('title', 'Verifikasi Pembayaran')

@section('content')
@php
    // Waktu disimpan dalam UTC, ditampilkan dalam WIB
    $wib = fn ($d, $f) => $d->timezone('Asia/Jakarta')->locale('id')->translatedFormat($f);
@endphp
<div class="page-head">
    <div>
        <h1>Verifikasi Pembayaran</h1>
        <p>Periksa bukti transfer pelanggan.</p>
    </div>
    <div class="filter-chips">
        <button class="active" data-f="all">Semua</button>
        <button data-f="menunggu">Menunggu</button>
        <button data-f="diterima">Diterima</button>
        <button data-f="ditolak">Ditolak</button>
    </div>
</div>

@forelse($payments as $p)
    <div class="list-card" data-status="{{ $p->status }}">
        <a href="{{ asset('storage/'.$p->proof) }}" target="_blank" title="Lihat bukti transfer">
            <img class="thumb-lg" src="{{ asset('storage/'.$p->proof) }}" alt="Bukti transfer">
        </a>
        <div class="lc-body">
            <div class="lc-title">#{{ $p->id }} &middot; Pesanan #{{ $p->order->id }} - {{ $p->order->service->name }}</div>
            <div class="lc-meta"><i class="bi bi-person"></i>{{ $p->order->user->name }}</div>
            <div class="lc-meta"><i class="bi bi-bank"></i>{{ strtoupper($p->bank_name) }} &middot; a.n. {{ $p->account_name }}</div>
            <div class="lc-meta"><i class="bi bi-clock"></i>Bayar: {{ $wib($p->created_at, 'd M Y, H:i') }} WIB
                @if($p->status === 'menunggu')
                    &nbsp;<i class="bi bi-hourglass-split"></i>Belum diverifikasi
                @else
                    &nbsp;<i class="bi bi-check2-circle"></i>Verifikasi: {{ $wib($p->updated_at, 'd M Y, H:i') }} WIB
                @endif
            </div>
        </div>
        <div class="lc-side">
            <div class="lc-price">Rp {{ number_format($p->amount, 0, ',', '.') }}</div>
            <span class="status-chip st-{{ $p->status }}">{{ ucfirst($p->status) }}</span>
            @if($p->status === 'menunggu')
                <div class="lc-actions">
                    <form method="POST" action="{{ route('admin.payments.update', $p) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="diterima">
                        <button class="btn btn-accept">Terima</button>
                    </form>
                    <form method="POST" action="{{ route('admin.payments.update', $p) }}" data-confirm="Tolak pembayaran #{{ $p->id }}?">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="ditolak">
                        <button class="btn btn-reject">Tolak</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@empty
    <div class="empty-state"><i class="bi bi-wallet2"></i>Belum ada pembayaran.</div>
@endforelse
<div class="empty-state" id="filter-empty" style="display:none"><i class="bi bi-funnel"></i>Tidak ada data untuk filter ini.</div>

<div class="mt-3">{{ $payments->links('pagination::bootstrap-5') }}</div>
@endsection
