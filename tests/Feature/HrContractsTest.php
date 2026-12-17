<?php

namespace Tests\Feature;

use App\Mail\HrNotificationMail;
use App\Models\ContractSignatureSession;
use App\Models\Employee;
use App\Models\EmployeeContract;
use App\Models\JobTitle;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Contract tab → approve & send → staff accepts via link; leave → clearance.
 * Runs against the dev database inside a transaction.
 */
class HrContractsTest extends TestCase
{
    use DatabaseTransactions;

    protected function admin(): User
    {
        $admin = User::all()->first(fn (User $u) => $u->isSuperAdmin());
        if (! $admin) {
            $this->markTestSkipped('No superadmin user in this database.');
        }

        return $admin;
    }

    protected function employee(): Employee
    {
        $title = JobTitle::where('slug', 'business-developer')->first() ?? JobTitle::first();
        if (! $title) {
            $title = JobTitle::create(['name' => 'Business Developer', 'is_active' => true]);
        }

        return Employee::create([
            'first_name' => 'Testa', 'last_name' => 'Contracto', 'job_title' => $title?->name, 'job_title_id' => $title?->id,
            'email' => 'testa.'.Str::random(6).'@kayiseit.co.za', 'personal_email' => 'testa@example.com',
            'phone' => '0000000000', 'address' => '1 Test Street, Mbombela', 'province' => 'Mpumalanga', 'ID_number' => '90'.str_pad((string) random_int(0, 99999999999), 11, '0', STR_PAD_LEFT), 'date_of_birth' => '1990-01-01',
        ]);
    }

    protected function signaturePng(): string
    {
        $img = imagecreatetruecolor(40, 40);
        $ink = imagecolorallocate($img, 17, 24, 39);
        imagefilledrectangle($img, 4, 18, 36, 22, $ink);
        ob_start();
        imagepng($img);
        $bin = ob_get_clean();
        imagedestroy($img);

        return 'data:image/png;base64,'.base64_encode($bin);
    }

    protected function saveSignature(string $url): string
    {
        return $this->postJson($url, [
            'png' => $this->signaturePng(),
            'strokes' => [[['x' => 0.1, 'y' => 0.5], ['x' => 0.8, 'y' => 0.5]]],
        ])->assertOk()->json('token');
    }

