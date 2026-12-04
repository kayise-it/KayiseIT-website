<x-app-layout>
    @section('meta')
    @php
    $metaTitle = "Refund Policy | KAYISE IT";
    $metaDescription = "Refund Policy for KAYISE IT (Pty) Ltd — card purchases, training, professional services, and hosted KAYISE OS.";
    $metaKeywords = "Refund Policy, KAYISE IT, PayGate, South Africa";
    @endphp
    @endsection

    <div class="bg-slate-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <div class="mb-10">
                <h1 class="text-3xl md:text-4xl font-bold text-slate-900">Refund Policy</h1>
                <p class="mt-3 text-slate-600">
                    This Refund Policy applies to purchases from <span class="font-semibold">KAYISE IT (Pty) Ltd</span>
                    (2015/184122/07). It works together with our
                    <a href="{{ route('terms') }}" class="text-blue-600 hover:underline">Terms of Service</a>.
                    Statutory consumer rights under South African law (including the Consumer Protection Act where it applies) are not excluded.
                </p>
                <p class="mt-2 text-sm text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                    Draft for attorney review — not legal advice. Do not treat as final until counsel has signed off.
                </p>
                <p class="mt-2 text-sm text-slate-500">Last updated: 12 November 2026</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 md:p-10 space-y-10">

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">1. How to request a refund</h2>
                    <p class="text-slate-700 leading-relaxed">
                        Email <a href="mailto:{{ $company['email'] }}" class="text-blue-600 hover:underline">{{ $company['email'] }}</a>
                        with: order/invoice number, payment method, product purchased, and reason. We aim to respond within
                        <span class="font-semibold">3 business days</span> (SAST). Approved card refunds are returned via
                        DPO PayGate / the original card where possible. EFT refunds are paid to the originating South African bank account.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">2. Card / PayGate website purchases</h2>
                    <p class="text-slate-700 leading-relaxed">
                        If you buy a digital product, course seat, or similar via card on kayiseit.com:
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700 mt-3">
                        <li><span class="font-semibold">Full refund</span> if requested within <span class="font-semibold">14 days</span> of payment <span class="font-semibold">and</span> the product/seat is <span class="font-semibold">unused</span> (no login to a paid tenant, no course materials unlocked, no download of paid digital goods).</li>
                        <li>After 14 days, or once used, <span class="font-semibold">no refund</span> for unused time remaining, except where required by law or Kayise agrees in writing.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">3. Training and courses</h2>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li><span class="font-semibold">Before the published course start date:</span> refund of fees paid minus a <span class="font-semibold">5%</span> administration fee.</li>
                        <li><span class="font-semibold">On or after the start date:</span> no refund, except if Kayise cancels the course or as required by statute.</li>
                        <li>If Kayise cancels or cannot deliver the booked training: <span class="font-semibold">full refund within 30 days</span>.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">4. Professional services and custom work</h2>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li>Governed by the Order / SOW.</li>
                        <li>Work already delivered or time already spent is <span class="font-semibold">non-refundable</span>.</li>
                        <li>Prepaid unused phases may be refundable only if the SOW says so or Kayise terminates for convenience.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">5. Hosted KAYISE OS and subscriptions</h2>
                    <ul class="list-disc pl-6 space-y-2 text-slate-700">
                        <li>You may cancel at any time; access continues until the <span class="font-semibold">end of the paid period</span>.</li>
                        <li><span class="font-semibold">Mid-period refunds</span> only if Kayise is in <span class="font-semibold">material breach</span> and fails to cure as required in the MSA/Terms, or if a signed MSA/Order expressly allows.</li>
                        <li>Service credits for uptime (MSA) are not cash refunds unless Kayise elects otherwise.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">6. When Kayise cannot deliver</h2>
                    <p class="text-slate-700 leading-relaxed">
                        If Kayise cancels a purchase or cannot deliver a paid Service for reasons not caused by you:
                        <span class="font-semibold">full refund within 30 days</span> of our determination.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">7. Chargebacks</h2>
                    <p class="text-slate-700 leading-relaxed">
                        Contact us before filing a chargeback so we can resolve the issue. Unfounded chargebacks may lead to account suspension.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">8. Contact</h2>
                    <div class="text-slate-700 leading-relaxed space-y-1">
                        <p>{{ $company['legal_name'] }} · {{ $company['address'] }}</p>
                        <p><a href="mailto:{{ $company['email'] }}" class="text-blue-600 hover:underline">{{ $company['email'] }}</a> · <a href="{{ \App\Support\CompanyProfile::phoneHref() }}" class="text-blue-600 hover:underline">{{ $company['phone'] }}</a></p>
                    </div>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>
