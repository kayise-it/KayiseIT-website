<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Hr\ContractClauseController;
use App\Http\Controllers\PeopleController;
use App\Models\User;
use App\Models\Quotation;
use App\Models\Service;
use App\Models\Subservice;
use App\Models\Options;
use App\Models\Items;
use App\Models\Invoice;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use App\Services\SubServicesService;
use App\Helpers\getNewClientsHelper;
use App\Models\Gallery;
use App\Models\Photos;
use App\Models\GroupPhotos;
use App\Models\Occupations;
use App\Models\Specializations;
use App\Models\CareerSteps;
use App\Models\Carousel;
use App\Models\Blog;
use App\Models\Application;
use App\Models\InternshipApplication;
use App\Models\Partner;
use App\Models\SiteSetting;
use App\Support\CompanyProfile;
use App\Models\Message;
use App\Mail\StaffAccountActivation;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use App\Mail\ApplicationAccepted;
use App\Mail\ApplicationRejected;
use App\Helpers\StaffEmailHelper;
use App\Helpers\StaffFolderHelper;
use App\Models\Client;
use App\Models\JobTitle;
use App\Services\ProgramAnnouncementService;
use App\Services\StaffPermissionSyncService;
use App\Services\Lmis\LmisClient;
use App\Services\Lmis\LmisRequestException;
use App\Services\KitAccounting\KitAccountingClient;
use App\Services\KitAccounting\KitAccountingRequestException;
use App\Models\LmisSyncOutbox;
use App\Http\Controllers\Concerns\ManagesViaLmis;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    use ManagesViaLmis;

    private $subServicesService;

    public function __construct(SubServicesService $subServicesService)
    {
        $this->subServicesService = $subServicesService;
    }
    public function index()
    {
        $user = auth()->user();
        if ($user && $user->hasRole('student')) {
            return redirect()->route('student.portal');
        }

        $isAdmin = $user && $user->isDashboardAdmin();
        $employee = $user ? $user->employee : null;
        $isStaffView = ! $isAdmin && $employee;

        // FY Apr–Mar (invoice activity chart). Staff sales live in Kit Sales CRM.
        $today = now();
        $fyStart = $today->copy()->month(4)->day(1)->startOfDay();
        if ((int) $today->format('n') < 4
            || ((int) $today->format('n') === 4 && (int) $today->format('j') < 1)) {
            $fyStart->subYear();
        }
        $fyEnd = $fyStart->copy()->addYear()->subDay()->endOfDay();
        $financialYearLabel = 'Apr '.$fyStart->format('Y').' - Mar '.$fyEnd->format('Y');

        $salesPerMonth = Invoice::query()
            ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as total')
            ->whereBetween('created_at', [$fyStart, $fyEnd])
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->keyBy(fn ($r) => sprintf('%04d-%02d', $r->year, $r->month));

        $monthNames = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $salesByMonth = [];
        $prevTotal = null;
        for ($i = 0; $i < 12; $i++) {
            $date = $fyStart->copy()->addMonths($i);
            $key = $date->format('Y-m');
            $row = $salesPerMonth->get($key);
            $total = (float) ($row->total ?? 0);
            $trend = null;
            if ($prevTotal !== null) {
                $trend = $total >= $prevTotal ? 'up' : 'down';
            }
            $prevTotal = $total;
            $salesByMonth[] = [
                'label' => $monthNames[(int) $date->format('n')].' '.$date->format('Y'),
                'total' => $total,
                'trend' => $trend,
            ];
        }

        $staffTotal = $isAdmin ? Employee::count() : null;
        $staffNewThisMonth = $isAdmin
            ? Employee::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count()
            : null;

        $canClients = $user && method_exists($user, 'canAccessClients') && $user->canAccessClients();
        $inquiries = $canClients
            ? Client::leads()->latest('updated_at')->take(15)->get()
            : collect();

        $pageTitle = 'Dashboard';

        return view('admin.dashboard.overview', compact(
            'salesByMonth',
            'financialYearLabel',
            'inquiries',
            'canClients',
            'staffTotal',
            'staffNewThisMonth',
            'pageTitle',
            'isAdmin',
            'isStaffView',
            'employee'
        ));
    }

    public function remove($id)
    {
        $quotation = Quotation::find($id);
        $quotation->delete();
        return redirect()->back()->with('success', 'User has been deleted!');
    }

    public function removeinvoice($id)
    {
        $invoice = Invoice::find($id);
        $invoice->delete();
        return redirect()->back()->with('success', 'invoice has been deleted!');
    }

    public function quotations()
    {
        $quotations = Quotation::paginate(10);
        return view('admin.dashboard.quotations.index', compact('quotations'));
    }

    public function invoices()
    {
        $invoices = Invoice::paginate(10);
        return view('admin.dashboard.invoices.index', compact('invoices'));
    }

    public function view_all_blogs()
    {
        return view('admin.blogs.view_all_blogs');
    }

    public function clients()
    {
        $clients = User::select('users.*', 'roles.display_name')
            ->join('role_user', 'users.id', '=', 'role_user.user_id')
            ->join('roles', 'role_user.role_id', '=', 'roles.id')
            ->where('roles.id', '!=', 1)
            ->get();

        return view('admin.dashboard.clients.index', compact('clients'));
    }

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }



    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found!');
        }

        $user->delete();
        return redirect()->back()->with('success', 'User has been deleted!');
    }

    public function viewapplications($id)
    {
        $person = PeopleController::resolveApplication($id);

        return redirect()->route('dashboard.people.view', $person);
    }


    public function viewInternship($id)
    {
        $internship = InternshipApplication::findOrFail($id);
        
        // Return JSON for modal
        return response()->json([
            'success' => true,
            'internship' => $internship
        ]);
    }

    public function downloadinternshipDocs($id, $type)
    {
        $person = PeopleController::resolveApplication($id);
        $filePath = match ($type) {
            'cv' => $person->cv_path,
            'id_copy' => $person->id_copy_path,
            'qualification_copy' => $person->qualification_copy_path,
            'proof_of_payment' => $person->proof_of_payment_path,
            default => null,
        };

        abort_unless($filePath, 404);

        return response()->download(public_path($filePath));
    }

    public function viewquotations($id)
    {
        $quotation = DB::table('quotations')->find($id);
        $items = Items::where('QI_id', $quotation->quotation_no)->get();
        return view('admin/viewquotations', compact('quotation', 'items'),);
    }

    public function viewinvoice($id, \App\Services\KitAccounting\InvoiceGateway $invoiceGateway)
    {
        $invoice = Invoice::find($id);
        if (! $invoice) {
            abort(404);
        }

        if ($invoice->isKitBacked()) {
            try {
                $invoice = $invoiceGateway->refreshFromKit($invoice);
            } catch (\App\Services\KitAccounting\KitAccountingException $e) {
                // Fall back to last synced local shadow if Kit is temporarily unreachable.
            }
        }

        $items = Items::where('QI_id', $invoice->invoice_no)->get();

        return view('admin/viewinvoice', compact('invoice', 'items'));
    }

    public function viewuser($id)
    {
        $user = User::find($id);
        return view('admin/viewuser', compact('user'));
    }

    public function services()
    {
        $services = Service::with('tiers')->orderBy('name')->get();

        return view('admin.dashboard.services.index', compact('services'));
    }

    /**
     * View a specific service and its subservices
     *
     * @param  string|int $slug
     * @return \Illuminate\View\View
     */
    public function viewservice($slug)
    {
        // Try to find by slug first, then by id
        $service = Service::where('slug', $slug)->first();
        
        if (!$service && is_numeric($slug)) {
            $service = Service::find($slug);
        }

        if (!$service) {
            return redirect()->back()->withErrors(['error' => 'Service not found.']);
        }
        $service->load(['tiers.page', 'tiers.tierPrice', 'tiers.packages.features', 'tiers.addons']);
        $tiersByKey = $service->tiers->keyBy('tier_key');
        $subservices = Subservice::where('service_id', $service->service_id)->get();
        $extras = $subservices->isNotEmpty();

        return view('admin.services.viewservice', compact('service', 'subservices', 'extras', 'tiersByKey'));
    }

    public function viewsubservice($id)
    {
        $subservice = SubService::where('id', $id)->first();
        $options = Options::where('subservice_id', $subservice->subserv_id)->get();
        $serviceName = $this->subServicesService->findService($subservice->service_id)->name;
        $serviceDesc = $this->subServicesService->findService($subservice->service_id)->description;
        $serviceID = $this->subServicesService->findService($subservice->service_id)->id;

        return view('admin/subservices/viewsubservice', compact('id', 'subservice', 'options', 'serviceName', 'serviceID', 'serviceDesc'));
    }
    public function view_employee($id)
    {
        // Try to find by ID first, then by first_name
        $employee = Employee::with(['user', 'assignedTitle.permissionGroups'])->where('id', $id)->orWhere('first_name', $id)->first();
        
        if (!$employee) {
            return redirect()->route('admin.dashboard.staff')->with('error', 'Staff member not found.');
        }

        $jobTitles = JobTitle::with('permissionGroups')->active()->orderBy('name')->get();

        $user = auth()->user();
        // Only the superadmin edits contracts. The staff member can open their own file to sign.
        $canEditContracts = (bool) $user?->isSuperAdmin();
        $ownsThisFile = $user && $user->employee && (int) $user->employee->id === (int) $employee->id;
        $canContracts = $canEditContracts || $ownsThisFile;
        $canLeave = (bool) $user?->hasStaffPermission('leave.manage');
        $tab = in_array(request('tab'), ['details', 'documents', 'contract', 'leave'], true) ? request('tab') : 'details';
        if ($tab === 'contract' && ! $canContracts) {
            $tab = 'details';
        }
        if ($tab === 'leave' && ! $canLeave) {
            $tab = 'details';
        }
        $isAdmin = (bool) $user?->isDashboardAdmin();
        $contracts = $canContracts ? $employee->contracts()->with('auditLogs')->get() : collect();
        $leaves = $canLeave ? $employee->leaves()->with('auditLogs')->get() : collect();
        $leaveBalances = $canLeave ? app(\App\Services\Hr\LeaveService::class)->balances($employee) : [];

        return view('admin.dashboard.staff.view', compact('employee', 'jobTitles', 'tab', 'isAdmin', 'canContracts', 'canEditContracts', 'canLeave', 'contracts', 'leaves', 'leaveBalances'));
    }

    public function all_employees()
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isDashboardAdmin();
        $currentEmployee = $user ? $user->employee : null;

        $employees = Employee::with(['user', 'assignedTitle'])
            ->whereNotNull('approved_at')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->paginate(10);
        $pendingEmployees = $user && $user->isSuperAdmin()
            ? Employee::with(['user', 'assignedTitle'])->whereNull('approved_at')->orderByDesc('id')->get()
            : collect();
        $jobTitles = JobTitle::with('permissionGroups')->active()->orderBy('name')->get();

        $organogramEmployees = Employee::query()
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
            ->map(function (Employee $employee) {
                return [
                    'id' => $employee->id,
                    'first_name' => $employee->first_name,
                    'last_name' => $employee->last_name,
                    'email' => $employee->email,
                    'job_title' => $employee->job_title,
                    'manager_id' => $employee->manager_id,
                    'sort_order' => (int) $employee->sort_order,
                    'profile_picture_url' => $employee->photo_url,
                    'initials' => strtoupper(
                        substr((string) $employee->first_name, 0, 1)
                        . substr((string) $employee->last_name, 0, 1)
                    ),
                    'view_url' => route('dashboard.staff.view', $employee->id),
                ];
            })
            ->values();

        return view('admin.dashboard.staff.index', compact(
            'employees',
            'pendingEmployees',
            'organogramEmployees',
            'isAdmin',
            'currentEmployee',
            'jobTitles'
        ));
    }

    public function all_JSON_employees()
    {
        // Retrieve all employees using your desired logic
        $employees = DB::table('employees')->whereNotNull('approved_at')->get();

        return $employees;
    }

    public function new_employee(Request $request)
    {
        if (! auth()->user() || ! auth()->user()->isDashboardAdmin()) {
            abort(403);
        }

        try {
            if ($request->filled('first_name')) {
                $request->merge([
                    'email' => StaffEmailHelper::fromFirstName($request->input('first_name')),
                ]);
            }

            $validatedData = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'job_title' => 'nullable|string|max:255',
                'job_title_id' => 'required|exists:job_titles,id',
                'email' => 'required|email|unique:employees,email',
                'personal_email' => 'nullable|email|max:255',
                'phone' => 'required|string|max:255',
                'address' => 'required|string|max:255',
                'province' => 'required|string|max:255',
                'ID_number' => 'required|string|min:13|max:13|unique:employees,ID_number',
                'profile_picture' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:10240',
                'id_copy' => StaffFolderHelper::DOCUMENT_RULE,
                'bank_confirmation' => StaffFolderHelper::DOCUMENT_RULE,
                'cv' => StaffFolderHelper::DOCUMENT_RULE,
                'sars_income_tax' => StaffFolderHelper::DOCUMENT_RULE,
                'date_of_birth' => 'nullable|date',
            ]);

            $this->applyJobTitleFields($validatedData);

            StaffFolderHelper::ensureDirectory($validatedData['first_name'], $validatedData['last_name']);

            $profilePicturePath = null;
            if ($request->file('profile_picture')) {
                $profilePicture = $request->file('profile_picture');
                if (! $profilePicture->isValid()) {
                    throw ValidationException::withMessages([
                        'profile_picture' => StaffFolderHelper::uploadErrorMessage($profilePicture),
                    ]);
                }

                $profilePicturePath = StaffFolderHelper::storeUpload(
                    $profilePicture,
                    $validatedData['first_name'],
                    $validatedData['last_name']
                );
            }

            $user = new User;
            $user->name = $validatedData['first_name'] . ' ' . $validatedData['last_name'];
            $user->email = $validatedData['email'];
            $user->password = '';
            $user->save();
            try {
                $user->attachRole('staff');
            } catch (\Throwable $e) {
                \Log::warning('Could not attach staff role on create: '.$e->getMessage());
            }

            // Create a new employee record
            $employee = new Employee;
            $employee->user_id = $user->id;
            $employee->first_name = $validatedData['first_name'];
            $employee->last_name = $validatedData['last_name'];
            $employee->job_title = $validatedData['job_title'] ?? null;
            $employee->job_title_id = $validatedData['job_title_id'] ?? null;
            $employee->email = $validatedData['email'];
            $employee->personal_email = $validatedData['personal_email'] ?? null;
            $employee->phone = $validatedData['phone'];
            $employee->address = $validatedData['address'];
            $employee->province = $validatedData['province'];
            $employee->ID_number = $validatedData['ID_number'];
            $employee->profile_picture = $profilePicturePath;
            $this->storeStaffDocuments($request, $employee, $validatedData['first_name'], $validatedData['last_name']);
            $employee->id_verifi_doc = ($validatedData['id_verifi_doc'] ?? false) || (bool) $employee->id_verifi_doc;
            $employee->proof_address_verifi_doc = $validatedData['proof_address_verifi_doc'] ?? false;
            $employee->bank_confi_verifi = ($validatedData['bank_confi_verifi'] ?? false) || (bool) $employee->bank_confi_verifi;
            $employee->date_of_birth = $validatedData['date_of_birth'];
            $employee->approved_at = auth()->user()->isSuperAdmin() ? now() : null;
            $employee->save();
            StaffEmailHelper::assignWorkEmail($employee->fresh());
            app(StaffPermissionSyncService::class)->syncEmployee($employee->fresh(['user', 'assignedTitle']));

            $message = auth()->user()->isSuperAdmin()
                ? 'Staff member created. They sign in with their email and a blank password, then create a password.'
                : $employee->full_name.' is saved. They will appear on the staff list after the superadmin approves them. They sign in with their email and a blank password, then create a password.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => $message, 'employee' => $employee]);
            }

            return redirect()->route('admin.dashboard.staff')->with('success', $message);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }
    public function approve_employee($id)
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $employee = Employee::findOrFail($id);
        if (! $employee->approved_at) {
            $employee->approved_at = now();
            $employee->save();
        }

        return redirect()->route('admin.dashboard.staff')
            ->with('success', $employee->full_name.' is now on the staff list.');
    }

    public function delete_employee(Request $request, $id)
    {
        try {
            $employee = Employee::findOrFail($id);
            $this->destroyEmployeeRecord($employee);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Staff member and associated user have been deleted.']);
            }

            return redirect()->route('admin.dashboard.staff')->with('success', 'Staff member and associated user have been deleted.');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to delete staff member: ' . $e->getMessage()], 500);
            }

            return redirect()->route('admin.dashboard.staff')->with('error', 'Failed to delete staff member: ' . $e->getMessage());
        }
    }

    public function bulk_employees(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:activate,reset,delete',
            'delivery' => 'nullable|in:work,personal',
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:employees,id',
        ]);

        $employees = Employee::with('user')->whereIn('id', $validated['ids'])->get();

        if ($validated['action'] === 'delete') {
            $deleted = 0;
            $skipped = 0;

            foreach ($employees as $employee) {
                if ($employee->user_id && (int) $employee->user_id === (int) auth()->id()) {
                    $skipped++;
                    continue;
                }

                $this->destroyEmployeeRecord($employee);
                $deleted++;
            }

            $message = "Deleted {$deleted} staff member(s).";
            if ($skipped > 0) {
                $message .= " Skipped {$skipped} (your own account).";
            }

            return redirect()->route('admin.dashboard.staff')->with('success', $message);
        }

        $delivery = $validated['delivery'] ?? 'work';
        $sent = 0;
        $failed = [];

        foreach ($employees as $employee) {
            try {
                $this->sendStaffActivationEmail($employee, $delivery);
                $sent++;
            } catch (\Throwable $e) {
                $failed[] = ($employee->email ?: $employee->full_name).' ('.$e->getMessage().')';
                \Log::error('Staff activation email failed: '.$e->getMessage(), [
                    'employee_id' => $employee->id,
                ]);
            }
        }

        $label = $validated['action'] === 'reset' ? 'password reset' : 'activation';
        $message = "Sent {$label} emails to {$sent} staff member(s).";
        if ($failed !== []) {
            $message .= ' Could not send to: '.implode(', ', $failed).'.';
        }

        return redirect()->route('admin.dashboard.staff')->with(
            $failed === [] ? 'success' : 'error',
            $message
        );
    }

    protected function destroyEmployeeRecord(Employee $employee): void
    {
        if ($employee->user_id) {
            $user = User::find($employee->user_id);
            if ($user) {
                $user->delete();
            }
        }

        StaffFolderHelper::deleteStored($employee->profile_picture);
        StaffFolderHelper::deleteDirectory($employee->first_name, $employee->last_name);

        $employee->delete();
    }

    /**
     * Resolve job_title_id → denormalized job_title string for display.
     *
     * @param  array<string, mixed>  $validatedData
     */
    protected function applyJobTitleFields(array &$validatedData): void
    {
        $titleId = $validatedData['job_title_id'] ?? null;
        if ($titleId) {
            $title = JobTitle::find($titleId);
            if ($title) {
                $validatedData['job_title_id'] = $title->id;
                $validatedData['job_title'] = $title->name;

                return;
            }
        }

        $validatedData['job_title_id'] = null;
    }

    protected function storeStaffDocuments(Request $request, Employee $employee, string $firstName, string $lastName): void
    {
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
            $employee->{$meta['column']} = StaffFolderHelper::storeDocument($file, $firstName, $lastName, $field);

            if ($field === 'id_copy') {
                $employee->id_verifi_doc = true;
            }
            if ($field === 'bank_confirmation') {
                $employee->bank_confi_verifi = true;
            }
        }
    }

    /**
     * Save uploads and verification flags without rewriting the rest of the profile.
     */
    protected function updateStaffDocuments(Request $request, Employee $employee)
    {
        $rules = [
            'id_verifi_doc' => 'nullable|boolean',
            'proof_address_verifi_doc' => 'nullable|boolean',
            'bank_confi_verifi' => 'nullable|boolean',
        ];
        foreach (array_keys(StaffFolderHelper::DOCUMENT_TYPES) as $field) {
            $rules[$field] = StaffFolderHelper::DOCUMENT_RULE;
        }

        $validated = $request->validate($rules);

        StaffFolderHelper::ensureDirectory($employee->first_name, $employee->last_name);
        $this->storeStaffDocuments($request, $employee, $employee->first_name, $employee->last_name);

        foreach (array_keys(StaffFolderHelper::DOCUMENT_TYPES) as $field) {
            unset($validated[$field]);
        }
        foreach (StaffFolderHelper::DOCUMENT_TYPES as $meta) {
            if ($employee->{$meta['column']}) {
                $validated[$meta['column']] = $employee->{$meta['column']};
            }
        }

        $validated['id_verifi_doc'] = $request->boolean('id_verifi_doc') || $request->hasFile('id_copy');
        $validated['proof_address_verifi_doc'] = $request->boolean('proof_address_verifi_doc');
        $validated['bank_confi_verifi'] = $request->boolean('bank_confi_verifi') || $request->hasFile('bank_confirmation');

        $employee->update($validated);

        return redirect()
            ->route('dashboard.staff.view', ['id' => $employee->id, 'tab' => 'documents'])
            ->with('success', 'Documents saved.');
    }

    public function send_employee_activation(Request $request, $id)
    {
        $employee = Employee::with('user')->findOrFail($id);

        if ($employee->user && $employee->user->email_verified_at) {
            return redirect()
                ->route('dashboard.staff.view', $employee->id)
                ->with('success', 'This staff account is already activated.');
        }

        $validated = $request->validate([
            'delivery' => 'required|in:work,personal',
        ]);

        try {
            $sentTo = $this->sendStaffActivationEmail($employee, $validated['delivery']);

            return redirect()
                ->route('dashboard.staff.view', $employee->id)
                ->with('success', 'Activation email sent to '.$sentTo.'. Login remains '.$employee->fresh()->email.'.');
        } catch (\Throwable $e) {
            \Log::error('Staff activation email failed: '.$e->getMessage(), [
                'employee_id' => $employee->id,
            ]);

            return redirect()
                ->route('dashboard.staff.view', $employee->id)
                ->with('error', 'Could not send activation email: '.$e->getMessage());
        }
    }

    protected function sendStaffActivationEmail(Employee $employee, string $channel = 'work'): string
    {
        StaffEmailHelper::assignWorkEmail($employee);
        $employee->refresh();

        $delivery = StaffEmailHelper::deliveryAddress($employee, $channel);
        $user = $this->ensureStaffUser($employee);
        $token = Password::broker()->createToken($user);
        $resetUrl = url(route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ], false));

        $mailer = StaffEmailHelper::outboundMailer();
        Mail::mailer($mailer)->to($delivery)->send(new StaffAccountActivation($employee, $user, $resetUrl, $delivery));

        \Log::info('Staff activation email sent', [
            'employee_id' => $employee->id,
            'to' => $delivery,
            'mailer' => $mailer,
        ]);

        return $delivery;
    }

    protected function ensureStaffUser(Employee $employee): User
    {
        $user = $employee->user;

        if (! $user && $employee->user_id) {
            $user = User::find($employee->user_id);
        }

        if (! $user) {
            $user = User::where('email', $employee->email)->first();
        }

        if (! $user) {
            $user = User::create([
                'name' => $employee->full_name,
                'email' => $employee->email,
                'password' => '',
            ]);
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

        return $user;
    }
    public function update_employee(Request $request, $id)
    {
        try {
            $employee = Employee::findOrFail($id);

            if ($request->input('form_section') === 'documents') {
                return $this->updateStaffDocuments($request, $employee);
            }

            if ($request->filled('first_name')) {
                $request->merge([
                    'email' => StaffEmailHelper::fromFirstName($request->input('first_name'), $employee->email),
                ]);
            }

        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
                'job_title' => 'nullable|string|max:255',
                'job_title_id' => 'required|exists:job_titles,id',
                'email' => 'required|email|unique:employees,email,' . $employee->id,
                'personal_email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'province' => 'required|string|max:255',
                'ID_number' => 'required|string|min:13|max:13|unique:employees,ID_number,' . $employee->id,
                'date_of_birth' => 'nullable|date',
                'profile_picture' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:10240',
                'id_copy' => StaffFolderHelper::DOCUMENT_RULE,
                'bank_confirmation' => StaffFolderHelper::DOCUMENT_RULE,
                'cv' => StaffFolderHelper::DOCUMENT_RULE,
                'sars_income_tax' => StaffFolderHelper::DOCUMENT_RULE,
                'id_verifi_doc' => 'nullable|boolean',
                'proof_address_verifi_doc' => 'nullable|boolean',
                'bank_confi_verifi' => 'nullable|boolean',
            ]);

            $this->applyJobTitleFields($validatedData);

            $nameChanged = StaffFolderHelper::slug($employee->first_name, $employee->last_name)
                !== StaffFolderHelper::slug($validatedData['first_name'], $validatedData['last_name']);

            if ($nameChanged) {
                StaffFolderHelper::renameDirectory(
                    $employee->first_name,
                    $employee->last_name,
                    $validatedData['first_name'],
                    $validatedData['last_name']
                );
                $relocated = StaffFolderHelper::relocateStaffPath(
                    $employee->profile_picture,
                    $validatedData['first_name'],
                    $validatedData['last_name']
                );
                if ($relocated) {
                    $validatedData['profile_picture'] = $relocated;
                }
                foreach (StaffFolderHelper::DOCUMENT_TYPES as $meta) {
                    $relocatedDoc = StaffFolderHelper::relocateStaffPath(
                        $employee->{$meta['column']},
                        $validatedData['first_name'],
                        $validatedData['last_name']
                    );
                    if ($relocatedDoc) {
                        $validatedData[$meta['column']] = $relocatedDoc;
                    }
                }
            } else {
                StaffFolderHelper::ensureDirectory($validatedData['first_name'], $validatedData['last_name']);
            }

            if ($request->file('profile_picture')) {
                $profilePicture = $request->file('profile_picture');
                if (! $profilePicture->isValid()) {
                    throw ValidationException::withMessages([
                        'profile_picture' => StaffFolderHelper::uploadErrorMessage($profilePicture),
                    ]);
                }

                StaffFolderHelper::deleteStored($employee->profile_picture);
                $validatedData['profile_picture'] = StaffFolderHelper::storeUpload(
                    $profilePicture,
                    $validatedData['first_name'],
                    $validatedData['last_name']
                );
            }

            $this->storeStaffDocuments($request, $employee, $validatedData['first_name'], $validatedData['last_name']);
            foreach (StaffFolderHelper::DOCUMENT_TYPES as $meta) {
                if ($employee->{$meta['column']}) {
                    $validatedData[$meta['column']] = $employee->{$meta['column']};
                }
            }
            if ($employee->id_verifi_doc) {
                $validatedData['id_verifi_doc'] = true;
            }
            if ($employee->bank_confi_verifi) {
                $validatedData['bank_confi_verifi'] = true;
            }

            $employee->update($validatedData);
            $employee->refresh();
            $employee->first_name = $validatedData['first_name'];
            $employee->last_name = $validatedData['last_name'];
            StaffEmailHelper::assignWorkEmail($employee);

            $employee->refresh();
            if ($employee->user) {
                $employee->user->name = $validatedData['first_name'].' '.$validatedData['last_name'];
                $employee->user->save();
            }

            app(StaffPermissionSyncService::class)->syncEmployee($employee->fresh(['user', 'assignedTitle']));

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Staff member updated successfully.', 'employee' => $employee]);
            }

            return redirect()->route('admin.dashboard.staff')->with('success', 'Staff member updated successfully.');
        } catch (ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        }
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to update staff member: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Failed to update staff member: ' . $e->getMessage())->withInput();
        }
    }

    // Applications CRUD methods
    public function applications()
    {
        $applications = InternshipApplication::with('internshipProgram')->orderBy('created_at', 'desc')->get();
        return view('admin.dashboard.applications.index', compact('applications'));
    }

    public function createApplication()
    {
        return view('admin.applications.create');
    }

    public function storeApplication(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'app_type' => 'nullable|string|max:255',
            'field' => 'nullable|string|max:255',
            'program_partner' => 'nullable|string|max:255',
            'status' => 'required|in:pending,accepted,rejected'
        ]);

        InternshipApplication::create($validatedData);
        return redirect()->route('dashboard.applications')->with('success', 'Application created successfully.');
    }

    public function editApplication($id)
    {
        $application = InternshipApplication::findOrFail($id);
        return view('admin.applications.edit', compact('application'));
    }

    public function updateApplication(Request $request, $id)
    {
        $application = InternshipApplication::findOrFail($id);
        
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'app_type' => 'nullable|string|max:255',
            'field' => 'nullable|string|max:255',
            'program_partner' => 'nullable|string|max:255',
            'status' => 'required|in:pending,accepted,rejected'
        ]);

        $application->update($validatedData);
        return redirect()->route('dashboard.applications')->with('success', 'Application updated successfully.');
    }

    public function deleteApplication($id)
    {
        $application = InternshipApplication::findOrFail($id);
        $application->delete();
        return redirect()->back()->with('success', 'Application deleted successfully.');
    }

    public function deleteSelectedApplications(Request $request)
    {
        $selectedIds = json_decode($request->input('selected_ids'), true) ?? [];

        foreach ($selectedIds as $id) {
            PeopleController::resolveApplication($id)->delete();
        }

        return redirect()->route('dashboard.people', ['type' => 'application'])->with('success', 'Selected applications deleted successfully.');
    }

    // Internships CRUD methods
    public function internships()
    {
        $internships = InternshipApplication::orderBy('created_at', 'desc')->get();
        return view('admin.dashboard.internships.index', compact('internships'));
    }

    public function createInternship()
    {
        return view('admin.internships.create');
    }

    public function storeInternship(Request $request)
    {
        try {
            // Generate a unique app_id
            $app_id = 'APP_' . mt_rand(100000, 999999);
            
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'id_no' => 'required|string|max:20',
                'age' => 'required|string|max:3',
                'address' => 'required|string|max:500',
                'high_school' => 'required|string|max:255',
                'year_of_completion' => 'required|string|max:4',
                'qualification' => 'required|string|max:255',
                'year_obtained' => 'required|string|max:4',
                'institution' => 'required|string|max:255',
                'app_type' => 'required|string|max:50',
                'field' => 'required|string|max:100',
                'status' => 'required|string|in:pending,approved,rejected',
                'cv_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
                'id_copy_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'qualification_copy_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            ]);

            // Handle file uploads
            $documentPaths = [
                'cv_path' => null,
                'id_copy_path' => null,
                'qualification_copy_path' => null
            ];

            // Upload CV
            if ($request->hasFile('cv_file')) {
                $cvPath = $request->file('cv_file')->store('internships/documents', 'public');
                $documentPaths['cv_path'] = $cvPath;
            }

            // Upload ID Copy
            if ($request->hasFile('id_copy_file')) {
                $idCopyPath = $request->file('id_copy_file')->store('internships/documents', 'public');
                $documentPaths['id_copy_path'] = $idCopyPath;
            }

            // Upload Qualification Copy
            if ($request->hasFile('qualification_copy_file')) {
                $qualificationCopyPath = $request->file('qualification_copy_file')->store('internships/documents', 'public');
                $documentPaths['qualification_copy_path'] = $qualificationCopyPath;
            }

            // Prepare data for insertion
            $internshipData = array_merge([
                'app_id' => $app_id,
                'user_id' => auth()->id(),
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'id_no' => $validatedData['id_no'],
                'age' => $validatedData['age'],
                'address' => $validatedData['address'],
                'high_school' => $validatedData['high_school'],
                'year_of_completion' => $validatedData['year_of_completion'],
                'qualification' => $validatedData['qualification'],
                'year_obtained' => $validatedData['year_obtained'],
                'institution' => $validatedData['institution'],
                'app_type' => $validatedData['app_type'],
                'field' => $validatedData['field'],
                'status' => $validatedData['status'],
            ], $documentPaths);

            InternshipApplication::create($internshipData);
            
            return response()->json([
                'success' => true,
                'message' => 'Internship application created successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating internship: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Manually add internship to the database - for direct database insertion
     * Usage: Call this method or use the examples given below
     */
    public function addInternshipManually()
    {
        // Example 1: Create a new internship application
        $internship = new InternshipApplication();
        $internship->app_id = 'APP_' . mt_rand(100000, 999999);
        $internship->user_id = 1; // Replace with actual user ID
        $internship->id_no = '9901234567890';
        $internship->age = '25';
        $internship->address = '123 Main Street, Cape Town';
        $internship->high_school = 'Springfield High School';
        $internship->year_of_completion = '2017';
        $internship->qualification = 'Bachelor Computer Science';
        $internship->year_obtained = '2021';
        $internship->institution = 'University of Cape Town';
        $internship->app_type = 'Full Time';
        $internship->field = 'Software Development';
        $internship->cv_path = 'documents/cv_sample.pdf';
        $internship->id_copy_path = 'documents/id_copy_sample.pdf';
        $internship->qualification_copy_path = 'documents/certificate_sample.pdf';
        $internship->save();

        return "Internship application created successfully!";
    }

    public function editInternship($id)
    {
        $internship = InternshipApplication::findOrFail($id);
        return view('admin.internships.edit', compact('internship'));
    }

    public function updateInternship(Request $request, $id)
    {
        try {
            $internship = InternshipApplication::findOrFail($id);
            
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'id_no' => 'required|string|max:20',
                'age' => 'required|string|max:3',
                'address' => 'required|string|max:500',
                'high_school' => 'required|string|max:255',
                'year_of_completion' => 'required|string|max:4',
                'qualification' => 'required|string|max:255',
                'year_obtained' => 'required|string|max:4',
                'institution' => 'required|string|max:255',
                'app_type' => 'required|string|max:50',
                'field' => 'required|string|max:100',
                'status' => 'required|string|in:pending,approved,rejected',
                'cv_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
                'id_copy_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'qualification_copy_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            ]);

            // Handle file uploads (only update if new files are uploaded)
            $documentPaths = [];

            // Upload CV if provided
            if ($request->hasFile('cv_file')) {
                $cvPath = $request->file('cv_file')->store('internships/documents', 'public');
                $documentPaths['cv_path'] = $cvPath;
            }

            // Upload ID Copy if provided
            if ($request->hasFile('id_copy_file')) {
                $idCopyPath = $request->file('id_copy_file')->store('internships/documents', 'public');
                $documentPaths['id_copy_path'] = $idCopyPath;
            }

            // Upload Qualification Copy if provided
            if ($request->hasFile('qualification_copy_file')) {
                $qualificationCopyPath = $request->file('qualification_copy_file')->store('internships/documents', 'public');
                $documentPaths['qualification_copy_path'] = $qualificationCopyPath;
            }

            // Prepare data for update
            $updateData = array_merge([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'id_no' => $validatedData['id_no'],
                'age' => $validatedData['age'],
                'address' => $validatedData['address'],
                'high_school' => $validatedData['high_school'],
                'year_of_completion' => $validatedData['year_of_completion'],
                'qualification' => $validatedData['qualification'],
                'year_obtained' => $validatedData['year_obtained'],
                'institution' => $validatedData['institution'],
                'app_type' => $validatedData['app_type'],
                'field' => $validatedData['field'],
                'status' => $validatedData['status'],
            ], $documentPaths);

            $internship->update($updateData);
            
            return response()->json([
                'success' => true,
                'message' => 'Internship application updated successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating internship: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteInternship($id)
    {
        $internship = InternshipApplication::findOrFail($id);
        $internship->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Internship application deleted successfully.'
        ]);
    }

    public function deleteSelectedInternships(Request $request)
    {
        try {
            $selectedIds = $request->input('selected_ids');
            if (is_string($selectedIds)) {
                $selectedIds = json_decode($selectedIds);
            }
            
            InternshipApplication::whereIn('id', $selectedIds)->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Selected internship applications deleted successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting internships: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteSelectedServices(Request $request)
    {
        try {
            $selectedIds = json_decode($request->input('selected_ids'));
            
            if (empty($selectedIds)) {
                return redirect()->back()->with('warning', 'No services selected for deletion.');
            }
            
            $count = Service::whereIn('id', $selectedIds)->count();
            Service::whereIn('id', $selectedIds)->delete();
            
            return redirect()->route('dashboard.services')
                ->with('success', $count . ' service(s) deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('dashboard.services')
                ->with('error', 'Failed to delete services: ' . $e->getMessage());
        }
    }

    // ==================== INTERNS & LEARNERS (LMIS SoT) ====================

    public function internsLearners(Request $request, LmisClient $lmis)
    {
        $page = max(1, (int) $request->query('page', 1));
        $limit = 10;
        $q = trim((string) $request->query('q', ''));
        $source = 'lmis';
        $lmisError = null;
        $internsLearners = new LengthAwarePaginator([], 0, $limit, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        if (! $lmis->isPartnerConfigured()) {
            $lmisError = 'LMIS is not configured. Set LMIS_BASE_URL and LMIS_M2M_TOKEN in the server environment.';
            $source = 'unconfigured';
        } else {
            try {
                $result = $lmis->listLearners(array_filter([
                    'page' => $page,
                    'limit' => $limit,
                    'q' => $q !== '' ? $q : null,
                ]));
                $items = collect($result['learners'])->map(fn (array $row) => $this->mapLmisLearnerRow($row));
                $internsLearners = new LengthAwarePaginator(
                    $items,
                    $result['total'],
                    $result['limit'] ?: $limit,
                    $result['page'] ?: $page,
                    [
                        'path' => $request->url(),
                        'query' => $request->query(),
                    ]
                );
            } catch (LmisRequestException $e) {
                $lmisError = $e->getMessage();
            } catch (\Throwable $e) {
                $lmisError = 'Could not load learners from LMIS.';
            }
        }

        return view('admin.dashboard.interns-learners.index', compact(
            'internsLearners',
            'source',
            'lmisError',
            'q'
        ));
    }

    public function createInternLearner()
    {
        return $this->lmisManagedView(
            'Create learner',
            '/students',
            'Learners and interns are owned by LMIS. Register them in LMIS Learners.'
        );
    }

    public function storeInternLearner(Request $request)
    {
        return $this->lmisManagedRedirect('Learners are owned by LMIS. Writes must go through LMIS.');
    }

    public function viewInternLearner(string $id, LmisClient $lmis)
    {
        if (! $lmis->isPartnerConfigured()) {
            return redirect()->route('dashboard.interns-learners')
                ->with('error', 'LMIS is not configured. Set LMIS_BASE_URL and LMIS_M2M_TOKEN.');
        }

        try {
            $internLearner = $this->mapLmisLearnerRow($lmis->getLearner($id));
        } catch (LmisRequestException $e) {
            if ($e->getCode() === 404 || $e->errorCode === 'LEARNER_NOT_FOUND') {
                abort(404);
            }

            return redirect()->route('dashboard.interns-learners')->with('error', $e->getMessage());
        }

        return view('admin.dashboard.interns-learners.view', compact('internLearner'));
    }

    public function editInternLearner(string $id)
    {
        return $this->lmisManagedView(
            'Edit learner',
            '/students/'.$id,
            'Learners are owned by LMIS. Edit them in LMIS — this dashboard is read-only.'
        );
    }

    public function updateInternLearner(Request $request, string $id)
    {
        return $this->lmisManagedRedirect('Learners are owned by LMIS. Writes must go through LMIS.');
    }

    public function deleteInternLearner(string $id)
    {
        return $this->lmisManagedRedirect('Learners are owned by LMIS. Deletes must go through LMIS.');
    }

    public function deleteSelectedInternsLearners(Request $request)
    {
        return $this->lmisManagedRedirect('Learners are owned by LMIS. Bulk delete is not available here.');
    }

    /**
     * @param  array<string, mixed>  $row
     * @return object
     */
    private function mapLmisLearnerRow(array $row): object
    {
        $programme = is_array($row['programme'] ?? null) ? $row['programme'] : null;
        $statusRaw = strtoupper((string) ($row['status'] ?? ''));
        $status = match ($statusRaw) {
            'ACTIVE' => 'active',
            'COMPLETED' => 'completed',
            'WITHDRAWN' => 'terminated',
            'PENDING' => 'pending',
            'TRANSFERRED' => 'transferred',
            default => $statusRaw !== '' ? strtolower($statusRaw) : 'unknown',
        };

        $start = $row['start_date'] ?? null;
        $end = $row['end_date'] ?? null;
        $dob = $row['date_of_birth'] ?? null;

        return (object) [
            'id' => (string) ($row['id'] ?? ''),
            'student_number' => $row['student_number'] ?? null,
            'first_name' => $row['first_name'] ?? '',
            'surname' => $row['last_name'] ?? '',
            'full_name' => trim(($row['first_name'] ?? '').' '.($row['last_name'] ?? '')),
            'email' => $row['email'] ?? null,
            'phone' => $row['phone'] ?? null,
            'gender' => $row['gender'] ?? null,
            'address' => $row['address'] ?? null,
            'date_of_birth' => $dob ? \Illuminate\Support\Carbon::parse($dob) : null,
            'status' => $status,
            'status_label' => $statusRaw !== '' ? ucfirst(strtolower($statusRaw)) : 'No enrollment',
            'start_date' => $start ? \Illuminate\Support\Carbon::parse($start) : null,
            'end_date' => $end ? \Illuminate\Support\Carbon::parse($end) : null,
            'programme_name' => $programme['name'] ?? null,
            'programme_code' => $programme['code'] ?? null,
            'intake_name' => $row['intake_name'] ?? null,
            'program' => $programme
                ? (object) ['name' => $programme['name'] ?? null, 'code' => $programme['code'] ?? null]
                : null,
            'notes' => null,
            'id_number' => null,
            'mictBeneficiary' => null,
            'internshipApplication' => null,
        ];
    }

    // ==================== PROGRAMS CRUD (moved to LMIS) ====================

    public function programs()
    {
        $user = auth()->user();
        if (! $user || ! $user->hasAnyStaffPermission(['programs.read', 'programs.create', 'programs.update', 'programs.approve'])) {
            abort(403);
        }

        return $this->lmisManagedView(
            'Programs',
            '/programmes',
            'Program CRUD moved to LMIS. Create and edit internship / TVET / short programmes in LMIS Programmes. Public apply and enquiry forms on this site read programmes from the LMIS partner catalog.'
        );
    }

    public function createProgram()
    {
        return $this->lmisManagedView('Create program', '/programmes');
    }

    public function storeProgram(Request $request, ProgramAnnouncementService $announcementService)
    {
        return $this->lmisManagedRedirect('Programs are managed in LMIS.');
    }

    public function viewProgram($id)
    {
        return $this->lmisManagedView('View program', '/programmes/'.$id);
    }

    public function editProgram($id)
    {
        return $this->lmisManagedView('Edit program', '/programmes');
    }

    public function updateProgram(Request $request, $id, ProgramAnnouncementService $announcementService)
    {
        return $this->lmisManagedRedirect('Programs are managed in LMIS.');
    }

    public function toggleProgramEnquiry($id)
    {
        return response()->json([
            'success' => false,
            'message' => 'Programs are managed in LMIS.',
        ], 403);
    }

    public function deleteProgram($id)
    {
        return $this->lmisManagedRedirect('Programs are managed in LMIS.');
    }

    public function deleteSelectedPrograms(Request $request)
    {
        return $this->lmisManagedRedirect('Programs are managed in LMIS.');
    }

    public function bulkPrograms(Request $request, ?ProgramAnnouncementService $announcementService = null)
    {
        return $this->lmisManagedRedirect('Programs are managed in LMIS.');
    }

    public function settings()
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        // Personal settings shortcut for staff; site settings only for site-settings.manage / admin.
        if (! $user->hasStaffPermission('site-settings.manage') && $user->hasStaffPermission('settings.own')) {
            return redirect()->route('dashboard.profile');
        }

        if (! $user->hasStaffPermission('site-settings.manage')) {
            abort(403);
        }

        $showAccessTab = $user->isSuperAdmin();
        $showClausesTab = $user->hasStaffPermission('contracts.manage');

        $activeTab = in_array(request('tab'), ['general', 'email', 'apis', 'account', 'access', 'clauses'], true)
            ? request('tab')
            : 'general';

        if ($activeTab === 'access' && ! $showAccessTab) {
            abort(403);
        }
        if ($activeTab === 'clauses' && ! $showClausesTab) {
            abort(403);
        }

        $accessData = $activeTab === 'access' ? app(StaffAccessController::class)->viewData() : null;
        $clauseData = $activeTab === 'clauses' ? app(ContractClauseController::class)->viewData(request()) : null;

        $pageTitle = 'Settings';
        $siteSettings = SiteSetting::current();
        $osApi = app(\App\Services\KayiseOsApiClientService::class);
        $osMachineUser = $osApi->ensureMachineUser();
        $osTokens = $osApi->tokens();

        $kitConfigured = filled(config('kit_accounting.base_url'))
            && filled(config('kit_accounting.m2m_token'));
        $lmisConfigured = filled($siteSettings->lmis_base_url)
            && filled($siteSettings->lmis_api_token);
        $twilioConfigured = filled(config('twilio.account_sid'))
            && filled(config('twilio.auth_token'))
            && filled(config('twilio.phone_number'));

        $kitStatus = $this->probeKitConnection();
        $lmisStatus = $this->probeLmisConnection($siteSettings);

        $apiStats = [
            'kit_invoices_linked' => Schema::hasTable('kit_invoice_refs')
                ? Invoice::query()->whereNotNull('kit_invoice_id')->where('kit_invoice_id', '!=', '')->count()
                : 0,
            'kit_customers_shared' => Schema::hasColumn('clients', 'kit_customer_id')
                ? Client::query()->whereNotNull('kit_customer_id')->where('kit_customer_id', '!=', '')->count()
                : 0,
            'lmis_pending' => Schema::hasTable('lmis_sync_outbox')
                ? LmisSyncOutbox::query()->where('status', LmisSyncOutbox::STATUS_PENDING)->count()
                : 0,
            'lmis_synced' => Schema::hasTable('lmis_sync_outbox')
                ? LmisSyncOutbox::query()->where('status', LmisSyncOutbox::STATUS_SYNCED)->count()
                : 0,
            'lmis_failed' => Schema::hasTable('lmis_sync_outbox')
                ? LmisSyncOutbox::query()->where('status', LmisSyncOutbox::STATUS_FAILED)->count()
                : 0,
            'outgoing_ready' => collect([$kitStatus['state'], $lmisStatus['state']])
                ->filter(fn ($s) => $s === 'connected')->count(),
            'outgoing_total' => 2,
            'incoming_total' => 3,
            'incoming_ready' => collect([
                true,
                true,
                $twilioConfigured,
            ])->filter()->count(),
        ];

        $outgoingApis = [
            [
                'key' => 'kit',
                'name' => 'Kit Accounting',
                'direction' => 'Outgoing',
                'description' => 'Server-to-server partner invoicing and customers (M2M). Laravel calls Kit; browsers never see the token.',
                'base_url' => (string) config('kit_accounting.base_url'),
                'company_id' => (string) config('kit_accounting.company_id'),
                'token_set' => filled(config('kit_accounting.m2m_token')),
                'configured' => $kitConfigured,
                'status' => $kitStatus,
                'endpoints' => [
                    ['method' => 'POST', 'path' => '/api/v1/integrations/partner/customers'],
                    ['method' => 'POST', 'path' => '/api/v1/integrations/partner/invoices'],
                    ['method' => 'GET', 'path' => '/api/v1/integrations/partner/invoices'],
                    ['method' => 'GET', 'path' => '/api/v1/integrations/partner/invoices/:id'],
                    ['method' => 'PUT', 'path' => '/api/v1/integrations/partner/invoices/:id'],
                ],
                'setup' => 'env',
                'env_keys' => ['KIT_ACCOUNTING_BASE_URL', 'KIT_ACCOUNTING_M2M_TOKEN', 'KIT_ACCOUNTING_COMPANY_ID'],
            ],
            [
                'key' => 'lmis',
                'name' => 'LMIS',
                'direction' => 'Outgoing',
                'description' => 'Push new programmes to LMIS. Offline payloads queue in the outbox and retry via the scheduler.',
                'base_url' => (string) ($siteSettings->lmis_base_url ?: ''),
                'enabled' => (bool) $siteSettings->lmis_enabled,
                'token_set' => filled($siteSettings->lmis_api_token),
                'configured' => $lmisConfigured,
                'status' => $lmisStatus,
                'endpoints' => [
                    ['method' => 'GET', 'path' => '/api/v1/health'],
                    ['method' => 'GET', 'path' => '/api/v1/integrations/partner/learners'],
                    ['method' => 'GET', 'path' => '/api/v1/integrations/partner/learners/:id'],
                    ['method' => 'POST', 'path' => '/api/programmes'],
                ],
                'setup' => 'env+form',
                'env_keys' => ['LMIS_BASE_URL', 'LMIS_M2M_TOKEN'],
            ],
        ];

        $incomingApis = [
            [
                'key' => 'api_v1_public',
                'name' => 'Public API v1',
                'direction' => 'Incoming',
                'description' => 'Throttled JSON content endpoints for services, blogs, programmes, and case studies.',
                'auth' => 'IP throttle (api-public)',
                'status' => ['state' => 'live', 'label' => 'Live', 'detail' => 'Served by this application'],
                'base_path' => url('/api/v1'),
                'endpoints' => [
                    ['method' => 'GET', 'path' => '/api/v1/health'],
                    ['method' => 'GET', 'path' => '/api/v1/services'],
                    ['method' => 'GET', 'path' => '/api/v1/blogs'],
                    ['method' => 'GET', 'path' => '/api/v1/programs'],
                    ['method' => 'GET', 'path' => '/api/v1/case-studies'],
                ],
            ],
            [
                'key' => 'api_v1_private',
                'name' => 'Authenticated API v1',
                'direction' => 'Incoming',
                'description' => 'Sanctum bearer routes for clients, invoices, quotations, staff, and announcements.',
                'auth' => 'Sanctum bearer token',
                'status' => ['state' => 'live', 'label' => 'Live', 'detail' => 'Requires a personal access token'],
                'base_path' => url('/api/v1'),
                'endpoints' => [
                    ['method' => 'GET', 'path' => '/api/v1/user'],
                    ['method' => 'GET|POST', 'path' => '/api/v1/clients'],
                    ['method' => 'POST', 'path' => '/api/v1/clients/{id}/share-to-kit'],
                    ['method' => 'GET', 'path' => '/api/v1/invoices'],
                    ['method' => 'GET', 'path' => '/api/v1/quotations'],
                    ['method' => 'GET', 'path' => '/api/v1/staff'],
                ],
            ],
            [
                'key' => 'twilio',
                'name' => 'Twilio IVR webhooks',
                'direction' => 'Incoming',
                'description' => 'Twilio posts call events here. Point the voice webhook in Twilio at this app.',
                'auth' => 'Twilio signature (public webhook)',
                'status' => $twilioConfigured
                    ? ['state' => 'configured', 'label' => 'Configured', 'detail' => (string) config('twilio.phone_number')]
                    : ['state' => 'missing', 'label' => 'Not configured', 'detail' => 'Set TWILIO_* in .env'],
                'base_path' => url('/api/twilio'),
                'endpoints' => [
                    ['method' => 'POST', 'path' => '/api/twilio/ivr/incoming'],
                    ['method' => 'POST', 'path' => '/api/twilio/ivr/process'],
                    ['method' => 'POST', 'path' => '/api/twilio/ivr/followup'],
                    ['method' => 'POST', 'path' => '/api/twilio/status'],
                ],
                'env_keys' => ['TWILIO_ACCOUNT_SID', 'TWILIO_AUTH_TOKEN', 'TWILIO_PHONE_NUMBER'],
            ],
        ];

        $mailPassword = (string) config('mail.mailers.smtp.password');
        $mailSetup = [
            'mailer' => (string) config('mail.default'),
            'host' => (string) config('mail.mailers.smtp.host'),
            'port' => (string) config('mail.mailers.smtp.port'),
            'encryption' => (string) config('mail.mailers.smtp.encryption'),
            'username' => (string) config('mail.mailers.smtp.username'),
            'from_address' => (string) config('mail.from.address'),
            'from_name' => (string) config('mail.from.name'),
            'imap_host' => (string) config('mail.imap.host'),
            'imap_port' => (string) config('mail.imap.port'),
            'imap_encryption' => (string) config('mail.imap.encryption'),
            'imap_username' => (string) config('mail.imap.username'),
            'password_set' => $mailPassword !== '',
            'status' => ($mailPassword !== '' && filled(config('mail.mailers.smtp.host')) && filled(config('mail.mailers.smtp.username')))
                ? ['state' => 'configured', 'label' => 'Configured', 'detail' => 'Password is stored in .env and is not shown here']
                : ['state' => 'missing', 'label' => 'Not configured', 'detail' => 'Set MAIL_* in .env. Quote the password if it contains #.'],
            'env_keys' => [
                'MAIL_MAILER',
                'MAIL_HOST',
                'MAIL_PORT',
                'MAIL_USERNAME',
                'MAIL_PASSWORD',
                'MAIL_ENCRYPTION',
                'MAIL_FROM_ADDRESS',
                'MAIL_FROM_NAME',
                'IMAP_HOST',
                'IMAP_PORT',
                'IMAP_ENCRYPTION',
                'IMAP_USERNAME',
            ],
        ];

        return view('admin.dashboard.settings.index', compact(
            'pageTitle',
            'user',
            'siteSettings',
            'osMachineUser',
            'osTokens',
            'activeTab',
            'apiStats',
            'outgoingApis',
            'incomingApis',
            'kitConfigured',
            'lmisConfigured',
            'twilioConfigured',
            'showAccessTab',
            'showClausesTab',
            'accessData',
            'clauseData',
            'mailSetup'
        ));
    }

    /**
     * @return array{state: string, label: string, detail: string, latency_ms: int|null}
     */
    private function probeKitConnection(): array
    {
        if (! filled(config('kit_accounting.m2m_token')) || ! filled(config('kit_accounting.base_url'))) {
            return [
                'state' => 'missing',
                'label' => 'Not configured',
                'detail' => 'Set KIT_ACCOUNTING_* in .env',
                'latency_ms' => null,
            ];
        }

        try {
            $result = app(KitAccountingClient::class)->ping();

            return [
                'state' => 'connected',
                'label' => 'Connected',
                'detail' => 'M2M auth OK',
                'latency_ms' => $result['latency_ms'] ?? null,
            ];
        } catch (KitAccountingRequestException $e) {
            return [
                'state' => 'error',
                'label' => 'Unreachable',
                'detail' => $e->getMessage(),
                'latency_ms' => null,
            ];
        } catch (\Throwable $e) {
            return [
                'state' => 'error',
                'label' => 'Error',
                'detail' => 'Connection check failed',
                'latency_ms' => null,
            ];
        }
    }

    /**
     * @return array{state: string, label: string, detail: string, latency_ms: int|null}
     */
    private function probeLmisConnection(SiteSetting $settings): array
    {
        if (! $settings->lmis_enabled) {
            return [
                'state' => 'disabled',
                'label' => 'Disabled',
                'detail' => 'Turn on LMIS sync to connect',
                'latency_ms' => null,
            ];
        }

        if (! filled($settings->lmis_base_url)) {
            return [
                'state' => 'missing',
                'label' => 'Not configured',
                'detail' => 'Base URL required',
                'latency_ms' => null,
            ];
        }

        try {
            $started = microtime(true);
            app(LmisClient::class)->health();
            $latencyMs = (int) round((microtime(true) - $started) * 1000);

            return [
                'state' => 'connected',
                'label' => 'Connected',
                'detail' => 'Health check OK',
                'latency_ms' => $latencyMs,
            ];
        } catch (LmisRequestException $e) {
            return [
                'state' => 'error',
                'label' => 'Unreachable',
                'detail' => $e->getMessage(),
                'latency_ms' => null,
            ];
        } catch (\Throwable $e) {
            return [
                'state' => 'error',
                'label' => 'Error',
                'detail' => 'Connection check failed',
                'latency_ms' => null,
            ];
        }
    }

    public function updateSettings(Request $request)
    {
        $user = auth()->user();
        if (! $user || ! $user->hasStaffPermission('site-settings.manage')) {
            abort(403);
        }

        $settings = SiteSetting::current();
        $section = $request->input('section', 'floating');

        if ($section === 'company') {
            $validated = $request->validate([
                'name' => 'required|string|max:120',
                'legal_name' => 'required|string|max:180',
                'registration' => 'required|string|max:40',
                'vat' => 'required|string|max:40',
                'phone' => 'required|string|max:40',
                'email' => 'required|email|max:180',
                'website' => 'required|string|max:180',
                'header_address' => 'required|string|max:500',
                'footer_address' => 'required|string|max:300',
                'directors' => 'required|string|max:500',
                'signatory_name' => 'required|string|max:180',
                'signatory_capacity' => 'required|string|max:180',
            ]);

            CompanyProfile::save($validated);

            return redirect()->route('dashboard.settings', ['tab' => 'general'])
                ->with('success', 'Company profile saved.');
        }

        if ($section === 'lmis') {
            $validated = $request->validate([
                'lmis_enabled' => 'nullable|boolean',
                'lmis_base_url' => 'nullable|url|max:255',
                'lmis_api_token' => 'nullable|string|max:2000',
            ]);

            $enabled = $request->boolean('lmis_enabled');
            $baseUrl = rtrim((string) ($validated['lmis_base_url'] ?? ''), '/');

            if ($enabled && $baseUrl === '') {
                throw ValidationException::withMessages([
                    'lmis_base_url' => 'A base URL is required when LMIS sync is enabled.',
                ]);
            }

            $settings->lmis_enabled = $enabled;
            $settings->lmis_base_url = $baseUrl !== '' ? $baseUrl : 'http://localhost:3010';

            $token = $validated['lmis_api_token'] ?? '';
            if ($token !== '') {
                $settings->lmis_api_token = $token;
            }

            $settings->save();

            return redirect()->route('dashboard.settings', ['tab' => 'apis'])
                ->with('success', 'LMIS connection saved.');
        }

        $digits = preg_replace('/\D+/', '', (string) $request->input('whatsapp_e164', '')) ?? '';
        if ($digits !== '' && (strlen($digits) < 10 || strlen($digits) > 15)) {
            throw ValidationException::withMessages([
                'whatsapp_e164' => 'Enter a WhatsApp number with 10 to 15 digits, or leave it blank.',
            ]);
        }

        $settings->show_whatsapp_floating = $request->boolean('show_whatsapp_floating');
        $settings->show_chatbot_floating = $request->boolean('show_chatbot_floating');
        $settings->whatsapp_e164 = $digits !== '' ? $digits : null;
        $settings->save();

        return redirect()->route('dashboard.settings', ['tab' => 'general'])
            ->with('success', 'Website contact settings updated.');
    }

    public function testLmisConnection(LmisClient $client)
    {
        try {
            $client->health();
        } catch (LmisRequestException $e) {
            return redirect()->route('dashboard.settings', ['tab' => 'apis'])->with('error', $e->getMessage());
        }

        return redirect()->route('dashboard.settings', ['tab' => 'apis'])
            ->with('success', 'LMIS connection succeeded.');
    }

    public function testKitConnection(KitAccountingClient $client)
    {
        $user = auth()->user();
        if (! $user || ! $user->hasStaffPermission('site-settings.manage')) {
            abort(403);
        }

        try {
            $result = $client->ping();
        } catch (KitAccountingRequestException $e) {
            return redirect()->route('dashboard.settings', ['tab' => 'apis'])->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return redirect()->route('dashboard.settings', ['tab' => 'apis'])
                ->with('error', 'Kit Accounting connection check failed.');
        }

        $ms = $result['latency_ms'] ?? null;
        $suffix = $ms !== null ? " ({$ms} ms)" : '';

        return redirect()->route('dashboard.settings', ['tab' => 'apis'])
            ->with('success', 'Kit Accounting connection succeeded'.$suffix.'.');
    }

    public function testMailConnection(Request $request)
    {
        $user = auth()->user();
        if (! $user || ! $user->hasStaffPermission('site-settings.manage')) {
            abort(403);
        }

        $validated = $request->validate([
            'to' => 'nullable|email|max:255',
        ]);

        $to = $validated['to'] ?? $user->email;
        if (! is_string($to) || ! filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return redirect()->route('dashboard.settings', ['tab' => 'email'])
                ->with('error', 'Enter an email address for the test message.');
        }

        $password = (string) config('mail.mailers.smtp.password');

        try {
            Mail::raw('Kayise IT settings mail test at '.now()->toDateTimeString(), function ($message) use ($to) {
                $message->to($to)->subject('Kayise IT mail test');
            });
        } catch (\Throwable $e) {
            $detail = $e->getMessage();
            if ($password !== '') {
                $detail = str_replace([$password, rawurlencode($password)], '[redacted]', $detail);
            }

            if (str_contains($detail, '535') && str_contains($detail, '5.7.139')) {
                $detail = 'Microsoft 365 rejected the password for '.config('mail.mailers.smtp.username').'. Enable Authenticated SMTP on that mailbox. If the account uses multi-factor authentication, put an app password in MAIL_PASSWORD, inside double quotes, then restart php artisan serve.';
            }

            return redirect()->route('dashboard.settings', ['tab' => 'email'])
                ->with('error', 'Mail test failed: '.$detail);
        }

        return redirect()->route('dashboard.settings', ['tab' => 'email'])
            ->with('success', 'Test email sent to '.$to.'.');
    }

    // ==================== PARTNERS CRUD ====================

    public function partners()
    {
        $partners = Partner::ordered()->paginate(10);
        return view('admin.dashboard.partners.index', compact('partners'));
    }

    public function createPartner()
    {
        return view('admin.dashboard.partners.create');
    }

    public function storePartner(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'partner_type' => 'nullable|string|in:Skills Development,JV,Sponsor,Other',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'website_url' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'mou_signed' => 'boolean',
            'mou_date' => 'nullable|date',
            'mou_document' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $partnerData = [
            'name' => $validatedData['name'],
            'partner_type' => $validatedData['partner_type'] ?? null,
            'website_url' => $validatedData['website_url'] ?? null,
            'description' => $validatedData['description'] ?? null,
            'display_order' => $validatedData['display_order'] ?? 0,
            'is_active' => $validatedData['is_active'] ?? true,
            'mou_signed' => $request->boolean('mou_signed'),
            'mou_date' => $validatedData['mou_date'] ?? null,
        ];

        // Handle logo upload - store directly in public/images/partners
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');

            $logo = \App\Helpers\ImageOptimizer::optimizeToPublic($file, 'images/partners', [
                'profile' => 'logo',
                'filename' => \Illuminate\Support\Str::slug($validatedData['name'] ?: 'partner'),
                'error_field' => 'logo',
            ]);

            $partnerData['logo_path'] = 'images/partners/' . $logo->filename;
        }

        // Handle MOU document upload
        if ($request->hasFile('mou_document')) {
            $mouFile = $request->file('mou_document');
            $safeName = \Illuminate\Support\Str::slug($validatedData['name'] ?: 'partner');
            $mouFilename = 'MOU_' . $safeName . '_' . date('Ymd') . '.pdf';
            $mouDest = public_path('documents/mou');
            if (!is_dir($mouDest)) {
                mkdir($mouDest, 0755, true);
            }
            $mouFile->move($mouDest, $mouFilename);
            $partnerData['mou_document'] = 'documents/mou/' . $mouFilename;
        }

        Partner::create($partnerData);

        return redirect()->route('dashboard.partners')->with('success', 'Partner created successfully.');
    }

    public function viewPartner($id)
    {
        $partner = Partner::findOrFail($id);
        return view('admin.dashboard.partners.view', compact('partner'));
    }

    public function editPartner($id)
    {
        $partner = Partner::findOrFail($id);
        return view('admin.dashboard.partners.edit', compact('partner'));
    }

    public function updatePartner(Request $request, $id)
    {
        $partner = Partner::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'partner_type' => 'nullable|string|in:Skills Development,JV,Sponsor,Other',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'website_url' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'mou_signed' => 'boolean',
            'mou_date' => 'nullable|date',
            'mou_document' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $partnerData = [
            'name' => $validatedData['name'],
            'partner_type' => $validatedData['partner_type'] ?? null,
            'website_url' => $validatedData['website_url'] ?? null,
            'description' => $validatedData['description'] ?? null,
            'display_order' => $validatedData['display_order'] ?? 0,
            'is_active' => $validatedData['is_active'] ?? true,
            'mou_signed' => $request->boolean('mou_signed'),
            'mou_date' => $validatedData['mou_date'] ?? null,
        ];

        // Handle logo upload - store directly in public/images/partners
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');

            $logo = \App\Helpers\ImageOptimizer::optimizeToPublic($file, 'images/partners', [
                'profile' => 'logo',
                'filename' => \Illuminate\Support\Str::slug($validatedData['name'] ?: $partner->name ?: 'partner'),
                'error_field' => 'logo',
            ]);

            // Delete the old logo once the new one is saved
            if ($partner->logo_path && $partner->logo_path !== 'images/partners/' . $logo->filename) {
                $oldPath = public_path($partner->logo_path);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $partnerData['logo_path'] = 'images/partners/' . $logo->filename;
        }

        // Handle MOU document upload
        if ($request->hasFile('mou_document')) {
            if ($partner->mou_document) {
                @unlink(public_path($partner->mou_document));
            }
            $mouFile = $request->file('mou_document');
            $safeName = \Illuminate\Support\Str::slug($validatedData['name'] ?: $partner->name ?: 'partner');
            $mouFilename = 'MOU_' . $safeName . '_' . date('Ymd') . '.pdf';
            $mouDest = public_path('documents/mou');
            if (!is_dir($mouDest)) {
                mkdir($mouDest, 0755, true);
            }
            $mouFile->move($mouDest, $mouFilename);
            $partnerData['mou_document'] = 'documents/mou/' . $mouFilename;
        }

        $partner->update($partnerData);

        return redirect()->route('dashboard.partners')->with('success', 'Partner updated successfully.');
    }

    public function deletePartner($id)
    {
        $partner = Partner::findOrFail($id);
        
        // Delete logo if exists
        if ($partner->logo_path) {
            Storage::disk('public')->delete($partner->logo_path);
        }
        
        $partner->delete();
        
        return redirect()->route('dashboard.partners')->with('success', 'Partner deleted successfully.');
    }

    public function deleteSelectedPartners(Request $request)
    {
        $selectedIds = json_decode($request->input('selected_ids'));
        
        foreach ($selectedIds as $id) {
            $partner = Partner::find($id);
            if ($partner) {
                // Delete logo if exists
                if ($partner->logo_path) {
                    Storage::disk('public')->delete($partner->logo_path);
                }
                $partner->delete();
            }
        }
        
        return redirect()->back()->with('success', 'Selected partners deleted successfully.');
    }

    // ==================== APPLICATION ACCEPTANCE/REJECTION ====================

    /**
     * Accept an application and send email to applicant
     */
    public function acceptApplication(Request $request, $id)
    {
        try {
            $request->validate([
                'admin_message' => 'required|string|max:1000',
            ]);

            $application = InternshipApplication::findOrFail($id);
            $user = auth()->user();

            // Update application
            $application->status = 'accepted';
            $application->admin_message = $request->admin_message;
            $application->responded_by = $user->id;
            $application->responded_at = now();
            $application->save();

            // Send acceptance email
            Mail::to($application->email)->send(new ApplicationAccepted($application, $request->admin_message));

            return redirect()->back()->with('success', 'Application accepted successfully and email has been sent to the applicant.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error accepting application: ' . $e->getMessage());
        }
    }

    /**
     * Reject an application and send email to applicant
     */
    public function rejectApplication(Request $request, $id)
    {
        try {
            $request->validate([
                'admin_message' => 'required|string|max:1000',
            ]);

            $application = InternshipApplication::findOrFail($id);
            $user = auth()->user();

            // Update application
            $application->status = 'rejected';
            $application->admin_message = $request->admin_message;
            $application->responded_by = $user->id;
            $application->responded_at = now();
            $application->save();

            // Send rejection email
            Mail::to($application->email)->send(new ApplicationRejected($application, $request->admin_message));

            return redirect()->back()->with('success', 'Application rejected and email has been sent to the applicant.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error rejecting application: ' . $e->getMessage());
        }
    }
}
