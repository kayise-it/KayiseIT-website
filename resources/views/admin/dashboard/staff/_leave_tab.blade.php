@php
    $input = 'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-100 focus:ring-kb-100 sm:text-sm';
    $label = 'block text-sm font-medium text-gray-700';
    $serviceStart = $employee->serviceStartDate();
@endphp

<div class="space-y-6">
    <div>
        <h2 class="text-lg font-semibold text-gray-900">Leave register</h2>
        <p class="text-sm text-gray-600">
            Service start {{ $serviceStart->format('j M Y') }}. Days count working days only, so weekends and South African public holidays are left out.
            When you approve leave, a clearance letter (PDF) is issued and emailed to the staff member.
        </p>
    </div>

    @if($errors->any())
        <div class="rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc ml-5">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- Balances --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        @foreach(['annual', 'sick', 'family_responsibility', 'parental'] as $type)
            @php $b = $leaveBalances[$type] ?? null; @endphp
            @if($b)
                <div class="bg-white rounded-lg shadow p-4">
                    <p class="text-xs uppercase tracking-wide text-gray-500">{{ $b['label'] }}</p>
                    <p class="mt-1 text-2xl font-bold {{ ($b['balance'] ?? 0) < 0 ? 'text-red-600' : 'text-gray-900' }}">
                        {{ $b['balance'] !== null ? rtrim(rtrim(number_format($b['balance'], 2), '0'), '.') : '—' }}
                        <span class="text-sm font-normal text-gray-500">days left</span>
                    </p>
                    <p class="text-xs text-gray-500">
                        {{ rtrim(rtrim(number_format((float) $b['accrued'], 2), '0'), '.') }} available of {{ rtrim(rtrim(number_format((float) $b['entitlement'], 2), '0'), '.') }}
                        · {{ rtrim(rtrim(number_format($b['taken'], 1), '0'), '.') }} taken
                        @if($b['pending'] > 0) · {{ rtrim(rtrim(number_format($b['pending'], 1), '0'), '.') }} pending @endif
                    </p>
                    <p class="text-xs text-gray-400 mt-1">Cycle {{ $b['cycle'] }}</p>
                </div>
            @endif
        @endforeach
    </div>

    {{-- Record leave --}}
    <div x-data="{ open: {{ $errors->any() ? 'true' : 'false' }} }" class="bg-white rounded-lg shadow">
        <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-6 py-4 text-left">
            <span class="font-semibold text-gray-900">Record leave</span>
            <span class="text-sm text-kb-100" x-text="open ? 'Hide' : 'Show'"></span>
        </button>
        <form x-show="open" x-cloak method="POST" action="{{ route('dashboard.staff.leave.store', $employee->id) }}" enctype="multipart/form-data"
              class="px-6 pb-6 pt-4 border-t border-gray-100 grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="{{ $label }}">Leave type</label>
                <select name="leave_type" class="ki-select mt-1" required>
                    @foreach(config('contracts.leave_types') as $key => $cfg)
                        <option value="{{ $key }}" @selected(old('leave_type') === $key)>{{ $cfg['label'] }}{{ $cfg['paid'] ? '' : ' (unpaid)' }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="{{ $label }}">First day</label>
                <input type="date" name="start_date" required value="{{ old('start_date') }}" class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}">Last day</label>
                <input type="date" name="end_date" required value="{{ old('end_date') }}" class="{{ $input }}">
            </div>
            <div class="md:col-span-2">
                <label class="{{ $label }}">Reason / notes</label>
                <input type="text" name="reason" value="{{ old('reason') }}" class="{{ $input }}" maxlength="2000">
            </div>
            <div>
                <label class="{{ $label }}">Supporting document (e.g. medical certificate)</label>
                <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full text-sm text-gray-500">
            </div>
            <div class="md:col-span-3 flex flex-wrap items-center gap-6">
                <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="half_day" value="1" class="rounded border-gray-300 text-kb-100"> Half day (single date only)</label>
                <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="approve_now" value="1" checked class="rounded border-gray-300 text-kb-100"> Approve now and email the clearance</label>
                <button class="ml-auto px-4 py-2 rounded-md text-sm font-medium text-white bg-kb-100 hover:bg-kb-200">Record leave</button>
            </div>
        </form>
    </div>

    {{-- Register --}}
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr class="text-left text-xs uppercase text-gray-500">
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Dates</th>
                    <th class="px-4 py-3">Days</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Clearance</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($leaves as $leave)
                    <tr x-data="{ trail: false }" class="align-top">
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-900">{{ $leave->typeLabel() }}</p>
                            @if($leave->reason)<p class="text-xs text-gray-500">{{ $leave->reason }}</p>@endif
                            @if($leave->document_path)<a href="{{ route('dashboard.leave.document', $leave) }}" class="text-xs text-kb-100 underline">Document</a>@endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $leave->start_date->format('j M Y') }}@if(!$leave->start_date->isSameDay($leave->end_date)) – {{ $leave->end_date->format('j M Y') }}@endif</td>
                        <td class="px-4 py-3">{{ rtrim(rtrim((string) $leave->days, '0'), '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $leave->statusClasses() }}">{{ ucfirst($leave->status) }}</span>
                            @if($leave->decided_at)<p class="text-xs text-gray-500 mt-1">{{ $leave->decided_by_name }}, {{ $leave->decided_at->format('j M Y') }}</p>@endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @if($leave->clearance_reference)
                                <a href="{{ route('dashboard.leave.clearance', $leave) }}" class="text-kb-100 underline">{{ $leave->clearance_reference }}</a>
                            @else — @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap justify-end gap-2">
                                @if($leave->status === 'pending')
                                    <form method="POST" action="{{ route('dashboard.leave.approve', $leave) }}">@csrf
                                        <button class="px-2.5 py-1 text-xs rounded-md text-white bg-kb-100 hover:bg-kb-200">Approve &amp; clear</button>
                                    </form>
                                    <form method="POST" action="{{ route('dashboard.leave.decline', $leave) }}" onsubmit="const n = prompt('Reason for declining (optional):'); if (n === null) return false; this.decision_note.value = n; return true;">@csrf
                                        <input type="hidden" name="decision_note">
                                        <button class="px-2.5 py-1 text-xs border border-red-200 text-red-700 rounded-md hover:bg-red-50">Decline</button>
                                    </form>
                                @endif
                                @if($leave->status === 'approved')
                                    <form method="POST" action="{{ route('dashboard.leave.clearance.resend', $leave) }}">@csrf
                                        <button class="px-2.5 py-1 text-xs border border-gray-300 rounded-md hover:bg-gray-50">Resend clearance</button>
                                    </form>
                                @endif
                                @if(in_array($leave->status, ['pending', 'approved'], true))
                                    <form method="POST" action="{{ route('dashboard.leave.cancel', $leave) }}" onsubmit="return confirm('Cancel this leave? The days return to the balance.');">@csrf
                                        <button class="px-2.5 py-1 text-xs border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
                                    </form>
                                @endif
                                <button type="button" @click="trail = !trail" class="px-2.5 py-1 text-xs text-kb-100 hover:underline">Audit ({{ $leave->auditLogs->count() }})</button>
                            </div>
                            <div x-show="trail" x-cloak class="mt-2 text-xs text-gray-600 space-y-1">
                                @foreach($leave->auditLogs as $log)
                                    <p><span class="text-gray-400">{{ $log->created_at->format('j M Y H:i') }}</span> · {{ $log->actor_name }} · {{ $log->description }}</p>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No leave recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
