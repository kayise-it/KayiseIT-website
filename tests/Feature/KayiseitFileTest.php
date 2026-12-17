<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Support\KayiseitFile;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class KayiseitFileTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    protected function requireUsersTable(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasTable('roles')) {
            $this->markTestSkipped('users/roles tables not available in this test database.');
        }
    }

    protected function adminRole(): Role
    {
        return Role::firstOrCreate(
            ['name' => 'admin'],
            ['display_name' => 'Admin', 'description' => 'Admin']
        );
    }

    protected function makeAdmin(string $email): User
    {
        $this->requireUsersTable();

        $user = User::query()->where('email', $email)->first();
        if (! $user) {
            $user = User::factory()->create([
                'email' => $email,
                'password' => bcrypt('secret-password'),
            ]);
        }

        $role = $this->adminRole();
        if (! $user->hasRole('admin')) {
            $user->attachRole($role);
        }

        return $user->fresh();
    }

    protected function superadmin(): User
    {
        return $this->makeAdmin(User::SUPERADMIN_EMAIL);
    }

    protected function otherAdmin(): User
    {
        return $this->makeAdmin('other.'.Str::random(6).'@kayiseit.co.za');
    }

    public function test_seed_file_contains_company_details(): void
    {
        $data = KayiseitFile::seed();

        $this->assertSame('KAYISE IT', $data['name']);
        $this->assertSame('2015/184122/07', $data['registration']);
        $this->assertSame('201518412207', $data['registration_digits']);
        $this->assertSame('9321663180', $data['income_tax']);
        $this->assertSame('4450296860', $data['vat']);
        $this->assertSame('NL00000818', $data['sdl']);
        $this->assertSame('L660805583', $data['sdl_levy']);
        $this->assertSame('86006', $data['sic_code']);
        $this->assertSame('62764618959', $data['bank']['account_number']);
        $this->assertSame('250655', $data['bank']['branch_code']);
        $this->assertSame('7660805583', $data['paye']);
        $this->assertSame('U660805583', $data['uif']);
        $this->assertStringContainsString('Mbombela', $data['address']['full']);
        $this->assertStringContainsString('39b Brown Street', $data['address']['full']);
        $this->assertNotEmpty($data['summary']);
        $this->assertNotEmpty($data['services']);
        $this->assertNotEmpty($data['ai_representation']);
    }

    public function test_superadmin_can_view_and_save_the_file(): void
    {
        $admin = $this->superadmin();

        $this->actingAs($admin)
            ->get(route('dashboard.kayiseit'))
            ->assertOk()
            ->assertSee('KAYISEIT file')
            ->assertSee('2015/184122/07')
            ->assertSee('4450296860')
            ->assertSee('62764618959')
            ->assertSee('Suite 2, 2nd Floor, Nelbro Building');

        $form = KayiseitFile::form();
        $form['summary'] = 'Updated summary for the test.';

        $this->actingAs($admin)
            ->put(route('dashboard.kayiseit.update'), $form)
            ->assertRedirect(route('dashboard.kayiseit'));

        $saved = KayiseitFile::get();
        $this->assertSame('Updated summary for the test.', $saved['summary']);
        $this->assertTrue(Storage::disk('local')->exists(KayiseitFile::STORAGE_KEY));
    }

    public function test_non_superadmin_cannot_open_or_edit_the_file(): void
    {
        $viewer = $this->otherAdmin();

        $this->actingAs($viewer)
            ->get(route('dashboard.kayiseit'))
            ->assertForbidden();

        $this->actingAs($viewer)
            ->put(route('dashboard.kayiseit.update'), KayiseitFile::form())
            ->assertForbidden();

        $this->actingAs($viewer)
            ->post(route('dashboard.kayiseit.reset'))
            ->assertForbidden();

        $this->assertFalse(Storage::disk('local')->exists(KayiseitFile::STORAGE_KEY));
    }

    public function test_nav_link_is_superadmin_only(): void
    {
        $this->actingAs($this->superadmin())
            ->get(route('dashboard.kayiseit'))
            ->assertOk()
            ->assertSee('KAYISEIT file')
            ->assertSee(route('dashboard.kayiseit'), false);

        $this->actingAs($this->otherAdmin())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee(route('dashboard.kayiseit'), false);
    }
}
