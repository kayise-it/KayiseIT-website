@props([
    'serviceId',
    'serviceName',
    'tier' => '',
])

@php
    $whatsappDigits = null;
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
            $whatsappDigits = \App\Models\SiteSetting::current()->whatsappDigits();
        }
    } catch (\Throwable $e) {
        $whatsappDigits = null;
    }
    $whatsappIntro = 'Hi KAYISE IT — I would like a quote for '.$serviceName.'.';
    $whatsappUrl = $whatsappDigits
        ? 'https://wa.me/'.$whatsappDigits.'?text='.rawurlencode($whatsappIntro)
        : route('whatsapp');
@endphp

<dialog id="quote-request" aria-labelledby="quote-request-title" data-service-name="{{ $serviceName }}" style="width:min(28rem, calc(100% - 2rem)); border:0; padding:0; background:transparent;">
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-6">
        <form action="{{ route('contactsubmit') }}" method="post" id="quote-request-form">
            @csrf
            <input type="hidden" name="intent" value="package">
            <input type="hidden" name="services[]" value="{{ $serviceId }}">
            <input type="hidden" name="package" value="">
            <input type="hidden" name="tier" value="{{ $tier }}">
            <input type="text" name="company_website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute; left:-9999px; height:0; width:0; opacity:0;">

            <div data-request-fields>
                <p class="text-sm text-gray-500" id="quote-request-label">{{ $serviceName }}</p>
                <h2 id="quote-request-title" class="text-2xl font-bold text-gray-900 mt-1">Request a quote</h2>
                <p class="text-base text-gray-600 mt-3">Tell us what you need and we'll get back to you today.</p>

                <p data-request-alert class="mt-4 text-sm text-red-700" hidden></p>

                <div class="mt-5">
                    <label for="quote-request-name" class="block font-medium text-sm text-gray-700">Your name</label>
                    <input type="text" id="quote-request-name" name="name" maxlength="255" autocomplete="name" required class="form-input mt-2 block w-full sm:text-sm sm:leading-5" placeholder="Your name">
                </div>
                <div class="mt-4">
                    <label for="quote-request-email" class="block font-medium text-sm text-gray-700">Email</label>
                    <input type="email" id="quote-request-email" name="email" maxlength="255" autocomplete="email" class="form-input mt-2 block w-full sm:text-sm sm:leading-5" placeholder="Email">
                </div>
                <div class="mt-4">
                    <label for="quote-request-phone" class="block font-medium text-sm text-gray-700">Phone</label>
                    <x-phone-input id="quote-request-phone" name="phone" class="mt-2" placeholder="Phone" />
                    <p class="text-sm text-gray-500 mt-2">Email or phone is enough.</p>
                </div>
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <button type="submit" class="ki-btn">Send my request</button>
                    <a href="{{ $whatsappUrl }}" class="ki-icon-btn ki-icon-btn--whatsapp" data-request-whatsapp aria-label="WhatsApp us" title="WhatsApp us" @if($whatsappDigits) data-whatsapp-base="https://wa.me/{{ $whatsappDigits }}" target="_blank" rel="noopener noreferrer" @endif>
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M19.05 4.94A9.9 9.9 0 0012 2a9.93 9.93 0 00-8.63 14.84L2 22l5.31-1.39A9.93 9.93 0 1019.05 4.94zm-7.05 15.37a8.28 8.28 0 01-4.22-1.16l-.3-.18-3.15.82.84-3.07-.2-.31A8.28 8.28 0 1112 20.31zm4.54-6.19c-.25-.13-1.47-.72-1.7-.8-.23-.08-.39-.13-.56.12-.16.25-.64.8-.78.97-.14.16-.28.19-.53.06-.25-.13-1.04-.38-1.98-1.2-.74-.66-1.24-1.46-1.38-1.71-.14-.25-.02-.38.11-.5.11-.11.25-.28.38-.42.13-.14.17-.25.25-.41.08-.16.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.84-.2-.48-.4-.42-.56-.43l-.48-.01c-.16 0-.42.06-.64.31-.22.25-.84.82-.84 2 0 1.18.86 2.31.98 2.47.13.16 1.7 2.6 4.12 3.65.58.25 1.03.4 1.38.51.58.18 1.1.15 1.52.09.46-.07 1.47-.6 1.68-1.17.21-.57.21-1.06.15-1.17-.07-.11-.23-.18-.48-.31z" fill="currentColor"/>
                        </svg>
                    </a>
                    <button type="button" class="ki-btn ki-btn-ghost" data-request-close>Not now</button>
                </div>
            </div>

            <div data-request-success hidden>
                <h2 class="text-2xl font-bold text-gray-900">We've got it.</h2>
                <p class="text-base text-gray-600 mt-3" data-request-success-text>We'll get back to you today.</p>
                <button type="button" class="ki-btn mt-6" data-request-close>Close</button>
            </div>
        </form>
    </div>
