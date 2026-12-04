<x-app-layout>
    @section('meta')
    @php
    $metaTitle = "Terms of Service | KAYISE IT";
    $metaDescription = "Terms of Service for KAYISE IT (Pty) Ltd — website, training, professional services, and KAYISE OS.";
    $metaKeywords = "Terms of Service, KAYISE IT, KAYISE OS, PayGate, South Africa";
    @endphp
    @endsection

    <div class="bg-slate-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <div class="mb-10">
                <h1 class="text-3xl md:text-4xl font-bold text-slate-900">Terms of Service</h1>
                <p class="mt-3 text-slate-600">
                    These Terms govern access to and use of products and services offered by
                    <span class="font-semibold">KAYISE IT (Pty) Ltd</span>
                    (registration number <span class="font-semibold">2015/184122/07</span>, VAT <span class="font-semibold">4450296860</span>).
                </p>
                <p class="mt-2 text-sm text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                    Draft for attorney review — not legal advice. Do not treat as final until counsel has signed off.
                </p>
                <p class="mt-2 text-sm text-slate-500">Last updated: 12 November 2026</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 md:p-10 space-y-10">

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">1. What these Terms cover</h2>
                    <p class="text-slate-700 leading-relaxed mb-3">Services include:</p>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li>the website at kayiseit.com and related online purchases;</li>
                        <li>training, internships, and skills programmes;</li>
                        <li>professional services and custom software work;</li>
                        <li><span class="font-semibold">KAYISE OS</span> (desktop, phone-width desk, mobile apps, voice, agents) and hosted environments;</li>
                        <li>related accounting, CRM, and learning surfaces Kayise operates or sells (including Kit Accounting / Ledger and LMIS where provided by Kayise).</li>
                    </ul>
                    <p class="text-slate-700 leading-relaxed mt-3">
                        By accessing our website, creating an account, purchasing, or using any Service, you agree to these Terms and to our
                        <a href="{{ route('privacy') }}" class="text-blue-600 hover:underline">Privacy Policy</a>,
                        <a href="{{ route('refund') }}" class="text-blue-600 hover:underline">Refund Policy</a>, and
                        (where you buy B2B hosted services under a signed order) the
                        <a href="{{ route('msa') }}" class="text-blue-600 hover:underline">Master Service Agreement</a>.
                        If you use Services on behalf of a company, you represent that you have authority to bind that company.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">2. Accounts and eligibility</h2>
                    <p class="text-slate-700 leading-relaxed">
                        You must provide accurate registration details and keep credentials confidential. You are responsible
                        for activity under your accounts. We may suspend accounts for security risk, non-payment, or material breach.
                        Website and card checkout offerings may be limited to South African clients where stated at purchase.
                        Hosted OS and enterprise Services may be offered elsewhere under an Order and MSA.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">3. Orders, fees, and payment</h2>
                    <p class="text-slate-700 leading-relaxed mb-3">
                        Fees are as stated on the Order, invoice, or checkout page. Unless otherwise stated, amounts are in
                        <span class="font-semibold">South African Rand (ZAR)</span> and exclusive of VAT where VAT applies.
                    </p>
                    <p class="text-slate-700 leading-relaxed mb-3"><span class="font-semibold">Payment methods:</span></p>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li>Visa, Mastercard, Diners, or American Express via <span class="font-semibold">DPO PayGate</span>; and/or</li>
                        <li>electronic funds transfer (EFT) / bank transfer into the Kayise bank account as stated on the invoice.</li>
                    </ul>
                    <p class="text-slate-700 leading-relaxed mt-3">
                        Card transactions are acquired for Kayise via <span class="font-semibold">PayGate (Pty) Ltd / DPO PayGate</span>.
                        Card details are entered on PayGate’s secure site and are <span class="font-semibold">not stored</span> on Kayise systems.
                        Customer account details are stored separately from card details. The merchant outlet country is South Africa;
                        transaction currency is ZAR. Users may review PayGate’s security policy at
                        <a href="https://www.paygate.co.za" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:underline">www.paygate.co.za</a>.
                    </p>
                    <p class="text-slate-700 leading-relaxed mt-3">
                        Kayise is responsible for the transaction with you for goods and services sold on our website, including
                        customer support and dispute resolution for those sales, subject to these Terms and the Refund Policy.
                        Late payment may result in suspension of hosted Services after notice.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">4. Delivery</h2>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li><span class="font-semibold">Training / bookings:</span> processed within a reasonable time (typically within 7 days of payment) with confirmation by booking or enrolment reference.</li>
                        <li><span class="font-semibold">Hosted software (including KAYISE OS):</span> access credentials or tenant provisioning as described in the Order.</li>
                        <li><span class="font-semibold">Professional services:</span> milestones and delivery as set in the SOW.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">5. Acceptable use</h2>
                    <p class="text-slate-700 leading-relaxed mb-3">You may not use the Services to:</p>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li>violate law (including POPIA, spam, fraud, or IP infringement);</li>
                        <li>probe, attack, or overload systems without written authorisation;</li>
                        <li>upload malware or attempt to bypass security or billing;</li>
                        <li>resell or white-label Services except as expressly allowed in an Order;</li>
                        <li>use AI Features to send messages, commit funds, or alter books without a human confirmation where the product requires it;</li>
                        <li>submit Customer Data you are not lawfully entitled to process.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">6. AI Features and agents</h2>
                    <p class="text-slate-700 leading-relaxed">
                        AI Features assist; they do not replace your judgement. Outbound email, WhatsApp, calendar invites with guests,
                        and similar external actions require <span class="font-semibold">human confirm</span> where the product provides a confirm step.
                        Voice and agents must not invent invoices, quotes, balances, or customer facts; financial figures come from connected books/APIs.
                        You remain responsible for reviewing AI drafts before they leave your organisation.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">7. Customer Data and privacy</h2>
                    <p class="text-slate-700 leading-relaxed">
                        Our processing of personal information is described in the
                        <a href="{{ route('privacy') }}" class="text-blue-600 hover:underline">Privacy Policy</a>.
                        Where we process Customer Data on your behalf as an operator/processor, the
                        <a href="{{ route('dpa') }}" class="text-blue-600 hover:underline">Data Processing Agreement</a> applies.
                        You warrant that you have a lawful basis to provide Customer Data to us.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">8. Intellectual property</h2>
                    <p class="text-slate-700 leading-relaxed">
                        Kayise and its licensors own the Services, software, branding, and documentation. You receive a limited,
                        non-exclusive, non-transferable right to use the Services for your internal business purposes for the
                        subscription or engagement term. You retain ownership of Customer Data and grant Kayise a licence to host,
                        process, and display it solely to provide and secure the Services.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">9. Refunds</h2>
                    <p class="text-slate-700 leading-relaxed">
                        Refunds are governed by the standalone
                        <a href="{{ route('refund') }}" class="text-blue-600 hover:underline">Refund Policy</a>.
                        In summary: unused digital/card purchases may be refunded within 14 days; training has start-date rules;
                        professional services already delivered are non-refundable; hosted subscriptions generally run to period end
                        unless Kayise is in material breach.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">10. Warranties and disclaimer</h2>
                    <p class="text-slate-700 leading-relaxed">
                        We provide Services with reasonable skill and care. Except as expressly stated in an MSA or SOW,
                        Services are provided <span class="font-semibold">as available</span>. We do not warrant uninterrupted
                        or error-free operation, or that AI Features will be accurate or complete. Nothing in these Terms
                        excludes liability that cannot be excluded under South African law.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">11. Limitation of liability</h2>
                    <p class="text-slate-700 leading-relaxed">
                        To the maximum extent permitted by law: Kayise’s total aggregate liability arising out of or related to
                        the Services in any twelve-month period is limited to the
                        <span class="font-semibold">fees you paid to Kayise for the affected Service in that period</span>;
                        Kayise is not liable for indirect, consequential, incidental, special, or punitive damages, or for lost
                        profits, revenue, goodwill, or data. Enterprise customers under an MSA may have service credits as the
                        exclusive remedy for uptime shortfalls.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">12. Indemnity, suspension, and termination</h2>
                    <p class="text-slate-700 leading-relaxed">
                        You will indemnify Kayise against claims arising from your Customer Data, your unlawful instructions,
                        or your misuse of the Services, except to the extent caused by Kayise’s gross negligence or wilful misconduct.
                        We may suspend Services for non-payment, security risk, or material breach. On termination, access to
                        hosted Services ends; we will make Customer Data available for export for a reasonable period where
                        technically feasible, then delete or de-identify it per the Privacy Policy and DPA, subject to legal retention.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">13. Changes</h2>
                    <p class="text-slate-700 leading-relaxed">
                        We may update these Terms by publishing a new version on this page. Material changes for paying
                        subscribers will be notified by email or in-product notice where practical. Continued use after the
                        effective date constitutes acceptance, except where an MSA requires signed amendment.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">14. Governing law and company details</h2>
                    <p class="text-slate-700 leading-relaxed mb-3">
                        These Terms are governed by the laws of the <span class="font-semibold">Republic of South Africa</span>.
                        {{ $company['name'] }} chooses as its <em>domicilium citandi et executandi</em>:
                        {{ $company['address'] }}.
                    </p>
                    <div class="text-slate-700 leading-relaxed space-y-1">
                        <p><span class="font-semibold">Company:</span> {{ $company['legal_name'] }}</p>
                        <p><span class="font-semibold">Registration:</span> {{ $company['registration'] }}</p>
                        <p><span class="font-semibold">VAT:</span> {{ $company['vat'] }}</p>
                        <p><span class="font-semibold">Director:</span> {{ implode(', ', (array) $company['directors']) }}</p>
                        <p><span class="font-semibold">Email:</span> <a href="mailto:{{ $company['email'] }}" class="text-blue-600 hover:underline">{{ $company['email'] }}</a></p>
                        <p><span class="font-semibold">Telephone:</span> <a href="{{ \App\Support\CompanyProfile::phoneHref() }}" class="text-blue-600 hover:underline">{{ $company['phone'] }}</a></p>
                    </div>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>
