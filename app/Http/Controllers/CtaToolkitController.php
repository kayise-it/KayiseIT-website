<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RequiresStaffPermission;
use App\Support\CtaTemplates;
use Illuminate\View\View;

class CtaToolkitController extends Controller
{
    use RequiresStaffPermission;

    public function __construct()
    {
        $this->requireStaffPermission(['content.cta']);
    }

    public function index(): View
    {
        return view('admin.dashboard.cta.index', [
            'templates' => CtaTemplates::all(),
            'funnelStages' => CtaTemplates::funnelStages(),
            'defaultKey' => CtaTemplates::defaultKey(),
        ]);
    }
}
