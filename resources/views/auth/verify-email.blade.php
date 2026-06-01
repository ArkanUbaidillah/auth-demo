<x-layouts.guest>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Terima kasih sudah mendaftar! Sebelum mulai, tolong verifikasi email Anda dengan klik link yang kami kirim.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('Link verifikasi baru sudah dikirim ke email Anda.') }}
        </div>
    @endif

    <div class="flex items-center justify-between mt-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>{{ __('Kirim Ulang Email Verifikasi') }}</x-primary-button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-gray-600 hover:underline">
                {{ __('Logout') }}
            </button>
        </form>
    </div>
</x-layouts.guest>
