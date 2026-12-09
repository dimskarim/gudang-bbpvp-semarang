<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (!$user || $user->status !== 'aktif') {
            return redirect()->route('login')->withErrors(['username' => 'Silakan masuk dengan akun yang aktif.']);
        }

        $normalizedUserRole = $user->role === 'panitia' ? 'pegawai' : $user->role;
        $normalizedAllowed = array_map(fn ($r) => $r === 'panitia' ? 'pegawai' : $r, $roles);

        if (!empty($normalizedAllowed) && !in_array($normalizedUserRole, $normalizedAllowed, true)) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuka halaman atau tindakan ini.');
        }

        return $next($request);
    }
}
