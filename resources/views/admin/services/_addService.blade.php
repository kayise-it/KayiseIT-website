@php
    $t = isset($tiersByKey) ? $tiersByKey : collect();
    $small = $t->get(\App\Models\ServiceTier::TIER_SMALL);
    $medium = $t->get(\App\Models\ServiceTier::TIER_MEDIUM);
    $enterprise = $t->get(\App\Models\ServiceTier::TIER_ENTERPRISE);
    $smallPage = $small?->page;
    $mediumPage = $medium?->page;
    $entPage = $enterprise?->page;
    $mediumPackages = optional($medium)->packages ?? collect();
    if ($mediumPackages->isEmpty()) {
        $mediumPackages = collect([(object) ['name' => '', 'price' => '', 'description' => '', 'features' => collect()]]);
    }
    $mediumAddons = optional($medium)->addons ?? collect();
    if ($mediumAddons->isEmpty()) {
        $mediumAddons = collect([(object) ['name' => '', 'price' => '', 'pricing_type' => 'fixed', 'unit_label' => '', 'min_qty' => '', 'max_qty' => '']]);
    }
    $simple = ! empty($simple);
    $formId = $formId ?? 'service-form';
    $isEdit = isset($service) && optional($service)->id;
    $serviceName = optional($service)->name ?? '';
    $serviceDesc = optional($service)->description ?? '';
