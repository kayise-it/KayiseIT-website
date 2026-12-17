@extends('admin.dashboard.layout')

@section('page-title', 'Staff Dashboard')

@section('content')
    <div class="ki-page">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <div class="ki-toolbar ki-panel">
            <div class="ki-toolbar-start">
                <div class="min-w-0">
                    <h1 class="text-2xl font-bold text-gray-900">Staff Dashboard</h1>
                    <p class="text-sm text-gray-600">
                        @if(!empty($isAdmin))
                            Manage your team members and reporting structure
                        @else
                            Team organogram
                        @endif
                    </p>

                </div>
            </div>
            <div class="ki-toolbar-end">
                <div class="inline-flex items-center gap-2 p-1 rounded-lg bg-slate-100" role="tablist" aria-label="Staff views">
                    @if(!empty($isAdmin))
                    <button type="button" id="staffTabList" class="staff-tab-btn is-active" role="tab" aria-selected="true" data-staff-tab="list">
                        List
                    </button>
                    @endif
                    <button type="button" id="staffTabOrganogram" class="staff-tab-btn {{ empty($isAdmin) ? 'is-active' : '' }}" role="tab" aria-selected="{{ empty($isAdmin) ? 'true' : 'false' }}" data-staff-tab="organogram">
                        Organogram
                    </button>
                </div>
                @if(!empty($isAdmin))
                <x-icon-button id="staffInviteBtn" label="Email registration link" onclick="openInviteModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </x-icon-button>
                @if(!empty($canEditContracts) && $contractDefaults)
                <x-staff-contract-defaults :defaults="$contractDefaults" :draft-count="$contractDraftCount" />
                @endif
                <x-icon-button id="staffCreateBtn" label="Add new staff" onclick="openCreateModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </x-icon-button>
                @endif
            </div>
        </div>

        @if(!empty($isAdmin))
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="ki-panel">
                <div class="ki-cluster">
                    <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-500">Total Staff</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $employees->total() }}</p>
                    </div>
                </div>
            </div>
            <div class="ki-panel">
                <div class="ki-cluster">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-500">Active</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $employees->total() }}</p>
                    </div>
                </div>
            </div>
            <div class="ki-panel">
                <div class="ki-cluster">
                    <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-500">Provinces</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $employees->pluck('province')->unique()->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="ki-panel">
                <div class="ki-cluster">
                    <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-500">Verified</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $employees->where('id_verifi_doc', true)->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="staffPanelList" class="ki-panel !p-0 overflow-hidden" role="tabpanel">
            @if(($pendingEmployees ?? collect())->isNotEmpty())
            <div class="px-6 py-4 border-b border-amber-200 bg-amber-50">
                <h2 class="text-lg font-semibold text-gray-900">Waiting for your approval</h2>
                <p class="mt-1 text-sm text-gray-600">These people were added by an admin. They stay off the staff list and the organogram until you approve them.</p>
                <ul class="mt-3 divide-y divide-amber-200">
                    @foreach($pendingEmployees as $pending)
                    <li class="py-3 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $pending->full_name }}</p>
                            <p class="text-xs text-gray-600">{{ $pending->job_title ?: 'No title' }} · {{ $pending->email }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('dashboard.staff.view', $pending->id) }}" class="text-sm text-kb-100 hover:text-kb-200">View</a>
                            <form method="POST" action="{{ route('dashboard.staff.approve', $pending->id) }}">
                                @csrf
                                <button class="px-3 py-1.5 text-sm rounded-md text-white bg-kb-100 hover:bg-kb-200">Approve</button>
                            </form>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">All Staff Members</h2>
            </div>

            @if($employees->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 ki-table">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <input type="checkbox" id="select-all" class="rounded border-gray-300 text-kb-100 focus:ring-kb-100">
                            </th>
                            <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                            <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                            <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Province</th>
                            <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Number</th>
                            <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Account</th>
                            <th scope="col" class="text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($employees as $employee)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap">
                                <input type="checkbox" value="{{ $employee->id }}" class="staff-checkbox rounded border-gray-300 text-kb-100 focus:ring-kb-100">
                            </td>
                            <td class="whitespace-nowrap">
                                <div class="ki-cluster">
                                    @if($employee->photo_url)
                                        <img class="h-10 w-10 rounded-full object-cover" src="{{ $employee->photo_url }}" alt="{{ $employee->first_name }}">
                                    @else
                                        <div class="h-10 w-10 rounded-full bg-kb-50 flex items-center justify-center">
                                            <span class="text-kb-100 font-medium">{{ substr($employee->first_name, 0, 1) }}{{ substr($employee->last_name ?? '', 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-gray-900">{{ $employee->first_name }} {{ $employee->last_name ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $employee->job_title ?: '—' }}</div>
                            </td>
                            <td class="whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $employee->email ?? 'N/A' }}</div>
                                @if($employee->personal_email)
                                    <div class="text-xs text-gray-500">{{ $employee->personal_email }}</div>
                                @endif
                            </td>
                            <td class="whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $employee->phone ?? 'N/A' }}</div>
                            </td>
                            <td class="whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    {{ $employee->province ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $employee->ID_number ?? 'N/A' }}</div>
                            </td>
                            <td class="whitespace-nowrap">
                                @if($employee->account_claimed)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Claimed</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-amber-100 text-amber-800">Unclaimed</span>
                                    <button type="button" class="copy-claim-link ml-2 text-sm text-kb-100 underline" data-claim-url="{{ route('dashboard.staff.claim-link', $employee->id) }}">Copy link</button>
                                    <button type="button" class="email-claim-link ml-2 text-sm text-kb-100 underline" data-claim-email-url="{{ route('dashboard.staff.claim-email', $employee->id) }}">Email link</button>
                                @endif
                            </td>
                            <td class="whitespace-nowrap text-right text-sm font-medium">
                                <div class="ki-table-actions">
                                    <a href="{{ route('dashboard.staff.view', $employee->id) }}" class="text-kb-100 hover:text-kb-200">View</a>
                                    <span class="text-gray-300">|</span>
                                    <a href="{{ route('dashboard.staff.view', $employee->id) }}" class="text-kg-700 hover:text-kg-600">Edit</a>
                                    <span class="text-gray-300">|</span>
                                    <button type="button" data-staff-id="{{ $employee->id }}" class="delete-staff-btn text-red-600 hover:text-red-900">Delete</button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex flex-wrap items-center justify-between gap-3">
                <div class="ki-cluster">
                    <span id="staffSelectedCount" class="text-sm text-gray-500">0 selected</span>
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                        <span>Send to</span>
                        <select id="staffBulkDelivery" class="rounded-md border-gray-300 text-sm focus:border-kb-100 focus:ring-kb-100">
                            <option value="personal" selected>Personal email</option>
                            <option value="work">Kayise IT email</option>
                        </select>
                    </label>
                    <button type="button" data-staff-bulk="activate" class="staff-bulk-action inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-kb-100 hover:bg-kb-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-kb-100 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        Email activation
                    </button>
                    <button type="button" data-staff-bulk="reset" class="staff-bulk-action inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-kb-100 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        Password reset
                    </button>
                    <button type="button" data-staff-bulk="delete" class="staff-bulk-action inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        Delete selected
                    </button>
                </div>
                <div class="ki-cluster">
                    <p class="text-sm text-gray-700">Showing <span class="font-medium">{{ $employees->firstItem() }}</span> to <span class="font-medium">{{ $employees->lastItem() }}</span> of <span class="font-medium">{{ $employees->total() }}</span> staff</p>
                    <div>
                        {{ $employees->links() }}
                    </div>
                </div>
            </div>
            @else
            <div class="px-6 py-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No staff members</h3>
                <p class="mt-1 text-sm text-gray-500">Get started by adding a new team member.</p>
                <div class="mt-6">
                    <button type="button" onclick="openCreateModal()" class="inline-flex items-center gap-2 px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-kb-100 hover:bg-kb-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-kb-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add New Staff
                    </button>
                </div>
            </div>
            @endif
        </div>
        @endif

        <div id="staffPanelOrganogram" class="ki-panel {{ !empty($isAdmin) ? 'hidden' : '' }}" role="tabpanel" @if(!empty($isAdmin)) hidden @endif>
            <x-organogram-canvas
                instance-id="staff"
                :employees="$organogramEmployees ?? []"
                :editable="!empty($isAdmin)"
                :save-url="route('dashboard.staff.organogram')"
                :auto-init="false"
                :show-toolbar="true"
                title="Organogram"
                :hint="!empty($isAdmin)
                    ? 'Click a person, then click their new manager. Use “Make top-level” to clear a manager. Zoom and pan the chart as needed.'
                    : 'Reporting structure for the team (view only). Zoom and pan to explore.'"
                empty-message="No staff members yet. Add staff to build the organogram."
            />
        </div>
    </div>

    <div id="inviteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-2/3 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Email registration link</h3>
                <button type="button" onclick="closeInviteModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <p class="text-sm text-gray-600 mb-4">Add one or more email addresses. Each person will receive their own unique link to complete the staff registration form.</p>

            <form action="{{ route('dashboard.staff.invites') }}" method="POST" id="inviteForm">
                @csrf
                <div id="emailChipsContainer" class="min-h-[48px] flex flex-wrap items-center gap-2 p-2 border border-gray-300 rounded-md focus-within:ring-2 focus-within:ring-kb-100 focus-within:border-kb-100">
                    <input type="text" id="emailChipInput" placeholder="Type email and press Enter or comma"
                           class="flex-1 min-w-[200px] border-0 focus:ring-0 text-sm p-1"
                           autocomplete="off">
                </div>
                <p id="inviteEmailError" class="mt-2 text-sm text-red-600 hidden"></p>
                <div id="inviteHiddenInputs"></div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" onclick="closeInviteModal()" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-kb-100 hover:bg-kb-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-kb-100">
                        Send invites
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="staffModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 id="modalTitle" class="text-lg font-bold text-gray-900">Add New Staff Member</h3>
                <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div id="modalContent">
                @include('admin.dashboard.staff._form', ['employee' => null])
            </div>
        </div>
    </div>

    <script>
        document.getElementById('select-all')?.addEventListener('change', function() {
            document.querySelectorAll('.staff-checkbox').forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateStaffBulkActions();
        });

        document.querySelectorAll('.staff-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateStaffBulkActions);
        });

        function syncStaffWorkEmail() {
            const firstNameInput = document.getElementById('first_name');
            const emailInput = document.getElementById('email');
            if (!firstNameInput || !emailInput) {
                return;
            }
            const local = firstNameInput.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '');
            emailInput.value = local ? local + '@kayiseit.co.za' : '';
        }

        document.getElementById('first_name')?.addEventListener('input', syncStaffWorkEmail);

        function setStaffIconActive(buttonId, isActive) {
            const btn = document.getElementById(buttonId);
            if (!btn) {
                return;
            }
            btn.classList.toggle('active', isActive);
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        }

        function openCreateModal() {
            document.getElementById('modalTitle').textContent = 'Add New Staff Member';
            const form = document.getElementById('staffForm');
            if (form) {
                form.reset();
                form.action = '{{ route("dashboard.staff.create") }}';
                syncStaffWorkEmail();
            }
            document.getElementById('staffModal').classList.remove('hidden');
            setStaffIconActive('staffInviteBtn', false);
            setStaffIconActive('staffCreateBtn', true);
        }

        function closeModal() {
            document.getElementById('staffModal').classList.add('hidden');
            setStaffIconActive('staffCreateBtn', false);
        }

        const inviteEmails = new Set();

        function openInviteModal() {
            inviteEmails.clear();
            renderEmailChips();
            document.getElementById('emailChipInput').value = '';
            document.getElementById('inviteEmailError').classList.add('hidden');
            document.getElementById('inviteModal').classList.remove('hidden');
            setStaffIconActive('staffCreateBtn', false);
            setStaffIconActive('staffInviteBtn', true);
            document.getElementById('emailChipInput').focus();
        }

        function closeInviteModal() {
            document.getElementById('inviteModal').classList.add('hidden');
            setStaffIconActive('staffInviteBtn', false);
        }

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function addEmailChip(email) {
            const normalized = email.trim().toLowerCase();
            if (!normalized) return;
            if (!isValidEmail(normalized)) {
                const errorEl = document.getElementById('inviteEmailError');
                errorEl.textContent = `"${email.trim()}" is not a valid email address.`;
                errorEl.classList.remove('hidden');
                return;
            }
            document.getElementById('inviteEmailError').classList.add('hidden');
            inviteEmails.add(normalized);
            renderEmailChips();
        }

        function removeEmailChip(email) {
            inviteEmails.delete(email);
            renderEmailChips();
        }

        function renderEmailChips() {
            const container = document.getElementById('emailChipsContainer');
            const input = document.getElementById('emailChipInput');
            const hiddenInputs = document.getElementById('inviteHiddenInputs');

            container.querySelectorAll('.email-chip').forEach(chip => chip.remove());

            inviteEmails.forEach(email => {
                const chip = document.createElement('span');
                chip.className = 'email-chip inline-flex items-center gap-1 px-2 py-1 rounded-md bg-kb-50 text-kb-100 text-sm';
                chip.innerHTML = `<span>${email}</span><button type="button" class="text-kb-100 hover:text-kb-200 font-bold leading-none" aria-label="Remove ${email}">&times;</button>`;
                chip.querySelector('button').addEventListener('click', () => removeEmailChip(email));
                container.insertBefore(chip, input);
            });

            hiddenInputs.innerHTML = '';
            inviteEmails.forEach(email => {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'emails[]';
                hidden.value = email;
                hiddenInputs.appendChild(hidden);
            });
        }

        document.getElementById('emailChipInput')?.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                addEmailChip(this.value.replace(',', ''));
                this.value = '';
            } else if (e.key === 'Backspace' && this.value === '' && inviteEmails.size > 0) {
                removeEmailChip(Array.from(inviteEmails).pop());
            }
        });

        document.getElementById('emailChipInput')?.addEventListener('blur', function() {
            if (this.value.trim()) {
                addEmailChip(this.value);
                this.value = '';
            }
        });

        document.getElementById('inviteForm')?.addEventListener('submit', function(e) {
            const input = document.getElementById('emailChipInput');
            if (input.value.trim()) {
                addEmailChip(input.value);
                input.value = '';
            }
            if (inviteEmails.size === 0) {
                e.preventDefault();
                const errorEl = document.getElementById('inviteEmailError');
                errorEl.textContent = 'Please add at least one email address.';
                errorEl.classList.remove('hidden');
            }
        });

        document.getElementById('inviteModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeInviteModal();
        });

        function selectedStaffIds() {
            return Array.from(document.querySelectorAll('.staff-checkbox:checked')).map(cb => cb.value);
        }

        function updateStaffBulkActions() {
            const checked = selectedStaffIds();
            const countEl = document.getElementById('staffSelectedCount');
            if (countEl) {
                countEl.textContent = checked.length === 1 ? '1 selected' : checked.length + ' selected';
            }
            document.querySelectorAll('.staff-bulk-action').forEach(btn => {
                btn.disabled = checked.length === 0;
            });
            const selectAll = document.getElementById('select-all');
            const all = document.querySelectorAll('.staff-checkbox');
            if (selectAll && all.length) {
                selectAll.checked = checked.length === all.length;
                selectAll.indeterminate = checked.length > 0 && checked.length < all.length;
            }
        }

        function submitStaffBulk(action) {
            const checked = selectedStaffIds();
            if (checked.length === 0) {
                alert('Please select at least one staff member.');
                return;
            }

            const confirms = {
                activate: 'Send the activation link to both email addresses for ' + checked.length + ' staff member(s)?',
                reset: 'Send password reset emails to ' + checked.length + ' staff member(s)?',
                delete: 'Delete ' + checked.length + ' staff member(s)? This cannot be undone.'
            };
            if (!confirm(confirms[action] || 'Continue with this bulk action?')) {
                return;
            }

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = @json(route('dashboard.staff.bulk'));

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = organogramCsrf;
            form.appendChild(csrf);

            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = action;
            form.appendChild(actionInput);

            if (action === 'activate' || action === 'reset') {
                const deliveryInput = document.createElement('input');
                deliveryInput.type = 'hidden';
                deliveryInput.name = 'delivery';
                deliveryInput.value = document.getElementById('staffBulkDelivery')?.value || 'personal';
                form.appendChild(deliveryInput);
            }

            checked.forEach(function (id) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        }

        function deleteStaff(staffId) {
            if (!confirm('Are you sure you want to delete this staff member? This action cannot be undone.')) {
                return;
            }
            fetch(`/dashboard/staff/delete/${staffId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': organogramCsrf,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Staff member deleted successfully!');
                    location.reload();
                } else {
                    alert('Failed to delete staff member: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(() => alert('An error occurred while deleting the staff member.'));
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.copy-claim-link').forEach(btn => {
                btn.addEventListener('click', function () {
                    const label = btn.textContent;
                    fetch(btn.getAttribute('data-claim-url'), {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': organogramCsrf,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json().then(data => ({ ok: response.ok, data })))
                    .then(({ ok, data }) => {
                        if (!ok || !data.url) {
                            alert(data.message || 'Could not copy the claim link.');
                            return;
                        }
                        const copied = () => {
                            btn.textContent = 'Copied';
                            setTimeout(() => { btn.textContent = label; }, 2000);
                        };
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(data.url).then(copied).catch(() => window.prompt('Copy this link', data.url));
                            return;
                        }
                        window.prompt('Copy this link', data.url);
                    })
                    .catch(() => alert('Could not copy the claim link.'));
                });
            });

            document.querySelectorAll('.email-claim-link').forEach(btn => {
                btn.addEventListener('click', function () {
                    const label = btn.textContent;
                    btn.disabled = true;
                    fetch(btn.getAttribute('data-claim-email-url'), {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': organogramCsrf,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json().then(data => ({ ok: response.ok, data })))
                    .then(({ ok, data }) => {
                        if (!ok) {
                            alert(data.message || 'Could not send the claim email.');
                            btn.textContent = label;
                            btn.disabled = false;
                            return;
                        }
                        btn.textContent = 'Sent';
                        setTimeout(() => { btn.textContent = label; btn.disabled = false; }, 2000);
                    })
                    .catch(() => {
                        alert('Could not send the claim email.');
                        btn.textContent = label;
                        btn.disabled = false;
                    });
                });
            });
            document.querySelectorAll('.delete-staff-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    deleteStaff(this.getAttribute('data-staff-id'));
                });
            });
            document.querySelectorAll('.staff-bulk-action').forEach(btn => {
                btn.addEventListener('click', function() {
                    submitStaffBulk(this.getAttribute('data-staff-bulk'));
                });
            });
            updateStaffBulkActions();
        });

        document.getElementById('staffModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        function setStaffTab(tab) {
            const listBtn = document.getElementById('staffTabList');
            const orgBtn = document.getElementById('staffTabOrganogram');
            const listPanel = document.getElementById('staffPanelList');
            const orgPanel = document.getElementById('staffPanelOrganogram');
            const tabs = {
                list: { btn: listBtn, panel: listPanel },
                organogram: { btn: orgBtn, panel: orgPanel },
            };

            if (!tabs[tab] || !tabs[tab].btn) {
                tab = listBtn ? 'list' : 'organogram';
            }

            Object.keys(tabs).forEach((key) => {
                const entry = tabs[key];
                if (!entry.btn || !entry.panel) return;
                const active = key === tab;
                entry.btn.classList.toggle('is-active', active);
                entry.btn.setAttribute('aria-selected', active ? 'true' : 'false');
                entry.panel.classList.toggle('hidden', !active);
                if (active) {
                    entry.panel.removeAttribute('hidden');
                } else {
                    entry.panel.setAttribute('hidden', 'hidden');
                }
            });

            if (tab === 'organogram') {
                window.KayiseOrganogram?.init('staff');
            }

            try {
                localStorage.setItem('staffDashboardTab', tab);
            } catch (e) {}
        }

        window.setStaffTab = setStaffTab;
        document.getElementById('staffTabList')?.addEventListener('click', () => setStaffTab('list'));
        document.getElementById('staffTabOrganogram')?.addEventListener('click', () => setStaffTab('organogram'));
    </script>
@endsection

{{-- After x-organogram-canvas mounts KayiseOrganogram --}}
@push('scripts')
    <script>
        (function bootStaffTab() {
            const params = new URLSearchParams(window.location.search);
            let tab = params.get('tab');
            if (!tab) {
                try { tab = localStorage.getItem('staffDashboardTab'); } catch (e) {}
            }
            const canList = !!document.getElementById('staffTabList');
            if (tab === 'list' && !canList) tab = 'organogram';
            if (tab === 'leaderboard') tab = canList ? 'list' : 'organogram';
            if (!tab || !['list', 'organogram'].includes(tab)) {
                tab = canList ? 'list' : 'organogram';
            }
            window.setStaffTab?.(tab);
        })();
    </script>
@endpush
