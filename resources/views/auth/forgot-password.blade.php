<x-layouts.guest>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Lupa password? Masukkan email Anda dan kami akan mengirim link reset password.') }}
    </div>

    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ session('status') }}
        </div>
    @endif

    <h2 class="text-xl font-bold text-gray-800 mb-6 text-center">Lupa Password</h2>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email"
                name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="flex justify-end">
            <x-primary-button>{{ __('Kirim Link Reset') }}</x-primary-button>
        </div>
    </form>
</x-layouts.guest>
