<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Shared “CRUD lives in LMIS” responses for Academy / Programs / Learners.
 */
trait ManagesViaLmis
{
    protected function lmisManagedView(string $pageTitle, string $lmisPath, ?string $message = null): View
    {
        $base = rtrim((string) config('lmis.web_url'), '/');
        $lmisUrl = $base !== '' ? $base.$lmisPath : null;

        return view('admin.dashboard.managed-in-lmis', [
            'pageTitle' => $pageTitle,
            'lmisUrl' => $lmisUrl,
            'message' => $message,
            'isAdmin' => true,
        ]);
    }

    protected function lmisManagedRedirect(string $flash = 'Manage this in LMIS.'): RedirectResponse
    {
        return redirect()
            ->route('dashboard')
            ->with('error', $flash);
    }
}
