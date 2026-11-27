@extends('layouts.app')
@section('title', 'Verifikasi Pendaftaran')

@section('content')
<h1 class="h4 mb-3">Verifikasi Pendaftaran Akun</h1>
@php $colors = ['menunggu' => 'warning', 'diterima' => 'success', 'ditolak' => 'danger']; @endphp
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Alamat</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($users as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->phone }}</td>
                    <td>{{ $u->address }}</td>
                    <td><span class="badge text-bg-{{ $colors[$u->status] }}">{{ ucfirst($u->status) }}</span></td>
                    <td class="text-nowrap">
                        @if($u->status === 'menunggu')
                            <form method="POST" action="{{ route('admin.users.update', $u) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="diterima">
                                <button class="btn btn-sm btn-success">Terima</button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.update', $u) }}" class="d-inline" data-confirm="Tolak pendaftaran {{ $u->name }}?">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="ditolak">
                                <button class="btn btn-sm btn-danger">Tolak</button>
                            </form>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pendaftar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection
