<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tentukan URL tujuan setelah proses logout selesai.
     * Ini akan menimpa default (yang biasanya '/').
     */
    protected $redirectTo = '/login'; // <-- PERBAIKAN 1: Tambahkan properti ini

    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Mengambil role dari kolom role_user
        $role = $request->user()->role_user; 

        if ($role === 'admin') {
            // Arahkan ke Panel Admin Filament (atau path Admin Anda)
            return redirect()->intended('/admin'); 
        }

        if ($role === 'pegawai') {
            // Arahkan ke Panel Pegawai Filament (atau path Pegawai Anda)
            return redirect()->intended('/pegawai'); 
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // PERBAIKAN 2: Menggunakan properti $redirectTo yang sudah didefinisikan
        return redirect($this->redirectTo); 
    }
}