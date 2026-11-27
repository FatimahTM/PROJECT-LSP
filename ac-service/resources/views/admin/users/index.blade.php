@extends('layouts.app')
@section('title', 'Verifikasi Pendaftaran')

@section('content')
<div class="page-head">
    <div>
        <h1>Verifikasi Pendaftaran</h1>
        <p>Terima atau tolak akun calon pelanggan.</p>
    </div>
    <div class="filter-chips">
        <button class="active" data-f="all">Semua</button>
        <button data-f="menunggu">Menunggu</button>
        <button data-f="diterima">Diterima</button>
        <button data-f="ditolak">Ditolak</button>
    </div>
</div>

@forelse($users as $u)
    <div class="list-card" data-status="{{ $u->status }}">
        <div class="avatar-lg">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</div>
        <div class="lc-body">
            <div class="lc-title">{{ $u->name }}</div>
            <div class="lc-meta"><i class="bi bi-envelope"></i>{{ $u->email }}</div>
            <div class="lc-meta"><i class="bi bi-telephone"></i>{{ $u->phone }} &nbsp;<i class="bi bi-geo-alt"></i>{{ $u->address }}</div>
        </div>
        <div class="lc-side">
            <span class="status-chip st-{{ $u->status }}">{{ ucfirst($u->status) }}</span>
            @if($u->status === 'menunggu')
                <div class="lc-actions">
                    <form method="POST" action="{{ route('admin.users.update', $u) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="diterima">
                        <button class="btn btn-accept">Terima</button>
                    </form>
                    <form method="POST" action="{{ route('admin.users.update', $u) }}" data-confirm="Tolak pendaftaran {{ $u->name }}?">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="ditolak">
                        <button class="btn btn-reject">Tolak</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@empty
    <div class="empty-state"><i class="bi bi-people"></i>Belum ada pendaftar.</div>
@endforelse
<div class="empty-state" id="filter-empty" style="display:none"><i class="bi bi-funnel"></i>Tidak ada data untuk filter ini.</div>

<div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection
