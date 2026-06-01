<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Kartu Selamat Datang --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        Selamat datang, {{ Auth::user()->name }}! 👋
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-indigo-50 rounded-lg p-4">
                            <p class="text-xs text-indigo-500 font-semibold uppercase tracking-wide">Nama</p>
                            <p class="text-gray-800 font-medium mt-1">{{ Auth::user()->name }}</p>
                        </div>
                        <div class="bg-indigo-50 rounded-lg p-4">
                            <p class="text-xs text-indigo-500 font-semibold uppercase tracking-wide">Email</p>
                            <p class="text-gray-800 font-medium mt-1">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="bg-indigo-50 rounded-lg p-4">
                            <p class="text-xs text-indigo-500 font-semibold uppercase tracking-wide">No. HP</p>
                            <p class="text-gray-800 font-medium mt-1">{{ Auth::user()->no_hp ?? 'Belum diisi' }}</p>
                        </div>
                        <div class="bg-indigo-50 rounded-lg p-4">
                            <p class="text-xs text-indigo-500 font-semibold uppercase tracking-wide">Role</p>
                            <p class="mt-1">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    {{ Auth::user()->role === 'admin' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ Auth::user()->role ?? 'user' }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contoh penggunaan @auth @guest dari modul --}}
            @auth
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-sm text-green-700">
                ✓ Kamu sedang login sebagai: <strong>{{ auth()->user()->email }}</strong>
                (ID: {{ Auth::id() }})
            </div>
            @endauth

            {{-- Tombol aksi --}}
            <div class="flex gap-4 flex-wrap">
                <a href="{{ route('profile.edit') }}"
                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 shadow-sm">
                    ✏ Edit Profil
                </a>
                @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-red-700 shadow-sm">
                    ⚙ Panel Admin
                </a>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
