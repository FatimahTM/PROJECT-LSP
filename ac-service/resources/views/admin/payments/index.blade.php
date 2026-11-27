@extends('layouts.app')
@section('title', 'Verifikasi Pembayaran')

@section('content')
<h1 class="h4 mb-3">Verifikasi Pembayaran</h1>
@php
    $colors = ['menunggu' => 'warning', 'diterima' => 'success', 'ditolak' => 'danger'];
    // Laravel menyimpan waktu dalam UTC, jadi diubah ke WIB saat ditampilkan
    $tgl = fn ($d) => $d->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y');
    $jam = fn ($d) => $d->timezone('Asia/Jakarta')->format('H:i') . ' WIB';
@endphp
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Pesanan</th><th>Pelanggan</th><th>Bank / Pemilik</th><th>Jumlah</th><th>Bukti</th>
                    <th>Tgl Bayar</th><th>Status</th><th>Tgl Verifikasi</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($payments as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>#{{ $p->order->id }} - {{ $p->order->service->name }}</td>
                    <td>{{ $p->order->user->name }}</td>
                    <td>{{ $p->bank_name }}<br><small class="text-muted">{{ $p->account_name }}</small></td>
                    <td>Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ asset('storage/'.$p->proof) }}" target="_blank">
                            <img src="{{ asset('storage/'.$p->proof) }}" alt="Bukti transfer" width="70" class="img-thumbnail">
                        </a>
                    </td>
                    <td class="text-nowrap">{{ $tgl($p->created_at) }}<br><small class="text-muted">{{ $jam($p->created_at) }}</small></td>
                    <td><span class="badge text-bg-{{ $colors[$p->status] }}">{{ ucfirst($p->status) }}</span></td>
                    <td class="text-nowrap">
                        @if($p->status === 'menunggu')
                            <small class="text-muted">Belum diverifikasi</small>
                        @else
                            {{ $tgl($p->updated_at) }}<br><small class="text-muted">{{ $jam($p->updated_at) }}</small>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        @if($p->status === 'menunggu')
                            <form method="POST" action="{{ route('admin.payments.update', $p) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="diterima">
                                <button class="btn btn-sm btn-success">Terima</button>
                            </form>
                            <form method="POST" action="{{ route('admin.payments.update', $p) }}" class="d-inline" data-confirm="Tolak pembayaran #{{ $p->id }}?">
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
                <tr><td colspan="10" class="text-center text-muted py-4">Belum ada pembayaran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $payments->links('pagination::bootstrap-5') }}</div>
@endsection