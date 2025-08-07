<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string ...$roles  // Menerima satu atau lebih role sebagai parameter
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            // Jika belum login, arahkan ke halaman login
            return redirect('login');
        }

        // 2. Ambil role dari user yang sedang login
        $userRole = $request->user()->role;

        // 3. Loop melalui semua role yang diizinkan untuk rute ini
        foreach ($roles as $role) {
            // 4. Jika role user cocok dengan salah satu role yang diizinkan
            if ($userRole === $role) {
                // Lanjutkan request ke tujuan berikutnya (controller/view)
                return $next($request);
            }
        }

        // 5. Jika setelah dicek semua dan tidak ada role yang cocok,
        // hentikan request dan tampilkan halaman error 403 (Forbidden)
        abort(403, 'ANDA TIDAK MEMILIKI AKSES UNTUK HALAMAN INI.');
    }
}