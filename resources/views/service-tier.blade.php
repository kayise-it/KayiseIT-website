@php
    use App\Models\ServiceTier;
    use App\Models\SiteSetting;
    use App\Support\CompanyProfile;

    $slug = \Illuminate\Support\Str::slug($services['service']);
    $componentNameSubfolder = 'components.services.'.$slug;
    $componentNameFlat = 'components.'.$slug;
    $componentName = view()->exists($componentNameSubfolder) ? $componentNameSubfolder : $componentNameFlat;
    $componentExists = view()->exists($componentName);

    $page = $serviceTier->page;
    $tierLabel = match ($tierKey) {
        ServiceTier::TIER_SMALL => 'Small business',
        ServiceTier::TIER_MEDIUM => 'Growing teams',
        ServiceTier::TIER_ENTERPRISE => 'Enterprise',
        default => $serviceTier->label ?: 'This service',
    };

    $contactUrl = route('contact', array_filter([
        'services' => [$service->service_id],
        'subject' => $service->name.' — '.$tierLabel,
        'ref' => $publicSlug.'-'.$tierKey,
    ]));

    $storedCtaHref = trim((string) ($page?->primary_cta_href ?? ''));
    $ctaBroken = $storedCtaHref === ''
        || str_contains($storedCtaHref, '127.0.0.1')
        || str_contains($storedCtaHref, 'localhost');
    $ctaHref = $ctaBroken
        ? ($tierKey === ServiceTier::TIER_MEDIUM ? '#packages' : $contactUrl.'#contact-form')
        : (str_starts_with($storedCtaHref, '#') ? $storedCtaHref : $storedCtaHref);
    $ctaLabel = trim((string) ($page?->primary_cta_label ?? '')) ?: (
        $tierKey === ServiceTier::TIER_ENTERPRISE ? 'Request a quote' : (
            $tierKey === ServiceTier::TIER_MEDIUM ? 'View packages' : 'Request this service'
        )
    );

    $whatsappDigits = null;
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
            $whatsappDigits = SiteSetting::current()->whatsappDigits();
        }
    } catch (\Throwable $e) {
        $whatsappDigits = null;
    }
    $whatsappText = rawurlencode(
        'Hi KAYISE IT — I am interested in '.$service->name.' ('.$tierLabel.').'
    );
    $whatsappUrl = $whatsappDigits
        ? 'https://wa.me/'.$whatsappDigits.'?text='.$whatsappText
        : route('whatsapp');

    $hasFixedPrice = $serviceTier->pricing_mode === ServiceTier::MODE_FIXED
        && $serviceTier->tierPrice
        && (float) $serviceTier->tierPrice->amount > 0;
    $hasPackages = $serviceTier->pricing_mode === ServiceTier::MODE_PACKAGES
        && $serviceTier->packages->isNotEmpty();
    $hasAddons = $serviceTier->addons->isNotEmpty();
    $isQuote = $serviceTier->pricing_mode === ServiceTier::MODE_QUOTE;

    $outcomes = match ($service->slug) {
        'digital_systems_automation', 'digital-systems-automation' => [
            'Software and processes that fit how your team already works',
            'Automation and integrations that cut manual hand-offs',
            'Once-off delivery with optional monthly maintenance',
        ],
        'managed_ict_cybersecurity', 'managed-ict-cybersecurity' => [
            'Reliable Microsoft 365 or Google Workspace without a full IT department',
            'Devices, network, backups and MFA under one retainer',
            'Remote helpdesk when something breaks',
        ],
        'digital_skills_talent_programmes', 'digital-skills-talent-programmes' => [
            'Trained people and structured technology programmes',
            'Learner management and reporting for funders and institutions',
            'Delivery for corporates, SETAs, TVETs and development partners',
        ],
        default => [
            'Scoped proposal with timeline and cost',
            'Delivery with support after go-live',
            'One team in Nelspruit you can call',
        ],
    };
@endphp

<x-app-layout
    :title="$page?->meta_title ?? ($service->name.' — '.$tierLabel.' | KAYISE IT')"
    :description="$page?->meta_description ?? ($page?->hero_subheading ?? $service->description)"
