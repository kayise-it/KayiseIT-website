@extends('admin.dashboard.layout')

@section('page-title', 'Visitors')

@section('content')
@php
    $today = $stats['today'];
    $yesterday = $stats['yesterday'];
    $peak = max(1, (int) $stats['peak']);
@endphp
<div class="ki-page max-w-6xl mx-auto">
    <div class="ki-toolbar">
        <div class="ki-toolbar-start min-w-0">
            <h1 class="text-2xl font-semibold text-gray-900">Visitors</h1>
            <p class="text-sm text-gray-500">Each browser gets a first-party cookie named <code class="text-gray-700">ki_vid</code>. The list below shows the last IP address for that browser. Names and emails are not stored.</p>
        </div>
        <div class="flex gap-2">
            @foreach([7, 30, 90] as $range)
                <a href="{{ route('dashboard.visitors', ['days' => $range]) }}"
                   class="px-3 py-1.5 text-sm rounded-lg border {{ (int) $stats['days'] === $range ? 'bg-kg-50 border-kg-200 text-kg-700 font-medium' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                    {{ $range }} days
                </a>
            @endforeach
        </div>
    </div>

    @if(empty($stats['ready']))
        <div class="rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-950" role="status">
            Visitor tables are not ready yet. Run the site visitor migration, then open a public page to start the count.
        </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <section class="bg-white rounded-xl border border-gray-200 p-4">
            <h2 class="text-xs font-medium uppercase tracking-wide text-gray-500">Today</h2>
            <p class="text-3xl font-semibold text-gray-900 mt-1">{{ number_format($today['visitors']) }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ number_format($today['pageviews']) }} page views</p>
        </section>
        <section class="bg-white rounded-xl border border-gray-200 p-4">
            <h2 class="text-xs font-medium uppercase tracking-wide text-gray-500">New today</h2>
            <p class="text-3xl font-semibold text-gray-900 mt-1">{{ number_format($today['new']) }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ number_format($today['returning']) }} returning</p>
        </section>
        <section class="bg-white rounded-xl border border-gray-200 p-4">
            <h2 class="text-xs font-medium uppercase tracking-wide text-gray-500">Yesterday</h2>
            <p class="text-3xl font-semibold text-gray-900 mt-1">{{ number_format($yesterday['visitors']) }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ number_format($yesterday['pageviews']) }} page views</p>
        </section>
        <section class="bg-white rounded-xl border border-gray-200 p-4">
            <h2 class="text-xs font-medium uppercase tracking-wide text-gray-500">Last {{ $stats['days'] }} days</h2>
            <p class="text-3xl font-semibold text-gray-900 mt-1">{{ number_format($stats['totals']['visitors']) }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ number_format($stats['totals']['pageviews']) }} page views · {{ number_format($stats['totals']['new']) }} new</p>
        </section>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <section class="lg:col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100">
                <h2 class="text-lg font-medium text-gray-800 m-0">Visitors per day</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left py-2 px-4 font-medium text-gray-600">Date</th>
                            <th class="text-left py-2 px-4 font-medium text-gray-600">Visitors</th>
                            <th class="text-right py-2 px-4 font-medium text-gray-600">Page views</th>
                            <th class="text-right py-2 px-4 font-medium text-gray-600">New</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(array_reverse($stats['series']) as $row)
                            <tr class="border-t border-gray-100">
                                <td class="py-2 px-4 text-gray-700 whitespace-nowrap">{{ $row['label'] }}</td>
                                <td class="py-2 px-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-2 rounded-full bg-kg-500" style="width: {{ max(4, (int) round(($row['visitors'] / $peak) * 120)) }}px"></div>
                                        <span class="font-medium text-gray-900">{{ number_format($row['visitors']) }}</span>
                                    </div>
                                </td>
                                <td class="py-2 px-4 text-right text-gray-600">{{ number_format($row['pageviews']) }}</td>
                                <td class="py-2 px-4 text-right text-gray-600">{{ number_format($row['new']) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 px-4 text-gray-500">No days to show yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100">
                <h2 class="text-lg font-medium text-gray-800 m-0">Top pages today</h2>
            </div>
            @if(empty($stats['top_pages']))
                <p class="p-4 text-sm text-gray-500">No public page views yet today.</p>
            @else
                <ul class="divide-y divide-gray-100">
                    @foreach($stats['top_pages'] as $page)
                        <li class="flex items-center justify-between gap-3 px-4 py-2.5 text-sm">
                            <span class="truncate text-gray-700">{{ $page['path'] }}</span>
                            <span class="shrink-0 font-medium text-gray-900">{{ number_format($page['views']) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <section class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100">
            <h2 class="text-lg font-medium text-gray-800 m-0">IP addresses</h2>
            <p class="text-sm text-gray-500 mt-1">Last address seen in this period. A blank address means that browser has not returned since IP recording started.</p>
        </div>
        @if(empty($stats['recent']))
            <p class="p-4 text-sm text-gray-500">No visitors in this period yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left py-2 px-4 font-medium text-gray-600">IP address</th>
                            <th class="text-left py-2 px-4 font-medium text-gray-600">Last seen</th>
                            <th class="text-left py-2 px-4 font-medium text-gray-600">First seen</th>
                            <th class="text-right py-2 px-4 font-medium text-gray-600">Page views</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['recent'] as $visitor)
                            <tr class="border-t border-gray-100">
                                <td class="py-2 px-4 font-medium text-gray-900 whitespace-nowrap">{{ $visitor['ip'] }}</td>
                                <td class="py-2 px-4 text-gray-600 whitespace-nowrap">{{ $visitor['last_seen'] }}</td>
                                <td class="py-2 px-4 text-gray-600 whitespace-nowrap">{{ $visitor['first_seen'] }}</td>
                                <td class="py-2 px-4 text-right text-gray-600">{{ number_format($visitor['pageviews']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