    public function test_contract_flow_from_tab_to_acceptance(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $employee = $this->employee();

        $this->actingAs($admin)->get(route('dashboard.staff.view', ['id' => $employee->id, 'tab' => 'contract']))
            ->assertOk()->assertSee('Generate a new contract')->assertSee('Clause library');

        $this->actingAs($admin)->post(route('dashboard.staff.contracts.store', $employee->id), [
            'job_title_id' => $employee->job_title_id, 'contract_type' => 'fixed_term',
            'effective_date' => '2027-01-01', 'end_date' => '2027-08-31', 'probation_months' => 3,
            'monthly_salary' => 8000, 'hours_per_week' => 40, 'annual_leave_days' => 15,
            'custom_clauses' => [['title' => 'Cellphone allowance', 'body' => 'The Company pays R300 a month towards data.']],
        ])->assertRedirect();

        $contract = $employee->contracts()->latest('id')->firstOrFail();
        $this->assertSame('draft', $contract->status);

        $this->actingAs($admin)->get(route('dashboard.contracts.preview', $contract))
            ->assertOk()->assertSee('CELLPHONE ALLOWANCE')->assertSee('SCHEDULE 1', false)
            ->assertSee('CHECKING YOUR OWN WORK', false)
            ->assertSee('MONTHLY REPORTS', false)
            ->assertSee('The Company requires a monthly report', false)
            ->assertSee('checks that work three times', false)
            ->assertSee('the Company may dismiss', false)
            ->assertSee('Glossary')->assertSee('Contract of employment')->assertSee('BCEA');
        $draftPdf = $this->actingAs($admin)->get(route('dashboard.contracts.pdf', $contract));
        $draftPdf->assertOk();
        $this->assertStringStartsWith('%PDF', $draftPdf->getContent());
        $draftPdf->assertHeader('content-disposition', 'attachment; filename="'.$contract->reference.'-draft.pdf"');

        $this->actingAs($admin)->post(route('dashboard.contracts.send', $contract))->assertRedirect();
        $contract->refresh();
        $this->assertSame('sent', $contract->status);
        $this->assertEqualsWithDelta(72, now()->diffInHours($contract->expires_at), 1);

        $url = null;
        Mail::assertSent(HrNotificationMail::class, function ($m) use (&$url) {
            $url = $m->data['url'] ?? null;

            return $m->template === 'contract_offer' && $m->hasTo('testa@example.com');
        });
        $token = basename(parse_url($url, PHP_URL_PATH));

        auth()->logout();
        $this->get(route('contracts.review', $token))->assertOk()
            ->assertSee('Accept contract')
            ->assertSee('name="signed_name"', false)
            ->assertSee('readonly', false)
            ->assertSee('Taken from your staff record', false)
            ->assertDontSee('Change it only if the name on the contract is wrong', false)
            ->assertSee('id="open-pad"', false)
            ->assertSee('id="sign-qr"', false);

        $last4 = substr($employee->ID_number, -4);
        $wrong = str_pad((string) (((int) $last4 + 1) % 10000), 4, '0', STR_PAD_LEFT);
        $sign = $this->saveSignature(route('contracts.review.signature', $token));
        $this->post(route('contracts.review.accept', $token), ['signed_name' => 'Someone Else', 'id_last4' => $last4, 'agree' => 1, 'sign_token' => $sign])
            ->assertSessionHasErrors('signed_name');
        $this->post(route('contracts.review.accept', $token), ['signed_name' => 'Testa Contracto', 'id_last4' => $wrong, 'agree' => 1, 'sign_token' => $sign])
            ->assertSessionHasErrors('id_last4');
        $this->post(route('contracts.review.accept', $token), ['signed_name' => 'Testa Contracto', 'id_last4' => $last4, 'agree' => 1])
            ->assertSessionHasErrors('sign_token');
        $this->post(route('contracts.review.accept', $token), ['signed_name' => 'Testa Contracto', 'id_last4' => $last4, 'agree' => 1, 'sign_token' => $sign])
            ->assertOk()->assertSee('Welcome aboard');

        $contract->refresh();
        $this->assertSame('accepted', $contract->status);
        $this->assertNull($contract->token_hash);
        $this->assertNotNull($contract->signature_path);
        $this->assertStringContainsString('sig-drawing', $contract->body_html);
        Storage::disk('local')->assertExists($contract->signature_path);
        Storage::disk('local')->delete($contract->signature_path);
        $this->assertEqualsCanonicalizing(
            ['created', 'approved', 'email_sent', 'viewed', 'verification_failed', 'accepted', 'email_sent'],
            $contract->auditLogs()->pluck('event')->all()
        );
        Mail::assertSent(HrNotificationMail::class, fn ($m) => $m->template === 'contract_accepted' && str_starts_with((string) $m->pdfBinary, '%PDF'));

        $this->get(route('contracts.review', $token))->assertNotFound();

        $pdf = $this->actingAs($admin)->get(route('dashboard.contracts.pdf', $contract));
        $pdf->assertOk();
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        $this->actingAs($admin)->get(route('dashboard.staff.view', ['id' => $employee->id, 'tab' => 'contract']))
            ->assertSee('Download signed PDF')->assertSee('Signed date')->assertSee('Approved date')->assertSee('Created date')
            ->assertSee('Handwritten signature stored');
    }

