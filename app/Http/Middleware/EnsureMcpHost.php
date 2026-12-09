<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMcpHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = strtolower($request->getHost());
        $productionHosts = config('mcp.production_hosts', []);
        $loopback = config('mcp.loopback_hosts', []);
        $extra = config('mcp.extra_hosts', []);

        if (in_array($host, $productionHosts, true)) {
            if (! $request->isSecure()) {
                return $this->deny();
            }

            return $next($request);
        }

        $localEnv = app()->environment(['local', 'testing']);

        if ($localEnv && in_array($host, $loopback, true)) {
            return $next($request);
        }

        if ($localEnv && in_array($host, $extra, true)) {
            return $next($request);
        }

        return $this->deny();
    }

    private function deny(): Response
    {
        return response()->json([
            'message' => 'MCP is not served on this host.',
        ], 403);
    }
}
