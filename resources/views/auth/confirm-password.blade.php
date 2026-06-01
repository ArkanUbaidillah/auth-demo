<x-layouts.guest>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Ini adalah area aman. Konfirmasi password Anda sebelum melanjutkan.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password"
                name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="flex justify-end">
            <x-primary-button>{{ __('Konfirmasi') }}</x-primary-button>
        </div>
    </form>
</x-layouts.guest>
