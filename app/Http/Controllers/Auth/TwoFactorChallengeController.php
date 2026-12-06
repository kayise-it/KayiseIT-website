<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Security\EmailTwoFactor;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TwoFactorChallengeController extends Controller
{
    public function create(Request $request, EmailTwoFactor $twoFactor)
    {
        if (! $twoFactor->enabled()) {
            return redirect()->route('dashboard');
        }

        $user = $request->user();

        if ((int) $request->session()->get('two_factor_passed') === (int) $user->id) {
            return redirect()->route('dashboard');
        }

        try {
            $twoFactor->issue($user);
        } catch (\Throwable $e) {
            report($e);

            return view('auth.two-factor', [
                'email' => $user->email,
            ])->withErrors(['code' => 'The sign-in code could not be emailed. Try again.']);
        }

        return view('auth.two-factor', [
            'email' => $user->email,
        ]);
    }

    public function store(Request $request, EmailTwoFactor $twoFactor)
    {
        if (! $twoFactor->enabled()) {
            return redirect()->route('dashboard');
        }

        $validated = $request->validate([
            'code' => ['required', 'string'],
        ]);

        $user = $request->user();

        if (! $twoFactor->check($user, $validated['code'])) {
            throw ValidationException::withMessages([
                'code' => 'That code is not valid. Request a new one if it has expired.',
            ]);
        }

        $request->session()->put('two_factor_passed', (int) $user->id);
        $twoFactor->clear($user);

        return redirect()->intended(route('dashboard'));
    }

    public function resend(Request $request, EmailTwoFactor $twoFactor)
    {
        if (! $twoFactor->enabled()) {
            return redirect()->route('dashboard');
        }

        try {
            $twoFactor->issue($request->user(), true);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['code' => 'The sign-in code could not be emailed. Try again.']);
        }

        return back()->with('status', 'A new sign-in code has been emailed.');
    }
}
