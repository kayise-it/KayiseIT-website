<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequireInitialPassword
{
    /**
     * Staff with a blank password stay on the create-password screen.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (
            $user
            && method_exists($user, 'mustCreatePassword')
            && $user->mustCreatePassword()
            && ! $request->routeIs('password.setup', 'password.setup.store', 'logout', 'staff.account-claim', 'staff.account-claim.store')
        ) {
            return redirect()->route('password.setup');
        }

        return $next($request);
    }
}
