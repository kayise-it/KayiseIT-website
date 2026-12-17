<?php

namespace App\Support;

use App\Models\SitePageDay;
use App\Models\SiteVisitor;
use App\Models\SiteVisitorDay;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Cookie as SymfonyCookie;

class SiteVisitorTracker
{
    public const COOKIE = 'ki_vid';

    public static function tablesReady(): bool
    {
        try {
            return Schema::hasTable('site_visitors')
                && Schema::hasTable('site_visitor_days')
                && Schema::hasTable('site_page_days');
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Record one public page view and return the visitor cookie to set.
     */
    public static function record(Request $request): ?SymfonyCookie
    {
        if (! self::tablesReady()) {
            return null;
        }

        $token = self::tokenFrom($request);
        $isNewToken = $token === null;
        if ($isNewToken) {
            $token = bin2hex(random_bytes(16));
        }

        $today = now()->toDateString();
        $now = now();
        $ip = self::clientIp($request);
        $visitor = SiteVisitor::query()->where('token', $token)->first();

        if (! $visitor) {
            try {
                $visitor = SiteVisitor::query()->create([
                    'token' => $token,
                    'last_ip' => self::storesIp() ? $ip : null,
                    'first_seen_at' => $now,
                    'last_seen_at' => $now,
                ]);
            } catch (QueryException $e) {
                $visitor = SiteVisitor::query()->where('token', $token)->first();
                if (! $visitor) {
                    throw $e;
                }
            }
        }

        $visitor->last_seen_at = $now;
        if (self::storesIp()) {
            $visitor->last_ip = $ip;
        }
        $visitor->save();

        self::bumpDay((int) $visitor->id, $today);
        self::bumpPage($today, self::path($request));

        $secure = config('session.secure');
        if ($secure === null) {
            $secure = $request->isSecure();
        }

        return Cookie::make(
            self::COOKIE,
            $token,
            60 * 24 * 400,
            '/',
            config('session.domain'),
            (bool) $secure,
            true,
            false,
            'lax'
        );
    }

    /**
     * @return array{visitors: int, pageviews: int, new: int}|null
     */
    public static function today(): ?array
    {
        if (! self::tablesReady()) {
            return null;
        }

        $today = self::summary(7)['today'];

        return [
            'visitors' => (int) $today['visitors'],
            'pageviews' => (int) $today['pageviews'],
            'new' => (int) $today['new'],
        ];
    }

    /**
     * @return array{
     *     ready: bool,
     *     days: int,
     *     series: array<int, array{date: string, label: string, visitors: int, pageviews: int, new: int, returning: int}>,
     *     totals: array{visitors: int, pageviews: int, new: int},
     *     today: array{visitors: int, pageviews: int, new: int, returning: int},
     *     yesterday: array{visitors: int, pageviews: int, new: int, returning: int},
     *     top_pages: array<int, array{path: string, views: int}>,
     *     peak: int
     * }
     */
    public static function summary(int $days = 30): array
    {
        $days = in_array($days, [7, 30, 90], true) ? $days : 30;
        $emptyDay = [
            'visitors' => 0,
            'pageviews' => 0,
            'new' => 0,
            'returning' => 0,
        ];

        if (! self::tablesReady()) {
            return [
                'ready' => false,
                'days' => $days,
                'series' => [],
                'totals' => ['visitors' => 0, 'pageviews' => 0, 'new' => 0],
                'today' => $emptyDay,
                'yesterday' => $emptyDay,
                'top_pages' => [],
                'recent' => [],
                'peak' => 0,
            ];
        }

        $start = now()->startOfDay()->subDays($days - 1);
        $startDate = $start->toDateString();

        $counts = SiteVisitorDay::query()
            ->selectRaw('visited_on, COUNT(*) as visitors, SUM(pageviews) as pageviews')
            ->where('visited_on', '>=', $startDate)
            ->groupBy('visited_on')
            ->get()
            ->keyBy(fn ($row) => self::dayKey($row->visited_on));

        $newByDay = SiteVisitor::query()
            ->selectRaw('DATE(first_seen_at) as seen_on, COUNT(*) as total')
            ->where('first_seen_at', '>=', $start)
            ->groupBy(DB::raw('DATE(first_seen_at)'))
            ->pluck('total', 'seen_on')
            ->mapWithKeys(fn ($total, $seenOn) => [substr((string) $seenOn, 0, 10) => (int) $total]);

        $series = [];
        $totals = ['visitors' => 0, 'pageviews' => 0, 'new' => 0];
        $peak = 0;

        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i);
            $key = $date->toDateString();
            $row = $counts->get($key);
            $visitors = (int) ($row->visitors ?? 0);
            $pageviews = (int) ($row->pageviews ?? 0);
            $new = (int) ($newByDay[$key] ?? 0);
            if ($new > $visitors) {
                $new = $visitors;
            }
            $peak = max($peak, $visitors);
            $totals['visitors'] += $visitors;
            $totals['pageviews'] += $pageviews;
            $totals['new'] += $new;
            $series[] = [
                'date' => $key,
                'label' => $date->format('j M'),
                'visitors' => $visitors,
                'pageviews' => $pageviews,
                'new' => $new,
                'returning' => $visitors - $new,
            ];
        }

        $todayKey = now()->toDateString();
        $yesterdayKey = now()->subDay()->toDateString();
        $byDate = collect($series)->keyBy('date');

        $topPages = SitePageDay::query()
            ->where('visited_on', $todayKey)
            ->orderByDesc('views')
            ->limit(8)
            ->get()
            ->map(fn (SitePageDay $page) => [
                'path' => $page->path,
                'views' => (int) $page->views,
            ])
            ->all();

        return [
            'ready' => true,
            'days' => $days,
            'series' => $series,
            'totals' => $totals,
            'today' => $byDate->get($todayKey, $emptyDay + ['date' => $todayKey, 'label' => 'Today']),
            'yesterday' => $byDate->get($yesterdayKey, $emptyDay + ['date' => $yesterdayKey, 'label' => 'Yesterday']),
            'top_pages' => $topPages,
            'recent' => self::recentVisitors($startDate),
            'peak' => $peak,
        ];
    }

