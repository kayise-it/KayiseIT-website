<?php

namespace App\Support;

/**
 * Research-backed CTA layouts for sales-funnel pages.
 *
 * Patterns drawn from funnel-stage practice (Demand Curve), B2B SaaS dual CTAs,
 * and high-converting landing examples (Hoppy Copy, Lemlist, Dosu, QuickBooks,
 * Copperx / Passionfruit B2B analysis, Unbounce / HubSpot CTA guidance).
 */
class CtaTemplates
{
    public const HERO_PRIMARY = 'hero-primary';
    public const DUAL_PATH = 'dual-path';
    public const OUTCOME_BAND = 'outcome-band';
    public const SOFT_EXPLORE = 'soft-explore';
    public const LEAD_MAGNET = 'lead-magnet';
    public const SOCIAL_PROOF = 'social-proof';
    public const SPLIT_DECISION = 'split-decision';
    public const INLINE_NUDGE = 'inline-nudge';
    public const URGENCY_BAR = 'urgency-bar';
    public const EXPERT_CONSULT = 'expert-consult';

    /** Creative / visual layouts */
    public const BLEED_CUTOUT = 'bleed-cutout';
    public const PHOTO_FLOAT = 'photo-float';
    public const SLANT_STAGE = 'slant-stage';
    public const SPOTLIGHT_RISE = 'spotlight-rise';
    public const ORBIT_INVITE = 'orbit-invite';
    public const TYPE_PUNCH = 'type-punch';

    public const FUNNEL_AWARENESS = 'awareness';
    public const FUNNEL_CONSIDERATION = 'consideration';
    public const FUNNEL_DECISION = 'decision';

