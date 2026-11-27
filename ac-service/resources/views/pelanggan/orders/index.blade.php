@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Pesanan Saya</h1>
    <a href="{{ route('pesanan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Pesan Baru</a>
</div>

@php
    $colors = ['menunggu' => 'warning', 'diterima' => 'success', 'ditolak' => 'danger', 'selesai' => 'primary'];
    // Waktu disimpan dalam UTC, ditampilkan dalam WIB
    $wib = fn ($d, $f) => $d->timezone('Asia/Jakarta')->locale('id')->translatedFormat($f);
@endphp
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Layanan</th><th>Tanggal</th><th>Unit</th><th>Total</th>
                    <th>Status Pesanan</th><th>Status Bayar</th><th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($orders as $o)
                @php $pay = $o->payments->sortByDesc('id')->first(); @endphp
                <tr>
                    <td>{{ $o->id }}</td>
                    <td>{{ $o->service->name }}</td>
                    <td>{{ $o->service_date->format('d M Y') }}</td>
                    <td>{{ $o->quantity }}</td>
                    <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge text-bg-{{ $colors[$o->status] }}">{{ ucfirst($o->status) }}</span>
                        @if($o->completed_at)
                            <br><small class="text-muted">{{ $wib($o->completed_at, 'd M Y, H:i') }} WIB</small>
                        @endif
                    </td>
                    <td>
                        @if($pay)
                            <span class="badge text-bg-{{ $colors[$pay->status] }}">{{ ucfirst($pay->status) }}</span>
                        @else
                            <span class="text-muted">Belum bayar</span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        @if($o->canBePaid())
                            <a href="{{ route('pembayaran.create', $o) }}" class="btn btn-sm btn-success">Konfirmasi Bayar</a>
                        @endif
                        @if($o->canBeCompleted())
                            <form method="POST" action="{{ route('pesanan.selesai', $o) }}" class="d-inline" data-confirm="Teknisi sudah datang dan pekerjaan sudah selesai?">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-primary">Konfirmasi Selesai</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection
