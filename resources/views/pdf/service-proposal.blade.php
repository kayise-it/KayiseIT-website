@extends('documents.letterhead')

@section('title', 'Proposal '.$proposal->reference)

@php
    $included = $proposal->includedLines();
    $money = fn ($n) => 'R '.number_format((float) $n, 2);
    $issued = $proposal->created_at instanceof \DateTimeInterface
        ? $proposal->created_at->timezone(config('app.timezone'))->format('j F Y')
        : $proposal->created_at;
@endphp

@push('styles')
    <style>
        .meta { width: 100%; border-collapse: collapse; font-size: 11pt; margin-bottom: 8pt; }
        .meta td { border: 0; padding: 0; vertical-align: top; }
        .meta p { margin: 0 0 1pt; }
        .pkg { margin: 10pt 0 0; padding: 8pt 10pt; border: 0.6pt solid #e5e7eb; }
        .pkg h3 { margin: 0 0 2pt; font-size: 11pt; }
        .pkg .model { font-size: 8.5pt; color: #4b5563; margin: 0 0 4pt; }
        .pkg ul { margin: 4pt 0 0; padding-left: 14pt; }
        .pkg li { margin: 0 0 1pt; font-size: 10pt; }
        .body-text { font-size: 10.5pt; white-space: pre-wrap; }
    </style>
@endpush

@section('content')
    <table class="meta">
        <tr>
            <td style="width:55%">
                <p class="doc-kicker">Prepared for</p>
                <p><strong>{{ $proposal->client_name }}</strong></p>
                @if($proposal->client_company)<p>{{ $proposal->client_company }}</p>@endif
                @if($proposal->client_email)<p>{{ $proposal->client_email }}</p>@endif
            </td>
            <td style="width:45%; text-align:right;">
                <p class="doc-title">PROPOSAL</p>
                <p style="margin-top:4pt;"><strong>{{ $proposal->reference }}</strong></p>
                <p>{{ $issued }}</p>
                <p>{{ $service->name }}</p>
            </td>
        </tr>
    </table>

    <h2>Offer</h2>
    <div class="body-text">{{ $proposal->intro }}</div>

    <h2>Package breakdown</h2>
    @foreach($included as $line)
        <div class="pkg">
            <h3>{{ $line->package_name }}</h3>
            <p class="model">{{ $line->pricingModelLabel() }}</p>
            @if($line->description)
                <p style="margin:0 0 4pt; font-size:10pt;">{{ $line->description }}</p>
            @endif
            @php
                $serviceItems = $line->selected_services ?: collect($line->features ?? [])->map(fn ($f) => ['name' => $f])->all();
            @endphp
            @if(!empty($serviceItems))
                <ul>
                    @foreach($serviceItems as $item)
                        <li>{{ is_array($item) ? ($item['name'] ?? '') : $item }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endforeach

    <h2>Investment</h2>
    <table class="lines">
        <thead>
            <tr>
                <th>Package</th>
                <th>Model</th>
                <th class="amt">One-off</th>
                <th class="amt">Monthly</th>
            </tr>
        </thead>
        <tbody>
            @foreach($included as $line)
                <tr>
                    <td>{{ $line->package_name }}</td>
                    <td>{{ $line->pricingModelLabel() }}</td>
                    <td class="amt">{{ (float) $line->sell_one_off > 0 ? $money($line->sell_one_off) : '—' }}</td>
                    <td class="amt">{{ (float) $line->sell_monthly > 0 ? $money($line->sell_monthly) : '—' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="grand">
                <td colspan="2" class="amt">Totals (excl. VAT)</td>
                <td class="amt">{{ $proposal->totalOneOff() > 0 ? $money($proposal->totalOneOff()) : '—' }}</td>
                <td class="amt">{{ $proposal->totalMonthly() > 0 ? $money($proposal->totalMonthly()) : '—' }}</td>
            </tr>
        </tfoot>
    </table>

    @if($proposal->terms)
        <div class="panel">
            <h2>Terms</h2>
            <div class="body-text">{{ $proposal->terms }}</div>
        </div>
    @endif

    @if($proposal->next_steps)
        <h2>Next steps</h2>
        <div class="body-text">{{ $proposal->next_steps }}</div>
    @endif

    <p style="margin-top:14pt;">We look forward to working with you.</p>
@endsection
