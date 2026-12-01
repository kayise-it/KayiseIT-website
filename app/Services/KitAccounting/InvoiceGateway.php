<?php

namespace App\Services\KitAccounting;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Creates invoices in Kit Accounting and stores only an opaque local ref.
 */
class InvoiceGateway
{
    public function __construct(private KitAccountingClient $client)
    {
    }

    /**
     * @param  array<int, array{item?: string, name?: string, qty?: float|int, quantity?: float|int, price?: float|int, unit_price?: float|int, tax_rate?: float|int}>  $lineItems
     * @param  array<string, mixed>  $options
     */
    public function createForUser(User $user, array $lineItems, array $options = []): Invoice
    {
        $response = $this->createOnKit($user, $lineItems, $options);
        $kitInvoice = $response['invoice'] ?? [];

        return DB::transaction(function () use ($user, $kitInvoice) {
            $invoice = new Invoice();
            $invoice->user_id = $user->id;
            $this->applyKitRef($invoice, $kitInvoice);

            return $invoice->fresh();
        });
    }

    /**
     * @param  array<int, array{item?: string, name?: string, qty?: float|int, price?: float|int, tax_rate?: float|int}>  $lineItems
     * @param  array<string, mixed>  $options
     */
    public function bindExisting(Invoice $invoice, User $user, array $lineItems, array $options = []): Invoice
    {
        if ($invoice->kit_invoice_id) {
            return $this->refreshFromKit($invoice);
        }

        $options['invoice_no'] = $options['invoice_no'] ?? $invoice->invoice_no;
        $response = $this->createOnKit($user, $lineItems, $options);
        $kitInvoice = $response['invoice'] ?? [];

        return DB::transaction(function () use ($invoice, $kitInvoice) {
            $this->applyKitRef($invoice, $kitInvoice);

            return $invoice->fresh();
        });
    }

    public function refreshFromKit(Invoice $invoice): Invoice
    {
        if (! $invoice->kit_invoice_id) {
            throw new KitAccountingException('Invoice has no kit_invoice_id.', 'NOT_LINKED');
        }

        $response = $this->client->getInvoice($invoice->kit_invoice_id);
        $kitInvoice = $response['invoice'] ?? [];

        return DB::transaction(function () use ($invoice, $kitInvoice) {
            $this->applyKitRef($invoice, $kitInvoice);

            return $invoice->fresh();
        });
    }

    /**
     * @param  array<int, array<string, mixed>>  $lineItems
     * @param  array<string, mixed>  $options
     * @return array<string, mixed>
     */
    private function createOnKit(User $user, array $lineItems, array $options = []): array
    {
        $payload = [
            'customer' => [
                'external_ref' => (string) $user->id,
                'email' => $user->email,
                'first_name' => $user->name ?? $user->first_name ?? 'Customer',
                'last_name' => $user->surname ?? $user->last_name ?? '.',
                'phone' => $user->phone ?? $user->contact_number ?? '0000000000',
                'customer_type' => 'individual',
            ],
            'products' => array_values(array_map(function (array $row) {
                return [
                    'item' => $row['item'] ?? $row['name'] ?? 'Item',
                    'qty' => $row['qty'] ?? $row['quantity'] ?? 1,
                    'price' => $row['price'] ?? $row['unit_price'] ?? 0,
                    'tax_rate' => $row['tax_rate'] ?? 15,
                ];
            }, $lineItems)),
            'invoice_status' => $options['invoice_status'] ?? 'sent',
            'discount' => $options['discount'] ?? 0,
            'vat_inclusive' => (bool) ($options['vat_inclusive'] ?? false),
        ];

        if (! empty($options['invoice_no'])) {
            $payload['invoice_no'] = $options['invoice_no'];
        }
        if (! empty($options['amount_paid'])) {
            $payload['amount_paid'] = $options['amount_paid'];
        }

        return $this->client->createInvoice($payload);
    }

    /**
     * @param  array<string, mixed>  $kitInvoice
     */
    private function applyKitRef(Invoice $invoice, array $kitInvoice): void
    {
        $id = $kitInvoice['_id'] ?? $kitInvoice['id'] ?? '';
        if (is_array($id) && isset($id['$oid'])) {
            $id = $id['$oid'];
        }
        $invoice->kit_invoice_id = (string) $id;
        $invoice->invoice_no = (string) ($kitInvoice['invoice_no'] ?? $invoice->invoice_no);
        $invoice->invoice_status = (string) ($kitInvoice['invoice_status'] ?? 'draft');
        $invoice->kit_synced_at = now();
        $invoice->save();

        $invoice->kitDisplay = [
            'sub_total' => (float) ($kitInvoice['sub_total'] ?? 0),
            'vat_amount' => (float) ($kitInvoice['vat_amount'] ?? 0),
            'total' => (float) ($kitInvoice['total'] ?? 0),
        ];
    }
}
