<x-guest-layout>
    <p class="mb-4 text-sm text-gray-600">
        {{ __('Enter the 6-digit code sent to :email.', ['email' => $email]) }}
    </p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('two-factor.store') }}">
        @csrf

        <div>
            <x-input-label for="code" :value="__('Sign-in code')" />
            <x-text-input id="code" class="block mt-1 w-full" type="text" name="code" inputmode="numeric" autocomplete="one-time-code" autofocus required />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Continue') }}
            </x-primary-button>
        </div>
    </form>

    <form method="POST" action="{{ route('two-factor.resend') }}" class="mt-4">
        @csrf
        <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900">
            {{ __('Email a new code') }}
        </button>
    </form>
</x-guest-layout>