>
    <div id="service-tier" class="pb-16">
        <x-page-header
            :title="$page?->hero_heading ?? $service->name"
            :subtitle="$tierLabel"
            :description="$page?->hero_subheading"
            hero-id="service-hero"
            background-image="images/banner/softwareDeveloper.png"
            height="h-96" />

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-10">
            <nav class="flex flex-wrap gap-2 mb-8" aria-label="Business size">
                @foreach(['small' => 'Small', 'medium' => 'Medium', 'enterprise' => 'Enterprise'] as $tk => $label)
                    <a href="{{ route('service.show.tier', ['slug' => $publicSlug, 'tier' => $tk]) }}"
                       class="inline-flex items-center rounded-full px-4 py-2 text-sm font-medium border transition
                       {{ $tierKey === $tk ? 'bg-kb-600 text-white border-kb-600' : 'bg-white text-gray-700 border-gray-200 hover:border-kb-500' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <section class="mb-10 rounded-2xl border border-gray-200 bg-white shadow-sm p-6" aria-labelledby="offer-heading">
                <p class="ki-kicker ki-kicker-left">What you get</p>
                <h2 id="offer-heading" class="text-2xl font-bold text-gray-900 mt-2">
                    {{ $service->name }} for {{ strtolower($tierLabel) }}
                </h2>
                @if($page?->body)
                    @php
                        $publicBody = trim((string) preg_replace('/^\s*Revenue model:.*$/mi', '', (string) $page->body));
                        $publicBody = trim((string) preg_replace("/\n{3,}/", "\n\n", $publicBody));
                    @endphp
                    @if($publicBody !== '')
                    <div class="prose prose-sm max-w-none text-gray-700 mt-4">
                        {!! nl2br(e($publicBody)) !!}
                    </div>
                    @endif
                @elseif($service->description)
                    <p class="text-base text-gray-600 mt-4 max-w-3xl">{{ $service->description }}</p>
                @endif
                <ul class="mt-6 grid gap-3 sm:grid-cols-3">
                    @foreach($outcomes as $outcome)
                        <li class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-700">{{ $outcome }}</li>
                    @endforeach
                </ul>
            </section>

            <section id="pricing" class="rounded-2xl border border-gray-200 bg-white shadow-sm p-6 mb-10">
                <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Pricing</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            @if($hasFixedPrice)
                                A set price for a small business.
                            @elseif($hasPackages)
                                Choose a package, then request it. We confirm what is included before work starts.
                            @elseif($isQuote && $tierKey === ServiceTier::TIER_ENTERPRISE)
                                Enterprise work is quoted for each project.
                            @elseif($isQuote)
                                We look at what you need and send a written quote.
                            @else
                                Tell us what you need and we send a written proposal with the cost and timeline.
                            @endif
                        </p>
                    </div>
                </div>

                @if($hasFixedPrice)
                    <p class="text-3xl font-bold text-kb-600">R {{ number_format((float) $serviceTier->tierPrice->amount, 2) }}</p>
                    <p class="text-sm text-gray-500 mt-1">Excl. VAT where applicable. Final scope confirmed in writing.</p>
                @elseif($serviceTier->pricing_mode === ServiceTier::MODE_PACKAGES)
                    <div id="packages" class="scroll-mt-24">
                        @if($hasPackages)
                            <div class="ki-content-grid mb-6">
                                @foreach($serviceTier->packages as $package)
                                    @php
                                        $showPrice = (float) $package->price > 0;
                                    @endphp
                                    <article class="rounded-xl border border-gray-200 p-4 flex flex-col bg-slate-50/50">
                                        <h3 class="font-semibold text-gray-900">{{ $package->name }}</h3>
                                        @if($showPrice)
                                            <p class="text-2xl font-bold text-kb-600 mt-2">R {{ number_format((float) $package->price, 2) }}</p>
                                        @else
                                            <p class="text-xl font-bold text-kb-600 mt-2">Custom quote</p>
                                        @endif
                                        @if($package->description)
                                            <p class="text-sm text-gray-600 mt-2 flex-1">{{ $package->description }}</p>
                                        @endif
                                        @if($package->features->isNotEmpty())
                                            <ul class="mt-3 text-sm text-gray-600 list-disc list-inside space-y-1 flex-1">
                                                @foreach($package->features as $f)
                                                    <li>{{ $f->feature }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                        <button type="button" class="ki-btn mt-4 text-center" data-quote-request data-package="{{ $package->name }}">Request this package</button>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-xl border border-dashed border-gray-300 bg-slate-50 px-4 py-6 mb-6">
                                <p class="text-sm font-medium text-gray-900">Packages for this size are being refreshed.</p>
                                <p class="text-sm text-gray-600 mt-1">Request a scoped proposal and we will match the work to your team size.</p>
                            </div>
                        @endif
                    </div>
                    @if($hasAddons)
                        <h3 class="text-sm font-semibold text-gray-800 mb-2">Add-ons</h3>
                        <ul class="divide-y divide-gray-100 border border-gray-100 rounded-lg overflow-hidden mb-4">
                            @foreach($serviceTier->addons as $addon)
                                <li class="flex items-center justify-between px-4 py-3 text-sm">
                                    <span>
                                        {{ $addon->name }}
                                        @if($addon->pricing_type === \App\Models\ServiceAddon::PRICING_QUANTITY && $addon->unit_label)
                                            <span class="text-gray-500">({{ $addon->unit_label }})</span>
                                        @endif
                                    </span>
                                    <span class="font-medium text-gray-900">
                                        @if((float) $addon->price > 0)
                                            R {{ number_format((float) $addon->price, 2) }}
                                        @else
                                            Quote
                                        @endif
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @elseif($isQuote && $tierKey === ServiceTier::TIER_ENTERPRISE)
                    <p class="text-gray-700">Enterprise work is quoted for each project. Tell us what you need and we send a written quote.</p>
                @elseif($isQuote)
                    <p class="text-gray-700">Tell us what you need. We confirm what is included and send a written quote before any work starts.</p>
                @else
                    <div class="rounded-xl border border-dashed border-gray-300 bg-slate-50 px-4 py-6">
                        <p class="text-sm font-medium text-gray-900">The price follows a short call.</p>
                        <p class="text-sm text-gray-600 mt-1">You get a written proposal with the work, the timeline, and the cost — before any work starts.</p>
                    </div>
                @endif

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    @if(str_starts_with($ctaHref, '#'))
                        <a href="{{ $ctaHref }}" class="ki-btn">{{ $ctaLabel }}</a>
                    @else
                        <button type="button" class="ki-btn" data-quote-request>{{ $ctaLabel }}</button>
                    @endif
                    <button type="button" class="ki-btn ki-btn-ghost" data-quote-request>Request a quote</button>
                </div>
            </section>

            <section id="enquire" class="rounded-2xl border border-gray-200 bg-slate-900 text-white p-6 mb-10" aria-labelledby="enquire-heading">
                <p class="ki-kicker ki-kicker--on-dark ki-kicker-left">Get in touch</p>
                <h2 id="enquire-heading" class="text-2xl font-bold mt-2">Talk to us about this service</h2>
                <p class="text-sm text-slate-300 mt-2 max-w-2xl">
                    Tell us what you need for {{ $service->name }}. We'll confirm what is included and get back to you today.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <button type="button" class="ki-btn ki-btn-on-dark" data-quote-request>Request a quote</button>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="ki-btn ki-btn-on-dark ki-btn-ghost">WhatsApp the team</a>
                    <a href="{{ CompanyProfile::phoneHref() }}" class="ki-btn ki-btn-on-dark ki-btn-ghost">Call {{ config('company.phone') }}</a>
                </div>
            </section>

            @if($componentExists)
                @component($componentName)
                    @slot('service', $services['service'])
                    @slot('subservices', $services['subservices'])
                @endcomponent
            @elseif(! empty($services['subservices']))
                <section class="mb-4" aria-labelledby="subservices-heading">
                    <p class="ki-kicker ki-kicker-left">Explore</p>
                    <h2 id="subservices-heading" class="text-2xl font-bold text-gray-900 mt-2">Related services</h2>
                    <div class="ki-content-grid mt-6">
                        @foreach($services['subservices'] as $subservice)
                            @php
                                $subName = $subservice['subservice_name'] ?? 'Offering';
                                $subSlug = \Illuminate\Support\Str::slug($subName);
                                $subPath = url('services/'.$publicSlug.'/'.$subSlug);
                                $subPrice = isset($subservice['price']) ? (float) $subservice['price'] : 0;
                            @endphp
                            <a href="{{ $subPath }}" class="ki-card block no-underline hover:no-underline">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-12 rounded-md bg-kg-600 flex items-center justify-center shrink-0">
                                        @if(! empty($subservice['icon']))
                                            <img class="w-8" src="{{ asset('images/subservices/'.$subservice['icon']) }}" alt="">
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="ki-card-title text-base">{{ $subName }}</h3>
                                        @if($subPrice > 0)
                                            <p class="ki-card-meta">From R {{ number_format($subPrice, 2) }}</p>
                                        @else
                                            <p class="ki-card-meta">View details</p>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>

    <x-quote-request :service-id="$service->service_id" :service-name="$service->name" :tier="$tierKey" />
</x-app-layout>
