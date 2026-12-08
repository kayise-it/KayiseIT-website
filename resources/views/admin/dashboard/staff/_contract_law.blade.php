@php
    $profile = $profile ?? [];
    $floor = $profile['floor'] ?? [];
    $specs = $profile['specs'] ?? [];
    $blockers = $profile['blockers'] ?? [];
@endphp
<div class="px-6 py-4 bg-gray-50 border-b border-gray-100 text-sm">
    <p class="font-semibold text-gray-900">Law on this draft</p>
    <p class="mt-1 text-xs text-gray-500">The floor applies to every employee. The second list follows this person's pay, hours, role and contract type. A draft that sits below the floor cannot be approved.</p>
    <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <p class="text-xs uppercase tracking-wide text-gray-500">Floor, every contract</p>
            <ul class="mt-1 list-disc ml-4 text-gray-700 space-y-1">
                @foreach($floor as $line)
                    <li>{{ $line }}</li>
                @endforeach
            </ul>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wide text-gray-500">This employee</p>
            <ul class="mt-1 list-disc ml-4 text-gray-700 space-y-1">
                @foreach($specs as $line)
                    <li>{{ $line }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @if($blockers)
        <p class="mt-3 text-amber-800">Approve stays closed until you add {{ implode(' and ', $blockers) }}.</p>
    @endif
</div>
