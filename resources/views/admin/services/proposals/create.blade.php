@extends('admin.dashboard.layout')

@section('page-title', 'New proposal')

@section('content')
<div class="ki-page">
    <div class="ki-toolbar ki-panel">
        <div class="ki-toolbar-start min-w-0">
            <a href="{{ route('dashboard.services.viewservice.slug', $service->slug) }}" class="ki-icon-btn" aria-label="Back">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="min-w-0">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Proposal</p>
                <h1 class="text-lg font-semibold text-gray-900 truncate">{{ $service->name }}</h1>
                <p class="text-sm text-gray-500">Enter costs — client prices calculate automatically</p>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    @if(empty($rows))
        <div class="ki-panel text-center py-12">
            <p class="font-semibold text-gray-900">No packages on this service yet</p>
            <p class="mt-1 text-sm text-gray-500">Add Medium-tier packages on the service page first.</p>
            <a href="{{ route('dashboard.services.viewservice.slug', $service->slug) }}" class="inline-flex mt-6 px-4 py-2 rounded-md text-sm font-semibold text-white bg-kb-100 hover:bg-kb-600">Back to service</a>
        </div>
    @else
        @include('admin.services.proposals._form')
    @endif
</div>
@endsection
