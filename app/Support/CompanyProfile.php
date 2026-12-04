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
        'address',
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
        config(['contracts.company' => config('company')]);
    }

    public static function phoneHref(): string
    {
        $digits = preg_replace('/\D+/', '', (string) config('company.phone'));

        return is_string($digits) && $digits !== '' ? 'tel:+'.$digits : '#';
    }

    /**
     * Values for the General settings form. Saved profile, otherwise the file.
     *
     * @return array<string, string>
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
            'header_address' => implode("\n", array_map('strval', (array) ($company['header_address'] ?? []))),
            'footer_address' => (string) ($company['footer_address'] ?? ''),
            'directors' => implode("\n", array_map('strval', (array) ($company['directors'] ?? []))),
            'signatory_name' => (string) ($company['signatory_name'] ?? ''),
            'signatory_capacity' => (string) ($company['signatory_capacity'] ?? ''),
        ];
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public static function save(array $input): void
    {
        $lines = self::lines((string) ($input['header_address'] ?? ''));
        $directors = self::lines((string) ($input['directors'] ?? ''));
        $website = trim((string) ($input['website'] ?? ''));
        $websiteUrl = preg_match('#^https?://#i', $website) === 1
            ? $website
            : 'https://'.ltrim($website, '/');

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
            'address' => implode(' ', $lines),
            'header_address' => $lines,
            'footer_address' => trim((string) $input['footer_address']),
            'directors' => $directors,
            'signatory_name' => trim((string) $input['signatory_name']),
            'signatory_capacity' => trim((string) $input['signatory_capacity']),
        ];
        $settings->save();

        self::apply();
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
