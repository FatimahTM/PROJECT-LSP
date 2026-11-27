<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Pelanggan hanya boleh memesan jika akunnya sudah diterima admin. */
class EnsureApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->role === 'pelanggan' && ! $user->isApproved()) {
            return redirect()->route('akun.status')
                ->with('error', 'Akun Anda belum diterima admin, fitur ini belum bisa dipakai.');
        }

        return $next($request);
    }
}
