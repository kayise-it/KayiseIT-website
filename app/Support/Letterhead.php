<?php

namespace App\Support;

class Letterhead
{
    /**
     * KIT_Template theme font (styles.xml docDefaults: Aptos, 12pt).
     * Emails list it first so Outlook uses it, then Calibri and Arial.
     * Families are single-quoted so the stack is safe inside style="...".
     */
    public static function fontStack(string $target = 'document', ?string $context = null): string
    {
        $context ??= $target === 'email' ? 'email' : 'document';
        $fallback = "Aptos, Calibri, 'Segoe UI', Arial, sans-serif";
        $name = BrandKit::resolvedName($target, $context);
        if (! $name) {
            return $fallback;
        }

        return self::quoteFamily(BrandKit::cssName($name)).', '.$fallback;
    }

    /**
     * A font-family token that cannot close a style attribute or a CSS string.
     */
    public static function quoteFamily(string $name): string
    {
        $name = str_replace(["'", '"', '\\', ';', '{', '}', '<', '>', ','], '', $name);
        $name = trim($name);

        return "'".($name !== '' ? $name : 'Aptos')."'";
    }

    public static function documentFamily(): string
    {
        return BrandKit::cssName(BrandKit::resolvedName('document', 'document') ?? 'Aptos');
    }

    /**
     * Heading and body rules for official documents when they differ from the document font.
     */
    public static function documentRules(): string
    {
        $base = self::documentFamily();
        $css = '';
        $map = [
            'h1' => 'h1, .doc-title',
            'h2' => 'h2',
            'h3' => 'h3',
            'h4' => 'h4',
            'body' => 'p, li, td',
        ];

        foreach ($map as $target => $selector) {
            $name = BrandKit::cssName(BrandKit::resolvedName($target, 'document') ?? $base);
            if ($name === $base) {
                continue;
            }
            $css .= $selector.'{font-family:"'.$name.'",sans-serif;}';
        }

        return $css;
    }

    /**
     * Regular, bold, italic and bold-italic. Copied from the Office theme
     * so official documents embed the same face as the Word template.
     *
     * @return list<array{weight: string, style: string, file: string, web: string}>
     */
    public static function fontFiles(): array
    {
        $brand = BrandKit::documentFaces();
        if ($brand !== []) {
            return $brand;
        }

        return self::aptosFiles();
    }

    /**
     * @return list<array{family: string, weight: string, style: string, file: string, web: string}>
     */
    protected static function aptosFiles(): array
    {
        $dir = resource_path('fonts/aptos');

        return [
            ['family' => 'Aptos', 'weight' => 'normal', 'style' => 'normal', 'file' => $dir.'/Aptos.ttf', 'web' => 'Aptos.ttf'],
            ['family' => 'Aptos', 'weight' => 'bold', 'style' => 'normal', 'file' => $dir.'/Aptos-Bold.ttf', 'web' => 'Aptos-Bold.ttf'],
            ['family' => 'Aptos', 'weight' => 'normal', 'style' => 'italic', 'file' => $dir.'/Aptos-Italic.ttf', 'web' => 'Aptos-Italic.ttf'],
            ['family' => 'Aptos', 'weight' => 'bold', 'style' => 'italic', 'file' => $dir.'/Aptos-Bold-Italic.ttf', 'web' => 'Aptos-Bold-Italic.ttf'],
        ];
    }

    /**
     * @font-face rules. PDFs point at the files on disk (dompdf subsets them).
     * On-screen documents load the same files through the document font route.
     */
    public static function fontFaceCss(bool $forPdf): string
    {
        $css = '';
        foreach (self::fontFiles() as $face) {
            $src = $forPdf
                ? str_replace('\\', '/', $face['file'])
                : ($face['url'] ?? url('/documents/fonts/'.$face['web']));
            $family = $face['family'] ?? 'Aptos';
            $format = $face['format'] ?? 'truetype';
            $css .= '@font-face{font-family:"'.$family.'";font-weight:'.$face['weight'].';font-style:'.$face['style']
                .';src:url("'.$src.'") format("'.$format.'");}'."\n";
        }

        return $css;
    }

    /**
     * Company details from config/company.php, with logo URLs resolved
     * for the current host when the config file could not call asset().
     */
    public static function company(): array
    {
        $company = config('company', []);
        $fallbackLogo = asset($company['logo_public'] ?? 'images/letterhead/kayise-logo.png');
        $emailLogo = BrandKit::rasterPath('horizontal') ? BrandKit::logoUrl('horizontal') : null;
        $emailLogo ??= BrandKit::rasterPath('main') ? BrandKit::logoUrl('main') : null;
        $company['logo_url'] = $emailLogo ?? $fallbackLogo;
        $company['logo_screen_url'] = BrandKit::logoUrl('main') ?? $company['logo_url'];
        $company['watermark_url'] = BrandKit::logoUrl('watermark')
            ?? asset($company['watermark_public'] ?? 'images/letterhead/kayise-watermark.png');
        $company['brand_green'] = BrandKit::color('footer_green');
        $company['header_green'] = BrandKit::color('header_green');

        return $company;
    }

    /**
     * Base64 data URI for a letterhead image. Dompdf has remote loading off,
     * so PDFs must embed images this way. $name is "logo" or "watermark".
     */
    public static function dataUri(string $name): string
    {
        $company = config('company');
        $path = match ($name) {
            'logo' => BrandKit::rasterPath('main') ?? BrandKit::rasterPath('horizontal') ?? ($company['logo_path'] ?? null),
            'watermark' => BrandKit::rasterPath('watermark') ?? ($company['watermark_path'] ?? null),
            default => public_path('images/letterhead/'.$name),
        };

        if (! is_string($path) || ! is_file($path)) {
            throw new \RuntimeException('Letterhead image is missing: '.$name);
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            default => 'image/png',
        };

        return 'data:'.$mime.';base64,'.base64_encode((string) file_get_contents($path));
    }

    /**
     * Footer rows from the template: left column and right column.
     *
     * @return list<array{left: string, right: string, left_html: string, right_html: string}>
     */
    public static function footerLines(): array
    {
        $c = self::company();
        $directors = implode(', ', (array) ($c['directors'] ?? []));
        $phone = (string) ($c['phone'] ?? '');
        $website = (string) ($c['website'] ?? '');
        $websiteUrl = (string) ($c['website_url'] ?? '');

        $telephone = 'Telephone: '.$phone.'  '.$website;
        $telephoneHtml = '<strong>Telephone:</strong> '.e($phone)
            .' <a href="'.e($websiteUrl).'" style="color:#111111;text-decoration:none;">'.e($website).'</a>';

        return [
            [
                'left' => (string) ($c['legal_name'] ?? ''),
                'right' => 'Reg No. '.($c['registration'] ?? ''),
                'left_html' => '<strong>'.e($c['legal_name'] ?? '').'</strong>',
                'right_html' => '<strong>Reg No.</strong> '.e($c['registration'] ?? ''),
            ],
            [
                'left' => (string) ($c['footer_address'] ?? ''),
                'right' => 'Directors: '.$directors,
                'left_html' => e($c['footer_address'] ?? ''),
                'right_html' => '<strong>Directors:</strong> '.e($directors),
            ],
            [
                'left' => $telephone,
                'right' => 'VAT: '.($c['vat'] ?? ''),
                'left_html' => $telephoneHtml,
                'right_html' => '<strong>VAT:</strong> '.e($c['vat'] ?? ''),
            ],
        ];
    }
}
