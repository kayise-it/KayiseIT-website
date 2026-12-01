<?php

namespace Kayise\CustomerCrm\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\KitAccounting\KitAccountingRequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use Kayise\CustomerCrm\Http\Resources\CustomerResource;
use Kayise\CustomerCrm\Models\Customer;
use Kayise\CustomerCrm\Services\CustomerService;

class CustomerController extends Controller
{
    public function __construct(protected CustomerService $customers)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorizeClients($request);

        $filters = $request->only([
            'status', 'pipeline_status', 'priority', 'owner_user_id',
            'lead_source', 'q', 'unassigned', 'include_archived',
        ]);
        if ($request->boolean('unassigned')) {
            $filters['unassigned'] = true;
        }
        if ($request->boolean('include_archived')) {
            $filters['include_archived'] = true;
        }

        $page = $this->customers->list($filters, $this->perPage($request));
        $page->getCollection()->load('companies');

        return CustomerResource::collection($page);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorizePermission($request, 'clients.create');

        $validated = $this->validateCustomer($request);
        $customer = $this->customers->upsert($validated, $this->actorId($request));

        return (new CustomerResource($customer->load('companies')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, int $id): CustomerResource
    {
        $this->authorizePermission($request, 'clients.read');

        $customer = $this->customers->findOrFail($id);
        $customer->load(['notes', 'tasks', 'activities', 'companies']);

        return new CustomerResource($customer);
    }

    public function update(Request $request, int $id): CustomerResource
    {
        $this->authorizePermission($request, 'clients.update');

        $customer = $this->customers->findOrFail($id);
        $validated = $this->validateCustomer($request, partial: true);
        $customer = $this->customers->update($customer, $validated, $this->actorId($request));

        return new CustomerResource($customer->load('companies'));
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $this->authorizePermission($request, 'clients.delete');

        $customer = $this->customers->findOrFail($id);
        $this->customers->softDelete($customer, $this->actorId($request));

        return response()->json([
            'data' => ['ok' => true, 'id' => $id],
        ]);
    }

    public function metrics(Request $request): JsonResponse
    {
        $this->authorizeClients($request);

        return response()->json(['data' => $this->customers->metricsSummary()]);
    }

    public function setStage(Request $request, int $id): CustomerResource
    {
        $this->authorizePermission($request, 'clients.update');

        $validated = $request->validate([
            'pipeline_status' => ['required', Rule::in(config('customer_crm.pipeline_statuses', []))],
            'stage' => ['nullable', 'string', 'max:255'],
        ]);

        $customer = $this->customers->findOrFail($id);
        $customer = $this->customers->setPipelineStage(
            $customer,
            $validated['pipeline_status'],
            $validated['stage'] ?? null,
            $this->actorId($request)
        );

        return new CustomerResource($customer);
    }

    public function assign(Request $request, int $id): CustomerResource
    {
        $this->authorizePermission($request, 'clients.update');

        $validated = $request->validate([
            'owner_user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $customer = $this->customers->findOrFail($id);
        $customer = $this->customers->assign(
            $customer,
            $validated['owner_user_id'] ?? null,
            $this->actorId($request)
        );

        return new CustomerResource($customer);
    }

    public function archive(Request $request, int $id): CustomerResource
    {
        $this->authorizePermission($request, 'clients.update');

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $customer = $this->customers->findOrFail($id);
        $customer = $this->customers->archive($customer, $validated['reason'] ?? null, $this->actorId($request));

        return new CustomerResource($customer);
    }

    public function restore(Request $request, int $id): CustomerResource
    {
        $this->authorizePermission($request, 'clients.update');

        $customer = $this->customers->findOrFail($id);
        $customer = $this->customers->restoreArchive($customer, $this->actorId($request));

        return new CustomerResource($customer);
    }

    public function convert(Request $request, int $id): JsonResponse
    {
        $this->authorizePermission($request, 'clients.update');

        $validated = $request->validate([
            'share_to_kit' => ['sometimes', 'boolean'],
        ]);

        $customer = $this->customers->findOrFail($id);
        $result = $this->customers->convertToClient(
            $customer,
            $validated['share_to_kit'] ?? true,
            $this->actorId($request)
        );

        return response()->json([
            'data' => [
                'customer' => new CustomerResource($result['customer']),
                'kit' => $result['kit'],
            ],
        ]);
    }

    public function shareToKit(Request $request, int $id): JsonResponse
    {
        $this->authorizePermission($request, 'clients.update');

        $customer = $this->customers->findOrFail($id);

        try {
            $result = $this->customers->shareToKit($customer);
        } catch (KitAccountingRequestException $e) {
            $status = $e->status >= 400 && $e->status < 600 ? $e->status : 502;

            return response()->json([
                'message' => $e->getMessage(),
                'code' => $e->errorCode,
            ], $status);
        }

        return response()->json([
            'data' => [
                'ok' => true,
                'created' => $result['created'],
                'customer_id' => $customer->id,
                'kit_customer_id' => $result['kit_customer_id'],
                'customer' => new CustomerResource($customer->fresh()),
            ],
        ], $result['created'] ? 201 : 200);
    }

    public function addNote(Request $request, int $id): JsonResponse
    {
        $this->authorizePermission($request, 'clients.update');

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:10000'],
        ]);

        $customer = $this->customers->findOrFail($id);
        $note = $this->customers->addNote($customer, $validated['content'], $this->actorId($request));

        return response()->json(['data' => $note], 201);
    }

    public function addTask(Request $request, int $id): JsonResponse
    {
        $this->authorizePermission($request, 'clients.update');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'due_at' => ['required', 'date'],
            'status' => ['nullable', Rule::in(['pending', 'completed', 'snoozed'])],
            'assigned_to_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'snoozed_until' => ['nullable', 'date'],
        ]);

