@php
    $whatsappDisplay = \App\Models\SiteSetting::displayedWhatsappNumber();
    $whatsappDigits = null;
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
            $whatsappDigits = \App\Models\SiteSetting::current()->whatsappDigits();
        }
    } catch (\Throwable $e) {
        $whatsappDigits = null;
    }
    $whatsappBase = $whatsappDigits ? 'https://wa.me/'.$whatsappDigits : route('whatsapp');
    $mapsQuery = urlencode((string) ($company['address'] ?? ''));
    $mapsLink = $mapsQuery !== ''
        ? 'https://www.google.com/maps/search/?api=1&query='.$mapsQuery
        : 'https://maps.app.goo.gl/PANTYMHfVkWBoKSp7';
    $mapsEmbed = $mapsQuery !== ''
        ? 'https://maps.google.com/maps?q='.$mapsQuery.'&z=16&output=embed'
        : 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3601.9765050913793!2d30.97354507517308!3d-25.472459977534736!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1ee84a10007ca0ff%3A0xf2ea30366dcc9afa!2s39%20Brown%20St%2C%20Mbombela%2C%201201!5e0!3m2!1sen!2sza!4v1683621767634!5m2!1sen!2sza';
@endphp
<x-app-layout
    title="Contact {{ $company['name'] }} | {{ $company['city'] }}"
    description="Connect with {{ $company['name'] }} in {{ $company['city'] }}. Call {{ $company['phone'] }}, {{ $whatsappDisplay ? 'WhatsApp '.$whatsappDisplay : 'WhatsApp' }}, or email {{ $company['email'] }}."
    keywords="{{ $company['name'] }} contact, {{ $company['city'] }}, IT support, WhatsApp"
