<x-app-layout>
    @section('meta')
    @php
    $metaTitle = "Privacy Policy (POPIA) | KAYISE IT";
    $metaDescription = "How KAYISE IT collects, uses, protects and shares personal information across website, training, and KAYISE OS under POPIA.";
    $metaKeywords = "Privacy Policy, POPIA, KAYISE IT, KAYISE OS, Data Protection, South Africa";
    @endphp
    @endsection

    <div class="bg-slate-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <div class="mb-10">
                <h1 class="text-3xl md:text-4xl font-bold text-slate-900">Privacy Policy</h1>
                <p class="mt-3 text-slate-600">
                    This Privacy Policy explains how <span class="font-semibold">KAYISE IT (Pty) Ltd</span>
                    (registration number <span class="font-semibold">2015/184122/07</span>) collects, uses, stores,
                    protects and shares personal information in accordance with the Protection of Personal Information
                    Act 4 of 2013 (<span class="font-semibold">POPIA</span>).
                </p>
                <p class="mt-2 text-sm text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                    Draft for attorney review — not legal advice. Do not treat as final until counsel has signed off.
                </p>
                <p class="mt-2 text-sm text-slate-500">Last updated: 12 November 2026</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 md:p-10 space-y-10">

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">1. Who we are</h2>
                    <p class="text-slate-700 leading-relaxed">
                        KAYISE IT is a South African IT company providing digital systems and automation, managed ICT and cybersecurity,
                        digital skills and talent programmes (including training and internships), and hosted products including
                        <span class="font-semibold">KAYISE OS</span>, related Ledger/Kit surfaces, CRM, and learning systems.
                    </p>
                    <p class="text-slate-700 leading-relaxed mt-3">
                        For website visitors, marketing leads, learners we enrol directly, and our own staff records,
                        KAYISE IT is the <span class="font-semibold">responsible party</span> under POPIA.
                        For customer-tenant data inside hosted products that the customer controls, the customer is
                        typically the responsible party and KAYISE IT acts as <span class="font-semibold">operator</span>
                        under our
                        <a href="{{ route('dpa') }}" class="text-blue-600 hover:underline">Data Processing Agreement</a>.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">2. Personal information we collect</h2>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li><span class="font-semibold">Identity and contact</span> — name, surname, ID/passport number where required (training, drone registration, KYC), email, phone, address.</li>
                        <li><span class="font-semibold">Account</span> — login identifiers, OTP/auth metadata, profile and company fields for website or desk accounts.</li>
                        <li><span class="font-semibold">Education and career</span> — qualifications, CVs, enrolment and certification data.</li>
                        <li><span class="font-semibold">Business / CRM</span> — customer and contact records, quotes, invoices, payment status.</li>
                        <li><span class="font-semibold">Payment</span> — billing details. Card numbers are processed by <span class="font-semibold">DPO PayGate</span> and are <span class="font-semibold">not stored</span> on KAYISE IT systems.</li>
                        <li><span class="font-semibold">Communications</span> — contact forms, email, WhatsApp, chatbot, support tickets.</li>
                        <li><span class="font-semibold">OS / product use</span> — tenant configuration, files you store, tender/bidder profile fields, project notes, tool and audit logs.</li>
                        <li><span class="font-semibold">Voice and AI</span> — microphone audio for voice sessions; prompts and drafts for agents; optional voice features as configured.</li>
                        <li><span class="font-semibold">Integrations you connect</span> — Google Calendar/Drive/Meet, LinkedIn, Microsoft/mail, Twilio WhatsApp content needed for the linked feature.</li>
                        <li><span class="font-semibold">Technical</span> — IP address, device/browser data, cookies, usage analytics, optional error telemetry (e.g. Sentry).</li>
                    </ul>
                    <p class="text-slate-700 leading-relaxed mt-3">We do not sell personal information.</p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">3. How and why we use information</h2>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li>Provide and manage services, training, internships, and hosted products;</li>
                        <li>Process orders, invoices and payments;</li>
                        <li>Respond to enquiries and provide support;</li>
                        <li>Register learners with accreditation bodies and issue certificates where applicable;</li>
                        <li>Operate AI features you enable (voice, drafting, document tools), with human confirmation for outbound actions where designed;</li>
                        <li>Secure systems, prevent abuse, and comply with law (tax, SETA, SACAA and similar);</li>
                        <li>Improve products and website experience;</li>
                        <li>Send service updates; send marketing only where consented or otherwise permitted by POPIA (you may opt out).</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">4. Lawful basis for processing</h2>
                    <p class="text-slate-700 leading-relaxed">
                        We rely on one or more of the following under POPIA: your consent; the conclusion or performance
                        of a contract; compliance with a legal obligation; or legitimate interests that do not override
                        your rights.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">5. Sharing and operators (subprocessors)</h2>
                    <p class="text-slate-700 leading-relaxed mb-3">We only share personal information with:</p>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li><span class="font-semibold">Operators / subprocessors</span> under confidentiality and security obligations (table below);</li>
                        <li><span class="font-semibold">Training and accreditation bodies</span> where required;</li>
                        <li><span class="font-semibold">Regulators and authorities</span> where required by law;</li>
                        <li><span class="font-semibold">Your organisation’s admins</span> for tenant data you place in hosted products.</li>
                    </ul>
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full text-sm text-left text-slate-700 border border-slate-200">
                            <thead class="bg-slate-50 text-slate-900">
                                <tr>
                                    <th class="px-3 py-2 border-b">Operator</th>
                                    <th class="px-3 py-2 border-b">Purpose</th>
                                    <th class="px-3 py-2 border-b">Typical region</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td class="px-3 py-2 border-b">Microsoft Azure</td><td class="px-3 py-2 border-b">Hosting KAYISE OS / API</td><td class="px-3 py-2 border-b">South Africa North (primary)</td></tr>
                                <tr><td class="px-3 py-2 border-b">DPO PayGate</td><td class="px-3 py-2 border-b">Card payment acquiring</td><td class="px-3 py-2 border-b">South Africa</td></tr>
                                <tr><td class="px-3 py-2 border-b">Google (Gemini / AI Studio)</td><td class="px-3 py-2 border-b">Voice and AI model processing</td><td class="px-3 py-2 border-b">Per Google</td></tr>
                                <tr><td class="px-3 py-2 border-b">Google (Workspace / OAuth)</td><td class="px-3 py-2 border-b">Calendar, Drive, Meet when connected</td><td class="px-3 py-2 border-b">Per Google</td></tr>
                                <tr><td class="px-3 py-2 border-b">Anthropic</td><td class="px-3 py-2 border-b">Email draft assistance when enabled</td><td class="px-3 py-2 border-b">Per Anthropic</td></tr>
                                <tr><td class="px-3 py-2 border-b">Twilio</td><td class="px-3 py-2 border-b">WhatsApp / messaging when enabled</td><td class="px-3 py-2 border-b">Per Twilio</td></tr>
                                <tr><td class="px-3 py-2 border-b">Sentry</td><td class="px-3 py-2 border-b">Error monitoring when enabled</td><td class="px-3 py-2 border-b">Per Sentry</td></tr>
                                <tr><td class="px-3 py-2">Internal Kayise systems</td><td class="px-3 py-2">Kit Accounting, Website CRM, LMIS</td><td class="px-3 py-2">Operated by Kayise</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="text-slate-700 leading-relaxed mt-3">
                        Where personal information is transferred outside South Africa, we ensure the recipient is
                        subject to a law, binding corporate rules or an agreement providing an adequate level of
                        protection as required by section 72 of POPIA.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">6. Cookies and analytics</h2>
                    <p class="text-slate-700 leading-relaxed">
                        Our website may use cookies and similar technologies, including Google Analytics and Google
                        reCAPTCHA, for security, measurement and improvement. We also set a first-party cookie
                        (ki_vid) so we can count visitors per day. That cookie stores a random id only — not your
                        name or email. We also keep the IP address of the visit for the site owner’s visitor report.
                        You can control cookies through your browser settings; some
                        features may not function if cookies are disabled.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">7. Security safeguards</h2>
                    <p class="text-slate-700 leading-relaxed">
                        In line with section 19 of POPIA, we take appropriate, reasonable technical and organisational
                        measures to protect personal information against loss, damage, unauthorised destruction and
                        unlawful access. These include encrypted connections (TLS), access controls and secure payment
                        processing. Should a data breach occur that compromises personal information, we will notify
                        the Information Regulator and affected data subjects as required by section 22 of POPIA.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">8. Retention of information</h2>
                    <p class="text-slate-700 leading-relaxed">
                        We retain personal information only for as long as necessary for the purposes collected, or as
                        required by law (for example tax or accreditation records). Thereafter it is securely deleted,
                        destroyed or de-identified. Tenant customer data follows the DPA and customer instructions after
                        account closure, subject to legal holds.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">9. Your rights as a data subject</h2>
                    <p class="text-slate-700 leading-relaxed mb-3">Under POPIA, you have the right to:</p>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li>Be notified when your personal information is collected or has been accessed unlawfully;</li>
                        <li>Request access to the personal information we hold about you;</li>
                        <li>Request correction or deletion of inaccurate, irrelevant, excessive, outdated or unlawfully obtained information;</li>
                        <li>Object to the processing of your personal information;</li>
                        <li>Object to direct marketing and withdraw consent at any time;</li>
                        <li>Not be subject to a decision based solely on automated processing that has legal effect;</li>
                        <li>Lodge a complaint with the Information Regulator.</li>
                    </ul>
                    <p class="text-slate-700 leading-relaxed mt-3">
                        To exercise any of these rights, contact our Information Officer below. Requests for access to
                        records may also engage the Promotion of Access to Information Act 2 of 2000 (PAIA).
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">10. Information Officer and contact details</h2>
                    <div class="text-slate-700 leading-relaxed space-y-1">
                        <p><span class="font-semibold">Information Officer:</span> {{ implode(', ', (array) $company['directors']) }}</p>
                        <p><span class="font-semibold">Company:</span> {{ $company['legal_name'] }} (Reg. No. {{ $company['registration'] }})</p>
                        <p><span class="font-semibold">VAT:</span> {{ $company['vat'] }}</p>
                        <p><span class="font-semibold">Address:</span> {{ $company['address'] }}</p>
                        <p><span class="font-semibold">Email:</span> <a href="mailto:{{ $company['email'] }}" class="text-blue-600 hover:underline">{{ $company['email'] }}</a></p>
                        <p><span class="font-semibold">Telephone:</span> <a href="{{ \App\Support\CompanyProfile::phoneHref() }}" class="text-blue-600 hover:underline">{{ $company['phone'] }}</a></p>
                    </div>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">11. The Information Regulator</h2>
                    <p class="text-slate-700 leading-relaxed">
                        If you believe we have processed your personal information unlawfully, you may lodge a complaint
                        with the Information Regulator (South Africa):
                    </p>
                    <div class="text-slate-700 leading-relaxed mt-3 space-y-1">
                        <p><span class="font-semibold">Address:</span> JD House, 27 Stiemens Street, Braamfontein, Johannesburg, 2001</p>
                        <p><span class="font-semibold">Email:</span> <a href="mailto:POPIAComplaints@inforegulator.org.za" class="text-blue-600 hover:underline">POPIAComplaints@inforegulator.org.za</a></p>
                        <p><span class="font-semibold">Website:</span> <a href="https://inforegulator.org.za" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:underline">inforegulator.org.za</a></p>
                    </div>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">12. Changes to this policy</h2>
                    <p class="text-slate-700 leading-relaxed">
                        We may update this Privacy Policy from time to time. The latest version will always be published
                        on this page with the date of the last update. See also our
                        <a href="{{ route('terms') }}" class="text-blue-600 hover:underline">Terms of Service</a>,
                        <a href="{{ route('refund') }}" class="text-blue-600 hover:underline">Refund Policy</a>,
                        <a href="{{ route('dpa') }}" class="text-blue-600 hover:underline">DPA</a> and
                        <a href="{{ route('msa') }}" class="text-blue-600 hover:underline">MSA</a>.
                    </p>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>
