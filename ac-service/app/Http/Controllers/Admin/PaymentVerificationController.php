<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentVerificationController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['order.user', 'order.service'])
            ->orderByRaw("FIELD(status, 'menunggu', 'diterima', 'ditolak')")
            ->latest()
            ->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:diterima,ditolak']]);

        $payment->update(['status' => $data['status']]);

        return back()->with('success', "Pembayaran #{$payment->id} berhasil di-{$data['status']}.");
    }
}
