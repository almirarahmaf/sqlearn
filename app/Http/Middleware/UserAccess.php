<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserAccess
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        // Pastikan pengguna sudah login
        if (!$user) {
            return redirect()->route('login');
        }

        // Jika role sesuai, izinkan akses
        if ($user->role === $role) {
            return $next($request);
        }

        // Jika role berbeda, arahkan ke dashboard sesuai role
        if (in_array($user->role, ['guru', 'siswa'])) {
            return redirect('/dashboard/' . $user->role);
        }

        // Jika role tidak dikenali
        abort(403);
    }
}