<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\SitePageDay;
use App\Models\SiteVisitor;
use App\Models\SiteVisitorDay;
use App\Models\User;
use App\Support\SiteVisitorTracker;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class SiteVisitorTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('site_visitors')) {
            $migration = require base_path('database/migrations/2026_12_17_160300_create_site_visitor_tables.php');
            $migration->up();
        }

        if (! Schema::hasColumn('site_visitors', 'last_ip')) {
            $migration = require base_path('database/migrations/2026_12_17_163600_add_last_ip_to_site_visitors.php');
            $migration->up();
        }

        Route::middleware('web')->get('/__visitor-probe', function () {
            return response('ok', 200)->header('Content-Type', 'text/html; charset=UTF-8');
        });

        Route::middleware('web')->get('/dashboard/__visitor-skip', function () {
            return response('dash', 200)->header('Content-Type', 'text/html; charset=UTF-8');
        });
    }

    public function test_public_page_sets_a_visitor_cookie_and_counts_once_per_day(): void
    {
        $this->withHeader('User-Agent', 'Mozilla/5.0 (compatible; KayiseVisitorTest)')
            ->get('/__visitor-probe')
            ->assertOk()
            ->assertCookie(SiteVisitorTracker::COOKIE);

        $this->assertSame(1, SiteVisitor::query()->count());
        $this->assertSame(1, (int) SiteVisitorDay::query()->sum('pageviews'));
        $this->assertSame(1, (int) SitePageDay::query()->where('path', '/__visitor-probe')->value('views'));

        $token = SiteVisitor::query()->value('token');
        $request = Request::create('/about', 'GET', [], [SiteVisitorTracker::COOKIE => $token], [], ['REMOTE_ADDR' => '203.0.113.10']);
        $request->headers->set('User-Agent', 'Mozilla/5.0');
        SiteVisitorTracker::record($request);

        $this->assertSame(1, SiteVisitor::query()->count());
        $this->assertSame('203.0.113.10', SiteVisitor::query()->value('last_ip'));
        $this->assertSame(2, (int) SiteVisitorDay::query()->sum('pageviews'));

        $summary = SiteVisitorTracker::summary(7);
        $this->assertSame(1, $summary['today']['visitors']);
        $this->assertSame(2, $summary['today']['pageviews']);
        $this->assertSame(1, $summary['today']['new']);
    }

    public function test_bots_and_dashboard_pages_are_not_counted(): void
    {
        $this->withHeader('User-Agent', 'Mozilla/5.0 (compatible; Googlebot/2.1)')
            ->get('/__visitor-probe')
            ->assertOk();

        $this->withHeader('User-Agent', 'curl/8.0')
            ->get('/__visitor-probe')
            ->assertOk();

        $this->withHeader('User-Agent', 'Mozilla/5.0')
            ->get('/dashboard/__visitor-skip')
            ->assertOk();

        $this->assertSame(0, SiteVisitor::query()->count());
    }

    public function test_two_browsers_count_as_two_visitors(): void
    {
        $first = Request::create('/', 'GET');
        $first->headers->set('User-Agent', 'Mozilla/5.0');
        SiteVisitorTracker::record($first);

        $second = Request::create('/services', 'GET');
        $second->headers->set('User-Agent', 'Mozilla/5.0');
        SiteVisitorTracker::record($second);

        $this->assertSame(2, SiteVisitor::query()->count());
        $this->assertSame(2, SiteVisitorTracker::today()['visitors']);
    }

    public function test_visitor_dashboard_is_superadmin_only(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasTable('roles')) {
            $this->markTestSkipped('users/roles tables not available in this test database.');
        }

        $super = $this->makeAdmin(User::SUPERADMIN_EMAIL);
        $other = $this->makeAdmin('other.'.Str::random(6).'@kayiseit.co.za');

        $this->actingAs($other)
            ->get(route('dashboard.visitors'))
            ->assertForbidden();

        $this->actingAs($super)
            ->get(route('dashboard.visitors'))
            ->assertOk()
            ->assertSee('Visitors per day')
            ->assertSee('ki_vid', false);
    }

    protected function makeAdmin(string $email): User
    {
        $user = User::query()->where('email', $email)->first();
        if (! $user) {
            $user = User::factory()->create([
                'email' => $email,
                'password' => bcrypt('secret-password'),
            ]);
        }

        $role = Role::firstOrCreate(
            ['name' => 'admin'],
            ['display_name' => 'Admin', 'description' => 'Admin']
        );
        if (! $user->hasRole('admin')) {
            $user->attachRole($role);
        }

        return $user->fresh();
    }
}
