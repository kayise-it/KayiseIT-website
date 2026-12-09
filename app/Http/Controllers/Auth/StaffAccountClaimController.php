<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\StaffEmailHelper;
use App\Http\Controllers\Controller;
use App\Mail\StaffClaimMail;
use App\Models\Employee;
use App\Services\StaffAccountProvisioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class StaffAccountClaimController extends Controller
{
    public function link(Request $request, int $id)
    {
        abort_unless($request->user()?->isDashboardAdmin(), 403);

        $employee = Employee::query()->findOrFail($id);

        try {
            $token = $employee->issueClaimToken();
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }

        return response()->json([
            'url' => route('staff.account-claim', ['token' => $token]),
        ]);
    }

    public function email(Request $request, int $id)
    {
        abort_unless($request->user()?->isDashboardAdmin(), 403);

        $employee = Employee::query()->findOrFail($id);

        try {
            $token = $employee->issueClaimToken();
            $url = route('staff.account-claim', ['token' => $token]);
            $to = StaffEmailHelper::mailbox($employee);
            Mail::mailer(StaffEmailHelper::outboundMailer())
                ->to($to)
                ->send(new StaffClaimMail($employee, $url, $to));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Claim email sent to '.$to.'.',
        ]);
    }

    public function create(string $token)
    {
        return view('auth.claim-account', [
            'token' => $token,
            'employee' => $this->employeeForToken($token),
        ]);
    }

    public function store(Request $request, string $token)
    {
        $employee = $this->employeeForToken($token);
        if (! $employee) {
            return redirect()
                ->route('staff.account-claim', ['token' => $token])
                ->with('error', 'This link has already been used or is not valid.');
        }

        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        try {
            DB::transaction(function () use ($employee, $token, $validated) {
                $locked = Employee::query()->whereKey($employee->id)->lockForUpdate()->first();
                if (
                    ! $locked
                    || $locked->account_claimed
                    || ! is_string($locked->claim_token_hash)
                    || ! hash_equals($locked->claim_token_hash, hash('sha256', $token))
                ) {
                    throw new \RuntimeException('This link has already been used or is not valid.');
                }

                $user = app(StaffAccountProvisioner::class)->provision($locked);
                if ($user->isSuperAdmin()) {
                    throw new \RuntimeException('This link has already been used or is not valid.');
                }

                $user->forceFill([
                    'password' => Hash::make($validated['password']),
                    'password_set_at' => now(),
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();

                $locked->markAccountClaimed();
            });
        } catch (\RuntimeException $e) {
            return redirect()
                ->route('staff.account-claim', ['token' => $token])
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('login')
            ->with('status', 'Your password is saved. Sign in with your work email.');
    }

    protected function employeeForToken(string $token): ?Employee
    {
        if (! preg_match('/^[A-Za-z0-9]{48}$/', $token)) {
            return null;
        }

        return Employee::query()
            ->where('account_claimed', false)
            ->where('claim_token_hash', hash('sha256', $token))
            ->first();
    }
}
