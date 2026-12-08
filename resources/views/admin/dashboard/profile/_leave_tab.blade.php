@php
    $input = 'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-100 focus:ring-kb-100 sm:text-sm';
    $label = 'block text-sm font-medium text-gray-700';
@endphp
<div class="space-y-6">
    <div>
        <h2 class="text-lg font-semibold text-gray-900">My leave</h2>
        <p class="text-sm text-gray-600">A request stays pending until it is approved or declined. The number on the Leave tab counts only those pending requests.</p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        @foreach(['annual', 'sick', 'family_responsibility', 'parental'] as $type)
            @php $b = $leaveBalances[$type] ?? null; @endphp
            @if($b)
                <div class="bg-white rounded-lg shadow p-4">
                    <p class="text-xs uppercase tracking-wide text-gray-500">{{ $b['label'] }}</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">
                        {{ $b['balance'] !== null ? rtrim(rtrim(number_format($b['balance'], 2), '0'), '.') : '—' }}
                        <span class="text-sm font-normal text-gray-500">days left</span>
                    </p>
                </div>
            @endif
        @endforeach
    </div>

    <form method="POST" action="{{ route('dashboard.profile.leave.store') }}" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        @csrf
        <div>
            <label class="{{ $label }}">Leave type</label>
            <select name="leave_type" class="ki-select mt-1" required>
                @foreach(config('contracts.leave_types') as $key => $cfg)
                    <option value="{{ $key }}" @selected(old('leave_type') === $key)>{{ $cfg['label'] }}</option>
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
            <label class="{{ $label }}">Reason</label>
            <input type="text" name="reason" value="{{ old('reason') }}" class="{{ $input }}" maxlength="2000">
        </div>
        <div>
            <label class="{{ $label }}">Supporting document</label>
            <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full text-sm text-gray-500">
        </div>
        <div class="md:col-span-3 flex flex-wrap items-center gap-4">
            <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="half_day" value="1" class="rounded border-gray-300 text-kb-100"> Half day</label>
            <button class="ml-auto px-4 py-2 rounded-md text-sm font-medium text-white bg-kb-100 hover:bg-kb-200">Submit request</button>
        </div>
    </form>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr class="text-left text-xs uppercase text-gray-500">
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Dates</th>
                    <th class="px-4 py-3">Days</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($leaves as $leave)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-900">{{ $leave->typeLabel() }}</p>
                            @if($leave->reason)<p class="text-xs text-gray-500">{{ $leave->reason }}</p>@endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $leave->start_date->format('j M Y') }}@if(!$leave->start_date->isSameDay($leave->end_date)) – {{ $leave->end_date->format('j M Y') }}@endif</td>
                        <td class="px-4 py-3">{{ rtrim(rtrim((string) $leave->days, '0'), '.') }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $leave->statusClasses() }}">{{ ucfirst($leave->status) }}</span></td>
                        <td class="px-4 py-3 text-right">
                            @if($leave->document_path)
                                <a href="{{ route('dashboard.profile.leave.document', $leave) }}" class="text-xs text-kb-100 underline">Document</a>
                            @endif
                            @if($leave->status === 'approved' && $leave->clearance_reference)
                                <a href="{{ route('dashboard.profile.leave.clearance', $leave) }}" class="ml-2 text-xs text-kb-100 underline">{{ $leave->clearance_reference }}</a>
                            @endif
                            @if($leave->status === 'pending')
                                <form method="POST" action="{{ route('dashboard.profile.leave.cancel', $leave) }}" class="inline" onsubmit="return confirm('Cancel this leave request?');">
                                    @csrf
                                    <button class="ml-2 text-xs text-red-700 underline">Cancel</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No leave requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
