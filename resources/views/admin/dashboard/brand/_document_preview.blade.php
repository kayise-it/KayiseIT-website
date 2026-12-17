@php
    $company = \App\Support\Letterhead::company();
    $kind = match (true) {
        ($tile->kicker === 'Word template' || $tile->title === 'Letterhead template') => 'letterhead',
        ($tile->kicker === 'Quotation letterhead' || $tile->title === 'Quotation') => 'quotation',
        ($tile->kicker === 'Invoice letterhead' || $tile->title === 'Invoice') => 'invoice',
        ($tile->kicker === 'Cover page' || $tile->title === 'Cover page') => 'cover',
        default => null,
    };
@endphp
@if($kind)
    <div class="border-b border-gray-100 bg-slate-100 px-4 py-3">
        <div class="relative mx-auto aspect-[210/297] w-full max-w-[11rem] overflow-hidden rounded-sm border border-gray-200 bg-white shadow-sm">
            {{-- Mini page --}}
            <div class="absolute inset-0 opacity-[0.08]" aria-hidden="true">
                <img src="{{ $company['watermark_url'] }}" alt="" class="h-full w-full object-contain p-6">
            </div>
            <div class="relative flex h-full flex-col p-2.5 text-[5px] leading-tight text-gray-800">
                <div class="flex items-start justify-between gap-1">
                    <img src="{{ $company['logo_screen_url'] ?? $company['logo_url'] }}" alt="" class="h-4 w-auto max-w-[45%] object-contain">
                    <div class="min-w-0 flex-1 text-right">
                        <p class="truncate font-bold">{{ $company['name'] ?? 'KAYISE IT' }}</p>
                        <p class="truncate text-gray-500">{{ ($company['header_address'][0] ?? null) ?: 'Nelspruit' }}</p>
                    </div>
                </div>
                <div class="mt-1.5 h-0.5 w-full" style="background: {{ $company['header_green'] ?? '#59BB55' }}"></div>

                @if($kind === 'cover')
                    <p class="mt-3 text-[4.5px] uppercase tracking-wide text-gray-400">Employment agreement</p>
                    <p class="mt-1 text-[7px] font-bold leading-snug">Contract of employment</p>
                    <p class="mt-1 text-gray-500">Cover page · parties · key facts</p>
                    <div class="mt-3 grid grid-cols-2 gap-1 border-t-2 pt-1" style="border-color: {{ $company['header_green'] ?? '#59BB55' }}">
                        <div>
                            <p class="uppercase text-gray-400">Company</p>
                            <p class="font-semibold">{{ $company['legal_name'] ?? $company['name'] ?? 'KAYISE IT' }}</p>
                        </div>
                        <div>
                            <p class="uppercase text-gray-400">Employee</p>
                            <p class="font-semibold">Name</p>
                        </div>
                    </div>
                @elseif($kind === 'quotation')
                    <div class="mt-3 flex items-end justify-between">
                        <div>
                            <p class="uppercase text-gray-400">Bill to</p>
                            <p class="font-semibold">Client name</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[7px] font-bold">QUOTATION</p>
                            <p class="text-gray-500">Q000000</p>
                        </div>
                    </div>
                    <div class="mt-2 space-y-0.5 border-t border-gray-200 pt-1">
                        <div class="flex justify-between gap-1"><span class="h-1 flex-1 rounded bg-gray-100"></span><span class="w-4 rounded bg-gray-100"></span></div>
                        <div class="flex justify-between gap-1"><span class="h-1 flex-1 rounded bg-gray-100"></span><span class="w-4 rounded bg-gray-100"></span></div>
                        <div class="flex justify-between gap-1"><span class="h-1 rounded bg-gray-100" style="width:65%"></span><span class="h-1 w-4 rounded bg-gray-100"></span></div>
                    </div>
                @elseif($kind === 'invoice')
                    <div class="mt-3 flex items-end justify-between">
                        <p class="text-[7px] font-bold">INVOICE</p>
                        <div class="text-right">
                            <p class="font-semibold">INV000000</p>
                            <p class="text-gray-500">Date</p>
                        </div>
                    </div>
                    <div class="mt-2 space-y-0.5 border-t border-gray-200 pt-1">
                        <div class="flex justify-between gap-1"><span class="h-1 flex-1 rounded bg-gray-100"></span><span class="h-1 w-4 rounded bg-gray-100"></span></div>
                        <div class="flex justify-between gap-1"><span class="h-1 flex-1 rounded bg-gray-100"></span><span class="h-1 w-4 rounded bg-gray-100"></span></div>
                        <div class="flex justify-between gap-1"><span class="h-1 rounded bg-gray-100" style="width:50%"></span><span class="h-1 w-4 rounded bg-gray-200"></span></div>
                    </div>
                @else
                    <div class="mt-3 space-y-1">
                        <div class="h-1 rounded bg-gray-100" style="width:80%"></div>
                        <div class="h-1 w-full rounded bg-gray-100"></div>
                        <div class="h-1 rounded bg-gray-100" style="width:75%"></div>
                        <div class="h-1 w-full rounded bg-gray-100"></div>
                        <div class="h-1 rounded bg-gray-100" style="width:65%"></div>
                    </div>
                    <p class="mt-auto pt-3 text-center text-gray-400">A4 letterhead</p>
                @endif

                <div class="mt-auto border-t-2 pt-1" style="border-color: {{ $company['brand_green'] ?? '#00B050' }}">
                    <p class="truncate text-[4.5px] text-gray-500">{{ $company['legal_name'] ?? $company['name'] ?? 'KAYISE IT (Pty) Limited' }}</p>
                </div>
            </div>
        </div>
    </div>
@endif
