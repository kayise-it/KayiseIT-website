<?php

namespace App\Http\Controllers\Concerns;

trait RequiresStaffPermission
{
    /**
     * @param  list<string>  $permissions
     * @param  list<string>  $except
     */
    protected function requireStaffPermission(array $permissions, array $except = []): void
    {
        $middleware = $this->middleware(function ($request, $next) use ($permissions) {
            $user = $request->user();
            if (! $user || ! $user->hasAnyStaffPermission($permissions)) {
                abort(403);
            }

            return $next($request);
        });

        if ($except !== []) {
            $middleware->except($except);
        }
    }
}
