<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsurePasswordIsSet
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if ($user && $user->must_set_password && $user->setup_token) {
            return redirect()->route('setup.show', $user->setup_token);
        }

        return $next($request);
    }
}
