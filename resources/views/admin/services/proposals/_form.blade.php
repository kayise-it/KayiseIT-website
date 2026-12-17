@php
    use App\Support\KayiseOffers;
    $isEdit = isset($proposal);
    $action = $isEdit
        ? route('dashboard.services.proposals.update', $proposal)
        : route('dashboard.services.proposals.store', $service);
    $marginBenchmarks = $marginBenchmarks ?? KayiseOffers::marginBenchmarks();
@endphp
<form method="POST" action="{{ $action }}" class="ki-stack" id="proposal-form"
      x-data="proposalCosting(@js($rows), {{ (float) $defaultMargin }}, @js($marginBenchmarks))">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="ki-panel ki-stack-tight">
        <div>
            <h2 class="text-base font-semibold text-gray-900">Client</h2>
            <p class="mt-1 text-sm text-gray-500">Who this proposal is for.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-gray-900">Client name</label>
                <input type="text" name="client_name" required class="ki-input mt-1"
                       value="{{ old('client_name', $proposal->client_name ?? '') }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-900">Company</label>
                <input type="text" name="client_company" class="ki-input mt-1"
                       value="{{ old('client_company', $proposal->client_company ?? '') }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-900">Email</label>
                <input type="email" name="client_email" class="ki-input mt-1"
                       value="{{ old('client_email', $proposal->client_email ?? '') }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-900">Default margin (%)</label>
                <input type="number" step="0.1" min="0" max="90" name="default_margin_percent" class="ki-input mt-1"
                       x-model.number="defaultMargin"
                       @change="applyDefaultMargin()"
                       value="{{ old('default_margin_percent', $defaultMargin) }}">
                <p class="mt-1 text-xs text-gray-500">
                    Sell = cost ÷ (1 − margin%). Benchmarks:
                    low <span x-text="benchmarks.low"></span>% ·
                    typical <span x-text="benchmarks.typical"></span>% ·
                    high <span x-text="benchmarks.high"></span>%.
                </p>
            </div>
        </div>
    </div>

    <div class="ki-panel ki-stack-tight">
        <div class="ki-toolbar">
            <div class="ki-toolbar-start">
                <div>
                    <h2 class="text-base font-semibold text-gray-900">Packages &amp; services</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Expand a package to drop or keep individual services. Costs roll up from what you include.
                    </p>
                </div>
            </div>
            <div class="ki-toolbar-end text-sm text-gray-600">
                <span>One-off total: <strong x-text="formatMoney(totalOneOff)"></strong></span>
                <span class="mx-2">·</span>
                <span>Monthly total: <strong x-text="formatMoney(totalMonthly)"></strong></span>
            </div>
        </div>

        <template x-for="(row, index) in rows" :key="row.service_package_id || row.package_name || index">
            <div class="rounded-xl border border-gray-200 p-4 ki-stack-tight"
                 :class="row.included && selectedCount(row) > 0 ? 'bg-white' : 'bg-gray-50 opacity-70'">
                <input type="hidden" :name="`lines[${index}][service_package_id]`" :value="row.service_package_id || ''">
                <input type="hidden" :name="`lines[${index}][package_name]`" :value="row.package_name">
                <input type="hidden" :name="`lines[${index}][description]`" :value="row.description || ''">
                <input type="hidden" :name="`lines[${index}][pricing_model]`" :value="row.pricing_model">
                <input type="hidden" :name="`lines[${index}][features]`" :value="selectedNames(row).join('\n')">
                <input type="hidden" :name="`lines[${index}][selected_service_keys]`" :value="JSON.stringify(selectedKeys(row))">
                <input type="hidden" :name="`lines[${index}][cost_one_off]`" :value="rolledCostOneOff(row)">
                <input type="hidden" :name="`lines[${index}][cost_monthly]`" :value="rolledCostMonthly(row)">

                <div class="ki-toolbar">
                    <div class="ki-toolbar-start min-w-0">
                        <label class="inline-flex items-center gap-2 text-sm font-semibold text-gray-900">
                            <input type="checkbox" :name="`lines[${index}][included]`" value="1"
                                   x-model="row.included"
                                   @change="onPackageToggle(row)"
                                   class="rounded border-gray-300 text-kb-600 focus:ring-kb-500">
                            <span x-text="row.package_name"></span>
                        </label>
                        <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-medium text-gray-600"
                              x-text="pricingLabel(row.pricing_model)"></span>
                        <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium"
                              :class="marginBadgeClass(row.margin_percent)"
                              x-text="marginBandLabel(row.margin_percent)"></span>
                        <span class="text-xs text-gray-500"
                              x-text="selectedCount(row) + ' of ' + (row.services || []).length + ' services'"></span>
                    </div>
                    <div class="ki-toolbar-end">
                        <button type="button"
                                class="text-xs font-semibold text-kb-700 hover:text-kb-900"
                                @click="row.expanded = !row.expanded"
                                x-text="row.expanded ? 'Hide services' : 'Edit services'"></button>
                    </div>
                </div>

                <p class="text-sm text-gray-600" x-text="row.description" x-show="row.description"></p>
                <p class="text-xs text-gray-500" x-show="row.cost_notes" x-text="row.cost_notes"></p>

                <div class="rounded-lg border border-gray-100 bg-gray-50 p-3 ki-stack-tight" x-show="row.expanded" x-cloak>
                    <div class="ki-toolbar">
                        <div class="ki-toolbar-start">
                            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Individual services</p>
                        </div>
                        <div class="ki-toolbar-end ki-table-actions">
                            <button type="button" class="text-xs font-medium text-gray-600 hover:text-gray-900" @click="setAllServices(row, true)">Select all</button>
                            <button type="button" class="text-xs font-medium text-gray-600 hover:text-gray-900" @click="setAllServices(row, false)">Clear</button>
                        </div>
                    </div>
                    <template x-for="(svc, si) in row.services" :key="svc.key">
                        <label class="flex items-start gap-3 rounded-md bg-white border border-gray-200 px-3 py-2">
                            <input type="checkbox" class="mt-1 rounded border-gray-300 text-kb-600 focus:ring-kb-500"
                                   x-model="svc.included"
                                   @change="syncPackageIncluded(row)">
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm font-medium text-gray-900" x-text="svc.name"></span>
                                <span class="mt-1 flex flex-wrap gap-3 text-xs text-gray-500">
                                    <span x-show="Number(svc.cost_one_off) > 0">
                                        Cost one-off: <strong class="text-gray-700" x-text="formatMoney(svc.cost_one_off)"></strong>
                                    </span>
                                    <span x-show="Number(svc.cost_monthly) > 0">
                                        Cost monthly: <strong class="text-gray-700" x-text="formatMoney(svc.cost_monthly)"></strong>
                                    </span>
                                    <span x-show="Number(svc.cost_one_off) > 0">
                                        Sell: <strong class="text-gray-700" x-text="formatMoney(sellFromCost(svc.cost_one_off, row.margin_percent))"></strong>
                                    </span>
                                    <span x-show="Number(svc.cost_monthly) > 0">
                                        Sell/mo: <strong class="text-gray-700" x-text="formatMoney(sellFromCost(svc.cost_monthly, row.margin_percent))"></strong>
                                    </span>
                                </span>
                            </span>
                        </label>
                    </template>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div x-show="row.pricing_model === 'one_off' || row.pricing_model === 'hybrid'">
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Rolled cost · one-off</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900" x-text="formatMoney(rolledCostOneOff(row))"></p>
                    </div>
                    <div x-show="row.pricing_model === 'monthly' || row.pricing_model === 'hybrid'">
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Rolled cost · monthly</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900" x-text="formatMoney(rolledCostMonthly(row))"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Margin (%)</label>
                        <input type="number" step="0.1" min="0" max="90" class="ki-input mt-1"
                               :name="`lines[${index}][margin_percent]`"
                               x-model.number="row.margin_percent">
                    </div>
                    <div class="rounded-lg bg-kb-50 border border-kb-100 p-3">
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Client price</p>
                        <p class="mt-1 text-sm text-gray-900" x-show="row.pricing_model === 'one_off' || row.pricing_model === 'hybrid'">
                            One-off: <strong x-text="formatMoney(sellOneOff(row))"></strong>
                        </p>
                        <p class="mt-1 text-sm text-gray-900" x-show="row.pricing_model === 'monthly' || row.pricing_model === 'hybrid'">
                            Monthly: <strong x-text="formatMoney(sellMonthly(row))"></strong>
                        </p>
                    </div>
                </div>

                <div class="rounded-lg border border-gray-100 bg-gray-50 p-3 text-xs text-gray-600">
                    <p class="font-medium text-gray-700">Price sanity band (rolled cost)</p>
                    <template x-if="row.pricing_model === 'one_off' || row.pricing_model === 'hybrid'">
                        <p class="mt-1">
                            One-off —
                            low <span x-text="formatMoney(sellFromCost(rolledCostOneOff(row), benchmarks.low))"></span>
                            · typical <span x-text="formatMoney(sellFromCost(rolledCostOneOff(row), benchmarks.typical))"></span>
                            · high <span x-text="formatMoney(sellFromCost(rolledCostOneOff(row), benchmarks.high))"></span>
                        </p>
                    </template>
                    <template x-if="row.pricing_model === 'monthly' || row.pricing_model === 'hybrid'">
                        <p class="mt-1">
                            Monthly —
                            low <span x-text="formatMoney(sellFromCost(rolledCostMonthly(row), benchmarks.low))"></span>
                            · typical <span x-text="formatMoney(sellFromCost(rolledCostMonthly(row), benchmarks.typical))"></span>
                            · high <span x-text="formatMoney(sellFromCost(rolledCostMonthly(row), benchmarks.high))"></span>
                        </p>
                    </template>
                </div>
            </div>
        </template>
    </div>

    <details class="ki-panel !p-0 overflow-hidden">
        <summary class="cursor-pointer px-6 py-4 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            Intro, terms &amp; next steps
        </summary>
        <div class="border-t border-gray-100 p-6 ki-stack-tight">
            <div>
                <label class="block text-sm font-medium text-gray-900">Intro</label>
                <textarea name="intro" rows="5" class="ki-textarea mt-1">{{ old('intro', $intro) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-900">Terms</label>
                <textarea name="terms" rows="4" class="ki-textarea mt-1">{{ old('terms', $terms) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-900">Next steps</label>
                <textarea name="next_steps" rows="4" class="ki-textarea mt-1">{{ old('next_steps', $nextSteps) }}</textarea>
            </div>
        </div>
    </details>

    <div class="ki-toolbar">
        <div class="ki-toolbar-start"></div>
        <div class="ki-toolbar-end">
            <a href="{{ route('dashboard.services.viewservice.slug', $service->slug) }}"
               class="inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">Cancel</a>
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold text-white bg-kb-100 hover:bg-kb-600">
                {{ $isEdit ? 'Save proposal' : 'Generate proposal' }}
            </button>
        </div>
    </div>
</form>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('proposalCosting', (initialRows, defaultMargin, benchmarks) => ({
        rows: (initialRows || []).map(r => ({
            ...r,
            included: r.included !== false,
            expanded: false,
            margin_percent: Number(r.margin_percent ?? defaultMargin),
            cost_notes: r.cost_notes || '',
            services: (r.services || []).map(s => ({
                key: s.key,
                name: s.name,
                cost_one_off: Number(s.cost_one_off || 0),
                cost_monthly: Number(s.cost_monthly || 0),
                included: s.included !== false,
            })),
        })),
        defaultMargin: Number(defaultMargin || 30),
        benchmarks: {
            low: Number((benchmarks && benchmarks.low) ?? 20),
            typical: Number((benchmarks && benchmarks.typical) ?? 30),
            high: Number((benchmarks && benchmarks.high) ?? 40),
        },
        selectedCount(row) {
            return (row.services || []).filter(s => s.included).length;
        },
        selectedKeys(row) {
            return (row.services || []).filter(s => s.included).map(s => s.key);
        },
        selectedNames(row) {
            return (row.services || []).filter(s => s.included).map(s => s.name);
        },
        rolledCostOneOff(row) {
            if (row.pricing_model === 'monthly') return 0;
            return (row.services || []).filter(s => s.included)
                .reduce((sum, s) => sum + Number(s.cost_one_off || 0), 0);
        },
        rolledCostMonthly(row) {
            if (row.pricing_model === 'one_off') return 0;
            return (row.services || []).filter(s => s.included)
                .reduce((sum, s) => sum + Number(s.cost_monthly || 0), 0);
        },
        setAllServices(row, on) {
            (row.services || []).forEach(s => { s.included = !!on; });
            this.syncPackageIncluded(row);
        },
        onPackageToggle(row) {
            if (row.included) {
                if (this.selectedCount(row) === 0) {
                    this.setAllServices(row, true);
                }
            }
        },
        syncPackageIncluded(row) {
            if (this.selectedCount(row) === 0) {
                row.included = false;
            } else if (!row.included) {
                row.included = true;
            }
        },
        sellFromCost(cost, margin) {
            cost = Number(cost || 0);
            margin = Math.min(95, Math.max(0, Number(margin || 0)));
            if (cost <= 0) return 0;
            return Math.round((cost / Math.max(0.05, 1 - margin / 100)) * 100) / 100;
        },
        sellOneOff(row) {
            if (!row.included) return 0;
            return this.sellFromCost(this.rolledCostOneOff(row), row.margin_percent);
        },
        sellMonthly(row) {
            if (!row.included) return 0;
            return this.sellFromCost(this.rolledCostMonthly(row), row.margin_percent);
        },
        get totalOneOff() {
            return this.rows.filter(r => r.included).reduce((s, r) => s + this.sellOneOff(r), 0);
        },
        get totalMonthly() {
            return this.rows.filter(r => r.included).reduce((s, r) => s + this.sellMonthly(r), 0);
        },
        applyDefaultMargin() {
            this.rows.forEach(r => { r.margin_percent = this.defaultMargin; });
        },
        pricingLabel(model) {
            if (model === 'monthly') return 'Monthly retainer';
            if (model === 'hybrid') return 'Hybrid';
            return 'One-off project';
        },
        marginBandLabel(margin) {
            const b = this.benchmarks;
            margin = Number(margin || 0);
            if (margin < b.low) return 'Below low';
            if (margin < (b.low + b.typical) / 2) return 'Low';
            if (margin <= (b.typical + b.high) / 2) return 'Typical';
            if (margin <= b.high + 5) return 'High';
            return 'Aggressive';
        },
        marginBadgeClass(margin) {
            const label = this.marginBandLabel(margin);
            if (label === 'Below low') return 'border-red-200 bg-red-50 text-red-700';
            if (label === 'Low') return 'border-amber-200 bg-amber-50 text-amber-800';
            if (label === 'Typical') return 'border-emerald-200 bg-emerald-50 text-emerald-800';
            if (label === 'High') return 'border-sky-200 bg-sky-50 text-sky-800';
            return 'border-violet-200 bg-violet-50 text-violet-800';
        },
        formatMoney(n) {
            return 'R ' + Number(n || 0).toLocaleString('en-ZA', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
    }));
});
</script>
