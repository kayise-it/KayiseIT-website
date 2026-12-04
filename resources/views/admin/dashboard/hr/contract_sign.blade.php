<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign your contract – {{ config('company.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html, body { margin: 0; background: #fff; }
        #pad-canvas { touch-action: none; display: block; }
    </style>
</head>
<body class="bg-white text-slate-900">
    @if($state === 'pad')
        <div id="kit-sign" class="min-h-full flex flex-col" data-mode="pad"
             data-csrf="{{ csrf_token() }}"
             data-strokes-url="{{ $strokesUrl }}"
             data-save-url="{{ $saveUrl }}">
            <header class="px-4 py-3 border-b border-slate-200 flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">{{ $company['name'] }}</p>
                    <h1 class="text-lg font-semibold">Sign</h1>
                </div>
                <p class="text-xs text-slate-500 text-right">Expires {{ \Carbon\Carbon::parse($expiresAt)->timezone(config('app.timezone'))->format('H:i') }}</p>
            </header>
            <div class="p-4">
                <canvas id="pad-canvas" class="border border-slate-300 rounded-md bg-white"></canvas>
            </div>
            <p id="pad-note" class="px-4 text-sm text-slate-600"></p>
            <footer class="p-4 flex gap-2">
                <button type="button" id="pad-clear" class="px-4 py-3 rounded-md border border-slate-300">Clear</button>
                <button type="button" id="pad-cancel" class="px-4 py-3 rounded-md border border-slate-300">Cancel</button>
                <button type="button" id="pad-save" class="flex-1 px-4 py-3 rounded-md bg-[#183ea4] text-white font-semibold disabled:opacity-40" disabled>Save</button>
            </footer>
        </div>
        <script src="{{ asset('js/contract-sign.js') }}?v={{ filemtime(public_path('js/contract-sign.js')) }}"></script>
    @elseif($state === 'saved')
        <main class="max-w-md mx-auto px-4 py-10 text-center space-y-4">
            <h1 class="text-xl font-semibold">Signature saved</h1>
            <img src="{{ $imageUrl }}" alt="Your signature" class="mx-auto max-h-40 bg-white border border-slate-200 rounded-md">
            <p class="text-slate-600">You can put the phone down. The signature is on the computer, ready to accept the contract.</p>
        </main>
    @elseif($state === 'locked')
        <main class="max-w-md mx-auto px-4 py-10 text-center space-y-3">
            <h1 class="text-xl font-semibold">This code is already open</h1>
            <p class="text-slate-600">Another phone opened it first. Generate a new code on the computer.</p>
        </main>
    @else
        <main class="max-w-md mx-auto px-4 py-10 text-center space-y-3">
            <h1 class="text-xl font-semibold">This code has expired</h1>
            <p class="text-slate-600">Generate a new code on the computer. Codes last one hour and work once.</p>
        </main>
    @endif
</body>
</html>
