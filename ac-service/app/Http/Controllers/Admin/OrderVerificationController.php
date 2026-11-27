<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderVerificationController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'service'])
            ->orderByRaw("FIELD(status, 'menunggu', 'diterima', 'selesai', 'ditolak')")
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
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
}
