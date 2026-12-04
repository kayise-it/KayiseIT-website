@php
    $company = \App\Support\Letterhead::company();
    $note = $footerNote ?? "This is an automated message from KAYISE IT. Please don't reply to it directly.";
@endphp
<tr>
    <td style="background-color:#ffffff;padding:14px 32px 22px 32px;border-top:3px solid {{ $company['brand_green'] }};font-family:{{ \App\Support\Letterhead::fontStack('email') }};">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
            @foreach(\App\Support\Letterhead::footerLines() as $row)
                <tr>
                    <td valign="top" style="padding:1px 12px 1px 0;color:#111111;font-size:11px;line-height:1.45;">{!! $row['left_html'] !!}</td>
                    <td valign="top" align="right" style="padding:1px 0;color:#111111;font-size:11px;line-height:1.45;text-align:right;white-space:nowrap;">{!! $row['right_html'] !!}</td>
                </tr>
            @endforeach
        </table>
        @if($note !== '')
            <p style="margin:10px 0 0 0;color:#718096;font-size:11px;line-height:1.5;">{{ $note }}</p>
        @endif
    </td>
</tr>
