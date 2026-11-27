<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/** Lihat dan ubah profil, untuk admin maupun pelanggan. */
class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        try {
            $request->user()->update($data);
        } catch (\Throwable $e) {
            Log::error('Gagal ubah profil: '.$e->getMessage());

            return back()->with('error', 'Aplikasi bermasalah, profil gagal diubah. Coba lagi nanti.');
        }

        return back()->with('success', 'Profil berhasil diubah.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        try {
            $request->user()->update(['password' => $data['password']]);
        } catch (\Throwable $e) {
            Log::error('Gagal ubah password: '.$e->getMessage());

            return back()->with('error', 'Aplikasi bermasalah, password gagal diubah. Coba lagi nanti.');
        }

        return back()->with('success', 'Password berhasil diubah.');
    }
}