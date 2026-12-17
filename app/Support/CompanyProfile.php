<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;

class CompanyProfile
{
    /**
     * Keys stored on the settings row and written over config/company.php.
     *
     * @var list<string>
     */
    public const KEYS = [
        'name',
        'legal_name',
        'registration',
        'vat',
        'phone',
        'email',
        'website',
        'website_url',
        'city',
        'address',
        'addresses',
        'header_address',
        'footer_address',
        'directors',
        'signatory_name',
        'signatory_capacity',
    ];

    /**
     * Saved profile wins over the file defaults for this request.
     * Letterhead, contracts, and PDFs all read config('company').
     */
    public static function apply(): void
    {
        try {
            if (! Schema::hasTable('site_settings') || ! Schema::hasColumn('site_settings', 'company_profile')) {
                return;
            }
        } catch (\Throwable $e) {
            return;
        }

        $row = SiteSetting::query()->first();
        $saved = $row?->company_profile;
        if (! is_array($saved) || $saved === []) {
            return;
        }

        $overlay = [];
        foreach (self::KEYS as $key) {
            if (array_key_exists($key, $saved)) {
                $overlay['company.'.$key] = $saved[$key];
            }
        }

        if ($overlay === []) {
            return;
        }

        config($overlay);

        // Older saved profiles omit city; use the primary place label on the contact page.
        if (! array_key_exists('company.city', $overlay)) {
            $label = trim((string) (config('company.addresses.0.label') ?? ''));
            if ($label !== '') {
                config(['company.city' => $label]);
            }
        }

        config(['contracts.company' => config('company')]);
    }

    public static function phoneHref(): string
    {
        $digits = preg_replace('/\D+/', '', (string) config('company.phone'));

        return is_string($digits) && $digits !== '' ? 'tel:+'.$digits : '#';
    }

    /**
     * Google Maps directions link for the primary office.
     */
    public static function mapsUrl(): string
    {
        $point = self::mapsQuery();

        return $point !== ''
            ? 'https://www.google.com/maps/search/?api=1&query='.$point
            : '#';
    }

    /**
     * Embeddable Google Maps iframe src for the primary office.
     */
    public static function mapsEmbedUrl(): string
    {
        $point = self::mapsQuery();

        return $point !== ''
            ? 'https://maps.google.com/maps?q='.$point.'&z=16&output=embed'
            : '';
    }

    private static function mapsQuery(): string
    {
        $coords = self::primaryCoordinates();
        if ($coords !== null) {
            return rawurlencode($coords['lat'].','.$coords['lng']);
        }

        $address = trim((string) config('company.address'));

        return $address !== '' ? rawurlencode($address) : '';
    }

    /**
     * Values for the General settings form. Saved profile, otherwise the file.
     *
     * @return array{
     *     name: string,
     *     legal_name: string,
     *     registration: string,
     *     vat: string,
     *     phone: string,
     *     email: string,
     *     website: string,
     *     directors: string,
     *     signatory_name: string,
     *     signatory_capacity: string,
     *     addresses: list<array{label: string, lines: string, lat: ?float, lng: ?float, place_id: string}>
     * }
     */
    public static function form(): array
    {
        $company = config('company', []);

        return [
            'name' => (string) ($company['name'] ?? ''),
            'legal_name' => (string) ($company['legal_name'] ?? ''),
            'registration' => (string) ($company['registration'] ?? ''),
            'vat' => (string) ($company['vat'] ?? ''),
            'phone' => (string) ($company['phone'] ?? ''),
            'email' => (string) ($company['email'] ?? ''),
            'website' => (string) ($company['website'] ?? ''),
            'directors' => implode("\n", array_map('strval', (array) ($company['directors'] ?? []))),
            'signatory_name' => (string) ($company['signatory_name'] ?? ''),
            'signatory_capacity' => (string) ($company['signatory_capacity'] ?? ''),
            'addresses' => self::formAddresses(),
        ];
    }

