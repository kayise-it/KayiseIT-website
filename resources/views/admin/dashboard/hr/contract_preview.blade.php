<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $contract->reference }} – {{ $contract->employee->full_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('admin.dashboard.hr._contract_styles')
    <style>
        @media screen {
            .glossary { border-top: 1px solid #e5e7eb; margin-top: 28px; padding-top: 22px; }
        }
        @media print { .no-print { display: none !important; } body { background: #fff !important; } .sheet { box-shadow: none !important; overflow: visible !important; } }
    </style>
</head>
<body class="bg-gray-100">
    <div class="no-print sticky top-0 z-10 bg-white border-b px-4 py-3 flex flex-wrap items-center justify-between gap-2">
        <div class="text-sm">
            <strong>{{ $contract->reference }}</strong> · {{ $contract->employee->full_name }} · {{ $contract->statusLabel() }}
            @if($contract->isDraft()) <span class="ml-2 text-amber-700">Draft preview. It uses the clause library as it is now.</span>@endif
        </div>
        <div class="flex gap-2">
            <a href="{{ route('dashboard.staff.view', ['id' => $contract->employee_id, 'tab' => 'contract']) }}" class="px-3 py-1.5 text-sm border rounded-md">Back</a>
            <a href="{{ route('dashboard.contracts.pdf', $contract) }}" class="px-3 py-1.5 text-sm border rounded-md">Download PDF</a>
            <button onclick="window.print()" class="px-3 py-1.5 text-sm border rounded-md">Print</button>
        </div>
    </div>
    <main class="sheet relative overflow-hidden max-w-3xl mx-auto my-6 bg-white shadow px-6 sm:px-12 py-10 contract-doc">
        @include('documents.screen_letterhead')
        <div class="relative" style="z-index:1">
            @include('documents.contract_front')
            <div class="contract-doc">{!! \App\Support\ContractGlossary::displayHtml($html) !!}</div>
        </div>
    </main>
</body>
</html>
