@extends('layouts.app')
@section('title', 'Ubah Pengumuman')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Ubah Pengumuman</h1>
                <form method="POST" action="{{ route('admin.pengumuman.update', $announcement) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" for="title">Judul</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $announcement->title) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="content">Isi</label>
                        <textarea id="content" name="content" rows="5" class="form-control" required>{{ old('content', $announcement->content) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="image">Gambar <span class="text-muted">(opsional)</span></label>
                        @if($announcement->image)
                            <div class="mb-2">
                                <img src="{{ $announcement->image_url }}" class="announce-img-preview" alt="Gambar saat ini">
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                                    <label class="form-check-label" for="remove_image">Hapus gambar ini</label>
                                </div>
                            </div>
                        @endif
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control @error('image') is-invalid @enderror" data-preview="#image-preview">
                        <div class="form-text">{{ $announcement->image ? 'Pilih file baru untuk mengganti gambar. ' : '' }}JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <img id="image-preview" class="announce-img-preview mt-2 d-none" alt="Pratinjau gambar baru">
                    </div>
                    <button class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-link">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@include('admin.announcements._image-preview')
@endsection
