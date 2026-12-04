<x-app-layout>
    @section('meta')
    @php
    $metaTitle = "Data Processing Agreement (DPA) | KAYISE IT";
    $metaDescription = "Data Processing Agreement for KAYISE IT hosted services — POPIA operator terms and GDPR schedule.";
    $metaKeywords = "DPA, Data Processing Agreement, POPIA, GDPR, KAYISE IT, KAYISE OS";
    @endphp
    @endsection

    <div class="bg-slate-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <div class="mb-10">
                <h1 class="text-3xl md:text-4xl font-bold text-slate-900">Data Processing Agreement</h1>
                <p class="mt-3 text-slate-600">
                    This DPA forms part of the agreement between <span class="font-semibold">KAYISE IT (Pty) Ltd</span>
                    (“Kayise”, Processor / Operator) and the customer named on the applicable Order or MSA
                    (“Customer”, Controller / Responsible Party) for hosted Services where Kayise processes
                    Customer Personal Information on Customer’s behalf.
                </p>
                <p class="mt-2 text-sm text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                    Draft for attorney review — not legal advice. Do not treat as final until counsel has signed off.
                </p>
                <p class="mt-2 text-sm text-slate-500">Last updated: 12 November 2026</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 md:p-10 space-y-10">

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">1. Roles</h2>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li><span class="font-semibold">Customer</span> determines the purposes and means of processing Customer Personal Information in its tenant.</li>
                        <li><span class="font-semibold">Kayise</span> processes that information only to provide the Services and on documented instructions from Customer, except where law requires otherwise.</li>
                        <li>For Kayise’s own website marketing, direct learner enrolment, and Kayise staff data, Kayise remains responsible party under the <a href="{{ route('privacy') }}" class="text-blue-600 hover:underline">Privacy Policy</a> — those activities are outside this DPA.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">2. Scope of processing</h2>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li><span class="font-semibold">Subject matter:</span> hosting and operation of KAYISE OS and related Kayise-hosted products (Ledger/Kit, CRM, LMIS modules as ordered).</li>
                        <li><span class="font-semibold">Duration:</span> term of the Services plus deletion/return period in §8.</li>
                        <li><span class="font-semibold">Nature:</span> storage, transmission, display, backup, support access, AI Feature processing Customer enables.</li>
                        <li><span class="font-semibold">Purpose:</span> provide, secure, support, and improve the contracted Services.</li>
                        <li><span class="font-semibold">Types of data:</span> identity and contact data, business records, files, communications, voice/AI content Customer submits, technical logs.</li>
                        <li><span class="font-semibold">Data subjects:</span> Customer’s staff, end customers, suppliers, learners, or other individuals Customer chooses to process.</li>
                    </ul>
                    <p class="text-slate-700 leading-relaxed mt-3">
                        Customer will not instruct Kayise to process special personal information or children’s data unless
                        the Order expressly covers it and a lawful basis exists.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">3. Instructions, confidentiality, security</h2>
                    <p class="text-slate-700 leading-relaxed mb-3">
                        Kayise will process Customer Personal Information only on documented instructions from Customer
                        (including configuration of the Services and this DPA), unless required by applicable law.
                        Customer warrants instructions are lawful.
                    </p>
                    <p class="text-slate-700 leading-relaxed mb-3">
                        Kayise ensures persons authorised to process Customer Personal Information are bound by confidentiality.
                    </p>
                    <p class="text-slate-700 leading-relaxed">
                        Kayise implements appropriate technical and organisational measures under POPIA section 19, including
                        access control and authentication, TLS, environment separation where applicable, logging of privileged
                        access, vulnerability hygiene, and backup/recovery. Customer is responsible for securing its endpoints,
                        user accounts, and integrations it connects.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">4. Subprocessors</h2>
                    <p class="text-slate-700 leading-relaxed mb-3">
                        Customer authorises Kayise to use the subprocessors listed in the
                        <a href="{{ route('privacy') }}" class="text-blue-600 hover:underline">Privacy Policy</a>
                        (Azure, PayGate where payments apply, Google AI/Workspace, Anthropic, Twilio, Sentry, and internal Kayise systems).
                        Kayise will impose data-protection obligations no less protective than this DPA on a contractual basis.
                    </p>
                    <p class="text-slate-700 leading-relaxed">
                        Kayise will give reasonable advance notice of material subprocessor changes via the Privacy / DPA pages
                        or email to the Customer admin. Customer may object on reasonable data-protection grounds; if unresolved,
                        Customer may terminate the affected Service for convenience before the change takes effect
                        (pro-rata unused prepaid fees for that Service).
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">5. International transfers</h2>
                    <p class="text-slate-700 leading-relaxed">
                        Where processing involves transfer outside South Africa, Kayise ensures section 72 POPIA safeguards
                        (and, where EU GDPR applies to Customer as controller, appropriate GDPR transfer mechanisms).
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">6. Assistance, breach, audits</h2>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li><span class="font-semibold">Assistance:</span> Kayise will assist Customer with data-subject requests, DPIAs, and regulator consultations, at Customer’s cost where beyond standard product self-service.</li>
                        <li><span class="font-semibold">Breach:</span> Kayise will notify Customer without undue delay after becoming aware of a personal information breach affecting Customer Personal Information.</li>
                        <li><span class="font-semibold">Audits:</span> upon reasonable written notice, Kayise will make available information necessary to demonstrate compliance (remote questionnaire first; on-site only if necessary, during business hours, no more than once per year unless a confirmed breach, at Customer’s expense).</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">7. Return and deletion</h2>
                    <p class="text-slate-700 leading-relaxed">
                        On termination of Services, at Customer’s choice, Kayise will return or delete Customer Personal
                        Information from production systems within a reasonable period (target <span class="font-semibold">30 days</span>),
                        except copies retained as required by law or isolated backups that expire on the backup cycle.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">8. GDPR schedule (EU/UK controllers)</h2>
                    <p class="text-slate-700 leading-relaxed">
                        Where Customer is subject to GDPR/UK GDPR and Kayise processes personal data on its behalf,
                        Article 28 processor terms are deemed incorporated: processing only on documented instructions;
                        confidentiality; appropriate security; subprocessor rules as above; assistance with data-subject rights,
                        DPIA, and breach; deletion/return; and audit rights. Customer is controller; Kayise is processor.
                        Liability remains as in the MSA/Terms unless a signed amendment states otherwise.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">9. Contact</h2>
                    <div class="text-slate-700 leading-relaxed space-y-1">
                        <p><span class="font-semibold">Information Officer:</span> {{ implode(', ', (array) $company['directors']) }}</p>
                        <p><a href="mailto:{{ $company['email'] }}" class="text-blue-600 hover:underline">{{ $company['email'] }}</a> · <a href="{{ \App\Support\CompanyProfile::phoneHref() }}" class="text-blue-600 hover:underline">{{ $company['phone'] }}</a></p>
                        <p class="mt-3">Related:
                            <a href="{{ route('privacy') }}" class="text-blue-600 hover:underline">Privacy</a> ·
                            <a href="{{ route('msa') }}" class="text-blue-600 hover:underline">MSA</a> ·
                            <a href="{{ route('terms') }}" class="text-blue-600 hover:underline">Terms</a>
                        </p>
                    </div>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>
