@extends('admin.dashboard.layout')

@section('page-title', 'Dashboard')

@section('content')
<div class="ki-page max-w-6xl mx-auto">
    <div class="ki-toolbar">
        <div class="ki-toolbar-start min-w-0">
            <h1 class="text-2xl font-semibold text-gray-900">
                @if(!empty($isStaffView) && $employee)
                    Hi {{ $employee->first_name }}, your dashboard
                @else
                    Dashboard
                @endif
            </h1>
            @if(!empty($isStaffView))
                <p class="text-sm text-gray-500">Staff sales attribution and the FY leaderboard live in Kit Accounting (Sales CRM).</p>
            @endif
        </div>
    </div>

    @if(!empty($visitorToday))
    <section class="bg-white rounded-xl border border-gray-200 p-4 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="text-lg font-medium text-gray-800">Visitors today</h2>
            <p class="text-3xl font-semibold text-gray-900 mt-1">{{ number_format($visitorToday['visitors']) }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ number_format($visitorToday['pageviews']) }} page views · {{ number_format($visitorToday['new']) }} new</p>
        </div>
        <a href="{{ route('dashboard.visitors') }}" class="text-sm font-medium text-kb-100 hover:text-kb-200">Open visitor dashboard →</a>
    </section>
    @endif

    {{-- Sales per month — invoice activity (admins); same FY window as Kit --}}
    <section class="ki-stack">
        <div>
            <h2 class="text-lg font-medium text-gray-800">Invoices per month</h2>
            <p class="text-sm text-gray-500">Financial year: {{ $financialYearLabel }}</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
            @foreach($salesByMonth as $row)
            @php
                $bg = 'bg-gray-100';
                $border = 'border-gray-200';
                if ($row['trend'] === 'up') {
                    $bg = 'bg-green-50';
                    $border = 'border-green-200';
                } elseif ($row['trend'] === 'down') {
                    $bg = 'bg-red-50';
                    $border = 'border-red-200';
                }
            @endphp
            <div class="{{ $bg }} border {{ $border }} rounded-lg p-3">
                <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{ $row['label'] }}</div>
                <div class="text-lg font-semibold text-gray-900 mt-0.5">{{ number_format($row['total'], 0) }}</div>
                @if($row['trend'] === 'up')
                    <span class="text-xs text-green-600 font-medium">↑</span>
                @elseif($row['trend'] === 'down')
                    <span class="text-xs text-red-600 font-medium">↓</span>
                @endif
            </div>
            @endforeach
        </div>
    </section>

    @if(!empty($canClients) || !empty($isAdmin))
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @if(!empty($canClients))
        <section class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                <h2 class="text-lg font-medium text-gray-800 m-0">Recent leads</h2>
                <a href="{{ route('dashboard.leads') }}" class="text-sm font-medium text-kb-100 hover:text-kb-200">All leads →</a>
            </div>
            <div class="overflow-x-auto max-h-80 overflow-y-auto">
                @if($inquiries->isEmpty())
                    <p class="p-4 text-gray-500 text-sm">No leads yet.</p>
                @else
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 sticky top-0">
                            <tr>
                                <th class="text-left py-2 px-4 font-medium text-gray-600">Name</th>
                                <th class="text-left py-2 px-4 font-medium text-gray-600">Inquiry</th>
                                <th class="text-left py-2 px-4 font-medium text-gray-600">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inquiries as $inquiry)
                            <tr class="border-t border-gray-100 hover:bg-gray-50">
                                <td class="py-2 px-4">
                                    <a href="{{ route('dashboard.leads.view', $inquiry->id) }}" class="text-kb-100 hover:underline">{{ $inquiry->displayName() }}</a>
                                </td>
                                <td class="py-2 px-4 text-gray-600 truncate max-w-[12rem]">{{ $inquiry->inquiry_subject ?: ($inquiry->inquiry_message ?: '—') }}</td>
                                <td class="py-2 px-4 text-gray-500 whitespace-nowrap">{{ optional($inquiry->updated_at)->format('Y-m-d') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </section>
        @endif

        @if(!empty($isAdmin))
        <section class="bg-white rounded-xl border border-gray-200 p-4">
            <h2 class="text-lg font-medium text-gray-800">Staff</h2>
            <p class="text-3xl font-semibold text-gray-900 mt-2">{{ $staffTotal ?? 0 }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ $staffNewThisMonth ?? 0 }} new this month</p>
        </section>
        @endif
    </div>
    @endif
</div>
@endsection
