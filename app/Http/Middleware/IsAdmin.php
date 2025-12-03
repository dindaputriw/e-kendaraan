<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Middleware ini memastikan hanya pengguna dengan role 'admin' yang dapat mengakses rute ini.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pengecekan: Jika user tidak login ATAU role bukan 'admin'
        if (!$request->user() || $request->user()->role_user !== 'admin') {
            
            // Logout sesi user yang tidak berhak
            if ($request->user()) {
                Auth::logout();
            }

            // Redirect ke halaman utama (/) dengan pesan error
            return redirect('/')->with('error', 'Akses ditolak. Silakan login menggunakan akun Admin.');
        }

        // Lanjutkan ke rute yang diminta
        return $next($request);
    }
}