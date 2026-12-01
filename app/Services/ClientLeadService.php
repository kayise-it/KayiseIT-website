<?php

namespace App\Services;

use App\Models\Client;
use Kayise\CustomerCrm\Services\CustomerService;

/**
 * @deprecated Prefer Kayise\CustomerCrm\Services\CustomerService.
 */
class ClientLeadService
{
    public function __construct(protected CustomerService $customers)
    {
    }

    /**
     * @param  array{name: string, email: string, subject?: string, message?: string}  $payload
     */
    public function captureInquiry(array $payload): Client
    {
        $customer = $this->customers->captureInquiry($payload);

        return Client::query()->findOrFail($customer->id);
    }

    public function convertFromSale(?int $clientId, ?string $clientName): ?Client
    {
        $customer = $this->customers->convertFromSale($clientId, $clientName);

        return $customer ? Client::query()->find($customer->id) : null;
    }

    public function findByName(string $name): ?Client
    {
        $customer = $this->customers->findByName($name);

        return $customer ? Client::query()->find($customer->id) : null;
    }
}
