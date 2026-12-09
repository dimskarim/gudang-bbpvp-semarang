<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModulePermission
{
    public function handle(Request $request, Closure $next, string $moduleKey): Response
    {
        $user = $request->user();
        if (!$user || $user->status !== 'aktif') {
            return redirect()->route('login')->withErrors(['username' => 'Silakan masuk dengan akun yang aktif.']);
        }

        if (!$user->canAccessModule($moduleKey)) {
            abort(403, 'Anda tidak memiliki hak akses untuk modul ini.');
        }

        return $next($request);
    }
}
