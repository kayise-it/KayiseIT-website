<?php

namespace Kayise\CustomerCrm\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use Kayise\CustomerCrm\Http\Resources\CompanyResource;
use Kayise\CustomerCrm\Http\Resources\CustomerResource;
use Kayise\CustomerCrm\Models\Customer;
use Kayise\CustomerCrm\Services\CompanyService;
use Kayise\CustomerCrm\Services\CustomerService;

/**
 * Partner M2M surface — Kit / Vine / Dilton create & sync CRM records.
 * Never accepts tenant IDs from the body for scoping; single-tenant CRM.
 */
class PartnerCustomerController extends Controller
{
    public function __construct(
        protected CustomerService $customers,
        protected CompanyService $companies
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->only([
            'status', 'pipeline_status', 'priority', 'lead_source', 'q',
        ]);
        $page = $this->customers->list($filters, min(max((int) $request->query('per_page', 25), 1), 100));
        $page->getCollection()->load('companies');

        return CustomerResource::collection($page);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);
        $partyType = $validated['party_type'] ?? $validated['customer_type'] ?? 'individual';

        if ($partyType === 'company') {
            $name = $validated['company_name'] ?? $validated['company'] ?? $validated['name'] ?? null;
            if (! $name) {
                return response()->json([
                    'message' => 'The company name field is required for party_type=company.',
                    'errors' => ['company_name' => ['Company name is required.']],
                ], 422);
            }
            $validated['name'] = $name;
            $company = $this->companies->create($validated);

            return (new CompanyResource($company->load('representatives')))
                ->additional(['created' => true])
                ->response()
                ->setStatusCode(201);
        }

        $existed = false;
        if (! empty($validated['kit_lead_id'])) {
            $existed = Customer::withTrashed()->where('kit_lead_id', $validated['kit_lead_id'])->exists();
        }
        if (! $existed && ! empty($validated['email'])) {
            $existed = Customer::query()
                ->whereRaw('LOWER(email) = ?', [strtolower(trim($validated['email']))])
                ->exists();
        }

        $customer = $this->customers->upsert($validated, null);
        $created = ! $existed;

        return (new CustomerResource($customer->load('companies')))
            ->additional(['created' => $created])
            ->response()
            ->setStatusCode($created ? 201 : 200);
    }

    public function show(int $id): CustomerResource
    {
        $customer = $this->customers->findOrFail($id);
        $customer->load(['notes', 'tasks', 'activities', 'companies']);

        return new CustomerResource($customer);
    }

    public function update(Request $request, int $id): CustomerResource
    {
        $customer = $this->customers->findOrFail($id);
        $validated = $this->validatePayload($request, partial: true);
        $customer = $this->customers->update($customer, $validated, null);

        return new CustomerResource($customer->load('companies'));
    }

    public function destroy(int $id): JsonResponse
    {
        $customer = $this->customers->findOrFail($id);
        $this->customers->softDelete($customer, null);

        return response()->json(['data' => ['ok' => true, 'id' => $id]]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatePayload(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';
        $partyType = $request->input('party_type', $request->input('customer_type', 'individual'));
        // A named client from the OS folder may not have an email yet.
        $emailRequired = 'nullable';

        return $request->validate([
            'party_type' => ['nullable', Rule::in(['individual', 'company'])],
            'customer_type' => ['nullable', Rule::in(['individual', 'company'])],
            'first_name' => [$partial ? 'nullable' : 'nullable', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'contact_person' => [$partial ? 'nullable' : 'required_without:first_name', 'string', 'max:255'],
            'email' => [$emailRequired, 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'name' => ['nullable', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:255'],
            'lead_source' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in([Customer::KIND_LEAD, Customer::KIND_CLIENT])],
            'pipeline_status' => ['nullable', Rule::in(config('customer_crm.pipeline_statuses', []))],
            'stage' => ['nullable', 'string', 'max:255'],
            'priority' => ['nullable', Rule::in(config('customer_crm.priorities', []))],
            'expected_value' => ['nullable', 'numeric', 'min:0'],
            'tags' => ['nullable', 'array'],
            'qualification' => ['nullable', 'array'],
            'kit_lead_id' => ['nullable', 'string', 'max:64'],
            'kit_customer_id' => ['nullable', 'string', 'max:64'],
            'address' => ['nullable', 'string', 'max:255'],
            'province' => ['nullable', 'string', 'max:255'],
            'next_follow_up_at' => ['nullable', 'date'],
            'representative_customer_id' => ['nullable', 'integer', 'exists:clients,id'],
            'representative' => ['nullable', 'array'],
        ]);
    }
}
