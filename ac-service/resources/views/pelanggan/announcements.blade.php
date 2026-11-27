@extends('layouts.app')
@section('title', 'Pengumuman')

@section('content')
<h1 class="h4 mb-3">Pengumuman</h1>
@forelse($announcements as $a)
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="card-title">{{ $a->title }}</h5>
            <p class="card-text">{{ $a->content }}</p>
            <small class="text-muted">{{ $a->created_at->format('d M Y H:i') }} &middot; {{ $a->author->name }}</small>
        </div>
    </div>
@empty
    <p class="text-muted">Belum ada pengumuman.</p>
@endforelse
{{ $announcements->links('pagination::bootstrap-5') }}
@endsection
