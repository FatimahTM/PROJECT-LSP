<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserVerificationController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'pelanggan')
            ->orderByRaw("FIELD(status, 'menunggu', 'diterima', 'ditolak')")
            ->latest()
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:diterima,ditolak']]);

        abort_if($user->isAdmin(), 403, 'Akun admin tidak bisa diverifikasi.');

        $user->update(['status' => $data['status']]);

        return back()->with('success', "Akun {$user->name} berhasil di-{$data['status']}.");
    }
}
