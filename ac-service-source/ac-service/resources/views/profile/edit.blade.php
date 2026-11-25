@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
@php
    $colors = ['menunggu' => 'warning', 'diterima' => 'success', 'ditolak' => 'danger'];
@endphp
<div class="row g-4">
    {{-- Ringkasan profil --}}
    <div class="col-lg-4">
        <div class="card text-center h-100">
            <div class="card-body p-4">
                <div class="mx-auto mb-3 d-grid text-white fw-bold fs-1"
                     style="width:90px;height:90px;border-radius:50%;place-items:center;background:linear-gradient(135deg,var(--brand),var(--brand-2));">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h1 class="h4 fw-bold mb-1">{{ $user->name }}</h1>
                <p class="text-muted mb-2">{{ $user->email }}</p>
                <span class="badge text-bg-primary">{{ ucfirst($user->role) }}</span>
                <span class="badge text-bg-{{ $colors[$user->status] }}">Akun {{ $user->status }}</span>
                <hr>
                <div class="text-start small">
                    <p class="mb-2"><i class="bi bi-telephone"></i> {{ $user->phone ?: '-' }}</p>
                    <p class="mb-2"><i class="bi bi-geo-alt"></i> {{ $user->address ?: '-' }}</p>
                    <p class="mb-0"><i class="bi bi-calendar3"></i> Bergabung {{ $user->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Form ubah --}}
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold mb-3">Ubah Profil</h2>
                <form method="POST" action="{{ route('profil.update') }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Email (tidak bisa diubah)</label>
                        <input type="text" class="form-control" value="{{ $user->email }}" disabled>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="name">Nama</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="phone">No. HP</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="address">Alamat</label>
                        <textarea id="address" name="address" rows="2" class="form-control" required>{{ old('address', $user->address) }}</textarea>
                    </div>
                    <button class="btn btn-primary">Simpan Profil</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold mb-3">Ubah Password</h2>
                <form method="POST" action="{{ route('profil.password') }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" for="current_password">Password lama</label>
                        <input type="password" id="current_password" name="current_password" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="password">Password baru (min. 6)</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="password_confirmation">Ulangi password baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <button class="btn btn-primary">Simpan Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection