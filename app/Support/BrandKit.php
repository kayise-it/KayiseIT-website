<?php

namespace App\Support;

use App\Models\BrandFont;
use App\Models\BrandFontFile;
use App\Models\BrandFontUse;
use App\Models\BrandLogo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class BrandKit
{
    public const TARGETS = [
        'h1' => 'Heading 1',
        'h2' => 'Heading 2',
        'h3' => 'Heading 3',
        'h4' => 'Heading 4',
        'body' => 'Body text',
        'button' => 'Buttons',
        'nav' => 'Navigation',
        'document' => 'Documents',
        'email' => 'Emails',
    ];

    public const LOGOS = [
        'main' => [
            'label' => 'Main logo',
            'hint' => 'Full logo for light backgrounds, documents, and emails.',
        ],
        'horizontal' => [
            'label' => 'Side by side',
            'hint' => 'Symbol and name in one row. Used in the email header when the file is PNG or JPG.',
        ],
        'icon' => [
            'label' => 'Icon only',
            'hint' => 'The mark on its own. Used as the browser icon and in small spaces.',
        ],
        'stacked' => [
            'label' => 'Stacked',
            'hint' => 'Symbol above the name. Used on the large page hero.',
        ],
        'reversed' => [
            'label' => 'Reversed',
            'hint' => 'Light version for the dark header, footer, and heroes.',
        ],
        'watermark' => [
            'label' => 'Watermark',
            'hint' => 'Faint mark behind official documents. A PNG works best.',
        ],
    ];

    /**
     * @return array{fonts: Collection, uses: Collection, logos: Collection, ready: bool}
     */
    public static function snapshot(): array
    {
        if (! self::ready()) {
            return [
                'fonts' => collect(),
                'uses' => collect(),
                'logos' => collect(),
                'ready' => false,
            ];
        }

        return [
            'fonts' => self::fonts(),
            'uses' => self::uses(),
            'logos' => self::logos(),
            'ready' => true,
        ];
    }

    public static function flush(): void
    {
        if (app()->bound('brandkit.memo')) {
            app()->forgetInstance('brandkit.memo');
        }
    }

    public static function ready(): bool
    {
        return (bool) self::memo('ready', function () {
            try {
                return Schema::hasTable('brand_fonts') && Schema::hasTable('brand_logos');
            } catch (\Throwable) {
                return false;
            }
        });
    }

    public static function companyFont(): ?BrandFont
    {
        if (! self::ready()) {
            return null;
        }

        return self::fonts()->firstWhere('is_company', true);
    }

    public static function assigned(string $target): ?BrandFont
    {
        if (! self::ready() || ! array_key_exists($target, self::TARGETS)) {
            return null;
        }

        $use = self::uses()->get($target);

        return $use?->font;
    }

    /**
     * Font that should paint this item. An assignment wins. Otherwise the
     * company font. Document and email assignments also cover items inside
     * that context when those items have no assignment of their own.
     */
    public static function resolvedName(string $target, string $context = 'website'): ?string
    {
        $assigned = self::assigned($target);
        if ($assigned) {
            return $assigned->name;
        }

        if ($context === 'document' && $target !== 'document') {
            $document = self::assigned('document');
            if ($document) {
                return $document->name;
            }
        }

        if ($context === 'email' && $target !== 'email') {
            $email = self::assigned('email');
            if ($email) {
                return $email->name;
            }
        }

        return self::companyFont()?->name;
    }

    public static function cssName(?string $name): string
    {
        $name = trim((string) $name);
        $name = str_replace(['"', '\\', '<', '>', "\n", "\r"], '', $name);

        return $name !== '' ? $name : 'Aptos';
    }

    public static function websiteCss(): string
    {
        if (! self::ready()) {
            return '';
        }

        $company = self::companyFont();
        $rules = [];
        $families = [];

        if ($company && $company->files->isNotEmpty()) {
            $families[$company->id] = $company;
            $family = self::cssName($company->name);
            $rules[] = 'html body, html body *{font-family:"'.$family.'",sans-serif !important;}';
        }

        $selectors = [
            'h1' => 'html body h1, html body h1 *',
            'h2' => 'html body h2, html body h2 *',
            'h3' => 'html body h3, html body h3 *',
            'h4' => 'html body h4, html body h4 *',
            'body' => 'html body p, html body li, html body blockquote',
            'button' => 'html body button, html body [type="submit"], html body [type="button"], html body .btn',
            'nav' => 'html body nav, html body nav a, html body nav button, html body nav span',
        ];

        foreach ($selectors as $target => $selector) {
            $font = self::assigned($target);
            if (! $font || $font->files->isEmpty()) {
                continue;
            }
            if ($company && $font->id === $company->id) {
                continue;
            }
            $families[$font->id] = $font;
            $rules[] = $selector.'{font-family:"'.self::cssName($font->name).'",sans-serif !important;}';
        }

        if ($rules === []) {
            return '';
        }

        $css = self::fontFaceCss($families, false);
        $css .= implode("\n", $rules)."\n";
        $css .= 'html body .fa, html body .fas, html body .fa-solid, html body .far, html body .fa-regular{font-family:"Font Awesome 6 Free" !important;}';
        $css .= 'html body .fab, html body .fa-brands{font-family:"Font Awesome 6 Brands" !important;}';

        return $css;
    }

    /**
     * Faces embedded in official documents. Empty means keep the Aptos files.
     *
     * @return list<array{family: string, weight: string, style: string, file: string, url: string}>
     */
    public static function documentFaces(): array
    {
        if (! self::ready()) {
            return [];
        }

        $seen = [];
        $faces = [];
        $document = self::assigned('document') ?: self::companyFont();
        $fonts = [];
        if ($document) {
            $fonts[] = $document;
        }
        foreach (['h1', 'h2', 'h3', 'h4', 'body'] as $target) {
            $font = self::assigned($target);
            if ($font) {
                $fonts[] = $font;
            }
        }

        foreach ($fonts as $font) {
            if (isset($seen[$font->id])) {
                continue;
            }
            $seen[$font->id] = true;
            foreach (self::facesFor($font, true) as $face) {
                $faces[] = $face;
            }
        }

        return $faces;
    }

    public static function logoUrl(string $slot): ?string
    {
        $logo = self::logo($slot);

        return $logo ? $logo->url() : null;
    }

    public static function logo(string $slot): ?BrandLogo
    {
        if (! self::ready()) {
            return null;
        }

        return self::logos()->get($slot);
    }

    /**
     * PNG or JPG path for PDFs and email. SVG stays on the website.
     */
    public static function rasterPath(string $slot): ?string
    {
        $logo = self::logo($slot);
        if (! $logo || ! $logo->isRaster()) {
            return null;
        }

        $path = public_path($logo->path);

        return is_file($path) ? $path : null;
    }

    /**
     * @return array{url: string, invert: bool}
     */
    public static function onDarkLogo(): array
    {
        if ($url = self::logoUrl('reversed')) {
            return ['url' => $url, 'invert' => false];
        }
        if ($url = self::logoUrl('main')) {
            return ['url' => $url, 'invert' => true];
        }

        return ['url' => asset('images/logo.svg'), 'invert' => true];
    }

    /**
     * @return array{url: string, invert: bool}
     */
    public static function heroLogo(): array
    {
        if ($url = self::logoUrl('reversed')) {
            return ['url' => $url, 'invert' => false];
        }
        if ($url = self::logoUrl('stacked')) {
            return ['url' => $url, 'invert' => true];
        }

        return self::onDarkLogo();
    }

    public static function onLightLogo(string $fallback): string
    {
        return self::logoUrl('main') ?? asset($fallback);
    }

    /**
     * @return array{href: string, type: string}
     */
    public static function favicon(): array
    {
        $logo = self::logo('icon');
        if ($logo && is_file(public_path($logo->path))) {
            $type = match ($logo->extension()) {
                'svg' => 'image/svg+xml',
                'webp' => 'image/webp',
                'jpg', 'jpeg' => 'image/jpeg',
                default => 'image/png',
            };

            return ['href' => $logo->url(), 'type' => $type];
        }

        return [
            'href' => asset('images/kayise_IT_logo_No_Background.png'),
            'type' => 'image/png',
        ];
    }

    /**
     * @param  array<int, BrandFont>  $families
     */
    public static function fontFaceCss(array $families, bool $numericWeight): string
    {
        $css = '';
        foreach ($families as $font) {
            foreach ($font->files as $file) {
                if (! is_file($file->absolutePath())) {
                    continue;
                }
                $weight = $numericWeight ? (string) $file->weight : ($file->weight >= 600 ? 'bold' : 'normal');
                $format = self::format($file->extension());
                $src = route('brand.font.file', ['file' => basename($file->path)]);
                $css .= '@font-face{font-family:"'.self::cssName($font->name).'";font-weight:'.$weight
                    .';font-style:'.$file->style.';font-display:swap;src:url("'.$src.'") format("'.$format.'");}'."\n";
            }
        }

        return $css;
    }

    /**
     * @return list<array{family: string, weight: string, style: string, file: string, url: string}>
     */
    public static function facesFor(BrandFont $font, bool $forPdf): array
    {
        $faces = [];
        $embeddable = $font->files->filter(function (BrandFontFile $file) use ($forPdf) {
            if (! is_file($file->absolutePath())) {
                return false;
            }

            return ! $forPdf || in_array($file->extension(), ['ttf', 'otf'], true);
        });

        $hasBold = $embeddable->contains(fn (BrandFontFile $file) => $file->weight >= 600 && $file->style === 'normal');

        foreach ($embeddable as $file) {
            $faces[] = self::faceRow($font, $file, $file->weight >= 600 ? 'bold' : 'normal');
        }

        if ($forPdf && ! $hasBold) {
            $regular = $embeddable->first(fn (BrandFontFile $file) => $file->style === 'normal');
            if ($regular) {
                $faces[] = self::faceRow($font, $regular, 'bold');
            }
        }

        return $faces;
    }

    public static function cleanSvg(string $svg): ?string
    {
        $svg = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $svg) ?? $svg;
        $svg = preg_replace('/<foreignObject\b[^>]*>.*?<\/foreignObject>/is', '', $svg) ?? $svg;
        $svg = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $svg) ?? $svg;
        $svg = preg_replace('/javascript\s*:/i', '', $svg) ?? $svg;

        if (! preg_match('/<svg\b/i', $svg)) {
            return null;
        }

        return $svg;
    }

    /**
     * @return array{family: string, weight: string, style: string, file: string, url: string}
     */
    protected static function faceRow(BrandFont $font, BrandFontFile $file, string $weight): array
    {
        return [
            'family' => self::cssName($font->name),
            'weight' => $weight,
            'style' => $file->style === 'italic' ? 'italic' : 'normal',
            'file' => $file->absolutePath(),
            'url' => route('brand.font.file', ['file' => basename($file->path)]),
            'format' => self::format($file->extension()),
        ];
    }

    protected static function format(string $extension): string
    {
        return match ($extension) {
            'otf' => 'opentype',
            'woff' => 'woff',
            'woff2' => 'woff2',
            default => 'truetype',
        };
    }

    protected static function fonts(): Collection
    {
        return self::memo('fonts', fn () => BrandFont::query()->with('files')->orderBy('name')->get());
    }

    protected static function uses(): Collection
    {
        return self::memo('uses', fn () => BrandFontUse::query()->with('font.files')->get()->keyBy('target'));
    }

    protected static function logos(): Collection
    {
        return self::memo('logos', fn () => BrandLogo::query()->get()->keyBy('slot'));
    }

    protected static function memo(string $key, callable $load): mixed
    {
        $bag = app()->bound('brandkit.memo') ? app('brandkit.memo') : [];
        if (! array_key_exists($key, $bag)) {
            $bag[$key] = $load();
            app()->instance('brandkit.memo', $bag);
        }

        return app('brandkit.memo')[$key];
    }
}
