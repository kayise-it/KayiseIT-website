<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PostLoginRedirect
{
    public function to(Request $request, User $user): RedirectResponse
    {
        $request->session()->forget('two_factor_passed');

        if ($user->mustCreatePassword()) {
            return redirect()->route('password.setup');
        }

        if (config('security.two_factor_enabled') && $user->isStaffMember()) {
            return redirect()->route('two-factor.challenge');
        }

        if ($user->hasRole('student')) {
            return redirect()->route('student.portal');
        }

        if ($user->canAccessDashboard()) {
            return redirect()->intended(route('dashboard'));
        }

        return redirect()->intended(route('profile.edit'));
    }
}
