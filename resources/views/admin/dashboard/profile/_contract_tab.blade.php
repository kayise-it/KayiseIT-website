@php
    $myContracts = $employee->contracts()->whereNull('archived_at')->get();
    $mySent = $myContracts->firstWhere('status', 'sent');
    $mySigned = $myContracts->first(fn ($c) => $c->isFullySigned());
    $myShown = $mySent ?? $mySigned ?? $myContracts->first(fn ($c) => $c->status !== 'draft');
    $myDraft = $myContracts->firstWhere('status', 'draft');
    $dt = fn ($d) => $d ? $d->timezone(config('app.timezone'))->format('j M Y, H:i') : '—';
@endphp
<div class="ki-panel max-w-3xl">
    <h2 class="text-base font-semibold text-gray-900 m-0">My contract</h2>
    @if($myShown)
        <p class="mt-2 text-sm text-gray-700">{{ $myShown->reference }} · {{ $myShown->job_title_name }}</p>
        <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-xs font-semibold {{ $myShown->statusClasses() }}">{{ $myShown->statusLabel() }}</span>
        <dl class="mt-3 text-sm grid grid-cols-1 gap-1">
            <div class="flex justify-between gap-3"><dt class="text-gray-500">Created date</dt><dd class="text-gray-900">{{ $dt($myShown->created_at) }}</dd></div>
            <div class="flex justify-between gap-3"><dt class="text-gray-500">Approved date</dt><dd class="text-gray-900">{{ $dt($myShown->approved_at) }}</dd></div>
            <div class="flex justify-between gap-3"><dt class="text-gray-500">Signed date</dt><dd class="text-gray-900">{{ $myShown->isFullySigned() ? $dt($myShown->responded_at) : '—' }}</dd></div>
        </dl>
        <div class="mt-3 flex flex-wrap gap-2">
            @if($mySent)
                <a href="{{ route('dashboard.my-contract') }}" class="px-3 py-2 rounded-md text-sm font-medium text-white bg-kb-100 hover:bg-kb-200">Review and sign</a>
                <span class="text-xs text-amber-700 self-center">Respond by {{ $dt($mySent->expires_at) }}</span>
            @elseif($myShown->isFullySigned())
                <a href="{{ route('dashboard.my-contract.pdf', $myShown) }}" class="px-3 py-2 rounded-md text-sm font-medium text-white bg-green-700 hover:bg-green-800">Download signed PDF</a>
                <a href="{{ route('dashboard.my-contract') }}" class="px-3 py-2 rounded-md text-sm border border-gray-300">View</a>
            @endif
        </div>
    @elseif($myDraft)
        <p class="mt-2 text-sm text-gray-700">{{ $myDraft->reference }} · {{ $myDraft->job_title_name }}</p>
        <p class="mt-2 text-sm text-gray-600">Your contract is ready to download. You can sign it online once it has been issued.</p>
        <div class="mt-3 flex flex-wrap gap-2">
            <a href="{{ route('dashboard.contracts.pdf', $myDraft) }}" class="px-3 py-2 rounded-md text-sm font-medium text-white bg-kb-100 hover:bg-kb-200">Download contract</a>
        </div>
    @else
        <p class="mt-2 text-sm text-gray-500">No contract yet.</p>
    @endif
</div>
