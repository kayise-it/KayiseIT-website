@extends('admin.dashboard.layout')

@section('page-title', $pageTitle ?? 'Managed in LMIS')

@section('content')
<div class="p-6 max-w-2xl">
    <div class="rounded-xl border border-gray-200 bg-white p-8 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">LMIS</p>
        <h1 class="mt-2 text-2xl font-bold text-gray-900">{{ $pageTitle ?? 'Managed in LMIS' }}</h1>
        <p class="mt-3 text-gray-600 leading-relaxed">
            {{ $message ?? 'This catalog is owned by LMIS (Learner Management Information System). Create, edit, and delete records there — not on the KayiseIT website dashboard.' }}
        </p>
        @if(!empty($lmisUrl))
            <a href="{{ $lmisUrl }}"
               target="_blank"
               rel="noopener noreferrer"
               class="mt-6 inline-flex items-center gap-2 rounded-lg bg-kg-700 px-4 py-2.5 text-sm font-medium text-white hover:bg-kg-600">
                Open LMIS
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        @endif
        <p class="mt-4 text-sm text-gray-500">
            Public pages on this site still display published programs and academy courses via the LMIS partner API when configured.
        </p>
    </div>
</div>
@endsection
