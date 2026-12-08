<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsVerified
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && !auth()->user()->is_verified) {
            // Admin selalu bypass
            if (auth()->user()->isAdmin()) {
                return $next($request);
            }

            return redirect()->route('verify.otp');
        }

        return $next($request);
    }
}
