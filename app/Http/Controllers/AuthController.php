<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Memproses autentikasi pengguna dengan aman
     */
    public function authenticated(Request $request)
    {
        // Validasi dan sanitasi input
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:100'],
        ]);

        // Batasi percobaan login untuk mencegah brute force
        $key = 'login-attempt:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors([
                'loginError' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam beberapa menit.'
            ]);
        }

        // Proses login menggunakan Laravel Auth
        if (Auth::attempt($validated, $request->filled('remember'))) {
            $request->session()->regenerate(); // Cegah session fixation
            RateLimiter::clear($key); // Reset hitungan login gagal
            return redirect()->intended('/admin/dashboard');
        }

        // Jika gagal, tambahkan 1 hit ke rate limiter
        RateLimiter::hit($key, 60);

        return back()->withErrors([
            'loginError' => 'Email atau password salah.'
        ])->onlyInput('email');
    }

    /**
     * Logout pengguna dengan aman
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Bersihkan dan regenerasi session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('status', 'Anda telah logout dengan aman.');
    }
}
