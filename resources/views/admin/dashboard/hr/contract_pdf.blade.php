@extends('documents.letterhead')

@section('title', $contract->reference)

@push('styles')
    @include('admin.dashboard.hr._contract_styles')
    <style>
        .cover h1, .glossary h1 { font-size: 18pt; }
        .cover-kicker { font-size: 8pt; }
        .cover-role { font-size: 11pt; }
        .cover-ref, .cover-note, .glossary-lead, .cover-parties td, .cover-facts td, .glossary-table td { font-size: 10.5pt; }
        .glossary-table th, .cover-facts td:first-child { font-size: 8pt; }
        .glossary-note { font-size: 9.5pt; }
        .contract-doc { font-size: 12pt; line-height: 1.16; }
        .contract-doc h1 { font-size: 16pt; }
        .contract-doc h2 { font-size: 12pt; margin: 16pt 0 2pt; }
        .contract-doc h3 { font-size: 12pt; margin: 12pt 0 4pt; }
        .contract-doc .subtitle { font-size: 10.5pt; }
        .contract-doc .party, .contract-doc .party-detail, .contract-doc .role { font-size: 12pt; }
        .contract-doc .para { padding-left: 36pt; margin: 0 0 8pt; }
        .contract-doc .para .num { width: 36pt; margin-left: -36pt; }
        .contract-doc table.ctable { font-size: 10pt; }
        .contract-doc table.ctable th { font-size: 8pt; }
        .record { margin: 0 0 14pt; font-size: 8.5pt; line-height: 1.3; border-collapse: collapse; width: 100%; }
        .record td { border: 0.6pt solid #e6e8e6; padding: 4pt 6pt; vertical-align: top; width: 33%; }
        .record td.head { background: #f4f7f5; font-weight: bold; border-bottom: 1.75pt solid {{ config('company.header_green') }}; font-size: 9pt; }
        .record .k { color: #6b7280; font-size: 7.5pt; text-transform: uppercase; letter-spacing: .04em; }
        .record .by { color: #6b7280; font-size: 7.5pt; }
        .record .ok { color: #065f46; font-weight: bold; }
    </style>
@endpush

@section('footer_extra')
    @if($contract->isFullySigned())
        Accepted electronically {{ $contract->responded_at->timezone(config('app.timezone'))->format('j F Y') }} – ref {{ $contract->reference }}
    @else
        DRAFT — not yet signed · Initials: Company ________ Employee ________
    @endif
@endsection

@section('content')
    @include('documents.contract_front', ['showRecord' => true])
    <div class="contract-doc">{!! \App\Support\ContractGlossary::displayHtml($html) !!}</div>
@endsection