    public function test_phone_qr_signature_previews_on_the_desktop_and_locks_to_one_phone(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $employee = $this->employee();
        $draft = $employee->contracts()->first();
        $draft->update(['monthly_salary' => 8000]);
        app(\App\Services\Hr\ContractWorkflow::class)->approveAndSend($draft->fresh(), $admin);

        $url = null;
        Mail::assertSent(HrNotificationMail::class, function ($m) use (&$url) {
            $url = $m->data['url'] ?? null;

            return $m->template === 'contract_offer';
        });
        $reviewToken = basename(parse_url($url, PHP_URL_PATH));
        auth()->logout();

        $started = $this->postJson(route('contracts.review.sign-session', $reviewToken))->assertOk();
        $sign = $started->json('token');
        $this->assertSame(48, strlen($sign));

        $page = $this->get(route('contracts.sign', $sign));
        $page->assertOk()->assertSee('Clear')->assertSee('Cancel')->assertSee('Save');
        $device = $page->getCookie('kit_sign_device');
        $this->assertNotNull($device);

        $this->get(route('contracts.sign', $sign))->assertStatus(409)->assertSee('already open');

        $strokes = [[['x' => 0.2, 'y' => 0.4], ['x' => 0.6, 'y' => 0.7]]];
        $this->withCredentials()->withCookie($device->getName(), $device->getValue())
            ->postJson(route('contracts.sign.strokes', $sign), ['strokes' => $strokes])
            ->assertOk();

        $this->getJson(route('contracts.sign.preview', $sign))
            ->assertOk()
            ->assertJsonPath('status', 'open')
            ->assertJsonPath('strokes.0.1.x', 0.6);

        $this->withCredentials()->withCookie($device->getName(), $device->getValue())
            ->postJson(route('contracts.sign.save', $sign), ['png' => $this->signaturePng(), 'strokes' => $strokes])
            ->assertOk()
            ->assertJsonPath('status', 'saved');

        $this->getJson(route('contracts.sign.preview', $sign))->assertOk()->assertJsonPath('status', 'saved');
        $this->get(route('contracts.sign.image', $sign))->assertOk()->assertHeader('content-type', 'image/png');

        $session = ContractSignatureSession::where('token_hash', hash('sha256', $sign))->first();
        $session->forceFill(['expires_at' => now()->subMinute()])->save();
        $this->getJson(route('contracts.sign.preview', $sign))->assertJsonPath('status', 'saved');

        $this->post(route('contracts.review.accept', $reviewToken), [
            'signed_name' => 'Testa Contracto',
            'id_last4' => substr($employee->ID_number, -4),
            'agree' => 1,
            'sign_token' => $sign,
        ])->assertOk()->assertSee('Welcome aboard');

        $this->get(route('contracts.sign.image', $sign))->assertNotFound();
        Storage::disk('local')->delete($draft->fresh()->signature_path);
    }

    public function test_new_employee_gets_a_draft_that_needs_salary_before_approval(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $employee = $this->employee();

        $draft = $employee->contracts()->first();
        $this->assertNotNull($draft, 'A draft contract should be generated for a new employee.');
        $this->assertSame('draft', $draft->status);
        $this->assertNull($draft->monthly_salary);
        $this->assertSame($employee->job_title_id, $draft->job_title_id);

        $this->actingAs($admin)->post(route('dashboard.contracts.send', $draft))->assertSessionHas('error');
        $this->assertSame('draft', $draft->fresh()->status);
        Mail::assertNothingSent();

        $this->actingAs($admin)->get(route('dashboard.staff.view', ['id' => $employee->id, 'tab' => 'contract']))
            ->assertSee('Add salary to approve');
    }

    public function test_only_superadmin_can_manage_contracts(): void
    {
        $employee = $this->employee();
        $draft = $employee->contracts()->first();

        $viewer = User::create(['name' => 'Admin Not Super', 'email' => 'viewer.'.Str::random(6).'@kayiseit.co.za', 'password' => bcrypt(Str::random(16))]);
        $viewer->attachRole('admin');
        $viewer->attachPermission('contracts.read');
        $viewer->attachPermission('contracts.manage');

        $this->actingAs($viewer)->get(route('dashboard.staff.view', ['id' => $employee->id, 'tab' => 'contract']))
            ->assertOk()->assertDontSee('Generate a new contract')->assertDontSee('Approve &amp; send', false)->assertDontSee('Clause library');
        $this->actingAs($viewer)->get(route('dashboard.contracts.preview', $draft))->assertForbidden();
        $this->actingAs($viewer)->post(route('dashboard.contracts.send', $draft))->assertForbidden();
        $this->actingAs($viewer)->post(route('dashboard.contracts.cancel', $draft))->assertForbidden();
        $this->actingAs($viewer)->put(route('dashboard.contracts.update', $draft), [])->assertForbidden();
        $this->actingAs($viewer)->post(route('dashboard.staff.contracts.store', $employee->id), [])->assertForbidden();
        $this->actingAs($viewer)->get(route('dashboard.contracts.clauses'))->assertForbidden();
    }

