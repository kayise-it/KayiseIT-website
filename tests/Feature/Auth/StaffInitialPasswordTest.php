<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffInitialPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_staff_sign_in_with_a_blank_password_and_must_create_one(): void
    {
        $user = User::factory()->create([
            'email' => 'new.staff@kayiseit.co.za',
            'password' => '',
        ]);
        $user->attachRole('staff');

        $this->post('/login', [
            'email' => 'new.staff@kayiseit.co.za',
            'password' => '',
        ])->assertRedirect(route('password.setup'));

        $this->assertAuthenticatedAs($user);

        $this->get('/dashboard')->assertRedirect(route('password.setup'));

        $this->post(route('password.setup.store'), [
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertRedirect(route('dashboard'));

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
        $this->get('/dashboard')->assertOk();
    }

    public function test_accounts_that_already_have_a_password_cannot_sign_in_blank(): void
    {
        User::factory()->create([
            'email' => 'existing@kayiseit.co.za',
        ]);

        $this->post('/login', [
            'email' => 'existing@kayiseit.co.za',
            'password' => '',
        ]);

        $this->assertGuest();
    }

    public function test_a_non_staff_account_with_a_blank_password_cannot_sign_in(): void
    {
        User::factory()->create([
            'email' => 'guest@kayiseit.co.za',
            'password' => '',
        ]);

        $this->post('/login', [
            'email' => 'guest@kayiseit.co.za',
            'password' => '',
        ]);

        $this->assertGuest();
    }
}
