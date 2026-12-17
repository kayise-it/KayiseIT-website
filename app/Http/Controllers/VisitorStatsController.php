<?php

namespace App\Http\Controllers;

use App\Support\SiteVisitorTracker;
use Illuminate\Http\Request;

class VisitorStatsController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless(auth()->user()?->isSuperAdmin(), 403);

            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $days = (int) $request->query('days', 30);

        return view('admin.dashboard.visitors.index', [
            'stats' => SiteVisitorTracker::summary($days),
            'pageTitle' => 'Visitors',
        ]);
    }
}
