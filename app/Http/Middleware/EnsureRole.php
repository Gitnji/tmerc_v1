<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Layer 1 of three-layer defense per Group F section F.10.
 *
 * Usage: ->middleware('role:admin')
 *
 * This middleware DOES NOT replace the policy gate. Every Livewire component
 * that mutates data must still call $this->authorize(...) at the boundary.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole($role)) {
            abort(403, "This area requires the {$role} role.");
        }

        return $next($request);
    }
}
