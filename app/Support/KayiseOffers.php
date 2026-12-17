<?php

namespace App\Support;

/**
 * Canonical commercial offers for KAYISE IT (services + medium-tier packages).
 *
 * Structure:
 *   definitions() → offers → packages → services[] (each with its own internal cost)
 *
 * Package totals roll up from selected constituent services. Staff never type costs —
 * edit cost_* on a service here and new proposals pick it up automatically.
 */
class KayiseOffers
{
    public const MESSAGE = 'KAYISE IT builds digital systems, manages business technology and develops the people needed for the digital economy.';

    public const PRICING_ONE_OFF = 'one_off';

    public const PRICING_MONTHLY = 'monthly';

    public const PRICING_HYBRID = 'hybrid';

    /** Gross-margin bands used for sanity checks on the proposal form. */
    public const MARGIN_LOW = 20.0;

    public const MARGIN_TYPICAL = 30.0;

    public const MARGIN_HIGH = 40.0;

    /**
     * Legacy public slugs that should 301 to a current offer slug.
     *
     * @return array<string, string> old slug (hyphen or underscore) => new underscore slug
     */
    public static function slugRedirects(): array
    {
        $map = [
            'software_development' => 'digital_systems_automation',
            'web_development' => 'digital_systems_automation',
            'automation_transformation' => 'digital_systems_automation',
            'it_consulting' => 'digital_systems_automation',
            'tech_support' => 'managed_ict_cybersecurity',
            'cloud_hosting_services' => 'managed_ict_cybersecurity',
            'data_backup_recovery' => 'managed_ict_cybersecurity',
            'networking' => 'managed_ict_cybersecurity',
            '4ir_skills_training' => 'digital_skills_talent_programmes',
        ];

        $out = [];
        foreach ($map as $old => $new) {
            $out[$old] = $new;
            $out[str_replace('_', '-', $old)] = $new;
        }

        return $out;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function definitions(): array
    {
        return [
            [
                'service_id' => 'S001',
                'name' => 'Digital Systems & Automation',
                'slug' => 'digital_systems_automation',
                'icon' => 'software.svg',
                'description' => 'Custom websites, portals and business systems, workflow automation, dashboards, digital forms, integrations, and ongoing maintenance for South African SMEs, institutions and overseas clients.',
                'best_for' => 'South African SMEs, institutions and overseas companies needing software delivery.',
                'revenue_model' => 'Once-off projects plus monthly maintenance.',
                'includes' => [
                    'Custom websites, portals and business systems',
                    'Workflow automation',
                    'Dashboards and reporting',
                    'Digital forms and document management',
                    'System integrations',
                    'Maintenance and support',
                ],
                'packages' => [
                    [
                        'name' => 'Website & Portal Delivery',
                        'pricing_model' => self::PRICING_ONE_OFF,
                        'cost_notes' => 'Scoped build days + contingency; licences/hosting billed separately.',
                        'price' => 0,
                        'description' => 'A modern website or portal scoped to convert enquiries and support your operations.',
                        'services' => [
                            ['key' => 'websites_portals', 'name' => 'Custom websites, portals and business systems', 'cost_one_off' => 16000, 'cost_monthly' => 0],
                            ['key' => 'mobile_seo', 'name' => 'Mobile-friendly, SEO-ready structure', 'cost_one_off' => 5000, 'cost_monthly' => 0],
                            ['key' => 'forms_workflows', 'name' => 'Digital forms and document workflows', 'cost_one_off' => 7000, 'cost_monthly' => 0],
                            ['key' => 'handover', 'name' => 'Handover with maintenance options', 'cost_one_off' => 4000, 'cost_monthly' => 0],
                        ],
                    ],
                    [
                        'name' => 'Automation & Integrations',
                        'pricing_model' => self::PRICING_ONE_OFF,
                        'cost_notes' => 'Discovery + build days + integration risk buffer.',
                        'price' => 0,
                        'description' => 'Connect systems and cut manual work with workflows, dashboards and reporting.',
                        'services' => [
                            ['key' => 'workflow_automation', 'name' => 'Workflow automation', 'cost_one_off' => 18000, 'cost_monthly' => 0],
                            ['key' => 'dashboards', 'name' => 'Dashboards and reporting', 'cost_one_off' => 12000, 'cost_monthly' => 0],
                            ['key' => 'integrations', 'name' => 'System integrations', 'cost_one_off' => 20000, 'cost_monthly' => 0],
                            ['key' => 'process_mapping', 'name' => 'Process mapping before build', 'cost_one_off' => 10000, 'cost_monthly' => 0],
                        ],
                    ],
                    [
                        'name' => 'Systems Care',
                        'pricing_model' => self::PRICING_MONTHLY,
                        'cost_notes' => 'Reserved support hours + monitoring tooling.',
                        'price' => 0,
                        'description' => 'Monthly maintenance so your stack stays secure, updated and supported after go-live.',
                        'services' => [
                            ['key' => 'maintenance_support', 'name' => 'Maintenance and support', 'cost_one_off' => 0, 'cost_monthly' => 2000],
                            ['key' => 'priority_fixes', 'name' => 'Priority fixes and small improvements', 'cost_one_off' => 0, 'cost_monthly' => 1500],
                            ['key' => 'uptime_monitoring', 'name' => 'Uptime and update monitoring', 'cost_one_off' => 0, 'cost_monthly' => 1000],
                            ['key' => 'monthly_summary', 'name' => 'Monthly summary of work done', 'cost_one_off' => 0, 'cost_monthly' => 500],
                        ],
                    ],
                ],
            ],
            [
                'service_id' => 'S002',
                'name' => 'Managed ICT & Cybersecurity',
                'slug' => 'managed_ict_cybersecurity',
                'icon' => 'tech.svg',
                'description' => 'Reliable technology without a full-time IT department: Microsoft 365 or Google Workspace, cloud admin, network and devices, backups, MFA and remote helpdesk.',
                'best_for' => 'Small and growing businesses.',
                'revenue_model' => 'Monthly subscription or support retainer.',
                'includes' => [
                    'Microsoft 365 or Google Workspace',
                    'Cloud setup and administration',
                    'Network and Wi-Fi support',
                    'Device and user management',
                    'Backups and disaster recovery',
                    'MFA, access control and basic cybersecurity',
                    'Remote helpdesk support',
                ],
                'packages' => [
                    [
                        'name' => 'Workspace Essentials',
                        'pricing_model' => self::PRICING_HYBRID,
                        'cost_notes' => 'Setup labour once-off; monthly covers admin. Licence fees are pass-through.',
                        'price' => 0,
                        'description' => 'Get Microsoft 365 or Google Workspace set up properly for your team.',
                        'services' => [
                            ['key' => 'workspace_suite', 'name' => 'Microsoft 365 or Google Workspace', 'cost_one_off' => 2500, 'cost_monthly' => 400],
                            ['key' => 'cloud_setup', 'name' => 'Cloud setup and administration', 'cost_one_off' => 2500, 'cost_monthly' => 0],
                            ['key' => 'user_onboarding', 'name' => 'User onboarding and access basics', 'cost_one_off' => 1000, 'cost_monthly' => 200],
                            ['key' => 'mfa_mailbox', 'name' => 'MFA and mailbox security essentials', 'cost_one_off' => 500, 'cost_monthly' => 200],
                        ],
                    ],
                    [
                        'name' => 'Managed ICT Retainer',
                        'pricing_model' => self::PRICING_MONTHLY,
                        'cost_notes' => 'Baseline small-team retainer cost (scale with seats on large quotes).',
                        'price' => 0,
                        'description' => 'Ongoing ICT support so your people stay productive without hiring a full IT team.',
                        'services' => [
                            ['key' => 'helpdesk', 'name' => 'Remote helpdesk support', 'cost_one_off' => 0, 'cost_monthly' => 1800],
                            ['key' => 'device_user_mgmt', 'name' => 'Device and user management', 'cost_one_off' => 0, 'cost_monthly' => 1200],
                            ['key' => 'network_wifi', 'name' => 'Network and Wi-Fi support', 'cost_one_off' => 0, 'cost_monthly' => 800],
                            ['key' => 'access_cyber', 'name' => 'MFA, access control and basic cybersecurity', 'cost_one_off' => 0, 'cost_monthly' => 700],
                        ],
                    ],
                    [
                        'name' => 'Business Continuity',
                        'pricing_model' => self::PRICING_MONTHLY,
                        'cost_notes' => 'Backup tooling + restore-testing time.',
                        'price' => 0,
                        'description' => 'Backups, recovery and hardening so a device or account failure does not stop the business.',
                        'services' => [
                            ['key' => 'backups_dr', 'name' => 'Backups and disaster recovery', 'cost_one_off' => 0, 'cost_monthly' => 1500],
                            ['key' => 'restore_testing', 'name' => 'Restore testing and recovery runbook', 'cost_one_off' => 0, 'cost_monthly' => 1000],
                            ['key' => 'access_reviews', 'name' => 'Access control reviews', 'cost_one_off' => 0, 'cost_monthly' => 500],
                            ['key' => 'incident_guidance', 'name' => 'Incident response guidance', 'cost_one_off' => 0, 'cost_monthly' => 500],
                        ],
                    ],
                ],
            ],
            [
                'service_id' => 'S003',
                'name' => 'Digital Skills & Talent Programmes',
                'slug' => 'digital_skills_talent_programmes',
                'icon' => '4ir.svg',
                'description' => 'Structured technology programmes: software development training, digital literacy, ICT internships and TVET WIL, learner management, corporate upskilling, 4IR and entrepreneurship.',
                'best_for' => 'Corporates, government, universities, SETAs, NGOs and development organisations.',
                'revenue_model' => 'Funded programmes, institutional contracts and corporate training fees.',
                'includes' => [
                    'Software development training',
                    'Digital literacy',
                    'ICT internships and TVET Work Integrated Learning',
                    'Learner management and reporting',
                    'Corporate upskilling',
                    '4IR and innovation programmes',
                    'Entrepreneurship and technology commercialisation',
                ],
                'packages' => [
                    [
                        'name' => 'Digital Literacy & Productivity',
                        'pricing_model' => self::PRICING_ONE_OFF,
                        'cost_notes' => 'Default cohort facilitation + materials (adjust scope on large intakes).',
                        'price' => 0,
                        'description' => 'Job-ready digital literacy for learners and workplace teams.',
                        'services' => [
                            ['key' => 'digital_literacy', 'name' => 'Digital literacy', 'cost_one_off' => 6000, 'cost_monthly' => 0],
                            ['key' => 'corporate_upskilling', 'name' => 'Corporate upskilling', 'cost_one_off' => 5000, 'cost_monthly' => 0],
                            ['key' => 'classroom_lab', 'name' => 'Classroom and lab delivery', 'cost_one_off' => 4000, 'cost_monthly' => 0],
                            ['key' => 'assessment_reporting', 'name' => 'Assessment and progress reporting', 'cost_one_off' => 3000, 'cost_monthly' => 0],
                        ],
                    ],
                    [
                        'name' => 'Software Development Training',
                        'pricing_model' => self::PRICING_ONE_OFF,
                        'cost_notes' => 'Cohort programme: facilitators, mentors, lab time.',
                        'price' => 0,
                        'description' => 'Practical software skills programmes for youth, graduates and corporate cohorts.',
                        'services' => [
                            ['key' => 'soft_dev_training', 'name' => 'Software development training', 'cost_one_off' => 40000, 'cost_monthly' => 0],
                            ['key' => 'four_ir', 'name' => '4IR and innovation programmes', 'cost_one_off' => 20000, 'cost_monthly' => 0],
                            ['key' => 'project_learning', 'name' => 'Project-based learning', 'cost_one_off' => 15000, 'cost_monthly' => 0],
                            ['key' => 'mentor_delivery', 'name' => 'Mentor-supported delivery', 'cost_one_off' => 10000, 'cost_monthly' => 0],
                        ],
                    ],
                    [
                        'name' => 'Institutional Talent Programmes',
                        'pricing_model' => self::PRICING_HYBRID,
                        'cost_notes' => 'Setup + ongoing learner management. Stipends are pass-through.',
                        'price' => 0,
                        'description' => 'Internships, TVET WIL and funded programmes with learner management and reporting.',
                        'services' => [
                            ['key' => 'internships_wil', 'name' => 'ICT internships and TVET Work Integrated Learning', 'cost_one_off' => 12000, 'cost_monthly' => 3000],
                            ['key' => 'learner_mgmt', 'name' => 'Learner management and reporting', 'cost_one_off' => 8000, 'cost_monthly' => 3500],
                            ['key' => 'entrepreneurship', 'name' => 'Entrepreneurship and technology commercialisation', 'cost_one_off' => 3000, 'cost_monthly' => 500],
                            ['key' => 'institutional_support', 'name' => 'SETA, NGO and institutional delivery support', 'cost_one_off' => 2000, 'cost_monthly' => 1000],
                        ],
                    ],
                ],
            ],
            [
                'service_id' => 'S004',
                'name' => 'KAYISE OS & KIT Accounting',
                'slug' => 'kayise_os_kit_accounting',
                'icon' => 'software.svg',
                'description' => 'In-house business software from KAYISE IT: KAYISE OS (work desk, endpoint and company systems) and KIT Accounting (invoicing, VAT, payments and sales CRM) for South African SMEs and growing teams.',
                'best_for' => 'Businesses that want Kayise-built software instead of stitching together generic tools.',
                'revenue_model' => 'Setup plus monthly hosted subscription.',
                'includes' => [
                    'KAYISE OS work desk and company systems',
                    'Kayise Endpoint on company devices',
                    'KIT Accounting invoicing and VAT',
                    'Quotations, payments and sales CRM',
                    'Tenant provisioning and onboarding',
                    'Hosted support and updates',
                ],
                'packages' => [
                    [
                        'name' => 'KAYISE OS',
                        'pricing_model' => self::PRICING_HYBRID,
                        'cost_notes' => 'Setup and tenant onboarding once-off; monthly covers hosting, desk and endpoint support. Pass-through Azure costs billed separately where applicable.',
                        'price' => 0,
                        'description' => 'The KAYISE work desk: staff sign-in, company systems, audit log, and Kayise Endpoint on issued Windows PCs and Macs.',
                        'services' => [
                            ['key' => 'os_tenant_setup', 'name' => 'Tenant provisioning and company onboarding', 'cost_one_off' => 12000, 'cost_monthly' => 0],
                            ['key' => 'os_work_desk', 'name' => 'Work desk (desktop, phone-width desk, mobile)', 'cost_one_off' => 8000, 'cost_monthly' => 2500],
                            ['key' => 'os_endpoint', 'name' => 'Kayise Endpoint on company devices', 'cost_one_off' => 5000, 'cost_monthly' => 1500],
                            ['key' => 'os_hosting_support', 'name' => 'Hosting, updates and support', 'cost_one_off' => 0, 'cost_monthly' => 2000],
                        ],
                    ],
                    [
                        'name' => 'KIT Accounting',
                        'pricing_model' => self::PRICING_HYBRID,
                        'cost_notes' => 'Company books setup once-off; monthly subscription for invoicing, VAT and CRM. Bank/payment gateway fees are pass-through.',
                        'price' => 0,
                        'description' => 'Comprehensive accounting software for SMEs: invoices, quotations, VAT, payments and sales attribution.',
                        'services' => [
                            ['key' => 'kit_company_setup', 'name' => 'Company setup and chart of accounts', 'cost_one_off' => 8000, 'cost_monthly' => 0],
                            ['key' => 'kit_invoicing_vat', 'name' => 'Invoicing, quotations and VAT', 'cost_one_off' => 6000, 'cost_monthly' => 2200],
                            ['key' => 'kit_payments_crm', 'name' => 'Payments and sales CRM', 'cost_one_off' => 4000, 'cost_monthly' => 1800],
                            ['key' => 'kit_hosting_support', 'name' => 'Hosting, updates and support', 'cost_one_off' => 0, 'cost_monthly' => 1500],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array{low: float, typical: float, high: float}
     */
    public static function marginBenchmarks(): array
    {
        return [
            'low' => self::MARGIN_LOW,
            'typical' => self::MARGIN_TYPICAL,
            'high' => self::MARGIN_HIGH,
        ];
    }

    /**
     * Full package definition by name (case-insensitive), or null.
     *
     * @return array<string, mixed>|null
     */
    public static function packageByName(string $packageName): ?array
    {
        foreach (self::definitions() as $offer) {
            foreach ($offer['packages'] as $package) {
                if (strcasecmp($package['name'], $packageName) === 0) {
                    return $package;
                }
            }
        }

        return null;
    }

    /**
     * Feature bullet strings for a package (names of constituent services).
     * Used by DB sync / public package cards.
     *
     * @return list<string>
     */
    public static function featureLabelsForPackage(array $package): array
    {
        if (! empty($package['services']) && is_array($package['services'])) {
            return array_values(array_map(
                static fn ($s) => (string) ($s['name'] ?? ''),
                $package['services']
            ));
        }

        return array_values(array_filter($package['features'] ?? []));
    }

    /**
     * Constituent services for a package, normalised.
     *
     * @return list<array{key: string, name: string, cost_one_off: float, cost_monthly: float}>
     */
    public static function servicesForPackage(string $packageName): array
    {
        $package = self::packageByName($packageName);
        if (! $package) {
            return [];
        }

        $out = [];
        foreach ($package['services'] ?? [] as $i => $service) {
            $key = (string) ($service['key'] ?? ('svc_'.$i));
            $out[] = [
                'key' => $key,
                'name' => (string) ($service['name'] ?? $key),
                'cost_one_off' => (float) ($service['cost_one_off'] ?? 0),
                'cost_monthly' => (float) ($service['cost_monthly'] ?? 0),
            ];
        }

        // Legacy packages that only had feature strings — zero-cost placeholders.
        if ($out === [] && ! empty($package['features'])) {
            foreach ($package['features'] as $i => $label) {
                $out[] = [
                    'key' => 'legacy_'.$i,
                    'name' => (string) $label,
                    'cost_one_off' => 0.0,
                    'cost_monthly' => 0.0,
                ];
            }
        }

        return $out;
    }

    /**
     * Internal cost basis for a package, optionally limited to selected service keys.
     * Null / empty $selectedKeys = all services (full package).
     *
     * @param  list<string>|null  $selectedKeys
     * @return array{
     *     cost_one_off: float,
     *     cost_monthly: float,
     *     pricing_model: string,
     *     cost_notes: string,
     *     services: list<array{key: string, name: string, cost_one_off: float, cost_monthly: float, included: bool}>,
     *     features: list<string>
     * }
     */
    public static function costingForPackage(string $packageName, ?array $selectedKeys = null): array
    {
        $package = self::packageByName($packageName);
        $model = $package['pricing_model'] ?? self::PRICING_ONE_OFF;
        $catalog = self::servicesForPackage($packageName);

        $selectAll = $selectedKeys === null;
        $keySet = [];
        if (! $selectAll) {
            foreach ($selectedKeys as $k) {
                $keySet[(string) $k] = true;
            }
        }

        $services = [];
        $costOneOff = 0.0;
        $costMonthly = 0.0;

        foreach ($catalog as $svc) {
            $included = $selectAll || isset($keySet[$svc['key']]);
            $services[] = [
                'key' => $svc['key'],
                'name' => $svc['name'],
                'cost_one_off' => $svc['cost_one_off'],
                'cost_monthly' => $svc['cost_monthly'],
                'included' => $included,
            ];
            if ($included) {
                $costOneOff += $svc['cost_one_off'];
                $costMonthly += $svc['cost_monthly'];
            }
        }

        // Fallback if package still has package-level costs and no services defined.
        if ($catalog === [] && $package) {
            $costOneOff = (float) ($package['cost_one_off'] ?? 0);
            $costMonthly = (float) ($package['cost_monthly'] ?? 0);
        }

        if ($model === self::PRICING_ONE_OFF) {
            $costMonthly = 0.0;
        } elseif ($model === self::PRICING_MONTHLY) {
            $costOneOff = 0.0;
        }

        $features = array_values(array_map(
            static fn ($s) => $s['name'],
            array_filter($services, static fn ($s) => $s['included'])
        ));

        return [
            'cost_one_off' => round($costOneOff, 2),
            'cost_monthly' => round($costMonthly, 2),
            'pricing_model' => $model,
            'cost_notes' => (string) ($package['cost_notes'] ?? ''),
            'services' => $services,
            'features' => $features,
        ];
    }

    /**
     * Resolve pricing model for a package name (falls back to one_off).
     */
    public static function pricingModelForPackage(string $packageName): string
    {
        $package = self::packageByName($packageName);

        return $package['pricing_model'] ?? self::PRICING_ONE_OFF;
    }

    public static function pricingModelLabel(string $model): string
    {
        return match ($model) {
            self::PRICING_MONTHLY => 'Monthly retainer',
            self::PRICING_HYBRID => 'Hybrid (one-off + monthly)',
            default => 'One-off project fee',
        };
    }

    /**
     * Gross-margin sell price: cost / (1 - margin%).
     */
    public static function sellFromCost(float $cost, float $marginPercent): float
    {
        if ($cost <= 0) {
            return 0.0;
        }
        $margin = max(0.0, min(95.0, $marginPercent));
        $divisor = 1 - ($margin / 100);

        return round($cost / max($divisor, 0.05), 2);
    }

    /**
     * Client price band for a single cost at low / typical / high margin.
     *
     * @return array{low: float, typical: float, high: float}
     */
    public static function sellBenchmarks(float $cost): array
    {
        $bands = self::marginBenchmarks();

        return [
            'low' => self::sellFromCost($cost, $bands['low']),
            'typical' => self::sellFromCost($cost, $bands['typical']),
            'high' => self::sellFromCost($cost, $bands['high']),
        ];
    }

    /**
     * Classify a chosen margin against the low/typical/high bands.
     */
    public static function marginBandLabel(float $marginPercent): string
    {
        $bands = self::marginBenchmarks();
        if ($marginPercent < $bands['low']) {
            return 'Below low';
        }
        if ($marginPercent < ($bands['low'] + $bands['typical']) / 2) {
            return 'Low';
        }
        if ($marginPercent <= ($bands['typical'] + $bands['high']) / 2) {
            return 'Typical';
        }
        if ($marginPercent <= $bands['high'] + 5) {
            return 'High';
        }

        return 'Aggressive';
    }

    public static function offerMetaForSlug(string $slug): ?array
    {
        $underscore = str_replace('-', '_', $slug);
        foreach (self::definitions() as $offer) {
            if ($offer['slug'] === $slug || $offer['slug'] === $underscore) {
                return $offer;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public static function keepServiceIds(): array
    {
        return array_column(self::definitions(), 'service_id');
    }
}
