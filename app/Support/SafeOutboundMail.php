<?php

namespace App\Support;

use Symfony\Component\Mime\Email;

/**
 * Every KAYISE IT message leaves as HTML, with a plain-text copy behind it.
 * Plain text is first and HTML is last, which is the order mail clients use
 * when they pick a preferred part. The text copy puts each link on its own
 * line so a password link can be copied whole.
 */
class SafeOutboundMail
{
    public static function apply(Email $message, string $fontFamily = "Aptos, Calibri, 'Segoe UI', Arial, sans-serif"): void
    {
        $html = self::readBody($message->getHtmlBody());
        $text = self::readBody($message->getTextBody());

        if ($html !== null) {
            $html = self::sanitizeHtml($html);
            if (trim($html) === '') {
                $html = null;
            }
        }

        if ($html === null && $text !== null) {
            $html = self::htmlFromText($text, $fontFamily);
        }

        if ($html !== null && ($text === null || self::looksLikeHtml($text))) {
            $text = self::textFromHtml($html);
        }

        if ($html !== null) {
            $message->html($html, 'utf-8');
        }

        if ($text !== null && trim($text) !== '') {
            $message->text($text, 'utf-8');
        }
    }

    public static function sanitizeHtml(string $html): string
    {
        $html = preg_replace('#<(script|iframe|object|embed|form|applet|link|base|svg|math)\b[^>]*>.*?</\1>#is', '', $html) ?? $html;
        $html = preg_replace('#<(script|iframe|object|embed|form|applet|link|base|svg|math)\b[^>]*\/?>#is', '', $html) ?? $html;
        $html = preg_replace('#<meta\b[^>]*http-equiv\s*=\s*("|\')?\s*refresh\b[^>]*>#is', '', $html) ?? $html;
        $html = preg_replace('#\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)#i', '', $html) ?? $html;

        $html = preg_replace_callback(
            '#\b(href|src|action|formaction|background|poster)\s*=\s*("|\')(.*?)\2#is',
            function (array $match): string {
                $url = self::decodeUrl($match[3]);
                if (! self::safeUrl($url)) {
                    return $match[1].'='.$match[2].'#'.$match[2];
                }

                return $match[0];
            },
            $html
        ) ?? $html;

        return preg_replace_callback(
            '#\bstyle\s*=\s*("|\')(.*?)\1#is',
            function (array $match): string {
                $css = str_replace('"', "'", $match[2]);
                $css = preg_replace('#expression\s*\([^)]*\)|javascript\s*:|vbscript\s*:|behavior\s*:[^;\'"]*|-moz-binding\s*:[^;\'"]*|@import[^;\'"]*#i', '', $css) ?? $css;

                return 'style='.$match[1].$css.$match[1];
            },
            $html
        ) ?? $html;
    }

    public static function textFromHtml(string $html): string
    {
        $html = preg_replace('#<(script|style|head)\b[^>]*>.*?</\1>#is', '', $html) ?? $html;
        $html = preg_replace_callback(
            '#<a\b[^>]*href\s*=\s*("|\')(.*?)\1[^>]*>(.*?)</a>#is',
            function (array $match): string {
                $url = self::decodeUrl($match[2]);
                $label = trim(html_entity_decode(strip_tags($match[3]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                if (! self::safeUrl($url)) {
                    return $label;
                }
                if ($label === '' || $label === $url) {
                    return "\n".$url."\n";
                }

                return "\n".$label."\n".$url."\n";
            },
            $html
        ) ?? $html;
        $html = preg_replace_callback(
            '#<img\b[^>]*alt\s*=\s*("|\')(.*?)\1[^>]*>#is',
            function (array $match): string {
                $alt = trim(html_entity_decode($match[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));

                return $alt !== '' ? "\n".$alt."\n" : '';
            },
            $html
        ) ?? $html;
        $html = preg_replace('#<br\s*/?>#i', "\n", $html) ?? $html;
        $html = preg_replace('#</(p|div|tr|h1|h2|h3|h4|li|table|blockquote)>#i', "\n", $html) ?? $html;
        $html = preg_replace('#<li\b[^>]*>#i', "\n- ", $html) ?? $html;

        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace("\u{00A0}", ' ', $text);
        $lines = preg_split("/\n/", $text) ?: [];
        $lines = array_map(static fn (string $line): string => trim($line), $lines);
        $text = implode("\n", $lines);
        $text = preg_replace("/[ \t]{2,}/", ' ', $text) ?? $text;
        $text = preg_replace("/\n{3,}/", "\n\n", $text) ?? $text;
        $text = trim($text);

        return $text === '' ? '' : $text."\n";
    }

    public static function htmlFromText(string $text, string $fontFamily): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $parts = preg_split('#(https?://[^\s<]+)#', $text, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$text];
        $body = '';
        foreach ($parts as $index => $part) {
            if ($index % 2 === 1 && preg_match('#^(https?://\S+?)([.,);:]*)$#', $part, $match) && self::safeUrl($match[1])) {
                $href = self::escape($match[1]);
                $body .= '<a href="'.$href.'">'.$href.'</a>'.self::escape($match[2]);
                continue;
            }
            $body .= self::escape($part);
        }

        $font = self::escape($fontFamily);

        return '<!DOCTYPE html><html lang="en"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>'
            .'<body style="margin:0;padding:24px;background-color:#f4f6f5;font-family:'.$font.';color:#1a1a1a;">'
            .'<div style="max-width:600px;margin:0 auto;background-color:#ffffff;padding:24px;font-size:15px;line-height:1.6;">'
            .nl2br($body, false)
            .'</div></body></html>';
    }

    public static function safeUrl(string $url): bool
    {
        $url = trim($url);
        if ($url === '' || str_starts_with($url, '#')) {
            return $url !== '';
        }
        if (str_starts_with($url, '//') || preg_match('/[\s\x00-\x1f]/', $url)) {
            return false;
        }

        $probe = preg_replace('/[\s\x00-\x1f]+/', '', self::decodeUrl($url)) ?? $url;
        if (preg_match('#^(javascript|vbscript|data):#i', $probe)) {
            return (bool) preg_match('#^data:image/(png|jpe?g|gif|webp);base64,[a-z0-9+/=]+$#i', $probe);
        }

        if (preg_match('#^(https?:|mailto:|cid:)#i', $url)) {
            return true;
        }

        return ! preg_match('#^[a-z][a-z0-9+.-]*:#i', $url);
    }

    private static function looksLikeHtml(string $text): bool
    {
        return (bool) preg_match('/<(html|body|a|p|div|br|table|script|style)\b/i', $text);
    }

    private static function decodeUrl(string $url): string
    {
        $decoded = $url;
        for ($i = 0; $i < 2; $i++) {
            $next = html_entity_decode($decoded, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($next === $decoded) {
                break;
            }
            $decoded = $next;
        }

        return trim($decoded);
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * @param  resource|string|null  $body
     */
    private static function readBody($body): ?string
    {
        if (is_resource($body)) {
            $body = stream_get_contents($body);
        }
        if (! is_string($body) || trim($body) === '') {
            return null;
        }

        return $body;
    }
}
