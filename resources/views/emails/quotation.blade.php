<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Quotation</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f5;font-family:{{ \App\Support\Letterhead::fontStack('email') }};">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f5;padding:24px 12px;border-collapse:collapse;">
<tr><td align="center" style="border:0;padding:0;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;background:#ffffff;border-collapse:collapse;">
    @include('emails.partials.letterhead_header', ['emailHeading' => 'Quotation '.$quotation->quotation_no])
    <tr>
        <td style="padding:8px 32px 24px 32px;border:0;font-size:14px;color:#1a1a1a;line-height:1.5;">
            <p style="margin:0 0 8px 0;font-size:16px;font-weight:700;">Thank you for your quotation request{{ auth()->user() ? ', '.auth()->user()->name : '' }}.</p>
            <p style="margin:0 0 4px 0;">Please find your quotation below. For more services, <a href="https://kayiseit.com/services">visit our website</a>.</p>
            <p style="margin:12px 0;text-align:right;">
                <strong>Date:</strong> {{ $quotation->created_at }}<br>
                @if(auth()->user())
                    <strong>Account holder:</strong> {{ auth()->user()->name }}<br>
                    <strong>Email:</strong> {{ auth()->user()->email }}
                @endif
            </p>
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="padding:6px;border:1px solid #cccccc;background:#f3f4f6;text-align:left;">Description</th>
                        <th style="padding:6px;border:1px solid #cccccc;background:#f3f4f6;text-align:left;">Unit Price</th>
                        <th style="padding:6px;border:1px solid #cccccc;background:#f3f4f6;text-align:left;">Quantity</th>
                        <th style="padding:6px;border:1px solid #cccccc;background:#f3f4f6;text-align:left;">Total Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td style="padding:6px;border:1px solid #cccccc;">{{ $item->name }}</td>
                        <td style="padding:6px;border:1px solid #cccccc;">{{ $item->price }}</td>
                        <td style="padding:6px;border:1px solid #cccccc;">{{ $item->qty }}</td>
                        <td style="padding:6px;border:1px solid #cccccc;">{{ $item->sub_total }}</td>
                    </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" style="padding:6px;border:1px solid #cccccc;text-align:right;">Subtotal</td>
                        <td style="padding:6px;border:1px solid #cccccc;">{{ $total_price }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="padding:6px;border:1px solid #cccccc;text-align:right;">VAT (15%)</td>
                        <td style="padding:6px;border:1px solid #cccccc;">{{ $vat_total }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="padding:6px;border:1px solid #cccccc;text-align:right;"><strong>Total</strong></td>
                        <td style="padding:6px;border:1px solid #cccccc;"><strong>{{ $quotation->total_price }}</strong></td>
                    </tr>
                </tbody>
            </table>
            <p style="margin:16px 0 8px 0;font-weight:700;text-align:center;">A 50% deposit is required in order to begin the project. The remaining 50% is payable when the project is done. This quotation is valid for 30 days from the date generated.</p>
            <h2 style="font-size:16px;margin:16px 0 6px 0;">Banking Details</h2>
            <p style="margin:0;"><strong>Bank Name:</strong> First National Bank (FNB)</p>
            <p style="margin:0;"><strong>Acc Number:</strong> 62764618959</p>
            <p style="margin:0;"><strong>Acc Holder:</strong> {{ config('company.legal_name') }}</p>
            <p style="margin:0;"><strong>Branch:</strong> 250655</p>
            <p style="margin:0;"><strong>Reference:</strong> {{ auth()->user() ? auth()->user()->name.' - '.auth()->user()->email : 'Name and surname or company name' }}</p>
            <p style="margin:14px 0 0 0;">Thank you for your business.</p>
        </td>
    </tr>
    @include('emails.partials.letterhead_footer', ['footerNote' => ''])
</table>
</td></tr>
</table>
</body>
</html>
