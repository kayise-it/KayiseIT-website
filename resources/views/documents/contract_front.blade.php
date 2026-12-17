@php
    $company = config('company');
    $employee = $contract->employee;
    $glossary = \App\Support\ContractGlossary::fromHtml($html ?? '');
    $salary = (float) $contract->monthly_salary;
    $pay = \App\Support\LabourLaw::statutoryBreakdown($salary > 0 ? $salary : null);
    $perProgram = ($contract->pay_basis ?? 'monthly') === 'per_program';
    $particulars = [
        'Position' => $contract->job_title_name,
        'Form of contract' => $contract->typeLabel(),
        'Commencement' => optional($contract->effective_date)->format('j F Y'),
        'End date' => $contract->end_date ? $contract->end_date->format('j F Y') : 'Not applicable',
        'Probation' => ((int) $contract->probation_months) > 0 ? ((int) $contract->probation_months).' months' : 'None',
        'Place of work' => $contract->work_location ?: 'The Company\'s offices in '.($company['city'] ?? ''),
        'Ordinary hours' => $contract->work_hours ?: null,
        'Reports to' => $contract->reports_to ?: 'the CEO',
        $perProgram ? 'Gross program fee' : 'Gross monthly salary' => $pay ? \App\Support\LabourLaw::rand($pay['gross']) : null,
        'PAYE to SARS' => $pay ? \App\Support\LabourLaw::rand($pay['paye']) : null,
        'UIF deducted' => $pay ? \App\Support\LabourLaw::rand($pay['uif_employee']) : null,
        'Net pay' => $pay ? \App\Support\LabourLaw::rand($pay['net']) : null,
        'UIF paid by the Company' => $pay ? \App\Support\LabourLaw::rand($pay['uif_employer']) : null,
        'Skills development levy' => $pay ? \App\Support\LabourLaw::rand($pay['sdl']) : null,
    ];
    $payNote = $pay
        ? ($perProgram
            ? 'PAYE and UIF are deducted each time a program fee is paid. The Company\'s UIF and the skills development levy are not deducted from the fee.'
            : 'PAYE and UIF are deducted each month. The Company\'s UIF and the skills development levy are not deducted from the salary.')
        : null;
@endphp

<section class="cover">
    <p class="cover-kicker">Employment agreement</p>
    <h1>Contract of employment</h1>
    <p class="cover-role">{{ $contract->typeLabel() }} · {{ $contract->job_title_name }}</p>
    <p class="cover-ref">{{ $contract->reference }}@if($company['city'] ?? null) · {{ $company['city'] }}@endif</p>

    <table class="cover-parties">
        <tr>
            <td>
                <p class="cover-kicker">The Company</p>
                <p class="cover-name">{{ $company['legal_name'] ?? $company['name'] }}</p>
                <p>Registration number {{ $company['registration'] }}</p>
                <p>{{ $company['address'] }}</p>
                <p>Represented by {{ $company['signatory_name'] }}, {{ $company['signatory_capacity'] }}</p>
            </td>
            <td>
                <p class="cover-kicker">The Employee</p>
                <p class="cover-name">{{ $employee?->full_name }}</p>
                <p>Identity number {{ $employee?->identityNumber() ?: '____________' }}</p>
                <p>{{ $employee?->address ?: '____________' }}</p>
            </td>
        </tr>
    </table>

    <table class="cover-facts">
        @foreach($particulars as $label => $value)
            @if(filled($value))
                <tr>
                    <td>{{ $label }}</td>
                    <td>{{ $value }}</td>
                </tr>
            @endif
        @endforeach
    </table>

    @if($payNote)
        <p class="cover-note">{{ $payNote }}</p>
    @endif
    <p class="cover-note">This document, including the glossary and the schedules that follow, is the contract of employment between the parties.</p>

    @if($showRecord ?? false)
        @php
            $tz = config('app.timezone');
            $d = fn ($v) => $v ? $v->timezone($tz)->format('j F Y, H:i') : '—';
        @endphp
        <table class="record">
            <tr>
                <td colspan="3" class="head">
                    {{ $contract->reference }} ·
                    <span class="{{ $contract->isFullySigned() ? 'ok' : '' }}">{{ $contract->isFullySigned() ? 'Signed by both parties' : $contract->statusLabel() }}</span>
                </td>
            </tr>
            <tr>
                <td><span class="k">Created date</span><br>{{ $d($contract->created_at) }}</td>
                <td><span class="k">Approved date</span><br>{{ $d($contract->approved_at) }}@if($contract->approved_by_name)<br><span class="by">by {{ $contract->approved_by_name }}</span>@endif</td>
                <td><span class="k">Signed date</span><br>{{ $contract->isFullySigned() ? $d($contract->responded_at) : '—' }}@if($contract->isFullySigned())<br><span class="by">by {{ $contract->signed_name }} · IP {{ $contract->signed_ip }}</span>@endif</td>
            </tr>
        </table>
    @endif
</section>

@if($glossary)
    <section class="glossary">
        <p class="cover-kicker">Clause 1</p>
        <h1>Glossary</h1>
        <p class="glossary-lead">In this Agreement, unless the context indicates otherwise, the words below have these meanings.</p>
        <table class="glossary-table">
            <thead>
                <tr>
                    <th>Term</th>
                    <th>Meaning</th>
                </tr>
            </thead>
            <tbody>
                @foreach($glossary['terms'] as $term)
                    <tr>
                        <td>{{ $term['term'] !== '' ? $term['term'] : '—' }}</td>
                        <td>{{ $term['meaning'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @foreach($glossary['notes'] as $note)
            <p class="glossary-note">{{ $note }}</p>
        @endforeach
    </section>
@endif
