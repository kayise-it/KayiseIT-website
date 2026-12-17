@props([
    'employees' => [],
    'editable' => false,
    'saveUrl' => null,
    'instanceId' => 'organogram',
    'showToolbar' => true,
    'autoInit' => true,
    'variant' => 'default',
    'zoomable' => true,
    'emptyMessage' => 'No staff members yet.',
    'hint' => null,
    'title' => 'Organogram',
    'rootName' => 'KAYISE IT',
    'rootTitle' => 'Organisation',
])

@php
    $uid = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $instanceId) ?: 'organogram';
    $employees = collect($employees)->values();
    $defaultHint = $hint ?? ($editable
        ? 'Click a person, then click their new manager. Use “Make top-level” to clear a manager. Zoom and pan the chart as needed.'
        : ($zoomable
            ? 'Reporting structure for the team. Zoom and pan to explore.'
            : 'Reporting structure for the team.'));
@endphp

@push('styles')
    @once
        <link rel="stylesheet" href="{{ asset('css/organogram.css') }}?v=organogram-canvas-1">
    @endonce
@endpush

<div
    {{ $attributes->class(['organogram-shell', 'organogram-shell--'.$variant]) }}
    data-organogram-root="{{ $uid }}"
>
    @if($showToolbar)
        <div class="ki-toolbar">
            <div class="ki-toolbar-start">
                <div class="min-w-0">
                    @if($title)
                        <h2 class="text-lg font-semibold text-gray-900">{{ $title }}</h2>
                    @endif
                    <p class="organogram-hint" id="{{ $uid }}-hint">{{ $defaultHint }}</p>
                </div>
            </div>
            <div class="ki-toolbar-end">
                <button type="button" id="{{ $uid }}-fit" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-xs font-semibold uppercase tracking-widest text-gray-700 bg-white hover:bg-gray-50">
                    Fit
                </button>
                <button type="button" id="{{ $uid }}-expand" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-xs font-semibold uppercase tracking-widest text-gray-700 bg-white hover:bg-gray-50">
                    Expand all
                </button>
                @if($editable)
                    <button type="button" id="{{ $uid }}-promote" class="inline-flex items-center px-3 py-2 border border-kb-100 rounded-md text-xs font-semibold uppercase tracking-widest text-kb-100 bg-white hover:bg-kb-50 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        Make top-level
                    </button>
                @endif
                <span id="{{ $uid }}-status" class="organogram-saving" aria-live="polite"></span>
            </div>
        </div>
    @endif

    <div id="{{ $uid }}-empty" class="organogram-empty {{ $employees->isEmpty() ? '' : 'hidden' }}">{{ $emptyMessage }}</div>
    <div id="{{ $uid }}-chart" class="organogram-chart {{ $employees->isEmpty() ? 'hidden' : '' }}" aria-label="Staff organogram chart"></div>
</div>

@push('scripts')
    @once
        <script src="https://d3js.org/d3.v7.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/d3-flextree@2.1.2/build/d3-flextree.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/d3-org-chart@3"></script>
        <script src="{{ asset('js/organogram-canvas.js') }}?v=3"></script>
    @endonce
    <script>
        window.KayiseOrganogram.mount({
            id: @json($uid),
            employees: @json($employees),
            editable: @json((bool) $editable),
            zoomable: @json((bool) $zoomable),
            saveUrl: @json($saveUrl),
            autoInit: @json((bool) $autoInit),
            hint: @json($defaultHint),
            rootName: @json($rootName),
            rootTitle: @json($rootTitle),
            csrf: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
        });
    </script>
@endpush
