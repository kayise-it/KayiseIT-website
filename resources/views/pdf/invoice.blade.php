@extends('documents.letterhead')

@section('title', 'Invoice '.$invoice->invoice_no)

@section('content')
    @php
        $issued = $invoice->created_at;
        $issuedLabel = $issued instanceof \DateTimeInterface
            ? $issued->timezone(config('app.timezone'))->format('j F Y')
            : $issued;
    @endphp
    <table style="width:100%; border-collapse:collapse; margin-bottom:2pt;">
        <tr>
            <td style="border:0; padding:0; vertical-align:bottom;"><p class="doc-title">INVOICE</p></td>
            <td style="border:0; padding:0; vertical-align:bottom; text-align:right; font-size:11pt;">
                <p style="margin:0;"><strong>{{ $invoice->invoice_no }}</strong></p>
                <p style="margin:2pt 0 0;">{{ $issuedLabel }}</p>
            </td>
        </tr>
    </table>
    <table class="lines">
        <thead>
            <tr>
                <th>Description</th>
                <th class="amt">Unit price</th>
                <th class="amt">Qty</th>
                <th class="amt">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td class="amt">{{ $item->price }}</td>
                    <td class="amt">{{ $item->qty }}</td>
                    <td class="amt">{{ $item->sub_total }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="grand">
                <td colspan="3" class="amt">Total</td>
                <td class="amt">{{ $invoice->total_price }}</td>
            </tr>
        </tfoot>
    </table>
@endsection
