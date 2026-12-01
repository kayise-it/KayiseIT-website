<?php

namespace Kayise\CustomerCrm\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Kayise\CustomerCrm\Models\Company;
use Kayise\CustomerCrm\Models\CompanyRepresentative;
use Kayise\CustomerCrm\Models\Customer;

/**
 * B2B companies + representative links. Individuals stay in CustomerService.
 */
class CompanyService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function list(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        return $this->filteredQuery($filters)->orderByDesc('updated_at')->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function filteredQuery(array $filters = []): Builder
    {
        $query = Company::query()->active();

        if (($filters['include_archived'] ?? false) === true) {
            $query = Company::query();
        }

        if (! empty($filters['status']) && in_array($filters['status'], [Company::KIND_LEAD, Company::KIND_CLIENT], true)) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['owner_user_id'])) {
            $query->where('owner_user_id', (int) $filters['owner_user_id']);
        }

        if (! empty($filters['q'])) {
            $q = '%'.mb_strtolower(trim((string) $filters['q'])).'%';
            $query->where(function (Builder $inner) use ($q) {
                $inner->whereRaw('LOWER(name) like ?', [$q])
                    ->orWhereRaw('LOWER(COALESCE(email, "")) like ?', [$q])
                    ->orWhereRaw('LOWER(COALESCE(registration_number, "")) like ?', [$q])
                    ->orWhereRaw('LOWER(COALESCE(vat_number, "")) like ?', [$q]);
            });
        }

        return $query;
    }

    public function findOrFail(int $id): Company
    {
        return Company::query()->findOrFail($id);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?int $actorUserId = null): Company
    {
        $representative = $this->resolveRepresentativePayload($data);
        if (! $representative) {
            throw ValidationException::withMessages([
                'representative' => ['A company requires at least one representative (individual customer).'],
            ]);
        }

        return DB::transaction(function () use ($data, $representative, $actorUserId) {
            $company = new Company;
            $this->fillCompany($company, $data);
            if (! $company->status) {
                $company->status = Company::KIND_CLIENT;
            }
            $company->save();

            $this->attachRepresentative($company, $representative['customer'], [
                'role' => $representative['role'] ?? 'representative',
                'title' => $representative['title'] ?? null,
                'is_primary' => true,
            ], $actorUserId);

            return $company->fresh(['representatives']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Company $company, array $data, ?int $actorUserId = null): Company
    {
        $this->fillCompany($company, $data);
        $company->save();

        return $company->fresh(['representatives']);
    }

    public function softDelete(Company $company): void
    {
        $company->delete();
    }

    public function archive(Company $company, ?string $reason = null): Company
    {
        $company->archived_at = now();
        $company->archive_reason = $reason;
        $company->save();

        return $company->fresh();
    }

    public function restoreArchive(Company $company): Company
    {
        $company->archived_at = null;
        $company->archive_reason = null;
        $company->save();

        return $company->fresh();
    }

    /**
     * Find by name or create; ensure customer is a representative.
     *
     * @param  array<string, mixed>  $companyAttrs
     */
    public function findOrCreateForCustomer(Customer $customer, string $companyName, array $companyAttrs = []): Company
    {
        $name = trim($companyName);
        if ($name === '') {
            throw ValidationException::withMessages([
                'company' => ['Company name is required.'],
            ]);
        }

        return DB::transaction(function () use ($customer, $name, $companyAttrs) {
            $company = Company::query()
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->first();

            if (! $company) {
                $company = new Company;
                $company->name = $name;
                $company->status = $companyAttrs['status'] ?? Company::KIND_CLIENT;
                $this->fillCompany($company, array_merge([
                    'email' => $customer->email,
                    'phone' => $customer->phone,
                    'address' => $customer->address,
                    'province' => $customer->province,
                    'industry' => $customer->industry,
                    'owner_user_id' => $customer->owner_user_id,
                ], $companyAttrs));
                $company->name = $name;
                $company->save();
            }

            if (! $company->representatives()->where('customer_id', $customer->id)->exists()) {
                $hasPrimary = $company->representativeLinks()->where('is_primary', true)->exists();
                $this->attachRepresentative($company, $customer, [
                    'role' => 'representative',
                    'is_primary' => ! $hasPrimary,
                ]);
            }

            if (! filled($customer->company)) {
                $customer->company = $company->name;
                $customer->save();
            }

            return $company->fresh(['representatives']);
        });
    }

    /**
     * @param  array{role?: string|null, title?: string|null, is_primary?: bool}  $pivot
     */
    public function attachRepresentative(
        Company $company,
        Customer $customer,
        array $pivot = [],
        ?int $actorUserId = null
    ): CompanyRepresentative {
        $isPrimary = (bool) ($pivot['is_primary'] ?? false);

        if ($isPrimary) {
            CompanyRepresentative::query()
                ->where('company_id', $company->id)
                ->where('is_primary', true)
                ->update(['is_primary' => false]);
        }

        $existing = CompanyRepresentative::query()
            ->where('company_id', $company->id)
            ->where('customer_id', $customer->id)
            ->first();

        if ($existing) {
            $existing->role = $pivot['role'] ?? $existing->role;
            $existing->title = array_key_exists('title', $pivot) ? $pivot['title'] : $existing->title;
            if (array_key_exists('is_primary', $pivot)) {
                $existing->is_primary = $isPrimary;
            }
            $existing->save();

            return $existing->fresh(['customer']);
        }

        // First rep is always primary.
        if (! $company->representativeLinks()->exists()) {
            $isPrimary = true;
        }

        return CompanyRepresentative::query()->create([
            'company_id' => $company->id,
            'customer_id' => $customer->id,
            'role' => $pivot['role'] ?? 'representative',
            'title' => $pivot['title'] ?? null,
            'is_primary' => $isPrimary,
        ])->fresh(['customer']);
    }

    /**
     * @param  array{role?: string|null, title?: string|null, is_primary?: bool}  $pivot
     */
    public function updateRepresentative(
        Company $company,
        int $customerId,
        array $pivot
    ): CompanyRepresentative {
        $link = CompanyRepresentative::query()
            ->where('company_id', $company->id)
            ->where('customer_id', $customerId)
            ->firstOrFail();

        if (! empty($pivot['is_primary'])) {
            CompanyRepresentative::query()
                ->where('company_id', $company->id)
                ->where('is_primary', true)
                ->where('customer_id', '!=', $customerId)
                ->update(['is_primary' => false]);
            $link->is_primary = true;
        } elseif (array_key_exists('is_primary', $pivot) && ! $pivot['is_primary'] && $link->is_primary) {
            throw ValidationException::withMessages([
                'is_primary' => ['Assign another primary representative before unsetting the current one.'],
            ]);
        }

        if (array_key_exists('role', $pivot)) {
            $link->role = $pivot['role'];
        }
        if (array_key_exists('title', $pivot)) {
            $link->title = $pivot['title'];
        }
        $link->save();

        return $link->fresh(['customer']);
    }

    public function detachRepresentative(Company $company, int $customerId): void
    {
        $link = CompanyRepresentative::query()
            ->where('company_id', $company->id)
            ->where('customer_id', $customerId)
            ->firstOrFail();

        $remaining = CompanyRepresentative::query()->where('company_id', $company->id)->count();
        if ($remaining <= 1) {
            throw ValidationException::withMessages([
                'representative' => ['A company must keep at least one representative.'],
            ]);
        }

        $wasPrimary = $link->is_primary;
        $link->delete();

        if ($wasPrimary) {
            $next = CompanyRepresentative::query()
                ->where('company_id', $company->id)
                ->orderBy('id')
                ->first();
            if ($next) {
                $next->is_primary = true;
                $next->save();
            }
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function fillCompany(Company $company, array $data): void
    {
        $map = [
            'name' => 'name',
            'company_name' => 'name',
            'company' => 'name',
            'registration_number' => 'registration_number',
            'vat_number' => 'vat_number',
            'email' => 'email',
            'phone' => 'phone',
            'website' => 'website',
            'address' => 'address',
            'province' => 'province',
            'state' => 'province',
            'industry' => 'industry',
            'status' => 'status',
            'owner_user_id' => 'owner_user_id',
            'kit_customer_id' => 'kit_customer_id',
        ];

        foreach ($map as $input => $column) {
            if (! array_key_exists($input, $data)) {
                continue;
            }
            $company->{$column} = $data[$input];
        }

        if (isset($data['email']) && is_string($data['email'])) {
            $company->email = strtolower(trim($data['email'])) ?: null;
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{customer: Customer, role?: string|null, title?: string|null}|null
     */
    protected function resolveRepresentativePayload(array $data): ?array
    {
        if (! empty($data['representative_customer_id'])) {
            $customer = Customer::query()->find((int) $data['representative_customer_id']);
            if (! $customer) {
                throw ValidationException::withMessages([
                    'representative_customer_id' => ['Individual customer not found.'],
                ]);
            }

            return [
                'customer' => $customer,
                'role' => $data['representative_role'] ?? 'representative',
                'title' => $data['representative_title'] ?? null,
            ];
        }

        $rep = $data['representative'] ?? null;
        if (is_array($rep)) {
            if (! empty($rep['customer_id'])) {
                $customer = Customer::query()->findOrFail((int) $rep['customer_id']);

                return [
                    'customer' => $customer,
                    'role' => $rep['role'] ?? 'representative',
                    'title' => $rep['title'] ?? null,
                ];
            }

            $email = isset($rep['email']) ? strtolower(trim((string) $rep['email'])) : null;
            if (! $email) {
                return null;
            }

            /** @var CustomerService $customers */
            $customers = app(CustomerService::class);
            $customer = $customers->upsert([
                'first_name' => $rep['first_name'] ?? $rep['name'] ?? 'Contact',
                'last_name' => $rep['last_name'] ?? $rep['surname'] ?? null,
                'email' => $email,
                'phone' => $rep['phone'] ?? $data['phone'] ?? null,
                'status' => $data['status'] ?? Customer::KIND_CLIENT,
                'pipeline_status' => ($data['status'] ?? Customer::KIND_CLIENT) === Customer::KIND_CLIENT
                    ? Customer::PIPELINE_WON
                    : Customer::PIPELINE_NEW,
                'lead_source' => $data['lead_source'] ?? 'manual',
            ]);

            return [
                'customer' => $customer,
                'role' => $rep['role'] ?? 'representative',
                'title' => $rep['title'] ?? null,
            ];
        }

        // Flat Kit-style payload: person fields + company name.
        $email = isset($data['email']) ? strtolower(trim((string) $data['email'])) : null;
        $first = $data['first_name'] ?? $data['name'] ?? null;
        if ($email && $first) {
            /** @var CustomerService $customers */
            $customers = app(CustomerService::class);
            $customer = $customers->upsert([
                'first_name' => $first,
                'last_name' => $data['last_name'] ?? $data['surname'] ?? null,
                'email' => $email,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'province' => $data['province'] ?? $data['state'] ?? null,
                'status' => $data['status'] ?? Customer::KIND_CLIENT,
                'pipeline_status' => ($data['status'] ?? Customer::KIND_CLIENT) === Customer::KIND_CLIENT
                    ? Customer::PIPELINE_WON
                    : Customer::PIPELINE_NEW,
                'lead_source' => $data['lead_source'] ?? 'manual',
                'kit_lead_id' => $data['kit_lead_id'] ?? null,
                'kit_customer_id' => $data['kit_customer_id'] ?? null,
            ]);

            return [
                'customer' => $customer,
                'role' => $data['representative_role'] ?? 'representative',
                'title' => $data['representative_title'] ?? $data['title'] ?? null,
            ];
        }

        return null;
    }
}
