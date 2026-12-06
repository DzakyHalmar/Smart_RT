<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi input login
        $credentials = $request->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
            'password' => [
                'required',
                'string',
                'max:255',
            ],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'password.required' => 'Password wajib diisi.',
            'password.max' => 'Password maksimal 255 karakter.',
        ]);

        // Membuat kunci berdasarkan email dan alamat IP
        $throttleKey = Str::lower($request->input('email'))
            . '|' . $request->ip();

        // Kunci khusus untuk masa penguncian
        $lockoutKey = 'login-lockout:' . $throttleKey;

        // Periksa apakah akun sedang dikunci
        if (RateLimiter::tooManyAttempts($lockoutKey, 1)) {
            $seconds = RateLimiter::availableIn($lockoutKey);

            return back()
                ->withErrors([
                    'email' => 'Terlalu banyak percobaan login gagal. '
                        . 'Silakan tunggu ' . $seconds
                        . ' detik sebelum mencoba kembali.',
                ])
                ->onlyInput('email');
        }

        // Proses autentikasi
        if (Auth::attempt($credentials)) {

            // Reset penghitung jika login berhasil
            RateLimiter::clear($throttleKey);
            RateLimiter::clear($lockoutKey);

            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        // Tambahkan penghitung ketika login gagal
        RateLimiter::hit($throttleKey, 60);

        // Jika sudah gagal 5 kali, kunci login selama 1 menit
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {

            // Hapus penghitung percobaan biasa
            RateLimiter::clear($throttleKey);

            // Aktifkan penguncian selama 60 detik
            RateLimiter::hit($lockoutKey, 60);

            return back()
                ->withErrors([
                    'email' => 'Anda telah gagal login sebanyak 5 kali. '
                        . 'Silakan tunggu 1 menit sebelum mencoba kembali.',
                ])
                ->onlyInput('email');
        }

        // Hitung sisa percobaan login
        $remaining = 5 - RateLimiter::attempts($throttleKey);

        return back()
            ->withErrors([
                'email' => 'Email atau password yang kamu masukkan salah. '
                    . 'Sisa percobaan: ' . $remaining . ' kali.',
            ])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
