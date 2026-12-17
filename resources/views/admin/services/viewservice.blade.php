@extends('admin.dashboard.layout')

@section('page-title')
{!! $service->name !!}
@endsection

@section('content')
@php
    $pub = $service->publicSlug();
    $medium = $tiersByKey->get(\App\Models\ServiceTier::TIER_MEDIUM);
    $packageCount = $medium?->packages?->count() ?? 0;
@endphp
<div class="ki-page" x-data="{ subModal: false }" @keydown.escape.window="subModal = false">
    <div class="ki-toolbar ki-panel">
        <div class="ki-toolbar-start min-w-0">
            <a href="{{ route('dashboard.services') }}" class="ki-icon-btn" title="Back to services" aria-label="Back to services">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-lg font-semibold text-gray-900 truncate">{{ $service->name }}</h1>
                <p class="text-sm text-gray-500">{{ $packageCount }} package{{ $packageCount === 1 ? '' : 's' }} · edit and save</p>
            </div>
        </div>
        <div class="ki-toolbar-end">
            <a href="{{ route('service.show.tier', ['slug' => $pub, 'tier' => 'medium']) }}" target="_blank" rel="noopener"
               class="inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">
                View on website
            </a>
            <a href="{{ route('dashboard.services.proposals.create', $service) }}"
               class="inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold text-white bg-kb-100 hover:bg-kb-600">
                Create proposal
            </a>
            <button type="submit" form="service-edit-form"
                    class="inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">
                Save
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
            <p class="font-semibold">Could not save</p>
            <ul class="mt-2 list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="ki-panel">
        @include('admin.services._addService', ['formId' => 'service-edit-form', 'simple' => true])
    </div>

    <div class="ki-panel">
        <div class="ki-toolbar">
            <div class="ki-toolbar-start">
                <div>
                    <h2 class="text-base font-semibold text-gray-900">Proposals</h2>
                    <p class="text-sm text-gray-500">Client-facing briefs generated from this offer’s packages.</p>
                </div>
            </div>
            <div class="ki-toolbar-end">
                <a href="{{ route('dashboard.services.proposals.create', $service) }}"
                   class="inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold text-white bg-kb-100 hover:bg-kb-600">
                    Create proposal
                </a>
            </div>
        </div>
        @if(($proposals ?? collect())->isNotEmpty())
            <div class="mt-6 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-left text-xs uppercase tracking-wider text-gray-500">
                            <th class="py-2 pr-4">Reference</th>
                            <th class="py-2 pr-4">Client</th>
                            <th class="py-2 pr-4">Created</th>
                            <th class="py-2 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($proposals as $proposal)
                            <tr class="border-b border-gray-100">
                                <td class="py-3 pr-4 font-medium text-gray-900">{{ $proposal->reference }}</td>
                                <td class="py-3 pr-4 text-gray-700">{{ $proposal->client_name }}</td>
                                <td class="py-3 pr-4 text-gray-500">{{ $proposal->created_at->format('j M Y') }}</td>
                                <td class="py-3">
                                    <div class="ki-table-actions justify-end">
                                        <a href="{{ route('dashboard.services.proposals.show', $proposal) }}" class="text-kb-600 font-semibold hover:underline">Open</a>
                                        <a href="{{ route('dashboard.services.proposals.pdf', $proposal) }}" class="text-gray-600 hover:underline">PDF</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="mt-4 text-sm text-gray-500">None yet. Create a proposal when you are with a client — packages and scope are filled in automatically.</p>
        @endif
    </div>

    <div class="ki-panel">
        <div class="ki-toolbar">
            <div class="ki-toolbar-start">
                <div>
                    <h2 class="text-base font-semibold text-gray-900">Subservices</h2>
                    <p class="text-sm text-gray-500">Optional. Packages above are what visitors see.</p>
                </div>
            </div>
            <div class="ki-toolbar-end">
                <button type="button" @click="subModal = true"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-semibold text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">
                    Add subservice
                </button>
            </div>
        </div>

        @if($subservices->isNotEmpty())
            <div class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($subservices as $subservice)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 p-4">
                        <div class="min-w-0">
                            <p class="font-medium text-gray-900 truncate">{{ $subservice->name }}</p>
                            <p class="text-sm text-gray-500 mt-1">{{ $subservice->price ? 'R '.number_format((float) $subservice->price, 2) : '—' }}</p>
                        </div>
                        <div class="ki-table-actions shrink-0">
                            <a href="{{ route('dashboard.subservices.viewsubservice', $subservice->id) }}" class="ki-icon-btn" title="View" aria-label="View">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('dashboard.subservices.deletesubservice') }}" onsubmit="return confirm('Delete this subservice?');">
                                @csrf
                                <input type="hidden" name="subservice_id" value="{{ $subservice->subserv_id }}">
                                <button type="submit" class="ki-icon-btn" title="Delete" aria-label="Delete">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="mt-4 text-sm text-gray-500">None yet.</p>
        @endif
    </div>

    <div x-show="subModal" x-cloak class="fixed inset-0 z-50" aria-hidden="true">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" @click="subModal = false"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto" role="dialog" aria-labelledby="modal-title" @click.stop>
                <div class="ki-toolbar border-b border-gray-100 px-6 py-4">
                    <div class="ki-toolbar-start">
                        <h3 id="modal-title" class="text-base font-semibold text-gray-900">Add subservice</h3>
                    </div>
                    <div class="ki-toolbar-end">
                        <button type="button" @click="subModal = false" class="ki-icon-btn" aria-label="Close">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    @include('admin.subservices.add-new-subservice')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
