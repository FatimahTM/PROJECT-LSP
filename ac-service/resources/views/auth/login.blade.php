@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card auth-card">
            <div class="row g-0">
                <div class="col-md-5 d-none d-md-block">
                    <div class="auth-side">
                        <i class="bi bi-snow2 big-icon"></i>
                        <h3 class="fw-bold">Selamat datang kembali</h3>
                        <p>Masuk untuk memesan dan memantau service AC Anda.</p>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="p-4 p-md-5">
                        <h1 class="h3 fw-bold mb-1">Login</h1>
                        <p class="text-muted mb-4">Masukkan email dan password Anda.</p>
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="password">Password</label>
                                <input type="password" id="password" name="password" class="form-control" required>
                            </div>
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember">Ingat saya</label>
                            </div>
                            <button class="btn btn-primary w-100 py-2">Masuk</button>
                        </form>
                        <p class="mt-4 mb-0 small text-center">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection