@props(['defaults', 'draftCount' => 0])

@php
    $payDay = (int) old('pay_day', $defaults->pay_day);
    $open = session('contract_defaults_open') ? 'true' : 'false';
    $workLocations = \App\Support\CompanyProfile::addresses();
    $selectedWorkLocation = (string) old('work_location', $defaults->work_location);
    if ($selectedWorkLocation !== '' && ! in_array($selectedWorkLocation, $workLocations, true)) {
        $workLocations = array_values(array_merge([$selectedWorkLocation], $workLocations));
    }
@endphp

<div x-data="{ open: {{ $open }}, tip: false }" class="contents">
    <x-icon-button
        managed
        label="Contract settings"
        x-on:click="open = true; tip = false"
        x-bind:class="{ active: open }"
        aria-haspopup="dialog"
        x-bind:aria-expanded="open.toString()"
        x-bind:aria-pressed="open.toString()"
    >
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
    </x-icon-button>

    <div x-show="open"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog"
         aria-modal="true"
         aria-labelledby="contractDefaultsTitle"
         @keydown.escape.window="open = false">
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50" @click="open = false"></div>
        <div class="relative top-12 mx-auto mb-12 w-11/12 md:max-w-2xl p-6 border shadow-lg rounded-md bg-white">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <h3 id="contractDefaultsTitle" class="text-lg font-bold text-gray-900">Contract settings</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Shared terms for every staff contract. Salary, job title, dates and who someone reports to stay on each contract.
                    </p>
                </div>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600" aria-label="Close">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            @if($errors->any() && session('contract_defaults_open'))
                <div class="mt-4 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc ml-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('dashboard.staff.contract-defaults') }}" class="mt-6 flex flex-col gap-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="contract_pay_day" class="block text-sm font-medium text-gray-700">Pay day</label>
                        <select id="contract_pay_day" name="pay_day" class="ki-select mt-1">
                            <option value="0" @selected($payDay === 0)>Last working day of the month</option>
                            @for ($day = 1; $day <= 28; $day++)
                                <option value="{{ $day }}" @selected($payDay === $day)>{{ \App\Models\ContractDefault::ordinal($day) }} of the month</option>
                            @endfor
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Monthly salaries are paid on or before this day. If it is not a working day, pay goes out on the working day before.</p>
                    </div>
                    <div>
                        <label for="contract_hours_per_week" class="block text-sm font-medium text-gray-700">Ordinary hours per week</label>
                        <input id="contract_hours_per_week" type="number" name="hours_per_week" step="0.5" min="1" max="45" required
                               value="{{ old('hours_per_week', $defaults->hours_per_week) }}" class="ki-input mt-1">
                    </div>
                    <div>
                        <label for="contract_annual_leave_days" class="block text-sm font-medium text-gray-700">Annual leave days per year</label>
                        <input id="contract_annual_leave_days" type="number" name="annual_leave_days" min="15" max="40" required
                               value="{{ old('annual_leave_days', $defaults->annual_leave_days) }}" class="ki-input mt-1">
                    </div>
                    <div>
                        <label for="contract_probation_months" class="block text-sm font-medium text-gray-700">Probation for new contracts (months)</label>
                        <input id="contract_probation_months" type="number" name="probation_months" min="0" max="6" required
                               value="{{ old('probation_months', $defaults->probation_months) }}" class="ki-input mt-1">
                        <p class="mt-1 text-xs text-gray-500">Used when a contract is created. Internships still start at 1 month. Existing drafts keep their own probation.</p>
                    </div>
                </div>

                <div>
                    <label for="contract_work_hours" class="block text-sm font-medium text-gray-700">Working hours</label>
                    <input id="contract_work_hours" type="text" name="work_hours" required maxlength="255"
                           value="{{ old('work_hours', $defaults->work_hours) }}" class="ki-input mt-1">
                </div>

                <div>
                    <label for="contract_work_location" class="block text-sm font-medium text-gray-700">Place of work</label>
                    <select id="contract_work_location" name="work_location" required class="ki-select mt-1">
                        @foreach($workLocations as $place)
                            <option value="{{ $place }}" @selected($selectedWorkLocation === $place)>{{ $place }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Options come from Company addresses in <a href="{{ route('dashboard.settings', ['tab' => 'general']) }}" class="text-kb-100 hover:underline">Settings → Company profile</a>.</p>
                </div>

                <p class="text-sm text-gray-600">
                    @if($draftCount === 0)
                        There are no drafts on file. New contracts will use these terms.
                    @else
                        Saving writes pay day, hours, place of work and leave onto {{ $draftCount === 1 ? 'the draft on file' : 'all '.$draftCount.' drafts' }}.
                        Change a single draft afterwards if that person is different.
                    @endif
                    Contracts already sent or signed keep the wording they were issued with.
                </p>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="open = false" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-kb-100 hover:bg-kb-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-kb-100">
                        Save for all drafts
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
