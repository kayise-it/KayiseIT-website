@extends('admin.dashboard.layout')

@section('page-title', 'Settings')

@php
    $activeTab = $activeTab ?? 'general';
    $statusTone = [
        'connected' => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
        'live' => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
        'configured' => 'bg-sky-50 text-sky-800 ring-sky-200',
        'disabled' => 'bg-gray-100 text-gray-600 ring-gray-200',
        'missing' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'error' => 'bg-red-50 text-red-800 ring-red-200',
    ];
@endphp

@section('content')
    <div class="p-6" id="settings-shell" data-initial-tab="{{ $activeTab }}">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Settings</h1>
            <p class="mt-1 text-sm text-gray-600">Manage the company profile, site preferences, email, access, contract clauses, API connections, and account shortcuts.</p>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg text-sm" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-lg text-sm" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-lg text-sm" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        @php
            $settingsTabClass = 'settings-tab px-4 py-2.5 text-sm font-medium rounded-t-lg border-b-2 -mb-px transition';
            $settingsTabOn = 'border-kg-500 text-kg-700 bg-white';
            $settingsTabOff = 'border-transparent text-gray-500 hover:text-gray-800 hover:border-gray-300';
            $settingsDeepTab = in_array($activeTab, ['access', 'clauses'], true);
        @endphp
        <div class="flex flex-wrap gap-1 border-b border-gray-200 mb-6" role="tablist" aria-label="Settings sections">
            @foreach(['general' => 'General', 'website' => 'Website', 'email' => 'Email', 'apis' => 'APIs', 'account' => 'Account'] as $settingsTab => $settingsLabel)
                @if($settingsDeepTab)
                    <a href="{{ route('dashboard.settings', ['tab' => $settingsTab]) }}"
                        class="{{ $settingsTabClass }} {{ $settingsTabOff }}">
                        {{ $settingsLabel }}
                    </a>
                @else
                    <button type="button"
                        class="{{ $settingsTabClass }} {{ $activeTab === $settingsTab ? $settingsTabOn : $settingsTabOff }}"
                        data-tab="{{ $settingsTab }}" role="tab" aria-selected="{{ $activeTab === $settingsTab ? 'true' : 'false' }}">
                        {{ $settingsLabel }}
                    </button>
                @endif
            @endforeach
            @if($showAccessTab ?? false)
                <a href="{{ route('dashboard.settings', ['tab' => 'access']) }}"
                    class="{{ $settingsTabClass }} {{ $activeTab === 'access' ? $settingsTabOn : $settingsTabOff }}"
                    @if($activeTab === 'access') aria-current="page" @endif>
                    Access
                </a>
            @endif
            @if($showClausesTab ?? false)
                <a href="{{ route('dashboard.settings', ['tab' => 'clauses']) }}"
                    class="{{ $settingsTabClass }} {{ $activeTab === 'clauses' ? $settingsTabOn : $settingsTabOff }}"
                    @if($activeTab === 'clauses') aria-current="page" @endif>
                    Contract clauses
                </a>
            @endif
        </div>

        @if($activeTab === 'access')
            @include('admin.dashboard.access.index', $accessData)
        @elseif($activeTab === 'clauses')
            @include('admin.dashboard.hr.clauses', $clauseData)
        @else
        <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_320px] gap-6 items-start">
            <div class="min-w-0 space-y-6">
                {{-- General --}}
                <section data-tab-panel="general" role="tabpanel" @if($activeTab !== 'general') hidden @endif class="space-y-6">
                    @php $company = \App\Support\CompanyProfile::form(); @endphp
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h2 class="text-lg font-semibold text-gray-900">Company profile</h2>
                        <p class="mt-1 text-sm text-gray-600">Legal name, registration, contact details, and the people who sign. The public <a href="{{ route('contact') }}" class="text-kb-100 hover:underline" target="_blank" rel="noopener">Contact</a> page, footer, letterheads, invoices, quotations, and contracts all use these values.</p>

                        <form method="POST" action="{{ route('dashboard.settings.update') }}" class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                            @csrf
                            <input type="hidden" name="section" value="company">

                            <div>
                                <label for="company_name" class="block text-sm font-medium text-gray-900">Trading name</label>
                                <input id="company_name" name="name" value="{{ old('name', $company['name']) }}" required maxlength="120" class="ki-input mt-1">
                            </div>
                            <div>
                                <label for="legal_name" class="block text-sm font-medium text-gray-900">Legal name</label>
                                <input id="legal_name" name="legal_name" value="{{ old('legal_name', $company['legal_name']) }}" required maxlength="180" class="ki-input mt-1">
                            </div>
                            <div>
                                <label for="registration" class="block text-sm font-medium text-gray-900">Registration</label>
                                <input id="registration" name="registration" value="{{ old('registration', $company['registration']) }}" required maxlength="40" class="ki-input mt-1">
                            </div>
                            <div>
                                <label for="vat" class="block text-sm font-medium text-gray-900">VAT</label>
                                <input id="vat" name="vat" value="{{ old('vat', $company['vat']) }}" required maxlength="40" class="ki-input mt-1">
                            </div>
                            <div>
                                <label for="company_phone" class="block text-sm font-medium text-gray-900">Phone</label>
                                <x-phone-input id="company_phone" name="phone" :value="old('phone', $company['phone'])" required class="mt-1" />
                            </div>
                            <div>
                                <label for="company_whatsapp" class="block text-sm font-medium text-gray-900">WhatsApp</label>
                                <x-phone-input id="company_whatsapp" name="whatsapp_e164" :value="old('whatsapp_e164', $siteSettings->whatsapp_e164)" class="mt-1" />
                                <p class="mt-1 text-xs text-gray-500">Country code and number. Leave blank to send visitors to the Contact page.</p>
                                @error('whatsapp_e164')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="company_email" class="block text-sm font-medium text-gray-900">Email</label>
                                <input id="company_email" type="email" name="email" value="{{ old('email', $company['email']) }}" required maxlength="180" class="ki-input mt-1">
                            </div>
                            <div>
                                <label for="company_website" class="block text-sm font-medium text-gray-900">Website</label>
                                <input id="company_website" name="website" value="{{ old('website', $company['website']) }}" required maxlength="180" class="ki-input mt-1">
                            </div>
                            <div class="md:col-span-2"
                                 x-data="companyAddressesForm(@js(old('addresses', $company['addresses'])))">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-900">Company addresses</label>
                                        <p class="text-xs text-gray-500 mt-0.5">
                                            One list. Search with Google Maps to fill the street address and save latitude/longitude.
                                            The first address is the letterhead, footer, and public address.
                                        </p>
                                    </div>
                                    <button type="button"
                                            @click="addOffice()"
                                            class="shrink-0 inline-flex items-center px-3 py-1.5 text-sm border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                        + Add address
                                    </button>
                                </div>
                                <div class="mt-3 flex flex-col gap-4">
                                    <template x-for="(office, index) in addresses" :key="office._key">
                                        <div class="rounded-lg border border-gray-200 p-4 flex flex-col gap-3">
                                            <div class="flex items-center justify-between gap-3">
                                                <p class="text-sm font-medium text-gray-900" x-text="index === 0 ? 'Primary address' : ('Address ' + (index + 1))"></p>
                                                <button type="button"
                                                        @click="removeOffice(index)"
                                                        :disabled="addresses.length <= 1"
                                                        class="shrink-0 px-3 py-1.5 text-sm text-red-700 border border-red-200 rounded-md hover:bg-red-50 disabled:opacity-40 disabled:cursor-not-allowed">
                                                    Remove
                                                </button>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700" :for="'address_label_' + index">Place label</label>
                                                <p class="text-xs text-gray-500 mt-0.5">Used on contracts as “the Company's offices in …”</p>
                                                <input type="text"
                                                       :id="'address_label_' + index"
                                                       :name="`addresses[${index}][label]`"
                                                       x-model="office.label"
                                                       required
                                                       maxlength="120"
                                                       placeholder="Nelspruit"
                                                       class="ki-input mt-1">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700" :for="'address_search_' + index">Find on Google Maps</label>
                                                <input type="text"
                                                       :id="'address_search_' + index"
                                                       autocomplete="off"
                                                       placeholder="Start typing a street address…"
                                                       class="ki-input mt-1"
                                                       x-init="$nextTick(() => bindSearch($el, office))">
                                                <p class="mt-1 text-xs text-gray-500">Selecting a suggestion fills the street address and stores lat/long.</p>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700" :for="'address_lines_' + index">Street address</label>
                                                <p class="text-xs text-gray-500 mt-0.5" x-show="index === 0" x-cloak>One line per letterhead line. Edit after picking from Maps if needed.</p>
                                                <textarea :id="'address_lines_' + index"
                                                          :name="`addresses[${index}][lines]`"
                                                          x-model="office.lines"
                                                          required
                                                          maxlength="500"
                                                          rows="4"
                                                          placeholder="Office 2, Second Floor, Nelbro Building,&#10;39B Brown Street, Nelspruit,&#10;1200"
                                                          class="ki-textarea mt-1"></textarea>
                                                <input type="hidden" :name="`addresses[${index}][lat]`" :value="office.lat ?? ''">
                                                <input type="hidden" :name="`addresses[${index}][lng]`" :value="office.lng ?? ''">
                                                <input type="hidden" :name="`addresses[${index}][place_id]`" :value="office.place_id ?? ''">
                                                <p class="mt-1 text-xs text-gray-500" x-show="office.lat !== null && office.lng !== null" x-cloak>
                                                    Coordinates:
                                                    <span x-text="Number(office.lat).toFixed(6)"></span>,
                                                    <span x-text="Number(office.lng).toFixed(6)"></span>
                                                </p>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                @error('addresses')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                @error('addresses.*')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                @error('addresses.*.label')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                @error('addresses.*.lines')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="directors" class="block text-sm font-medium text-gray-900">Directors</label>
                                <p class="text-xs text-gray-500 mt-0.5">One director per line.</p>
                                <textarea id="directors" name="directors" required maxlength="500" rows="3" class="ki-textarea mt-1">{{ old('directors', $company['directors']) }}</textarea>
                            </div>
                            <div>
                                <label for="signatory_name" class="block text-sm font-medium text-gray-900">Authorised signatory</label>
                                <input id="signatory_name" name="signatory_name" value="{{ old('signatory_name', $company['signatory_name']) }}" required maxlength="180" class="ki-input mt-1">
                                <label for="signatory_capacity" class="block text-sm font-medium text-gray-900 mt-3">Capacity</label>
                                <input id="signatory_capacity" name="signatory_capacity" value="{{ old('signatory_capacity', $company['signatory_capacity']) }}" required maxlength="180" class="ki-input mt-1">
                            </div>
                            <div class="md:col-span-2">
                                <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-kb-100 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-kb-600 focus:outline-none focus:ring-2 focus:ring-kb-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Save company profile
                                </button>
                            </div>
                        </form>
                    </div>
                </section>

                {{-- Website --}}
                <section data-tab-panel="website" role="tabpanel" @if($activeTab !== 'website') hidden @endif class="space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h2 class="text-lg font-semibold text-gray-900">Public website — floating buttons</h2>
                        <p class="mt-1 text-sm text-gray-600">
                            Control the green WhatsApp pill and the blue “Ask me” assistant on the public site.
                            The WhatsApp number is set under <button type="button" class="text-kb-100 hover:underline" data-tab-jump="general">General → Company profile</button>.
                        </p>

                        <form method="POST" action="{{ route('dashboard.settings.update') }}" class="mt-6 space-y-6">
                            @csrf
                            <input type="hidden" name="section" value="floating">

                            <div class="rounded-lg border border-gray-100 bg-gray-50 px-4 py-3 text-sm text-gray-700">
                                <p class="font-medium text-gray-900">WhatsApp number in use</p>
                                <p class="mt-1 font-mono text-xs">{{ $siteSettings->whatsappDisplay() ?: 'Not set — visitors go to Contact' }}</p>
                                <p class="mt-1 text-xs text-gray-500">Public URL: <span class="font-mono">https://kayiseit.com/whatsapp</span></p>
                            </div>

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 py-3 border-b border-gray-100">
                                <div>
                                    <p class="font-medium text-gray-900">WhatsApp floating button</p>
                                    <p class="text-sm text-gray-500 mt-0.5">Shows the fixed WhatsApp shortcut on the public site.</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="show_whatsapp_floating" value="1" class="sr-only peer"
                                        @checked(old('show_whatsapp_floating', $siteSettings->show_whatsapp_floating))>
                                    <span class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-kg-100 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-kg-500 relative"></span>
                                </label>
                            </div>

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 py-3 border-b border-gray-100">
                                <div>
                                    <p class="font-medium text-gray-900">“Ask me” chatbot</p>
                                    <p class="text-sm text-gray-500 mt-0.5">Shows the assistant launcher and chat panel on the public site.</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="show_chatbot_floating" value="1" class="sr-only peer"
                                        @checked(old('show_chatbot_floating', $siteSettings->show_chatbot_floating))>
                                    <span class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-kg-100 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-kg-500 relative"></span>
                                </label>
                            </div>

                            <div class="pt-2">
                                <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-kb-100 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-kb-600 focus:outline-none focus:ring-2 focus:ring-kb-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </section>

                {{-- Email --}}
                <section data-tab-panel="email" role="tabpanel" @if($activeTab !== 'email') hidden @endif>
                    @php
                        $mailTone = $statusTone[$mailSetup['status']['state']] ?? $statusTone['missing'];
                    @endphp
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6" id="settings-email">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-lg font-semibold text-gray-900">Outbound email</h2>
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $mailTone }}">
                                {{ $mailSetup['status']['label'] }}
                            </span>
                        </div>
                        <p class="mt-1 text-sm text-gray-600">Activation emails and other site mail leave through this SMTP account. The password stays in <code class="text-xs bg-gray-100 px-1 py-0.5 rounded">.env</code> and is never shown here.</p>
                        @if(!empty($mailSetup['status']['detail']))
                            <p class="mt-1 text-xs text-gray-500">{{ $mailSetup['status']['detail'] }}</p>
                        @endif

                        <dl class="mt-5 grid sm:grid-cols-2 gap-3 text-sm">
                            <div>
                                <dt class="font-medium text-gray-500">Mailer</dt>
                                <dd class="text-gray-900 font-mono text-xs mt-0.5">{{ $mailSetup['mailer'] ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">Host</dt>
                                <dd class="text-gray-900 font-mono text-xs mt-0.5 break-all">{{ $mailSetup['host'] ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">Port</dt>
                                <dd class="text-gray-900 font-mono text-xs mt-0.5">{{ $mailSetup['port'] ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">Encryption</dt>
                                <dd class="text-gray-900 font-mono text-xs mt-0.5">{{ $mailSetup['encryption'] ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">Username</dt>
                                <dd class="text-gray-900 font-mono text-xs mt-0.5 break-all">{{ $mailSetup['username'] ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">Password</dt>
                                <dd class="text-gray-900 mt-0.5">{{ $mailSetup['password_set'] ? 'Set' : 'Not set' }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">From</dt>
                                <dd class="text-gray-900 font-mono text-xs mt-0.5 break-all">{{ $mailSetup['from_address'] ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">From name</dt>
                                <dd class="text-gray-900 mt-0.5">{{ $mailSetup['from_name'] ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">IMAP host</dt>
                                <dd class="text-gray-900 font-mono text-xs mt-0.5 break-all">{{ $mailSetup['imap_host'] ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">IMAP port</dt>
                                <dd class="text-gray-900 font-mono text-xs mt-0.5">{{ $mailSetup['imap_port'] ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">IMAP encryption</dt>
                                <dd class="text-gray-900 font-mono text-xs mt-0.5">{{ $mailSetup['imap_encryption'] ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">IMAP username</dt>
                                <dd class="text-gray-900 font-mono text-xs mt-0.5 break-all">{{ $mailSetup['imap_username'] ?: '—' }}</dd>
                            </div>
                        </dl>

                        <div class="mt-5 rounded-lg border border-dashed border-gray-200 bg-gray-50 p-4">
                            <p class="text-sm font-medium text-gray-900">How secrets are stored</p>
                            <p class="mt-1 text-xs text-gray-600"><code class="bg-white px-1 rounded border">.env</code> holds the real value. It does not use <code class="bg-white px-1 rounded border">@{{IMAP_credentials}}</code>. That brace syntax is for page templates and would print the secret into the browser. To reuse another variable, write <code class="bg-white px-1 rounded border">${MAIL_USERNAME}</code>. If the password contains <code class="bg-white px-1 rounded border">#</code>, spaces, or quotes, wrap it in double quotes.</p>
                            <pre class="mt-3 overflow-x-auto rounded bg-white border border-gray-200 p-3 text-xs font-mono text-gray-700">MAIL_MAILER=smtp
MAIL_HOST=smtp.office365.com
MAIL_PORT=587
MAIL_ENCRYPTION=tls
MAIL_USERNAME=info@kayiseit.com
MAIL_PASSWORD="mailbox-or-app-password"
MAIL_FROM_ADDRESS="${MAIL_USERNAME}"
MAIL_FROM_NAME="${APP_NAME}"
IMAP_HOST=outlook.office365.com
IMAP_PORT=993
IMAP_ENCRYPTION=ssl
IMAP_USERNAME="${MAIL_USERNAME}"</pre>
                            <ul class="mt-3 space-y-1 text-xs font-mono text-gray-700">
                                @foreach($mailSetup['env_keys'] as $key)
                                    <li>{{ $key }}</li>
                                @endforeach
                            </ul>
                            <p class="mt-3 text-xs text-gray-600">Microsoft 365 outgoing mail is <code class="bg-white px-1 rounded border">smtp.office365.com</code> port <code class="bg-white px-1 rounded border">587</code> with STARTTLS. <code class="bg-white px-1 rounded border">smtp-mail.outlook.com</code> is for personal Outlook.com accounts. Incoming IMAP (<code class="bg-white px-1 rounded border">outlook.office365.com:993</code>) is for reading a mailbox; this site only sends. Microsoft’s listed sign-in method is OAuth2. A mailbox password works here only when Authenticated SMTP is enabled for <code class="bg-white px-1 rounded border">info@kayiseit.com</code>.</p>
                            <p class="mt-2 text-xs text-gray-500">Restart <code class="bg-white px-1 rounded border">php artisan serve</code> after editing <code class="bg-white px-1 rounded border">.env</code>.</p>
                        </div>

                        <form method="POST" action="{{ route('dashboard.settings.mail.test') }}" class="mt-5 flex flex-col sm:flex-row sm:items-end gap-3">
                            @csrf
                            <div class="flex-1">
                                <label for="mail_test_to" class="block text-sm font-medium text-gray-900">Send a test to</label>
                                <input type="email" name="to" id="mail_test_to" required
                                       value="{{ old('to', $user->email) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-500 focus:ring-kb-500 text-sm">
                            </div>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-kb-500 focus:ring-offset-2 transition">
                                Send test email
                            </button>
                        </form>
                    </div>
                </section>

                {{-- APIs --}}
                <section data-tab-panel="apis" role="tabpanel" @if($activeTab !== 'apis') hidden @endif>
                    <div class="space-y-6">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Outgoing integrations</h2>
                            <p class="mt-1 text-sm text-gray-600">This site calls these services server-to-server. Secrets stay in <code class="text-xs bg-gray-100 px-1 py-0.5 rounded">.env</code> or encrypted site settings — never in the browser.</p>
                        </div>

                        @foreach($outgoingApis as $api)
                            @php
                                $tone = $statusTone[$api['status']['state']] ?? $statusTone['missing'];
                            @endphp
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6" id="api-{{ $api['key'] }}">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="text-base font-semibold text-gray-900">{{ $api['name'] }}</h3>
                                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $tone }}">
                                                {{ $api['status']['label'] }}
                                            </span>
                                            <span class="text-xs font-medium uppercase tracking-wide text-gray-400">{{ $api['direction'] }}</span>
                                        </div>
                                        <p class="mt-1 text-sm text-gray-600">{{ $api['description'] }}</p>
                                        @if(!empty($api['status']['detail']))
                                            <p class="mt-1 text-xs text-gray-500">
                                                {{ $api['status']['detail'] }}
                                                @if(!empty($api['status']['latency_ms']))
                                                    · {{ $api['status']['latency_ms'] }} ms
                                                @endif
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <dl class="mt-4 grid sm:grid-cols-2 gap-3 text-sm">
                                    <div>
                                        <dt class="font-medium text-gray-500">Base URL</dt>
                                        <dd class="text-gray-900 break-all font-mono text-xs mt-0.5">{{ $api['base_url'] ?: '—' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="font-medium text-gray-500">Token</dt>
                                        <dd class="text-gray-900 mt-0.5">{{ !empty($api['token_set']) ? 'Set' : 'Not set' }}</dd>
                                    </div>
                                    @if(($api['key'] ?? '') === 'kit')
                                        <div>
                                            <dt class="font-medium text-gray-500">Company ID</dt>
                                            <dd class="text-gray-900 break-all font-mono text-xs mt-0.5">{{ $api['company_id'] ?: '—' }}</dd>
                                        </div>
                                    @endif
                                    @if(($api['key'] ?? '') === 'lmis')
                                        <div>
                                            <dt class="font-medium text-gray-500">Sync</dt>
                                            <dd class="text-gray-900 mt-0.5">{{ !empty($api['enabled']) ? 'Enabled' : 'Disabled' }}</dd>
                                        </div>
                                    @endif
                                </dl>

                                <div class="mt-4">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 mb-2">Endpoints</p>
                                    <ul class="space-y-1.5">
                                        @foreach($api['endpoints'] as $ep)
                                            <li class="flex items-start gap-2 text-xs font-mono text-gray-700">
                                                <span class="shrink-0 inline-flex min-w-[3.5rem] justify-center rounded bg-gray-100 px-1.5 py-0.5 font-sans font-semibold text-gray-600">{{ $ep['method'] }}</span>
                                                <span class="break-all pt-0.5">{{ $ep['path'] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                @if(($api['setup'] ?? '') === 'env')
                                    <div class="mt-5 rounded-lg border border-dashed border-gray-200 bg-gray-50 p-4">
                                        <p class="text-sm font-medium text-gray-900">Setup (server env only)</p>
                                        <p class="mt-1 text-xs text-gray-600">Configure these in Laravel <code class="bg-white px-1 rounded border">.env</code>, then restart PHP. Never paste the M2M token into the browser or public JS.</p>
                                        <ul class="mt-2 space-y-1 text-xs font-mono text-gray-700">
                                            @foreach($api['env_keys'] ?? [] as $key)
                                                <li>{{ $key }}</li>
                                            @endforeach
                                        </ul>
                                        <form method="POST" action="{{ route('dashboard.settings.kit.test') }}" class="mt-3">
                                            @csrf
                                            <button type="submit"
                                                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-kb-500 focus:ring-offset-2 transition">
                                                Test Kit connection
                                            </button>
                                        </form>
                                    </div>
                                @endif

                                @if(($api['key'] ?? '') === 'lmis')
                                    <form method="POST" action="{{ route('dashboard.settings.update') }}" class="mt-5 space-y-5 border-t border-gray-100 pt-5">
                                        @csrf
                                        <input type="hidden" name="section" value="lmis">

                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 py-2">
                                            <div>
                                                <p class="font-medium text-gray-900">Enable LMIS sync</p>
                                                <p class="text-sm text-gray-500 mt-0.5">When on, creating a programme also pushes it to LMIS.</p>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                                <input type="checkbox" name="lmis_enabled" value="1" class="sr-only peer"
                                                    @checked(old('lmis_enabled', $siteSettings->lmis_enabled))>
                                                <span class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-kg-100 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-kg-500 relative"></span>
                                            </label>
                                        </div>

                                        <div>
                                            <label for="lmis_base_url" class="block font-medium text-gray-900">Base URL</label>
                                            <input type="url" name="lmis_base_url" id="lmis_base_url"
                                                   value="{{ old('lmis_base_url', $siteSettings->lmis_base_url ?: 'http://localhost:3010') }}"
                                                   placeholder="http://localhost:3010"
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-500 focus:ring-kb-500 text-sm">
                                        </div>

                                        <div>
                                            <label for="lmis_api_token" class="block font-medium text-gray-900">API token</label>
                                            <input type="password" name="lmis_api_token" id="lmis_api_token" value="" autocomplete="new-password"
                                                   placeholder="{{ $siteSettings->lmis_api_token ? 'Leave blank to keep the current token' : 'Bearer token for LMIS' }}"
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-500 focus:ring-kb-500 text-sm">
                                        </div>

                                        <div class="flex flex-wrap gap-3">
                                            <button type="submit"
                                                class="inline-flex items-center px-4 py-2 bg-kb-100 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-kb-600 focus:outline-none focus:ring-2 focus:ring-kb-500 focus:ring-offset-2 transition">
                                                Save LMIS connection
                                            </button>
                                        </div>
                                    </form>

                                    <form method="POST" action="{{ route('dashboard.settings.lmis.test') }}" class="mt-3">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-kb-500 focus:ring-offset-2 transition">
                                            Test LMIS connection
                                        </button>
                                    </form>
                                    <p class="mt-3 text-xs text-gray-500">Run <code class="bg-gray-100 px-1 rounded">php artisan schedule:work</code> so offline outbox rows drain automatically.</p>
                                @endif
                            </div>
                        @endforeach

                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Incoming APIs</h2>
                            <p class="mt-1 text-sm text-gray-600">External clients and webhooks call into this application.</p>
                        </div>

                        @foreach($incomingApis as $api)
                            @php
                                $tone = $statusTone[$api['status']['state']] ?? $statusTone['missing'];
                            @endphp
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6" id="api-{{ $api['key'] }}">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base font-semibold text-gray-900">{{ $api['name'] }}</h3>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $tone }}">
                                        {{ $api['status']['label'] }}
                                    </span>
                                    <span class="text-xs font-medium uppercase tracking-wide text-gray-400">{{ $api['direction'] }}</span>
                                </div>
                                <p class="mt-1 text-sm text-gray-600">{{ $api['description'] }}</p>
                                <dl class="mt-3 grid sm:grid-cols-2 gap-3 text-sm">
                                    <div>
                                        <dt class="font-medium text-gray-500">Auth</dt>
                                        <dd class="text-gray-900 mt-0.5">{{ $api['auth'] }}</dd>
                                    </div>
                                    <div>
                                        <dt class="font-medium text-gray-500">Base</dt>
                                        <dd class="text-gray-900 break-all font-mono text-xs mt-0.5">{{ $api['base_path'] }}</dd>
                                    </div>
                                </dl>
                                @if(!empty($api['status']['detail']))
                                    <p class="mt-2 text-xs text-gray-500">{{ $api['status']['detail'] }}</p>
                                @endif
                                <ul class="mt-4 space-y-1.5">
                                    @foreach($api['endpoints'] as $ep)
                                        <li class="flex items-start gap-2 text-xs font-mono text-gray-700">
                                            <span class="shrink-0 inline-flex min-w-[4.5rem] justify-center rounded bg-gray-100 px-1.5 py-0.5 font-sans font-semibold text-gray-600">{{ $ep['method'] }}</span>
                                            <span class="break-all pt-0.5">{{ $ep['path'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                                @if(!empty($api['env_keys']))
                                    <div class="mt-4 rounded-lg border border-dashed border-gray-200 bg-gray-50 p-3">
                                        <p class="text-xs font-medium text-gray-800">Env keys</p>
                                        <ul class="mt-1 space-y-0.5 text-xs font-mono text-gray-700">
                                            @foreach($api['env_keys'] as $key)
                                                <li>{{ $key }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Account --}}
                <section data-tab-panel="account" role="tabpanel" @if($activeTab !== 'account') hidden @endif>
                    <div class="space-y-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-semibold text-gray-900">Signed-in account</h2>
                            <p class="mt-1 text-sm text-gray-600">Details for the user currently using the admin dashboard.</p>
                            <dl class="mt-4 space-y-3 text-sm">
                                <div>
                                    <dt class="font-medium text-gray-500">Name</dt>
                                    <dd class="text-gray-900">{{ $user->name }}</dd>
                                </div>
                                <div>
                                    <dt class="font-medium text-gray-500">Email</dt>
                                    <dd class="text-gray-900">{{ $user->email }}</dd>
                                </div>
                            </dl>
                            <div class="mt-6">
                                <a href="{{ route('profile.edit') }}"
                                   class="inline-flex items-center px-4 py-2 bg-kb-100 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-kb-600 focus:outline-none focus:ring-2 focus:ring-kb-500 focus:ring-offset-2 transition ease-in-out duration-150 no-underline">
                                    Edit profile
                                </a>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-semibold text-gray-900">KAYISE OS API</h2>
                            <p class="mt-1 text-sm text-gray-600">
                                Machine user <code class="text-xs bg-gray-100 px-1 py-0.5 rounded">{{ $osMachineUser->email }}</code>
                                issues Sanctum bearer tokens for KAYISE OS →
                                <code class="text-xs bg-gray-100 px-1 py-0.5 rounded">https://www.kayiseit.com/api/v1</code>.
                                Paste the token into OS Settings → Sanctum bearer token. Agents call
                                <code class="text-xs bg-gray-100 px-1 py-0.5 rounded">{{ url('/mcp') }}</code>
                                with the same token. On your machine the same route is
                                <code class="text-xs bg-gray-100 px-1 py-0.5 rounded">http://127.0.0.1:&lt;port&gt;/mcp</code>
                                and that copy needs its own token. You only see the full secret once.
                            </p>

                            @if(session('os_api_token_plain'))
                                <div class="mt-4 rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-950" role="status">
                                    <p class="font-semibold">Copy this token now</p>
                                    <p class="mt-1 text-amber-800">It will not be shown again after you leave this page.</p>
                                    <div class="mt-3 flex flex-col sm:flex-row sm:items-center gap-2">
                                        <input id="os-api-token-plain" type="text" readonly
                                               value="{{ session('os_api_token_plain') }}"
                                               class="w-full font-mono text-xs rounded-md border-amber-300 bg-white shadow-sm">
                                        <button type="button"
                                                onclick="navigator.clipboard.writeText(document.getElementById('os-api-token-plain').value)"
                                                class="inline-flex items-center justify-center px-4 py-2 bg-amber-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
                                            Copy
                                        </button>
                                    </div>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('dashboard.settings.os-token.store') }}" class="mt-6 space-y-4">
                                @csrf
                                <div>
                                    <label for="os_token_label" class="block font-medium text-gray-900">Label (optional)</label>
                                    <input type="text" name="label" id="os_token_label" maxlength="60"
                                           placeholder="e.g. laptop, production"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-kb-500 focus:ring-kb-500 text-sm">
                                </div>
                                <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                                    <input type="checkbox" name="revoke_others" value="1" checked
                                           class="rounded border-gray-300 text-kb-600 shadow-sm focus:ring-kb-500">
                                    Revoke previous OS tokens when creating this one
                                </label>
                                <div>
                                    <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-kb-100 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-kb-600 focus:outline-none focus:ring-2 focus:ring-kb-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Create OS token
                                    </button>
                                </div>
                            </form>

                            <div class="mt-6">
                                <h3 class="text-sm font-semibold text-gray-900">Active OS tokens</h3>
                                @if($osTokens->isEmpty())
                                    <p class="mt-2 text-sm text-gray-500">No OS tokens yet. Create one above.</p>
                                @else
                                    <ul class="mt-3 divide-y divide-gray-100 border border-gray-100 rounded-lg overflow-hidden">
                                        @foreach($osTokens as $token)
                                            <li class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 px-4 py-3 bg-white text-sm">
                                                <div>
                                                    <p class="font-medium text-gray-900">{{ $token->name }}</p>
                                                    <p class="text-gray-500 text-xs mt-0.5">
                                                        #{{ $token->id }}
                                                        · created {{ optional($token->created_at)->toDayDateTimeString() }}
                                                        · last used {{ $token->last_used_at ? $token->last_used_at->diffForHumans() : 'never' }}
                                                    </p>
                                                </div>
                                                <form method="POST" action="{{ route('dashboard.settings.os-token.destroy', $token->id) }}"
                                                      onsubmit="return confirm('Revoke this OS token? KAYISE OS will stop authenticating until you paste a new one.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="inline-flex items-center px-3 py-1.5 bg-white border border-red-300 rounded-md font-semibold text-xs text-red-700 uppercase tracking-widest hover:bg-red-50">
                                                        Revoke
                                                    </button>
                                                </form>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-semibold text-gray-900">Application</h2>
                            <p class="mt-1 text-sm text-gray-600">Environment and framework information (read-only).</p>
                            <dl class="mt-4 space-y-3 text-sm">
                                <div>
                                    <dt class="font-medium text-gray-500">Environment</dt>
                                    <dd class="text-gray-900">{{ app()->environment() }}</dd>
                                </div>
                                <div>
                                    <dt class="font-medium text-gray-500">Laravel</dt>
                                    <dd class="text-gray-900">{{ app()->version() }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Right-side stats --}}
            <aside class="xl:sticky xl:top-6 space-y-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Connection stats</h2>
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="rounded-lg bg-gray-50 border border-gray-100 p-3">
                            <p class="text-xs text-gray-500">Outgoing ready</p>
                            <p class="mt-1 text-2xl font-semibold text-gray-900 tabular-nums">{{ $apiStats['outgoing_ready'] }}/{{ $apiStats['outgoing_total'] }}</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 border border-gray-100 p-3">
                            <p class="text-xs text-gray-500">Incoming ready</p>
                            <p class="mt-1 text-2xl font-semibold text-gray-900 tabular-nums">{{ $apiStats['incoming_ready'] }}/{{ $apiStats['incoming_total'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Kit Accounting</h2>
                    <dl class="mt-3 space-y-3 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-gray-500">Invoices linked</dt>
                            <dd class="font-semibold text-gray-900 tabular-nums">{{ $apiStats['kit_invoices_linked'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-gray-500">Customers shared</dt>
                            <dd class="font-semibold text-gray-900 tabular-nums">{{ $apiStats['kit_customers_shared'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-3 items-center">
                            <dt class="text-gray-500">Status</dt>
                            <dd>
                                @php $kit = collect($outgoingApis)->firstWhere('key', 'kit'); @endphp
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $statusTone[$kit['status']['state'] ?? 'missing'] ?? '' }}">
                                    {{ $kit['status']['label'] ?? '—' }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">LMIS outbox</h2>
                    <dl class="mt-3 space-y-3 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-gray-500">Pending</dt>
                            <dd class="font-semibold text-amber-700 tabular-nums">{{ $apiStats['lmis_pending'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-gray-500">Synced</dt>
                            <dd class="font-semibold text-emerald-700 tabular-nums">{{ $apiStats['lmis_synced'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-gray-500">Failed</dt>
                            <dd class="font-semibold text-red-700 tabular-nums">{{ $apiStats['lmis_failed'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-3 items-center">
                            <dt class="text-gray-500">Status</dt>
                            <dd>
                                @php $lmis = collect($outgoingApis)->firstWhere('key', 'lmis'); @endphp
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $statusTone[$lmis['status']['state'] ?? 'missing'] ?? '' }}">
                                    {{ $lmis['status']['label'] ?? '—' }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Quick links</h2>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li>
                            <button type="button" class="text-kb-100 hover:underline" data-tab-jump="website">Website floating buttons</button>
                        </li>
                        <li>
                            <button type="button" class="text-kb-100 hover:underline" data-tab-jump="email" data-scroll-to="settings-email">Email setup</button>
                        </li>
                        <li>
                            <button type="button" class="text-kb-100 hover:underline" data-tab-jump="apis" data-scroll-to="api-kit">Kit Accounting</button>
                        </li>
                        <li>
                            <button type="button" class="text-kb-100 hover:underline" data-tab-jump="apis" data-scroll-to="api-lmis">LMIS setup</button>
                        </li>
                        <li>
                            <button type="button" class="text-kb-100 hover:underline" data-tab-jump="apis" data-scroll-to="api-api_v1_public">Public API v1</button>
                        </li>
                        <li>
                            <button type="button" class="text-kb-100 hover:underline" data-tab-jump="apis" data-scroll-to="api-twilio">Twilio webhooks</button>
                        </li>
                    </ul>
                </div>
            </aside>
        </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var root = document.getElementById('settings-shell');
            if (!root) return;

            var tabs = root.querySelectorAll('[data-tab]');
            var panels = root.querySelectorAll('[data-tab-panel]');

            function activate(name, pushUrl) {
                tabs.forEach(function (btn) {
                    var on = btn.getAttribute('data-tab') === name;
                    btn.classList.toggle('border-kg-500', on);
                    btn.classList.toggle('text-kg-700', on);
                    btn.classList.toggle('bg-white', on);
                    btn.classList.toggle('border-transparent', !on);
                    btn.classList.toggle('text-gray-500', !on);
                    btn.setAttribute('aria-selected', on ? 'true' : 'false');
                });
                panels.forEach(function (panel) {
                    var match = panel.getAttribute('data-tab-panel') === name;
                    panel.hidden = !match;
                });
                if (pushUrl && window.history && window.history.replaceState) {
                    var url = new URL(window.location.href);
                    url.searchParams.set('tab', name);
                    window.history.replaceState({}, '', url.toString());
                }
            }

            tabs.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    activate(btn.getAttribute('data-tab'), true);
                });
            });

            root.querySelectorAll('[data-tab-jump]').forEach(function (jump) {
                jump.addEventListener('click', function () {
                    var target = jump.getAttribute('data-tab-jump');
                    activate(target, true);
                    var scrollId = jump.getAttribute('data-scroll-to');
                    if (scrollId) {
                        var el = document.getElementById(scrollId);
                        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });

            activate(root.getAttribute('data-initial-tab') || 'general', false);
        });
    </script>
@endsection

@push('scripts')
<script>
window.companyAddressesForm = function (initial) {
    var keySeq = 0;
    function normalize(list) {
        return (Array.isArray(list) ? list : []).map(function (office) {
            return {
                _key: 'office-' + (++keySeq),
                label: office && office.label != null ? String(office.label) : '',
                lines: office && office.lines != null ? String(office.lines) : '',
                lat: office && office.lat != null && office.lat !== '' ? Number(office.lat) : null,
                lng: office && office.lng != null && office.lng !== '' ? Number(office.lng) : null,
                place_id: office && office.place_id != null ? String(office.place_id) : '',
            };
        });
    }

    function linesFromPlace(place) {
        var formatted = place.formatted_address || '';
        var parts = formatted.split(',').map(function (part) { return part.trim(); }).filter(Boolean);
        if (parts.length && /^south africa$/i.test(parts[parts.length - 1])) {
            parts.pop();
        }
        return parts.join('\n');
    }

    function labelFromPlace(place) {
        var components = place.address_components || [];
        for (var i = 0; i < components.length; i++) {
            var types = components[i].types || [];
            if (types.indexOf('locality') !== -1 || types.indexOf('administrative_area_level_2') !== -1) {
                return components[i].long_name;
            }
        }
        for (var j = 0; j < components.length; j++) {
            if ((components[j].types || []).indexOf('administrative_area_level_1') !== -1) {
                return components[j].long_name;
            }
        }
        return '';
    }

    return {
        addresses: (function () {
            var list = normalize(initial);
            return list.length ? list : normalize([{ label: '', lines: '', lat: null, lng: null, place_id: '' }]);
        })(),
        addOffice: function () {
            this.addresses.push({
                _key: 'office-' + (++keySeq),
                label: '',
                lines: '',
                lat: null,
                lng: null,
                place_id: '',
            });
        },
        removeOffice: function (index) {
            if (this.addresses.length <= 1) return;
            this.addresses.splice(index, 1);
        },
        bindSearch: function (el, office) {
            if (!el || !office || el._companyPlacesBound) return;

            function attach() {
                if (!window.google || !google.maps || !google.maps.places) return false;
                if (el._companyPlacesBound) return true;
                el._companyPlacesBound = true;

                var ac = new google.maps.places.Autocomplete(el, {
                    componentRestrictions: { country: 'ZA' },
                    fields: ['address_components', 'formatted_address', 'geometry', 'place_id', 'name'],
                    types: ['address'],
                });

                ac.addListener('place_changed', function () {
                    var place = ac.getPlace();
                    if (!place || !place.geometry || !place.geometry.location) return;

                    office.lines = linesFromPlace(place);
                    office.lat = place.geometry.location.lat();
                    office.lng = place.geometry.location.lng();
                    office.place_id = place.place_id || '';
                    if (!office.label) {
                        office.label = labelFromPlace(place);
                    }
                    el.value = place.formatted_address || el.value;
                });

                el.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' && document.querySelector('.pac-container .pac-item')) {
                        e.preventDefault();
                    }
                });

                return true;
            }

            if (!attach()) {
                window.addEventListener('google-maps-ready', function onReady() {
                    window.removeEventListener('google-maps-ready', onReady);
                    attach();
                });
            }
        },
    };
};

window.__initCompanyAddressMaps = function () {
    window.dispatchEvent(new Event('google-maps-ready'));
};
</script>
@if(config('services.google_maps.api_key'))
    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.api_key') }}&libraries=places&callback=__initCompanyAddressMaps"
        async defer></script>
@endif
<style>
    .pac-container { z-index: 10000 !important; }
</style>
@endpush
