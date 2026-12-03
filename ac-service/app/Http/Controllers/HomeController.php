<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Service;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome', [
            'services' => Service::orderBy('price')->get(),
            // Dashboard hanya menampilkan 6 pengumuman terbaru (pas untuk grid 3/2/1 kolom)
            'announcements' => Announcement::latest()->take(6)->get(),
            'badges' => $this->badges(),
        ]);
    }

    /** Angka penanda di Akses Cepat: jumlah hal yang perlu ditindaklanjuti. */
    private function badges(): array
    {
        $user = auth()->user();

        if (! $user) {
            return [];
        }

        if ($user->isAdmin()) {
            return [
                'pendaftaran' => User::where('role', 'pelanggan')->where('status', 'menunggu')->count(),
                'pesanan' => Order::where('status', 'menunggu')->count(),
                'pembayaran' => Payment::where('status', 'menunggu')->count(),
            ];
        }

        // Pelanggan: pesanan yang perlu dibayar atau dikonfirmasi selesai
        $perluAksi = $user->orders()->where('status', 'diterima')->get()
            ->filter(fn (Order $o) => $o->canBePaid() || $o->canBeCompleted())
            ->count();

        return ['pesanan_saya' => $perluAksi];
    }
}
