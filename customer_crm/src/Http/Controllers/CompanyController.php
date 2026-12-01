<?php

namespace Kayise\CustomerCrm\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Kayise\CustomerCrm\Http\Resources\CompanyResource;
use Kayise\CustomerCrm\Models\Company;
use Kayise\CustomerCrm\Models\Customer;
use Kayise\CustomerCrm\Services\CompanyService;

class CompanyController extends Controller
{
    public function __construct(protected CompanyService $companies)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorizeClients($request);

        $filters = $request->only(['status', 'owner_user_id', 'q', 'include_archived']);
        if ($request->boolean('include_archived')) {
            $filters['include_archived'] = true;
        }

        $page = $this->companies->list($filters, $this->perPage($request));
        $page->getCollection()->load('representatives');

        return CompanyResource::collection($page);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorizePermission($request, 'clients.create');

        $validated = $this->validateCompany($request);
        $company = $this->companies->create($validated, $this->actorId($request));

        return (new CompanyResource($company->load('representatives')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, int $id): CompanyResource
    {
        $this->authorizePermission($request, 'clients.read');

        $company = $this->companies->findOrFail($id);
        $company->load('representatives');

        return new CompanyResource($company);
    }

    public function update(Request $request, int $id): CompanyResource
    {
        $this->authorizePermission($request, 'clients.update');

        $company = $this->companies->findOrFail($id);
        $validated = $this->validateCompany($request, partial: true);
        $company = $this->companies->update($company, $validated, $this->actorId($request));

        return new CompanyResource($company->load('representatives'));
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $this->authorizePermission($request, 'clients.delete');

        $company = $this->companies->findOrFail($id);
        $this->companies->softDelete($company);

        return response()->json(['data' => ['ok' => true, 'id' => $id]]);
    }

    public function archive(Request $request, int $id): CompanyResource
    {
        $this->authorizePermission($request, 'clients.update');

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $company = $this->companies->findOrFail($id);
        $company = $this->companies->archive($company, $validated['reason'] ?? null);

        return new CompanyResource($company->load('representatives'));
    }

    public function restore(Request $request, int $id): CompanyResource
    {
        $this->authorizePermission($request, 'clients.update');

        $company = $this->companies->findOrFail($id);
        $company = $this->companies->restoreArchive($company);

        return new CompanyResource($company->load('representatives'));
    }

    public function addRepresentative(Request $request, int $id): JsonResponse
    {
        $this->authorizePermission($request, 'clients.update');

        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:clients,id'],
            'role' => ['nullable', 'string', 'max:64'],
            'title' => ['nullable', 'string', 'max:255'],
            'is_primary' => ['sometimes', 'boolean'],
        ]);

        $company = $this->companies->findOrFail($id);
        $customer = Customer::query()->findOrFail((int) $validated['customer_id']);
        $link = $this->companies->attachRepresentative($company, $customer, $validated, $this->actorId($request));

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

    public function updateRepresentative(Request $request, int $id, int $customerId): JsonResponse
    {
        $this->authorizePermission($request, 'clients.update');

        $validated = $request->validate([
            'role' => ['nullable', 'string', 'max:64'],
            'title' => ['nullable', 'string', 'max:255'],
            'is_primary' => ['sometimes', 'boolean'],
        ]);

        $company = $this->companies->findOrFail($id);

        try {
            $link = $this->companies->updateRepresentative($company, $customerId, $validated);
        } catch (ValidationException $e) {
            throw $e;
        }

        return response()->json([
            'data' => [
                'company_id' => $company->id,
                'customer_id' => $customerId,
                'role' => $link->role,
                'title' => $link->title,
                'is_primary' => $link->is_primary,
            ],
        ]);
    }

    public function removeRepresentative(Request $request, int $id, int $customerId): JsonResponse
    {
        $this->authorizePermission($request, 'clients.update');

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
            'owner_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'representative_customer_id' => [$partial ? 'nullable' : 'required_without_all:representative,first_name', 'integer', 'exists:clients,id'],
            'representative_role' => ['nullable', 'string', 'max:64'],
            'representative_title' => ['nullable', 'string', 'max:255'],
            'representative' => [$partial ? 'nullable' : 'required_without_all:representative_customer_id,first_name', 'array'],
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
