@php
    use App\Models\EmployeeContract;

    $latest = $contracts->first();
    $types = config('contracts.types');
    $hoursWindow = (int) config('contracts.response_window_hours', 72);
    $contractSendTo = config('contracts.test_recipient') ?: ($employee->personal_email ?: $employee->email);
    $titleOptions = $jobTitles ?? \App\Models\JobTitle::active()->orderBy('name')->get();
    $manager = $employee->manager;
    $shared = \App\Models\ContractDefault::current();
    $defaults = [
        'job_title_id' => $employee->job_title_id,
        'contract_type' => $latest->contract_type ?? 'fixed_term',
        'effective_date' => now()->addMonthNoOverflow()->startOfMonth()->toDateString(),
        'end_date' => now()->addMonthNoOverflow()->startOfMonth()->addMonths(9)->subDay()->toDateString(),
        'probation_months' => $latest->probation_months ?? $shared->probation_months,
        'monthly_salary' => $latest->monthly_salary ?? '',
        'hours_per_week' => $latest->hours_per_week ?? $shared->hours_per_week,
        'work_hours' => $latest->work_hours ?? $shared->work_hours,
        'work_location' => $latest->work_location ?? $shared->work_location,
        'reports_to' => $latest->reports_to ?? ($manager ? 'the '.($manager->job_title ?: 'line manager').' ('.$manager->full_name.')' : 'the CEO'),
        'annual_leave_days' => $latest->annual_leave_days ?? $shared->annual_leave_days,
        'fixed_term_reason' => $latest->fixed_term_reason ?? '',
        'registered_learnership' => (bool) ($latest->registered_learnership ?? false),
        'pay_basis' => $latest->pay_basis ?? 'monthly',
        'custom_clauses' => [],
    ];
    $input = 'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-100 focus:ring-kb-100 sm:text-sm';
    $label = 'block text-sm font-medium text-gray-700';
    $noPersonal = ! filter_var($employee->personal_email, FILTER_VALIDATE_EMAIL);
    $canEdit = (bool) ($canEditContracts ?? false);
    $live = $contracts->reject(fn ($c) => $c->isArchived())->values();
    $archived = $contracts->filter(fn ($c) => $c->isArchived())->values();
    // The contract on file now: the signed one, else the one in progress. Archived records are kept, but they are not current.
    $current = $live->first(fn ($c) => $c->isFullySigned())
        ?? $live->first(fn ($c) => in_array($c->status, ['sent', 'draft'], true))
        ?? $live->first();
    $fmt = fn ($d) => $d ? $d->timezone(config('app.timezone'))->format('j M Y, H:i') : null;
    $viewer = auth()->user();
    $isOwnFile = $viewer && $viewer->employee && (int) $viewer->employee->id === (int) $employee->id;
    $awaitingOwnSignature = $isOwnFile && $current && $current->isAwaitingResponse();
    $needsId = filled($employee->identityNumber());
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Employment contract</h2>
            <p class="text-sm text-gray-600 max-w-2xl">
                @if($canEdit)
                    Every contract combines the common clauses, the role schedule for the job title, and any custom clauses you add below.
                    Once you approve it, the staff member has {{ $hoursWindow }} hours to accept. If they don't respond in time, they're recorded as not interested.
                @elseif($awaitingOwnSignature)
                    Scan the code with your phone and sign on the screen that opens. The drawing shows here as you go, then type your name and accept.
                @else
                    Employment contracts are issued by the superadmin.
                @endif
            </p>
        </div>
        @if($canEdit)
            <a href="{{ route('dashboard.settings', ['tab' => 'clauses']) }}" class="px-3 py-2 text-sm border border-gray-300 rounded-md bg-white hover:bg-gray-50">Clause library</a>
        @endif
    </div>

    {{-- Current contract summary --}}
    @if($current)
        @php $signed = $current->isFullySigned(); @endphp
        <div class="bg-white rounded-lg shadow p-6 border-l-4 {{ $signed ? 'border-green-500' : 'border-amber-400' }}">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Current contract</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $current->reference }} · {{ $current->job_title_name }}</p>
                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-xs font-semibold {{ $current->statusClasses() }}">{{ $current->statusLabel() }}</span>
                </div>
                @if($signed)
                    <a href="{{ route('dashboard.contracts.pdf', $current) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-medium text-white bg-green-700 hover:bg-green-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"/></svg>
                        Download signed PDF
                    </a>
                @else
                    <span class="text-sm text-gray-500 max-w-xs">The PDF can be downloaded once the Company has approved it and the employee has signed.</span>
                @endif
            </div>
            <dl class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div class="rounded-md bg-gray-50 p-3">
                    <dt class="text-xs uppercase tracking-wide text-gray-500">Created date</dt>
                    <dd class="mt-1 font-medium text-gray-900">{{ $fmt($current->created_at) }}</dd>
                </div>
                <div class="rounded-md p-3 {{ $current->approved_at ? 'bg-gray-50' : 'bg-amber-50' }}">
                    <dt class="text-xs uppercase tracking-wide text-gray-500">Approved date</dt>
                    <dd class="mt-1 font-medium {{ $current->approved_at ? 'text-gray-900' : 'text-amber-700' }}">{{ $fmt($current->approved_at) ?? 'Not approved yet' }}</dd>
                    @if($current->approved_by_name)<dd class="text-xs text-gray-500">by {{ $current->approved_by_name }}</dd>@endif
                </div>
                <div class="rounded-md p-3 {{ $signed ? 'bg-gray-50' : 'bg-amber-50' }}">
                    <dt class="text-xs uppercase tracking-wide text-gray-500">Signed date</dt>
                    <dd class="mt-1 font-medium {{ $signed ? 'text-gray-900' : 'text-amber-700' }}">
                        {{ $signed ? $fmt($current->responded_at) : ($current->status === 'sent' ? 'Waiting for the employee' : 'Not signed') }}
                    </dd>
                    @if($signed)<dd class="text-xs text-gray-500">by {{ $current->signed_name }}</dd>@endif
                </div>
            </dl>
        </div>
    @endif

    @if($awaitingOwnSignature)
        <section class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900">Sign this contract</h3>
            <p class="text-sm text-gray-600 mt-1">On a computer, scan the code or send the link. On a phone, tap Sign. Save the drawing, then accept below. We store the drawing with the date, time, and your IP address.@if(config('contracts.sign_origin')) The link works from another network and opens only the signature pad.@elseif(in_array(request()->getHost(), ['127.0.0.1', 'localhost', '::1'], true)) The phone has to be on the same Wi-Fi while this is running on localhost.@endif</p>
            <form method="POST" action="{{ route('dashboard.my-contract.accept') }}" class="mt-4 space-y-4">
                @csrf
                <div id="kit-sign" data-mode="review"
                     data-csrf="{{ csrf_token() }}"
                     data-session-url="{{ route('dashboard.my-contract.sign-session') }}"
                     data-save-url="{{ route('dashboard.my-contract.signature') }}"
                     data-sign-base="{{ url('/contract/sign') }}">
                    <input type="hidden" name="sign_token" id="sign_token" value="{{ old('sign_token') }}">
                    @error('sign_token')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                    <p id="sign-note" class="text-sm text-gray-600"></p>

                    <div id="sign-direct" hidden class="space-y-3">
                        <button type="button" id="open-pad" class="w-full sm:w-auto px-5 py-3 rounded-md border border-kb-100 text-kb-100 font-semibold">Sign</button>
                        <img id="sign-thumb" alt="Your signature" hidden class="max-h-24 border border-gray-200 rounded-md bg-white">
                        <button type="button" id="sign-again" hidden class="text-sm text-kb-100 underline">Sign again</button>
                    </div>

                    <div id="sign-remote" hidden class="space-y-3">
                        <div class="flex flex-col sm:flex-row gap-4 items-start">
                            <div class="space-y-2">
                                <div id="sign-qr" class="bg-white p-2 border border-gray-200 rounded-md"></div>
                                <div id="sign-link-row" hidden class="space-y-1">
                                    <label for="sign-link" class="text-xs text-gray-500">Send this if the phone is not on this Wi-Fi</label>
                                    <input id="sign-link" readonly class="block w-full rounded-md border border-gray-300 px-2 py-1 text-xs">
                                    <button type="button" id="sign-copy" class="text-sm text-kb-100 underline">Copy link</button>
                                </div>
                            </div>
                            <div class="space-y-2 flex-1 w-full">
                                <canvas id="sign-preview" class="bg-white border border-gray-200 rounded-md" style="aspect-ratio: 3 / 2; width: 100%; height: auto;"></canvas>
                                <img id="sign-preview-img" alt="Signature preview" hidden class="w-full h-auto border border-gray-200 rounded-md bg-white">
                                <button type="button" id="sign-refresh" class="text-sm text-kb-100 underline">New code</button>
                            </div>
                        </div>
                    </div>
                    <noscript><p class="text-sm text-red-600">Turn on JavaScript to sign.</p></noscript>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700" for="signed_name">Full name</label>
                    <input id="signed_name" name="signed_name" value="{{ $employee->full_name }}" required readonly
                           class="mt-1 block w-full rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-gray-700">
                    <p class="mt-1 text-xs text-gray-500">Taken from your staff record. This is the name on the contract.</p>
                    @error('signed_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                @if($needsId)
                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="id_last4">Last 4 digits of your ID number</label>
                        <input id="id_last4" name="id_last4" inputmode="numeric" pattern="\d{4}" maxlength="4" required value="{{ old('id_last4') }}"
                               class="mt-1 block w-32 rounded-md border border-gray-300 px-3 py-2 tracking-widest">
                        @error('id_last4')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                @endif
                <label class="flex items-start gap-2 text-sm text-gray-800">
                    <input type="checkbox" name="agree" value="1" class="mt-1" @checked(old('agree'))>
                    <span>I have read the whole contract, including its Schedules, and I accept it. I had the chance to ask questions and get advice before accepting.</span>
                </label>
                @error('agree')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                <button class="w-full sm:w-auto px-6 py-3 rounded-md bg-kb-100 text-white font-semibold hover:bg-kb-200">Accept contract</button>
            </form>
        </section>

        <style>#sign-overlay[hidden],#sign-remote[hidden],#sign-direct[hidden]{display:none !important}#sign-overlay:not([hidden]){display:flex}</style>
        <div id="sign-overlay" hidden class="fixed inset-0 z-50 bg-white flex-col">
            <header class="px-4 py-3 border-b border-gray-200">
                <p class="text-xs uppercase tracking-wide text-gray-500">{{ $company['name'] }}</p>
                <h2 class="text-lg font-semibold">Sign</h2>
            </header>
            <div class="p-4">
                <canvas id="pad-canvas" class="border border-gray-300 rounded-md bg-white" style="touch-action:none; display:block;"></canvas>
            </div>
            <p id="pad-error" class="px-4 text-sm text-red-600"></p>
            <footer class="p-4 flex gap-2">
                <button type="button" id="pad-clear" class="px-4 py-3 rounded-md border border-gray-300">Clear</button>
                <button type="button" id="pad-cancel" class="px-4 py-3 rounded-md border border-gray-300">Cancel</button>
                <button type="button" id="pad-save" class="flex-1 px-4 py-3 rounded-md bg-kb-100 text-white font-semibold disabled:opacity-40" disabled>Save</button>
            </footer>
        </div>
        @push('scripts')
            <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
            <script src="{{ asset('js/contract-sign.js') }}?v={{ filemtime(public_path('js/contract-sign.js')) }}"></script>
        @endpush
    @endif

    @if($noPersonal)
        <div class="rounded-md bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800">
            No private email on file. Contract emails will go to the work address ({{ $employee->email }}).
            <a href="{{ route('dashboard.staff.view', ['id' => $employee->id, 'tab' => 'details']) }}" class="underline font-medium">Add a personal email</a>.
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc ml-5">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- New contract --}}
    @if($canEdit)
    <div x-data="{ open: {{ $live->isEmpty() || $errors->any() || session('open_new_contract') ? 'true' : 'false' }} }" class="bg-white rounded-lg shadow">
        <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-6 py-4 text-left">
            <span class="font-semibold text-gray-900">Generate a new contract</span>
            <span class="text-sm text-kb-100" x-text="open ? 'Hide' : 'Show'"></span>
        </button>
        <div x-show="open" x-cloak class="px-6 pb-6 border-t border-gray-100">
            @include('admin.dashboard.staff._contract_form', [
                'action' => route('dashboard.staff.contracts.store', $employee->id),
                'method' => 'POST',
                'values' => $defaults,
                'submitLabel' => 'Create draft',
                'formId' => 'new',
            ])
        </div>
    </div>
    @endif

    {{-- Contracts on file --}}
    @forelse($live as $contract)
        <div class="bg-white rounded-lg shadow" x-data="{ edit: false, trail: {{ $contract->status === 'sent' ? 'true' : 'false' }} }">
            <div class="px-6 py-4 flex flex-wrap items-start justify-between gap-3 border-b border-gray-100">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="font-semibold text-gray-900">{{ $contract->reference }}</h3>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $contract->statusClasses() }}">{{ $contract->statusLabel() }}</span>
                    </div>
                    @php
                        $payLine = \App\Support\LabourLaw::statutoryBreakdown($contract->monthly_salary ? (float) $contract->monthly_salary : null);
                        $payUnit = ($contract->pay_basis ?? 'monthly') === 'per_program' ? 'per program' : 'a month';
                    @endphp
                    <p class="mt-1 text-sm text-gray-600">
                        {{ $contract->job_title_name }} · {{ $contract->typeLabel() }} ·
                        {{ $contract->effective_date->format('j M Y') }}{{ $contract->end_date ? ' – '.$contract->end_date->format('j M Y') : ' onwards' }} ·
                        @if($payLine)
                            R{{ number_format($payLine['gross'], 2) }} {{ $payUnit }} · PAYE R{{ number_format($payLine['paye'], 2) }} · UIF R{{ number_format($payLine['uif_employee'], 2) }} · net R{{ number_format($payLine['net'], 2) }}
                        @else
                            Salary not set
                        @endif
                        · {{ rtrim(rtrim((string) $contract->hours_per_week, '0'), '.') }} h/week
                    </p>
                    @if(!empty($contract->custom_clauses))
                        <p class="mt-1 text-xs text-gray-500">{{ count($contract->custom_clauses) }} custom clause(s): {{ collect($contract->custom_clauses)->pluck('title')->implode(', ') }}</p>
                    @endif
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('dashboard.contracts.preview', $contract) }}" target="_blank" class="px-3 py-1.5 text-sm border border-gray-300 rounded-md hover:bg-gray-50">Preview</a>
                    @if($contract->isFullySigned())
                        <a href="{{ route('dashboard.contracts.pdf', $contract) }}" class="px-3 py-1.5 text-sm border border-green-300 text-green-800 rounded-md hover:bg-green-50">Signed PDF</a>
                    @endif
                    @if($canEdit && $contract->isDraft())
                        <button type="button" @click="edit = !edit" class="px-3 py-1.5 text-sm border border-gray-300 rounded-md hover:bg-gray-50" x-text="edit ? 'Close editor' : 'Edit'"></button>
                        @if($missing = $contract->missingForApproval())
                            <span class="px-3 py-1.5 text-sm rounded-md bg-amber-50 text-amber-800 border border-amber-200">Add {{ implode(' and ', $missing) }} to approve</span>
                        @else
                        <form method="POST" action="{{ route('dashboard.contracts.send', $contract) }}"
                              onsubmit="return confirm('Approve {{ $contract->reference }} on behalf of the Company and email it to {{ $contractSendTo }}? The text is locked from this point and the {{ $hoursWindow }}-hour response window starts.');">
                            @csrf
                            <button class="px-3 py-1.5 text-sm rounded-md text-white bg-kb-100 hover:bg-kb-200">Approve &amp; send</button>
                        </form>
                        @endif
                    @endif
                    @if(! $canEdit)
                    @elseif(in_array($contract->status, ['draft', 'sent'], true))
                        <form method="POST" action="{{ route('dashboard.contracts.cancel', $contract) }}" onsubmit="return confirm('Cancel {{ $contract->reference }}? The link in the email stops working.');">
                            @csrf
                            <button class="px-3 py-1.5 text-sm border border-red-200 text-red-700 rounded-md hover:bg-red-50">Cancel</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('dashboard.contracts.duplicate', $contract) }}">
                            @csrf
                            <button class="px-3 py-1.5 text-sm border border-gray-300 rounded-md hover:bg-gray-50">New version</button>
                        </form>
                        <form method="POST" action="{{ route('dashboard.contracts.archive', $contract) }}" class="flex flex-wrap items-center gap-2" onsubmit="return confirm('Archive {{ $contract->reference }}? The record stays for 5 years, then it is removed. You can issue a new contract after this.');">
                            @csrf
                            <input type="text" name="reason" required maxlength="500" placeholder="Reason" class="rounded-md border-gray-300 text-sm w-40" aria-label="Reason for archiving {{ $contract->reference }}">
                            <button class="px-3 py-1.5 text-sm border border-red-200 text-red-700 rounded-md hover:bg-red-50">Archive</button>
                        </form>
                    @endif
                </div>
            </div>

            @if($canEdit && $contract->isDraft())
                @include('admin.dashboard.staff._contract_law', ['profile' => $contract->lawProfile()])
            @endif

            <div class="px-6 py-4 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Company approval</p>
                    @if($contract->approved_at)
                        <p class="text-gray-900">{{ $contract->approved_by_name }}</p>
                        <p class="text-gray-500">{{ $contract->approved_at->format('j M Y H:i') }}</p>
                    @else
                        <p class="text-gray-500">Not approved yet</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Sent / response window</p>
                    @if($contract->sent_at)
                        <p class="text-gray-900">{{ $contract->sent_to ?: '—' }}</p>
                        <p class="text-gray-500">Sent {{ $contract->sent_at->format('j M Y H:i') }}</p>
                        @if($contract->status === 'sent')
                            <p class="{{ $contract->expires_at->diffInHours(now()) < 24 ? 'text-red-600' : 'text-amber-700' }} font-medium">
                                Closes {{ $contract->expires_at->format('j M Y H:i') }} ({{ $contract->expires_at->diffForHumans(['parts' => 2]) }})
                            </p>
                            <p class="text-gray-500">{{ $contract->viewed_at ? 'Opened '.$contract->viewed_at->format('j M H:i') : 'Not opened yet' }}</p>
                        @endif
                    @else
                        <p class="text-gray-500">Not sent</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Employee response</p>
                    @if($contract->status === 'accepted')
                        <p class="text-green-700 font-medium">Accepted as "{{ $contract->signed_name }}"</p>
                        <p class="text-gray-500">{{ $contract->responded_at->format('j M Y H:i') }} · IP {{ $contract->signed_ip }}</p>
                        @if($contract->signature_path)
                            <p class="text-gray-500">Handwritten signature stored with the contract.</p>
                        @endif
                    @elseif($contract->status === 'declined')
                        <p class="text-red-700 font-medium">Declined {{ $contract->responded_at?->format('j M Y H:i') }}</p>
                        @if($contract->decline_reason)<p class="text-gray-600">“{{ $contract->decline_reason }}”</p>@endif
                    @elseif($contract->status === 'not_interested')
                        <p class="text-red-700 font-medium">No reply within {{ $hoursWindow }} hours. Recorded as not interested.</p>
                    @else
                        <p class="text-gray-500">—</p>
                    @endif
                    @if($contract->content_hash)
                        <p class="mt-1 text-xs text-gray-400 break-all" title="SHA-256 of the issued text">Fingerprint {{ substr($contract->content_hash, 0, 16) }}…</p>
                    @endif
                </div>
            </div>

            @if($canEdit && $contract->isDraft())
                <div x-show="edit" x-cloak class="px-6 pb-6 border-t border-gray-100">
                    @include('admin.dashboard.staff._contract_form', [
                        'action' => route('dashboard.contracts.update', $contract),
                        'method' => 'PUT',
                        'values' => $contract->only(['job_title_id', 'contract_type', 'probation_months', 'monthly_salary', 'hours_per_week', 'work_hours', 'work_location', 'reports_to', 'annual_leave_days', 'fixed_term_reason', 'registered_learnership', 'pay_basis']) + [
                            'effective_date' => $contract->effective_date?->toDateString(),
                            'end_date' => $contract->end_date?->toDateString(),
                            'custom_clauses' => $contract->custom_clauses ?? [],
                        ],
                        'submitLabel' => 'Save draft',
                        'formId' => 'c'.$contract->id,
                    ])
                </div>
            @endif

            <div class="px-6 pb-4">
                <button type="button" @click="trail = !trail" class="text-sm text-kb-100 hover:underline">
                    <span x-text="trail ? 'Hide audit trail' : 'Show audit trail'"></span> ({{ $contract->auditLogs->count() }})
                </button>
                <div x-show="trail" x-cloak class="mt-3 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-xs uppercase text-gray-500 border-b">
                                <th class="py-2 pr-4">When</th><th class="py-2 pr-4">Event</th><th class="py-2 pr-4">By</th><th class="py-2 pr-4">Details</th><th class="py-2">IP</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($contract->auditLogs as $log)
                                <tr>
                                    <td class="py-2 pr-4 whitespace-nowrap text-gray-600">{{ $log->created_at->format('j M Y H:i:s') }}</td>
                                    <td class="py-2 pr-4 whitespace-nowrap"><span class="px-2 py-0.5 rounded bg-gray-100 text-gray-700 text-xs">{{ str_replace('_', ' ', $log->event) }}</span></td>
                                    <td class="py-2 pr-4 whitespace-nowrap">{{ $log->actor_name }}</td>
                                    <td class="py-2 pr-4 text-gray-700">{{ $log->description }}</td>
                                    <td class="py-2 text-gray-500 whitespace-nowrap">{{ $log->ip ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <p class="text-sm text-gray-500">No current contract for {{ $employee->first_name }}.@if($canEdit) Use "Generate a new contract" above.@endif</p>
    @endforelse

    @if($archived->isNotEmpty())
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold text-gray-900">Archived contracts</h3>
            <p class="mt-1 text-sm text-gray-600">These stay on file for 5 years from the archive date, then the record and signature are removed.</p>
            <ul class="mt-4 divide-y divide-gray-100">
                @foreach($archived as $contract)
                    <li class="py-3 flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-medium text-gray-900">{{ $contract->reference }}</span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $contract->statusClasses() }}">{{ $contract->statusLabel() }}</span>
                            </div>
                            <p class="mt-1 text-sm text-gray-600">{{ $contract->job_title_name }} · archived {{ $contract->archived_at->timezone(config('app.timezone'))->format('j M Y') }} · kept until {{ $contract->archiveUntil()->timezone(config('app.timezone'))->format('j M Y') }}</p>
                            @if($contract->archive_reason)
                                <p class="mt-1 text-sm text-gray-500">{{ $contract->archive_reason }}</p>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('dashboard.contracts.preview', $contract) }}" target="_blank" class="px-3 py-1.5 text-sm border border-gray-300 rounded-md hover:bg-gray-50">Preview</a>
                            @if($contract->isFullySigned())
                                <a href="{{ route('dashboard.contracts.pdf', $contract) }}" class="px-3 py-1.5 text-sm border border-green-300 text-green-800 rounded-md hover:bg-green-50">Signed PDF</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
