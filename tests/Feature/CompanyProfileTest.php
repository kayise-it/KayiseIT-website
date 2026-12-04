<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Letterhead;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CompanyProfileTest extends TestCase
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

    public function test_general_settings_shows_the_company_profile(): void
    {
        $this->actingAs($this->admin())
            ->get(route('dashboard.settings', ['tab' => 'general']))
            ->assertOk()
            ->assertSee('Company profile')
            ->assertSee('2015/184122/07')
            ->assertSee('info@kayiseit.co.za')
            ->assertSee('Thando Vuyani Hlophe');
    }

    public function test_saving_the_profile_updates_letterhead_details(): void
    {
        $this->actingAs($this->admin())
            ->post(route('dashboard.settings.update'), [
                'section' => 'company',
                'name' => 'KAYISE IT',
                'legal_name' => 'KAYISE IT (Pty) Limited',
                'registration' => '2015/184122/07',
                'vat' => '9321663180',
                'phone' => '+27 11 000 0000',
                'email' => 'info@kayiseit.co.za',
                'website' => 'www.kayiseit.com',
                'header_address' => "Office 2, Second Floor, Nelbro Building,\n39B Brown Street, Nelspruit,\n1200",
                'footer_address' => '39B Brown Street, Nelspruit , South Africa, 1200',
                'directors' => 'Thando Hlophe',
                'signatory_name' => 'Thando Vuyani Hlophe',
                'signatory_capacity' => 'Chief Executive Officer and Director',
            ])
            ->assertRedirect(route('dashboard.settings', ['tab' => 'general']));

        $this->assertSame(
            'Office 2, Second Floor, Nelbro Building, 39B Brown Street, Nelspruit, 1200',
            config('company.address')
        );
        $this->assertSame('+27 11 000 0000', config('company.phone'));
        $this->assertSame('+27 11 000 0000', Letterhead::company()['phone']);
        $this->assertSame('https://www.kayiseit.com', config('company.website_url'));
        $this->assertSame(
            ['Office 2, Second Floor, Nelbro Building,', '39B Brown Street, Nelspruit,', '1200'],
            config('company.header_address')
        );
    }

    public function test_public_contact_page_uses_the_company_profile(): void
    {
        $phone = '+27 10 111 2222';
        config([
            'company.phone' => $phone,
            'company.email' => 'hello@example.com',
            'company.name' => 'Profile Trading Name',
            'company.address' => '1 Profile Street, Nelspruit',
        ]);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Profile Trading Name')
            ->assertSee($phone)
            ->assertSee('hello@example.com')
            ->assertSee('1 Profile Street, Nelspruit')
            ->assertSee('tel:+27101112222', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Profile Trading Name')
            ->assertSee($phone)
            ->assertSee('hello@example.com');
    }
}
