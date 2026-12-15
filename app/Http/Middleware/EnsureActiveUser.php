<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors(['email' => 'Your account is inactive.']);
        }
        $lifetime = max(1, (int) config('session.lifetime', 120));
        $lastActivity = (int) $request->session()->get('_spacepass_last_activity', 0);
        $now = now()->getTimestamp();
        if ($lastActivity > 0 && $now - $lastActivity >= $lifetime * 60) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('status', 'Your session expired due to inactivity. Please sign in again.');
        }
        $request->session()->put('_spacepass_last_activity', $now);
        return $next($request);
    }
}
