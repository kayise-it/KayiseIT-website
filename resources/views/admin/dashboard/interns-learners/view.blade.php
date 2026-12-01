@extends('admin.dashboard.layout')

@section('page-title', 'View Intern/Learner')

@section('content')
    <div class="p-6">
        @if(session('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <div class="mb-6">
            <a href="{{ route('dashboard.interns-learners') }}" class="text-kb-600 hover:text-kb-800">
                <i class="fas fa-arrow-left mr-2"></i> Back to Interns & Learners
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ $internLearner->full_name }}</h2>
                    <p class="text-gray-600 mt-1">{{ $internLearner->email }}</p>
                    @if($internLearner->student_number)
                    <p class="text-sm text-gray-500 mt-1">{{ $internLearner->student_number }}</p>
                    @endif
                </div>
                <span class="text-xs uppercase tracking-wide text-gray-500 bg-gray-100 px-2 py-1 rounded">LMIS</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $internLearner->full_name }}</dd>
                        </div>
                        @if($internLearner->date_of_birth)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $internLearner->date_of_birth->format('Y-m-d') }}</dd>
                        </div>
                        @endif
                        @if($internLearner->gender)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Gender</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $internLearner->gender }}</dd>
                        </div>
                        @endif
                        @if($internLearner->phone)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Phone</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $internLearner->phone }}</dd>
                        </div>
                        @endif
                        @if($internLearner->address)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Address</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $internLearner->address }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Programme & Status</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Programme</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $internLearner->programme_name ?: 'No programme' }}</dd>
                        </div>
                        @if($internLearner->intake_name)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Intake</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $internLearner->intake_name }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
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
                            </dd>
                        </div>
                        @if($internLearner->start_date)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Start Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $internLearner->start_date->format('Y-m-d') }}</dd>
                        </div>
                        @endif
                        @if($internLearner->end_date)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">End Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $internLearner->end_date->format('Y-m-d') }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
