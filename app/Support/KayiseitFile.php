<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Canonical KAYISE IT company dossier (legal, tax, banking, narrative).
 * Seed lives in database/data/kayiseit.json; live edits in storage/app/kayiseit.json.
 * Only the superadmin may save changes through the dashboard editor.
 */
class KayiseitFile
{
    public const STORAGE_KEY = 'kayiseit.json';

    /**
     * @return array<string, mixed>
     */
    public static function get(): array
    {
        $disk = Storage::disk('local');
        if ($disk->exists(self::STORAGE_KEY)) {
            $decoded = json_decode($disk->get(self::STORAGE_KEY), true);
            if (is_array($decoded) && $decoded !== []) {
                return self::normalize($decoded);
            }
        }

        return self::seed();
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public static function save(array $input): void
    {
        $data = self::normalize($input);
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            throw new RuntimeException('Could not encode the KAYISEIT file.');
        }

        Storage::disk('local')->put(self::STORAGE_KEY, $json."\n");
    }

    /**
     * Reset the live file to the versioned seed (superadmin recovery).
     */
    public static function resetToSeed(): void
    {
        self::save(self::seed());
    }

    public static function seedPath(): string
    {
        $path = database_path('data/kayiseit.json');
        if (is_file($path)) {
            return $path;
        }

        $fallback = base_path('public/database/data/kayiseit.json');
        if (is_file($fallback)) {
            return $fallback;
        }

        return $path;
    }

