<x-app-layout>
    @section('meta')
    @php
    $metaTitle = "Master Service Agreement (MSA) | KAYISE IT";
    $metaDescription = "Master Service Agreement and SLA for KAYISE IT B2B hosted services including KAYISE OS.";
    $metaKeywords = "MSA, Master Service Agreement, SLA, KAYISE IT, KAYISE OS";
    @endphp
    @endsection

    <div class="bg-slate-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <div class="mb-10">
                <h1 class="text-3xl md:text-4xl font-bold text-slate-900">Master Service Agreement</h1>
                <p class="mt-3 text-slate-600">
                    This MSA governs B2B supply of hosted and related Services by
                    <span class="font-semibold">KAYISE IT (Pty) Ltd</span> to the customer named on an Order Form,
                    quote acceptance, or signed cover page.
                </p>
                <p class="mt-2 text-sm text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                    Draft for attorney review — not legal advice. Do not treat as final until counsel has signed off.
                </p>
                <p class="mt-2 text-sm text-slate-500">Last updated: 12 November 2026</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 md:p-10 space-y-10">

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">1. Order of precedence</h2>
                    <p class="text-slate-700 leading-relaxed">
                        MSA &gt; Order / SOW &gt;
                        <a href="{{ route('terms') }}" class="text-blue-600 hover:underline">Terms of Service</a>
                        &gt; marketing materials. Data protection:
                        <a href="{{ route('dpa') }}" class="text-blue-600 hover:underline">DPA</a>.
                        Refunds:
                        <a href="{{ route('refund') }}" class="text-blue-600 hover:underline">Refund Policy</a>.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">2. Services, term, and fees</h2>
                    <p class="text-slate-700 leading-relaxed mb-3">
                        Kayise will provide the Services described in each Order. The MSA starts on the Effective Date of
                        the first Order. Subscriptions renew for successive periods equal to the prior term unless either
                        party gives notice of non-renewal at least <span class="font-semibold">30 days</span> before period end
                        (or as stated on the Order).
                    </p>
                    <p class="text-slate-700 leading-relaxed">
                        Fees are as on the Order, typically ZAR exclusive of VAT. Invoices are due within
                        <span class="font-semibold">14 days</span> of invoice date (or as on the Order). Late amounts may
                        trigger suspension after written notice.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">3. Customer responsibilities</h2>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li>Use Services lawfully and per acceptable-use rules in the Terms;</li>
                        <li>Maintain backups of Customer Data needed outside Kayise backups;</li>
                        <li>Manage user access and connected integrations;</li>
                        <li>Ensure <span class="font-semibold">human confirmation</span> for outbound agent actions where the product requires it;</li>
                        <li>Not rely on AI output as sole basis for legal, financial, or compliance decisions without review.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">4. Support and SLA</h2>
                    <p class="text-slate-700 leading-relaxed mb-3">
                        Support hours: <span class="font-semibold">Monday–Friday 08:00–17:00 SAST</span>, excluding SA public holidays.
                        Channel: <a href="mailto:{{ $company['email'] }}" class="text-blue-600 hover:underline">{{ $company['email'] }}</a>
                        or as named on the Order.
                    </p>
                    <div class="overflow-x-auto mb-4">
                        <table class="min-w-full text-sm text-left text-slate-700 border border-slate-200">
                            <thead class="bg-slate-50 text-slate-900">
                                <tr>
                                    <th class="px-3 py-2 border-b">Priority</th>
                                    <th class="px-3 py-2 border-b">Definition</th>
                                    <th class="px-3 py-2 border-b">First response</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="px-3 py-2 border-b font-semibold">P1</td>
                                    <td class="px-3 py-2 border-b">Critical outage — hosted Service substantially unavailable for all Customer users</td>
                                    <td class="px-3 py-2 border-b"><span class="font-semibold">4 hours</span> within support hours</td>
                                </tr>
                                <tr>
                                    <td class="px-3 py-2 border-b font-semibold">P2</td>
                                    <td class="px-3 py-2 border-b">Major degradation — significant feature broken; workaround limited</td>
                                    <td class="px-3 py-2 border-b"><span class="font-semibold">1 business day</span></td>
                                </tr>
                                <tr>
                                    <td class="px-3 py-2 font-semibold">P3</td>
                                    <td class="px-3 py-2">Minor issue or question</td>
                                    <td class="px-3 py-2"><span class="font-semibold">3 business days</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="text-slate-700 leading-relaxed mb-3">
                        For hosted KAYISE OS production environments under a paid subscription, Kayise targets
                        <span class="font-semibold">99.5%</span> monthly uptime, excluding announced maintenance,
                        Customer-caused issues, third-party network/AI provider failures beyond Kayise’s reasonable control,
                        and force majeure.
                    </p>
                    <p class="text-slate-700 leading-relaxed">
                        If monthly uptime falls below 99.5% for reasons within Kayise’s responsibility, Customer may request
                        a <span class="font-semibold">service credit</span> of up to <span class="font-semibold">10%</span>
                        of that month’s subscription fees for the affected Service, by written claim within 30 days after
                        month end. Credits are the exclusive remedy for uptime shortfalls unless caused by Kayise’s gross
                        negligence or wilful misconduct. Credits apply to future invoices (not cash refunds).
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">5. Data protection and IP</h2>
                    <p class="text-slate-700 leading-relaxed mb-3">
                        The <a href="{{ route('dpa') }}" class="text-blue-600 hover:underline">DPA</a> is incorporated.
                        Each party will comply with POPIA (and GDPR where applicable to it).
                    </p>
                    <p class="text-slate-700 leading-relaxed">
                        Kayise retains all IP in the Services. Customer retains Customer Data. Upon full payment, Customer
                        owns deliverables expressly assigned in a SOW; Kayise retains background IP and reusable frameworks
                        unless the SOW assigns them.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">6. Limitation of liability</h2>
                    <p class="text-slate-700 leading-relaxed">
                        Subject to non-excludable law: neither party is liable for indirect, consequential, special,
                        incidental, or punitive damages, or lost profits/revenue/goodwill/data. Each party’s aggregate
                        liability under this MSA in any rolling 12 months is capped at
                        <span class="font-semibold">fees paid or payable by Customer to Kayise under the affected Order(s) in that period</span>.
                        Caps do not apply to Customer’s payment obligations; confidentiality breaches; IP infringement
                        indemnity; fraud or wilful misconduct; or liability that cannot be limited by law.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">7. Suspension and termination</h2>
                    <p class="text-slate-700 leading-relaxed">
                        Kayise may suspend for non-payment, security risk, or material breach. Either party may terminate
                        an Order for material breach uncured within <span class="font-semibold">30 days</span> of written
                        notice (or <span class="font-semibold">10 days</span> for non-payment). On termination, Customer
                        must stop using Services; Kayise will assist with data export per the DPA.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">8. Governing law</h2>
                    <p class="text-slate-700 leading-relaxed">
                        Laws of the <span class="font-semibold">Republic of South Africa</span>. Courts of South Africa
                        have exclusive jurisdiction, without prejudice to interim relief elsewhere.
                        Domicilium: {{ $company['address'] }}.
                        Contact: <a href="mailto:{{ $company['email'] }}" class="text-blue-600 hover:underline">{{ $company['email'] }}</a>
                        · <a href="{{ \App\Support\CompanyProfile::phoneHref() }}" class="text-blue-600 hover:underline">{{ $company['phone'] }}</a>.
                    </p>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>
