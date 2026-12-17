<style>
    .contract-doc {
        font-family: {!! \App\Support\Letterhead::fontStack() !!};
        color: #1a1a1a;
        font-size: 15px;
        line-height: 1.45;
    }
    .contract-doc h1 {
        text-align: center;
        font-family: inherit;
        font-size: 18px;
        font-weight: 700;
        letter-spacing: 0.08em;
        margin: 0 0 4px;
        line-height: 1.2;
    }
    .contract-doc h2 {
        text-align: center;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.06em;
        margin: 28px 0 2px;
        line-height: 1.25;
    }
    .contract-doc h3 {
        font-family: inherit;
        font-size: 15px;
        font-weight: 700;
        margin: 20px 0 6px;
        letter-spacing: 0;
        line-height: 1.3;
        color: #1a1a1a;
    }
    .contract-doc h3.schedule-title { text-align: center; margin-top: 0; letter-spacing: 0.04em; }
    .contract-doc .contract-header { text-align: center; margin: 8px 0 26px; }
    .contract-doc .contract-header p { margin: 2px 0; }
    .contract-doc .subtitle { font-weight: 700; letter-spacing: 0.04em; font-size: 13px; margin-top: 6px; }
    .contract-doc .ref { font-size: 12px; color: #6b7280; letter-spacing: 0.02em; }
    .contract-doc .between { font-style: italic; margin: 12px 0 !important; color: #374151; }
    .contract-doc .party { font-weight: 700; font-size: 15px; }
    .contract-doc .party-detail { font-size: 13.5px; color: #1f2933; }
    .contract-doc .role { font-size: 13px; color: #4b5563; margin-top: 2px; }
    .contract-doc .para { padding-left: 44px; margin: 0 0 8px; }
    .contract-doc .para:after { content: ""; display: block; clear: both; }
    .contract-doc .para .num { float: left; width: 44px; margin-left: -44px; color: #374151; font-weight: 700; }
    .contract-doc .para .text { margin: 0; }
    .contract-doc .para p { margin: 0; }
    .contract-doc ol.alpha { list-style-type: lower-alpha; margin: 6px 0 0 0; padding-left: 22px; }
    .contract-doc ol.alpha li { margin-bottom: 4px; }
    .contract-doc table.ctable { width: 100%; border-collapse: collapse; margin: 8px 0 14px; font-size: 13px; }
    .contract-doc table.ctable th, .contract-doc table.ctable td { border: 0; border-bottom: 1px solid #e6e8e6; padding: 6px 8px; text-align: left; vertical-align: top; }
    .contract-doc table.ctable th { background: #f4f7f5; font-size: 11px; letter-spacing: 0.05em; text-transform: uppercase; border-bottom: 2px solid {{ config('company.header_green') }}; }
    .contract-doc .clause-custom h3 { color: #1a1a1a; }
    .contract-doc .signatures { margin: 28px 0; padding-top: 8px; break-before: page; page-break-before: always; break-inside: avoid; page-break-inside: avoid; }
    .contract-doc .sig { margin: 12px 0; padding: 12px 14px; border: 1px solid #e6e8e6; border-left: 3px solid {{ config('company.header_green') }}; background: #fafcfb; }
    .contract-doc .sig p { margin: 3px 0; }
    .contract-doc .digital { color: #065f46; }
    .contract-doc .sig-drawing { display: block; width: 240px; height: auto; max-width: 100%; margin: 6px 0; background: #fff; }
    .contract-doc .schedule { page-break-before: always; margin-top: 8px; padding-top: 0; border-top: 0; }
    .cover, .glossary { page-break-after: always; break-after: page; }
    .cover h1, .glossary h1,
    .contract-doc .cover h1, .contract-doc .glossary h1 {
        text-align: left;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin: 0 0 6px;
        line-height: 1.15;
    }
    .cover-kicker {
        margin: 0 0 4px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #3f6212;
    }
    .cover-role { margin: 0; font-size: 14px; font-weight: 700; }
    .cover-ref { margin: 2px 0 16px; font-size: 12px; color: #4b5563; letter-spacing: 0.02em; }
    .cover-parties { width: 100%; border-collapse: collapse; margin: 0 0 14px; }
    .cover-parties td { width: 50%; vertical-align: top; border: 0; border-top: 2px solid {{ config('company.header_green') }}; padding: 8px 16px 0 0; font-size: 13px; line-height: 1.4; }
    .cover-parties td + td { padding-right: 0; padding-left: 16px; }
    .cover-parties p { margin: 0 0 2px; }
    .cover-name { font-weight: 700; font-size: 14px; }
    .cover-facts { width: 100%; border-collapse: collapse; margin: 0 0 12px; }
    .cover-facts td { border: 0; border-bottom: 1px solid #e6e8e6; padding: 5px 8px 5px 0; vertical-align: top; font-size: 13px; }
    .cover-facts td:first-child { width: 34%; color: #4b5563; }
    .cover-note, .glossary-lead { font-size: 13px; color: #1f2933; }
    .glossary-table { width: 100%; border-collapse: collapse; margin: 8px 0 10px; }
    .glossary-table th, .glossary-table td { border: 0; border-bottom: 1px solid #e6e8e6; padding: 5px 8px 5px 0; vertical-align: top; text-align: left; font-size: 13px; }
    .glossary-table th { font-size: 11px; letter-spacing: 0.06em; text-transform: uppercase; background: #f4f7f5; border-bottom: 2px solid {{ config('company.header_green') }}; }
    .glossary-table td:first-child { width: 28%; font-weight: 700; }
    .glossary-note { font-size: 12px; color: #4b5563; }
</style>