    /**
     * @return array<string, mixed>
     */
    public static function seed(): array
    {
        $path = self::seedPath();
        if (! is_file($path)) {
            throw new RuntimeException('Missing database/data/kayiseit.json seed file.');
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        if (! is_array($decoded) || $decoded === []) {
            throw new RuntimeException('Invalid kayiseit.json seed file.');
        }

        return self::normalize($decoded);
    }

    /**
     * Flat values for the dashboard edit form.
     *
     * @return array<string, string>
     */
    public static function form(): array
    {
        $data = self::get();
        $address = is_array($data['address'] ?? null) ? $data['address'] : [];
        $contact = is_array($data['contact'] ?? null) ? $data['contact'] : [];
        $bank = is_array($data['bank'] ?? null) ? $data['bank'] : [];
        $principles = is_array($data['principles'] ?? null) ? $data['principles'] : [];

        $principleLines = [];
        foreach ($principles as $item) {
            if (! is_array($item)) {
                continue;
            }
            $name = trim((string) ($item['name'] ?? ''));
            $description = trim((string) ($item['description'] ?? ''));
            if ($name === '' && $description === '') {
                continue;
            }
            $principleLines[] = $name === '' ? $description : ($name.': '.$description);
        }

        return [
            'name' => (string) ($data['name'] ?? ''),
            'legal_name' => (string) ($data['legal_name'] ?? ''),
            'trading_as' => (string) ($data['trading_as'] ?? ''),
            'registration' => (string) ($data['registration'] ?? ''),
            'registration_digits' => (string) ($data['registration_digits'] ?? ''),
            'income_tax' => (string) ($data['income_tax'] ?? ''),
            'vat' => (string) ($data['vat'] ?? ''),
            'sdl' => (string) ($data['sdl'] ?? ''),
            'sdl_levy' => (string) ($data['sdl_levy'] ?? ''),
            'sic_code' => (string) ($data['sic_code'] ?? ''),
            'paye' => (string) ($data['paye'] ?? ''),
            'uif' => (string) ($data['uif'] ?? ''),
            'bank_account_number' => (string) ($bank['account_number'] ?? ''),
            'bank_branch_code' => (string) ($bank['branch_code'] ?? ''),
            'address_full' => (string) ($address['full'] ?? ''),
            'address_suite' => (string) ($address['suite'] ?? ''),
            'address_building' => (string) ($address['building'] ?? ''),
            'address_street' => (string) ($address['street'] ?? ''),
            'address_city' => (string) ($address['city'] ?? ''),
            'address_postal_code' => (string) ($address['postal_code'] ?? ''),
            'address_country' => (string) ($address['country'] ?? 'South Africa'),
            'phone' => (string) ($contact['phone'] ?? ''),
            'email' => (string) ($contact['email'] ?? ''),
            'website' => (string) ($contact['website'] ?? ''),
            'website_url' => (string) ($contact['website_url'] ?? ''),
            'directors' => implode("\n", array_map('strval', (array) ($data['directors'] ?? []))),
            'signatory_name' => (string) ($data['signatory_name'] ?? ''),
            'signatory_capacity' => (string) ($data['signatory_capacity'] ?? ''),
            'summary' => (string) ($data['summary'] ?? ''),
            'services' => implode("\n", array_map('strval', (array) ($data['services'] ?? []))),
            'project_approach' => implode("\n", array_map('strval', (array) ($data['project_approach'] ?? []))),
            'vision' => (string) ($data['vision'] ?? ''),
            'mission' => (string) ($data['mission'] ?? ''),
            'objectives' => implode("\n", array_map('strval', (array) ($data['objectives'] ?? []))),
            'principles' => implode("\n", $principleLines),
            'ai_representation' => (string) ($data['ai_representation'] ?? ''),
        ];
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public static function fromForm(array $input): array
    {
        $fullAddress = trim((string) ($input['address_full'] ?? ''));
        $suite = trim((string) ($input['address_suite'] ?? ''));
        $building = trim((string) ($input['address_building'] ?? ''));
        $street = trim((string) ($input['address_street'] ?? ''));
        $city = trim((string) ($input['address_city'] ?? ''));
        $postal = trim((string) ($input['address_postal_code'] ?? ''));
        $country = trim((string) ($input['address_country'] ?? 'South Africa'));

        if ($fullAddress === '') {
            $parts = array_filter([$suite, $building, $street, $city, $postal], fn (string $p) => $p !== '');
            $fullAddress = implode(', ', $parts);
        }

        $website = trim((string) ($input['website'] ?? ''));
        $websiteUrl = trim((string) ($input['website_url'] ?? ''));
        if ($websiteUrl === '' && $website !== '') {
            $websiteUrl = preg_match('#^https?://#i', $website) === 1
                ? $website
                : 'https://'.ltrim($website, '/');
        }

        return self::normalize([
            'name' => $input['name'] ?? '',
            'legal_name' => $input['legal_name'] ?? '',
            'trading_as' => $input['trading_as'] ?? '',
            'registration' => $input['registration'] ?? '',
            'registration_digits' => $input['registration_digits'] ?? '',
            'income_tax' => $input['income_tax'] ?? '',
            'vat' => $input['vat'] ?? '',
            'sdl' => $input['sdl'] ?? '',
            'sdl_levy' => $input['sdl_levy'] ?? '',
            'sic_code' => $input['sic_code'] ?? '',
            'paye' => $input['paye'] ?? '',
            'uif' => $input['uif'] ?? '',
            'bank' => [
                'account_number' => $input['bank_account_number'] ?? '',
                'branch_code' => $input['bank_branch_code'] ?? '',
            ],
            'address' => [
                'suite' => $suite,
                'building' => $building,
                'street' => $street,
                'city' => $city,
                'postal_code' => $postal,
                'country' => $country !== '' ? $country : 'South Africa',
                'full' => $fullAddress,
            ],
            'contact' => [
                'phone' => $input['phone'] ?? '',
                'email' => $input['email'] ?? '',
                'website' => $website,
                'website_url' => $websiteUrl,
            ],
            'directors' => self::lines((string) ($input['directors'] ?? '')),
            'signatory_name' => $input['signatory_name'] ?? '',
            'signatory_capacity' => $input['signatory_capacity'] ?? '',
            'summary' => $input['summary'] ?? '',
            'services' => self::lines((string) ($input['services'] ?? '')),
            'project_approach' => self::lines((string) ($input['project_approach'] ?? '')),
            'vision' => $input['vision'] ?? '',
            'mission' => $input['mission'] ?? '',
            'objectives' => self::lines((string) ($input['objectives'] ?? '')),
            'principles' => self::principleLines((string) ($input['principles'] ?? '')),
            'ai_representation' => $input['ai_representation'] ?? '',
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private static function normalize(array $data): array
    {
        $address = is_array($data['address'] ?? null) ? $data['address'] : [];
        $contact = is_array($data['contact'] ?? null) ? $data['contact'] : [];
        $bank = is_array($data['bank'] ?? null) ? $data['bank'] : [];

        $services = self::stringList($data['services'] ?? []);
        $approach = self::stringList($data['project_approach'] ?? []);
        $objectives = self::stringList($data['objectives'] ?? []);
        $directors = self::stringList($data['directors'] ?? []);
        $principles = self::normalizePrinciples($data['principles'] ?? []);

        return [
            'name' => trim((string) ($data['name'] ?? '')),
            'legal_name' => trim((string) ($data['legal_name'] ?? '')),
            'trading_as' => trim((string) ($data['trading_as'] ?? '')),
            'registration' => trim((string) ($data['registration'] ?? '')),
            'registration_digits' => trim((string) ($data['registration_digits'] ?? '')),
            'income_tax' => trim((string) ($data['income_tax'] ?? '')),
            'vat' => trim((string) ($data['vat'] ?? '')),
            'sdl' => trim((string) ($data['sdl'] ?? '')),
            'sdl_levy' => trim((string) ($data['sdl_levy'] ?? '')),
            'sic_code' => trim((string) ($data['sic_code'] ?? '')),
            'paye' => trim((string) ($data['paye'] ?? '')),
            'uif' => trim((string) ($data['uif'] ?? '')),
            'bank' => [
                'account_number' => trim((string) ($bank['account_number'] ?? '')),
                'branch_code' => trim((string) ($bank['branch_code'] ?? '')),
            ],
            'address' => [
                'suite' => trim((string) ($address['suite'] ?? '')),
                'building' => trim((string) ($address['building'] ?? '')),
                'street' => trim((string) ($address['street'] ?? '')),
                'city' => trim((string) ($address['city'] ?? '')),
                'postal_code' => trim((string) ($address['postal_code'] ?? '')),
                'country' => trim((string) ($address['country'] ?? 'South Africa')) ?: 'South Africa',
                'full' => trim((string) ($address['full'] ?? '')),
            ],
            'contact' => [
                'phone' => trim((string) ($contact['phone'] ?? '')),
                'email' => trim((string) ($contact['email'] ?? '')),
                'website' => trim((string) ($contact['website'] ?? '')),
                'website_url' => trim((string) ($contact['website_url'] ?? '')),
            ],
            'directors' => $directors,
            'signatory_name' => trim((string) ($data['signatory_name'] ?? '')),
            'signatory_capacity' => trim((string) ($data['signatory_capacity'] ?? '')),
            'summary' => trim((string) ($data['summary'] ?? '')),
            'services' => $services,
            'project_approach' => $approach,
            'vision' => trim((string) ($data['vision'] ?? '')),
            'mission' => trim((string) ($data['mission'] ?? '')),
            'objectives' => $objectives,
            'principles' => $principles,
            'ai_representation' => trim((string) ($data['ai_representation'] ?? '')),
        ];
    }

    /**
     * @param  mixed  $value
     * @return list<string>
     */
    private static function stringList(mixed $value): array
    {
        if (is_string($value)) {
            return self::lines($value);
        }

        if (! is_array($value)) {
            return [];
        }

        return array_values(array_filter(array_map(
            fn ($item) => trim((string) $item),
            $value
        ), fn (string $item) => $item !== ''));
    }

    /**
     * @param  mixed  $value
     * @return list<array{name: string, description: string}>
     */
    private static function normalizePrinciples(mixed $value): array
    {
        if (is_string($value)) {
            return self::principleLines($value);
        }

        if (! is_array($value)) {
            return [];
        }

        $out = [];
        foreach ($value as $item) {
            if (is_string($item)) {
                $parsed = self::principleLines($item);
                if ($parsed !== []) {
                    $out[] = $parsed[0];
                }
                continue;
            }
            if (! is_array($item)) {
                continue;
            }
            $name = trim((string) ($item['name'] ?? ''));
            $description = trim((string) ($item['description'] ?? ''));
            if ($name === '' && $description === '') {
                continue;
            }
            $out[] = ['name' => $name, 'description' => $description];
        }

        return $out;
    }

    /**
     * @return list<array{name: string, description: string}>
     */
    private static function principleLines(string $value): array
    {
        $out = [];
        foreach (self::lines($value) as $line) {
            if (preg_match('/^([^:]+):\s*(.+)$/u', $line, $m) === 1) {
                $out[] = ['name' => trim($m[1]), 'description' => trim($m[2])];
            } else {
                $out[] = ['name' => '', 'description' => $line];
            }
        }

        return $out;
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