    public function test_employee_sees_signing_qr_on_their_own_contract(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $employee = $this->employee();
        $user = User::create(['name' => 'Testa Contracto', 'email' => $employee->email, 'password' => bcrypt(Str::random(16))]);
        $user->attachRole('staff');
        $employee->forceFill(['user_id' => $user->id])->save();

        $draft = $employee->contracts()->first();
        $draft->update(['monthly_salary' => 9000]);
        app(\App\Services\Hr\ContractWorkflow::class)->approveAndSend($draft, $admin);

        $this->actingAs($user)->get(route('dashboard.staff.view', ['id' => $employee->id, 'tab' => 'contract']))
            ->assertOk()
            ->assertSee('id="kit-sign"', false)
            ->assertSee('id="sign-qr"', false)
            ->assertSee('contract-sign.js', false)
            ->assertSee('Sign this contract')
            ->assertDontSee('Generate a new contract')
            ->assertDontSee('Approve &amp; send', false)
            ->assertDontSee('Clause library');
    }

    public function test_admin_added_staff_stay_off_the_list_until_superadmin_approves(): void
    {
        $admin = $this->admin();
        $other = User::create(['name' => 'Other Admin', 'email' => 'other.'.Str::random(6).'@kayiseit.co.za', 'password' => bcrypt(Str::random(16))]);
        $other->attachRole('admin');

        $hidden = Employee::create([
            'first_name' => 'Pending', 'last_name' => 'Person', 'job_title' => 'Tester',
            'email' => 'pending.'.Str::random(6).'@kayiseit.co.za',
            'phone' => '0000000000', 'address' => '1 Test Street', 'province' => 'Mpumalanga',
            'ID_number' => '91'.str_pad((string) random_int(0, 99999999999), 11, '0', STR_PAD_LEFT),
            'date_of_birth' => '1991-01-01',
            'approved_at' => null,
        ]);

        $this->actingAs($other)->get(route('admin.dashboard.staff'))
            ->assertOk()->assertDontSee($hidden->email)->assertDontSee('Waiting for your approval');
        $this->actingAs($admin)->get(route('admin.dashboard.staff'))
            ->assertOk()->assertSee('Waiting for your approval')->assertSee($hidden->email);
        $this->actingAs($other)->post(route('dashboard.staff.approve', $hidden->id))->assertForbidden();
        $this->actingAs($admin)->post(route('dashboard.staff.approve', $hidden->id))->assertRedirect();
        $this->assertNotNull($hidden->fresh()->approved_at);
        $this->actingAs($other)->get(route('admin.dashboard.staff'))->assertOk()->assertSee($hidden->email);
    }

