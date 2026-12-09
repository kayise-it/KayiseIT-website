@extends('admin.dashboard.layout')

@section('page-title', 'My Profile')

@section('content')
@php
    $tab = $tab ?? 'profile';
    $pendingLeaveCount = $pendingLeaveCount ?? $employee->leaves()->where('status', 'pending')->count();
    $tabLink = fn ($t) => route('dashboard.profile', ['tab' => $t]);
    $tabClass = fn ($t) => $tab === $t
        ? 'border-kb-100 text-kb-100'
        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300';
@endphp
<div class="ki-page">
    <div class="ki-toolbar ki-panel">
        <div class="ki-toolbar-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 m-0">My profile</h1>
                <p class="mt-2 text-sm text-gray-600 m-0">Your details, job description, KPIs, contract, documents, and leave.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="ki-panel bg-green-50 border border-green-200 text-green-800 text-sm" role="status">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="ki-panel bg-red-50 border border-red-200 text-red-800 text-sm" role="alert">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="ki-panel bg-red-50 border border-red-200 text-red-800 text-sm" role="alert">{{ $errors->first() }}</div>
    @endif

    <nav class="border-b border-gray-200 flex gap-6 overflow-x-auto" aria-label="My profile sections">
        <a href="{{ $tabLink('profile') }}" class="whitespace-nowrap py-3 px-1 border-b-2 text-sm font-medium {{ $tabClass('profile') }}">Profile</a>
        <a href="{{ $tabLink('job') }}" class="whitespace-nowrap py-3 px-1 border-b-2 text-sm font-medium {{ $tabClass('job') }}">Job description</a>
        <a href="{{ $tabLink('kpi') }}" class="whitespace-nowrap py-3 px-1 border-b-2 text-sm font-medium {{ $tabClass('kpi') }}">KPIs</a>
        <a href="{{ $tabLink('contract') }}" class="whitespace-nowrap py-3 px-1 border-b-2 text-sm font-medium {{ $tabClass('contract') }}">Contract</a>
        <a href="{{ $tabLink('documents') }}" class="whitespace-nowrap py-3 px-1 border-b-2 text-sm font-medium {{ $tabClass('documents') }}">Documents</a>
        <a href="{{ $tabLink('leave') }}" class="whitespace-nowrap py-3 px-1 border-b-2 text-sm font-medium {{ $tabClass('leave') }}">
            Leave (<span id="profile-leave-count">{{ $pendingLeaveCount }}</span>)
        </a>
    </nav>

    <div class="mt-6">
        @if($tab === 'job')
            @include('admin.dashboard.role._brief', ['section' => 'job'])
        @elseif($tab === 'kpi')
            @include('admin.dashboard.role._brief', ['section' => 'kpi'])
        @elseif($tab === 'contract')
            @include('admin.dashboard.profile._contract_tab')
        @elseif($tab === 'documents')
            @include('admin.dashboard.profile._documents_tab')
        @elseif($tab === 'leave')
            @include('admin.dashboard.profile._leave_tab')
        @else
            @include('admin.dashboard.profile._profile_tab')
        @endif
    </div>
</div>
<script>
    (function () {
        var count = document.getElementById('profile-leave-count');
        if (!count) return;
        var url = @json(route('dashboard.profile.leave-pending'));
        function refresh() {
            fetch(url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
                .then(function (res) { return res.ok ? res.json() : null; })
                .then(function (data) {
                    if (data && typeof data.pending === 'number') count.textContent = String(data.pending);
                })
                .catch(function () {});
        }
        setInterval(refresh, 15000);
    })();
</script>
@endsection
