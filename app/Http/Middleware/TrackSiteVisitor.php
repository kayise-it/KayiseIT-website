<?php

namespace App\Http\Middleware;

use App\Support\SiteVisitorTracker;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackSiteVisitor
{
    /**
     * Count a public HTML page view. The visitor cookie is a random id only.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->shouldTrack($request, $response)) {
            return $response;
        }

        try {
            $cookie = SiteVisitorTracker::record($request);
            if ($cookie) {
                $response->headers->setCookie($cookie);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        if ($request->ajax() || $request->expectsJson() || $request->prefetch()) {
            return false;
        }

        if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
            return false;
        }

        $type = strtolower((string) $response->headers->get('Content-Type', ''));
        if ($type !== '' && ! str_contains($type, 'text/html')) {
            return false;
        }

        if ($this->isBot($request) || $this->isSkippedPath($request)) {
            return false;
        }

        $extension = strtolower(pathinfo($request->path(), PATHINFO_EXTENSION));
        if (in_array($extension, ['css', 'js', 'map', 'json', 'xml', 'txt', 'png', 'jpg', 'jpeg', 'gif', 'webp', 'svg', 'ico', 'woff', 'woff2', 'ttf', 'pdf'], true)) {
            return false;
        }

        return true;
    }

    private function isBot(Request $request): bool
    {
        $ua = strtolower(trim((string) $request->userAgent()));
        if ($ua === '') {
            return true;
        }

        foreach ([
            'bot', 'crawl', 'spider', 'slurp', 'facebookexternalhit', 'preview',
            'headless', 'wget', 'curl', 'python-requests', 'go-http-client',
            'monitor', 'uptime', 'lighthouse', 'pagespeed',
        ] as $needle) {
            if (str_contains($ua, $needle)) {
                return true;
            }
        }

        return false;
    }

    private function isSkippedPath(Request $request): bool
    {
        $path = strtolower(trim($request->path(), '/'));
        if ($path === 'up' || str_starts_with($path, 'up/')) {
            return true;
        }

        $segment = explode('/', $path)[0] ?? '';

        return in_array($segment, [
            'dashboard',
            'admin',
            'login',
            'register',
            'logout',
            'forgot-password',
            'reset-password',
            'verify-email',
            'confirm-password',
            'two-factor',
            'email',
            'sanctum',
            'livewire',
            'telescope',
            'horizon',
            'pulse',
            '_ignition',
            '_debugbar',
            'api',
            'storage',
            'build',
            'vendor',
            'broadcasting',
            'oauth',
            'auth',
            'password',
            'claim',
            'staffclaim',
        ], true);
    }
}
