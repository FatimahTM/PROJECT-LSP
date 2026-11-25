<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

/** Halaman pelanggan: status akun & pengumuman. */
class CustomerController extends Controller
{
    public function status()
    {
        return view('pelanggan.status', ['user' => auth()->user()]);
    }

    public function announcements()
    {
        return view('pelanggan.announcements', [
            'announcements' => Announcement::with('author')->latest()->paginate(10),
        ]);
    }
}
