<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\ServiceProposal;
use App\Models\ServiceProposalLine;
use App\Models\ServiceTier;
use App\Support\KayiseOffers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ServiceProposalService
{
    public function defaultTerms(): string
    {
        return "This proposal is valid for 30 days from the issue date.\n"
            ."Prices are in South African Rand (ZAR) and exclude VAT unless stated otherwise.\n"
            ."Work begins after written acceptance and the agreed deposit or purchase order.\n"
            ."Pass-through costs (licences, hosting, stipends, third-party tools) are billed separately where applicable.";
    }

    public function defaultNextSteps(): string
    {
        return "1. Confirm which packages and individual services you want included.\n"
            ."2. Reply with acceptance or request a scoping call.\n"
            ."3. We issue a formal quotation / PO reference and schedule kick-off.";
    }

    public function defaultIntro(Service $service): string
    {
        $meta = KayiseOffers::offerMetaForSlug($service->slug);
        $parts = [trim((string) $service->description)];
        if ($meta) {
            $parts[] = 'Best for: '.$meta['best_for'];
            $parts[] = 'Engagement model: '.$meta['revenue_model'];
        }

        return implode("\n\n", array_filter($parts));
    }

    /**
     * Draft line rows for the create form — costs roll up from KayiseOffers services.
     *
     * @return list<array<string, mixed>>
     */
    public function packageDraftRows(Service $service): array
    {
        $medium = $service->tiers()
            ->where('tier_key', ServiceTier::TIER_MEDIUM)
            ->with(['packages.features'])
            ->first();

        $packages = $medium?->packages ?? collect();
        $rows = [];
        $defaultMargin = KayiseOffers::MARGIN_TYPICAL;

        foreach ($packages as $i => $package) {
            /** @var ServicePackage $package */
            $rows[] = $this->applyCatalogCosting([
                'service_package_id' => $package->id,
                'package_name' => $package->name,
                'description' => $package->description,
                'included' => true,
                'margin_percent' => $defaultMargin,
                // null keys → all services selected
                'selected_service_keys' => null,
            ], $defaultMargin) + ['sort_order' => $i];
        }

        return $rows;
    }

    public function nextReference(): string
    {
        $prefix = 'PROP-'.now()->format('Ym').'-';
        do {
            $ref = $prefix.strtoupper(Str::random(4));
        } while (ServiceProposal::where('reference', $ref)->exists());

        return $ref;
    }

    /**
     * Parse selected service keys from a posted/stored row.
     *
     * @param  array<string, mixed>  $row
     * @return list<string>|null  null = all catalog services
     */
    protected function selectedKeysFromRow(array $row): ?array
    {
        if (array_key_exists('selected_service_keys', $row)) {
            $keys = $row['selected_service_keys'];
            if ($keys === null) {
                return null;
            }
            if (is_string($keys)) {
                $decoded = json_decode($keys, true);
                $keys = is_array($decoded) ? $decoded : (preg_split('/\s*,\s*/', $keys) ?: []);
            }
            if (! is_array($keys)) {
                return [];
            }

            return array_values(array_filter(array_map('strval', $keys)));
        }

        if (! empty($row['services']) && is_array($row['services'])) {
            $keys = [];
            foreach ($row['services'] as $svc) {
                if (is_array($svc) && ! empty($svc['included']) && ! empty($svc['key'])) {
                    $keys[] = (string) $svc['key'];
                } elseif (is_string($svc)) {
                    $keys[] = $svc;
                }
            }

            return $keys;
        }

        if (! empty($row['selected_services']) && is_array($row['selected_services'])) {
            $keys = [];
            foreach ($row['selected_services'] as $svc) {
                if (is_array($svc) && (($svc['included'] ?? true) !== false) && ! empty($svc['key'])) {
                    $keys[] = (string) $svc['key'];
                }
            }

            return $keys;
        }

        return null;
    }

    /**
     * Apply KayiseOffers cost basis onto a posted/stored line row.
     * Costs always come from the catalog for the selected service keys.
     *
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    public function applyCatalogCosting(array $row, float $marginDefault): array
    {
        $name = (string) ($row['package_name'] ?? '');
        $selectedKeys = $this->selectedKeysFromRow($row);
        $costing = KayiseOffers::costingForPackage($name, $selectedKeys);

        $margin = isset($row['margin_percent']) && $row['margin_percent'] !== ''
            ? (float) $row['margin_percent']
            : $marginDefault;

        $description = $row['description'] ?? null;
        if ($description === null || $description === '') {
            $pkg = KayiseOffers::packageByName($name);
            $description = $pkg['description'] ?? null;
        }

        return [
            'service_package_id' => $row['service_package_id'] ?? null,
            'package_name' => $name,
            'description' => $description,
            'features' => $costing['features'],
            'services' => $costing['services'],
            'selected_services' => array_values(array_filter(
                $costing['services'],
                static fn ($s) => ! empty($s['included'])
            )),
            'selected_service_keys' => array_values(array_map(
                static fn ($s) => $s['key'],
                array_filter($costing['services'], static fn ($s) => ! empty($s['included']))
            )),
            'pricing_model' => $costing['pricing_model'],
            'included' => filter_var($row['included'] ?? true, FILTER_VALIDATE_BOOLEAN),
            'cost_one_off' => $costing['cost_one_off'],
            'cost_monthly' => $costing['cost_monthly'],
            'cost_notes' => $costing['cost_notes'],
            'margin_percent' => $margin,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<array<string, mixed>>  $lines
     */
    public function create(Service $service, array $data, array $lines, ?int $userId = null): ServiceProposal
    {
        return DB::transaction(function () use ($service, $data, $lines, $userId) {
            $marginDefault = (float) ($data['default_margin_percent'] ?? KayiseOffers::MARGIN_TYPICAL);

            $proposal = ServiceProposal::create([
                'service_id' => $service->id,
                'created_by' => $userId,
                'reference' => $this->nextReference(),
                'client_name' => $data['client_name'],
                'client_company' => $data['client_company'] ?? null,
                'client_email' => $data['client_email'] ?? null,
                'intro' => $data['intro'] ?? $this->defaultIntro($service),
                'terms' => $data['terms'] ?? $this->defaultTerms(),
                'next_steps' => $data['next_steps'] ?? $this->defaultNextSteps(),
                'default_margin_percent' => $marginDefault,
                'currency' => 'ZAR',
                'status' => ServiceProposal::STATUS_DRAFT,
            ]);

            foreach (array_values($lines) as $i => $row) {
                if (empty($row['package_name'])) {
                    continue;
                }

                $resolved = $this->applyCatalogCosting($row, $marginDefault);
                // A package with zero selected services is treated as excluded.
                if ($resolved['selected_service_keys'] === []) {
                    $resolved['included'] = false;
                    $resolved['cost_one_off'] = 0;
                    $resolved['cost_monthly'] = 0;
                }

                $line = new ServiceProposalLine([
                    'service_package_id' => $resolved['service_package_id'],
                    'package_name' => $resolved['package_name'],
                    'description' => $resolved['description'],
                    'features' => $resolved['features'],
                    'selected_services' => $resolved['selected_services'],
                    'pricing_model' => $resolved['pricing_model'],
                    'included' => $resolved['included'],
                    'cost_one_off' => $resolved['cost_one_off'],
                    'cost_monthly' => $resolved['cost_monthly'],
                    'margin_percent' => $resolved['margin_percent'],
                    'sort_order' => $i,
                ]);
                $line->recalculateSellPrices();
                $proposal->lines()->save($line);
            }

            return $proposal->load(['service', 'lines']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<array<string, mixed>>  $lines
     */
    public function update(ServiceProposal $proposal, array $data, array $lines): ServiceProposal
    {
        return DB::transaction(function () use ($proposal, $data, $lines) {
            $marginDefault = (float) ($data['default_margin_percent'] ?? $proposal->default_margin_percent);

            $proposal->update([
                'client_name' => $data['client_name'],
                'client_company' => $data['client_company'] ?? null,
                'client_email' => $data['client_email'] ?? null,
                'intro' => $data['intro'] ?? $proposal->intro,
                'terms' => $data['terms'] ?? $proposal->terms,
                'next_steps' => $data['next_steps'] ?? $proposal->next_steps,
                'default_margin_percent' => $marginDefault,
            ]);

            $proposal->lines()->delete();

            foreach (array_values($lines) as $i => $row) {
                if (empty($row['package_name'])) {
                    continue;
                }

                $resolved = $this->applyCatalogCosting($row, $marginDefault);
                if ($resolved['selected_service_keys'] === []) {
                    $resolved['included'] = false;
                    $resolved['cost_one_off'] = 0;
                    $resolved['cost_monthly'] = 0;
                }

                $line = new ServiceProposalLine([
                    'service_package_id' => $resolved['service_package_id'],
                    'package_name' => $resolved['package_name'],
                    'description' => $resolved['description'],
                    'features' => $resolved['features'],
                    'selected_services' => $resolved['selected_services'],
                    'pricing_model' => $resolved['pricing_model'],
                    'included' => $resolved['included'],
                    'cost_one_off' => $resolved['cost_one_off'],
                    'cost_monthly' => $resolved['cost_monthly'],
                    'margin_percent' => $resolved['margin_percent'],
                    'sort_order' => $i,
                ]);
                $line->recalculateSellPrices();
                $proposal->lines()->save($line);
            }

            return $proposal->fresh(['service', 'lines']);
        });
    }
}
