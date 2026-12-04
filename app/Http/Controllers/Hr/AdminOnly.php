<?php

namespace App\Http\Controllers\Hr;

trait AdminOnly
{
    protected function adminOnly(string $permission): void
    {
        $this->middleware(function ($request, $next) use ($permission) {
            $user = auth()->user();
            if (! $user || ! $user->hasStaffPermission($permission)) {
                abort(403);
            }

            return $next($request);
        });
    }
}
