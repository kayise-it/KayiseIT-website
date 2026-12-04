<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title', config('company.name'))</title>
    <style>
        {!! \App\Support\Letterhead::fontFaceCss(true) !!}
        {!! \App\Support\Letterhead::documentRules() !!}
        @page { size: A4 portrait; margin: 108pt 72pt 118pt 72pt; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "{{ \App\Support\Letterhead::documentFamily() }}", sans-serif;
            font-size: 12pt;
            color: #1a1a1a;
            line-height: 1.16;
        }
        main { padding-top: 6pt; }
        p { margin: 0 0 8pt; }
        h1 { font-size: 16pt; font-weight: bold; letter-spacing: 0.06em; margin: 0 0 4pt; line-height: 1.15; }
        h2 { font-size: 12pt; font-weight: bold; letter-spacing: 0.04em; margin: 14pt 0 4pt; line-height: 1.2; }
        h3 { font-size: 12pt; font-weight: bold; margin: 12pt 0 4pt; line-height: 1.2; }
        .lh-header {
            position: fixed;
            top: -90pt;
            left: 0;
            right: 0;
            height: 76pt;
        }
        .lh-brand { width: 100%; border-collapse: collapse; }
        .lh-brand td { border: 0; padding: 0; vertical-align: middle; }
        .lh-logo { width: 42%; }
        .lh-logo img { height: 40pt; width: auto; }
        .lh-co {
            text-align: right;
            font-family: "{{ \App\Support\Letterhead::documentFamily() }}", sans-serif;
            font-size: 9pt;
            line-height: 1.25;
            color: #111111;
        }
        .lh-co .name { font-size: 12pt; font-weight: bold; margin: 0 0 1pt 0; letter-spacing: 0.02em; }
        .lh-co p { margin: 0; }
        .lh-rule { height: 8pt; background: {{ config('company.header_green') }}; margin-top: 5pt; }
        .lh-running {
            margin-top: 3pt;
            text-align: right;
            font-family: "{{ \App\Support\Letterhead::documentFamily() }}", sans-serif;
            font-size: 8pt;
            color: #374151;
        }
        .lh-watermark {
            position: fixed;
            top: 150pt;
            left: 55pt;
            width: 430pt;
        }
        .lh-watermark img { width: 430pt; height: auto; }
        .lh-footer {
            position: fixed;
            bottom: -100pt;
            left: 0;
            right: 0;
            height: 88pt;
            font-family: "{{ \App\Support\Letterhead::documentFamily() }}", sans-serif;
            font-size: 9pt;
            line-height: 1.3;
            color: #111111;
        }
        .lh-footer table { width: 100%; border-collapse: collapse; border-top: 2.5pt solid {{ config('company.brand_green') }}; }
        .lh-footer td { border: 0; vertical-align: top; padding: 4pt 8pt 0 0; }
        .lh-footer td.right { padding-right: 0; }
        .lh-footer td.extra { text-align: right; font-size: 8.5pt; color: #333333; padding: 3pt 0 0 0; }
        .lh-footer a { color: #111111; text-decoration: none; }
        .doc-kicker { font-size: 8.5pt; letter-spacing: 0.08em; text-transform: uppercase; color: #374151; font-weight: bold; margin: 0 0 3pt; }
        .doc-title { font-size: 16pt; font-weight: bold; letter-spacing: 0.08em; margin: 0; line-height: 1.15; }
        table.lines { width: 100%; border-collapse: collapse; font-size: 10pt; margin-top: 12pt; }
        table.lines th, table.lines td { padding: 3.5pt 6pt; text-align: left; vertical-align: top; border: 0; border-bottom: 0.6pt solid #e6e8e6; }
        table.lines tr, table.lines tfoot { page-break-inside: avoid; }
        table.lines th { background: #f4f7f5; font-size: 8pt; letter-spacing: 0.06em; text-transform: uppercase; color: #1f2933; border-bottom: 1.75pt solid {{ config('company.header_green') }}; font-weight: bold; }
        table.lines tfoot td { font-weight: bold; border-bottom: 0; padding-top: 4pt; }
        table.lines tr.grand td { border-top: 1pt solid #1a1a1a; font-size: 11pt; }
        .amt { text-align: right; white-space: nowrap; }
        .panel { margin-top: 14pt; padding: 8pt 10pt; background: #f7faf7; border-left: 3pt solid {{ config('company.header_green') }}; }
        .panel h2 { margin: 0 0 4pt; font-size: 10pt; letter-spacing: 0.06em; text-transform: uppercase; }
        .panel p { margin: 0 0 2pt; font-size: 10.5pt; }
        @stack('styles')
    </style>
</head>
<body>
    @php
        $company = \App\Support\Letterhead::company();
        $running = trim($__env->yieldContent('running_header'));
        if ($running === '' && filled($runningHeader ?? null)) {
            $running = e($runningHeader);
        }
        $footerExtra = trim($__env->yieldContent('footer_extra'));
    @endphp

    <div class="lh-watermark">
        <img src="{{ \App\Support\Letterhead::dataUri('watermark') }}" alt="">
    </div>

    <div class="lh-header">
        <table class="lh-brand">
            <tr>
                <td class="lh-logo">
                    <img src="{{ \App\Support\Letterhead::dataUri('logo') }}" alt="{{ $company['name'] }}">
                </td>
                <td class="lh-co">
                    <p class="name">{{ $company['name'] }}</p>
                    @foreach($company['header_address'] as $line)
                        <p>{{ $line }}</p>
                    @endforeach
                    <p><strong>VAT:</strong> {{ $company['vat'] }}</p>
                </td>
            </tr>
        </table>
        <div class="lh-rule"></div>
        @if($running !== '')
            <div class="lh-running">{!! $running !!}</div>
        @endif
    </div>

    <div class="lh-footer">
        <table>
            <tr>
                <td style="width:62%">
                    @foreach(\App\Support\Letterhead::footerLines() as $row)
                        <div>{!! $row['left_html'] !!}</div>
                    @endforeach
                </td>
                <td class="right" style="width:38%">
                    @foreach(\App\Support\Letterhead::footerLines() as $row)
                        <div>{!! $row['right_html'] !!}</div>
                    @endforeach
                </td>
            </tr>
            @if($footerExtra !== '')
                <tr>
                    <td class="extra" colspan="2">{!! $footerExtra !!}</td>
                </tr>
            @endif
        </table>
    </div>

    <main>
        @yield('content')
    </main>
</body>
</html>
