<?php

namespace App\Services\Mcp;

use App\Mcp\Actor;
use App\Mcp\ToolException;
use App\Models\Employee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Kayise\CustomerCrm\Models\CommissionDeal;
use Kayise\CustomerCrm\Models\CommissionEvent;
use Kayise\CustomerCrm\Services\CommissionService;
use RuntimeException;

/**
 * Website commission is the source KAYISE OS must use instead of its own commission module.
 */
class CommissionExport
{
    public const REPLACES = 'kayise-os.commission';

    public function __construct(private CommissionService $commissions)
    {
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    public function export(Actor $actor, array $args): array
    {
        $this->assertRead($actor);
        $page = $this->page($args);
        $perPage = $this->perPage($args);
        $filters = $this->readFilters($actor, $args);

        $deals = $this->onPage($page, fn () => $this->commissions->listDeals($filters['deals'], $perPage));
        $events = $this->onPage($page, fn () => $this->commissions->listEvents($filters['events'], $perPage));

        return $this->envelope([
            'definition' => 'Replace the KAYISE OS commission feature with this payload. Rates, splits, and amounts are already calculated. Do not run a second commission formula in OS.',
            'plan' => $this->commissions->planPublic(),
            'summaries' => $this->summaries($actor, $args),
            'deals' => collect($deals->items())->map(fn (CommissionDeal $deal) => $this->deal($deal))->values()->all(),
            'events' => collect($events->items())->map(fn (CommissionEvent $event) => $this->event($event))->values()->all(),
            'meta' => [
                'deals' => $this->meta($deals),
                'events' => $this->meta($events),
            ],
        ]);
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    public function createDeal(Actor $actor, array $args): array
    {
        if (! $actor->canMutateClients('clients.update')) {
            throw new ToolException('Forbidden.');
        }

        $payload = $this->dealInput($args);
        if (empty($args['confirmed'])) {
            return $this->preview('commission_create_deal', $payload);
        }

        try {
            $deal = $this->commissions->createDeal($payload, $actor->user->id);
        } catch (RuntimeException $e) {
            throw new ToolException($e->getMessage());
        }

        return $this->envelope([
            'wrote' => true,
            'definition' => 'Deal saved on KAYISE IT. Upsert this deal into the KAYISE OS commission screen and do not recalculate it.',
            'deal' => $this->deal($deal->load('events'), true),
        ]);
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    public function applyPayment(Actor $actor, array $args): array
    {
        if (! $actor->canMutateClients('clients.update')) {
            throw new ToolException('Forbidden.');
        }

        $id = (int) ($args['id'] ?? 0);
        if ($id < 1) {
            throw new ToolException('id is required.');
        }
        if (! isset($args['payment_amount']) || ! is_numeric($args['payment_amount']) || (float) $args['payment_amount'] < 0.01) {
            throw new ToolException('payment_amount must be at least 0.01.');
        }

        $payload = [
            'payment_amount' => (float) $args['payment_amount'],
            'payment_reference' => $args['payment_reference'] ?? null,
            'earned_at' => $args['earned_at'] ?? null,
        ];

        if (empty($args['confirmed'])) {
            return $this->preview('commission_apply_payment', ['id' => $id] + $payload);
        }

        try {
            $result = $this->commissions->applyPayment($id, $payload);
        } catch (RuntimeException $e) {
            throw new ToolException($e->getMessage());
        }

        return $this->envelope([
            'wrote' => true,
            'created' => (bool) $result['created'],
            'definition' => 'Payment applied on KAYISE IT. Replace the matching KAYISE OS deal and events with this result.',
            'deal' => $this->deal($result['deal']->load('events'), true),
            'events' => collect($result['events'])->map(fn (CommissionEvent $event) => $this->event($event))->values()->all(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    public function cancelDeal(Actor $actor, array $args): array
    {
        if (! $actor->canMutateClients('clients.update')) {
            throw new ToolException('Forbidden.');
        }

        $id = (int) ($args['id'] ?? 0);
        if ($id < 1) {
            throw new ToolException('id is required.');
        }
        if (empty($args['confirmed'])) {
            return $this->preview('commission_cancel_deal', ['id' => $id]);
        }

        try {
            $deal = $this->commissions->cancelDeal($id, $actor->user->id);
        } catch (RuntimeException $e) {
            throw new ToolException($e->getMessage());
        }

        return $this->envelope([
            'wrote' => true,
            'definition' => 'Deal cancelled on KAYISE IT. Mark the KAYISE OS copy cancelled and clawed back. Do not keep the old payable amounts.',
            'deal' => $this->deal($deal->load('events'), true),
        ]);
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function dealInput(array $args): array
    {
        foreach (['customer_id', 'revenue_ex_vat', 'delivery_cost'] as $required) {
            if (! isset($args[$required]) || $args[$required] === '') {
                throw new ToolException($required.' is required.');
            }
        }

        $types = config('customer_crm.commission.deal_types', []);
        $modes = config('customer_crm.commission.attribution_modes', []);
        if (! empty($args['deal_type']) && ! in_array($args['deal_type'], $types, true)) {
            throw new ToolException('deal_type is not a known commission type.');
        }
        if (! empty($args['attribution_mode']) && ! in_array($args['attribution_mode'], $modes, true)) {
            throw new ToolException('attribution_mode must be solo or split.');
        }
        if (isset($args['strategic_rate']) && $args['strategic_rate'] !== '' && $args['strategic_rate'] !== null) {
            $rate = (float) $args['strategic_rate'];
            if ($rate < 0.03 || $rate > 0.05) {
                throw new ToolException('strategic_rate must be between 0.03 and 0.05.');
            }
        }

        $payload = [
            'customer_id' => (int) $args['customer_id'],
            'revenue_ex_vat' => (float) $args['revenue_ex_vat'],
            'delivery_cost' => (float) $args['delivery_cost'],
        ];
        foreach (['deal_type', 'attribution_mode', 'title', 'kit_invoice_id', 'external_reference', 'deal_date', 'notes', 'strategic_rate', 'recurring_month', 'baseline_monthly_gp', 'gross_profit', 'amount_invoiced', 'originator_user_id', 'closer_user_id'] as $key) {
            if (array_key_exists($key, $args) && $args[$key] !== null && $args[$key] !== '') {
                $payload[$key] = $args[$key];
            }
        }

        return $payload;
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array{deals: array<string, mixed>, events: array<string, mixed>}
     */
    private function readFilters(Actor $actor, array $args): array
    {
        $deals = [];
        $events = [];
        if (! empty($args['customer_id'])) {
            $deals['customer_id'] = (int) $args['customer_id'];
        }
        if (! empty($args['deal_type'])) {
            $deals['deal_type'] = (string) $args['deal_type'];
        }
        if (! empty($args['status'])) {
            $deals['status'] = (string) $args['status'];
            $events['status'] = (string) $args['status'];
        }
        if (! empty($args['deal_id'])) {
            $events['deal_id'] = (int) $args['deal_id'];
        }

        $userId = ! empty($args['user_id']) ? (int) $args['user_id'] : null;
        if (! $this->seesAll($actor)) {
            if ($userId && $userId !== (int) $actor->user->id) {
                throw new ToolException('This token can export only its own commission.');
            }
            $userId = (int) $actor->user->id;
        }

        if ($userId) {
            $deals['beneficiary_user_id'] = $userId;
            $events['beneficiary_user_id'] = $userId;
        }

        return ['deals' => $deals, 'events' => $events];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return list<array<string, mixed>>
     */
    private function summaries(Actor $actor, array $args): array
    {
        if (! empty($args['user_id'])) {
            $userId = (int) $args['user_id'];
            if (! $this->seesAll($actor) && $userId !== (int) $actor->user->id) {
                throw new ToolException('This token can export only its own commission.');
            }

            return [$this->summaryRow($userId, null, null)];
        }

        if (! $this->seesAll($actor)) {
            return [$this->summaryRow((int) $actor->user->id, null, null)];
        }

        return Employee::query()
            ->whereNotNull('approved_at')
            ->whereNotNull('user_id')
            ->orderBy('first_name')
            ->get()
            ->map(fn (Employee $employee) => $this->summaryRow((int) $employee->user_id, $employee->full_name, $employee->email))
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function summaryRow(int $userId, ?string $name, ?string $email): array
    {
        $summary = $this->commissions->summaryForUser($userId);

        return [
            'beneficiary_user_id' => $userId,
            'full_name' => $name,
            'work_email' => $email,
            'payable' => $this->money($summary['payable'] ?? 0),
            'paid' => $this->money($summary['paid'] ?? 0),
            'earned_this_month' => $this->money($summary['earned_this_month'] ?? 0),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function deal(CommissionDeal $deal, bool $withEvents = false): array
    {
        $invoiced = (float) $deal->amount_invoiced;
        $collected = (float) $deal->amount_collected;
        $row = [
            'id' => $deal->id,
            'customer_id' => $deal->customer_id,
            'customer_name' => $deal->relationLoaded('customer') ? optional($deal->customer)->displayName() : null,
            'deal_type' => $deal->deal_type,
            'attribution_mode' => $deal->attribution_mode,
            'originator_user_id' => $deal->originator_user_id,
            'closer_user_id' => $deal->closer_user_id,
            'title' => $deal->title,
            'kit_invoice_id' => $deal->kit_invoice_id,
            'external_reference' => $deal->external_reference,
            'revenue_ex_vat' => $this->money($deal->revenue_ex_vat),
            'delivery_cost' => $this->money($deal->delivery_cost),
            'gross_profit' => $this->money($deal->gross_profit),
            'strategic_rate' => $deal->strategic_rate !== null ? (string) $deal->strategic_rate : null,
            'recurring_month' => $deal->recurring_month,
            'deal_date' => optional($deal->deal_date)->toDateString(),
            'status' => $deal->status,
            'amount_invoiced' => $this->money($invoiced),
            'amount_collected' => $this->money($collected),
            'collection_pct' => $invoiced > 0 ? $this->money(($collected / $invoiced) * 100) : '0.00',
            'rate_snapshot' => $deal->rate_snapshot,
            'notes' => $deal->notes,
            'created_at' => optional($deal->created_at)->toIso8601String(),
        ];

        if ($withEvents) {
            $deal->loadMissing('events');
            $row['events'] = $deal->events->map(fn (CommissionEvent $event) => $this->event($event))->values()->all();
        }

        return $row;
    }

    /**
     * @return array<string, mixed>
     */
    private function event(CommissionEvent $event): array
    {
        return [
            'id' => $event->id,
            'deal_id' => $event->deal_id,
            'beneficiary_user_id' => $event->beneficiary_user_id,
            'role' => $event->role,
            'payment_reference' => $event->payment_reference,
            'payment_amount' => $this->money($event->payment_amount),
            'gross_profit_slice' => $this->money($event->gross_profit_slice),
            'rate_applied' => $event->rate_applied !== null ? (string) $event->rate_applied : null,
            'commission_amount' => $this->money($event->commission_amount),
            'status' => $event->status,
            'earned_at' => optional($event->earned_at)->toIso8601String(),
        ];
    }

    /**
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>
     */
    private function envelope(array $body): array
    {
        return array_merge([
            'source' => 'kayise-it',
            'replaces' => self::REPLACES,
            'override' => true,
            'as_of' => now()->toIso8601String(),
            'environment' => app()->environment(),
            'currency' => 'ZAR',
            'vat_exclusive' => true,
        ], $body);
    }

    /**
     * @param  array<string, mixed>  $fields
     * @return array<string, mixed>
     */
    private function preview(string $action, array $fields): array
    {
        return $this->envelope([
            'confirmed' => false,
            'wrote' => false,
            'action' => $action,
            'definition' => 'Nothing was saved. Call again with confirmed=true. KAYISE OS must wait for that saved payload before replacing its commission row.',
            'fields' => $fields,
        ]);
    }

    private function seesAll(Actor $actor): bool
    {
        return $actor->machine || $actor->user->hasStaffPermission('clients.update');
    }

    private function assertRead(Actor $actor): void
    {
        if (! $actor->allows('crm:read')) {
            throw new ToolException('Forbidden.');
        }
    }

    /**
     * @param  array<string, mixed>  $args
     */
    private function page(array $args): int
    {
        return max((int) ($args['page'] ?? 1), 1);
    }

    /**
     * @param  array<string, mixed>  $args
     */
    private function perPage(array $args): int
    {
        return min(max((int) ($args['per_page'] ?? 50), 1), 50);
    }

    /**
     * @template T of LengthAwarePaginator
     * @param  callable(): T  $query
     * @return T
     */
    private function onPage(int $page, callable $query): LengthAwarePaginator
    {
        $request = request();
        $previous = $request->input('page');
        $request->merge(['page' => $page]);
        try {
            return $query();
        } finally {
            $request->merge(['page' => $previous]);
        }
    }

    /**
     * @return array{total: int, page: int, per_page: int}
     */
    private function meta(LengthAwarePaginator $page): array
    {
        return [
            'total' => $page->total(),
            'page' => $page->currentPage(),
            'per_page' => $page->perPage(),
        ];
    }

    private function money(mixed $value): string
    {
        return number_format((float) $value, 2, '.', '');
    }
}
