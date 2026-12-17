<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Your employment contract – {{ $company['name'] }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('admin.dashboard.hr._contract_styles')
    <style>@media screen { .glossary { border-top: 1px solid #e5e7eb; margin-top: 28px; padding-top: 22px; } }</style>
</head>
<body class="bg-slate-100 min-h-screen">
    @php
        $open = $contract->status === 'sent' && $contract->expires_at?->isFuture();
    @endphp
    <header class="bg-[#263a57] text-white">
        <div class="max-w-3xl mx-auto px-4 py-5 flex items-center justify-between gap-4">
            <img src="https://www.kayiseit.com/images/logo-white.png" alt="{{ $company['name'] }}" class="h-8 w-auto">
            <span class="text-sm text-slate-300">
                @if($signedIn ?? false)<a href="{{ route('dashboard.profile') }}" class="underline mr-3">Back to my profile</a>@endif
                {{ $contract->reference }}
            </span>
        </div>
    </header>

    <div class="max-w-3xl mx-auto px-4 py-6 space-y-6">
        @if(session('error'))
            <div class="rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        <section class="bg-white rounded-lg shadow p-5">
            <h1 class="text-xl font-bold text-slate-900">Hello {{ $contract->employee->first_name }},</h1>
            @if($open)
                <p class="mt-2 text-slate-700">
                    {{ $company['name'] }} is offering you the position of <strong>{{ $contract->job_title_name }}</strong>.
                    Please read the full contract below, then accept or decline it at the bottom of this page.
                </p>
                <p class="mt-3 inline-flex items-center gap-2 rounded-md bg-amber-50 border border-amber-200 px-3 py-2 text-[10px] text-amber-900">
                    Respond by <strong>{{ $contract->expires_at->timezone(config('app.timezone'))->format('l j F Y, H:i') }}</strong>
                    (<span data-deadline="{{ $contract->expires_at->toIso8601String() }}">{{ $contract->expires_at->diffForHumans(['parts' => 2]) }}</span>).
                    If you don't respond by then, the offer lapses and we'll take it that you're not interested.
                </p>
            @elseif($contract->status === 'accepted')
                <p class="mt-2 text-green-700">You accepted this contract on {{ $contract->responded_at->format('j F Y \a\t H:i') }}. A copy was emailed to you.</p>
                @if(($signedIn ?? false) && $contract->isFullySigned())
                    <a href="{{ route('dashboard.my-contract.pdf', $contract) }}" class="mt-3 inline-block px-4 py-2 rounded-md bg-green-700 text-white text-[10px] font-medium hover:bg-green-800">Download signed PDF</a>
                @endif
            @elseif($contract->status === 'declined')
                <p class="mt-2 text-slate-700">You declined this contract on {{ $contract->responded_at?->format('j F Y') }}.</p>
            @elseif($contract->status === 'not_interested')
                <p class="mt-2 text-slate-700">This offer lapsed because we didn't receive a response within {{ config('contracts.response_window_hours') }} hours. Please contact {{ $company['name'] }} if you're still interested.</p>
            @else
                <p class="mt-2 text-slate-700">This contract is no longer open for a response.</p>
            @endif
        </section>

        <article class="relative overflow-hidden bg-white rounded-lg shadow px-5 sm:px-10 py-8 contract-doc">
            @include('documents.screen_letterhead')
            <div class="relative" style="z-index:1">
                @include('documents.contract_front')
                <div class="contract-doc">{!! \App\Support\ContractGlossary::displayHtml($html) !!}</div>
            </div>
        </article>

        @if($open)
            <section class="bg-white rounded-lg shadow p-5">
                <h2 class="text-lg font-semibold text-slate-900">Accept the contract</h2>
                <p class="text-sm text-slate-600 mt-1">Sign with your finger. Your name is taken from your staff record. On a computer, scan the code or send the link — the drawing shows here as you go. We store the drawing with the date, time and your IP address.</p>
                <form method="POST" action="{{ $acceptUrl }}" class="mt-4 space-y-4">
                    @csrf
                    <div id="kit-sign" data-mode="review"
                         data-csrf="{{ csrf_token() }}"
                         data-session-url="{{ $signSessionUrl }}"
                         data-save-url="{{ $signSaveUrl }}"
                         data-sign-base="{{ url('/contract/sign') }}">
                        <input type="hidden" name="sign_token" id="sign_token" value="{{ old('sign_token') }}">
                        @error('sign_token')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                        <p id="sign-note" class="text-sm text-slate-600"></p>

                        <div id="sign-direct" hidden class="space-y-3">
                            <button type="button" id="open-pad" class="w-full sm:w-auto px-5 py-3 rounded-md border border-[#183ea4] text-[#183ea4] font-semibold">Sign</button>
                            <img id="sign-thumb" alt="Your signature" hidden class="max-h-24 border border-slate-200 rounded-md bg-white">
                            <button type="button" id="sign-again" hidden class="text-sm text-[#183ea4] underline">Sign again</button>
                        </div>

                        <div id="sign-remote" hidden class="space-y-3">
                            <div class="flex flex-col sm:flex-row gap-4 items-start">
                                <div class="space-y-2">
                                    <div id="sign-qr" class="bg-white p-2 border border-slate-200 rounded-md"></div>
                                    <div id="sign-link-row" hidden class="space-y-1">
                                        <label for="sign-link" class="text-xs text-slate-500">Send this if the phone is not on this Wi-Fi</label>
                                        <input id="sign-link" readonly class="block w-full rounded-md border border-slate-300 px-2 py-1 text-xs">
                                        <button type="button" id="sign-copy" class="text-sm text-[#183ea4] underline">Copy link</button>
                                    </div>
                                </div>
                                <div class="space-y-2 flex-1 w-full">
                                    <canvas id="sign-preview" class="bg-white border border-slate-200 rounded-md" style="aspect-ratio: 3 / 2; width: 100%; height: auto;"></canvas>
                                    <img id="sign-preview-img" alt="Signature preview" hidden class="w-full h-auto border border-slate-200 rounded-md bg-white">
                                    <button type="button" id="sign-refresh" class="text-sm text-[#183ea4] underline">New code</button>
                                </div>
                            </div>
                        </div>
                        <noscript><p class="text-sm text-red-600">Turn on JavaScript to sign.</p></noscript>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700" for="signed_name">Full name</label>
                        <input id="signed_name" name="signed_name" value="{{ $contract->employee->full_name }}" required readonly
                               class="mt-1 block w-full rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-slate-700">
                        <p class="mt-1 text-xs text-slate-500">Taken from your staff record. This is the name on the contract.</p>
                        @error('signed_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    @if($needsId)
                        <div>
                            <label class="block text-sm font-medium text-slate-700" for="id_last4">Last 4 digits of your ID number</label>
                            <input id="id_last4" name="id_last4" inputmode="numeric" pattern="\d{4}" maxlength="4" required value="{{ old('id_last4') }}"
                                   class="mt-1 block w-32 rounded-md border border-slate-300 px-3 py-2 tracking-widest">
                            @error('id_last4')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    @endif
                    <label class="flex items-start gap-2 text-sm text-slate-800">
                        <input type="checkbox" name="agree" value="1" class="mt-1" @checked(old('agree'))>
                        <span>I have read the whole contract, including its Schedules, and I accept it. I had the chance to ask questions and get advice before accepting.</span>
                    </label>
                    @error('agree')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                    <button class="w-full sm:w-auto px-6 py-3 rounded-md bg-[#183ea4] text-white font-semibold hover:bg-[#122f7d]">Accept contract</button>
                </form>
            </section>

            <details class="bg-white rounded-lg shadow p-5">
                <summary class="cursor-pointer font-semibold text-slate-900">I don't want to accept this offer</summary>
                <form method="POST" action="{{ $declineUrl }}" class="mt-4 space-y-3"
                      onsubmit="return confirm('Decline this contract? This can\'t be undone from this link.');">
                    @csrf
                    <label class="block text-sm font-medium text-slate-700" for="decline_reason">Reason (optional)</label>
                    <textarea id="decline_reason" name="decline_reason" rows="3" class="block w-full rounded-md border border-slate-300 px-3 py-2">{{ old('decline_reason') }}</textarea>
                    <button class="px-5 py-2 rounded-md border border-red-300 text-red-700 hover:bg-red-50">Decline contract</button>
                </form>
            </details>
        @endif

        <p class="text-center text-xs text-slate-500 pb-6">{{ $company['legal_name'] }} · This link is personal to you. Please don't forward it.</p>
    </div>

    @if($open)
        <style>#sign-overlay[hidden],#sign-remote[hidden],#sign-direct[hidden]{display:none !important}#sign-overlay:not([hidden]){display:flex}</style>
        <div id="sign-overlay" hidden class="fixed inset-0 z-50 bg-white flex-col">
            <header class="px-4 py-3 border-b border-slate-200">
                <p class="text-xs uppercase tracking-wide text-slate-500">{{ $company['name'] }}</p>
                <h2 class="text-lg font-semibold">Sign</h2>
            </header>
            <div class="p-4">
                <canvas id="pad-canvas" class="border border-slate-300 rounded-md bg-white" style="touch-action:none; display:block;"></canvas>
            </div>
            <p id="pad-error" class="px-4 text-sm text-red-600"></p>
            <footer class="p-4 flex gap-2">
                <button type="button" id="pad-clear" class="px-4 py-3 rounded-md border border-slate-300">Clear</button>
                <button type="button" id="pad-cancel" class="px-4 py-3 rounded-md border border-slate-300">Cancel</button>
                <button type="button" id="pad-save" class="flex-1 px-4 py-3 rounded-md bg-[#183ea4] text-white font-semibold disabled:opacity-40" disabled>Save</button>
            </footer>
        </div>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
        <script src="{{ asset('js/contract-sign.js') }}?v={{ filemtime(public_path('js/contract-sign.js')) }}"></script>
    @endif
</body>
</html>
