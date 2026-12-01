<?php

namespace Kayise\CustomerCrm\Services;

use App\Services\KitAccounting\KitAccountingClient;
use App\Services\KitAccounting\KitAccountingRequestException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Kayise\CustomerCrm\Models\Customer;
use Kayise\CustomerCrm\Models\CustomerActivity;
use Kayise\CustomerCrm\Models\CustomerAudit;
use Kayise\CustomerCrm\Models\CustomerNote;
use Kayise\CustomerCrm\Models\CustomerTask;

/**
 * Single source of truth for CRM create/update/pipeline/convert.
 */
class CustomerService
{
    public function __construct(
        protected ?KitAccountingClient $kit = null
    ) {
        $this->kit = $kit ?? (app()->bound(KitAccountingClient::class) ? app(KitAccountingClient::class) : null);
    }

    /**
     * @param  array{name: string, email: string, subject?: string, message?: string, phone?: string, company?: string, lead_source?: string}  $payload
     */
    public function captureInquiry(array $payload): Customer
    {
        $email = strtolower(trim((string) ($payload['email'] ?? '')));
        $fullName = trim((string) ($payload['name'] ?? ''));
        $parts = preg_split('/\s+/', $fullName, 2) ?: [];
        $first = $parts[0] ?? $fullName;
        $last = $parts[1] ?? '';
        $subject = trim((string) ($payload['subject'] ?? ''));
        $body = trim((string) ($payload['message'] ?? ''));
        $note = trim($subject.($subject !== '' && $body !== '' ? "\n" : '').$body);

        $customer = $email !== ''
            ? Customer::query()->whereRaw('LOWER(email) = ?', [$email])->first()
            : null;

        if (! $customer) {
            $customer = new Customer;
            $customer->email = $email !== '' ? $email : null;
            $customer->status = Customer::KIND_LEAD;
            $customer->pipeline_status = Customer::PIPELINE_NEW;
            $customer->stage = 'New';
            $customer->priority = 'medium';
            $customer->lead_source = $payload['lead_source'] ?? 'website';
        }

        if (! filled($customer->name) && $first !== '') {
            $customer->name = $first;
        }
        if (! filled($customer->surname) && $last !== '') {
            $customer->surname = $last;
        }
        if (! filled($customer->phone) && ! empty($payload['phone'])) {
            $customer->phone = $payload['phone'];
        }
        if (! filled($customer->company) && ! empty($payload['company'])) {
            $customer->company = $payload['company'];
        }
        if ($subject !== '') {
            $customer->inquiry_subject = $subject;
        }
        if ($note !== '') {
            $customer->inquiry_message = trim((string) $customer->inquiry_message.($customer->inquiry_message ? "\n\n" : '').$note);
        }
        if ($customer->status !== Customer::KIND_CLIENT) {
            $customer->status = Customer::KIND_LEAD;
            if (! $customer->pipeline_status) {
                $customer->pipeline_status = Customer::PIPELINE_NEW;
                $customer->stage = 'New';
            }
        }

        $customer->save();

        if ($note !== '') {
            $this->addNote($customer, $note, null);
            $this->logActivity($customer, 'email', 'Inbound inquiry captured', null, [
                'subject' => $subject,
            ]);
        }

        return $customer->fresh();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function upsert(array $data, ?int $actorUserId = null): Customer
    {
        $email = isset($data['email']) ? strtolower(trim((string) $data['email'])) : null;
        $externalKitLeadId = $data['kit_lead_id'] ?? null;

        $customer = null;
        if ($externalKitLeadId) {
            $customer = Customer::withTrashed()->where('kit_lead_id', $externalKitLeadId)->first();
        }
        if (! $customer && $email) {
            $customer = Customer::query()->whereRaw('LOWER(email) = ?', [$email])->first();
        }
        if (! $customer && ! empty($data['id'])) {
            $customer = Customer::query()->find((int) $data['id']);
        }

        $created = ! $customer;
        if (! $customer) {
            $customer = new Customer;
            $customer->status = $data['status'] ?? Customer::KIND_LEAD;
            $customer->pipeline_status = $data['pipeline_status'] ?? Customer::PIPELINE_NEW;
            $customer->stage = $data['stage'] ?? 'New';
            $customer->priority = $data['priority'] ?? 'medium';
            $customer->lead_source = $data['lead_source'] ?? 'manual';
        }

        $this->fillCustomer($customer, $data);
        if ($email !== null) {
            $customer->email = $email;
        }
        $customer->save();

        $this->syncCompanyLinkFromPayload($customer, $data);

        $this->audit($customer, $created ? 'created' : 'updated', $data, $actorUserId);
        $this->logActivity(
            $customer,
            'system',
            $created ? 'Customer record created' : 'Customer record updated',
            $actorUserId
        );

        return $customer->fresh(['companies']);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function list(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = $this->filteredQuery($filters)->orderByDesc('updated_at');

        return $query->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function filteredQuery(array $filters = []): Builder
    {
        $query = Customer::query()->active();

        if (($filters['include_archived'] ?? false) === true) {
            $query = Customer::query();
        }

        if (! empty($filters['status']) && in_array($filters['status'], [Customer::KIND_LEAD, Customer::KIND_CLIENT], true)) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['pipeline_status'])) {
            $query->where('pipeline_status', $filters['pipeline_status']);
        }

        if (! empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (! empty($filters['owner_user_id'])) {
            $query->where('owner_user_id', (int) $filters['owner_user_id']);
        }

        if (! empty($filters['lead_source'])) {
            $query->where('lead_source', $filters['lead_source']);
        }

        if (! empty($filters['q'])) {
            $q = '%'.strtolower(trim((string) $filters['q'])).'%';
            $query->where(function (Builder $inner) use ($q) {
                $inner->whereRaw('LOWER(email) like ?', [$q])
                    ->orWhereRaw('LOWER(company) like ?', [$q])
                    ->orWhereRaw('LOWER(name) like ?', [$q])
                    ->orWhereRaw('LOWER(surname) like ?', [$q])
                    ->orWhereExists(function ($sub) use ($q) {
                        $sub->select(DB::raw(1))
                            ->from('crm_company_representatives as r')
                            ->join('crm_companies as c', 'c.id', '=', 'r.company_id')
                            ->whereColumn('r.customer_id', 'clients.id')
                            ->whereNull('c.deleted_at')
                            ->whereRaw('LOWER(c.name) like ?', [$q]);
                    });
            });
        }

        if (($filters['unassigned'] ?? false) === true) {
            $query->whereNull('owner_user_id');
        }

        return $query;
    }

    public function findOrFail(int $id): Customer
    {
        return Customer::query()->findOrFail($id);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Customer $customer, array $data, ?int $actorUserId = null): Customer
    {
        $before = $customer->only(array_keys($data));
        $this->fillCustomer($customer, $data);
        $customer->save();
        $this->syncCompanyLinkFromPayload($customer, $data);
        $this->audit($customer, 'updated', ['before' => $before, 'after' => $data], $actorUserId);

        return $customer->fresh(['companies']);
    }

    public function softDelete(Customer $customer, ?int $actorUserId = null): void
    {
        $customer->delete();
        $this->audit($customer, 'deleted', [], $actorUserId);
    }

    public function setPipelineStage(Customer $customer, string $pipelineStatus, ?string $stage = null, ?int $actorUserId = null): Customer
    {
        $allowed = config('customer_crm.pipeline_statuses', []);
        if (! in_array($pipelineStatus, $allowed, true)) {
            throw new \InvalidArgumentException('Invalid pipeline status.');
        }

        $from = $customer->pipeline_status;
        $customer->pipeline_status = $pipelineStatus;
        $customer->stage = $stage ?: ucfirst($pipelineStatus);

        if ($pipelineStatus === Customer::PIPELINE_WON && $customer->status !== Customer::KIND_CLIENT) {
            $customer->status = Customer::KIND_CLIENT;
            $customer->converted_at = $customer->converted_at ?? now();
        }

        if ($pipelineStatus === Customer::PIPELINE_ARCHIVED) {
            $customer->archived_at = $customer->archived_at ?? now();
        }

        $customer->save();

        $this->logActivity($customer, 'status_change', "Pipeline {$from} → {$pipelineStatus}", $actorUserId, [
            'from' => $from,
            'to' => $pipelineStatus,
        ]);
        $this->audit($customer, 'pipeline_stage', ['from' => $from, 'to' => $pipelineStatus], $actorUserId);

        return $customer->fresh();
    }

    public function assign(Customer $customer, ?int $ownerUserId, ?int $actorUserId = null): Customer
    {
        $from = $customer->owner_user_id;
        $customer->owner_user_id = $ownerUserId;
        $customer->save();

        $this->logActivity($customer, 'assignment', 'Owner assigned', $actorUserId, [
            'from' => $from,
            'to' => $ownerUserId,
        ]);
        $this->audit($customer, 'assigned', ['from' => $from, 'to' => $ownerUserId], $actorUserId);

        return $customer->fresh();
    }

    public function archive(Customer $customer, ?string $reason = null, ?int $actorUserId = null): Customer
    {
        $customer->archived_at = now();
        $customer->archive_reason = $reason;
        $customer->pipeline_status = Customer::PIPELINE_ARCHIVED;
        $customer->stage = 'Archived';
        $customer->save();

        $this->logActivity($customer, 'system', 'Archived', $actorUserId, ['reason' => $reason]);
        $this->audit($customer, 'archived', ['reason' => $reason], $actorUserId);

        return $customer->fresh();
    }

    public function restoreArchive(Customer $customer, ?int $actorUserId = null): Customer
    {
        $customer->archived_at = null;
        $customer->archive_reason = null;
        if ($customer->pipeline_status === Customer::PIPELINE_ARCHIVED) {
            $customer->pipeline_status = $customer->isConvertedClient()
                ? Customer::PIPELINE_WON
                : Customer::PIPELINE_NEW;
            $customer->stage = $customer->isConvertedClient() ? 'Won' : 'New';
        }
        $customer->save();

        $this->audit($customer, 'restored', [], $actorUserId);

        return $customer->fresh();
    }

    public function convertFromSale(?int $customerId, ?string $customerName): ?Customer
    {
        $customer = $customerId ? Customer::find($customerId) : null;

        if (! $customer && filled($customerName)) {
            $customer = $this->findByName((string) $customerName);
        }

        if (! $customer && filled($customerName)) {
            $customer = $this->createFromSaleName((string) $customerName);
        }

        if ($customer) {
            $customer->markAsClient();
            $this->logActivity($customer, 'conversion', 'Converted from staff sale', null);

            return $customer->fresh();
        }

        return null;
    }

    /**
     * Convert lead → client and optionally push AR stub to Kit Accounting.
     *
     * @return array{customer: Customer, kit: array<string, mixed>|null}
     */
    public function convertToClient(Customer $customer, bool $shareToKit = true, ?int $actorUserId = null): array
    {
        $customer->markAsClient();
        $this->logActivity($customer, 'conversion', 'Converted to client', $actorUserId);
        $this->audit($customer, 'converted', [], $actorUserId);

        $kit = null;
        if ($shareToKit && filled($customer->email) && $this->kit) {
            try {
                $kit = $this->shareToKit($customer);
            } catch (KitAccountingRequestException $e) {
                $kit = ['error' => $e->getMessage(), 'code' => $e->errorCode];
            }
        }

        return [
            'customer' => $customer->fresh(),
            'kit' => $kit,
        ];
    }

    /**
     * @return array{created: bool, customer: array<string, mixed>, kit_customer_id: string|null}
     */
    public function shareToKit(Customer $customer): array
    {
        if (! $this->kit) {
            throw new KitAccountingRequestException('Kit Accounting client is not available.');
        }
        if (! filled($customer->email)) {
            throw new KitAccountingRequestException('Customer email is required before sharing to Kit.');
        }

        $result = $this->kit->shareClient($customer);

        $kitId = (string) ($result['customer']['_id'] ?? $result['customer']['id'] ?? '');
        if ($kitId !== '') {
            $customer->kit_customer_id = $kitId;
            $customer->kit_shared_at = now();
            $customer->save();
        }

        $this->logActivity($customer, 'conversion', 'Shared to Kit Accounting AR', null, [
            'kit_customer_id' => $kitId,
        ]);

        return [
            'created' => $result['created'],
            'customer' => $result['customer'],
            'kit_customer_id' => $customer->kit_customer_id,
        ];
    }

    public function addNote(Customer $customer, string $content, ?int $actorUserId = null): CustomerNote
    {
        $note = $customer->notes()->create([
            'content' => $content,
            'created_by_user_id' => $actorUserId,
        ]);
        $this->logActivity($customer, 'note', 'Note added', $actorUserId);

        return $note;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function addTask(Customer $customer, array $data, ?int $actorUserId = null): CustomerTask
    {
        $task = $customer->tasks()->create([
            'title' => $data['title'],
            'due_at' => $data['due_at'],
            'status' => $data['status'] ?? 'pending',
            'assigned_to_user_id' => $data['assigned_to_user_id'] ?? $customer->owner_user_id,
            'created_by_user_id' => $actorUserId,
            'snoozed_until' => $data['snoozed_until'] ?? null,
        ]);

        $this->logActivity($customer, 'system', 'Task created: '.$task->title, $actorUserId);

        return $task;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateTask(CustomerTask $task, array $data, ?int $actorUserId = null): CustomerTask
    {
        $task->fill(array_intersect_key($data, array_flip([
            'title', 'due_at', 'status', 'assigned_to_user_id', 'snoozed_until',
        ])));
        $task->save();

        return $task->fresh();
    }

    /**
     * @param  array<string, mixed>  $metadata
     */
    public function logActivity(
        Customer $customer,
        string $type,
        string $description,
        ?int $actorUserId = null,
        array $metadata = []
    ): CustomerActivity {
        return $customer->activities()->create([
            'type' => $type,
            'description' => $description,
            'created_by_user_id' => $actorUserId,
            'made_at' => now(),
            'metadata' => $metadata ?: null,
        ]);
    }

    public function setFollowUp(Customer $customer, $at, ?int $actorUserId = null): Customer
    {
        $customer->next_follow_up_at = $at;
        $customer->save();
        $this->logActivity($customer, 'system', 'Follow-up scheduled', $actorUserId, [
            'next_follow_up_at' => optional($customer->next_follow_up_at)->toIso8601String(),
        ]);

        return $customer->fresh();
    }

    /**
     * @return array{total: int, leads: int, clients: int, by_pipeline: array<string, int>, overdue_follow_ups: int}
     */
    public function metricsSummary(): array
    {
        $base = Customer::query()->active();

        $byPipeline = (clone $base)
            ->select('pipeline_status', DB::raw('count(*) as aggregate'))
            ->groupBy('pipeline_status')
            ->pluck('aggregate', 'pipeline_status')
            ->all();

        return [
            'total' => (clone $base)->count(),
            'leads' => (clone $base)->leads()->count(),
            'clients' => (clone $base)->converted()->count(),
            'by_pipeline' => $byPipeline,
            'overdue_follow_ups' => (clone $base)
                ->whereNotNull('next_follow_up_at')
                ->where('next_follow_up_at', '<', now())
                ->where('status', Customer::KIND_LEAD)
                ->count(),
        ];
    }

    public function findByName(string $name): ?Customer
    {
        $name = trim($name);
        if ($name === '') {
            return null;
        }

        if (filter_var($name, FILTER_VALIDATE_EMAIL)) {
            return Customer::query()->whereRaw('LOWER(email) = ?', [strtolower($name)])->first();
        }

        return Customer::query()
            ->where(function ($query) use ($name) {
                $query->whereRaw('LOWER(company) = ?', [strtolower($name)])
                    ->orWhereRaw("LOWER(TRIM(CONCAT(COALESCE(name,''), ' ', COALESCE(surname,'')))) = ?", [strtolower($name)])
                    ->orWhereRaw('LOWER(name) = ?', [strtolower($name)]);
            })
            ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', [Customer::KIND_LEAD])
            ->first();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function fillCustomer(Customer $customer, array $data): void
    {
        $map = [
            'first_name' => 'name',
            'last_name' => 'surname',
            'contact_person' => null, // handled below
            'company_name' => 'company',
            'company' => 'company',
            'phone' => 'phone',
            'address' => 'address',
            'province' => 'province',
            'state' => 'province',
            'title' => 'title',
            'industry' => 'industry',
            'lead_source' => 'lead_source',
            'status' => 'status',
            'pipeline_status' => 'pipeline_status',
            'stage' => 'stage',
            'priority' => 'priority',
            'expected_value' => 'expected_value',
            'owner_user_id' => 'owner_user_id',
            'user_id' => 'user_id',
            'inquiry_subject' => 'inquiry_subject',
            'inquiry_message' => 'inquiry_message',
            'tags' => 'tags',
            'qualification' => 'qualification',
            'kit_lead_id' => 'kit_lead_id',
            'kit_customer_id' => 'kit_customer_id',
            'next_follow_up_at' => 'next_follow_up_at',
            'last_contacted_at' => 'last_contacted_at',
        ];

        foreach ($map as $input => $column) {
            if ($column === null || ! array_key_exists($input, $data)) {
                continue;
            }
            $customer->{$column} = $data[$input];
        }

        if (array_key_exists('name', $data) && ! array_key_exists('first_name', $data)) {
            $customer->name = $data['name'];
        }
        if (array_key_exists('surname', $data) && ! array_key_exists('last_name', $data)) {
            $customer->surname = $data['surname'];
        }

        if (! empty($data['contact_person']) && ! array_key_exists('first_name', $data) && ! array_key_exists('name', $data)) {
            $parts = preg_split('/\s+/', trim((string) $data['contact_person']), 2) ?: [];
            $customer->name = $parts[0] ?? $data['contact_person'];
            $customer->surname = $parts[1] ?? null;
        }

        if ($customer->status === Customer::KIND_CLIENT && ! $customer->converted_at) {
            $customer->converted_at = now();
            $customer->pipeline_status = $customer->pipeline_status ?: Customer::PIPELINE_WON;
            $customer->stage = $customer->stage ?: 'Won';
        }

        if ($customer->status === Customer::KIND_LEAD && ! $customer->pipeline_status) {
            $customer->pipeline_status = Customer::PIPELINE_NEW;
            $customer->stage = $customer->stage ?: 'New';
        }
    }

    protected function createFromSaleName(string $name): Customer
    {
        $parts = preg_split('/\s+/', trim($name), 2) ?: [];

        return Customer::create([
            'name' => $parts[0] ?? $name,
            'surname' => $parts[1] ?? null,
            'company' => $name,
            'status' => Customer::KIND_CLIENT,
            'pipeline_status' => Customer::PIPELINE_WON,
            'stage' => 'Won',
            'priority' => 'medium',
            'lead_source' => 'sale',
            'converted_at' => now(),
        ]);
    }

    /**
     * When a company name is present on an individual payload, ensure a real
     * crm_companies row and representative link (clients.company stays denormalized).
     *
     * @param  array<string, mixed>  $data
     */
    protected function syncCompanyLinkFromPayload(Customer $customer, array $data): void
    {
        $partyType = $data['party_type'] ?? $data['customer_type'] ?? null;
        if ($partyType === 'company') {
            // Company create path belongs in CompanyService; skip here.
            return;
        }

        $companyName = $data['company_name'] ?? $data['company'] ?? $customer->company;
        $companyName = is_string($companyName) ? trim($companyName) : '';
        if ($companyName === '') {
            return;
        }

        if (! app()->bound(CompanyService::class) && ! class_exists(CompanyService::class)) {
            return;
        }

        /** @var CompanyService $companies */
        $companies = app(CompanyService::class);
        $companies->findOrCreateForCustomer($customer, $companyName, [
            'status' => $customer->status === Customer::KIND_CLIENT
                ? \Kayise\CustomerCrm\Models\Company::KIND_CLIENT
                : \Kayise\CustomerCrm\Models\Company::KIND_LEAD,
            'registration_number' => $data['registration_number'] ?? null,
            'vat_number' => $data['vat_number'] ?? null,
            'address' => $data['address'] ?? $customer->address,
            'province' => $data['province'] ?? $data['state'] ?? $customer->province,
            'industry' => $data['industry'] ?? $customer->industry,
        ]);
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    protected function audit(Customer $customer, string $action, array $changes, ?int $actorUserId): void
    {
        CustomerAudit::query()->create([
            'customer_id' => $customer->id,
            'action' => $action,
            'changes' => $changes ?: null,
            'created_by_user_id' => $actorUserId,
        ]);
    }
}
