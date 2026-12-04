@extends('admin.dashboard.layout')

@section('page-title', 'My contract')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-lg shadow p-8 max-w-xl">
        <h1 class="text-xl font-bold text-gray-900">My contract</h1>
        @if($preparing)
            <p class="mt-2 text-gray-600">Your contract is being prepared. You'll get an email when it's ready, and you can then review and sign it here.</p>
        @else
            <p class="mt-2 text-gray-600">There's no contract for you yet. Contact the office if you were expecting one.</p>
        @endif
        <a href="{{ route('dashboard.profile') }}" class="mt-4 inline-block text-sm text-kb-100 underline">Back to my profile</a>
    </div>
</div>
@endsection
