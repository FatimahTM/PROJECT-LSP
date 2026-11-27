@extends('layouts.app')
@section('title', 'Verifikasi Pembayaran')

@section('content')
@php
    // Waktu disimpan dalam UTC, ditampilkan dalam WIB
    $wib = fn ($d, $f) => $d->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat($f);
@endphp
<div class="page-head">
    <div>
        <h1>Verifikasi Pembayaran</h1>
        <p>Periksa bukti transfer pelanggan. Klik foto untuk memperbesar.</p>
    </div>
    <div class="filter-chips">
        <button class="active" data-f="all">Semua</button>
        <button data-f="menunggu">Menunggu</button>
        <button data-f="diterima">Diterima</button>
        <button data-f="ditolak">Ditolak</button>
    </div>
</div>

<div class="stat-row">
    <div class="stat"><small>Total pembayaran</small><b>{{ $stats['total'] }}</b></div>
    <div class="stat {{ $stats['menunggu'] > 0 ? 'hot' : '' }}"><small>Perlu dicek</small><b>{{ $stats['menunggu'] }}</b></div>
    <div class="stat"><small>Diterima</small><b>{{ $stats['diterima'] }}</b></div>
    <div class="stat dk"><small>Dana diterima</small><b>Rp {{ number_format($stats['dana'], 0, ',', '.') }}</b></div>
</div>

@forelse($payments as $p)
    <div class="list-card order-card" data-status="{{ $p->status }}">
        <div class="oc-main">
            <a href="#" data-bs-toggle="modal" data-bs-target="#proofModal"
               data-src="{{ asset('storage/'.$p->proof) }}" data-title="Bukti pembayaran #{{ $p->id }}">
                <img class="oc-photo proof-thumb" src="{{ asset('storage/'.$p->proof) }}" alt="Bukti transfer">
            </a>
            <div class="oc-body">
                <div class="oc-top">
                    <span class="oc-no">PEMBAYARAN #{{ $p->id }}</span>
                    <span class="status-chip st-{{ $p->status }}">{{ ucfirst($p->status) }}</span>
                </div>
                <h3>Pesanan #{{ $p->order->id }} <small>{{ $p->order->service->name }}</small></h3>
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
            <div class="oc-price">
                <small>JUMLAH</small>
                Rp {{ number_format($p->amount, 0, ',', '.') }}
            </div>
        </div>

        @if($p->status === 'menunggu')
            <div class="oc-foot">
                <form method="POST" action="{{ route('admin.payments.update', $p) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="diterima">
                    <button class="btn btn-accept">Terima Pembayaran</button>
                </form>
                <form method="POST" action="{{ route('admin.payments.update', $p) }}" data-confirm="Tolak pembayaran #{{ $p->id }}?">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="ditolak">
                    <button class="btn btn-reject">Tolak</button>
                </form>
            </div>
        @endif
    </div>
@empty
    <div class="empty-state"><i class="bi bi-wallet2"></i>Belum ada pembayaran.</div>
@endforelse
<div class="empty-state" id="filter-empty" style="display:none"><i class="bi bi-funnel"></i>Tidak ada data untuk filter ini.</div>

<div class="mt-3">{{ $payments->links('pagination::bootstrap-5') }}</div>

{{-- Jendela pratinjau bukti transfer --}}
<div class="modal fade" id="proofModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:24px;overflow:hidden">
            <div class="modal-header">
                <h5 class="modal-title" id="proofTitle">Bukti Transfer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center">
                <img id="proofImg" src="" class="img-fluid rounded" alt="Bukti transfer">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Isi jendela pratinjau dengan foto bukti yang diklik
    document.getElementById('proofModal').addEventListener('show.bs.modal', function (e) {
        var t = e.relatedTarget;
        document.getElementById('proofImg').src = t.dataset.src;
        document.getElementById('proofTitle').textContent = t.dataset.title;
    });
</script>
@endpush