>
    @php
        $ref = request('ref');
        $refLabel = $ref ? \Illuminate\Support\Str::of($ref)->replace('-', ' ')->title() : null;
    @endphp

    <x-page-header
        title="Contact Us"
        subtitle="Get in Touch"
        description="Partner with {{ $company['name'] }} for practical, future-focused technology solutions and responsive support."
        hero-id="contact-hero-new"
        background-image="images/banner/contact.png"
        height="h-96" />

    <section id="contact-info" class="bg-white">
        <div class="container mx-auto max-w-screen-xl ki-page ki-contact">
            @if (session('success'))
                <div class="rounded border border-green-300 bg-green-50 px-4 py-3 text-green-800" role="status">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="rounded border border-red-300 bg-red-50 px-4 py-3 text-red-800" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <div id="office-status" class="ki-contact-status" role="status" aria-live="polite">
                <span class="ki-contact-dot" aria-hidden="true"></span>
                <div class="ki-contact-status-copy">
                    <strong id="office-status-text">Checking office hours…</strong>
                    <span id="office-status-detail">Monday to Friday, 08:00–17:00 SAST.</span>
                </div>
                <p class="ki-contact-hours">Mon–Fri · 08:00–17:00</p>
            </div>

            <div class="ki-contact-channels">
                <a href="{{ \App\Support\CompanyProfile::phoneHref() }}" class="ki-contact-channel">
                    <span class="ki-contact-channel-label">Call</span>
                    <span class="ki-contact-channel-value">{{ $company['phone'] }}</span>
                    <span class="ki-contact-channel-hint" id="contact-call-hint">Talk to the office</span>
                </a>
                <a
                    id="contact-whatsapp"
                    href="{{ $whatsappBase }}"
                    data-base="{{ $whatsappBase }}"
                    data-company="{{ $company['name'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="ki-contact-channel"
                >
                    <span class="ki-contact-channel-label">WhatsApp</span>
                    <span class="ki-contact-channel-value">{{ $whatsappDisplay ?: 'Message us' }}</span>
                    <span class="ki-contact-channel-hint" id="contact-whatsapp-hint">Opens a chat with the team</span>
                </a>
                <a href="mailto:{{ $company['email'] }}" class="ki-contact-channel">
                    <span class="ki-contact-channel-label">Email</span>
                    <span class="ki-contact-channel-value">{{ $company['email'] }}</span>
                    <span class="ki-contact-channel-hint">We reply from this address</span>
                </a>
                <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="ki-contact-channel">
                    <span class="ki-contact-channel-label">Visit</span>
                    <span class="ki-contact-channel-value">{{ $company['address'] }}</span>
                    <span class="ki-contact-channel-hint">Open directions</span>
                </a>
            </div>

            <div class="ki-contact-layout">
                <article id="contact-form" class="ki-card">
                    @if ($refLabel)
                        <p class="text-sm text-slate-700 mb-4">
                            Enquiry about: <span class="font-semibold text-slate-900">{{ $refLabel }}</span>
                        </p>
                    @endif
                    @include('components.contact-form')
                </article>

                <aside class="ki-stack ki-contact-aside">
                    <div class="ki-contact-map">
                        <iframe
                            title="{{ $company['name'] }} office on Google Maps"
                            src="{{ $mapsEmbed }}"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <div>
                        <p class="ki-kicker ki-kicker-left">Social</p>
                        <div class="ki-contact-social">
                            <a href="https://www.facebook.com/KAYISEIT?mibextid=ZbWKwL" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="https://instagram.com/kayiseit?igshid=ZDdkNTZiNTM=" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                            </a>
                            <a href="https://www.linkedin.com/company/kayise-it/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            </a>
                            <a href="https://www.youtube.com/channel/UCrAixDqFR92LBqC7OBF3Eqw" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <script>
        (function () {
            const root = document.getElementById('office-status');
            const heading = document.getElementById('office-status-text');
            const detail = document.getElementById('office-status-detail');
            const callHint = document.getElementById('contact-call-hint');
            if (!root || !heading || !detail) return;

            const weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            const dayName = {
                Mon: 'Monday',
                Tue: 'Tuesday',
                Wed: 'Wednesday',
                Thu: 'Thursday',
                Fri: 'Friday'
            };
            const openAt = 8 * 60;
            const closeAt = 17 * 60;

            function johannesburg(date) {
                const parts = {};
                new Intl.DateTimeFormat('en-GB', {
                    timeZone: 'Africa/Johannesburg',
                    weekday: 'short',
                    hour: '2-digit',
                    minute: '2-digit',
                    hourCycle: 'h23'
                }).formatToParts(date).forEach(function (part) {
                    parts[part.type] = part.value;
                });
                return {
                    day: parts.weekday,
                    minutes: Number(parts.hour) * 60 + Number(parts.minute),
                    clock: parts.hour + ':' + parts.minute
                };
            }

            function nextOpen(day, minutes) {
                if (dayName[day] && minutes < openAt) {
                    return 'today at 08:00';
                }
                const index = weekdays.indexOf(day);
                for (let step = 1; step <= 7; step++) {
                    const name = weekdays[(index + step) % 7];
                    if (dayName[name]) {
                        return dayName[name] + ' at 08:00';
                    }
                }
                return 'Monday at 08:00';
            }

            function paint() {
                const now = johannesburg(new Date());
                const open = Boolean(dayName[now.day]) && now.minutes >= openAt && now.minutes < closeAt;
                root.classList.toggle('is-closed', !open);
                if (open) {
                    heading.textContent = 'Office is open · ' + now.clock + ' SAST';
                    detail.textContent = 'Call or send a message. We are at the desk until 17:00.';
                    if (callHint) callHint.textContent = 'We can take the call now';
                } else {
                    heading.textContent = 'Office is closed · ' + now.clock + ' SAST';
                    detail.textContent = 'We open ' + nextOpen(now.day, now.minutes) + ' SAST. A message still reaches the team.';
                    if (callHint) callHint.textContent = 'Opens ' + nextOpen(now.day, now.minutes);
                }
            }

            paint();
            window.setInterval(paint, 30000);
        })();
    </script>
</x-app-layout>
