@props([
    'name' => 'phone',
    'id' => null,
    'value' => '',
    'required' => false,
    'placeholder' => 'Number',
])

@php
    $inputId = $id ?: $name;
    [$dial, $national] = \App\Support\PhoneNumber::split($value);
    $invalid = $errors->has($name);
@endphp

@php
    $dialOptions = [];
    foreach (\App\Support\CallingCodes::all() as [$code, $country]) {
        $dialOptions[] = ['value' => '+'.$code, 'label' => $country];
    }
@endphp

<div {{ $attributes->merge(['class' => 'ki-phone'.($invalid ? ' is-invalid' : '')]) }} data-ki-phone>
    <x-ki-dropdown
        class="ki-phone-code"
        :name="$name.'_dial_code'"
        :id="$inputId.'-code'"
        :value="$dial"
        :options="$dialOptions"
        label="Country code"
        searchable
    />
    <input
        type="tel"
        name="{{ $name }}_number"
        id="{{ $inputId }}"
        value="{{ $national }}"
        class="ki-phone-number"
        placeholder="{{ $placeholder }}"
        inputmode="tel"
        autocomplete="tel-national"
        maxlength="20"
        @if($required) required @endif
        aria-label="Phone number"
    >
    <input type="hidden" name="{{ $name }}" value="{{ \App\Support\PhoneNumber::compose($dial, $national) }}" data-ki-value>
</div>

@once
    <style>
        .ki-phone {
            display: flex;
            align-items: stretch;
            width: 100%;
            background: #fff;
            color: var(--ki-text-strong, #1a1a1a);
            border: 1px solid var(--ki-border-input, #d1d5db);
            border-radius: var(--ki-radius-md, 0.5rem);
            overflow: visible;
            font-family: inherit;
        }
        .ki-phone:focus-within {
            border-color: var(--ki-blue, #183ea4);
            box-shadow: 0 0 0 3px rgba(24, 62, 164, 0.18);
        }
        .ki-phone.is-invalid {
            border-color: #dc2626;
        }
        div:has(> .ki-phone .ki-dropdown.is-open) {
            position: relative;
            z-index: 40;
        }
        .ki-phone .ki-phone-code {
            flex: 0 0 5.75rem;
            width: 5.75rem;
            border-right: 1px solid var(--ki-border-input, #d1d5db);
            background: var(--ki-surface-muted, #f8fafc);
        }
        .ki-phone .ki-dropdown-toggle {
            height: 100%;
            min-height: var(--ki-control-height, 2.75rem);
            border: 0;
            border-radius: 0;
            box-shadow: none;
            background: transparent;
        }
        .ki-phone .ki-dropdown.is-open .ki-dropdown-toggle,
        .ki-phone .ki-dropdown-toggle:focus {
            box-shadow: none;
        }
        .ki-phone input {
            margin: 0;
            width: 100%;
            height: var(--ki-control-height, 2.75rem) !important;
            min-height: 0 !important;
            padding: 0.5rem 0.75rem !important;
            border: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            background: transparent !important;
            color: var(--ki-text-strong, #1a1a1a);
            font: inherit;
            line-height: 1.4;
        }
        .ki-phone input:focus {
            outline: none;
            box-shadow: none !important;
        }
        .ki-phone input.ki-phone-number {
            flex: 1 1 0;
            width: 1% !important;
            min-width: 0;
            background: #fff !important;
        }
        .ki-phone .ki-dropdown-search input {
            width: 100% !important;
            height: 2.25rem !important;
            min-height: 0 !important;
            padding: 0 0.75rem !important;
            border: 1px solid var(--ki-border-input, #d1d5db) !important;
            border-radius: 0.375rem !important;
            background: #fff !important;
            box-shadow: none !important;
        }
        .ki-phone .ki-dropdown-search input:focus {
            border-color: var(--ki-blue, #183ea4) !important;
            box-shadow: 0 0 0 3px rgba(24, 62, 164, 0.18) !important;
        }
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
    </style>
    <script>
        window.kiPhoneSync = function (root) {
            if (!root) return;
            var dial = root.querySelector('[name$="_dial_code"]');
            var number = root.querySelector('[name$="_number"]');
            var value = root.querySelector('[data-ki-value]');
            if (!dial || !number || !value) return;
            var digits = (number.value || '').replace(/\D/g, '');
            if (digits.charAt(0) === '0') digits = digits.slice(1);
            var code = (dial.value || '').replace(/\D/g, '') || '27';
            value.value = digits ? ('+' + code + ' ' + digits) : '';
        };
        document.addEventListener('input', function (event) {
            var root = event.target.closest && event.target.closest('[data-ki-phone]');
            if (root) window.kiPhoneSync(root);
        });
        document.addEventListener('change', function (event) {
            var root = event.target.closest && event.target.closest('[data-ki-phone]');
            if (root) window.kiPhoneSync(root);
        });
        document.addEventListener('submit', function (event) {
            if (!event.target || !event.target.querySelectorAll) return;
            event.target.querySelectorAll('[data-ki-phone]').forEach(window.kiPhoneSync);
        }, true);
    </script>
@endonce