    /**
     * @return array<int, array{ip: string, last_seen: string, first_seen: string, pageviews: int}>
     */
    private static function recentVisitors(string $startDate): array
    {
        if (! self::storesIp()) {
            return [];
        }

        return SiteVisitor::query()
            ->select('site_visitors.last_ip', 'site_visitors.first_seen_at', 'site_visitors.last_seen_at')
            ->selectRaw('SUM(site_visitor_days.pageviews) as pageviews')
            ->join('site_visitor_days', 'site_visitor_days.site_visitor_id', '=', 'site_visitors.id')
            ->where('site_visitor_days.visited_on', '>=', $startDate)
            ->groupBy('site_visitors.id', 'site_visitors.last_ip', 'site_visitors.first_seen_at', 'site_visitors.last_seen_at')
            ->orderByDesc('site_visitors.last_seen_at')
            ->limit(100)
            ->get()
            ->map(function (SiteVisitor $visitor) {
                return [
                    'ip' => $visitor->last_ip ?: '—',
                    'last_seen' => optional($visitor->last_seen_at)->format('j M Y H:i') ?: '—',
                    'first_seen' => optional($visitor->first_seen_at)->format('j M Y H:i') ?: '—',
                    'pageviews' => (int) $visitor->pageviews,
                ];
            })
            ->all();
    }

    private static function storesIp(): bool
    {
        try {
            return Schema::hasColumn('site_visitors', 'last_ip');
        } catch (\Throwable $e) {
            return false;
        }
    }

    private static function clientIp(Request $request): ?string
    {
        $ip = $request->ip();
        if (! is_string($ip) || filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return null;
        }

        return $ip;
    }

    public static function tokenFrom(Request $request): ?string
    {
        $token = (string) $request->cookie(self::COOKIE, '');

        return preg_match('/^[a-f0-9]{32}$/', $token) === 1 ? $token : null;
    }

    public static function path(Request $request): string
    {
        $path = '/'.ltrim($request->path(), '/');
        if ($path !== '/') {
            $path = rtrim($path, '/') ?: '/';
        }

        return mb_substr($path, 0, 180);
    }

    private static function bumpDay(int $visitorId, string $today): void
    {
        $updated = SiteVisitorDay::query()
            ->where('site_visitor_id', $visitorId)
            ->whereDate('visited_on', $today)
            ->increment('pageviews');

        if ($updated > 0) {
            return;
        }

        try {
            SiteVisitorDay::query()->create([
                'site_visitor_id' => $visitorId,
                'visited_on' => $today,
                'pageviews' => 1,
            ]);
        } catch (QueryException $e) {
            SiteVisitorDay::query()
                ->where('site_visitor_id', $visitorId)
                ->whereDate('visited_on', $today)
                ->increment('pageviews');
        }
    }

    private static function bumpPage(string $today, string $path): void
    {
        $updated = SitePageDay::query()
            ->whereDate('visited_on', $today)
            ->where('path', $path)
            ->increment('views');

        if ($updated > 0) {
            return;
        }

        try {
            SitePageDay::query()->create([
                'visited_on' => $today,
                'path' => $path,
                'views' => 1,
            ]);
        } catch (QueryException $e) {
            SitePageDay::query()
                ->whereDate('visited_on', $today)
                ->where('path', $path)
                ->increment('views');
        }
    }

    private static function dayKey(mixed $value): string
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        return substr((string) $value, 0, 10);
    }
}
