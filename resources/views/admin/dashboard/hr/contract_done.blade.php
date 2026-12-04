<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Contract {{ $outcome }} – KAYISE IT</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center px-4">
    <div class="max-w-lg w-full bg-white rounded-lg shadow p-8 text-center">
        @if($outcome === 'accepted')
            <div class="mx-auto h-12 w-12 rounded-full bg-green-100 flex items-center justify-center text-green-700 text-2xl">✓</div>
            <h1 class="mt-4 text-xl font-bold text-slate-900">Welcome aboard, {{ $contract->employee->first_name }}</h1>
            <p class="mt-2 text-slate-600">You accepted contract <strong>{{ $contract->reference }}</strong> on {{ $contract->responded_at->format('j F Y \a\t H:i') }}.</p>
            <p class="mt-2 text-slate-600">A confirmation with your signed copy (PDF) has been emailed to {{ $contract->employee->personal_email ?: $contract->employee->email }}.</p>
            @if($signedIn ?? false)
                <div class="mt-5 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('dashboard.my-contract.pdf', $contract) }}" class="px-4 py-2 rounded-md bg-green-700 text-white text-sm font-medium">Download signed PDF</a>
                    <a href="{{ route('dashboard.profile') }}" class="px-4 py-2 rounded-md border text-sm">Back to my profile</a>
                </div>
            @endif
        @else
            <h1 class="text-xl font-bold text-slate-900">Your response has been recorded</h1>
            <p class="mt-2 text-slate-600">You declined contract <strong>{{ $contract->reference }}</strong>. We've emailed you a confirmation. Thank you for letting us know.</p>
        @endif
    </div>
</body>
</html>
