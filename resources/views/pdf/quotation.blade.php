@extends('documents.letterhead')

@section('title', 'Quotation '.$quotation->quotation_no)

@push('styles')
    <style>
        .meta { width: 100%; border-collapse: collapse; font-size: 11pt; margin-bottom: 4pt; }
        .meta td { border: 0; padding: 0; vertical-align: top; }
        .meta p { margin: 0 0 1pt; }
    </style>
@endpush

@section('content')
    @php
        $issued = $quotation->created_at;
        $issuedLabel = $issued instanceof \DateTimeInterface
            ? $issued->timezone(config('app.timezone'))->format('j F Y')
            : $issued;
    @endphp
    <table class="meta">
        <tr>
            <td style="width:55%">
                <p class="doc-kicker">Bill to</p>
                <p><strong>{{ $client->name }}</strong></p>
                <p>{{ $client->email }}</p>
            </td>
            <td style="width:45%; text-align:right;">
                <p class="doc-title">QUOTATION</p>
                <p style="margin-top:4pt;"><strong>{{ $quotation->quotation_no }}</strong></p>
                <p>{{ $issuedLabel }}</p>
            </td>
        </tr>
    </table>

    <table class="lines">
        <thead>
            <tr>
                <th>Item</th>
                <th class="amt">Unit price</th>
                <th class="amt">Qty</th>
                <th class="amt">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td>{{ $item->item }}</td>
                    <td class="amt">{{ $item->price }}</td>
                    <td class="amt">{{ $item->qty }}</td>
                    <td class="amt">{{ $item->sub_total }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="amt">Subtotal</td>
                <td class="amt">{{ $quotation->total_price }}</td>
            </tr>
            <tr>
                <td colspan="3" class="amt">VAT (15%)</td>
                <td class="amt">{{ $quotation->vat }}</td>
            </tr>
            <tr class="grand">
                <td colspan="3" class="amt">Total</td>
                <td class="amt">{{ $quotation->total_vat }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="panel">
        <h2>Banking details</h2>
        <p><strong>Bank:</strong> First National Bank (FNB)</p>
        <p><strong>Account:</strong> 62764618959</p>
        <p><strong>Account holder:</strong> {{ config('company.legal_name') }}</p>
        <p><strong>Branch:</strong> 250655</p>
        <p><strong>Reference:</strong> Name &amp; Surname/Company Name</p>
    </div>

    <p style="margin-top:14pt;">Thank you for your business.</p>
@endsection
