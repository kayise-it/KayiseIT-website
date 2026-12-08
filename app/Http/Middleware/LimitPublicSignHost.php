<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * A public signing tunnel may open the one-time signature pad and nothing else.
 */
class LimitPublicSignHost
{
    public function handle(Request $request, Closure $next)
    {
        $origin = config('contracts.sign_origin');
        $host = is_string($origin) ? parse_url($origin, PHP_URL_HOST) : null;
        if (! is_string($host) || $host === '' || strcasecmp($request->getHost(), $host) !== 0) {
            return $next($request);
        }

        $path = ltrim($request->path(), '/');
        $allowed = $path === 'js/contract-sign.js'
            || $path === 'favicon.ico'
            || $path === 'contract/sign'
            || str_starts_with($path, 'contract/sign/');

        abort_unless($allowed, 404);

        return $next($request);
    }
}
