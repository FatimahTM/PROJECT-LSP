<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/** Pelanggan: membuat pesanan, melihat status pesanan, dan konfirmasi selesai. */
class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['service', 'payments'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        // Ringkasan untuk kartu statistik
        $mine = Order::where('user_id', auth()->id());
        $stats = [
            'total' => (clone $mine)->count(),
            'aktif' => (clone $mine)->whereIn('status', ['menunggu', 'diterima'])->count(),
            'selesai' => (clone $mine)->where('status', 'selesai')->count(),
            'belanja' => (clone $mine)->where('status', 'selesai')->sum('total'),
        ];

        return view('pelanggan.orders.index', compact('orders', 'stats'));
    }

    public function create()
    {
        return view('pelanggan.orders.create', [
            'services' => Service::orderBy('name')->get(),
            'user' => auth()->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'service_date' => ['required', 'date', 'after_or_equal:today'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $service = Service::findOrFail($data['service_id']);

            Order::create($data + [
                'user_id' => auth()->id(),
                'total' => $service->price * $data['quantity'],
                'status' => 'menunggu',
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal membuat pesanan: '.$e->getMessage());

            return back()->withInput()->with('error', 'Aplikasi bermasalah, pesanan gagal dibuat. Coba lagi nanti.');
        }

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dikirim. Tunggu verifikasi admin.');
    }

    /** Pelanggan menandai pesanan selesai setelah teknisi datang (hanya pemilik pesanan). */
    public function complete(Order $order): RedirectResponse
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 403, 'Pesanan ini bukan milik Anda.');

        if (! $order->canBeCompleted()) {
            return back()->with('error', 'Pesanan ini belum bisa dikonfirmasi selesai.');
        }

        try {
            $order->update(['status' => 'selesai', 'completed_at' => now()]);
        } catch (\Throwable $e) {
            Log::error('Gagal konfirmasi selesai: '.$e->getMessage());

            return back()->with('error', 'Aplikasi bermasalah, konfirmasi gagal disimpan. Coba lagi nanti.');
        }

        return back()->with('success', "Pesanan #{$order->id} dikonfirmasi selesai. Terima kasih!");
    }

    /** Pelanggan membatalkan pesanannya sendiri selama masih menunggu verifikasi admin. */
    public function cancel(Order $order): RedirectResponse
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 403, 'Pesanan ini bukan milik Anda.');

        if (! $order->canBeCancelled()) {
            return back()->with('error', 'Pesanan yang sudah diproses admin tidak bisa dibatalkan.');
        }

        try {
            $order->delete();
        } catch (\Throwable $e) {
            Log::error('Gagal membatalkan pesanan: '.$e->getMessage());

            return back()->with('error', 'Aplikasi bermasalah, pesanan gagal dibatalkan. Coba lagi nanti.');
        }

        return back()->with('success', "Pesanan #{$order->id} berhasil dibatalkan.");
    }
}
