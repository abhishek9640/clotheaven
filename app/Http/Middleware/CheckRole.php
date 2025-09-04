<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            Log::info('Required roles: ' . implode(', ', $roles));
            abort(403, 'Unauthorized action.');
        }

        $user = Auth::user();

        if (!in_array($user->role, $roles)) {
            Log::info('User role: ' . $user->role . ', Required roles: ' . implode(', ', $roles));
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