    public const DEFAULT_CUTOUT = 'images/cta/00-technician-cutout.png';
    public const DEFAULT_ROCKET = 'images/cta/11-rocket-cutout.png';
    public const DEFAULT_PHOTO = 'images/cta/05-team-collab.png';

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return array_keys(self::all());
    }

    /**
     * @return array<string, array{label: string, description: string}>
     */
    public static function funnelStages(): array
    {
        return [
            self::FUNNEL_AWARENESS => [
                'label' => 'Awareness',
                'description' => 'Low commitment — curiosity, guides, “see how it works”.',
            ],
            self::FUNNEL_CONSIDERATION => [
                'label' => 'Consideration',
                'description' => 'Evaluation — trials, demos, compare, talk to an expert.',
            ],
            self::FUNNEL_DECISION => [
                'label' => 'Decision',
                'description' => 'Clear next step — get started, buy, book, remove risk.',
            ],
        ];
    }

    /**
     * @return array<string, array{
     *   key: string,
     *   label: string,
     *   tagline: string,
     *   use_when: string,
     *   funnel: list<string>,
     *   layout: string,
     *   creative: bool,
     *   needs_image: bool,
     *   inspired_by: string,
     *   defaults: array{
     *     headline: string,
     *     support: string,
     *     primary_label: string,
     *     secondary_label: ?string,
     *     microcopy: ?string,
     *     proof: ?string,
     *     kicker: ?string,
     *     image: ?string,
     *     image_alt: ?string
     *   }
     * }>
     */
    public static function all(): array
    {
        $classic = [
            self::HERO_PRIMARY => [
                'key' => self::HERO_PRIMARY,
                'label' => 'Hero primary',
                'tagline' => 'One clear action + reassurance',
                'use_when' => 'Hero or above-the-fold. Match the button to the headline outcome and add a short line that lowers risk (trial length, no card, what happens next).',
                'funnel' => [self::FUNNEL_AWARENESS, self::FUNNEL_CONSIDERATION, self::FUNNEL_DECISION],
                'layout' => 'hero',
                'creative' => false,
                'needs_image' => false,
                'inspired_by' => 'Hoppy Copy / Lemlist hero CTAs',
                'defaults' => [
                    'headline' => 'Write better campaigns, faster',
                    'support' => 'One primary path. Tell them exactly what the click starts.',
                    'primary_label' => 'Start free',
                    'secondary_label' => null,
                    'microcopy' => 'No credit card · Cancel anytime',
                    'proof' => null,
                    'kicker' => null,
                    'image' => null,
                    'image_alt' => null,
                ],
            ],
            self::DUAL_PATH => [
                'key' => self::DUAL_PATH,
                'label' => 'Dual path',
                'tagline' => 'Self-serve + talk to sales',
                'use_when' => 'Mixed audiences: SMB wants trial/signup; enterprise wants a demo or sales chat. Put the lighter action first.',
                'funnel' => [self::FUNNEL_CONSIDERATION, self::FUNNEL_DECISION],
                'layout' => 'dual',
                'creative' => false,
                'needs_image' => false,
                'inspired_by' => 'B2B SaaS dual CTAs (Passionfruit / Copperx pattern)',
                'defaults' => [
                    'headline' => 'Choose how you want to start',
                    'support' => 'Self-serve for speed, or talk to us for a tailored plan.',
                    'primary_label' => 'Start free trial',
                    'secondary_label' => 'Book a demo',
                    'microcopy' => null,
                    'proof' => null,
                    'kicker' => null,
                    'image' => null,
                    'image_alt' => null,
                ],
            ],
            self::OUTCOME_BAND => [
                'key' => self::OUTCOME_BAND,
                'label' => 'Outcome band',
                'tagline' => 'Full-bleed close that restates the win',
                'use_when' => 'End of a landing page. Repeat the promise as the button (“Start saving hours”), not a vague “Submit”.',
                'funnel' => [self::FUNNEL_DECISION],
                'layout' => 'band',
                'creative' => false,
                'needs_image' => false,
                'inspired_by' => 'Demand Curve outcome CTAs + footer CTA bands',
                'defaults' => [
                    'headline' => 'Ready to move forward?',
                    'support' => 'Whether you need delivery, training, or a programme seat — take the next step today.',
                    'primary_label' => 'Get started today',
                    'secondary_label' => 'See programmes',
                    'microcopy' => null,
                    'proof' => null,
                    'kicker' => null,
                    'image' => null,
                    'image_alt' => null,
                ],
            ],
            self::SOFT_EXPLORE => [
                'key' => self::SOFT_EXPLORE,
                'label' => 'Soft explore',
                'tagline' => 'Low-friction “see / compare”',
                'use_when' => 'Complex or high-commitment offers. Invite exploration before signup (“Explore plans”, “See how it works”).',
                'funnel' => [self::FUNNEL_AWARENESS, self::FUNNEL_CONSIDERATION],
                'layout' => 'soft',
                'creative' => false,
                'needs_image' => false,
                'inspired_by' => 'QuickBooks “Explore plans & pricing”',
                'defaults' => [
                    'headline' => 'Not ready to commit yet?',
                    'support' => 'Browse options first. No forms until you are ready.',
                    'primary_label' => 'See how it works',
                    'secondary_label' => 'Compare plans',
                    'microcopy' => null,
                    'proof' => null,
                    'kicker' => null,
                    'image' => null,
                    'image_alt' => null,
                ],
            ],
            self::LEAD_MAGNET => [
                'key' => self::LEAD_MAGNET,
                'label' => 'Lead magnet',
                'tagline' => 'Value first, then contact',
                'use_when' => 'Top of funnel content: guides, quizzes, checklists. Offer something useful before asking for a sales conversation.',
                'funnel' => [self::FUNNEL_AWARENESS],
                'layout' => 'magnet',
                'creative' => false,
                'needs_image' => false,
                'inspired_by' => 'Demand Curve TOFU CTAs',
                'defaults' => [
                    'headline' => 'Get the free guide',
                    'support' => 'Practical steps you can use this week — no sales pitch in the download.',
                    'primary_label' => 'Download the guide',
                    'secondary_label' => null,
                    'microcopy' => 'Instant PDF · No spam',
                    'proof' => null,
                    'kicker' => null,
                    'image' => null,
                    'image_alt' => null,
                ],
            ],
            self::SOCIAL_PROOF => [
                'key' => self::SOCIAL_PROOF,
                'label' => 'Social proof',
                'tagline' => 'Trust line beside the action',
                'use_when' => 'Visitors hesitate on “who else uses this”. Pair the CTA with a real count or short trust line.',
                'funnel' => [self::FUNNEL_CONSIDERATION, self::FUNNEL_DECISION],
                'layout' => 'proof',
                'creative' => false,
                'needs_image' => false,
                'inspired_by' => 'Dosu / Hoppy Copy proof under CTA',
                'defaults' => [
                    'headline' => 'Join teams already shipping with us',
                    'support' => 'Trusted delivery and training partners across South Africa.',
                    'primary_label' => 'Talk to KAYISE IT',
                    'secondary_label' => null,
                    'microcopy' => null,
                    'proof' => 'Used by 50+ organisations',
                    'kicker' => null,
                    'image' => null,
                    'image_alt' => null,
                ],
            ],
            self::SPLIT_DECISION => [
                'key' => self::SPLIT_DECISION,
                'label' => 'Split decision',
                'tagline' => 'Copy left, action right',
                'use_when' => 'Mid or late page when you still need room for a short pitch next to a strong button.',
                'funnel' => [self::FUNNEL_CONSIDERATION, self::FUNNEL_DECISION],
                'layout' => 'split',
                'creative' => false,
                'needs_image' => false,
                'inspired_by' => 'Classic landing split CTA sections',
                'defaults' => [
                    'headline' => 'Let’s scope the right engagement',
                    'support' => 'Share your goals — we will recommend a clear path for delivery or skills.',
                    'primary_label' => 'Request a proposal',
                    'secondary_label' => null,
                    'microcopy' => 'Response within one business day',
                    'proof' => null,
                    'kicker' => null,
                    'image' => null,
                    'image_alt' => null,
                ],
            ],
            self::INLINE_NUDGE => [
                'key' => self::INLINE_NUDGE,
                'label' => 'Inline nudge',
                'tagline' => 'Quiet mid-article prompt',
                'use_when' => 'Inside blogs or long pages. Soft border, one line, one button — does not fight the reading flow.',
                'funnel' => [self::FUNNEL_AWARENESS, self::FUNNEL_CONSIDERATION],
                'layout' => 'inline',
                'creative' => false,
                'needs_image' => false,
                'inspired_by' => 'Editorial mid-content CTAs',
                'defaults' => [
                    'headline' => 'Want this applied to your team?',
                    'support' => 'We run programmes and delivery engagements built around outcomes like this.',
                    'primary_label' => 'Explore services',
                    'secondary_label' => null,
                    'microcopy' => null,
                    'proof' => null,
                    'kicker' => null,
                    'image' => null,
                    'image_alt' => null,
                ],
            ],
            self::URGENCY_BAR => [
                'key' => self::URGENCY_BAR,
                'label' => 'Urgency bar',
                'tagline' => 'Compact deadline strip',
                'use_when' => 'Real deadlines only (cohort close, event, offer end). Keep copy honest — fake urgency erodes trust.',
                'funnel' => [self::FUNNEL_DECISION],
                'layout' => 'bar',
                'creative' => false,
                'needs_image' => false,
                'inspired_by' => 'Unbounce urgency CTA patterns',
                'defaults' => [
                    'headline' => 'Applications close Friday',
                    'support' => 'Secure a seat on the next cohort while places remain.',
                    'primary_label' => 'Apply now',
                    'secondary_label' => null,
                    'microcopy' => 'Limited seats',
                    'proof' => null,
                    'kicker' => null,
                    'image' => null,
                    'image_alt' => null,
                ],
            ],
            self::EXPERT_CONSULT => [
                'key' => self::EXPERT_CONSULT,
                'label' => 'Expert consult',
                'tagline' => 'Human conversation next',
                'use_when' => 'High-touch or custom work. Promise a conversation, not an instant purchase.',
                'funnel' => [self::FUNNEL_CONSIDERATION, self::FUNNEL_DECISION],
                'layout' => 'consult',
                'creative' => false,
                'needs_image' => false,
                'inspired_by' => 'Mid-funnel “Talk to an expert” CTAs',
                'defaults' => [
                    'headline' => 'Talk to an expert',
                    'support' => 'A short call to clarify scope, timeline, and the best engagement model.',
                    'primary_label' => 'Book a call',
                    'secondary_label' => 'Email us',
                    'microcopy' => '30 minutes · No obligation',
                    'proof' => null,
                    'kicker' => null,
                    'image' => null,
                    'image_alt' => null,
                ],
            ],
        ];

        $creative = [
            self::BLEED_CUTOUT => [
                'key' => self::BLEED_CUTOUT,
                'label' => 'Bleed cutout',
                'tagline' => 'PNG breaks the section edge',
                'use_when' => 'When you want presence. A transparent PNG (person, product, device) climbs out of the coloured band so the CTA feels dimensional — not a flat strip.',
                'funnel' => [self::FUNNEL_CONSIDERATION, self::FUNNEL_DECISION],
                'layout' => 'bleed',
                'creative' => true,
                'needs_image' => true,
                'inspired_by' => 'Cutout overflow / boundary-break marketing sections',
                'defaults' => [
                    'headline' => 'Ship it.',
                    'support' => 'From idea to live systems — with the people who stay for the rollout.',
                    'primary_label' => 'Get started',
                    'secondary_label' => null,
                    'microcopy' => null,
                    'proof' => null,
                    'kicker' => 'KAYISE IT',
                    'image' => self::DEFAULT_ROCKET,
                    'image_alt' => 'Rocket launching — ship it',
                ],
            ],
            self::PHOTO_FLOAT => [
                'key' => self::PHOTO_FLOAT,
                'label' => 'Photo float card',
                'tagline' => 'Card overlays a full-bleed photo',
                'use_when' => 'Story-led closes. Keep the photography immersive; park the headline and button on a floating card that overlaps the image.',
                'funnel' => [self::FUNNEL_AWARENESS, self::FUNNEL_CONSIDERATION, self::FUNNEL_DECISION],
                'layout' => 'float',
                'creative' => true,
                'needs_image' => true,
                'inspired_by' => 'EuroParcs / Chocolate UI float-card CTAs',
                'defaults' => [
                    'headline' => 'Make the next chapter memorable',
                    'support' => 'From symposium stages to delivery rooms — start the project that matters.',
                    'primary_label' => 'Plan with us',
                    'secondary_label' => null,
                    'microcopy' => null,
                    'proof' => null,
                    'kicker' => 'KAYISE IT',
                    'image' => self::DEFAULT_PHOTO,
                    'image_alt' => 'KAYISE IT on stage',
                ],
            ],
            self::SLANT_STAGE => [
                'key' => self::SLANT_STAGE,
                'label' => 'Slant stage',
                'tagline' => 'Diagonal brand panel + lifestyle still',
                'use_when' => 'Closing sections that need drama without a cutout. Colour and photography meet on a slant.',
                'funnel' => [self::FUNNEL_CONSIDERATION, self::FUNNEL_DECISION],
                'layout' => 'slant',
                'creative' => true,
                'needs_image' => true,
                'inspired_by' => 'godaylight-style split closing CTAs',
                'defaults' => [
                    'headline' => 'Build what comes next',
                    'support' => 'A clear engagement model, honest timelines, and people who show up.',
                    'primary_label' => 'Request a proposal',
                    'secondary_label' => null,
                    'microcopy' => 'Response within one business day',
                    'proof' => null,
                    'kicker' => 'Next step',
                    'image' => self::DEFAULT_PHOTO,
                    'image_alt' => 'KAYISE IT engagement',
                ],
            ],
            self::SPOTLIGHT_RISE => [
                'key' => self::SPOTLIGHT_RISE,
                'label' => 'Spotlight rise',
                'tagline' => 'Figure rises out of a dark stage',
                'use_when' => 'High-energy decision moments. Dark band, soft glow, cutout climbing above the top edge.',
                'funnel' => [self::FUNNEL_DECISION],
                'layout' => 'spotlight',
                'creative' => true,
                'needs_image' => true,
                'inspired_by' => 'Stage / spotlight conversion blocks',
                'defaults' => [
                    'headline' => 'Step into the work',
                    'support' => 'Book a short call. We will map the right path for your team.',
                    'primary_label' => 'Book a call',
                    'secondary_label' => 'Email us',
                    'microcopy' => '30 minutes · No obligation',
                    'proof' => null,
                    'kicker' => 'Ready when you are',
                    'image' => self::DEFAULT_CUTOUT,
                    'image_alt' => 'KAYISE IT specialist',
                ],
            ],
            self::ORBIT_INVITE => [
                'key' => self::ORBIT_INVITE,
                'label' => 'Orbit invite',
                'tagline' => 'Overlapping circles + one bold action',
                'use_when' => 'Community / programme invites. Circular frames overlap the band edge so the section feels handcrafted.',
                'funnel' => [self::FUNNEL_AWARENESS, self::FUNNEL_CONSIDERATION],
                'layout' => 'orbit',
                'creative' => true,
                'needs_image' => true,
                'inspired_by' => 'Overlapping circle hospitality CTAs',
                'defaults' => [
                    'headline' => 'Join the next cohort',
                    'support' => 'Learn beside practitioners. Leave with work you can show.',
                    'primary_label' => 'Apply now',
                    'secondary_label' => 'Browse programmes',
                    'microcopy' => null,
                    'proof' => 'Limited seats each intake',
                    'kicker' => 'Programmes',
                    'image' => self::DEFAULT_CUTOUT,
                    'image_alt' => 'Programme participant',
                ],
            ],
            self::TYPE_PUNCH => [
                'key' => self::TYPE_PUNCH,
                'label' => 'Type punch',
                'tagline' => 'Huge type, cutout punches through',
                'use_when' => 'Brand-forward campaigns. Oversized headline with a cutout overlapping the letters — loud, memorable, still one clear button.',
                'funnel' => [self::FUNNEL_AWARENESS, self::FUNNEL_DECISION],
                'layout' => 'punch',
                'creative' => true,
                'needs_image' => true,
                'inspired_by' => 'Editorial type + product punch layouts',
                'defaults' => [
                    'headline' => 'Ship it.',
                    'support' => 'From idea to live systems — with the people who stay for the rollout.',
                    'primary_label' => 'Get started',
                    'secondary_label' => null,
                    'microcopy' => null,
                    'proof' => null,
                    'kicker' => 'KAYISE IT',
                    'image' => self::DEFAULT_ROCKET,
                    'image_alt' => 'Rocket launching — ship it',
                ],
            ],
        ];

        return $classic + $creative;
    }

    public static function get(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    public static function defaultKey(): string
    {
        return self::BLEED_CUTOUT;
    }

    /**
     * @param  list<string>|string|null  $funnel
     * @return array<string, array>
     */
    public static function forFunnel(string|array|null $funnel = null): array
    {
        if ($funnel === null || $funnel === '' || $funnel === 'all') {
            return self::all();
        }

        $stages = is_array($funnel) ? $funnel : [$funnel];

        return array_filter(
            self::all(),
            static fn (array $meta): bool => count(array_intersect($meta['funnel'], $stages)) > 0
        );
    }

    /**
     * @return array<string, array>
     */
    public static function creativeOnly(): array
    {
        return array_filter(self::all(), static fn (array $meta): bool => (bool) ($meta['creative'] ?? false));
    }

    /**
     * Resolve a public image URL from a path, absolute URL, or asset().
     */
    public static function imageUrl(?string $image): ?string
    {
        if ($image === null || $image === '') {
            return null;
        }

        if (preg_match('#^(https?:)?//#i', $image) === 1 || str_starts_with($image, 'data:')) {
            return $image;
        }

        return asset(ltrim($image, '/'));
    }

    /**
     * Merge template defaults with optional overrides for rendering.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    public static function resolve(string $key, array $overrides = []): array
    {
        $meta = self::get($key) ?? self::get(self::defaultKey());
        $defaults = $meta['defaults'] ?? [];
        $image = $overrides['image'] ?? $defaults['image'] ?? null;

        return array_merge($meta, [
            'headline' => (string) ($overrides['headline'] ?? $defaults['headline'] ?? ''),
            'support' => (string) ($overrides['support'] ?? $defaults['support'] ?? ''),
            'primary_label' => (string) ($overrides['primary_label'] ?? $defaults['primary_label'] ?? 'Get started'),
            'secondary_label' => $overrides['secondary_label'] ?? $defaults['secondary_label'] ?? null,
            'microcopy' => $overrides['microcopy'] ?? $defaults['microcopy'] ?? null,
            'proof' => $overrides['proof'] ?? $defaults['proof'] ?? null,
            'kicker' => $overrides['kicker'] ?? $defaults['kicker'] ?? null,
            'image' => $image,
            'image_url' => self::imageUrl(is_string($image) ? $image : null),
            'image_alt' => (string) ($overrides['image_alt'] ?? $defaults['image_alt'] ?? ''),
            'primary_href' => (string) ($overrides['primary_href'] ?? '#'),
            'secondary_href' => (string) ($overrides['secondary_href'] ?? '#'),
        ]);
    }
}
