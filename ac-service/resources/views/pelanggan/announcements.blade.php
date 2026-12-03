@extends('layouts.app')
@section('title', 'Pengumuman')

@section('content')
@php
    // Waktu disimpan UTC, ditampilkan WIB
    $wib = fn ($d, $f) => $d->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat($f);
    $by = fn ($a) => $a->author?->name ?? 'Admin';
    $items = $announcements->getCollection();
    $featured = $announcements->onFirstPage() ? $items->first() : null;
    $rest = $featured ? $items->slice(1) : $items;
@endphp

<div class="page-head">
    <div>
        <h1>Pengumuman</h1>
        <p>Kabar terbaru dan informasi penting dari admin Service AC.</p>
    </div>
</div>

@if($items->isEmpty())
    <div class="empty-state"><i class="bi bi-megaphone"></i>Belum ada pengumuman.</div>
@else
    @if($featured)
        <article class="news-hero">
            @if($featured->image)
                <img src="{{ $featured->image_url }}" class="news-hero-img" alt="{{ $featured->title }}" data-zoom="{{ $featured->title }}">
            @endif
            <div>
                <span class="news-tag"><i class="bi bi-stars"></i> Terbaru</span>
                <h2>{{ $featured->title }}</h2>
                <p>{{ $featured->content }}</p>
                <div class="news-by">
                    <span class="news-av">{{ strtoupper(mb_substr($by($featured), 0, 1)) }}</span>
                    <div>
                        <b>{{ $by($featured) }}</b>
                        <small>{{ $wib($featured->created_at, 'd F Y, H:i') }} WIB</small>
                    </div>
                </div>
            </div>
            @unless($featured->image)
                <div class="news-hero-icon"><i class="bi bi-megaphone"></i></div>
            @endunless
        </article>
    @endif

    <div class="news-grid">
        @foreach($rest as $a)
            <article class="news-card">
                @if($a->image)
                    <img src="{{ $a->image_url }}" class="news-card-img" alt="{{ $a->title }}" data-zoom="{{ $a->title }}">
                @endif
                <div class="news-top">
                    <span class="news-date"><i class="bi bi-calendar-event"></i>{{ $wib($a->created_at, 'd M Y') }}</span>
                    @if($a->created_at->gt(now()->subDays(3)))
                        <span class="news-new">Baru</span>
                    @endif
                </div>
                <h3>{{ $a->title }}</h3>
                <p>{{ $a->content }}</p>
                <div class="news-by">
                    <span class="news-av">{{ strtoupper(mb_substr($by($a), 0, 1)) }}</span>
                    <div>
                        <b>{{ $by($a) }}</b>
                        <small>{{ $a->created_at->locale('id')->diffForHumans() }}</small>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@endif

<div class="mt-4">{{ $announcements->links('pagination::bootstrap-5') }}</div>
@endsection
