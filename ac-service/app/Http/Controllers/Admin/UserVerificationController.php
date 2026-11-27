<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserVerificationController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'pelanggan')
            ->withCount('orders')
            ->orderByRaw("FIELD(status, 'menunggu', 'diterima', 'ditolak')")
            ->latest()
            ->paginate(15);

        // Ringkasan untuk kartu statistik
        $base = User::where('role', 'pelanggan');
        $stats = [
            'total' => (clone $base)->count(),
            'menunggu' => (clone $base)->where('status', 'menunggu')->count(),
            'diterima' => (clone $base)->where('status', 'diterima')->count(),
            'ditolak' => (clone $base)->where('status', 'ditolak')->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:diterima,ditolak']]);

        abort_if($user->isAdmin(), 403, 'Akun admin tidak bisa diverifikasi.');

        $user->update(['status' => $data['status']]);

        return back()->with('success', "Akun {$user->name} berhasil di-{$data['status']}.");
    }

    /** Hapus pendaftar yang ditolak dan belum punya pesanan. */
    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403, 'Akun admin tidak bisa dihapus.');

        if ($user->status !== 'ditolak') {
            return back()->with('error', 'Hanya pendaftar yang ditolak yang bisa dihapus.');
        }

        // Pesanan ikut terhapus jika akun dihapus (cascade), jadi akun yang punya pesanan dilindungi
        if ($user->orders()->exists()) {
            return back()->with('error', 'Akun ini sudah punya pesanan, tidak bisa dihapus.');
        }

        try {
            $user->delete();
        } catch (\Throwable $e) {
            Log::error('Gagal menghapus pendaftar: '.$e->getMessage());

            return back()->with('error', 'Aplikasi bermasalah, data gagal dihapus. Coba lagi nanti.');
        }

        return back()->with('success', "Pendaftar {$user->name} berhasil dihapus.");
    }
}
