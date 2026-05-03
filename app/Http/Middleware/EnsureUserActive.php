<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Per Group F Rule INACTIVE: a deactivated user must lose access on their next
 * request even if their session token is still valid.
 *
 * Logout-then-redirect is the only humane behavior here — silently 403'ing
 * leaves them stuck.
 */
class EnsureUserActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')->withErrors([
                'email' => 'Your account has been deactivated. Contact your administrator.',
            ]);
        }

        return $next($request);
    }
}
