<?php

namespace App\Support;

/**
 * Country dial code plus national number, stored as one international string.
 */
class PhoneNumber
{
    /**
     * @return array<string, string> dial digits => country name
     */
    public static function countries(): array
    {
        $countries = [];
        foreach (CallingCodes::all() as [$code, $name]) {
            if (! array_key_exists($code, $countries)) {
                $countries[$code] = $name;
            }
        }

        return $countries;
    }

    /**
     * @return list<string>
     */
    public static function codesLongestFirst(): array
    {
        $codes = array_keys(self::countries());
        usort($codes, function (string $a, string $b) {
            return strlen($b) <=> strlen($a);
        });

        return $codes;
    }

    /**
     * @return array{0: string, 1: string} dial code including +, national number
     */
    public static function split(?string $value): array
    {
        $value = trim((string) $value);
        if ($value === '') {
            return ['+27', ''];
        }

        $digits = preg_replace('/\D/', '', $value) ?? '';
        $international = str_starts_with($value, '+') || str_starts_with(ltrim($value), '+');

        if ($international || (strlen($digits) > 9 && ! str_starts_with($digits, '0'))) {
            foreach (self::codesLongestFirst() as $code) {
                if (str_starts_with($digits, $code) && strlen($digits) > strlen($code)) {
                    return ['+'.$code, substr($digits, strlen($code))];
                }
            }
        }

        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return ['+27', $digits];
    }

    public static function compose(?string $dial, ?string $number): string
    {
        $national = preg_replace('/\D/', '', (string) $number) ?? '';
        if ($national === '') {
            return '';
        }
        if (str_starts_with($national, '0')) {
            $national = substr($national, 1);
        }

        $code = preg_replace('/\D/', '', (string) $dial) ?? '';
        if ($code === '') {
            $code = '27';
        }

        return '+'.$code.' '.$national;
    }
}
