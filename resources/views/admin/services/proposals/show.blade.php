@extends('admin.dashboard.layout')

@section('page-title')
{!! $proposal->reference !!}
@endsection

@section('content')
@php
    $included = $proposal->includedLines();
    $money = fn ($n) => 'R '.number_format((float) $n, 2);
@endphp
<div class="ki-page">
    <div class="ki-toolbar ki-panel">
        <div class="ki-toolbar-start min-w-0">
            <a href="{{ route('dashboard.services.viewservice.slug', $proposal->service->slug) }}" class="ki-icon-btn" aria-label="Back to service">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="min-w-0">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Proposal</p>
                <h1 class="text-lg font-semibold text-gray-900 truncate">{{ $proposal->reference }}</h1>
                <p class="text-sm text-gray-500">{{ $proposal->client_name }}@if($proposal->client_company) · {{ $proposal->client_company }}@endif</p>
            </div>
        </div>
        <div class="ki-toolbar-end">
            <a href="{{ route('dashboard.services.proposals.edit', $proposal) }}"
               class="inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">Edit</a>
            <a href="{{ route('dashboard.services.proposals.pdf', $proposal) }}"
               class="inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold text-white bg-kb-100 hover:bg-kb-600">Download PDF</a>
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">Print</button>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
    @endif

    <article id="proposal-doc" class="ki-panel ki-stack max-w-4xl mx-auto print:shadow-none print:border-0">
        <header class="ki-toolbar border-b border-gray-200 pb-6">
            <div class="ki-toolbar-start">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Prepared for</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $proposal->client_name }}</p>
                    @if($proposal->client_company)<p class="text-sm text-gray-600">{{ $proposal->client_company }}</p>@endif
                    @if($proposal->client_email)<p class="text-sm text-gray-600">{{ $proposal->client_email }}</p>@endif
                </div>
            </div>
            <div class="ki-toolbar-end text-right text-sm text-gray-600">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Proposal</p>
                <p class="font-semibold text-gray-900">{{ $proposal->reference }}</p>
                <p>{{ $proposal->created_at->timezone(config('app.timezone'))->format('j F Y') }}</p>
                <p>{{ $proposal->service->name }}</p>
            </div>
        </header>

        <section>
            <h2 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-2">Offer</h2>
            <div class="prose prose-sm max-w-none text-gray-800 whitespace-pre-line">{{ $proposal->intro }}</div>
        </section>

        <section class="ki-stack-tight">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-gray-500">Package breakdown</h2>
            @foreach($included as $line)
                <div class="rounded-xl border border-gray-200 p-4">
                    <div class="ki-toolbar">
                        <div class="ki-toolbar-start">
                            <h3 class="font-semibold text-gray-900">{{ $line->package_name }}</h3>
                            <span class="text-xs text-gray-500">{{ $line->pricingModelLabel() }}</span>
                        </div>
                    </div>
                    @if($line->description)
                        <p class="mt-2 text-sm text-gray-600">{{ $line->description }}</p>
                    @endif
                    @php
                        $serviceItems = $line->selected_services ?: collect($line->features ?? [])->map(fn ($f) => ['name' => $f])->all();
                    @endphp
                    @if(!empty($serviceItems))
                        <ul class="mt-3 text-sm text-gray-700 list-disc list-inside">
                            @foreach($serviceItems as $item)
                                <li>
                                    {{ is_array($item) ? ($item['name'] ?? '') : $item }}
                                    @if(is_array($item) && ((float) ($item['cost_one_off'] ?? 0) > 0 || (float) ($item['cost_monthly'] ?? 0) > 0))
                                        <span class="text-gray-500">
                                            @if((float) ($item['cost_one_off'] ?? 0) > 0)
                                                · one-off {{ $money(\App\Support\KayiseOffers::sellFromCost((float) $item['cost_one_off'], (float) $line->margin_percent)) }}
                                            @endif
                                            @if((float) ($item['cost_monthly'] ?? 0) > 0)
                                                · monthly {{ $money(\App\Support\KayiseOffers::sellFromCost((float) $item['cost_monthly'], (float) $line->margin_percent)) }}
                                            @endif
                                        </span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
        </section>

        <section>
            <h2 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-3">Investment</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-left text-xs uppercase tracking-wider text-gray-500">
                            <th class="py-2 pr-4">Package</th>
                            <th class="py-2 pr-4">Model</th>
                            <th class="py-2 pr-4 text-right">One-off</th>
                            <th class="py-2 text-right">Monthly</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($included as $line)
                            <tr class="border-b border-gray-100">
                                <td class="py-3 pr-4 font-medium text-gray-900">{{ $line->package_name }}</td>
                                <td class="py-3 pr-4 text-gray-600">{{ $line->pricingModelLabel() }}</td>
                                <td class="py-3 pr-4 text-right tabular-nums">{{ (float) $line->sell_one_off > 0 ? $money($line->sell_one_off) : '—' }}</td>
                                <td class="py-3 text-right tabular-nums">{{ (float) $line->sell_monthly > 0 ? $money($line->sell_monthly) : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="font-semibold text-gray-900">
                            <td class="pt-4 pr-4" colspan="2">Totals (excl. VAT)</td>
                            <td class="pt-4 pr-4 text-right tabular-nums">{{ $proposal->totalOneOff() > 0 ? $money($proposal->totalOneOff()) : '—' }}</td>
                            <td class="pt-4 text-right tabular-nums">{{ $proposal->totalMonthly() > 0 ? $money($proposal->totalMonthly()) : '—' }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <p class="mt-3 text-xs text-gray-500">Internal margins are not shown on the client document. Prices exclude VAT unless stated otherwise.</p>
        </section>

        @if($proposal->terms)
            <section>
                <h2 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-2">Terms</h2>
                <div class="text-sm text-gray-700 whitespace-pre-line">{{ $proposal->terms }}</div>
            </section>
        @endif

        @if($proposal->next_steps)
            <section>
                <h2 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-2">Next steps</h2>
                <div class="text-sm text-gray-700 whitespace-pre-line">{{ $proposal->next_steps }}</div>
            </section>
        @endif
    </article>
</div>

<style>
@media print {
    aside, nav, .ki-toolbar-end, [x-data="dashboardData()"] > div:first-child { display: none !important; }
    .ki-page { padding: 0 !important; }
    #proposal-doc { box-shadow: none !important; border: 0 !important; }
}
</style>
@endsection
