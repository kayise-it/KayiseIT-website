<?php

namespace Tests\Feature;

use App\Models\BrandBibleTile;
use App\Models\Permission;
use App\Models\PermissionGroup;
use App\Models\User;
use App\Support\StaffPermissionCatalog;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class BrandBibleTest extends TestCase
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

    public function test_brand_bible_shows_the_recorded_identity_and_a_sidebar_link(): void
    {
        $this->actingAs($this->admin())
            ->get(route('dashboard.brand'))
            ->assertOk()
            ->assertSee('Company brand bible')
            ->assertSee('Brand bible')
            ->assertDontSee('2015/184122/07')
            ->assertDontSee('info@kayiseit.co.za')
            ->assertSee('Company font')
            ->assertSee('Colours')
            ->assertSee('Website')
            ->assertSee('Documents')
            ->assertSee('#00B050')
            ->assertSee('#59BB55')
            ->assertSee('KIT_Template.dotx')
            ->assertSee('resources/views/pdf/invoice.blade.php')
            ->assertSee('Montserrat')
            ->assertSee('Add tile');
    }

    public function test_tiles_can_be_created_updated_and_deleted(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('dashboard.brand.store'), [
            'title' => 'Mosaic test tile',
            'kicker' => 'Test',
            'body' => 'A tile made in the test.',
            'swatch' => '00b050',
            'size' => 'wide',
            'sort_order' => 5,
        ])->assertRedirect(route('dashboard.brand'));

        $tile = BrandBibleTile::query()->where('title', 'Mosaic test tile')->first();
        $this->assertNotNull($tile);
        $this->assertSame('#00B050', $tile->swatch);
        $this->assertSame('wide', $tile->size);

        $this->actingAs($admin)->put(route('dashboard.brand.update', $tile), [
            'title' => 'Mosaic test tile revised',
            'body' => 'Updated copy.',
            'size' => 'small',
            'sort_order' => 6,
        ])->assertRedirect(route('dashboard.brand'));

        $this->assertSame('Mosaic test tile revised', $tile->fresh()->title);

        $this->actingAs($admin)
            ->get(route('dashboard.brand', ['tile' => $tile->id]))
            ->assertOk()
            ->assertSee('Edit tile')
            ->assertSee('Mosaic test tile revised');

        $this->actingAs($admin)
            ->delete(route('dashboard.brand.destroy', $tile))
            ->assertRedirect(route('dashboard.brand'));

        $this->assertNull($tile->fresh());
    }

    public function test_view_permission_cannot_change_tiles(): void
    {
        StaffPermissionCatalog::ensure();

        $user = User::create([
            'name' => 'Brand Reader',
            'email' => 'reader.'.Str::random(6).'@kayiseit.co.za',
            'password' => bcrypt(Str::random(16)),
        ]);
        $user->attachRole('staff');
        $user->attachPermission('brand.read');

        $this->actingAs($user)->get(route('dashboard.brand'))
            ->assertOk()
            ->assertDontSee('Add tile');

        $this->actingAs($user)->post(route('dashboard.brand.store'), [
            'title' => 'Should not save',
            'size' => 'small',
            'sort_order' => 1,
        ])->assertForbidden();
    }

    public function test_letterhead_template_downloads_for_someone_with_access(): void
    {
        $response = $this->actingAs($this->admin())->get(route('dashboard.brand.letterhead'));

        $response->assertOk();
        $response->assertDownload('KIT_Template.dotx');
    }

    public function test_staff_without_the_permission_cannot_open_it(): void
    {
        $user = User::create([
            'name' => 'No Brand',
            'email' => 'nobrand.'.Str::random(6).'@kayiseit.co.za',
            'password' => bcrypt(Str::random(16)),
        ]);
        $user->attachRole('staff');

        $this->actingAs($user)->get(route('dashboard.brand'))->assertForbidden();
    }

    public function test_new_brand_permission_is_added_to_leadership(): void
    {
        $group = PermissionGroup::query()->where('name', 'leadership')->first();
        if (! $group) {
            $this->markTestSkipped('No leadership permission group.');
        }

        Permission::query()->where('name', 'brand.read')->delete();

        StaffPermissionCatalog::ensure();

        $names = $group->fresh()->permissions()->pluck('name');
        $this->assertTrue($names->contains('brand.read'));
        $this->assertArrayHasKey('brand.read', StaffPermissionCatalog::all());
    }
}
