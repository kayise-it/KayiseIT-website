<?php

namespace App\Console\Commands;

use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\ServicePackageFeature;
use App\Models\ServiceTier;
use App\Models\ServiceTierPage;
use App\Models\Subservice;
use App\Support\KayiseOffers;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AddKayiseServices extends Command
{
    protected $signature = 'kayise:add-services {--prune : Remove services that are not in KayiseOffers}';

    protected $description = 'Sync KAYISE IT commercial offers and packages from KayiseOffers';

    public function handle(): int
    {
        $keepIds = KayiseOffers::keepServiceIds();
        $synced = 0;

        DB::transaction(function () use ($keepIds, &$synced) {
            foreach (KayiseOffers::definitions() as $offer) {
                $service = Service::query()
                    ->where('service_id', $offer['service_id'])
                    ->orWhere('slug', $offer['slug'])
                    ->first();

                if (! $service) {
                    $service = new Service;
                    $service->service_id = $offer['service_id'];
                }

                $service->fill([
                    'service_id' => $offer['service_id'],
                    'name' => $offer['name'],
                    'slug' => $offer['slug'],
                    'description' => $offer['description'],
                    'icon' => $offer['icon'],
                    'service_type' => 'dynamic',
                    'price' => 0,
                ]);
                $service->save();

                $this->syncTiersAndPackages($service, $offer);
                $synced++;
                $this->info("✓ Synced: {$offer['name']}");
            }

            if ($this->option('prune')) {
                $retired = Service::query()
                    ->whereNotIn('service_id', $keepIds)
                    ->get();

                foreach ($retired as $old) {
                    Subservice::where('service_id', $old->service_id)->delete();
                    $this->line("⊘ Removed: {$old->name} ({$old->service_id})");
                    $old->delete();
                }
            }
        });

        $this->info("Completed. Synced {$synced} offers.".($this->option('prune') ? ' Pruned retired services.' : ''));

        return self::SUCCESS;
    }

    /**
     * @param  array<string, mixed>  $offer
     */
    protected function syncTiersAndPackages(Service $service, array $offer): void
    {
        $body = $offer['description']."\n\nBest for: ".$offer['best_for']."\nRevenue model: ".$offer['revenue_model'];

        $small = ServiceTier::updateOrCreate(
            ['service_id' => $service->id, 'tier_key' => ServiceTier::TIER_SMALL],
            ['label' => 'Small business', 'pricing_mode' => ServiceTier::MODE_QUOTE]
        );
        ServiceTierPage::updateOrCreate(
            ['service_tier_id' => $small->id],
            [
                'meta_title' => $offer['name'].' for small business | KAYISE IT',
                'meta_description' => $offer['description'],
                'hero_heading' => $offer['name'],
                'hero_subheading' => $offer['best_for'],
                'body' => $body,
                'primary_cta_label' => 'Request this service',
                'primary_cta_href' => url('/contact'),
            ]
        );

        $medium = ServiceTier::updateOrCreate(
            ['service_id' => $service->id, 'tier_key' => ServiceTier::TIER_MEDIUM],
            ['label' => 'Growing teams', 'pricing_mode' => ServiceTier::MODE_PACKAGES]
        );
        ServiceTierPage::updateOrCreate(
            ['service_tier_id' => $medium->id],
            [
                'meta_title' => $offer['name'].' packages | KAYISE IT',
                'meta_description' => $offer['description'],
                'hero_heading' => $offer['name'],
                'hero_subheading' => 'Packages aligned to how you buy: project, retainer or programme.',
                'body' => $body,
                'primary_cta_label' => 'View packages',
                'primary_cta_href' => '#packages',
            ]
        );

        ServicePackage::where('service_tier_id', $medium->id)->delete();
        foreach ($offer['packages'] as $i => $pkg) {
            $package = ServicePackage::create([
                'service_tier_id' => $medium->id,
                'name' => $pkg['name'],
                'price' => $pkg['price'] ?? 0,
                'description' => $pkg['description'] ?? null,
                'sort_order' => $i,
            ]);
            $featureLabels = \App\Support\KayiseOffers::featureLabelsForPackage($pkg);
            foreach ($featureLabels as $fi => $feature) {
                if ($feature === '') {
                    continue;
                }
                ServicePackageFeature::create([
                    'service_package_id' => $package->id,
                    'feature' => $feature,
                    'sort_order' => $fi,
                ]);
            }
        }

        $enterprise = ServiceTier::updateOrCreate(
            ['service_id' => $service->id, 'tier_key' => ServiceTier::TIER_ENTERPRISE],
            ['label' => 'Enterprise', 'pricing_mode' => ServiceTier::MODE_QUOTE]
        );
        ServiceTierPage::updateOrCreate(
            ['service_tier_id' => $enterprise->id],
            [
                'meta_title' => $offer['name'].' — Enterprise | KAYISE IT',
                'meta_description' => $offer['description'],
                'hero_heading' => $offer['name'].' — Enterprise',
                'hero_subheading' => 'Institutional contracts, multi-site delivery and custom programmes.',
                'body' => $body,
                'primary_cta_label' => 'Request a quote',
                'primary_cta_href' => url('/contact'),
            ]
        );
    }
}
