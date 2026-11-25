@extends('layouts.app')
@section('title', 'Kelola Pengumuman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Kelola Pengumuman</h1>
    <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Judul</th><th>Isi</th><th>Tanggal</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($announcements as $a)
                <tr>
                    <td>{{ $a->title }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($a->content, 80) }}</td>
                    <td>{{ $a->created_at->format('d M Y') }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.pengumuman.edit', $a) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form method="POST" action="{{ route('admin.pengumuman.destroy', $a) }}" class="d-inline" data-confirm="Hapus pengumuman ini?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pengumuman.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $announcements->links('pagination::bootstrap-5') }}</div>
@endsection
