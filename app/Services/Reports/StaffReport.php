<?php

namespace App\Services\Reports;

use App\Mcp\Actor;
use App\Mcp\ToolException;
use App\Models\Employee;
use App\Models\EmployeeContract;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Kayise\CustomerCrm\Models\Customer;

class StaffReport
{
    public const COMPLIANT_DEFINITION = 'Document-compliant means id_verifi_doc, proof_address_verifi_doc, and bank_confi_verifi are all true.';

    public function report(Actor $actor, array $args): array
    {
        $scope = $args['scope'] ?? 'all';
        if (! in_array($scope, ['all', 'one', 'compliant'], true)) {
            throw new ToolException('scope must be all, one, or compliant.');
        }

        if ($scope === 'compliant' && ! $actor->canReadAnyStaffDetail()) {
            throw new ToolException('The compliant staff report is available to the OS service token and dashboard admins.');
        }

        $perPage = $this->perPage($args);
        $page = max((int) ($args['page'] ?? 1), 1);
        $query = Employee::query()->orderBy('sort_order')->orderBy('first_name')->orderBy('last_name');

        $includePending = ! empty($args['include_pending']) && $actor->canReadAnyStaffDetail();
        if (! $includePending) {
            $query->whereNotNull('approved_at');
        }

        if ($scope === 'compliant') {
            $query->where('id_verifi_doc', true)
                ->where('proof_address_verifi_doc', true)
                ->where('bank_confi_verifi', true);
        }

        if ($scope === 'one') {
            $id = (int) ($args['id'] ?? 0);
            if ($id < 1) {
                throw new ToolException('id is required when scope is one.');
            }
            $this->assertCanSee($actor, $id);
            $query->where('id', $id);
        } elseif (! $actor->canReadAnyStaffDetail()) {
            $ownId = (int) $actor->user->employee?->id;
            if ($ownId < 1) {
                throw new ToolException('This token can only report on its own staff record, and none is linked.');
            }
            $query->where('id', $ownId);
        }

        $total = (clone $query)->count();
        $rows = $query->with(['user', 'manager', 'assignedTitle'])->forPage($page, $perPage)->get();

        return [
            'as_of' => now()->toIso8601String(),
            'environment' => app()->environment(),
            'definition' => self::COMPLIANT_DEFINITION.' Listed staff have approved_at set unless include_pending is used by an admin.',
            'scope' => $scope,
            'summary' => [
                'matched' => $total,
                'document_compliant' => $this->compliantCount($includePending),
            ],
            'data' => $rows->map(fn (Employee $employee) => $this->present($employee, $this->showCompliance($actor, $employee)))->values()->all(),
            'meta' => ['total' => $total, 'page' => $page, 'per_page' => $perPage],
        ];
    }

