@extends('admin.dashboard.layout')

@section('page-title', 'Interns & Learners')

@section('content')
    <div class="p-6">
        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        
        @if(session('error') || !empty($lmisError))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') ?: $lmisError }}</span>
            </div>
        @endif

        <div class="mb-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Interns & Learners</h1>
                    <p class="mt-1 text-sm text-gray-600">
                        Sourced from LMIS (read-only list). Create and edit learners in LMIS.
                        @if(config('lmis.web_url'))
                            <a href="{{ rtrim(config('lmis.web_url'), '/') }}/students" target="_blank" rel="noopener noreferrer" class="text-kb-600 font-medium hover:underline">Open LMIS Learners</a>
                        @endif
                    </p>
                </div>
                <form method="GET" action="{{ route('dashboard.interns-learners') }}" class="flex items-center gap-2">
                    <input type="search" name="q" value="{{ $q ?? '' }}" placeholder="Search name, email, student no."
                           class="rounded-md border-gray-300 shadow-sm focus:border-kb-500 focus:ring-kb-500 text-sm">
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-kb-100 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-kb-600">
                        Search
                    </button>
                </form>
            </div>
        </div>

        @if(!$internsLearners->isEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($internsLearners as $internLearner)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $internLearner->full_name }}</div>
                                @if($internLearner->student_number)
                                <div class="text-sm text-gray-500">{{ $internLearner->student_number }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $internLearner->email ?: '—' }}</div>
                                @if($internLearner->phone)
                                <div class="text-sm text-gray-500">{{ $internLearner->phone }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($internLearner->programme_name)
                                <span class="text-sm text-gray-900">{{ $internLearner->programme_name }}</span>
                                @else
                                <span class="text-sm text-gray-400">No programme</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($internLearner->status === 'active')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                @elseif($internLearner->status === 'completed')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Completed</span>
                                @elseif($internLearner->status === 'pending')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                @elseif($internLearner->status === 'terminated')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Withdrawn</span>
                                @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-700">{{ $internLearner->status_label }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $internLearner->start_date ? $internLearner->start_date->format('Y-m-d') : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('dashboard.interns-learners.view', $internLearner->id) }}" 
                                   class="text-kb-600 hover:text-kb-900">View</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if($internsLearners->hasPages())
        <div class="mt-4 flex justify-end">
            {{ $internsLearners->withQueryString()->links() }}
        </div>
        @endif
        @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12">
            <div class="text-center py-12">
                <div class="mx-auto h-24 w-24 text-gray-400 mb-4">
                    <i class="fas fa-users text-6xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No learners from LMIS</h3>
                <p class="text-gray-500 mb-2">
                    @if(!empty($lmisError))
                        Fix the connection above, then refresh.
                    @else
                        Enroll learners in LMIS — they will appear here automatically.
                    @endif
                </p>
            </div>
        </div>
        @endif
    </div>
@endsection