</dialog>
<style>
    #quote-request::backdrop { background: rgba(15, 23, 42, 0.55); }
</style>
<script>
    (function () {
        var dialog = document.getElementById('quote-request');
        var form = document.getElementById('quote-request-form');
        if (!dialog || !form || form.dataset.bound === '1') return;
        form.dataset.bound = '1';

        var packageInput = form.querySelector('[name="package"]');
        var label = document.getElementById('quote-request-label');
        var title = document.getElementById('quote-request-title');
        var fields = form.querySelector('[data-request-fields]');
        var success = form.querySelector('[data-request-success]');
        var successText = form.querySelector('[data-request-success-text]');
        var alertBox = form.querySelector('[data-request-alert]');
        var submit = form.querySelector('[type="submit"]');
        var serviceInput = form.querySelector('[name="services[]"]');
        var tierInput = form.querySelector('[name="tier"]');
        var serviceId = serviceInput ? serviceInput.value : '';
        var tier = tierInput ? tierInput.value : '';
        var serviceName = dialog.getAttribute('data-service-name') || '';
        var whatsapp = form.querySelector('[data-request-whatsapp]');
        var whatsappBase = whatsapp ? (whatsapp.getAttribute('data-whatsapp-base') || '') : '';

        function whatsappHref(subject) {
            if (!whatsappBase) return whatsapp ? whatsapp.getAttribute('href') : '';
            var text = 'Hi KAYISE IT — I would like a quote';
            if (subject) text += ' for ' + subject;
            text += '.';
            return whatsappBase + '?text=' + encodeURIComponent(text);
        }

        function showAlert(text) {
            if (!alertBox) return;
            alertBox.hidden = !text;
            alertBox.textContent = text || '';
        }

        function openFor(button) {
            var packageName = (button && button.getAttribute('data-package')) || '';
            var nextService = (button && button.getAttribute('data-service')) || serviceId;
            var nextName = (button && button.getAttribute('data-service-name')) || serviceName;
            form.reset();
            if (serviceInput) serviceInput.value = nextService;
            if (tierInput) tierInput.value = tier;
            if (packageInput) packageInput.value = packageName;
            if (label) label.textContent = packageName || nextName;
            if (title) title.textContent = packageName ? 'Request this package' : 'Request a quote';
            if (whatsapp && whatsappBase) whatsapp.href = whatsappHref(packageName || nextName);
            if (fields) fields.hidden = false;
            if (success) success.hidden = true;
            showAlert('');
            if (submit) {
                submit.disabled = false;
                submit.textContent = 'Send my request';
            }
            dialog.showModal();
            var name = form.querySelector('[name="name"]');
            if (name) name.focus();
        }

        document.querySelectorAll('[data-quote-request]').forEach(function (button) {
            button.addEventListener('click', function () {
                openFor(button);
            });
        });

        form.querySelectorAll('[data-request-close]').forEach(function (button) {
            button.addEventListener('click', function () {
                dialog.close();
            });
        });

        dialog.addEventListener('click', function (event) {
            if (event.target === dialog) dialog.close();
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            showAlert('');
            if (submit) {
                submit.disabled = true;
                submit.textContent = 'Sending…';
            }

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(form)
            }).then(function (response) {
                return response.json().then(function (data) {
                    return { ok: response.ok, status: response.status, data: data };
                }).catch(function () {
                    return { ok: false, status: response.status, data: {} };
                });
            }).then(function (result) {
                if (result.ok) {
                    if (successText) successText.textContent = (result.data && result.data.message) || "We'll get back to you today.";
                    if (fields) fields.hidden = true;
                    if (success) success.hidden = false;
                    return;
                }
                var errors = result.data && result.data.errors;
                var text = (result.data && result.data.message) || 'Something went wrong. Please try again.';
                if (errors) {
                    var firstKey = Object.keys(errors)[0];
                    if (firstKey && errors[firstKey] && errors[firstKey][0]) text = errors[firstKey][0];
                }
                showAlert(text);
                if (submit) {
                    submit.disabled = false;
                    submit.textContent = 'Send my request';
                }
            }).catch(function () {
                showAlert('Something went wrong. Please try again.');
                if (submit) {
                    submit.disabled = false;
                    submit.textContent = 'Send my request';
                }
            });
        });
    })();
</script>