    public function performance(Actor $actor, array $args): array
    {
        if (! $actor->allows('staff:read')) {
            throw new ToolException('Forbidden.');
        }

        $scope = $args['scope'] ?? 'one';
        if (! in_array($scope, ['one', 'all'], true)) {
            throw new ToolException('scope must be one or all.');
        }

        if ($scope === 'all' && ! $actor->canReadAnyStaffDetail()) {
            throw new ToolException('All-staff performance is available to the OS service token and dashboard admins.');
        }

        $userId = isset($args['user_id']) ? (int) $args['user_id'] : null;
        if ($scope === 'one' && ! $userId) {
            $userId = $actor->machine ? null : (int) $actor->user->id;
        }
        if ($scope === 'one' && ! $userId) {
            throw new ToolException('user_id is required for one staff member when using the OS service token.');
        }
        if ($scope === 'one' && ! $actor->canReadAnyStaffDetail() && $userId !== (int) $actor->user->id) {
            throw new ToolException('This token can report performance only for its own user.');
        }

        $employees = Employee::query()->whereNotNull('user_id')->whereNotNull('approved_at');
        if ($scope === 'one') {
            $employees->where('user_id', $userId);
        }

        $rows = $employees->orderBy('first_name')->get()->map(fn (Employee $employee) => $this->performanceRow($employee))->values()->all();

        return [
            'as_of' => now()->toIso8601String(),
            'environment' => app()->environment(),
            'currency' => 'ZAR',
            'definition' => 'Performance joins employees.user_id to owned clients, assigned CRM tasks, and crm_commission_events. Amounts are ex VAT. Invoice payment state stays in Kit. Do not add expected_value to commission_amount.',
            'scope' => $scope,
            'data' => $rows,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function present(Employee $employee, bool $compliance): array
    {
        $employee->loadMissing(['user', 'manager', 'assignedTitle']);
        $user = $employee->user;
        $account = 'none';
        if ($user) {
            $account = $user->password_set_at ? 'password_set' : ($employee->account_claimed ? 'claimed' : 'invited');
        }

        $card = [
            'id' => $employee->id,
            'user_id' => $employee->user_id,
            'first_name' => $employee->first_name,
            'last_name' => $employee->last_name,
            'full_name' => $employee->full_name,
            'work_email' => $employee->email,
            'phone' => $employee->phone,
            'province' => $employee->province,
            'job_title' => $employee->job_title,
            'job_title_id' => $employee->job_title_id,
            'manager_id' => $employee->manager_id,
            'manager_name' => $employee->manager?->full_name,
            'approved' => $employee->approved_at !== null,
            'account_status' => $account,
            'created_at' => optional($employee->created_at)->toIso8601String(),
        ];

        if ($compliance) {
            $card['document_compliant'] = $this->isCompliant($employee);
            $card['id_verified'] = (bool) $employee->id_verifi_doc;
            $card['address_verified'] = (bool) $employee->proof_address_verifi_doc;
            $card['bank_verified'] = (bool) $employee->bank_confi_verifi;
            $card['contract'] = $this->contractSummary($employee);
        }

        return $card;
    }

    private function showCompliance(Actor $actor, Employee $employee): bool
    {
        if ($actor->canReadAnyStaffDetail()) {
            return true;
        }

        return (int) $actor->user->id === (int) $employee->user_id;
    }

    private function assertCanSee(Actor $actor, int $employeeId): void
    {
        if ($actor->canReadAnyStaffDetail()) {
            return;
        }

        $ownId = (int) $actor->user->employee?->id;
        if ($ownId !== $employeeId) {
            throw new ToolException('This token can report only its own staff record.');
        }
    }

    private function compliantCount(bool $includePending): int
    {
        $query = Employee::query()
            ->where('id_verifi_doc', true)
            ->where('proof_address_verifi_doc', true)
            ->where('bank_confi_verifi', true);
        if (! $includePending) {
            $query->whereNotNull('approved_at');
        }

        return $query->count();
    }

    private function isCompliant(Employee $employee): bool
    {
        return (bool) $employee->id_verifi_doc
            && (bool) $employee->proof_address_verifi_doc
            && (bool) $employee->bank_confi_verifi;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function contractSummary(Employee $employee): ?array
    {
        if (! Schema::hasTable('employee_contracts')) {
            return null;
        }

        $contract = $employee->contracts()->orderByDesc('id')->first();
        if (! $contract) {
            return null;
        }

        $inForce = $contract->status === EmployeeContract::STATUS_ACCEPTED
            && $contract->approved_at
            && $contract->responded_at
            && empty($contract->archived_at);

        return [
            'reference' => $contract->reference,
            'status' => $contract->status,
            'contract_type' => $contract->contract_type,
            'pay_basis' => $contract->pay_basis ?? null,
            'effective_date' => optional($contract->effective_date)->toDateString(),
            'end_date' => optional($contract->end_date)->toDateString(),
            'in_force' => $inForce,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function performanceRow(Employee $employee): array
    {
        $userId = (int) $employee->user_id;
        $owned = Customer::query()->where('owner_user_id', $userId);
        $overdue = (clone $owned)
            ->whereNotNull('next_follow_up_at')
            ->where('next_follow_up_at', '<', now())
            ->whereNull('archived_at');

        $tasks = ['open' => 0, 'overdue' => 0, 'done' => 0];
        if (Schema::hasTable('crm_customer_tasks')) {
            $taskQuery = DB::table('crm_customer_tasks')->where('assigned_to_user_id', $userId);
            $tasks['open'] = (clone $taskQuery)->where('status', 'pending')->count();
            $tasks['overdue'] = (clone $taskQuery)->where('status', 'pending')->where('due_at', '<', now())->count();
            $tasks['done'] = (clone $taskQuery)->where('status', '!=', 'pending')->count();
        }

        $deals = ['count' => 0, 'revenue_ex_vat' => '0.00', 'gross_profit' => '0.00', 'amount_collected' => '0.00'];
        if (Schema::hasTable('crm_commission_deals')) {
            $dealQuery = DB::table('crm_commission_deals')->where(function ($q) use ($userId) {
                $q->where('originator_user_id', $userId)->orWhere('closer_user_id', $userId);
            });
            $deals['count'] = (clone $dealQuery)->count();
            $deals['revenue_ex_vat'] = $this->money((clone $dealQuery)->sum('revenue_ex_vat'));
            $deals['gross_profit'] = $this->money((clone $dealQuery)->sum('gross_profit'));
            $deals['amount_collected'] = $this->money((clone $dealQuery)->sum('amount_collected'));
        }

        $commission = '0.00';
        if (Schema::hasTable('crm_commission_events')) {
            $commission = $this->money(
                DB::table('crm_commission_events')
                    ->where('beneficiary_user_id', $userId)
                    ->where('status', 'payable')
                    ->sum('commission_amount')
            );
        }

        return [
            'employee_id' => $employee->id,
            'user_id' => $userId,
            'full_name' => $employee->full_name,
            'work_email' => $employee->email,
            'owned_leads' => (clone $owned)->where('status', 'lead')->count(),
            'owned_clients' => (clone $owned)->where('status', 'client')->count(),
            'expected_value' => $this->money((clone $owned)->sum('expected_value')),
            'overdue_follow_ups' => $overdue->count(),
            'tasks' => $tasks,
            'deals' => $deals,
            'commission_payable' => $commission,
        ];
    }

    private function money(mixed $value): string
    {
        return number_format((float) $value, 2, '.', '');
    }

    private function perPage(array $args): int
    {
        return min(max((int) ($args['per_page'] ?? 15), 1), 50);
    }
}