        $customer = $this->customers->findOrFail($id);
        $task = $this->customers->addTask($customer, $validated, $this->actorId($request));

        return response()->json(['data' => $task], 201);
    }

    public function followUpsOverdue(Request $request): AnonymousResourceCollection
    {
        $this->authorizeClients($request);

        $page = Customer::query()->active()
            ->leads()
            ->whereNotNull('next_follow_up_at')
            ->where('next_follow_up_at', '<', now())
            ->orderBy('next_follow_up_at')
            ->paginate($this->perPage($request));

        return CustomerResource::collection($page);
    }

    public function followUpsToday(Request $request): AnonymousResourceCollection
    {
        $this->authorizeClients($request);

        $page = Customer::query()->active()
            ->leads()
            ->whereDate('next_follow_up_at', now()->toDateString())
            ->orderBy('next_follow_up_at')
            ->paginate($this->perPage($request));

        return CustomerResource::collection($page);
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateCustomer(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'first_name' => [$required, 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email' => [$required, 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:255'],
            'province' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:255'],
            'lead_source' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in([Customer::KIND_LEAD, Customer::KIND_CLIENT])],
            'pipeline_status' => ['nullable', Rule::in(config('customer_crm.pipeline_statuses', []))],
            'stage' => ['nullable', 'string', 'max:255'],
            'priority' => ['nullable', Rule::in(config('customer_crm.priorities', []))],
            'expected_value' => ['nullable', 'numeric', 'min:0'],
            'owner_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:64'],
            'qualification' => ['nullable', 'array'],
            'next_follow_up_at' => ['nullable', 'date'],
            'kit_lead_id' => ['nullable', 'string', 'max:64'],
        ]);
    }

    protected function perPage(Request $request): int
    {
        return min(max((int) $request->query('per_page', 15), 1), 50);
    }

    protected function actorId(Request $request): ?int
    {
        $user = $request->user();

        return $user ? (int) $user->id : null;
    }

    protected function authorizeClients(Request $request): void
    {
        /** @var User $user */
        $user = $request->user();
        abort_unless($user && $user->canAccessClients(), 403, 'Forbidden');
    }

    protected function authorizePermission(Request $request, string $permission): void
    {
        /** @var User $user */
        $user = $request->user();
        abort_unless($user && $user->hasStaffPermission($permission), 403, 'Forbidden');
    }
}