@endphp
<div id="service-info">
    <form id="{{ $formId }}"
          action="{{ $isEdit ? route('dashboard.editservice') : route('storeservice') }}"
          method="post"
          class="ki-stack">
        @csrf
        @if($isEdit)
            @method('POST')
        @endif
        <input type="hidden" name="id" value="{{ optional($service)->service_id ?? '' }}">

        <section class="ki-stack-tight">
            <div>
                <h3 class="text-base font-semibold text-gray-900">Offer</h3>
                <p class="mt-1 text-sm text-gray-500">Name and one short summary.</p>
            </div>
            <div>
                <label for="service-name" class="block text-sm font-medium text-gray-900">Name</label>
                <input type="text" id="service-name" name="name" required class="ki-input mt-1"
                       value="{{ old('name', $serviceName) }}">
            </div>
            <div>
                <label for="service-description" class="block text-sm font-medium text-gray-900">Description</label>
                <textarea id="service-description" name="description" rows="3" class="ki-textarea mt-1"
                          placeholder="What this service includes.">{{ old('description', $serviceDesc) }}</textarea>
            </div>
        </section>

        <section class="ki-stack-tight">
            <div class="ki-toolbar">
                <div class="ki-toolbar-start">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Packages</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Public website cards. Internal costs live in KayiseOffers and drive proposals — not this public price field.
                        </p>
                    </div>
                </div>
                <div class="ki-toolbar-end">
                    <button type="button" class="inline-flex items-center px-3 py-2 rounded-md text-sm font-semibold text-kb-600 hover:bg-kb-50" onclick="addPackageRow()">
                        + Add package
                    </button>
                </div>
            </div>

            <input type="hidden" name="tier_medium[pricing_mode]" value="packages">
            <input type="hidden" name="tier_medium[label]" value="{{ old('tier_medium.label', $medium?->label ?: 'Growing teams') }}">

            <div id="package-rows" class="grid gap-3 lg:grid-cols-2 xl:grid-cols-3">
                @foreach($mediumPackages as $i => $pkg)
                    @php
                        $pkgName = old("tier_medium.packages.$i.name", $pkg->name ?? '');
                        $featuresText = '';
                        if (isset($pkg->features) && $pkg->features && count($pkg->features)) {
                            $featuresText = $pkg->features->pluck('feature')->implode("\n");
                        }
                        $catalog = $pkgName !== '' ? \App\Support\KayiseOffers::costingForPackage($pkgName) : null;
                        $hasCatalog = $catalog && count($catalog['services'] ?? []) > 0;
                        $money = fn ($n) => 'R '.number_format((float) $n, 2);
                        $storedPrice = old("tier_medium.packages.$i.price", $pkg->price ?? '');
                        $suggestedSell = $hasCatalog
                            ? \App\Support\KayiseOffers::sellFromCost(
                                (float) $catalog['cost_one_off'] > 0 ? (float) $catalog['cost_one_off'] : (float) $catalog['cost_monthly'],
                                \App\Support\KayiseOffers::MARGIN_TYPICAL
                            )
                            : null;
                        // Prefer stored public price; if still 0/empty and we have a catalog, show suggested sell as default.
                        $priceValue = $storedPrice;
                        if (($priceValue === '' || (float) $priceValue == 0.0) && $suggestedSell) {
                            $priceValue = $suggestedSell;
                        }
                    @endphp
                    <div class="package-row rounded-xl border border-gray-200 bg-gray-50 p-4 ki-stack-tight">
                        <div class="flex items-start justify-between gap-3">
                            <input type="text" name="tier_medium[packages][{{ $i }}][name]" placeholder="Package name" class="ki-input flex-1"
                                   value="{{ $pkgName }}">
                            <button type="button" class="text-sm font-medium text-red-600 shrink-0 pt-2" onclick="this.closest('.package-row').remove()">Remove</button>
                        </div>

                        @if($hasCatalog)
                            <div class="rounded-lg border border-kb-100 bg-kb-50 p-3 text-xs text-gray-700 ki-stack-tight">
                                <p class="font-semibold text-gray-900">Catalog costing (KayiseOffers)</p>
                                <p>
                                    @if((float) $catalog['cost_one_off'] > 0)
                                        Internal one-off {{ $money($catalog['cost_one_off']) }}
                                        · typical sell {{ $money(\App\Support\KayiseOffers::sellFromCost((float) $catalog['cost_one_off'], \App\Support\KayiseOffers::MARGIN_TYPICAL)) }}
                                    @endif
                                    @if((float) $catalog['cost_monthly'] > 0)
                                        @if((float) $catalog['cost_one_off'] > 0) · @endif
                                        Internal monthly {{ $money($catalog['cost_monthly']) }}
                                        · typical sell {{ $money(\App\Support\KayiseOffers::sellFromCost((float) $catalog['cost_monthly'], \App\Support\KayiseOffers::MARGIN_TYPICAL)) }}
                                    @endif
                                </p>
                                <p class="text-gray-500">{{ count($catalog['services']) }} services — edit costs in <code class="text-[11px]">app/Support/KayiseOffers.php</code>; proposals roll them up.</p>
                                <ul class="mt-1 space-y-1">
                                    @foreach($catalog['services'] as $svc)
                                        <li class="flex justify-between gap-2">
                                            <span>{{ $svc['name'] }}</span>
                                            <span class="shrink-0 text-gray-500">
                                                @if((float) $svc['cost_one_off'] > 0){{ $money($svc['cost_one_off']) }}@endif
                                                @if((float) $svc['cost_monthly'] > 0)
                                                    @if((float) $svc['cost_one_off'] > 0) / @endif{{ $money($svc['cost_monthly']) }}/mo
                                                @endif
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Public website price (0 = quote)</label>
                            <input type="number" step="0.01" name="tier_medium[packages][{{ $i }}][price]" placeholder="0 = quote on website" class="ki-input"
                                   value="{{ $priceValue }}">
                            @if($hasCatalog && (float) ($pkg->price ?? 0) == 0.0)
                                <p class="mt-1 text-xs text-gray-500">Prefilling typical catalog sell — set to 0 to keep the site quote-based.</p>
                            @endif
                        </div>
                        <input type="text" name="tier_medium[packages][{{ $i }}][description]" placeholder="One-line description" class="ki-input"
                               value="{{ old("tier_medium.packages.$i.description", $pkg->description ?? '') }}">
                        <textarea name="tier_medium[packages][{{ $i }}][features]" rows="4" placeholder="One feature per line (matches catalog services)" class="ki-textarea text-sm">{{ old("tier_medium.packages.$i.features", $featuresText) }}</textarea>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Preserved tier page fields live here so they still submit --}}
        <div class="sr-only" aria-hidden="true">
            <input type="hidden" name="tier_small[pricing_mode]" value="{{ $small?->pricing_mode ?: 'quote' }}">
            <input type="hidden" name="tier_small[label]" value="{{ old('tier_small.label', $small?->label ?: 'Small business') }}">
            <input type="hidden" name="tier_small[amount]" value="{{ old('tier_small.amount', $small?->tierPrice?->amount) }}">
            <input type="hidden" name="tier_small[page][hero_heading]" value="{{ old('tier_small.page.hero_heading', $smallPage?->hero_heading ?: $serviceName) }}">
            <input type="hidden" name="tier_small[page][hero_subheading]" value="{{ old('tier_small.page.hero_subheading', $smallPage?->hero_subheading) }}">
            <textarea name="tier_small[page][body]" hidden>{{ old('tier_small.page.body', $smallPage?->body ?: $serviceDesc) }}</textarea>
            <input type="hidden" name="tier_small[page][meta_title]" value="{{ old('tier_small.page.meta_title', $smallPage?->meta_title) }}">
            <input type="hidden" name="tier_small[page][meta_description]" value="{{ old('tier_small.page.meta_description', $smallPage?->meta_description ?: $serviceDesc) }}">
            <input type="hidden" name="tier_small[page][primary_cta_label]" value="{{ old('tier_small.page.primary_cta_label', $smallPage?->primary_cta_label ?: 'Request this service') }}">
            <input type="hidden" name="tier_small[page][primary_cta_href]" value="{{ old('tier_small.page.primary_cta_href', $smallPage?->primary_cta_href ?: url('/contact')) }}">

            <input type="hidden" name="tier_enterprise[pricing_mode]" value="quote">
            <input type="hidden" name="tier_enterprise[label]" value="{{ old('tier_enterprise.label', $enterprise?->label ?: 'Enterprise') }}">
            <input type="hidden" name="tier_enterprise[page][hero_heading]" value="{{ old('tier_enterprise.page.hero_heading', $entPage?->hero_heading ?: ($serviceName ? $serviceName.' — Enterprise' : '')) }}">
            <input type="hidden" name="tier_enterprise[page][hero_subheading]" value="{{ old('tier_enterprise.page.hero_subheading', $entPage?->hero_subheading) }}">
            <textarea name="tier_enterprise[page][body]" hidden>{{ old('tier_enterprise.page.body', $entPage?->body ?: $serviceDesc) }}</textarea>
            <input type="hidden" name="tier_enterprise[page][meta_title]" value="{{ old('tier_enterprise.page.meta_title', $entPage?->meta_title) }}">
            <input type="hidden" name="tier_enterprise[page][meta_description]" value="{{ old('tier_enterprise.page.meta_description', $entPage?->meta_description ?: $serviceDesc) }}">
            <input type="hidden" name="tier_enterprise[page][primary_cta_label]" value="{{ old('tier_enterprise.page.primary_cta_label', $entPage?->primary_cta_label ?: 'Request a quote') }}">
            <input type="hidden" name="tier_enterprise[page][primary_cta_href]" value="{{ old('tier_enterprise.page.primary_cta_href', $entPage?->primary_cta_href ?: url('/contact')) }}">
        </div>

        <details class="rounded-xl border border-gray-200">
            <summary class="cursor-pointer px-4 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 rounded-xl">
                Advanced — page copy, SEO, add-ons
            </summary>
            <div class="border-t border-gray-100 p-4 ki-stack">
                <p class="text-sm text-gray-500">Skip this unless you need custom hero text or SEO.</p>

                <div class="ki-stack-tight">
                    <h4 class="text-sm font-semibold text-gray-900">Medium public page</h4>
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Hero heading</label>
                        <input type="text" name="tier_medium[page][hero_heading]" class="ki-input mt-1"
                               value="{{ old('tier_medium.page.hero_heading', $mediumPage?->hero_heading ?: $serviceName) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Hero subheading</label>
                        <input type="text" name="tier_medium[page][hero_subheading]" class="ki-input mt-1"
                               value="{{ old('tier_medium.page.hero_subheading', $mediumPage?->hero_subheading) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Page body</label>
                        <textarea name="tier_medium[page][body]" rows="4" class="ki-textarea mt-1">{{ old('tier_medium.page.body', $mediumPage?->body ?: $serviceDesc) }}</textarea>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Meta title</label>
                            <input type="text" name="tier_medium[page][meta_title]" class="ki-input mt-1"
                                   value="{{ old('tier_medium.page.meta_title', $mediumPage?->meta_title) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Meta description</label>
                            <input type="text" name="tier_medium[page][meta_description]" class="ki-input mt-1"
                                   value="{{ old('tier_medium.page.meta_description', $mediumPage?->meta_description ?: $serviceDesc) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">CTA label</label>
                            <input type="text" name="tier_medium[page][primary_cta_label]" class="ki-input mt-1"
                                   value="{{ old('tier_medium.page.primary_cta_label', $mediumPage?->primary_cta_label ?: 'View packages') }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">CTA URL</label>
                            <input type="text" name="tier_medium[page][primary_cta_href]" class="ki-input mt-1"
                                   value="{{ old('tier_medium.page.primary_cta_href', $mediumPage?->primary_cta_href ?: '#packages') }}">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Sections JSON</label>
                        <textarea name="tier_medium[page][sections_json]" rows="2" class="ki-textarea mt-1 font-mono text-xs"
                                  placeholder='[{"type":"text","content":"..."}]'>{{ old('tier_medium.page.sections_json', $mediumPage?->sections ? json_encode($mediumPage->sections, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '') }}</textarea>
                    </div>
                </div>

                <div class="ki-stack-tight">
                    <div class="ki-toolbar">
                        <div class="ki-toolbar-start">
                            <h4 class="text-sm font-semibold text-gray-900">Add-ons</h4>
                        </div>
                        <div class="ki-toolbar-end">
                            <button type="button" class="text-sm font-semibold text-kb-600" onclick="addAddonRow()">+ Add add-on</button>
                        </div>
                    </div>
                    <div id="addon-rows" class="ki-stack-tight">
                        @foreach($mediumAddons as $j => $ad)
                            <div class="addon-row rounded-xl border border-gray-200 bg-gray-50 p-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
                                <input type="text" name="tier_medium[addons][{{ $j }}][name]" placeholder="Name" class="ki-input"
                                       value="{{ old("tier_medium.addons.$j.name", $ad->name ?? '') }}">
                                <input type="number" step="0.01" name="tier_medium[addons][{{ $j }}][price]" placeholder="Price" class="ki-input"
                                       value="{{ old("tier_medium.addons.$j.price", $ad->price ?? '') }}">
                                <select name="tier_medium[addons][{{ $j }}][pricing_type]" class="ki-input">
                                    <option value="fixed" @selected(old("tier_medium.addons.$j.pricing_type", $ad->pricing_type ?? 'fixed') === 'fixed')>Fixed</option>
                                    <option value="quantity" @selected(old("tier_medium.addons.$j.pricing_type", $ad->pricing_type ?? '') === 'quantity')>Per unit</option>
                                </select>
                                <input type="text" name="tier_medium[addons][{{ $j }}][unit_label]" placeholder="Unit" class="ki-input"
                                       value="{{ old("tier_medium.addons.$j.unit_label", $ad->unit_label ?? '') }}">
                                <input type="number" name="tier_medium[addons][{{ $j }}][min_qty]" placeholder="Min" class="ki-input"
                                       value="{{ old("tier_medium.addons.$j.min_qty", $ad->min_qty ?? '') }}">
                                <div class="flex items-center gap-2">
                                    <input type="number" name="tier_medium[addons][{{ $j }}][max_qty]" placeholder="Max" class="ki-input flex-1"
                                           value="{{ old("tier_medium.addons.$j.max_qty", $ad->max_qty ?? '') }}">
                                    <button type="button" class="text-sm font-medium text-red-600 shrink-0" onclick="this.closest('.addon-row').remove()">Remove</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </details>

        @unless($simple)
            <div>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2.5 rounded-md text-sm font-semibold text-white bg-kb-100 hover:bg-kb-600">
                    {{ $isEdit ? 'Update service' : 'Save service' }}
                </button>
            </div>
        @endunless
    </form>
</div>

<script>
(function() {
    window._pkgIndex = {{ max($mediumPackages->count(), 1) }};
    window._addonIndex = {{ max($mediumAddons->count(), 1) }};

    window.addPackageRow = function() {
        var i = window._pkgIndex++;
        var wrap = document.getElementById('package-rows');
        var div = document.createElement('div');
        div.className = 'package-row rounded-xl border border-gray-200 bg-gray-50 p-4 ki-stack-tight';
        div.innerHTML =
            '<div class="flex items-start justify-between gap-3">' +
                '<input type="text" name="tier_medium[packages]['+i+'][name]" placeholder="Package name" class="ki-input flex-1">' +
                '<button type="button" class="text-sm font-medium text-red-600 shrink-0 pt-2" onclick="this.closest(\'.package-row\').remove()">Remove</button>' +
            '</div>' +
            '<input type="number" step="0.01" name="tier_medium[packages]['+i+'][price]" placeholder="Price (0 = quote)" class="ki-input">' +
            '<input type="text" name="tier_medium[packages]['+i+'][description]" placeholder="One-line description" class="ki-input">' +
            '<textarea name="tier_medium[packages]['+i+'][features]" rows="4" placeholder="One feature per line" class="ki-textarea text-sm"></textarea>';
        wrap.appendChild(div);
    };

    window.addAddonRow = function() {
        var j = window._addonIndex++;
        var wrap = document.getElementById('addon-rows');
        if (!wrap) return;
        var div = document.createElement('div');
        div.className = 'addon-row rounded-xl border border-gray-200 bg-gray-50 p-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-6';
        div.innerHTML =
            '<input type="text" name="tier_medium[addons]['+j+'][name]" placeholder="Name" class="ki-input">' +
            '<input type="number" step="0.01" name="tier_medium[addons]['+j+'][price]" placeholder="Price" class="ki-input">' +
            '<select name="tier_medium[addons]['+j+'][pricing_type]" class="ki-input"><option value="fixed">Fixed</option><option value="quantity">Per unit</option></select>' +
            '<input type="text" name="tier_medium[addons]['+j+'][unit_label]" placeholder="Unit" class="ki-input">' +
            '<input type="number" name="tier_medium[addons]['+j+'][min_qty]" placeholder="Min" class="ki-input">' +
            '<div class="flex items-center gap-2">' +
                '<input type="number" name="tier_medium[addons]['+j+'][max_qty]" placeholder="Max" class="ki-input flex-1">' +
                '<button type="button" class="text-sm font-medium text-red-600 shrink-0" onclick="this.closest(\'.addon-row\').remove()">Remove</button>' +
            '</div>';
        wrap.appendChild(div);
    };
})();
</script>
