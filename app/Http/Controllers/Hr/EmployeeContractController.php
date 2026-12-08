<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Concerns\RequiresStaffPermission;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeContract;
use App\Models\JobTitle;
use App\Services\Hr\ContractBuilder;
use App\Services\Hr\ContractWorkflow;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeContractController extends Controller
{
    use RequiresStaffPermission;

    public function __construct(protected ContractWorkflow $workflow, protected ContractBuilder $builder)
    {
        // Creating, editing, approving, and cancelling are superadmin only.
        // Preview and PDF are checked inside those methods so the employee can open their own.
        $this->requireStaffPermission(['contracts.manage'], ['preview', 'pdf']);
    }

    protected function authorizeContractRead(EmployeeContract $contract): void
    {
        $user = auth()->user();
        abort_unless($user, 403);
        if ($user->isSuperAdmin()) {
            return;
        }

        abort_unless((int) $user->employee?->id === (int) $contract->employee_id, 403);
    }

    protected function rules(): array
    {
        return [
            'job_title_id' => 'required|exists:job_titles,id',
            'contract_type' => ['required', Rule::in(array_keys(config('contracts.types')))],
            'effective_date' => 'required|date',
            'end_date' => 'nullable|date|after:effective_date',
            'pay_basis' => ['nullable', Rule::in(['monthly', 'per_program'])],
            'fixed_term_reason' => ['nullable', Rule::in(array_keys(config('labour_law.fixed_term_reasons', [])))],
            'registered_learnership' => 'nullable|boolean',
            'probation_months' => 'required|integer|min:0|max:'.(int) config('labour_law.probation_months_max', 6),
            'monthly_salary' => 'required|numeric|min:0',
            'hours_per_week' => 'required|numeric|min:1|max:45',
            'work_hours' => 'nullable|string|max:255',
            'work_location' => 'nullable|string|max:255',
            'reports_to' => 'nullable|string|max:255',
            'annual_leave_days' => 'required|integer|min:15|max:40',
            'custom_clauses' => 'nullable|array|max:20',
            'custom_clauses.*.title' => 'nullable|string|max:255',
            'custom_clauses.*.body' => 'nullable|string|max:10000',
        ];
    }

    protected function payload(array $data): array
    {
        $title = JobTitle::findOrFail($data['job_title_id']);
        $data['job_title_name'] = $title->name;
        $data['pay_basis'] = ($data['pay_basis'] ?? 'monthly') === 'per_program' ? 'per_program' : 'monthly';
        $data['fixed_term_reason'] = filled($data['fixed_term_reason'] ?? null) ? $data['fixed_term_reason'] : null;
        $data['registered_learnership'] = ($data['contract_type'] ?? '') === 'internship'
            && filter_var($data['registered_learnership'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if (($data['contract_type'] ?? '') === 'permanent') {
            $data['end_date'] = null;
            $data['fixed_term_reason'] = null;
            $data['registered_learnership'] = false;
        }
        $data['law_snapshot'] = null;
        $data['custom_clauses'] = collect($data['custom_clauses'] ?? [])
            ->filter(fn ($c) => filled($c['title'] ?? null) && filled($c['body'] ?? null))
            ->map(fn ($c) => ['title' => trim($c['title']), 'body' => trim($c['body'])])
            ->values()
            ->all();

        return $data;
    }

    public function store(Request $request, int $employeeId)
    {
        $employee = Employee::findOrFail($employeeId);
        $data = $this->payload($request->validate($this->rules()));

        if ($data['contract_type'] !== 'permanent' && empty($data['end_date'])) {
            return back()->withInput()->withErrors(['end_date' => 'A fixed-term contract needs an end date.']);
        }

        $contract = $employee->contracts()->create($data + [
            'reference' => EmployeeContract::nextReference(),
            'status' => EmployeeContract::STATUS_DRAFT,
            'created_by' => $request->user()->id,
        ]);
        $this->workflow->audit($contract, 'created', 'Draft '.$contract->reference.' created for '.$contract->job_title_name.'.', $request->user());

        return redirect()->route('dashboard.staff.view', ['id' => $employee->id, 'tab' => 'contract'])
            ->with('success', 'Draft contract '.$contract->reference.' created. Preview it, then approve and send.');
    }

    public function update(Request $request, EmployeeContract $contract)
    {
        abort_unless($contract->isDraft(), 422, 'Only drafts can be edited.');
        $data = $this->payload($request->validate($this->rules()));
        if ($data['contract_type'] !== 'permanent' && empty($data['end_date'])) {
            return back()->withInput()->withErrors(['end_date' => 'A fixed-term contract needs an end date.']);
        }

        $contract->fill($data);
        $changed = array_keys($contract->getDirty());
        $contract->save();
        $this->workflow->audit($contract, 'updated', 'Draft updated'.($changed ? ' ('.implode(', ', $changed).')' : '').'.', $request->user());

        return redirect()->route('dashboard.staff.view', ['id' => $contract->employee_id, 'tab' => 'contract'])
            ->with('success', 'Draft '.$contract->reference.' saved.');
    }

    public function preview(EmployeeContract $contract)
    {
        $this->authorizeContractRead($contract);
        $contract->load('employee');
        $html = $contract->body_html ?: $this->builder->render($contract);

        return view('admin.dashboard.hr.contract_preview', compact('contract', 'html'));
    }

    public function pdf(EmployeeContract $contract)
    {
        $this->authorizeContractRead($contract);
        $contract->load('employee');
        $filename = $contract->reference.($contract->isFullySigned() ? '' : '-draft').'.pdf';

        return response($this->workflow->pdf($contract), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function send(Request $request, EmployeeContract $contract)
    {
        $contract->load('employee');
        try {
            $result = $this->workflow->approveAndSend($contract, $request->user());
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $back = redirect()->route('dashboard.staff.view', ['id' => $contract->employee_id, 'tab' => 'contract']);
        if (! $result['ok']) {
            return $back->with('error', 'Contract approved, but the email failed ('.$result['error'].'). Share this link with the staff member directly: '.$result['url']);
        }

        return $back->with('success', 'Contract approved and sent to '.$result['to'].($result['cc'] ? ' (copy to '.$result['cc'].')' : '').'. The '.config('contracts.response_window_hours').'-hour response window has started.');
    }

    public function cancel(Request $request, EmployeeContract $contract)
    {
        try {
            $this->workflow->cancel($contract, $request->user());
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('dashboard.staff.view', ['id' => $contract->employee_id, 'tab' => 'contract'])
            ->with('success', 'Contract '.$contract->reference.' cancelled.');
    }

    public function archive(Request $request, EmployeeContract $contract)
    {
        $data = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        try {
            $this->workflow->archive($contract, $request->user(), $data['reason']);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $until = $contract->fresh()->archiveUntil()->timezone(config('app.timezone'))->format('j M Y');

        return redirect()->route('dashboard.staff.view', ['id' => $contract->employee_id, 'tab' => 'contract'])
            ->with('success', 'Contract '.$contract->reference.' is archived until '.$until.'. Issue the new contract below.')
            ->with('open_new_contract', true);
    }

    /**
     * New draft from an existing contract, e.g. after it lapsed or was declined.
     */
    public function duplicate(Request $request, EmployeeContract $contract)
    {
        $copy = $contract->replicate([
            'reference', 'status', 'body_html', 'content_hash', 'token_hash', 'approved_by', 'approved_by_name',
            'approved_at', 'sent_to', 'sent_at', 'expires_at', 'reminded_at', 'viewed_at', 'responded_at',
            'signed_name', 'signed_ip', 'signed_user_agent', 'signature_path', 'decline_reason', 'law_snapshot',
        ]);
        $copy->forceFill([
            'reference' => EmployeeContract::nextReference(),
            'status' => EmployeeContract::STATUS_DRAFT,
            'created_by' => $request->user()->id,
        ])->save();
        $this->workflow->audit($copy, 'created', 'Draft '.$copy->reference.' created from '.$contract->reference.'.', $request->user());

        return redirect()->route('dashboard.staff.view', ['id' => $contract->employee_id, 'tab' => 'contract'])
            ->with('success', 'New draft '.$copy->reference.' created from '.$contract->reference.'.');
    }
}
