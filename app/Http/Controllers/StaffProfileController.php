<?php

namespace App\Http\Controllers;

use App\Helpers\StaffFolderHelper;
use App\Models\Employee;
use App\Models\EmployeeLeave;
use App\Models\JobTitle;
use App\Services\Hr\LeaveService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StaffProfileController extends Controller
{
    public function __construct(protected LeaveService $leave) {}

    public function show(Request $request)
    {
        $employee = $this->ownEmployee();
        $tab = $this->tab($request);

        $employee->load('assignedTitle.permissionGroups.permissions');
        $jobTitles = JobTitle::active()->orderBy('name')->get();
        $leaves = $employee->leaves()->get();
        $leaveBalances = $this->leave->balances($employee);
        $pendingLeaveCount = $leaves->where('status', 'pending')->count();

        return view('admin.dashboard.profile.show', compact(
            'employee',
            'jobTitles',
            'tab',
            'leaves',
            'leaveBalances',
            'pendingLeaveCount'
        ));
    }

    public function pendingLeaveCount()
    {
        $employee = $this->ownEmployee();

        return response()->json([
            'pending' => $employee->leaves()->where('status', 'pending')->count(),
        ]);
    }

    public function update(Request $request)
    {
        $employee = $this->ownEmployee();

        $validated = $request->validate([
            'phone' => 'required|string|max:255',
            'personal_email' => 'nullable|email|max:255',
            'address' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'ID_number' => ['required', 'digits:13', Rule::unique('employees', 'ID_number')->ignore($employee->id)],
            'date_of_birth' => 'nullable|date',
            'profile_picture' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:10240',
        ]);

        $dob = Employee::birthDateFromId($validated['ID_number']);
        if (! $dob) {
            throw ValidationException::withMessages([
                'ID_number' => 'The first 6 digits must be a real date of birth (year, month, then day).',
            ]);
        }
        $validated['date_of_birth'] = $dob->toDateString();

        if ($request->file('profile_picture')) {
            $file = $request->file('profile_picture');
            if (! $file->isValid()) {
                throw ValidationException::withMessages([
                    'profile_picture' => StaffFolderHelper::uploadErrorMessage($file),
                ]);
            }
            StaffFolderHelper::ensureDirectory($employee->first_name, $employee->last_name);
            StaffFolderHelper::deleteStored($employee->profile_picture);
            $validated['profile_picture'] = StaffFolderHelper::storeUpload(
                $file,
                $employee->first_name,
                $employee->last_name
            );
        }

        $employee->update($validated);

        return redirect()
            ->route('dashboard.profile', ['tab' => 'profile'])
            ->with('success', 'Your profile was updated.');
    }

    public function updateDocuments(Request $request)
    {
        $employee = $this->ownEmployee();

        $rules = [];
        foreach (array_keys(StaffFolderHelper::DOCUMENT_TYPES) as $field) {
            $rules[$field] = StaffFolderHelper::DOCUMENT_RULE;
        }
        $request->validate($rules);

        StaffFolderHelper::ensureDirectory($employee->first_name, $employee->last_name);

        foreach (StaffFolderHelper::DOCUMENT_TYPES as $field => $meta) {
            if (! $request->file($field)) {
                continue;
            }

            $file = $request->file($field);
            if (! $file->isValid()) {
                throw ValidationException::withMessages([
                    $field => StaffFolderHelper::uploadErrorMessage($file),
                ]);
            }

            StaffFolderHelper::deleteStored($employee->{$meta['column']});
            $employee->{$meta['column']} = StaffFolderHelper::storeDocument(
                $file,
                $employee->first_name,
                $employee->last_name,
                $field
            );

            if ($field === 'id_copy') {
                $employee->id_verifi_doc = true;
            }
            if ($field === 'bank_confirmation') {
                $employee->bank_confi_verifi = true;
            }
        }

        $employee->save();

        return redirect()
            ->route('dashboard.profile', ['tab' => 'documents'])
            ->with('success', 'Your documents were saved.');
    }

    public function requestLeave(Request $request)
    {
        $employee = $this->ownEmployee();
        $data = $request->validate([
            'leave_type' => ['required', Rule::in(array_keys(config('contracts.leave_types')))],
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'half_day' => 'nullable|boolean',
            'reason' => 'nullable|string|max:2000',
            'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $start = Carbon::parse($data['start_date']);
        $end = Carbon::parse($data['end_date']);
        $days = (float) $this->leave->workingDays($start, $end);
        if ($request->boolean('half_day') && $start->isSameDay($end) && $days > 0) {
            $days = 0.5;
        }
        if ($days <= 0) {
            return back()->withInput()->withErrors(['end_date' => 'The dates cover no working days (weekends and public holidays are excluded).']);
        }

        $overlap = $employee->leaves()->getQuery()->whereIn('status', ['pending', 'approved'])
            ->where('start_date', '<=', $end->toDateString())->where('end_date', '>=', $start->toDateString())->exists();
        if ($overlap) {
            return back()->withInput()->withErrors(['start_date' => 'These dates overlap leave already recorded.']);
        }

        $path = null;
        if ($request->hasFile('document')) {
            $path = $request->file('document')->store('hr/leave/'.$employee->id, 'local');
        }

        $leave = $employee->leaves()->create([
            'leave_type' => $data['leave_type'],
            'start_date' => $start,
            'end_date' => $end,
            'days' => $days,
            'reason' => $data['reason'] ?? null,
            'document_path' => $path,
            'status' => 'pending',
            'recorded_by' => $request->user()->id,
        ]);
        $this->leave->audit($leave, 'recorded', $leave->typeLabel().' requested: '.$start->format('j M Y').' to '.$end->format('j M Y').' ('.$days.' working days).', $request->user());

        return redirect()
            ->route('dashboard.profile', ['tab' => 'leave'])
            ->with('success', 'Leave request submitted. It stays pending until it is approved or declined.');
    }

    public function cancelLeave(Request $request, EmployeeLeave $leave)
    {
        $employee = $this->ownEmployee();
        abort_unless((int) $leave->employee_id === (int) $employee->id, 403);
        abort_unless($leave->status === 'pending', 409);

        $this->leave->cancel($leave, $request->user());

        return redirect()
            ->route('dashboard.profile', ['tab' => 'leave'])
            ->with('success', 'Leave request cancelled.');
    }

    public function leaveDocument(EmployeeLeave $leave)
    {
        $employee = $this->ownEmployee();
        abort_unless((int) $leave->employee_id === (int) $employee->id, 403);
        abort_unless($leave->document_path && Storage::disk('local')->exists($leave->document_path), 404);

        return Storage::disk('local')->download($leave->document_path);
    }

    public function leaveClearance(EmployeeLeave $leave)
    {
        $employee = $this->ownEmployee();
        abort_unless((int) $leave->employee_id === (int) $employee->id, 403);
        abort_unless($leave->status === 'approved' && $leave->clearance_reference, 404);

        return response($this->leave->clearancePdf($leave), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$leave->clearance_reference.'.pdf"',
        ]);
    }

    protected function ownEmployee(): Employee
    {
        $user = Auth::user();
        $can = $user && (
            $user->hasStaffPermission('profile.own')
            || ($user->isStaffMember() && $user->employee)
        );
        abort_unless($can, 403);

        $employee = $user->employee;
        abort_unless($employee, 404);

        return $employee;
    }

    protected function tab(Request $request): string
    {
        $tab = (string) $request->query('tab', 'profile');

        return in_array($tab, ['profile', 'job', 'kpi', 'contract', 'documents', 'leave'], true) ? $tab : 'profile';
    }
}
