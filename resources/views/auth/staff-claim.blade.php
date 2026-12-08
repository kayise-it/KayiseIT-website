<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h1 class="text-lg font-semibold text-gray-900">{{ __('Claim your staff profile') }}</h1>
    <p class="mt-2 text-sm text-gray-600">
        {{ __('This page is for employees whose profile has not been claimed yet. Enter your work email. You will choose a password next.') }}
    </p>

    @auth
        <div class="mt-4 rounded-md bg-amber-50 px-3 py-2 text-sm text-amber-800">
            <p>{{ __('You are signed in as :email. Sign out before claiming a profile.', ['email' => auth()->user()->email]) }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <input type="hidden" name="redirect" value="/staffClaim">
                <button type="submit" class="underline font-medium">{{ __('Sign out') }}</button>
            </form>
        </div>
    @endauth

    <form method="POST" action="{{ route('staff.claim.store') }}" class="mt-6">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Work email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already have a password? Log in') }}
            </a>

            <x-primary-button class="ml-3">
                {{ __('Claim profile') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
