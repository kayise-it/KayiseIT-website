<?php

namespace App\Services\Mcp;

use App\Mcp\Actor;
use App\Mcp\ToolException;
use App\Services\Reports\ClientReport;
use Kayise\CustomerCrm\Models\Customer;
use Kayise\CustomerCrm\Services\CustomerService;

class ClientWriter
{
    public function __construct(
        private CustomerService $customers,
        private ClientReport $report,
    ) {
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    public function create(Actor $actor, array $args): array
    {
        if (! $actor->canMutateClients('clients.create')) {
            throw new ToolException('Forbidden.');
        }

        $data = $this->validated($args, true);
        if (empty($args['confirmed'])) {
            return $this->preview('client_create', $data);
        }

        $customer = $this->customers->upsert($data, $actor->user->id);

        return [
            'wrote' => true,
            'data' => $this->report->report(['id' => $customer->id])['data'],
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    public function update(Actor $actor, array $args): array
    {
        if (! $actor->canMutateClients('clients.update')) {
            throw new ToolException('Forbidden.');
        }

        $id = (int) ($args['id'] ?? 0);
        $customer = Customer::query()->find($id);
        if (! $customer) {
            throw new ToolException('Client not found.');
        }

        $data = $this->validated($args, false);
        $data['id'] = $id;
        if (! empty($data['email'])) {
            $taken = Customer::query()
                ->whereRaw('LOWER(email) = ?', [$data['email']])
                ->where('id', '!=', $id)
                ->exists();
            if ($taken) {
                throw new ToolException('That email belongs to another client.');
            }
        }

        if (empty($args['confirmed'])) {
            return $this->preview('client_update', $data);
        }

        $this->customers->upsert($data, $actor->user->id);

        return [
            'wrote' => true,
            'data' => $this->report->report(['id' => $id])['data'],
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    public function archive(Actor $actor, array $args): array
    {
        if (! $actor->canMutateClients('clients.update')) {
            throw new ToolException('Forbidden.');
        }

        $customer = Customer::query()->find((int) ($args['id'] ?? 0));
        if (! $customer) {
            throw new ToolException('Client not found.');
        }

        $reason = isset($args['reason']) ? trim((string) $args['reason']) : null;
        if (empty($args['confirmed'])) {
            return $this->preview('client_archive', [
                'id' => $customer->id,
                'email' => $customer->email,
                'reason' => $reason,
            ]);
        }

        $this->customers->archive($customer, $reason ?: null, $actor->user->id);

        return [
            'wrote' => true,
            'data' => $this->report->report(['id' => $customer->id])['data'],
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function validated(array $args, bool $creating): array
    {
        $data = [];
        foreach (['first_name', 'last_name', 'email', 'phone', 'company', 'address', 'province', 'title', 'industry', 'lead_source', 'status', 'pipeline_status', 'stage', 'priority'] as $key) {
            if (array_key_exists($key, $args) && $args[$key] !== null && $args[$key] !== '') {
                $data[$key] = is_string($args[$key]) ? trim($args[$key]) : $args[$key];
            }
        }

        if ($creating && empty($data['first_name'])) {
            throw new ToolException('first_name is required.');
        }
        if ($creating && empty($data['email'])) {
            throw new ToolException('email is required.');
        }
        if (! empty($data['email']) && ! filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new ToolException('email is not valid.');
        }
        if (! empty($data['email'])) {
            $data['email'] = strtolower($data['email']);
        }
        if (! empty($data['status']) && ! in_array($data['status'], ['lead', 'client'], true)) {
            throw new ToolException('status must be lead or client.');
        }
        if (! empty($data['pipeline_status']) && ! in_array($data['pipeline_status'], ['new', 'contacted', 'qualified', 'won', 'lost', 'archived'], true)) {
            throw new ToolException('pipeline_status is not a known stage.');
        }
        if (! empty($data['priority']) && ! in_array($data['priority'], ['low', 'medium', 'high'], true)) {
            throw new ToolException('priority must be low, medium, or high.');
        }
        if (array_key_exists('expected_value', $args) && $args['expected_value'] !== null && $args['expected_value'] !== '') {
            if (! is_numeric($args['expected_value'])) {
                throw new ToolException('expected_value must be a number.');
            }
            $data['expected_value'] = number_format((float) $args['expected_value'], 2, '.', '');
        }
        if (! empty($args['owner_user_id'])) {
            $data['owner_user_id'] = (int) $args['owner_user_id'];
        }
        if (! empty($args['next_follow_up_at'])) {
            $data['next_follow_up_at'] = $args['next_follow_up_at'];
        }
        if (isset($args['tags']) && is_array($args['tags'])) {
            $data['tags'] = array_values($args['tags']);
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function preview(string $action, array $data): array
    {
        return [
            'confirmed' => false,
            'wrote' => false,
            'action' => $action,
            'definition' => 'Nothing was saved. Call again with confirmed=true to write this record.',
            'fields' => $data,
        ];
    }
}
