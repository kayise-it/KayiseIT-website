<?php

namespace App\Services\Lmis;

use App\Support\ProgramFormFields;
use Carbon\Carbon;
use Illuminate\Support\Carbon as IlluminateCarbon;

/**
 * Read-only programme shape for Website UI — sourced from LMIS partner catalog.
 */
class LmisProgramme
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $code,
        public readonly ?string $description,
        public readonly ?string $program_type,
        public readonly ?string $duration,
        public readonly ?string $requirements,
        public readonly bool $allows_enquiry,
        public readonly bool $has_stipend,
        public readonly mixed $stipend_amount,
        public readonly ?string $stipend_currency,
        public readonly bool $has_accreditation,
        public readonly ?string $accreditation_details,
        public readonly bool $youth_beneficiaries,
        public readonly ?Carbon $recruitment_start_date,
        public readonly ?Carbon $recruitment_end_date,
        public readonly ?int $number_needed,
        public readonly bool $is_active,
        public readonly ?int $nqf_level = null,
        public readonly ?string $seta_code = null,
    ) {
    }

    /**
     * @param  array<string, mixed>  $row
     */
    public static function fromPartnerRow(array $row): self
    {
        $months = $row['duration_months'] ?? null;
        $duration = null;
        if ($months !== null && $months !== '') {
            $n = (int) $months;
            $duration = $n === 1 ? '1 month' : $n.' months';
        } elseif (! empty($row['duration'])) {
            $duration = (string) $row['duration'];
        }

        return new self(
            id: (string) ($row['id'] ?? ''),
            name: (string) ($row['name'] ?? ''),
            code: isset($row['code']) ? (string) $row['code'] : null,
            description: isset($row['description']) ? (string) $row['description'] : null,
            program_type: isset($row['program_type']) ? (string) $row['program_type'] : 'Internship',
            duration: $duration,
            requirements: isset($row['requirements']) ? (string) $row['requirements'] : null,
            allows_enquiry: (bool) ($row['allows_enquiry'] ?? false),
            has_stipend: (bool) ($row['has_stipend'] ?? false),
            stipend_amount: $row['stipend_amount'] ?? null,
            stipend_currency: isset($row['stipend_currency']) ? (string) $row['stipend_currency'] : null,
            has_accreditation: (bool) ($row['has_accreditation'] ?? false),
            accreditation_details: isset($row['accreditation_details']) ? (string) $row['accreditation_details'] : null,
            youth_beneficiaries: (bool) ($row['youth_beneficiaries'] ?? false),
            recruitment_start_date: self::parseDate($row['recruitment_start_date'] ?? null),
            recruitment_end_date: self::parseDate($row['recruitment_end_date'] ?? null),
            number_needed: isset($row['number_needed']) ? (int) $row['number_needed'] : null,
            is_active: (bool) ($row['is_active'] ?? true),
            nqf_level: isset($row['nqf_level']) ? (int) $row['nqf_level'] : null,
            seta_code: isset($row['seta_code']) ? (string) $row['seta_code'] : null,
        );
    }

    public function isCollectingEnquiries(): bool
    {
        return $this->is_active && $this->allows_enquiry;
    }

    public function isActivelyRunning(): bool
    {
        return $this->is_active && ! $this->allows_enquiry;
    }

    public function isCurrentlyRecruiting(): bool
    {
        if (! $this->recruitment_start_date || ! $this->recruitment_end_date) {
            return false;
        }

        $now = now();

        return $this->recruitment_start_date->lte($now) && $this->recruitment_end_date->gte($now);
    }

    /** @return list<string> */
    public function getFormFieldKeys(): array
    {
        return ProgramFormFields::normalizeSelected(
            null,
            $this->program_type ?? 'Internship',
            $this->allows_enquiry
        );
    }

    /** @return array<string, array{label: string, fields: list<array<string, mixed>>}> */
    public function getGroupedFormFields(): array
    {
        return ProgramFormFields::groupedBySection($this->getFormFieldKeys());
    }

    public function getImageUrlAttribute(): ?string
    {
        return null;
    }

    public function getGalleryUrlsAttribute(): array
    {
        return [];
    }

    public function __get(string $key): mixed
    {
        return match ($key) {
            'image_url' => $this->getImageUrlAttribute(),
            'gallery_urls' => $this->getGalleryUrlsAttribute(),
            'partner' => null,
            'sponsors_partners' => [],
            default => null,
        };
    }

    private static function parseDate(mixed $value): ?Carbon
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return IlluminateCarbon::parse($value)->startOfDay();
        } catch (\Throwable) {
            return null;
        }
    }
}
