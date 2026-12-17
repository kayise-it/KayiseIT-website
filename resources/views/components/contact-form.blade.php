@php
    $selectedServices = array_map('strval', (array) old('services', request('services', [])));
    $packageRef = trim((string) request('package', ''));
    $ref = trim((string) request('ref', ''));
    $defaultSubject = old('subject');
    if ($defaultSubject === null) {
        if (request()->filled('subject')) {
            $defaultSubject = (string) request('subject');
        } elseif ($packageRef !== '') {
            $defaultSubject = 'Package request: '.$packageRef;
        } elseif ($ref !== '' && str_starts_with($ref, 'case')) {
            $defaultSubject = 'Case study: '.$ref;
        } elseif ($ref !== '') {
            $defaultSubject = 'Service enquiry: '.$ref;
        } else {
            $defaultSubject = '';
        }
    }
    $baseSubject = $defaultSubject;
@endphp

<div id="contact-success" class="ki-contact-success" hidden>
    <p class="ki-kicker ki-kicker-left">Message sent</p>
    <h2 class="ki-card-title">We have it.</h2>
    <p class="ki-card-body" id="contact-success-text">Your message has been sent.</p>
    <button type="button" class="ki-btn" id="contact-again">Send another message</button>
</div>

<form action="{{ route('contactsubmit') }}" method="post" id="contactForm">
    @csrf
    <div id="contact-alert" class="ki-contact-alert" hidden role="alert"></div>

    <div id="contact-fields">
        <p class="ki-kicker ki-kicker-left">Write to us</p>
        <h2 class="ki-card-title">Tell us what you need</h2>
        <p class="ki-card-body">Choose the services that apply. The subject and the WhatsApp chat follow that choice, and the message is sent without leaving this page.</p>

        @if (($services ?? collect())->isNotEmpty())
            <fieldset class="ki-stack-tight">
                <legend class="text-sm font-semibold text-slate-900">Which services can we help with?</legend>
                <div class="ki-contact-chips">
                    @foreach ($services as $service)
                        <label class="ki-contact-chip" for="service-{{ $service->id }}">
                            <input
                                type="checkbox"
                                name="services[]"
                                value="{{ $service->service_id }}"
                                id="service-{{ $service->id }}"
                                data-name="{{ $service->name }}"
                                @checked(in_array((string) $service->service_id, $selectedServices, true))>
                            <span>{{ $service->name }}</span>
                        </label>
                    @endforeach
                </div>
                <p id="contact-live" class="ki-contact-live" aria-live="polite">Choose a service, or describe what you need in the message.</p>
            </fieldset>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
            <div>
                <label for="name" class="block font-medium text-sm text-gray-700">Your name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="255" autocomplete="name" class="form-input mt-2 block w-full sm:text-sm sm:leading-5" placeholder="Your name" required>
            </div>
            <div>
                <label for="email" class="block font-medium text-sm text-gray-700">Your email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" class="form-input mt-2 block w-full sm:text-sm sm:leading-5" placeholder="Your email" required>
            </div>
        </div>

        <div class="mt-4">
            <label for="subject" class="block font-medium text-sm text-gray-700">Subject</label>
            <input type="text" id="subject" name="subject" value="{{ $baseSubject }}" maxlength="255" data-base="{{ $baseSubject }}" class="form-input mt-2 block w-full sm:text-sm sm:leading-5" placeholder="Subject" required>
            <p id="subject-hint" class="ki-contact-hint" hidden>Filled from the services you picked. Edit it if you want a different subject.</p>
        </div>
        <div class="mt-4">
            <label for="message" class="block font-medium text-sm text-gray-700">Message</label>
            <textarea id="message" name="message" maxlength="4000" class="form-textarea mt-2 block w-full sm:text-sm sm:leading-5" rows="6" placeholder="What should we help with?" required>{{ old('message') }}</textarea>
            <p id="message-count" class="ki-contact-count">0 / 4,000</p>
        </div>
        <div>
            <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
            <x-input-error :messages="$errors->get('g-recaptcha-response')" class="mt-2" />
            @if ($errors->any() && ! $errors->has('g-recaptcha-response'))
                <div class="ki-contact-alert mt-4" role="alert">Check the highlighted fields and send the message again.</div>
            @endif
        </div>
        <div class="mt-6">
            <button type="submit" class="ki-btn" id="contact-submit">Send message</button>
        </div>
    </div>
</form>

