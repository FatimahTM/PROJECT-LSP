@extends('layouts.app')
@section('title', 'Verifikasi Pesanan')

@section('content')
<h1 class="h4 mb-3">Verifikasi Pemesanan Jasa Service</h1>
@php
    $colors = ['menunggu' => 'warning', 'diterima' => 'success', 'ditolak' => 'danger', 'selesai' => 'primary'];
    // Waktu disimpan dalam UTC, ditampilkan dalam WIB
    $wib = fn ($d, $f) => $d->timezone('Asia/Jakarta')->locale('id')->translatedFormat($f);
@endphp
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Pelanggan</th><th>Layanan</th><th>Tanggal</th><th>Unit</th><th>Total</th><th>Alamat</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($orders as $o)
                <tr>
                    <td>{{ $o->id }}</td>
                    <td>{{ $o->user->name }}</td>
                    <td>{{ $o->service->name }}</td>
                    <td>{{ $o->service_date->format('d M Y') }}</td>
                    <td>{{ $o->quantity }}</td>
                    <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                    <td>{{ $o->address }}</td>
                    <td>
                        <span class="badge text-bg-{{ $colors[$o->status] }}">{{ ucfirst($o->status) }}</span>
                        @if($o->completed_at)
                            <br><small class="text-muted">Dikonfirmasi pelanggan<br>{{ $wib($o->completed_at, 'd M Y, H:i') }} WIB</small>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        @if($o->status === 'menunggu')
                            <form method="POST" action="{{ route('admin.orders.update', $o) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="diterima">
                                <button class="btn btn-sm btn-success">Terima</button>
                            </form>
                            <form method="POST" action="{{ route('admin.orders.update', $o) }}" class="d-inline" data-confirm="Tolak pesanan #{{ $o->id }}?">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="ditolak">
                                <button class="btn btn-sm btn-danger">Tolak</button>
                            </form>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection
