<?php

namespace Tests\Feature;

use App\Models\BrandFont;
use App\Models\BrandFontFile;
use App\Models\BrandLogo;
use App\Models\User;
use App\Support\Letterhead;
use App\Support\StaffPermissionCatalog;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class BrandKitTest extends TestCase
{
    use DatabaseTransactions;

    /** @var list<string> */
    protected array $cleanup = [];

    protected function tearDown(): void
    {
        foreach ($this->cleanup as $path) {
            if (is_file($path)) {
                File::delete($path);
            }
        }

        parent::tearDown();
    }

    protected function admin(): User
    {
        $admin = User::all()->first(fn (User $user) => $user->isDashboardAdmin());
        if (! $admin) {
            $this->markTestSkipped('No admin user in this database.');
        }

        return $admin;
    }

    public function test_company_font_is_used_on_the_site_and_can_be_replaced_or_assigned(): void
    {
        if (! is_file(resource_path('fonts/aptos/Aptos.ttf'))) {
            $this->markTestSkipped('Aptos file is missing.');
        }

        $admin = $this->admin();
        $first = 'Kayise Test Face '.Str::random(4);
        $second = 'Kayise Heading Face '.Str::random(4);

        $this->actingAs($admin)->post(route('dashboard.brand.fonts.store'), [
            'name' => $first,
            'weight' => 400,
            'style' => 'normal',
            'is_company' => '1',
            'file' => $this->fontUpload(),
        ])->assertRedirect(route('dashboard.brand'));

        $company = BrandFont::query()->where('name', $first)->first();
        $this->assertNotNull($company);
        $this->assertTrue($company->is_company);
        $this->rememberFontFiles($company);

        auth()->logout();
        $this->get(route('login'))
            ->assertOk()
            ->assertSee($first, false)
            ->assertSee('html body, html body *', false);

        $this->assertSame($first, Letterhead::documentFamily());
        $this->assertStringContainsString($first, Letterhead::fontFaceCss(true));
        $this->assertStringContainsString($first, Letterhead::fontStack());
        $this->assertStringContainsString($first, Letterhead::fontStack('email'));
        $this->assertStringNotContainsString('"', Letterhead::fontStack('email'));
        $this->assertStringContainsString("'".$first."'", Letterhead::fontStack('email'));

        $this->actingAs($admin)->post(route('dashboard.brand.fonts.store'), [
            'name' => $second,
            'weight' => 700,
            'style' => 'normal',
            'file' => $this->fontUpload('Aptos-Bold.ttf'),
        ])->assertRedirect(route('dashboard.brand'));

        $heading = BrandFont::query()->where('name', $second)->first();
        $this->assertNotNull($heading);
        $this->rememberFontFiles($heading);

        $this->actingAs($admin)->post(route('dashboard.brand.fonts.assign'), [
            'brand_font_id' => $heading->id,
            'targets' => ['h1', 'h2'],
        ])->assertRedirect(route('dashboard.brand'));

        $this->assertTrue($company->fresh()->is_company);
        auth()->logout();
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('html body h1', false)
            ->assertSee($second, false)
            ->assertSee($first, false);

        $this->assertStringContainsString($second, Letterhead::documentRules());

        $this->actingAs($admin)->post(route('dashboard.brand.fonts.company', $heading))
            ->assertRedirect(route('dashboard.brand'));

        $this->assertFalse($company->fresh()->is_company);
        $this->assertTrue($heading->fresh()->is_company);
        $this->assertSame($second, Letterhead::documentFamily());

        $file = BrandFontFile::query()->where('brand_font_id', $company->id)->first();
        $this->get(route('brand.font.file', ['file' => basename($file->path)]))->assertOk();
    }

    public function test_theme_colours_update_live_css_and_letterhead(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('dashboard.brand.colors.update'), [
            'colors' => [
                'navy' => '#111111',
                'blue' => '#2244AA',
                'green' => '#336633',
                'bright_green' => '#33CC66',
                'page' => '#FFFFFF',
                'text' => '#222222',
                'footer_green' => '#00AA44',
                'header_green' => '#66BB55',
            ],
        ])->assertRedirect(route('dashboard.brand'));

        $this->assertSame('#2244AA', \App\Support\BrandKit::color('blue'));
        $this->assertSame('#00AA44', \App\Support\Letterhead::company()['brand_green']);
        $this->assertSame('#66BB55', \App\Support\Letterhead::company()['header_green']);
        $this->assertStringContainsString('--ki-blue:#2244AA', \App\Support\BrandKit::themeCss());
    }

    public function test_svg_logo_is_stored_without_script_and_used_as_the_icon(): void
    {
        $admin = $this->admin();
        if (BrandLogo::query()->where('slot', 'icon')->exists()) {
            $this->markTestSkipped('Icon logo is already set.');
        }

        $svg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 10 10"><script>alert(1)</script><rect width="10" height="10" fill="#183ea4"/></svg>
SVG;

        $this->actingAs($admin)->post(route('dashboard.brand.logos.store'), [
            'slot' => 'icon',
            'file' => UploadedFile::fake()->createWithContent('mark.svg', $svg),
        ])->assertRedirect(route('dashboard.brand'));

        $logo = BrandLogo::query()->where('slot', 'icon')->first();
        $this->assertNotNull($logo);
        $this->cleanup[] = public_path($logo->path);
        $stored = File::get(public_path($logo->path));
        $this->assertStringNotContainsString('<script', $stored);
        $this->assertStringContainsString('<svg', $stored);

        $this->actingAs($admin)->get(route('dashboard.brand'))
            ->assertOk()
            ->assertSee('Icon only')
            ->assertSee('White main logo')
            ->assertSee('White side by side')
            ->assertSee('White icon only')
            ->assertSee('Text only')
            ->assertSee('White text only')
            ->assertDontSee('Symbol above the name. Used on the large page hero.', false)
            ->assertSee($logo->path, false);

        $this->assertSame(asset($logo->path), \App\Support\BrandKit::favicon()['href']);
    }

    public function test_a_reader_cannot_upload_a_font(): void
    {
        StaffPermissionCatalog::ensure();

        $user = User::create([
            'name' => 'Brand Reader',
            'email' => 'kit-reader.'.Str::random(6).'@kayiseit.co.za',
            'password' => bcrypt(Str::random(16)),
        ]);
        $user->attachRole('staff');
        $user->attachPermission('brand.read');

        $this->actingAs($user)->post(route('dashboard.brand.fonts.store'), [
            'name' => 'Blocked Face',
            'weight' => 400,
            'style' => 'normal',
            'file' => UploadedFile::fake()->create('blocked.ttf', 20),
        ])->assertForbidden();

        $this->assertNull(BrandFont::query()->where('name', 'Blocked Face')->first());
    }

    protected function fontUpload(string $filename = 'Aptos.ttf'): UploadedFile
    {
        $copy = storage_path('app/brand-kit-test-'.Str::random(8).'.ttf');
        File::copy(resource_path('fonts/aptos/'.$filename), $copy);
        $this->cleanup[] = $copy;

        return new UploadedFile($copy, $filename, 'font/ttf', null, true);
    }

    protected function rememberFontFiles(BrandFont $font): void
    {
        foreach ($font->files()->get() as $file) {
            $this->cleanup[] = $file->absolutePath();
        }
    }
}
