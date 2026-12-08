<?php

namespace Tests\Feature\Auth;

use App\Mail\TwoFactorCode;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class StaffClaimAndTwoFactorTest extends TestCase
{
    use RefreshDatabase;

    public function test_work_email_claim_shows_the_password_form_and_accepts_a_short_password(): void
    {
        config([
            'contracts.auto_draft_on_create' => false,
            'security.strict_passwords' => false,
            'security.two_factor_enabled' => false,
        ]);

        $employee = Employee::create([
            'first_name' => 'Aya',
            'last_name' => 'Dlamini',
            'email' => 'aya@kayiseit.co.za',
            'phone' => '0820000000',
            'address' => '1 Main Road',
            'province' => 'Mpumalanga',
            'ID_number' => '8001015009087',
            'date_of_birth' => '1980-01-01',
            'approved_at' => now(),
        ]);

        $this->post('/login', [
            'email' => 'aya@kayiseit.co.za',
            'password' => 'saved-browser-password',
        ])->assertRedirect(route('password.setup'));

        $this->assertAuthenticated();
        $this->assertSame((int) $employee->fresh()->user_id, (int) auth()->id());

        $this->get(route('password.setup'))->assertOk()->assertSee('Choose a password');

        $this->post(route('password.setup.store'), [
            'password' => 'a',
            'password_confirmation' => 'a',
        ])->assertRedirect(route('dashboard'));

        $user = $employee->user()->first()->fresh();
        $this->assertTrue(Hash::check('a', $user->password));
        $this->assertNotNull($user->password_set_at);
        $this->get('/dashboard')->assertOk();
    }

    public function test_staff_claim_link_opens_only_unclaimed_profiles(): void
    {
        config([
            'contracts.auto_draft_on_create' => false,
            'security.strict_passwords' => false,
            'security.two_factor_enabled' => false,
        ]);

        $employee = Employee::create([
            'first_name' => 'Aya',
            'last_name' => 'Dlamini',
            'email' => 'aya@kayiseit.co.za',
            'phone' => '0820000000',
            'address' => '1 Main Road',
            'province' => 'Mpumalanga',
            'ID_number' => '8001015009087',
            'date_of_birth' => '1980-01-01',
            'approved_at' => now(),
        ]);

        $this->get('/staffClaim')->assertOk()->assertSee('Claim your staff profile');

        $this->post('/staffClaim', [
            'email' => 'aya@kayiseit.co.za',
        ])->assertRedirect(route('password.setup'));

        $this->assertAuthenticated();
        $this->assertSame((int) $employee->fresh()->user_id, (int) auth()->id());

        auth()->logout();

        $claimed = User::factory()->create([
            'email' => 'claimed@kayiseit.co.za',
            'password_set_at' => now(),
        ]);
        $claimed->attachRole('staff');
        Employee::create([
            'first_name' => 'Claimed',
            'last_name' => 'Staff',
            'email' => 'claimed@kayiseit.co.za',
            'user_id' => $claimed->id,
            'phone' => '0820000001',
            'address' => '2 Main Road',
            'province' => 'Mpumalanga',
            'ID_number' => '8001015009088',
            'date_of_birth' => '1980-01-02',
            'approved_at' => now(),
        ]);

        $this->from('/staffClaim')->post('/staffClaim', [
            'email' => 'claimed@kayiseit.co.za',
        ])->assertRedirect('/staffClaim')->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->from('/staffClaim')->post('/staffClaim', [
            'email' => 'nobody@kayiseit.co.za',
        ])->assertRedirect('/staffClaim')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_two_factor_is_skipped_while_it_is_disabled(): void
    {
        config(['security.two_factor_enabled' => false]);

        $user = User::factory()->create([
            'password_set_at' => now(),
        ]);
        $user->attachRole('staff');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->get('/dashboard')->assertOk();
    }

    public function test_two_factor_email_code_is_required_when_enabled(): void
    {
        config(['security.two_factor_enabled' => true]);
        Mail::fake();

        $user = User::factory()->create([
            'password_set_at' => now(),
        ]);
        $user->attachRole('staff');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('two-factor.challenge'));

        $this->get(route('two-factor.challenge'))->assertOk();
        $this->get('/dashboard')->assertRedirect(route('two-factor.challenge'));

        $code = null;
        Mail::assertSent(TwoFactorCode::class, function (TwoFactorCode $mail) use (&$code) {
            $code = $mail->code;

            return true;
        });

        $this->post(route('two-factor.store'), [
            'code' => $code === '111111' ? '222222' : '111111',
        ])->assertSessionHasErrors('code');

        $this->post(route('two-factor.store'), [
            'code' => $code,
        ])->assertRedirect(route('dashboard'));

        $this->get('/dashboard')->assertOk();
    }
}
