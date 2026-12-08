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

        if ($user->role === $role) {
            return $next($request);
        }

        if ($user->role === 'guru' || $user->role === 'siswa') {
            return redirect('/dashboard-' . $user->role);
        }

        abort(403);
    }
}