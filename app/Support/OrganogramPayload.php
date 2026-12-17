<?php

namespace App\Support;

use App\Models\Employee;
use Illuminate\Support\Collection;

class OrganogramPayload
{
    /**
     * Approved staff for the organogram canvas (admin + public).
     *
     * @return Collection<int, array<string, mixed>>
     */
    public static function employees(bool $includeAdminLinks = false): Collection
    {
        return Employee::query()
            ->whereNotNull('approved_at')
            ->select([
                'id',
                'first_name',
                'last_name',
                'email',
                'job_title',
                'profile_picture',
                'manager_id',
                'sort_order',
            ])
            ->orderBy('sort_order')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get()
            ->map(function (Employee $employee) use ($includeAdminLinks) {
                return [
                    'id' => $employee->id,
                    'first_name' => $employee->first_name,
                    'last_name' => $employee->last_name,
                    'email' => $employee->email,
                    'job_title' => $employee->job_title,
                    'manager_id' => $employee->manager_id,
                    'sort_order' => (int) $employee->sort_order,
                    'profile_picture_url' => $employee->photo_url,
                    'initials' => $employee->initials,
                    'view_url' => $includeAdminLinks
                        ? route('dashboard.staff.view', $employee->id)
                        : '',
                ];
            })
            ->values();
    }
}
