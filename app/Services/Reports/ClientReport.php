<?php

namespace App\Services\Reports;

use App\Mcp\ToolException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Kayise\CustomerCrm\Models\Customer;

class ClientReport
{
    public const DEFINITION = 'Clients are people on the clients table. status is lead or client. pipeline_status is new, contacted, qualified, won, lost, or archived. expected_value is ZAR ex VAT. Companies are linked records, not the person row.';

    public function report(array $args): array
    {
        $perPage = min(max((int) ($args['per_page'] ?? 15), 1), 50);
        $page = max((int) ($args['page'] ?? 1), 1);

        if (! empty($args['id'])) {
            $customer = Customer::query()->with(['companies', 'owner'])->find((int) $args['id']);
            if (! $customer) {
                throw new ToolException('Client not found.');
            }

            return [
                'as_of' => now()->toIso8601String(),
                'environment' => app()->environment(),
                'currency' => 'ZAR',
                'definition' => self::DEFINITION,
                'data' => $this->present($customer, true),
            ];
        }

        $query = Customer::query()->active()->with(['companies', 'owner'])->orderByDesc('updated_at');
        $this->filter($query, $args);

        $total = (clone $query)->count();
        $rows = $query->forPage($page, $perPage)->get();

        return [
            'as_of' => now()->toIso8601String(),
            'environment' => app()->environment(),
            'currency' => 'ZAR',
            'definition' => self::DEFINITION,
            'summary' => $this->summary(),
            'data' => $rows->map(fn (Customer $customer) => $this->present($customer, false))->values()->all(),
            'meta' => ['total' => $total, 'page' => $page, 'per_page' => $perPage],
        ];
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<Customer>  $query
     * @param  array<string, mixed>  $args
     */
    private function filter($query, array $args): void
    {
        if (! empty($args['status'])) {
            if (! in_array($args['status'], [Customer::KIND_LEAD, Customer::KIND_CLIENT], true)) {
                throw new ToolException('status must be lead or client.');
            }
            $query->where('status', $args['status']);
        }

        if (! empty($args['pipeline_status'])) {
            if (! in_array($args['pipeline_status'], ['new', 'contacted', 'qualified', 'won', 'lost', 'archived'], true)) {
                throw new ToolException('pipeline_status is not a known stage.');
            }
            $query->where('pipeline_status', $args['pipeline_status']);
        }

        if (! empty($args['owner_user_id'])) {
            $query->where('owner_user_id', (int) $args['owner_user_id']);
        }

        if (! empty($args['q'])) {
            $like = '%'.str_replace(['%', '_'], '', (string) $args['q']).'%';
            $query->where(function ($inner) use ($like) {
                $inner->where('name', 'like', $like)
                    ->orWhere('surname', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('company', 'like', $like);
            });
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function summary(): array
    {
        $base = Customer::query()->active();
        $byStage = (clone $base)
            ->select('stage', DB::raw('SUM(expected_value) as total'))
            ->groupBy('stage')
            ->get()
            ->mapWithKeys(fn ($row) => [(string) ($row->stage ?: 'unset') => $this->money($row->total)])
            ->all();

        return [
            'records' => (clone $base)->count(),
            'leads' => (clone $base)->where('status', Customer::KIND_LEAD)->count(),
            'clients' => (clone $base)->where('status', Customer::KIND_CLIENT)->count(),
            'overdue_follow_ups' => (clone $base)->whereNotNull('next_follow_up_at')->where('next_follow_up_at', '<', now())->count(),
            'shared_to_kit' => (clone $base)->whereNotNull('kit_customer_id')->where('kit_customer_id', '!=', '')->count(),
            'expected_value_by_stage' => $byStage,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function present(Customer $customer, bool $detail): array
    {
        $row = [
            'id' => $customer->id,
            'name' => $customer->name,
            'surname' => $customer->surname,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'title' => $customer->title,
            'company' => $customer->company,
            'province' => $customer->province,
            'industry' => $customer->industry,
            'status' => $customer->status,
            'pipeline_status' => $customer->pipeline_status,
            'stage' => $customer->stage,
            'priority' => $customer->priority,
            'expected_value' => $this->money($customer->expected_value),
            'lead_source' => $customer->lead_source,
            'owner_user_id' => $customer->owner_user_id,
            'owner_name' => $customer->relationLoaded('owner') ? $customer->owner?->name : null,
            'next_follow_up_at' => optional($customer->next_follow_up_at)->toIso8601String(),
            'last_contacted_at' => optional($customer->last_contacted_at)->toIso8601String(),
            'converted_at' => optional($customer->converted_at)->toIso8601String(),
            'shared_to_kit' => filled($customer->kit_customer_id),
            'kit_shared_at' => optional($customer->kit_shared_at)->toIso8601String(),
            'archived_at' => optional($customer->archived_at)->toIso8601String(),
            'companies' => $customer->relationLoaded('companies')
                ? $customer->companies->map(fn ($company) => [
                    'id' => $company->id,
                    'name' => $company->name,
                    'role' => $company->pivot->role ?? null,
                    'is_primary' => (bool) ($company->pivot->is_primary ?? false),
                ])->values()->all()
                : [],
        ];

        if ($detail) {
            $row['address'] = $customer->address;
            $row['inquiry_subject'] = $customer->inquiry_subject;
            $row['inquiry_message'] = $customer->inquiry_message;
            $row['tags'] = $customer->tags ?? [];
            $row['notes'] = Schema::hasTable('crm_customer_notes')
                ? $customer->notes()->limit(5)->get()->map(fn ($note) => [
                    'id' => $note->id,
                    'content' => $note->content,
                    'created_at' => optional($note->created_at)->toIso8601String(),
                ])->all()
                : [];
            $row['open_tasks'] = Schema::hasTable('crm_customer_tasks')
                ? $customer->tasks()->where('status', 'pending')->limit(10)->get()->map(fn ($task) => [
                    'id' => $task->id,
                    'title' => $task->title,
                    'due_at' => optional($task->due_at)->toIso8601String(),
                    'assigned_to_user_id' => $task->assigned_to_user_id,
                ])->all()
                : [];
        }

        return $row;
    }

    private function money(mixed $value): string
    {
        return number_format((float) $value, 2, '.', '');
    }
}
