<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderVerificationController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'service', 'payments'])
            ->orderByRaw("FIELD(status, 'menunggu', 'diterima', 'selesai', 'ditolak')")
            ->latest()
            ->paginate(10);

        // Ringkasan untuk kartu statistik
        $stats = [
            'total' => Order::count(),
            'menunggu' => Order::where('status', 'menunggu')->count(),
            'diterima' => Order::where('status', 'diterima')->count(),
            'selesai' => Order::where('status', 'selesai')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:diterima,ditolak']]);

        // Hanya pesanan yang masih menunggu yang boleh diverifikasi
        if ($order->status !== 'menunggu') {
            return back()->with('error', "Pesanan #{$order->id} sudah diverifikasi sebelumnya.");
        }

        $order->update(['status' => $data['status']]);

        return back()->with('success', "Pesanan #{$order->id} berhasil di-{$data['status']}.");
    }

    /** Hapus pesanan yang ditolak (pesanan ditolak tidak punya pembayaran). */
    public function destroy(Order $order): RedirectResponse
    {
        if ($order->status !== 'ditolak') {
            return back()->with('error', 'Hanya pesanan yang ditolak yang bisa dihapus.');
        }

        try {
            $order->delete();
        } catch (\Throwable $e) {
            Log::error('Gagal menghapus pesanan: '.$e->getMessage());

            return back()->with('error', 'Aplikasi bermasalah, data gagal dihapus. Coba lagi nanti.');
        }

        return back()->with('success', "Pesanan #{$order->id} berhasil dihapus.");
    }
}
