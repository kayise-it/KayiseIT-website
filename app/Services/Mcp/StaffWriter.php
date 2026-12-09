<?php

namespace App\Services\Mcp;

use App\Helpers\StaffEmailHelper;
use App\Mcp\Actor;
use App\Mcp\ToolException;
use App\Models\Employee;
use App\Models\JobTitle;
use App\Services\Reports\StaffReport;
use App\Services\StaffAccountProvisioner;
use Illuminate\Support\Facades\Validator;

class StaffWriter
{
    public function __construct(
        private StaffReport $report,
        private StaffAccountProvisioner $accounts,
    ) {
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    public function create(Actor $actor, array $args): array
    {
        if (! $actor->allows('staff:write')) {
            throw new ToolException('Forbidden.');
        }

        $data = $this->validate($args, null);
        if (empty($args['confirmed'])) {
            return $this->preview('staff_create', $data);
        }

        $employee = new Employee;
        $this->fill($employee, $data);
        $employee->email = StaffEmailHelper::fromFirstName($data['first_name']);
        $employee->approved_at = $actor->user->isSuperAdmin() ? now() : null;
        $employee->save();
        StaffEmailHelper::assignWorkEmail($employee->fresh());
        $this->accounts->provision($employee->fresh());

        return [
            'wrote' => true,
            'data' => $this->report->present($employee->fresh(), true),
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    public function update(Actor $actor, array $args): array
    {
        if (! $actor->allows('staff:write')) {
            throw new ToolException('Forbidden.');
        }

        $employee = Employee::query()->find((int) ($args['id'] ?? 0));
        if (! $employee) {
            throw new ToolException('Staff member not found.');
        }

        $data = $this->validate($args, $employee);
        if (empty($args['confirmed'])) {
            return $this->preview('staff_update', ['id' => $employee->id] + $data);
        }

        $this->fill($employee, $data);
        $employee->save();
        if (! empty($data['first_name'])) {
            StaffEmailHelper::assignWorkEmail($employee->fresh());
        }

        return [
            'wrote' => true,
            'data' => $this->report->present($employee->fresh(), true),
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function validate(array $args, ?Employee $existing): array
    {
        $rules = [
            'first_name' => [$existing ? 'sometimes' : 'required', 'string', 'max:255'],
            'last_name' => [$existing ? 'sometimes' : 'required', 'string', 'max:255'],
            'phone' => [$existing ? 'sometimes' : 'required', 'string', 'max:255'],
            'address' => [$existing ? 'sometimes' : 'required', 'string', 'max:255'],
            'province' => [$existing ? 'sometimes' : 'required', 'string', 'max:255'],
            'personal_email' => ['nullable', 'email', 'max:255'],
            'job_title_id' => ['nullable', 'integer', 'exists:job_titles,id'],
            'manager_id' => ['nullable', 'integer', 'exists:employees,id'],
            'ID_number' => ['nullable', 'digits:13', 'unique:employees,ID_number'.($existing ? ','.$existing->id : '')],
            'date_of_birth' => ['nullable', 'date'],
            'id_verifi_doc' => ['nullable', 'boolean'],
            'proof_address_verifi_doc' => ['nullable', 'boolean'],
            'bank_confi_verifi' => ['nullable', 'boolean'],
        ];

        $validator = Validator::make($args, $rules);
        if ($validator->fails()) {
            throw new ToolException($validator->errors()->first());
        }

        $data = $validator->validated();
        if (! empty($data['job_title_id'])) {
            $title = JobTitle::query()->find($data['job_title_id']);
            $data['job_title'] = $title?->name;
        }
        if (! empty($data['ID_number']) && empty($data['date_of_birth'])) {
            $dob = Employee::birthDateFromId($data['ID_number']);
            if ($dob) {
                $data['date_of_birth'] = $dob->toDateString();
            }
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function fill(Employee $employee, array $data): void
    {
        foreach (['first_name', 'last_name', 'phone', 'address', 'province', 'personal_email', 'job_title_id', 'job_title', 'manager_id', 'ID_number', 'date_of_birth', 'id_verifi_doc', 'proof_address_verifi_doc', 'bank_confi_verifi'] as $field) {
            if (array_key_exists($field, $data)) {
                $employee->{$field} = $data[$field];
            }
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function preview(string $action, array $data): array
    {
        $fields = $data;
        if (array_key_exists('ID_number', $fields)) {
            $fields['ID_number'] = $fields['ID_number'] ? 'provided' : null;
        }
        if (array_key_exists('address', $fields)) {
            $fields['address'] = $fields['address'] ? 'provided' : null;
        }
        if (array_key_exists('date_of_birth', $fields)) {
            unset($fields['date_of_birth']);
            $fields['date_of_birth'] = 'provided';
        }
        if (array_key_exists('personal_email', $fields)) {
            $fields['personal_email'] = $fields['personal_email'] ? 'provided' : null;
        }

        return [
            'confirmed' => false,
            'wrote' => false,
            'action' => $action,
            'definition' => 'Nothing was saved. ID number, date of birth, home address, and personal email are stored on confirm and are not returned. Call again with confirmed=true.',
            'fields' => $fields,
        ];
    }
}
