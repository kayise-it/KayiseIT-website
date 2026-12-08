<x-guest-layout>
    @if($employee)
        <h1 class="text-lg font-semibold text-gray-900">Set your password</h1>
        <p class="mt-2 mb-4 text-sm text-gray-600">
            This link is for {{ $employee->first_name }}. Choose a password for {{ $employee->email }}. The link works once.
        </p>

        <form method="POST" action="{{ route('staff.account-claim.store', ['token' => $token]) }}">
            @csrf

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autofocus autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button>
                    {{ __('Save password') }}
                </x-primary-button>
            </div>
        </form>
    @else
        <h1 class="text-lg font-semibold text-gray-900">This link is closed</h1>
        <p class="mt-2 text-sm text-gray-600">{{ session('error', 'This link has already been used or is not valid.') }}</p>
        <p class="mt-4">
            <a href="{{ route('login') }}" class="text-sm text-gray-700 underline">Go to login</a>
        </p>
    @endif
</x-guest-layout>
