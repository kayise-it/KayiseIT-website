<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeLeave;
use App\Services\Hr\LeaveService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeLeaveController extends Controller
{
    use AdminOnly;

    public function __construct(protected LeaveService $leave)
    {
        $this->adminOnly('leave.manage');
    }

    protected function back(int $employeeId)
    {
        return redirect()->route('dashboard.staff.view', ['id' => $employeeId, 'tab' => 'leave']);
    }

    public function store(Request $request, int $employeeId)
    {
        $employee = Employee::findOrFail($employeeId);
        $data = $request->validate([
            'leave_type' => ['required', Rule::in(array_keys(config('contracts.leave_types')))],
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'half_day' => 'nullable|boolean',
            'reason' => 'nullable|string|max:2000',
            'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'approve_now' => 'nullable|boolean',
        ]);

        $start = Carbon::parse($data['start_date']);
        $end = Carbon::parse($data['end_date']);
        $days = (float) $this->leave->workingDays($start, $end);
        if ($request->boolean('half_day') && $start->isSameDay($end) && $days > 0) {
            $days = 0.5;
        }
        if ($days <= 0) {
            return back()->withInput()->withErrors(['end_date' => 'The dates cover no working days (weekends and public holidays are excluded).']);
        }

        $overlap = $employee->leaves()->getQuery()->whereIn('status', ['pending', 'approved'])
            ->where('start_date', '<=', $end->toDateString())->where('end_date', '>=', $start->toDateString())->exists();
        if ($overlap) {
            return back()->withInput()->withErrors(['start_date' => 'These dates overlap leave already recorded.']);
        }

        $path = null;
        if ($request->hasFile('document')) {
            $path = $request->file('document')->store('hr/leave/'.$employee->id, 'local');
        }

        $leave = $employee->leaves()->create([
            'leave_type' => $data['leave_type'],
            'start_date' => $start,
            'end_date' => $end,
            'days' => $days,
            'reason' => $data['reason'] ?? null,
            'document_path' => $path,
            'status' => 'pending',
            'recorded_by' => $request->user()->id,
        ]);
        $this->leave->audit($leave, 'recorded', $leave->typeLabel().' recorded: '.$start->format('j M Y').' to '.$end->format('j M Y').' ('.$days.' working days).', $request->user());

        $balances = $this->leave->balances($employee);
        $bal = $balances[$leave->leave_type]['balance'] ?? null;
        $warning = $bal !== null && $bal < 0 ? ' Note: this takes the '.$leave->typeLabel().' balance to '.$bal.' days.' : '';

        if ($request->boolean('approve_now')) {
            $result = $this->leave->approve($leave, $request->user());

            return $this->back($employee->id)->with(
                $result['ok'] ? 'success' : 'error',
                'Leave approved, clearance '.$leave->clearance_reference.' issued'.($result['ok'] ? ' and emailed to '.$result['to'].'.' : ', but the email failed: '.$result['error']).$warning
            );
        }

        return $this->back($employee->id)->with('success', 'Leave recorded as pending.'.$warning);
    }

    public function approve(Request $request, EmployeeLeave $leave)
    {
        try {
            $result = $this->leave->approve($leave, $request->user(), $request->input('decision_note'));
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return $this->back($leave->employee_id)->with(
            $result['ok'] ? 'success' : 'error',
            'Clearance '.$leave->clearance_reference.' issued'.($result['ok'] ? ' and emailed to '.$result['to'].'.' : ', but the email failed: '.$result['error'])
        );
    }

    public function decline(Request $request, EmployeeLeave $leave)
    {
        try {
            $this->leave->decline($leave, $request->user(), $request->input('decision_note'));
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return $this->back($leave->employee_id)->with('success', 'Leave declined.');
    }

    public function cancel(Request $request, EmployeeLeave $leave)
    {
        try {
            $this->leave->cancel($leave, $request->user());
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return $this->back($leave->employee_id)->with('success', 'Leave cancelled.');
    }

    public function clearance(EmployeeLeave $leave)
    {
        abort_unless($leave->status === 'approved' && $leave->clearance_reference, 404);

        return response($this->leave->clearancePdf($leave), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$leave->clearance_reference.'.pdf"',
        ]);
    }

    public function resendClearance(Request $request, EmployeeLeave $leave)
    {
        abort_unless($leave->status === 'approved', 404);
        $result = $this->leave->sendClearance($leave, $request->user());

        return $this->back($leave->employee_id)->with($result['ok'] ? 'success' : 'error', $result['ok'] ? 'Clearance resent to '.$result['to'].'.' : 'Email failed: '.$result['error']);
    }

    public function document(EmployeeLeave $leave)
    {
        abort_unless($leave->document_path && \Storage::disk('local')->exists($leave->document_path), 404);

        return \Storage::disk('local')->download($leave->document_path);
    }
}
