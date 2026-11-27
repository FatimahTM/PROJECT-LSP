@extends('layouts.app')
@section('title', 'Konfirmasi Pembayaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Konfirmasi Pembayaran Pesanan #{{ $order->id }}</h1>
                <p>Layanan: <strong>{{ $order->service->name }}</strong> ({{ $order->quantity }} unit)</p>
                <p>Total yang harus dibayar: <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></p>
                <div class="alert alert-secondary small">Transfer ke rekening BCA 1234567890 a.n. Service AC, lalu unggah bukti transfer.</div>

                <form method="POST" action="{{ route('pembayaran.store', $order) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="bank_name">Bank pengirim</label>
                        <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="account_name">Nama pemilik rekening</label>
                        <input type="text" id="account_name" name="account_name" value="{{ old('account_name') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="proof">Bukti transfer (JPG/PNG, maks. 2 MB)</label>
                        <input type="file" id="proof" name="proof" accept="image/png,image/jpeg" class="form-control" required>
                    </div>
                    <button class="btn btn-success">Kirim Konfirmasi</button>
                    <a href="{{ route('pesanan.index') }}" class="btn btn-link">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
