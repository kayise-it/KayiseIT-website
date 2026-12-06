<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\User;

class StaffAccountProvisioner
{
    /**
     * Make sure this employee has a login they can claim with their work email.
     * An existing password is left as-is. A missing login is created with no password.
     */
    public function provision(Employee $employee): User
    {
        $user = $employee->user;

        if (! $user && $employee->user_id) {
            $user = User::find($employee->user_id);
        }

        if (! $user && $employee->email) {
            $user = User::query()->whereRaw('lower(email) = ?', [strtolower($employee->email)])->first();
        }

        if (! $user) {
            $user = new User;
            $user->name = $employee->full_name;
            $user->email = $employee->email;
            $user->password = '';
            $user->save();
        }

        if ((int) $employee->user_id !== (int) $user->id) {
            $employee->user_id = $user->id;
            $employee->save();
        }

        if (method_exists($user, 'hasRole') && ! $user->hasRole('staff') && ! $user->hasRole('admin')) {
            try {
                $user->attachRole('staff');
            } catch (\Throwable $e) {
                \Log::warning('Could not attach staff role: '.$e->getMessage(), [
                    'user_id' => $user->id,
                ]);
            }
        }

        return $user->fresh() ?? $user;
    }

    /**
     * @return array{created: int, linked: int}
     */
    public function provisionAll(): array
    {
        $created = 0;
        $linked = 0;

        Employee::query()->orderBy('id')->each(function (Employee $employee) use (&$created, &$linked) {
            $hadUser = (bool) ($employee->user_id && User::query()->whereKey($employee->user_id)->exists());
            $hadEmail = $employee->email
                && User::query()->whereRaw('lower(email) = ?', [strtolower($employee->email)])->exists();

            $this->provision($employee);

            if (! $hadUser && ! $hadEmail) {
                $created++;
            } elseif (! $hadUser) {
                $linked++;
            }
        });

        return ['created' => $created, 'linked' => $linked];
    }
}