<script>
    (function () {
        const form = document.getElementById('contactForm');
        if (!form || form.dataset.bound === '1') return;
        form.dataset.bound = '1';

        const fields = document.getElementById('contact-fields');
        const success = document.getElementById('contact-success');
        const successText = document.getElementById('contact-success-text');
        const again = document.getElementById('contact-again');
        const alertBox = document.getElementById('contact-alert');
        const subject = document.getElementById('subject');
        const subjectHint = document.getElementById('subject-hint');
        const message = document.getElementById('message');
        const counter = document.getElementById('message-count');
        const live = document.getElementById('contact-live');
        const submit = document.getElementById('contact-submit');
        const whatsapp = document.getElementById('contact-whatsapp');
        const whatsappHint = document.getElementById('contact-whatsapp-hint');
        let subjectTouched = subject && subject.value.trim() !== '';

        function selected() {
            return Array.from(form.querySelectorAll('input[name="services[]"]:checked'));
        }

        function names() {
            return selected().map(function (input) {
                return input.getAttribute('data-name') || '';
            }).filter(Boolean);
        }

        function listLabel(items) {
            if (items.length === 1) return items[0];
            return items.slice(0, -1).join(', ') + ' and ' + items[items.length - 1];
        }

        function showAlert(text) {
            if (!alertBox) return;
            alertBox.hidden = !text;
            alertBox.textContent = text || '';
        }

        function clearFieldErrors() {
            form.querySelectorAll('.ki-field-error').forEach(function (node) {
                node.remove();
            });
        }

        function showFieldErrors(errors) {
            clearFieldErrors();
            const general = [];
            Object.keys(errors || {}).forEach(function (key) {
                const messages = errors[key];
                const text = Array.isArray(messages) ? messages[0] : String(messages);
                const fieldName = key.indexOf('.') === -1 ? key : key.split('.')[0] + '[]';
                const field = form.querySelector('[name="' + fieldName + '"]');
                if (!field || key === 'g-recaptcha-response') {
                    general.push(text);
                    return;
                }
                const note = document.createElement('p');
                note.className = 'ki-field-error';
                note.textContent = text;
                field.insertAdjacentElement('afterend', note);
                field.setAttribute('aria-invalid', 'true');
            });
            showAlert(general[0] || '');
        }

        function syncEnquiry() {
            const picked = names();
            if (live) {
                if (picked.length === 0) {
                    live.textContent = 'Choose a service, or describe what you need in the message.';
                } else {
                    live.innerHTML = 'This enquiry is about <strong></strong>.';
                    live.querySelector('strong').textContent = listLabel(picked);
                }
            }
            if (subject && !subjectTouched) {
                subject.value = picked.length ? picked.join(' · ') : (subject.getAttribute('data-base') || '');
            }
            if (subjectHint) {
                subjectHint.hidden = !(picked.length && !subjectTouched);
            }
            if (!whatsapp) return;
            const base = whatsapp.getAttribute('data-base') || whatsapp.href;
            if (base.indexOf('wa.me') === -1) {
                if (whatsappHint) whatsappHint.textContent = 'Opens a chat with the team';
                return;
            }
            if (picked.length === 0) {
                whatsapp.href = base;
                if (whatsappHint) whatsappHint.textContent = 'Opens a chat with the team';
                return;
            }
            const company = whatsapp.getAttribute('data-company') || 'the team';
            const text = 'Hello ' + company + ', I would like to talk about ' + listLabel(picked) + '.';
            whatsapp.href = base + '?text=' + encodeURIComponent(text);
            if (whatsappHint) {
                whatsappHint.textContent = picked.length === 1
                    ? 'Chat about ' + picked[0]
                    : 'Chat about ' + picked.length + ' services';
            }
        }

        function paintCount() {
            if (!message || !counter) return;
            const length = message.value.length;
            counter.textContent = length.toLocaleString('en-GB') + ' / 4,000';
            counter.classList.toggle('is-near', length > 3600);
        }

        function setBusy(busy) {
            if (!submit) return;
            submit.disabled = busy;
            submit.textContent = busy ? 'Sending…' : 'Send message';
        }

        function showSuccess(text) {
            if (successText) successText.textContent = text || 'Your message has been sent.';
            if (fields) fields.hidden = true;
            if (success) success.hidden = false;
            showAlert('');
        }

        if (subject) {
            subject.addEventListener('input', function () {
                subjectTouched = true;
                if (subjectHint) subjectHint.hidden = true;
            });
        }

        form.querySelectorAll('input[name="services[]"]').forEach(function (input) {
            input.addEventListener('change', syncEnquiry);
        });

        if (message) message.addEventListener('input', paintCount);

        if (again) {
            again.addEventListener('click', function () {
                form.reset();
                subjectTouched = false;
                if (subject) subject.value = subject.getAttribute('data-base') || '';
                if (fields) fields.hidden = false;
                if (success) success.hidden = true;
                clearFieldErrors();
                syncEnquiry();
                paintCount();
                const name = document.getElementById('name');
                if (name) name.focus();
            });
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            clearFieldErrors();
            showAlert('');
            if (typeof grecaptcha === 'undefined') {
                showAlert('The form could not be verified. Refresh the page and try again.');
                return;
            }
            setBusy(true);
            grecaptcha.ready(function () {
                grecaptcha.execute(@json(config('services.recaptcha.site_key')), {
                    action: 'contactsubmit'
                }).then(function (token) {
                    document.getElementById('g-recaptcha-response').value = token;
                    return fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new FormData(form)
                    });
                }).then(function (response) {
                    if (!response) return;
                    return response.json().catch(function () {
                        return {};
                    }).then(function (payload) {
                        if (response.ok) {
                            showSuccess(payload.message);
                            return;
                        }
                        if (response.status === 422 && payload.errors) {
                            showFieldErrors(payload.errors);
                            return;
                        }
                        if (response.status === 429) {
                            showAlert('Too many messages from this network. Wait a minute and try again.');
                            return;
                        }
                        if (response.status === 419) {
                            showAlert('This page has been open for a while. Refresh it and send the message again.');
                            return;
                        }
                        showAlert(payload.message || 'We could not send that just now. Call or email us instead.');
                    });
                }).catch(function () {
                    showAlert('We could not reach the server. Check your connection and try again.');
                }).then(function () {
                    setBusy(false);
                });
            });
        });

        syncEnquiry();
        paintCount();
    })();
</script>
