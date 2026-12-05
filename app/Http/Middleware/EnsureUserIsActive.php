<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * Pengguna yang sudah dinonaktifkan tidak boleh memakai aplikasi,
     * sekalipun sesinya masih hidup. Dicopot sesinya dan dikembalikan
     * ke halaman login dengan pesan.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Hanya akun yang secara eksplisit nonaktif yang ditolak (nilai null
        // pada model yang belum dimuat ulang dari database bukan berarti nonaktif).
        if ($user && $user->is_active === false) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda sudah dinonaktifkan. Hubungi admin.']);
        }

        return $next($request);
    }
}