    public function test_staff_member_signs_from_my_contract_when_logged_in(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $employee = $this->employee();
        $user = User::create(['name' => 'Testa Contracto', 'email' => $employee->email, 'password' => bcrypt(Str::random(16))]);
        $user->attachRole('staff');
        $employee->forceFill(['user_id' => $user->id])->save();

        $this->actingAs($user)->get(route('dashboard.profile'))->assertOk()->assertSee('being prepared');
        $this->actingAs($user)->get(route('dashboard.my-contract'))->assertOk()->assertSee('being prepared');

        $draft = $employee->contracts()->first();
        $draft->update(['monthly_salary' => 9000]);
        app(\App\Services\Hr\ContractWorkflow::class)->approveAndSend($draft, $admin);

        $this->actingAs($user)->get(route('dashboard.profile'))->assertSee('Review and sign');
        $this->actingAs($user)->get(route('dashboard.my-contract.pdf', $draft))->assertForbidden();
        $this->actingAs($user)->get(route('dashboard.my-contract'))->assertOk()->assertSee('Accept contract');
        $sign = $this->actingAs($user)->saveSignature(route('dashboard.my-contract.signature'));
        $this->actingAs($user)->post(route('dashboard.my-contract.accept'), [
            'signed_name' => 'Testa Contracto', 'id_last4' => substr($employee->ID_number, -4), 'agree' => 1, 'sign_token' => $sign,
        ])->assertOk()->assertSee('Download signed PDF');
        Storage::disk('local')->delete($draft->fresh()->signature_path);

        $this->assertTrue($draft->fresh()->isFullySigned());
        $pdf = $this->actingAs($user)->get(route('dashboard.my-contract.pdf', $draft));
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        $this->actingAs($user)->get(route('dashboard.profile'))->assertSee('Download signed PDF');

        // Someone else's contract PDF is off limits.
        $other = $this->employee()->contracts()->first();
        $this->actingAs($user)->get(route('dashboard.my-contract.pdf', $other))->assertForbidden();
    }

    public function test_unanswered_contract_lapses_after_72_hours(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $employee = $this->employee();
        $contract = $employee->contracts()->create([
            'job_title_id' => $employee->job_title_id, 'job_title_name' => 'Business Developer', 'reference' => EmployeeContract::nextReference(),
            'contract_type' => 'permanent', 'effective_date' => '2027-01-01', 'probation_months' => 0,
            'monthly_salary' => 8000, 'hours_per_week' => 40, 'annual_leave_days' => 15, 'status' => 'draft',
        ]);
        app(\App\Services\Hr\ContractWorkflow::class)->approveAndSend($contract, $admin);

        $this->travel(73)->hours();
        $this->artisan('contracts:process-deadlines')->assertSuccessful();

        $this->assertSame(EmployeeContract::STATUS_NOT_INTERESTED, $contract->fresh()->status);
        Mail::assertSent(HrNotificationMail::class, fn ($m) => $m->template === 'contract_lapsed');
    }

    public function test_leave_is_recorded_and_cleared(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $employee = $this->employee();

        $this->actingAs($admin)->get(route('dashboard.staff.view', ['id' => $employee->id, 'tab' => 'leave']))
            ->assertOk()->assertSee('Leave register');

        // Mon 22 – Fri 26 March 2027 includes Human Rights Day (observed Mon 22) and Good Friday (26).
        $this->actingAs($admin)->post(route('dashboard.staff.leave.store', $employee->id), [
            'leave_type' => 'annual', 'start_date' => '2027-03-22', 'end_date' => '2027-03-26', 'approve_now' => 1,
        ])->assertRedirect()->assertSessionHas('success');

        $leave = $employee->leaves()->firstOrFail();
        $this->assertSame('approved', $leave->status);
        $this->assertEquals(3.0, (float) $leave->days);
        $this->assertNotNull($leave->clearance_reference);
        Mail::assertSent(HrNotificationMail::class, fn ($m) => $m->template === 'leave_clearance' && $m->hasTo('testa@example.com'));

        $pdf = $this->actingAs($admin)->get(route('dashboard.leave.clearance', $leave));
        $this->assertStringStartsWith('%PDF', $pdf->getContent());

        $this->actingAs($admin)->post(route('dashboard.staff.leave.store', $employee->id), [
            'leave_type' => 'sick', 'start_date' => '2027-03-24', 'end_date' => '2027-03-24',
        ])->assertSessionHasErrors('start_date');
    }

    public function test_clause_library_page_and_non_admin_block(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->followingRedirects()->get(route('dashboard.contracts.clauses'))->assertOk()->assertSee('Contract clause library');

        $title = JobTitle::first();
        $this->actingAs($admin)->followingRedirects()->get(route('dashboard.contracts.clauses', ['scope' => $title->id]))->assertOk()->assertSee($title->name);

        $staff = User::all()->first(fn (User $u) => ! $u->isDashboardAdmin());
        if ($staff) {
            $this->actingAs($staff)->get(route('dashboard.contracts.clauses'))->assertForbidden();
        }
    }
}
