@extends('layouts.app')
@section('title', 'Pesan Jasa Service')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Pesan Jasa Service</h1>
                <form method="POST" action="{{ route('pesanan.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="service_id">Jenis layanan</label>
                        <select name="service_id" id="service_id" class="form-select" required>
                            <option value="">-- pilih --</option>
                            @foreach($services as $s)
                                <option value="{{ $s->id }}" data-price="{{ $s->price }}" @selected(old('service_id') == $s->id)>
                                    {{ $s->name }} - Rp {{ number_format($s->price, 0, ',', '.') }}/unit
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="service_date">Tanggal service</label>
                            <input type="date" id="service_date" name="service_date" min="{{ date('Y-m-d') }}" value="{{ old('service_date') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="quantity">Jumlah unit AC</label>
                            <input type="number" id="quantity" name="quantity" min="1" max="20" value="{{ old('quantity', 1) }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="address">Alamat service</label>
                        <textarea id="address" name="address" rows="2" class="form-control" required>{{ old('address', $user->address) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="note">Catatan (opsional)</label>
                        <textarea id="note" name="note" rows="2" class="form-control">{{ old('note') }}</textarea>
                    </div>
                    <p class="fw-bold">Perkiraan total: <span id="total">Rp 0</span></p>
                    <button class="btn btn-primary">Kirim Pesanan</button>
                    <a href="{{ route('pesanan.index') }}" class="btn btn-link">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const sel = document.getElementById('service_id');
    const qty = document.getElementById('quantity');
    const out = document.getElementById('total');
    function hitung() {
        const price = Number(sel.selectedOptions[0]?.dataset.price || 0);
        out.textContent = 'Rp ' + (price * Number(qty.value || 0)).toLocaleString('id-ID');
    }
    sel.addEventListener('change', hitung);
    qty.addEventListener('input', hitung);
    hitung();
</script>
@endpush
