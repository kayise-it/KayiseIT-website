<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\ClientResource;
use App\Models\Client;
use App\Services\KitAccounting\KitAccountingClient;
use App\Services\KitAccounting\KitAccountingRequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Legacy Sanctum clients CRUD (compatibility for KAYISE OS / older callers).
 *
 * Prefer `/api/v1/customer-crm/*` (staff) and `/api/v1/integrations/customer-crm/*` (M2M).
 * Do not add new CRM features here — extend customer_crm instead.
 */
class ClientApiController extends ApiController
{
    public function index(Request $request)
    {
        $this->authorizeClients($request);

        $query = Client::query()->orderByDesc('updated_at');

        $status = $request->query('status');
        if ($status === Client::STATUS_LEAD) {
            $query->leads();
        } elseif ($status === Client::STATUS_CLIENT) {
            $query->converted();
        }

        return ClientResource::collection($query->paginate($this->perPage($request)));
    }

    public function show(Request $request, int $id)
    {
        $this->authorizeClientsRead($request);

        $client = Client::query()->where('id', $id)->firstOrFail();

        return new ClientResource($client);
    }

    public function store(Request $request)
    {
        $this->authorizeClientsCreate($request);

        $validated = $this->validateClient($request);
        $client = $this->fillClient(new Client, $validated);
        $client->save();

        return (new ClientResource($client->fresh()))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, int $id)
    {
        $this->authorizeClientsUpdate($request);

        $client = Client::query()->where('id', $id)->firstOrFail();
        $validated = $this->validateClient($request, partial: true);
        $this->fillClient($client, $validated);
        $client->save();

        return new ClientResource($client->fresh());
    }

    public function destroy(Request $request, int $id)
    {
        $this->authorizeClientsDelete($request);

        $client = Client::query()->where('id', $id)->firstOrFail();
        DB::table('clients')->where('id', $client->id)->delete();

        return response()->json([
            'data' => [
                'ok' => true,
                'id' => $id,
            ],
        ]);
    }

    /**
     * Push this website client to Kit Accounting (M2M upsert).
     */
    public function shareToKit(Request $request, int $id, KitAccountingClient $kit)
    {
        $this->authorizeClientsUpdate($request);

        $client = Client::query()->where('id', $id)->firstOrFail();

        if (! filled($client->email)) {
            return response()->json([
                'message' => 'Client email is required before sharing to Kit Accounting.',
            ], 422);
        }

        try {
            $result = $kit->shareClient($client);
        } catch (KitAccountingRequestException $e) {
            $status = $e->status >= 400 && $e->status < 600 ? $e->status : 502;

            return response()->json([
                'message' => $e->getMessage(),
                'code' => $e->errorCode,
            ], $status);
        }

        $kitId = (string) ($result['customer']['_id'] ?? $result['customer']['id'] ?? '');
        if ($kitId !== '') {
            $client->kit_customer_id = $kitId;
            $client->kit_shared_at = now();
            $client->save();
        }

        return response()->json([
            'data' => [
                'ok' => true,
                'created' => $result['created'],
                'client_id' => $client->id,
                'kit_customer_id' => $client->kit_customer_id,
                'kit_shared_at' => optional($client->kit_shared_at)->toIso8601String(),
                'customer' => [
                    'id' => $client->kit_customer_id,
                    'companyName' => $result['customer']['companyName'] ?? null,
                    'email' => data_get($result['customer'], 'companyRep.email'),
                ],
            ],
        ], $result['created'] ? 201 : 200);
    }

    protected function authorizeClientsCreate(Request $request): void
    {
        abort_unless($this->apiUser($request)->hasStaffPermission('clients.create'), 403, 'Forbidden');
    }

    protected function authorizeClientsUpdate(Request $request): void
    {
        abort_unless($this->apiUser($request)->hasStaffPermission('clients.update'), 403, 'Forbidden');
    }

    protected function authorizeClientsDelete(Request $request): void
    {
        abort_unless($this->apiUser($request)->hasStaffPermission('clients.delete'), 403, 'Forbidden');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateClient(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'first_name' => [$required, 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => [$required, 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'province' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in([Client::STATUS_LEAD, Client::STATUS_CLIENT])],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    protected function fillClient(Client $client, array $validated): Client
    {
        if (array_key_exists('first_name', $validated)) {
            $client->name = $validated['first_name'];
        }
        if (array_key_exists('last_name', $validated)) {
            $client->surname = $validated['last_name'];
        }
        if (array_key_exists('email', $validated) && $validated['email'] !== null) {
            $client->email = strtolower(trim((string) $validated['email']));
        }
        if (array_key_exists('phone', $validated)) {
            $client->phone = $validated['phone'];
        }
        if (array_key_exists('address', $validated)) {
            $client->address = $validated['address'];
        }
        if (array_key_exists('company', $validated)) {
            $client->company = $validated['company'];
        }
        if (array_key_exists('province', $validated)) {
            $client->province = $validated['province'];
        }

        $status = $validated['status'] ?? null;
        if ($status !== null) {
            $client->status = $status;
        } elseif (! $client->exists) {
            $client->status = Client::STATUS_CLIENT;
        }

        if ($client->status === Client::STATUS_CLIENT && ! $client->converted_at) {
            $client->converted_at = now();
        }

        return $client;
    }
}
