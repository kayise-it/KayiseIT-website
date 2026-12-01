<?php

namespace Kayise\CustomerCrm\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use Kayise\CustomerCrm\Http\Resources\CompanyResource;
use Kayise\CustomerCrm\Models\Company;
use Kayise\CustomerCrm\Models\Customer;
use Kayise\CustomerCrm\Services\CompanyService;
use Kayise\CustomerCrm\Services\CustomerService;

/**
 * Partner M2M companies + typed customer create (individual | company).
 */
class PartnerCompanyController extends Controller
{
    public function __construct(
        protected CompanyService $companies,
        protected CustomerService $customers
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->only(['status', 'q', 'include_archived']);
        if ($request->boolean('include_archived')) {
            $filters['include_archived'] = true;
        }
        $page = $this->companies->list($filters, min(max((int) $request->query('per_page', 25), 1), 100));
        $page->getCollection()->load('representatives');

        return CompanyResource::collection($page);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateCompany($request);
        $company = $this->companies->create($validated);

        return (new CompanyResource($company->load('representatives')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): CompanyResource
    {
        $company = $this->companies->findOrFail($id);
        $company->load('representatives');

        return new CompanyResource($company);
    }

    public function update(Request $request, int $id): CompanyResource
    {
        $company = $this->companies->findOrFail($id);
        $validated = $this->validateCompany($request, partial: true);
        $company = $this->companies->update($company, $validated);

        return new CompanyResource($company->load('representatives'));
    }

    public function destroy(int $id): JsonResponse
    {
        $company = $this->companies->findOrFail($id);
        $this->companies->softDelete($company);

        return response()->json(['data' => ['ok' => true, 'id' => $id]]);
    }

    public function addRepresentative(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:clients,id'],
            'role' => ['nullable', 'string', 'max:64'],
            'title' => ['nullable', 'string', 'max:255'],
            'is_primary' => ['sometimes', 'boolean'],
        ]);

        $company = $this->companies->findOrFail($id);
        $customer = Customer::query()->findOrFail((int) $validated['customer_id']);
        $link = $this->companies->attachRepresentative($company, $customer, $validated);

        return response()->json([
            'data' => [
                'company_id' => $company->id,
                'customer_id' => $customer->id,
                'role' => $link->role,
                'title' => $link->title,
                'is_primary' => $link->is_primary,
            ],
        ], 201);
    }

    public function removeRepresentative(int $id, int $customerId): JsonResponse
    {
        $company = $this->companies->findOrFail($id);
        $this->companies->detachRepresentative($company, $customerId);

        return response()->json(['data' => ['ok' => true]]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateCompany(Request $request, bool $partial = false): array
    {
        return $request->validate([
            'name' => [$partial ? 'sometimes' : 'required_without_all:company_name,company', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'province' => ['nullable', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in([Company::KIND_LEAD, Company::KIND_CLIENT])],
            'representative_customer_id' => [$partial ? 'nullable' : 'required_without_all:representative,first_name,email', 'integer', 'exists:clients,id'],
            'representative' => ['nullable', 'array'],
            'representative.customer_id' => ['nullable', 'integer', 'exists:clients,id'],
            'representative.first_name' => ['nullable', 'string', 'max:255'],
            'representative.last_name' => ['nullable', 'string', 'max:255'],
            'representative.email' => ['nullable', 'email', 'max:255'],
            'representative.phone' => ['nullable', 'string', 'max:255'],
            'representative.role' => ['nullable', 'string', 'max:64'],
            'representative.title' => ['nullable', 'string', 'max:255'],
            'first_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'lead_source' => ['nullable', 'string', 'max:255'],
            'kit_lead_id' => ['nullable', 'string', 'max:64'],
            'kit_customer_id' => ['nullable', 'string', 'max:64'],
        ]);
    }
}
