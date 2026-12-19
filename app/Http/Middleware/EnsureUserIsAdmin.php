<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->role !== UserRole::ADMIN) {
            if ($user && $user->role === UserRole::USER) {
                return redirect()->route('user.dashboard');
            }

            return redirect()->route('login');
        }

        return $next($request);
    }
}
