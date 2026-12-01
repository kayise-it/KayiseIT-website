<?php

namespace Kayise\CustomerCrm\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Kayise\CustomerCrm\Services\CustomerService;

/**
 * Import leads from Kit Accounting into customer_crm (one-way migration).
 *
 * Expects a Kit user JWT with access to /api/leads (full account), not M2M.
 */
class ImportKitLeadsCommand extends Command
{
    protected $signature = 'crm:import-kit-leads
        {--base-url= : Kit backoffice base URL}
        {--token= : Kit user Bearer JWT}
        {--company-id= : Kit company ObjectId}
        {--dry-run : Preview without writing}';

    protected $description = 'Import Kit Accounting leads into customer_crm (source of truth)';

    public function handle(CustomerService $customers): int
    {
        $base = rtrim((string) ($this->option('base-url') ?: config('kit_accounting.base_url')), '/');
        $token = (string) $this->option('token');
        $companyId = (string) ($this->option('company-id') ?: config('kit_accounting.company_id'));
        $dryRun = (bool) $this->option('dry-run');

        if ($base === '' || $token === '' || $companyId === '') {
            $this->error('Provide --base-url, --token, and --company-id (or kit_accounting config).');

            return self::FAILURE;
        }

        $response = Http::baseUrl($base)
            ->acceptJson()
            ->withToken($token)
            ->timeout(30)
            ->get('/api/leads', ['company_id' => $companyId, 'limit' => 500]);

        if (! $response->successful()) {
            $this->error('Kit leads fetch failed: HTTP '.$response->status());

            return self::FAILURE;
        }

        $payload = $response->json();
        $leads = $payload['data'] ?? $payload['leads'] ?? $payload;
        if (! is_array($leads)) {
            $this->error('Unexpected Kit leads payload.');

            return self::FAILURE;
        }

        $imported = 0;
        foreach ($leads as $lead) {
            if (! is_array($lead)) {
                continue;
            }

            $kitId = (string) ($lead['_id'] ?? $lead['id'] ?? '');
            $email = strtolower(trim((string) ($lead['email'] ?? '')));
            if ($email === '' && $kitId === '') {
                continue;
            }

            $row = [
                'kit_lead_id' => $kitId !== '' ? $kitId : null,
                'email' => $email !== '' ? $email : null,
                'contact_person' => $lead['contact_person'] ?? null,
                'company_name' => $lead['company_name'] ?? null,
                'phone' => $lead['phone'] ?? null,
                'title' => $lead['title'] ?? null,
                'industry' => $lead['industry'] ?? null,
                'lead_source' => $lead['lead_source'] ?? 'kit-import',
                'pipeline_status' => $lead['status'] ?? 'new',
                'stage' => $lead['stage'] ?? null,
                'priority' => $lead['priority'] ?? 'medium',
                'expected_value' => $lead['expected_value'] ?? 0,
                'tags' => $lead['tags'] ?? [],
                'qualification' => $lead['qualification'] ?? null,
                'status' => (($lead['status'] ?? '') === 'won') ? 'client' : 'lead',
                'next_follow_up_at' => $lead['next_follow_up_at'] ?? null,
            ];

            if ($dryRun) {
                $this->line('[dry-run] '.$email.' / kit_lead_id='.$kitId);
                $imported++;
                continue;
            }

            if ($email === '') {
                $this->warn('Skipping lead without email: '.$kitId);
                continue;
            }

            $customers->upsert($row, null);
            $imported++;
        }

        $this->info(($dryRun ? 'Would import' : 'Imported')." {$imported} lead(s).");

        return self::SUCCESS;
    }
}
