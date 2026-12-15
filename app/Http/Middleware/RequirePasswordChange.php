<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequirePasswordChange
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->must_change_password
            || $request->routeIs('account.password.edit', 'account.password', 'logout', 'verification.*')) {
            return $next($request);
        }

        if (! $request->isMethod('GET') || $request->expectsJson()) {
            abort(403, 'Change your temporary password before continuing.');
        }

        return redirect()->route('account.password.edit');
    }
}
