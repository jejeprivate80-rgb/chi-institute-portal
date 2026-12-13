<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();
        if (! $user || ! $user->is_active) {
            return redirect()->route('login')->withErrors(['username' => 'من فضلك سجّل الدخول مرة أخرى.']);
        }
        if ($roles && ! in_array($user->role, $roles, true)) {
            abort(403, 'هذه الصفحة غير متاحة لحسابك.');
        }

        return $next($request);
    }
}
