<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $peran): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route($peran === 'admin' ? 'admin.login' : 'login');
        }

        if ($user->role !== $peran) {
            return redirect()->route($user->role === 'admin' ? 'admin.dashboard' : 'siswa.dashboard');
        }

        return $next($request);
    }
}
