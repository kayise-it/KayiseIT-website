@extends('documents.letterhead')

@section('title', $leave->clearance_reference)

@push('styles')
    <style>
        .muted { color: #4b5563; font-size: 9.5pt; margin: 2pt 0 0; }
        table.grid { width: 100%; border-collapse: collapse; font-size: 11pt; margin-top: 4pt; }
        table.grid th, table.grid td { text-align: left; padding: 4pt 6pt; border: 0; border-bottom: 0.6pt solid #e6e8e6; vertical-align: top; }
        table.grid th { background: #f4f7f5; font-size: 8pt; text-transform: uppercase; letter-spacing: 0.06em; border-bottom: 1.75pt solid {{ config('company.header_green') }}; }
        table.kv td:first-child { width: 34%; color: #4b5563; }
        .stamp { color: #065f46; font-weight: bold; }
        .foot { margin-top: 14pt; font-size: 9pt; line-height: 1.35; color: #4b5563; }
    </style>
@endpush

@section('content')
    <table style="width:100%; border-collapse:collapse; margin-bottom:6pt;">
        <tr>
            <td style="border:0; padding:0; vertical-align:top;">
                <p class="doc-title">LEAVE CLEARANCE</p>
            </td>
            <td style="border:0; padding:0; text-align:right; vertical-align:top;">
                <div style="font-size:12pt; font-weight:bold;">{{ $leave->clearance_reference }}</div>
                <div class="muted">Issued {{ optional($leave->decided_at)->format('j F Y') }}</div>
            </td>
        </tr>
    </table>

    <div class="panel">
        <p style="margin:0">This confirms that the leave below has been <span class="stamp">approved</span>. The employee is cleared to be away from work for these dates, and must be back at work on the first working day after them.</p>
    </div>

    <table class="grid kv">
        <tr><td>Employee</td><td><strong>{{ $employee->full_name }}</strong></td></tr>
        <tr><td>Job title</td><td>{{ $employee->job_title ?: '—' }}</td></tr>
        <tr><td>ID number</td><td>{{ $employee->ID_number ? str_repeat('•', max(0, strlen($employee->ID_number) - 4)).substr($employee->ID_number, -4) : '—' }}</td></tr>
        <tr><td>Leave type</td><td>{{ $leave->typeLabel() }}{{ config('contracts.leave_types.'.$leave->leave_type.'.paid') ? ' (paid)' : ' (unpaid)' }}</td></tr>
        <tr><td>Period</td><td>{{ $leave->start_date->format('l j F Y') }} to {{ $leave->end_date->format('l j F Y') }}</td></tr>
        <tr><td>Working days</td><td>{{ rtrim(rtrim((string) $leave->days, '0'), '.') }}</td></tr>
        @php
            $resume = $leave->end_date->copy()->addDay();
            $hol = \App\Services\Hr\LeaveService::publicHolidays($resume->year) + \App\Services\Hr\LeaveService::publicHolidays($resume->year + 1);
            while ($resume->isWeekend() || isset($hol[$resume->toDateString()])) { $resume->addDay(); }
        @endphp
        <tr><td>Back at work</td><td>{{ $resume->format('l j F Y') }}</td></tr>
        @if($leave->reason)<tr><td>Reason</td><td>{{ $leave->reason }}</td></tr>@endif
        <tr><td>Approved by</td><td>{{ $leave->decided_by_name }} on {{ optional($leave->decided_at)->format('j F Y H:i') }}</td></tr>
        @if($leave->decision_note)<tr><td>Note</td><td>{{ $leave->decision_note }}</td></tr>@endif
    </table>

    <h3>Leave balances after this leave</h3>
    <table class="grid">
        <thead><tr><th>Type</th><th>Cycle</th><th>Available</th><th>Taken</th><th>Balance</th></tr></thead>
        <tbody>
            @foreach(['annual', 'sick', 'family_responsibility'] as $t)
                @php $b = $balances[$t]; @endphp
                <tr>
                    <td>{{ $b['label'] }}</td>
                    <td>{{ $b['cycle'] }}</td>
                    <td>{{ rtrim(rtrim(number_format((float) $b['accrued'], 2), '0'), '.') }}</td>
                    <td>{{ rtrim(rtrim(number_format($b['taken'], 1), '0'), '.') }}</td>
                    <td><strong>{{ $b['balance'] !== null ? rtrim(rtrim(number_format($b['balance'], 2), '0'), '.') : '—' }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="foot">This clearance was generated electronically by the KAYISE IT staff system and is valid without a signature. Approval is recorded in the system's audit trail under reference {{ $leave->clearance_reference }}. Leave is governed by the employee's contract of employment and the Basic Conditions of Employment Act 75 of 1997.</p>
@endsection
