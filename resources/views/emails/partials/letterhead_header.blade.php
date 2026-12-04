@php
    $company = \App\Support\Letterhead::company();
    $heading = $emailHeading ?? null;
    $subtitle = $emailSubtitle ?? null;
@endphp
<tr>
    <td style="background-color:#ffffff;padding:22px 32px 8px 32px;font-family:{{ \App\Support\Letterhead::fontStack('email') }};">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
            <tr>
                <td valign="middle" width="46%" style="padding:0;">
                    <img src="{{ $company['logo_url'] }}" alt="{{ $company['name'] }}" width="158" style="display:block;width:158px;max-width:158px;height:auto;border:0;">
                </td>
                <td valign="middle" align="right" style="padding:0;text-align:right;color:#111111;font-size:12px;line-height:1.35;">
                    <p style="margin:0;font-size:15px;font-weight:700;">{{ $company['name'] }}</p>
                    @foreach($company['header_address'] as $line)
                        <p style="margin:0;">{{ $line }}</p>
                    @endforeach
                    <p style="margin:2px 0 0 0;"><strong>VAT:</strong> {{ $company['vat'] }}</p>
                </td>
            </tr>
        </table>
        <div style="height:8px;line-height:8px;font-size:0;background-color:{{ $company['header_green'] }};margin-top:12px;">&nbsp;</div>
        @if($heading)
            <h1 style="margin:16px 0 0 0;color:#1a1a1a;font-size:22px;font-weight:700;letter-spacing:0.01em;font-family:{{ \App\Support\Letterhead::fontStack('h1', 'email') }};">{{ $heading }}</h1>
        @elseif(\Illuminate\Support\Facades\View::hasSection('title'))
            <h1 style="margin:16px 0 0 0;color:#1a1a1a;font-size:22px;font-weight:700;letter-spacing:0.01em;font-family:{{ \App\Support\Letterhead::fontStack('h1', 'email') }};">@yield('title')</h1>
        @endif
        @if($subtitle)
            <p style="margin:6px 0 0 0;color:#4a5568;font-size:14px;">{{ $subtitle }}</p>
        @elseif(\Illuminate\Support\Facades\View::hasSection('subtitle'))
            <p style="margin:6px 0 0 0;color:#4a5568;font-size:14px;">@yield('subtitle')</p>
        @endif
    </td>
</tr>