    /**
     * Primary office coordinates for maps embeds, when Google Places saved them.
     *
     * @return array{lat: float, lng: float}|null
     */
    public static function primaryCoordinates(): ?array
    {
        $offices = self::officeList();
        if ($offices === []) {
            return null;
        }

        $lat = $offices[0]['lat'] ?? null;
        $lng = $offices[0]['lng'] ?? null;
        if (! is_float($lat) && ! is_int($lat)) {
            return null;
        }
        if (! is_float($lng) && ! is_int($lng)) {
            return null;
        }

        return ['lat' => (float) $lat, 'lng' => (float) $lng];
    }

    /**
     * Place-of-work options for staff contracts, derived from company addresses.
     *
     * @return list<string>
     */
    public static function addresses(): array
    {
        $out = [];
        foreach (self::officeList() as $office) {
            $phrase = self::workLocationPhrase($office['label']);
            if ($phrase !== '' && ! in_array($phrase, $out, true)) {
                $out[] = $phrase;
            }
        }

        if ($out !== []) {
            return $out;
        }

        $city = trim((string) (config('company.city') ?: 'Nelspruit'));

        return [self::workLocationPhrase($city)];
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public static function save(array $input): void
    {
        $directors = self::lines((string) ($input['directors'] ?? ''));
        $offices = self::normalizeOffices($input['addresses'] ?? []);
        $website = trim((string) ($input['website'] ?? ''));
        $websiteUrl = preg_match('#^https?://#i', $website) === 1
            ? $website
            : 'https://'.ltrim($website, '/');

        if ($offices === []) {
            $city = trim((string) (config('company.city') ?: 'Nelspruit'));
            $offices = [[
                'label' => $city,
                'lines' => [
                    'Office 2, Second Floor, Nelbro Building,',
                    '39B Brown Street, Nelspruit,',
                    '1200',
                ],
                'lat' => null,
                'lng' => null,
                'place_id' => null,
            ]];
        }

        $primary = $offices[0];
        $headerLines = $primary['lines'];
        $singleLine = self::singleLine($headerLines);
        $footer = self::footerLine($headerLines);
        $city = trim((string) $primary['label']);
        if ($city === '') {
            $city = trim((string) (config('company.city') ?: 'Nelspruit'));
        }

        $settings = SiteSetting::current();
        $settings->company_profile = [
            'name' => trim((string) $input['name']),
            'legal_name' => trim((string) $input['legal_name']),
            'registration' => trim((string) $input['registration']),
            'vat' => trim((string) $input['vat']),
            'phone' => trim((string) $input['phone']),
            'email' => trim((string) $input['email']),
            'website' => $website,
            'website_url' => $websiteUrl,
            'city' => $city,
            'address' => $singleLine,
            'addresses' => $offices,
            'header_address' => $headerLines,
            'footer_address' => $footer,
            'directors' => $directors,
            'signatory_name' => trim((string) $input['signatory_name']),
            'signatory_capacity' => trim((string) $input['signatory_capacity']),
        ];
        $settings->save();

        self::apply();
    }

    public static function workLocationPhrase(string $label): string
    {
        $label = trim($label);
        if ($label === '') {
            return '';
        }

        if (preg_match('/^the company\'s offices\b/i', $label) === 1) {
            return $label;
        }

        return "the Company's offices in {$label}";
    }

    /**
     * @return list<array{label: string, lines: list<string>, lat: ?float, lng: ?float, place_id: ?string}>
     */
    private static function officeList(): array
    {
        return self::normalizeOffices(config('company.addresses') ?? []);
    }

    /**
     * @return list<array{label: string, lines: string, lat: ?float, lng: ?float, place_id: string}>
     */
    private static function formAddresses(): array
    {
        $offices = self::officeList();
        if ($offices === []) {
            $header = implode("\n", array_map('strval', (array) (config('company.header_address') ?? [])));
            $city = trim((string) (config('company.city') ?: 'Nelspruit'));

            return [[
                'label' => $city,
                'lines' => $header !== '' ? $header : "Office 2, Second Floor, Nelbro Building,\n39B Brown Street, Nelspruit,\n1200",
                'lat' => null,
                'lng' => null,
                'place_id' => '',
            ]];
        }

        return array_map(fn (array $office) => [
            'label' => $office['label'],
            'lines' => implode("\n", $office['lines']),
            'lat' => $office['lat'],
            'lng' => $office['lng'],
            'place_id' => (string) ($office['place_id'] ?? ''),
        ], $offices);
    }

    /**
     * @param  mixed  $value
     * @return list<array{label: string, lines: list<string>, lat: ?float, lng: ?float, place_id: ?string}>
     */
    private static function normalizeOffices(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        $out = [];
        $seen = [];

        foreach ($value as $item) {
            $office = self::normalizeOffice($item);
            if ($office === null) {
                continue;
            }
            $key = mb_strtolower($office['label'].'|'.implode("\n", $office['lines']));
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $out[] = $office;
        }

        return $out;
    }

    /**
     * @param  mixed  $item
     * @return array{label: string, lines: list<string>, lat: ?float, lng: ?float, place_id: ?string}|null
     */
    private static function normalizeOffice(mixed $item): ?array
    {
        if (is_string($item)) {
            $text = trim($item);
            if ($text === '') {
                return null;
            }

            $label = $text;
            if (preg_match('/^the company\'s offices in\s+(.+)$/i', $text, $m) === 1) {
                $label = trim($m[1]);
            }

            $header = array_map('strval', (array) (config('company.header_address') ?? []));
            $lines = self::lines($text);
            if (count($lines) === 1 && $header !== []) {
                $lines = array_values(array_filter(array_map('trim', $header), fn (string $line) => $line !== ''));
            }

            return [
                'label' => $label !== '' ? $label : 'Office',
                'lines' => $lines !== [] ? $lines : [$text],
                'lat' => null,
                'lng' => null,
                'place_id' => null,
            ];
        }

        if (! is_array($item)) {
            return null;
        }

        $label = trim((string) ($item['label'] ?? ''));
        $rawLines = $item['lines'] ?? '';
        // Saved offices store lines as list<string>; the settings form posts a multiline string.
        if (is_array($rawLines)) {
            $lines = array_values(array_filter(array_map(
                fn ($line) => trim((string) $line),
                $rawLines
            ), fn (string $line) => $line !== ''));
        } else {
            $lines = self::lines((string) $rawLines);
        }

        if ($label === '' && $lines === []) {
            return null;
        }

        if ($label === '') {
            $label = self::guessLabel($lines);
        }

        if ($lines === []) {
            $lines = [$label];
        }

        return [
            'label' => $label,
            'lines' => $lines,
            'lat' => self::coordinate($item['lat'] ?? null),
            'lng' => self::coordinate($item['lng'] ?? null),
            'place_id' => self::nullableString($item['place_id'] ?? null),
        ];
    }

    private static function coordinate(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (! is_numeric($value)) {
            return null;
        }

        return (float) $value;
    }

    private static function nullableString(mixed $value): ?string
    {
        $text = trim((string) $value);

        return $text !== '' ? $text : null;
    }

    /**
     * @param  list<string>  $lines
     */
    private static function guessLabel(array $lines): string
    {
        $blob = implode(' ', $lines);
        if (preg_match('/\b(Nelspruit|Mbombela|Johannesburg|Pretoria|Cape Town|Durban|Polokwane|Bloemfontein)\b/i', $blob, $m) === 1) {
            return $m[1];
        }

        return 'Office';
    }

    /**
     * @param  list<string>  $lines
     */
    private static function singleLine(array $lines): string
    {
        $parts = array_map(fn (string $line) => rtrim(trim($line), ','), $lines);

        return trim(implode(', ', array_filter($parts, fn (string $part) => $part !== '')));
    }

    /**
     * @param  list<string>  $lines
     */
    private static function footerLine(array $lines): string
    {
        $line = self::singleLine($lines);
        if ($line === '') {
            return '';
        }

        if (stripos($line, 'South Africa') === false) {
            $line .= ', South Africa';
        }

        return $line;
    }

    /**
     * @return list<string>
     */
    private static function lines(string $value): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $value) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $line) => $line !== ''));
    }
}
