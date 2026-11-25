@extends('layouts.app')
@section('title', 'Ubah Pengumuman')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Ubah Pengumuman</h1>
                <form method="POST" action="{{ route('admin.pengumuman.update', $announcement) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" for="title">Judul</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $announcement->title) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="content">Isi</label>
                        <textarea id="content" name="content" rows="5" class="form-control" required>{{ old('content', $announcement->content) }}</textarea>
                    </div>
                    <button class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-link">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
