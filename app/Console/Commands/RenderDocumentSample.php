<?php

namespace App\Console\Commands;

use App\Models\Employee;
use App\Models\EmployeeContract;
use App\Models\EmployeeLeave;
use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\User;
use App\Services\Documents\OfficialPdf;
use App\Services\Hr\ContractBuilder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class RenderDocumentSample extends Command
{
    protected $signature = 'documents:sample {type=contract : contract, leave, quotation, or invoice}';

    protected $description = 'Write a sample official PDF to storage/app/samples without saving anything to the database';

    public function handle(ContractBuilder $builder): int
    {
        $type = strtolower(str_replace('_', '-', (string) $this->argument('type')));
        if (in_array($type, ['clearance', 'leave-clearance'], true)) {
            $type = 'leave';
        }
        if ($type === 'quote') {
            $type = 'quotation';
        }

        try {
            [$reference, $binary] = match ($type) {
                'contract' => $this->contract($builder),
                'leave' => $this->leave(),
                'quotation' => $this->quotation(),
                'invoice' => $this->invoice(),
                default => throw new \InvalidArgumentException('Unknown type "'.$type.'". Use contract, leave, quotation, or invoice.'),
            };
        } catch (\InvalidArgumentException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $path = 'samples/'.$reference.'-sample.pdf';
        Storage::disk('local')->put($path, $binary);
        $this->info(storage_path('app/'.$path));

        return self::SUCCESS;
    }

    /**
     * @return array{0: string, 1: string}
     */
    protected function contract(ContractBuilder $builder): array
    {
        $employee = (new Employee())->forceFill([
            'first_name' => 'Amahle',
            'last_name' => 'Dlamini',
            'job_title' => 'Business Developer',
            'ID_number' => '9001015800084',
            'address' => '12 Henshall Street, Nelspruit',
        ]);

        $contract = (new EmployeeContract())->forceFill([
            'reference' => 'KIT-EC-'.now()->format('Y').'-SAMPLE',
            'job_title_name' => 'Business Developer',
            'contract_type' => 'permanent',
            'effective_date' => '2026-03-01',
            'probation_months' => 3,
            'monthly_salary' => 18000,
            'hours_per_week' => 40,
            'annual_leave_days' => 15,
            'status' => EmployeeContract::STATUS_ACCEPTED,
            'approved_at' => now()->subDays(2),
            'approved_by_name' => 'Thando Vuyani Hlophe',
            'responded_at' => now()->subDay(),
            'signed_name' => 'Amahle Dlamini',
            'signed_ip' => '127.0.0.1',
        ]);
        $contract->created_at = now()->subDays(3);
        $contract->setRelation('employee', $employee);

        $html = $builder->render($contract);
        if ($contract->exists) {
            throw new \RuntimeException('Sample contract was saved. It must stay unsaved.');
        }

        return [$contract->reference, OfficialPdf::make('admin.dashboard.hr.contract_pdf', [
            'contract' => $contract,
            'html' => $html,
        ])->output()];
    }

    /**
     * @return array{0: string, 1: string}
     */
    protected function leave(): array
    {
        $employee = (new Employee())->forceFill([
            'first_name' => 'Amahle',
            'last_name' => 'Dlamini',
            'job_title' => 'Business Developer',
            'ID_number' => '9001015800084',
        ]);
        $reference = 'KIT-LV-'.now()->format('Y').'-SAMPLE';
        $leave = (new EmployeeLeave())->forceFill([
            'leave_type' => 'annual',
            'start_date' => '2026-12-14',
            'end_date' => '2026-12-18',
            'days' => 5,
            'reason' => 'Family travel',
            'status' => 'approved',
            'clearance_reference' => $reference,
            'decided_by_name' => 'Thando Vuyani Hlophe',
            'decided_at' => now()->subDay(),
            'decision_note' => 'Approved.',
        ]);

        $cycle = '1 Jan 2026 – 31 Dec 2026';
        $balances = [
            'annual' => ['label' => 'Annual leave', 'cycle' => $cycle, 'accrued' => 15, 'taken' => 5, 'balance' => 10],
            'sick' => ['label' => 'Sick leave', 'cycle' => '1 Jan 2026 – 31 Dec 2028', 'accrued' => 30, 'taken' => 0, 'balance' => 30],
            'family_responsibility' => ['label' => 'Family responsibility leave', 'cycle' => $cycle, 'accrued' => 3, 'taken' => 0, 'balance' => 3],
        ];

        return [$reference, OfficialPdf::make('admin.dashboard.hr.leave_clearance', compact('leave', 'employee', 'balances'))->output()];
    }

    /**
     * @return array{0: string, 1: string}
     */
    protected function quotation(): array
    {
        $client = (new User())->forceFill([
            'name' => 'Nelspruit Hardware',
            'email' => 'accounts@nelspruithardware.example',
        ]);
        $quotation = new Quotation();
        $quotation->quotation_no = 'KIT-Q-SAMPLE';
        $quotation->total_price = '18000.00';
        $quotation->vat = '2700.00';
        $quotation->total_vat = '20700.00';
        $quotation->created_at = now();
        $items = collect(range(1, 16))->map(fn (int $i) => (object) [
            'item' => 'Professional service, line '.$i,
            'price' => '1000.00',
            'qty' => 1,
            'sub_total' => '1000.00',
        ]);

        return ['KIT-Q-SAMPLE', OfficialPdf::make('pdf.quotation', compact('client', 'quotation', 'items'))->output()];
    }

    /**
     * @return array{0: string, 1: string}
     */
    protected function invoice(): array
    {
        $invoice = new Invoice();
        $invoice->invoice_no = 'KIT-INV-SAMPLE';
        $invoice->kitDisplay = ['sub_total' => 8000.00];
        $invoice->created_at = now();
        $items = collect(range(1, 16))->map(fn (int $i) => (object) [
            'name' => 'Delivered service, line '.$i,
            'price' => '500.00',
            'qty' => 1,
            'sub_total' => '500.00',
        ]);

        return ['KIT-INV-SAMPLE', OfficialPdf::make('pdf.invoice', compact('invoice', 'items'))->output()];
    }
}
