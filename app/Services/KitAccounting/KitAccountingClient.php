<?php

namespace App\Services\KitAccounting;

use App\Models\Client;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Server-to-server client for Kit Accounting partner APIs (M2M only).
 */
class KitAccountingClient
{
    /**
     * Lightweight auth + reachability check (list invoices, no secrets returned).
     *
     * @return array{ok: bool, latency_ms: int}
     */
    public function ping(): array
    {
        $started = microtime(true);
        $this->request('get', '/api/v1/integrations/partner/invoices');
        $latencyMs = (int) round((microtime(true) - $started) * 1000);

        return [
            'ok' => true,
            'latency_ms' => $latencyMs,
        ];
    }

    /**
     * Upsert a website client as a Kit customer under the M2M company.
     *
     * @return array{created: bool, customer: array<string, mixed>}
     */
    public function shareClient(Client $client): array
    {
        $payload = $this->mapClientToCustomer($client);
        $json = $this->request('post', '/api/v1/integrations/partner/customers', $payload);

        $customer = is_array($json['customer'] ?? null) ? $json['customer'] : [];
        if ($customer === []) {
            throw new KitAccountingRequestException('Kit returned no customer payload.');
        }

        return [
            'created' => (bool) ($json['created'] ?? false),
            'customer' => $customer,
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function createInvoice(array $payload): array
    {
        return $this->request('post', '/api/v1/integrations/partner/invoices', $payload);
    }

    /**
     * @return array<string, mixed>
     */
    public function getInvoice(string $kitInvoiceId): array
    {
        $id = rawurlencode($kitInvoiceId);

        return $this->request('get', '/api/v1/integrations/partner/invoices/'.$id);
    }

    /**
     * @return array<string, mixed>
     */
    public function mapClientToCustomer(Client $client): array
    {
        $hasCompany = filled($client->company);
        $externalRef = 'kayise-client-'.$client->id;

        return array_filter([
            'external_ref' => $externalRef,
            'website_user_id' => $externalRef,
            'email' => $client->email ? strtolower(trim((string) $client->email)) : null,
            'first_name' => $client->name ?: 'Customer',
            'last_name' => $client->surname ?: '.',
            'phone' => $client->phone ?: null,
            'companyName' => $hasCompany
                ? (string) $client->company
                : $client->displayName(),
            'customer_type' => $hasCompany ? 'company' : 'individual',
            'address' => $client->address ?: null,
            'state' => $client->province ?: null,
            'country' => 'South Africa',
        ], static fn ($value) => $value !== null && $value !== '');
    }

    /**
     * @param  array<string, mixed>|null  $payload
     * @return array<string, mixed>
     */
    private function request(string $method, string $path, ?array $payload = null): array
    {
        $baseUrl = (string) config('kit_accounting.base_url');
        $token = (string) config('kit_accounting.m2m_token');

        if ($baseUrl === '') {
            throw new KitAccountingRequestException('Kit Accounting base URL is not configured.');
        }
        if ($token === '') {
            throw new KitAccountingRequestException('Kit Accounting M2M token is not configured.');
        }

        $timeout = $method === 'get'
            ? min(8, (int) config('kit_accounting.timeout', 15))
            : (int) config('kit_accounting.timeout', 15);

        $pending = Http::baseUrl($baseUrl)
            ->acceptJson()
            ->asJson()
            ->withToken($token)
            ->timeout($timeout)
            ->connectTimeout((int) config('kit_accounting.connect_timeout', 5));

        try {
            $response = $method === 'post'
                ? $pending->post($path, $payload ?? [])
                : ($method === 'put'
                    ? $pending->put($path, $payload ?? [])
                    : $pending->get($path, $payload ?? []));
        } catch (ConnectionException $e) {
            throw new KitAccountingRequestException(
                'Kit Accounting is unreachable.',
                0,
                'KIT_UNREACHABLE',
                $e
            );
        } catch (Throwable $e) {
            throw new KitAccountingRequestException(
                'Kit Accounting request failed.',
                0,
                'KIT_REQUEST_FAILED',
                $e
            );
        }

        $json = $response->json();
        $json = is_array($json) ? $json : [];

        if (! $response->successful()) {
            $code = is_string($json['code'] ?? null) ? $json['code'] : null;
            $message = is_string($json['message'] ?? null) && $json['message'] !== ''
                ? $json['message']
                : 'Kit Accounting returned HTTP '.$response->status();

            throw new KitAccountingRequestException($message, $response->status(), $code);
        }

        return $json;
    }
}
