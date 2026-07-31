<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * CekHakAkses
 * ---------------------------------------------------------------------
 * Middleware otorisasi multi-role. Dipakai di route dengan menyebutkan
 * role yang diizinkan sebagai parameter, contoh:
 *
 *   Route::get('/hak-akses', ...)->middleware('hak.akses:admin');
 *   Route::get('/nilai', ...)->middleware('hak.akses:admin,dosen');
 *
 * Role diambil dari kolom 'role' pada tabel users (admin, operator,
 * dosen, mahasiswa) sesuai skema yang sudah dipakai di AuthController
 * dan resources/views/layouts/app.blade.php.
 * ---------------------------------------------------------------------
 */
class CekHakAkses
{
    /**
     * Handle an incoming request.
     *
     * @param  string  ...$roles  Daftar role yang diizinkan mengakses route ini.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Pastikan user sudah login (middleware ini idealnya dipasang setelah 'auth')
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // Jika tidak ada role yang disebutkan, cukup pastikan user login (semua role boleh lewat)
        if (empty($roles)) {
            return $next($request);
        }

        // Tolak akses jika role user tidak termasuk dalam daftar role yang diizinkan
        if (!in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return $next($request);
    }
}
