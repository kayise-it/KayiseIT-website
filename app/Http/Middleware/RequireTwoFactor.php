<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequireTwoFactor
{
    /**
     * Staff with a password must enter the emailed code when two-factor is on.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (! config('security.two_factor_enabled')) {
            return $next($request);
        }

        $user = $request->user();

        if (! $user || ! method_exists($user, 'isStaffMember') || ! $user->isStaffMember()) {
            return $next($request);
        }

        if (method_exists($user, 'mustCreatePassword') && $user->mustCreatePassword()) {
            return $next($request);
        }

        if ((int) $request->session()->get('two_factor_passed') === (int) $user->id) {
            return $next($request);
        }

        if ($request->routeIs('two-factor.challenge', 'two-factor.store', 'two-factor.resend', 'logout', 'staff.account-claim', 'staff.account-claim.store')) {
            return $next($request);
        }

        return redirect()->route('two-factor.challenge');
    }
}
