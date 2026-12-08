<?php

namespace App\Http\Requests\Auth;

use App\Models\Employee;
use App\Models\User;
use App\Services\StaffAccountProvisioner;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StaffClaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
        ];
    }

    /**
     * Open an unclaimed staff profile from the work email on that profile.
     *
     * @throws ValidationException
     */
    public function claim(): User
    {
        $this->ensureIsNotRateLimited();

        $email = strtolower(trim((string) $this->input('email')));
        $employee = Employee::query()->whereRaw('lower(email) = ?', [$email])->first();
        $user = $employee ? app(StaffAccountProvisioner::class)->provision($employee) : null;

        if (! $user || ! $user->canSignInWithoutPassword()) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => $user
                    ? 'This profile already has a password. Sign in on the login page.'
                    : 'No unclaimed staff profile uses that work email.',
            ]);
        }

        $current = Auth::user();
        if ($current && (int) $current->id !== (int) $user->id) {
            throw ValidationException::withMessages([
                'email' => 'Sign out of the current account before claiming a staff profile.',
            ]);
        }

        Auth::login($user, $this->boolean('remember'));
        RateLimiter::clear($this->throttleKey());

        return $user;
    }

    /**
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        return 'staff-claim|'.Str::transliterate(Str::lower($this->input('email')).'|'.$this->ip());
    }
}
