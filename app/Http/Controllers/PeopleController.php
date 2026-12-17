<?php

namespace App\Http\Controllers;

use App\Mail\ApplicationAccepted;
use App\Mail\ApplicationRejected;
use App\Mail\RegistrationConfirmation;
use App\Models\InternshipApplication;
use App\Models\Person;
use App\Services\Lmis\LmisLearnerSyncService;
use App\Services\Lmis\LmisProgrammeCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PeopleController extends Controller
{
    public function __construct(private LmisProgrammeCatalog $catalog)
    {
    }

    public function index(Request $request)
    {
        $query = Person::query()->with('user')->orderByDesc('created_at');

        if ($request->filled('type') && in_array($request->type, ['enquiry', 'application'], true)) {
            $query->where('record_type', $request->type);
        }

        $people = $query->paginate(15)->withQueryString();

        return view('admin.dashboard.people.index', compact('people'));
    }

    public function exportJson(Request $request)
    {
        $query = Person::query()->orderByDesc('created_at');

        if ($request->filled('type') && in_array($request->type, ['enquiry', 'application'], true)) {
            $query->where('record_type', $request->type);
        }

        $payload = $query->get()->map(fn (Person $person) => [
            'id' => $person->id,
            'record_type' => $person->record_type,
            'record_type_label' => $person->record_type_label,
            'app_id' => $person->app_id,
            'legacy_application_id' => $person->legacy_application_id,
            'user_id' => $person->user_id,
            'name' => $person->name,
            'surname' => $person->surname,
            'full_name' => $person->full_name,
            'id_number' => $person->id_number,
            'email' => $person->email,
            'cellphone' => $person->cellphone,
            'age' => $person->age,
            'address' => $person->address,
            'country' => $person->country,
            'province' => $person->province,
            'location_type' => $person->location_type,
            'location_name' => $person->location_name,
            'lmis_programme_id' => $person->lmis_programme_id,
            'programme' => $person->program->name ?? null,
            'source' => $person->source,
            'high_school' => $person->high_school,
            'year_of_completion' => $person->year_of_completion,
            'qualification' => $person->qualification,
            'year_obtained' => $person->year_obtained,
            'institution' => $person->institution,
            'app_type' => $person->app_type,
            'field' => $person->field,
            'program_partner' => $person->program_partner,
            'status' => $person->status,
            'cv_path' => $person->cv_path,
            'id_copy_path' => $person->id_copy_path,
            'qualification_copy_path' => $person->qualification_copy_path,
            'proof_of_payment_path' => $person->proof_of_payment_path,
            'custom_fields' => $person->custom_fields,
            'admin_message' => $person->admin_message,
            'responded_at' => optional($person->responded_at)?->toDateTimeString(),
            'responded_by' => $person->responded_by,
            'created_at' => optional($person->created_at)?->toDateTimeString(),
            'updated_at' => optional($person->updated_at)?->toDateTimeString(),
        ])->values();

        $filename = 'people-'.now()->format('Y-m-d-His').'.json';

        return response()->streamDownload(
            function () use ($payload) {
                echo json_encode([
                    'exported_at' => now()->toIso8601String(),
                    'count' => $payload->count(),
                    'people' => $payload,
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            },
            $filename,
            ['Content-Type' => 'application/json']
        );
    }

    public function create()
    {
        $programs = $this->enquiryPrograms();

        return view('admin.dashboard.people.create', compact('programs'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePerson($request, null, false);
        $validated['source'] = 'admin';
        $validated['record_type'] = Person::TYPE_ENQUIRY;

        $person = Person::create($validated);
        $this->backupToJson($person);

        return redirect()->route('dashboard.people')->with('success', 'Person registered successfully.');
    }

    public function show(Person $person)
    {
        $person->load(['user', 'responder']);

        return view('admin.dashboard.people.show', compact('person'));
    }

    public function edit(Person $person)
    {
        if ($person->isApplication()) {
            return redirect()->route('dashboard.people.view', $person)
                ->with('error', 'Full applications are managed from the profile view. Use accept/reject actions on the detail page.');
        }

        $programs = $this->enquiryPrograms();

        return view('admin.dashboard.people.edit', compact('person', 'programs'));
    }

    public function update(Request $request, Person $person)
    {
        if ($person->isApplication()) {
            return redirect()->route('dashboard.people.view', $person)
                ->with('error', 'Application records cannot be edited from this form.');
        }

        $person->update($this->validatePerson($request, $person));

        return redirect()->route('dashboard.people.view', $person)->with('success', 'Person updated successfully.');
    }

    public function destroy(Person $person)
    {
        $person->delete();

        return redirect()->route('dashboard.people')->with('success', 'Record deleted successfully.');
    }

    public function accept(Request $request, Person $person, LmisLearnerSyncService $learnerSync)
    {
        abort_unless($person->isApplication(), 404);

        $request->validate([
            'admin_message' => 'required|string|max:1000',
        ]);

        $person->status = 'accepted';
        $person->admin_message = $request->admin_message;
        $person->responded_by = auth()->id();
        $person->responded_at = now();
        $person->save();

        $application = InternshipApplication::findOrFail($person->id);
        Mail::to($person->email)->send(new ApplicationAccepted($application, $request->admin_message));

        $transfer = $learnerSync->queueAndFlush($person);
        $message = 'Application accepted and email sent to the applicant.';
        $message .= match ($transfer['result']) {
            LmisLearnerSyncService::RESULT_SYNCED => ' Learner created in LMIS'
                .($transfer['learner_id'] ? ' ('.$transfer['learner_id'].').' : '.'),
            LmisLearnerSyncService::RESULT_FAILED => ' LMIS transfer failed; queued for retry'
                .(filled($transfer['outbox']->last_error ?? null)
                    ? ' ('.$transfer['outbox']->last_error.').'
                    : '.'),
            default => ' Learner queued for LMIS transfer (will retry automatically).',
        };

        return redirect()->back()->with('success', $message);
    }

    public function reject(Request $request, Person $person)
    {
        abort_unless($person->isApplication(), 404);

        $request->validate([
            'admin_message' => 'required|string|max:1000',
        ]);

        $person->status = 'rejected';
        $person->admin_message = $request->admin_message;
        $person->responded_by = auth()->id();
        $person->responded_at = now();
        $person->save();

        $application = InternshipApplication::findOrFail($person->id);
        Mail::to($person->email)->send(new ApplicationRejected($application, $request->admin_message));

        return redirect()->back()->with('success', 'Application rejected and email sent to the applicant.');
    }

    public function downloadDocument(Person $person, string $type)
    {
        abort_unless($person->isApplication(), 404);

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

    public function publicIndex()
    {
        $enquiryPrograms = $this->catalog->collectingEnquiries();
        $runningPrograms = $this->catalog->activelyRunning();
        $programs = $enquiryPrograms;

        return view('programs', compact('enquiryPrograms', 'runningPrograms', 'programs'));
    }

    public function publicStore(Request $request)
    {
        $validated = $this->validatePerson($request, null, true);
        $validated['source'] = 'public';
        $validated['record_type'] = Person::TYPE_ENQUIRY;

        $person = Person::create($validated);

        Log::channel('single')->info('REGISTRATION', [
            'id'         => $person->id,
            'name'       => $person->full_name,
            'id_number'  => $person->id_number,
            'email'      => $person->email,
            'cellphone'  => $person->cellphone,
            'programme'  => $person->program->name ?? 'N/A',
            'location'   => $person->location_name . ' (' . $person->location_type . '), ' . $person->province,
            'registered' => now()->toDateTimeString(),
        ]);

        $this->backupToJson($person);

        Mail::to($person->email)->send(new RegistrationConfirmation($person));

        return back()->with('success', 'Thank you! Your registration has been submitted successfully. Our team will be in touch.');
    }

    public static function resolveApplication(int|string $id): Person
    {
        $person = Person::applications()->find($id);

        if ($person) {
            return $person;
        }

        return Person::applications()
            ->where('legacy_application_id', $id)
            ->firstOrFail();
    }

    private function backupToJson(Person $person): void
    {
        $path = 'backups/applicants.json';

        $existing = Storage::exists($path)
            ? json_decode(Storage::get($path), true) ?? []
            : [];

        $existing[$person->id_number] = [
            'id'           => $person->id,
            'name'         => $person->name,
            'surname'      => $person->surname,
            'id_number'    => $person->id_number,
            'email'        => $person->email,
            'cellphone'    => $person->cellphone,
            'country'      => $person->country,
            'province'     => $person->province,
            'location_type'=> $person->location_type,
            'location_name'=> $person->location_name,
            'programme'    => $person->program->name ?? 'N/A',
            'source'       => $person->source,
            'registered_at'=> $person->created_at->toDateTimeString(),
            'backed_up_at' => now()->toDateTimeString(),
        ];

        Storage::put($path, json_encode(array_values($existing), JSON_PRETTY_PRINT));
    }

    private function enquiryPrograms()
    {
        return $this->catalog->active()->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values();
    }

    private function validatePerson(Request $request, ?Person $person = null, bool $public = false): array
    {
        $this->normalizeProgrammeId($request);

        $uniqueIdRule = Rule::unique('people', 'id_number');
        if ($person) {
            $uniqueIdRule->ignore($person->id);
        }

        $rules = [
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'id_number' => ['required', 'string', 'max:50', $uniqueIdRule],
            'email' => 'required|email|max:255',
            'cellphone' => 'required|string|max:50',
            'country' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'location_type' => 'required|in:town,township',
            'location_name' => 'required|string|max:255',
            'lmis_programme_id' => [
                'required',
                'string',
                'max:64',
                function (string $attribute, mixed $value, \Closure $fail) use ($public) {
                    if (! $this->catalog->existsActive((string) $value, $public)) {
                        $fail('The selected programme is not available.');
                    }
                },
            ],
        ];

        return $request->validate($rules);
    }

    private function normalizeProgrammeId(Request $request): void
    {
        if ($request->filled('lmis_programme_id')) {
            return;
        }

        $legacy = $request->input('internship_program_id') ?? $request->input('selected_program_id');
        if ($legacy) {
            $request->merge(['lmis_programme_id' => $legacy]);
        }
    }
}
