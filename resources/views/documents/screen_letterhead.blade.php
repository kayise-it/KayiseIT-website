@php $company = \App\Support\Letterhead::company(); @endphp
<style>
    {!! \App\Support\Letterhead::fontFaceCss(false) !!}
    .lh-screen-mark {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
        z-index: 0;
    }
    .lh-screen-mark img { width: min(78%, 420px); height: auto; }
    .lh-screen-head { position: relative; z-index: 1; margin: 0 0 28px; font-family: {!! \App\Support\Letterhead::fontStack() !!}; color: #111; }
    .lh-screen-head table { width: 100%; border-collapse: collapse; }
    .lh-screen-head td { vertical-align: middle; padding: 0; border: 0; }
    .lh-screen-head img { height: 64px; width: auto; }
    .lh-screen-co { text-align: right; font-size: 13px; line-height: 1.3; }
    .lh-screen-co .name { font-size: 18px; font-weight: 700; margin: 0 0 2px; letter-spacing: 0.02em; }
    .lh-screen-co p { margin: 0; font-size: 13px; line-height: 1.3; }
    .lh-screen-rule { height: 8px; background: {{ $company['header_green'] }}; margin-top: 10px; }
</style>
<div class="lh-screen-mark" aria-hidden="true">
    <img src="{{ $company['watermark_url'] }}" alt="">
</div>
<header class="lh-screen-head">
    <table>
        <tr>
            <td style="width:46%">
                <img src="{{ $company['logo_screen_url'] ?? $company['logo_url'] }}" alt="{{ $company['name'] }}">
            </td>
            <td class="lh-screen-co">
                <p class="name">{{ $company['name'] }}</p>
                @foreach($company['header_address'] as $line)
                    <p>{{ $line }}</p>
                @endforeach
                <p><strong>VAT:</strong> {{ $company['vat'] }}</p>
            </td>
        </tr>
    </table>
    <div class="lh-screen-rule"></div>
</header>
