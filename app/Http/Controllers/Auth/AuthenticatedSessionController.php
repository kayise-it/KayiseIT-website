<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use App\Services\OidcService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.login');
    }
    public function createapplicant()
    {
        return view('auth.loginapplicant');
    }
    public function createintern()
    {
        return view('auth.loginintern');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  \App\Http\Requests\Auth\LoginRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LoginRequest $request)
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->mustCreatePassword()) {
            return redirect()->route('password.setup');
        }

        // Redirect students to student portal dashboard
        if ($user->hasRole('student')) {
            return redirect()->route('student.portal');
        }

        if ($user->canAccessDashboard()) {
            return redirect()->intended(route('dashboard'));
        }

        return redirect()->intended(route('profile.edit'));
    }
    
    public function storeapplicant(LoginRequest $request)
    {
        $request->authenticate();

        $request->session()->regenerate();

        if (Auth::user()->mustCreatePassword()) {
            return redirect()->route('password.setup');
        }

        return view('drone_application/drone_reg');
    }
    
    public function storeintern(LoginRequest $request)
    {
        $request->authenticate();

        $request->session()->regenerate();

        if (Auth::user()->mustCreatePassword()) {
            return redirect()->route('password.setup');
        }

        $programId = session('apply_program_id') ?: request('program');

        return redirect()->route('internship_application', array_filter(['program' => $programId]));
    }

    /**
     * Destroy an authenticated session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request, OidcService $oidc)
    {
        $idToken = $request->session()->get('oidc_id_token');

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        if ($idToken && $oidc->enabled()) {
            try {
                return redirect()->away($oidc->endSessionUrl($idToken));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect('/');
    }
}
