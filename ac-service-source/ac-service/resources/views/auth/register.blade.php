@extends('layouts.app')
@section('title', 'Daftar Akun')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card auth-card">
            <div class="row g-0">
                <div class="col-md-5 d-none d-md-block">
                    <div class="auth-side">
                        <i class="bi bi-person-plus big-icon"></i>
                        <h3 class="fw-bold">Bergabung bersama kami</h3>
                        <ul>
                            <li>Daftar gratis</li>
                            <li>Diverifikasi admin</li>
                            <li>Pesan service kapan saja</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="p-4 p-md-5">
                        <h1 class="h3 fw-bold mb-1">Daftar Akun Pelanggan</h1>
                        <p class="text-muted mb-4">Lengkapi data berikut.</p>
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="name">Nama lengkap</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="phone">No. HP</label>
                                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="address">Alamat</label>
                                <textarea id="address" name="address" rows="2" class="form-control" required>{{ old('address') }}</textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="password">Password (min. 6)</label>
                                    <input type="password" id="password" name="password" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label" for="password_confirmation">Ulangi password</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>
                            <button class="btn btn-primary w-100 py-2">Daftar</button>
                        </form>
                        <p class="mt-4 mb-0 small text-center">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection