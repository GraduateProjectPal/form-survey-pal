<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman formulir login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Menangani percobaan otentikasi.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi input dari form
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // 2. Coba untuk mengotentikasi user
        if (Auth::attempt($credentials)) {
            // Jika berhasil, regenerate session untuk keamanan
            $request->session()->regenerate();

            // Ambil role user yang berhasil login
            $userRole = Auth::user()->role;

            // 3. Arahkan (redirect) berdasarkan role
            switch ($userRole) {
                case 'superadmin':
                    return redirect()->intended(route('superadmin.dashboard'));
                case 'admindivisi':
                    return redirect()->intended(route('admin.dashboard'));
                case 'user':
                    return redirect()->intended(route('dashboard'));
                default:
                    return redirect()->intended('/');
            }
        }

        // 4. Jika otentikasi gagal, kembalikan ke halaman login
        // dengan pesan error spesifik untuk field 'username'.
        return back()->withErrors([
            'username' => 'Username atau Password yang Anda masukkan salah.',
        ])->onlyInput('username');
    }

    /**
     * Menangani proses logout.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
