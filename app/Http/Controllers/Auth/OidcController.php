<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OidcService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OidcController extends Controller
{
    public function __construct(protected OidcService $oidc)
    {
    }

    public function redirect(Request $request)
    {
        if (! $this->oidc->enabled()) {
            return redirect()->route('login')->withErrors(['email' => 'SSO is not configured.']);
        }

        $state = $this->oidc->newState();
        $nonce = $this->oidc->newState();
        $request->session()->put('oidc_state', $state);
        $request->session()->put('oidc_nonce', $nonce);

        try {
            $url = $this->oidc->authorizationUrl($state, $nonce);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('login')->withErrors([
                'email' => 'SSO is unavailable right now. Sign in with email, or try again shortly.',
            ]);
        }

        return redirect()->away($url);
    }

    public function callback(Request $request)
    {
        if (! $this->oidc->enabled()) {
            return redirect()->route('login')->withErrors(['email' => 'SSO is not configured.']);
        }

        if ($request->query('error')) {
            return redirect()->route('login')->withErrors([
                'email' => 'SSO login was cancelled or failed.',
            ]);
        }

        $state = (string) $request->query('state', '');
        $expected = (string) $request->session()->pull('oidc_state', '');
        if (! $state || ! hash_equals($expected, $state)) {
            return redirect()->route('login')->withErrors(['email' => 'Invalid SSO state.']);
        }

        $code = (string) $request->query('code', '');
        if ($code === '') {
            return redirect()->route('login')->withErrors(['email' => 'Missing SSO authorization code.']);
        }

        try {
            $tokens = $this->oidc->exchangeCode($code);
            $idToken = $tokens['id_token'] ?? null;
            if (! $idToken) {
                throw new \RuntimeException('No id_token in SSO response');
            }
            $claims = $this->oidc->claimsFromIdToken($idToken);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('login')->withErrors(['email' => 'SSO token exchange failed.']);
        }

        $email = strtolower(trim((string) ($claims['email'] ?? $claims['preferred_username'] ?? '')));
        if ($email === '' || ! str_contains($email, '@')) {
            return redirect()->route('login')->withErrors(['email' => 'SSO account has no email.']);
        }

        $user = User::where('email', $email)->first();
        if (! $user && config('oidc.auto_provision')) {
            $user = User::create([
                'name' => (string) ($claims['given_name'] ?? $claims['name'] ?? Str::before($email, '@')),
                'email' => $email,
                'password' => Hash::make(Str::random(32)),
                'email_verified_at' => now(),
            ]);
        }

        if (! $user) {
            return redirect()->route('login')->withErrors([
                'email' => 'No local account for '.$email.'. Ask an admin to provision access.',
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        $request->session()->put('oidc_id_token', $idToken);

        if ($user->hasRole('student')) {
            return redirect()->route('student.portal');
        }

        if (method_exists($user, 'canAccessDashboard') && $user->canAccessDashboard()) {
            return redirect()->intended(route('dashboard'));
        }

        return redirect()->intended(route('profile.edit'));
    }

    /**
     * Keycloak front-channel logout iframe target — clears local session quietly.
     */
    public function frontchannelLogout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response('OK', 200)->header('Content-Type', 'text/plain');
    }
}
