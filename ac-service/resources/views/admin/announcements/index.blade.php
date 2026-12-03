@extends('layouts.app')
@section('title', 'Kelola Pengumuman')

@section('content')
@php
    // Waktu disimpan dalam UTC, ditampilkan dalam WIB
    $wib = fn ($d, $f) => $d->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat($f);
@endphp
<div class="page-head">
    <div>
        <h1>Kelola Pengumuman</h1>
        <p>{{ $announcements->total() }} pengumuman untuk pelanggan.</p>
    </div>
    <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-main"><i class="bi bi-plus-lg"></i> Tambah Pengumuman</a>
</div>

@forelse($announcements as $a)
    <div class="list-card">
        @if($a->image)
            <img src="{{ $a->image_url }}" class="announce-thumb" alt="{{ $a->title }}" data-zoom="{{ $a->title }}">
        @else
            <div class="avatar-lg"><i class="bi bi-megaphone"></i></div>
        @endif
        <div class="lc-body">
            <div class="lc-title">{{ $a->title }}</div>
            <div class="lc-meta">{{ \Illuminate\Support\Str::limit($a->content, 140) }}</div>
            <div class="lc-meta"><i class="bi bi-calendar-event"></i>{{ $wib($a->created_at, 'd M Y, H:i') }} WIB</div>
        </div>
        <div class="lc-side">
            <div class="lc-actions">
                <a href="{{ route('admin.pengumuman.edit', $a) }}" class="btn btn-main">Ubah</a>
                <form method="POST" action="{{ route('admin.pengumuman.destroy', $a) }}" data-confirm="Hapus pengumuman ini?">
                    @csrf @method('DELETE')
                    <button class="btn btn-reject">Hapus</button>
                </form>
            </div>
        </div>
    </div>
@empty
    <div class="empty-state"><i class="bi bi-megaphone"></i>Belum ada pengumuman.</div>
@endforelse

<div class="mt-3">{{ $announcements->links('pagination::bootstrap-5') }}</div>
@endsection
