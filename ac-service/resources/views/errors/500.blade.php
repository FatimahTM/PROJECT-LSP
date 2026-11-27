@extends('errors.layout')
@section('code', '500')
@section('title', 'Terjadi kesalahan')
@section('message', 'Ada masalah pada server. Silakan coba lagi beberapa saat lagi.')

@section('scripts')
    {{-- Alert saat aplikasi bermasalah --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({icon: 'error', title: 'Aplikasi bermasalah', text: 'Terjadi kesalahan pada server. Silakan coba lagi nanti.'});
    </script>
@endsection
