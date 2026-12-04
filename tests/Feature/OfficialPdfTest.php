<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\EmployeeContract;
use App\Models\EmployeeLeave;
use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\User;
use App\Services\Documents\OfficialPdf;
use App\Support\Letterhead;
use Tests\TestCase;

class OfficialPdfTest extends TestCase
{
    public function test_every_official_pdf_embeds_the_letterhead_logo(): void
    {
        $logo = config('company.logo_path');
        $info = getimagesize($logo);
        $this->assertIsArray($info);

        foreach ($this->documents() as $name => $binary) {
            $this->assertTrue(str_starts_with($binary, '%PDF'), $name.' does not start with %PDF');
            $this->assertTrue(str_contains($binary, '/Subtype /Image'), $name.' has no embedded image');
            $this->assertTrue(str_contains($binary, 'Aptos'), $name.' does not embed Aptos');
            $this->assertTrue(str_contains($binary, '/Width '.$info[0]), $name.' is missing the letterhead logo');
            $this->assertTrue(str_contains($binary, '/Height '.$info[1]), $name.' is missing the letterhead logo');
            $this->assertGreaterThan(20_000, strlen($binary), $name);
        }
    }

    /**
     * @return array<string, string>
     */
    protected function documents(): array
    {
        $employee = (new Employee())->forceFill([
            'first_name' => 'Amahle', 'last_name' => 'Dlamini', 'job_title' => 'Analyst', 'ID_number' => '9001015800084',
        ]);
        $contract = (new EmployeeContract())->forceFill([
            'reference' => 'KIT-EC-TEST',
            'status' => EmployeeContract::STATUS_ACCEPTED,
            'approved_at' => now(),
            'approved_by_name' => 'Thando Vuyani Hlophe',
            'responded_at' => now(),
            'signed_name' => 'Amahle Dlamini',
            'signed_ip' => '127.0.0.1',
        ]);
        $contract->created_at = now();
        $contract->setRelation('employee', $employee);

        $leave = (new EmployeeLeave())->forceFill([
            'leave_type' => 'annual',
            'start_date' => '2026-12-14',
            'end_date' => '2026-12-16',
            'days' => 3,
            'status' => 'approved',
            'clearance_reference' => 'KIT-LV-TEST',
            'decided_by_name' => 'Thando Vuyani Hlophe',
            'decided_at' => now(),
        ]);
        $balances = [
            'annual' => ['label' => 'Annual leave', 'cycle' => '2026', 'accrued' => 15, 'taken' => 3, 'balance' => 12],
            'sick' => ['label' => 'Sick leave', 'cycle' => '2026', 'accrued' => 30, 'taken' => 0, 'balance' => 30],
            'family_responsibility' => ['label' => 'Family responsibility leave', 'cycle' => '2026', 'accrued' => 3, 'taken' => 0, 'balance' => 3],
        ];

        $client = (new User())->forceFill(['name' => 'Nelspruit Hardware', 'email' => 'accounts@example.com']);
        $quotation = new Quotation();
        $quotation->quotation_no = 'KIT-Q-TEST';
        $quotation->total_price = '1000.00';
        $quotation->vat = '150.00';
        $quotation->total_vat = '1150.00';
        $quotation->created_at = now();
        $quoteItems = collect([(object) ['item' => 'Design', 'price' => '1000.00', 'qty' => 1, 'sub_total' => '1000.00']]);

        $invoice = new Invoice();
        $invoice->invoice_no = 'KIT-INV-TEST';
        $invoice->total_price = '1000.00';
        $invoice->created_at = now();
        $invoiceItems = collect([(object) ['name' => 'Design', 'price' => '1000.00', 'qty' => 1, 'sub_total' => '1000.00']]);

        return [
            'contract' => OfficialPdf::make('admin.dashboard.hr.contract_pdf', [
                'contract' => $contract,
                'html' => '<section class="clause"><h3>1. SAMPLE</h3><p class="para"><span class="num">1.1</span><span class="text">Sample clause.</span></p></section>',
            ])->output(),
            'leave' => OfficialPdf::make('admin.dashboard.hr.leave_clearance', compact('leave', 'employee', 'balances'))->output(),
            'quotation' => OfficialPdf::make('pdf.quotation', ['client' => $client, 'quotation' => $quotation, 'items' => $quoteItems])->output(),
            'invoice' => OfficialPdf::make('pdf.invoice', ['invoice' => $invoice, 'items' => $invoiceItems])->output(),
        ];
    }

    public function test_letterhead_footer_uses_the_template_wording(): void
    {
        $lines = Letterhead::footerLines();
        $flat = implode(' ', array_map(fn ($row) => $row['left'].' '.$row['right'], $lines));

        $this->assertStringContainsString('KAYISE IT (Pty) Limited', $flat);
        $this->assertStringContainsString('39B Brown Street, Nelspruit , South Africa, 1200', $flat);
        $this->assertStringContainsString('2015/184122/07', $flat);
        $this->assertStringContainsString('Thando Hlophe', $flat);
        $this->assertStringContainsString('9321663180', $flat);
        $this->assertStringContainsString('+27 87 702 2625', $flat);
        $this->assertStringContainsString('www.kayiseit.com', $flat);
    }
}
