<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\JobTitle;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class StaffDocumentsTabTest extends TestCase
{
    use DatabaseTransactions;

    protected function admin(): User
    {
        $admin = User::all()->first(fn (User $u) => $u->isDashboardAdmin());
        if (! $admin) {
            $this->markTestSkipped('No admin user in this database.');
        }

        return $admin;
    }

    protected function employee(): Employee
    {
        $title = JobTitle::query()->first();

        return Employee::create([
            'first_name' => 'Doku',
            'last_name' => 'Mento',
            'job_title' => $title?->name,
            'job_title_id' => $title?->id,
            'email' => 'doku.'.Str::random(6).'@kayiseit.co.za',
            'phone' => '0000000000',
            'address' => '1 Test Street, Mbombela',
            'province' => 'Mpumalanga',
            'ID_number' => '90'.str_pad((string) random_int(0, 99999999999), 11, '0', STR_PAD_LEFT),
            'date_of_birth' => '1990-01-01',
        ]);
    }

    public function test_details_tab_hides_uploads_and_warns_when_files_are_missing(): void
    {
        $employee = $this->employee();

        $details = $this->actingAs($this->admin())
            ->get(route('dashboard.staff.view', $employee->id));

        $details->assertOk();
        $details->assertSee('Documents');
        $details->assertSee('fa-exclamation-triangle', false);
        $details->assertSee('Missing: ID Copy, Bank confirmation letter, CV, SARS Income Tax', false);
        $details->assertDontSee('name="id_copy"', false);
        $details->assertDontSee('Verification Status');
    }

    public function test_documents_tab_saves_an_upload_and_clears_the_caution_when_complete(): void
    {
        $employee = $this->employee();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('dashboard.staff.view', ['id' => $employee->id, 'tab' => 'documents']))
            ->assertOk()
            ->assertSee('name="id_copy"', false)
            ->assertSee('Still needed: ID Copy, Bank confirmation letter, CV, SARS Income Tax');

        $file = UploadedFile::fake()->create('id.pdf', 20, 'application/pdf');

        $this->actingAs($admin)
            ->put(route('dashboard.staff.update', $employee->id), [
                'form_section' => 'documents',
                'id_copy' => $file,
                'proof_address_verifi_doc' => '1',
            ])
            ->assertRedirect(route('dashboard.staff.view', ['id' => $employee->id, 'tab' => 'documents']));

        $employee->refresh();
        $this->assertNotNull($employee->id_copy_path);
        $this->assertTrue($employee->id_verifi_doc);
        $this->assertTrue($employee->proof_address_verifi_doc);
        $this->assertStringContainsString('ID_Copy', $employee->id_copy_path);

        $this->actingAs($admin)
            ->get(route('dashboard.staff.view', ['id' => $employee->id, 'tab' => 'documents']))
            ->assertSee('fa-exclamation-triangle', false)
            ->assertDontSee('Still needed: ID Copy');

        $employee->update([
            'bank_confirmation_path' => 'Staff/doku_mento/Bank_Confirmation/bank_confirmation.pdf',
            'cv_path' => 'Staff/doku_mento/CV/cv.pdf',
            'sars_income_tax_path' => 'Staff/doku_mento/SARS_Income_Tax/sars_income_tax.pdf',
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard.staff.view', $employee->id))
            ->assertOk()
            ->assertDontSee('fa-exclamation-triangle', false);

        if ($employee->id_copy_path && is_file(base_path($employee->id_copy_path))) {
            File::deleteDirectory(dirname(base_path($employee->id_copy_path), 2));
        }
    }
}
