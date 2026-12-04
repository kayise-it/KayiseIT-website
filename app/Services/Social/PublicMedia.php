<?php

namespace App\Services\Social;

use GuzzleHttp\Client;
use RuntimeException;
use Symfony\Component\Process\Process;

class PublicMedia
{
    private static ?Process $tunnel = null;

    private static ?string $tunnelBase = null;

    /**
     * HTTPS address Meta can download. Instagram fetches images itself, so a localhost path is not enough.
     */
    public static function url(string $relative): string
    {
        $name = basename($relative);
        $configured = SocialConfig::mediaUrl($name);
        if (self::servesImage($configured)) {
            return $configured;
        }

        $base = self::tunnelBase($name);
        $public = $base.'/social-media/'.rawurlencode($name);
        $deadline = time() + 30;
        while (time() < $deadline) {
            if (self::servesImage($public, true)) {
                return $public;
            }
            if (self::$tunnel !== null && ! self::$tunnel->isRunning()) {
                break;
            }
            sleep(1);
        }

        throw new RuntimeException('Instagram could not download the image from a public address. Leave this page open and try again.');
    }

    private static function tunnelBase(string $name): string
    {
        if (self::$tunnelBase !== null && self::$tunnel?->isRunning()) {
            return self::$tunnelBase;
        }

        $origin = self::localOrigin();
        $local = $origin.'/social-media/'.rawurlencode($name);
        if (! self::servesImage($local) && ! self::servesFile($local)) {
            throw new RuntimeException('This server is not serving the social images yet, so Instagram cannot fetch them.');
        }

        $binary = self::cloudflared();
        $process = new Process([$binary, 'tunnel', '--url', $origin, '--no-autoupdate']);
        $process->setTimeout(null);
        $process->start();
        self::$tunnel = $process;

        $base = null;
        $deadline = time() + 25;
        while (time() < $deadline) {
            $output = $process->getOutput().$process->getErrorOutput();
            if (preg_match('#https://[a-z0-9-]+\.trycloudflare\.com#', $output, $match) === 1) {
                $base = $match[0];
                break;
            }
            if (! $process->isRunning()) {
                break;
            }
            usleep(250000);
        }

        if ($base === null) {
            $process->stop(0);
            self::$tunnel = null;
            throw new RuntimeException('Could not open a public address for Instagram. Install cloudflared and try again.');
        }

        self::$tunnelBase = $base;
        register_shutdown_function(static function () {
            self::$tunnel?->stop(0);
        });

        return $base;
    }

    private static function localOrigin(): string
    {
        if (app()->bound('request')) {
            $request = request();
            $host = $request->getHost();
            if (in_array($host, ['127.0.0.1', 'localhost'], true)) {
                return $request->getScheme().'://'.$request->getHttpHost();
            }
        }

        $appUrl = rtrim((string) config('app.url'), '/');
        if ($appUrl !== '') {
            return $appUrl;
        }

        return 'http://127.0.0.1:8000';
    }

    private static function cloudflared(): string
    {
        foreach (['/opt/homebrew/bin/cloudflared', '/usr/local/bin/cloudflared'] as $path) {
            if (is_executable($path)) {
                return $path;
            }
        }

        throw new RuntimeException('cloudflared is not installed, so Instagram cannot fetch local images. Install it with brew install cloudflared.');
    }

    private static function servesImage(string $url, bool $allowPublicDns = false): bool
    {
        $type = self::contentType($url, $allowPublicDns);

        return $type !== null && str_starts_with($type, 'image/');
    }

    private static function servesFile(string $url): bool
    {
        return self::contentType($url, false) !== null;
    }

    private static function contentType(string $url, bool $allowPublicDns): ?string
    {
        $type = self::requestType($url, null);
        if ($type !== null || ! $allowPublicDns) {
            return $type;
        }

        $host = parse_url($url, PHP_URL_HOST);
        if (! is_string($host)) {
            return null;
        }
        $ip = self::publicAddress($host);

        return $ip === null ? null : self::requestType($url, $ip);
    }

    private static function requestType(string $url, ?string $ip): ?string
    {
        $options = [
            'headers' => ['User-Agent' => 'facebookexternalhit/1.1'],
        ];
        if ($ip !== null) {
            $host = (string) parse_url($url, PHP_URL_HOST);
            $options['curl'] = [CURLOPT_RESOLVE => [$host.':443:'.$ip]];
        }

        try {
            $response = (new Client([
                'timeout' => 8,
                'http_errors' => false,
                'allow_redirects' => true,
            ]))->get($url, $options);
        } catch (\Throwable) {
            return null;
        }

        if ($response->getStatusCode() !== 200) {
            return null;
        }
        $type = strtolower(trim(strtok($response->getHeaderLine('Content-Type'), ';')));

        return str_starts_with($type, 'text/html') ? null : $type;
    }

    private static function publicAddress(string $host): ?string
    {
        if (! is_executable('/usr/bin/dig')) {
            return null;
        }

        foreach (['1.1.1.1', '8.8.8.8'] as $resolver) {
            $process = new Process(['/usr/bin/dig', '+short', '+time=2', '+tries=1', '@'.$resolver, $host, 'A']);
            $process->setTimeout(5);
            $process->run();
            foreach (preg_split('/\s+/', trim($process->getOutput())) ?: [] as $line) {
                if (filter_var($line, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                    return $line;
                }
            }
        }

        return null;
    }
}
