<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileCompleted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user->profile || !$user->profile->profile_completed_at) {
            return redirect()->route('profile.complete');
        }

        return $next($request);
    }
}