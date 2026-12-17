@extends('admin.dashboard.layout')

@section('page-title', 'KAYISEIT file')

@php
    $f = fn (string $key, string $default = '') => old($key, $form[$key] ?? $default);
    $label = 'block text-sm font-medium text-gray-900';
    $hint = 'mt-1 text-xs text-gray-500';
@endphp

@section('content')
<div class="ki-page">
    <div class="ki-toolbar">
        <div class="ki-toolbar-start">
            <h1 class="text-3xl font-bold text-gray-900">KAYISEIT file</h1>
            <p class="mt-1 text-sm text-gray-600">
                Canonical company dossier: legal and tax numbers, banking, address, and how AI agents should represent KAYISE IT.
                Only the superadmin can open or edit this file.
                @if($usingLiveFile)
                    <span class="text-gray-500">Editing the live copy in storage.</span>
                @else
                    <span class="text-gray-500">Showing the versioned seed until you save.</span>
                @endif
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="ki-panel border-green-200 bg-green-50 text-sm text-green-800" role="status">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="ki-panel border-red-200 bg-red-50 text-sm text-red-800" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('dashboard.kayiseit.update') }}" class="ki-stack">
        @csrf
        @method('PUT')

        <section class="ki-panel space-y-4">
            <h2 class="text-lg font-semibold text-gray-900">Identity</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="{{ $label }}">Trading name</label>
                    <input id="name" name="name" value="{{ $f('name') }}" required maxlength="120" class="ki-input mt-1">
                </div>
                <div>
                    <label for="trading_as" class="{{ $label }}">Trading as</label>
                    <input id="trading_as" name="trading_as" value="{{ $f('trading_as') }}" maxlength="120" class="ki-input mt-1">
                </div>
                <div class="md:col-span-2">
                    <label for="legal_name" class="{{ $label }}">Legal name</label>
                    <input id="legal_name" name="legal_name" value="{{ $f('legal_name') }}" required maxlength="180" class="ki-input mt-1">
                </div>
                <div>
                    <label for="signatory_name" class="{{ $label }}">Signatory</label>
                    <input id="signatory_name" name="signatory_name" value="{{ $f('signatory_name') }}" maxlength="180" class="ki-input mt-1">
                </div>
                <div>
                    <label for="signatory_capacity" class="{{ $label }}">Signatory capacity</label>
                    <input id="signatory_capacity" name="signatory_capacity" value="{{ $f('signatory_capacity') }}" maxlength="180" class="ki-input mt-1">
                </div>
                <div class="md:col-span-2">
                    <label for="directors" class="{{ $label }}">Directors</label>
                    <textarea id="directors" name="directors" rows="3" maxlength="1000" class="ki-input mt-1">{{ $f('directors') }}</textarea>
                    <p class="{{ $hint }}">One name per line.</p>
                </div>
            </div>
        </section>

        <section class="ki-panel space-y-4">
            <h2 class="text-lg font-semibold text-gray-900">Registration, tax, and banking</h2>
            <p class="text-sm text-gray-600">Sensitive identifiers stay in this file. They are not shown on the public website.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="registration" class="{{ $label }}">Registration number</label>
                    <input id="registration" name="registration" value="{{ $f('registration') }}" required maxlength="40" class="ki-input mt-1">
                </div>
                <div>
                    <label for="registration_digits" class="{{ $label }}">Registration (digits only)</label>
                    <input id="registration_digits" name="registration_digits" value="{{ $f('registration_digits') }}" maxlength="40" class="ki-input mt-1">
                </div>
                <div>
                    <label for="income_tax" class="{{ $label }}">Income tax (IT)</label>
                    <input id="income_tax" name="income_tax" value="{{ $f('income_tax') }}" maxlength="40" class="ki-input mt-1">
                </div>
                <div>
                    <label for="vat" class="{{ $label }}">VAT</label>
                    <input id="vat" name="vat" value="{{ $f('vat') }}" maxlength="40" class="ki-input mt-1">
                </div>
                <div>
                    <label for="sdl" class="{{ $label }}">SDL</label>
                    <input id="sdl" name="sdl" value="{{ $f('sdl') }}" maxlength="40" class="ki-input mt-1">
                </div>
                <div>
                    <label for="sdl_levy" class="{{ $label }}">SDL levy</label>
                    <input id="sdl_levy" name="sdl_levy" value="{{ $f('sdl_levy') }}" maxlength="40" class="ki-input mt-1">
                </div>
                <div>
                    <label for="sic_code" class="{{ $label }}">SIC code</label>
                    <input id="sic_code" name="sic_code" value="{{ $f('sic_code') }}" maxlength="40" class="ki-input mt-1">
                </div>
                <div>
                    <label for="paye" class="{{ $label }}">PAYE</label>
                    <input id="paye" name="paye" value="{{ $f('paye') }}" maxlength="40" class="ki-input mt-1">
                </div>
                <div>
                    <label for="uif" class="{{ $label }}">SARS UIF number</label>
                    <input id="uif" name="uif" value="{{ $f('uif') }}" maxlength="40" class="ki-input mt-1">
                </div>
                <div>
                    <label for="bank_account_number" class="{{ $label }}">Bank account</label>
                    <input id="bank_account_number" name="bank_account_number" value="{{ $f('bank_account_number') }}" maxlength="40" class="ki-input mt-1" autocomplete="off">
                </div>
                <div>
                    <label for="bank_branch_code" class="{{ $label }}">Branch code</label>
                    <input id="bank_branch_code" name="bank_branch_code" value="{{ $f('bank_branch_code') }}" maxlength="20" class="ki-input mt-1" autocomplete="off">
                </div>
            </div>
        </section>

        <section class="ki-panel space-y-4">
            <h2 class="text-lg font-semibold text-gray-900">Address and contact</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="address_full" class="{{ $label }}">Full address</label>
                    <input id="address_full" name="address_full" value="{{ $f('address_full') }}" required maxlength="500" class="ki-input mt-1">
                </div>
                <div>
                    <label for="address_suite" class="{{ $label }}">Suite / floor</label>
                    <input id="address_suite" name="address_suite" value="{{ $f('address_suite') }}" maxlength="120" class="ki-input mt-1">
                </div>
                <div>
                    <label for="address_building" class="{{ $label }}">Building</label>
                    <input id="address_building" name="address_building" value="{{ $f('address_building') }}" maxlength="120" class="ki-input mt-1">
                </div>
                <div>
                    <label for="address_street" class="{{ $label }}">Street</label>
                    <input id="address_street" name="address_street" value="{{ $f('address_street') }}" maxlength="180" class="ki-input mt-1">
                </div>
                <div>
                    <label for="address_city" class="{{ $label }}">City</label>
                    <input id="address_city" name="address_city" value="{{ $f('address_city') }}" maxlength="120" class="ki-input mt-1">
                </div>
                <div>
                    <label for="address_postal_code" class="{{ $label }}">Postal code</label>
                    <input id="address_postal_code" name="address_postal_code" value="{{ $f('address_postal_code') }}" maxlength="20" class="ki-input mt-1">
                </div>
                <div>
                    <label for="address_country" class="{{ $label }}">Country</label>
                    <input id="address_country" name="address_country" value="{{ $f('address_country', 'South Africa') }}" maxlength="80" class="ki-input mt-1">
                </div>
                <div>
                    <label for="phone" class="{{ $label }}">Phone</label>
                    <x-phone-input id="phone" name="phone" :value="$f('phone')" class="mt-1" />
                </div>
                <div>
                    <label for="email" class="{{ $label }}">Email</label>
                    <input id="email" type="email" name="email" value="{{ $f('email') }}" maxlength="180" class="ki-input mt-1">
                </div>
                <div>
                    <label for="website" class="{{ $label }}">Website</label>
                    <input id="website" name="website" value="{{ $f('website') }}" maxlength="180" class="ki-input mt-1">
                </div>
                <div>
                    <label for="website_url" class="{{ $label }}">Website URL</label>
                    <input id="website_url" name="website_url" value="{{ $f('website_url') }}" maxlength="180" class="ki-input mt-1">
                </div>
            </div>
        </section>

        <section class="ki-panel space-y-4">
            <h2 class="text-lg font-semibold text-gray-900">Company narrative</h2>
            <div class="space-y-4">
                <div>
                    <label for="summary" class="{{ $label }}">Summary</label>
                    <textarea id="summary" name="summary" rows="12" maxlength="20000" class="ki-input mt-1">{{ $f('summary') }}</textarea>
                </div>
                <div>
                    <label for="services" class="{{ $label }}">Services</label>
                    <textarea id="services" name="services" rows="10" maxlength="10000" class="ki-input mt-1">{{ $f('services') }}</textarea>
                    <p class="{{ $hint }}">One capability per line.</p>
                </div>
                <div>
                    <label for="project_approach" class="{{ $label }}">Preferred project approach</label>
                    <textarea id="project_approach" name="project_approach" rows="8" maxlength="5000" class="ki-input mt-1">{{ $f('project_approach') }}</textarea>
                    <p class="{{ $hint }}">One step per line, in order.</p>
                </div>
                <div>
                    <label for="vision" class="{{ $label }}">Vision</label>
                    <textarea id="vision" name="vision" rows="3" maxlength="2000" class="ki-input mt-1">{{ $f('vision') }}</textarea>
                </div>
                <div>
                    <label for="mission" class="{{ $label }}">Mission</label>
                    <textarea id="mission" name="mission" rows="3" maxlength="2000" class="ki-input mt-1">{{ $f('mission') }}</textarea>
                </div>
                <div>
                    <label for="objectives" class="{{ $label }}">Objectives</label>
                    <textarea id="objectives" name="objectives" rows="4" maxlength="5000" class="ki-input mt-1">{{ $f('objectives') }}</textarea>
                    <p class="{{ $hint }}">One objective per line.</p>
                </div>
                <div>
                    <label for="principles" class="{{ $label }}">Principles</label>
                    <textarea id="principles" name="principles" rows="5" maxlength="5000" class="ki-input mt-1">{{ $f('principles') }}</textarea>
                    <p class="{{ $hint }}">One per line as <code class="text-xs">Name: description</code>.</p>
                </div>
                <div>
                    <label for="ai_representation" class="{{ $label }}">AI agent representation</label>
                    <textarea id="ai_representation" name="ai_representation" rows="5" maxlength="5000" class="ki-input mt-1">{{ $f('ai_representation') }}</textarea>
                </div>
            </div>
        </section>

        <div class="ki-toolbar">
            <div class="ki-toolbar-end flex flex-wrap items-center gap-3">
                <button type="submit" class="inline-flex items-center px-4 py-2 rounded-md bg-kb-100 text-sm font-semibold text-white hover:bg-kb-200">
                    Save KAYISEIT file
                </button>
            </div>
        </div>
    </form>

    <form method="POST" action="{{ route('dashboard.kayiseit.reset') }}" class="ki-panel"
          onsubmit="return confirm('Reset the live KAYISEIT file to the versioned seed? Unsaved live edits will be lost.');">
        @csrf
        <div class="ki-toolbar">
            <div class="ki-toolbar-start">
                <h2 class="text-sm font-semibold text-gray-900">Reset to seed</h2>
                <p class="mt-1 text-xs text-gray-500">Restores <code class="text-xs">database/data/kayiseit.json</code> into the live storage file.</p>
            </div>
            <div class="ki-toolbar-end">
                <button type="submit" class="inline-flex items-center px-3 py-2 rounded-md border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Reset to seed
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
