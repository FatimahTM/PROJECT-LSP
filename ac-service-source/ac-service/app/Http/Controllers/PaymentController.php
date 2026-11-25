<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/** Pelanggan: konfirmasi pembayaran (upload bukti transfer). */
class PaymentController extends Controller
{
    public function create(Order $order)
    {
        $this->authorizeOrder($order);

        if (! $order->canBePaid()) {
            return redirect()->route('pesanan.index')
                ->with('error', 'Pesanan ini belum bisa dibayar atau sudah dibayar.');
        }

        return view('pelanggan.payments.create', compact('order'));
    }

    public function store(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOrder($order);

        if (! $order->canBePaid()) {
            return redirect()->route('pesanan.index')
                ->with('error', 'Pesanan ini belum bisa dibayar atau sudah dibayar.');
        }

        $data = $request->validate([
            'bank_name' => ['required', 'string', 'max:50'],
            'account_name' => ['required', 'string', 'max:100'],
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        try {
            $path = $request->file('proof')->store('bukti-bayar', 'public');

            $order->payments()->create([
                'bank_name' => $data['bank_name'],
                'account_name' => $data['account_name'],
                'amount' => $order->total,
                'proof' => $path,
                'status' => 'menunggu',
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal konfirmasi pembayaran: '.$e->getMessage());

            return back()->withInput()->with('error', 'Aplikasi bermasalah, konfirmasi pembayaran gagal. Coba lagi nanti.');
        }

        return redirect()->route('pesanan.index')
            ->with('success', 'Konfirmasi pembayaran terkirim. Tunggu verifikasi admin.');
    }

    private function authorizeOrder(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 403, 'Pesanan ini bukan milik Anda.');
    }
}
