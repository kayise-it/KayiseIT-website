<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Services\KitAccounting\KitAccountingClient;
use Illuminate\Console\Command;

class MigrateInvoicesToKit extends Command
{
    protected $signature = 'kit:migrate-invoices {--dry-run : Show what would be migrated without calling Kit}';

    protected $description = 'Legacy helper — Website no longer stores invoice SoT (kit_invoice_refs only)';

    public function handle(KitAccountingClient $client): int
    {
        if (! $client->configured()) {
            $this->error('Configure KIT_ACCOUNTING_BASE_URL, KIT_ACCOUNTING_M2M_TOKEN, and KIT_ACCOUNTING_COMPANY_ID first.');

            return self::FAILURE;
        }

        $missing = Invoice::query()->where(function ($q) {
            $q->whereNull('kit_invoice_id')->orWhere('kit_invoice_id', '');
        })->count();

        if ($missing > 0) {
            $this->warn("Found {$missing} kit_invoice_refs without kit_invoice_id — delete orphans manually.");
        } else {
            $this->info('No local invoice SoT to migrate. Invoices live in Kit; Website keeps kit_invoice_refs only.');
        }

        if ($this->option('dry-run')) {
            $this->line('(dry-run)');
        }

        return self::SUCCESS;
    }
}
