@php
    $isNew = $formId === 'new';
    $v = fn ($k) => $isNew ? old($k, $values[$k] ?? '') : ($values[$k] ?? '');
    $clauses = $isNew ? old('custom_clauses', $values['custom_clauses'] ?? []) : ($values['custom_clauses'] ?? []);
    $clauses = array_values(array_map(fn ($c) => ['title' => $c['title'] ?? '', 'body' => $c['body'] ?? ''], $clauses));
    $input = 'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-100 focus:ring-kb-100 sm:text-sm';
    $label = 'block text-sm font-medium text-gray-700';
    $workLocations = \App\Support\CompanyProfile::addresses();
    $selectedWorkLocation = (string) $v('work_location');
    if ($selectedWorkLocation !== '' && ! in_array($selectedWorkLocation, $workLocations, true)) {
        $workLocations = array_values(array_merge([$selectedWorkLocation], $workLocations));
    }
@endphp
<form method="POST" action="{{ $action }}" class="pt-4 space-y-5"
      x-data="{ type: @js($v('contract_type') ?: 'fixed_term'), pay: @js($v('pay_basis') ?: 'monthly'), clauses: @js($clauses) }">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="{{ $label }}">Job title (sets the role schedule)</label>
            <select name="job_title_id" required class="ki-select mt-1">
                @foreach($titleOptions as $t)
                    <option value="{{ $t->id }}" @selected((string) $v('job_title_id') === (string) $t->id)>{{ $t->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="{{ $label }}">Contract type</label>
            <select name="contract_type" x-model="type" class="ki-select mt-1">
                @foreach(config('contracts.types') as $key => $lbl)
                    <option value="{{ $key }}">{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="{{ $label }}">Reports to</label>
            <input type="text" name="reports_to" value="{{ $v('reports_to') }}" class="{{ $input }}" placeholder="the CEO">
        </div>
        <div>
            <label class="{{ $label }}">Start date</label>
            <input type="date" name="effective_date" required value="{{ $v('effective_date') }}" class="{{ $input }}">
        </div>
        <div x-show="type !== 'permanent'">
            <label class="{{ $label }}">End date</label>
            <input type="date" name="end_date" value="{{ $v('end_date') }}" class="{{ $input }}" :disabled="type === 'permanent'">
        </div>
        <div>
            <label class="{{ $label }}">Probation (months, 0 = none, 6 maximum)</label>
            <input type="number" name="probation_months" min="0" max="6" required value="{{ $v('probation_months') }}" class="{{ $input }}">
        </div>
        <div>
            <label class="{{ $label }}">How pay works</label>
            <select name="pay_basis" x-model="pay" class="ki-select mt-1">
                <option value="monthly">Monthly salary</option>
                <option value="per_program">Fee each time a program runs</option>
            </select>
        </div>
        <div>
            <label class="{{ $label }}" x-text="pay === 'per_program' ? 'Fee per program (R)' : 'Gross monthly salary (R)'"></label>
            <input type="number" step="0.01" min="0" name="monthly_salary" required value="{{ $v('monthly_salary') }}" class="{{ $input }}">
        </div>
        <div>
            <label class="{{ $label }}">Ordinary hours per week</label>
            <input type="number" step="0.5" min="1" max="45" name="hours_per_week" required value="{{ $v('hours_per_week') }}" class="{{ $input }}">
        </div>
        <div>
            <label class="{{ $label }}">Annual leave days per year</label>
            <input type="number" min="15" max="40" name="annual_leave_days" required value="{{ $v('annual_leave_days') }}" class="{{ $input }}">
        </div>
        <div class="md:col-span-3" x-show="type !== 'permanent'">
            <label class="{{ $label }}">Reason for the fixed term</label>
            <select name="fixed_term_reason" class="ki-select mt-1" :disabled="type === 'permanent'">
                <option value="">Choose when section 198B applies and the term is longer than 3 months</option>
                @foreach(config('labour_law.fixed_term_reasons') as $key => $reason)
                    <option value="{{ $key }}" @selected((string) $v('fixed_term_reason') === (string) $key)>{{ ucfirst($reason) }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-gray-500">Section 198B of the Labour Relations Act. The list is the closed set in section 198B(4). It is required only when that section applies and the term is longer than three months. The draft page says whether it applies to this person.</p>
        </div>
        <div class="md:col-span-3" x-show="type === 'internship'">
            <label class="flex items-start gap-2 text-sm text-gray-700">
                <input type="checkbox" name="registered_learnership" value="1" class="mt-1 rounded border-gray-300 text-kb-100 focus:ring-kb-100" @checked(filter_var($v('registered_learnership'), FILTER_VALIDATE_BOOLEAN))>
                <span>Registered learnership under section 17 of the Skills Development Act. Pay is the Schedule 2 allowance, not the hourly national minimum wage. Leave this unticked for an ordinary internship.</span>
            </label>
        </div>
        <div class="md:col-span-2">
            <label class="{{ $label }}">Working hours</label>
            <input type="text" name="work_hours" value="{{ $v('work_hours') }}" class="{{ $input }}">
        </div>
        <div>
            <label class="{{ $label }}">Place of work</label>
            <select name="work_location" class="ki-select mt-1">
                @foreach($workLocations as $place)
                    <option value="{{ $place }}" @selected($selectedWorkLocation === $place)>{{ $place }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <div class="flex items-center justify-between">
            <div>
                <h4 class="text-sm font-semibold text-gray-900">Custom clauses</h4>
                <p class="text-xs text-gray-500">Only in this contract. They're placed before the General clause. Start a line with "- " to make a list item, and leave a blank line to start a new numbered paragraph.</p>
            </div>
            <button type="button" @click="clauses.push({ title: '', body: '' })" class="px-3 py-1.5 text-sm border border-gray-300 rounded-md hover:bg-gray-50">+ Add clause</button>
        </div>
        <template x-for="(c, i) in clauses" :key="i">
            <div class="mt-3 p-3 border border-gray-200 rounded-md bg-gray-50">
                <div class="flex gap-2">
                    <input type="text" :name="`custom_clauses[${i}][title]`" x-model="c.title" placeholder="Clause title, e.g. Study assistance" class="{{ $input }}">
                    <button type="button" @click="clauses.splice(i, 1)" class="mt-1 px-3 text-sm text-red-700 border border-red-200 rounded-md hover:bg-red-50">Remove</button>
                </div>
                <textarea :name="`custom_clauses[${i}][body]`" x-model="c.body" rows="4" placeholder="Clause text…" class="{{ $input }}"></textarea>
            </div>
        </template>
    </div>

    <div class="flex justify-end">
        <button class="px-4 py-2 rounded-md text-sm font-medium text-white bg-kb-100 hover:bg-kb-200">{{ $submitLabel }}</button>
    </div>
</form>
