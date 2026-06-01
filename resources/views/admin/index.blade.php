<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ⚙ Panel Admin — Daftar Semua User
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    {{-- Statistik --}}
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-6">
                        <div class="bg-indigo-50 rounded-lg p-4 text-center">
                            <p class="text-2xl font-bold text-indigo-600">{{ $users->count() }}</p>
                            <p class="text-xs text-gray-500 mt-1">Total User</p>
                        </div>
                        <div class="bg-red-50 rounded-lg p-4 text-center">
                            <p class="text-2xl font-bold text-red-600">{{ $users->where('role','admin')->count() }}</p>
                            <p class="text-xs text-gray-500 mt-1">Admin</p>
                        </div>
                        <div class="bg-blue-50 rounded-lg p-4 text-center">
                            <p class="text-2xl font-bold text-blue-600">{{ $users->where('role','user')->count() }}</p>
                            <p class="text-xs text-gray-500 mt-1">User Biasa</p>
                        </div>
                    </div>

                    {{-- Tabel User --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3 border border-gray-200 text-gray-600">No</th>
                                    <th class="px-4 py-3 border border-gray-200 text-gray-600">Nama</th>
                                    <th class="px-4 py-3 border border-gray-200 text-gray-600">Email</th>
                                    <th class="px-4 py-3 border border-gray-200 text-gray-600">No. HP</th>
                                    <th class="px-4 py-3 border border-gray-200 text-gray-600">Role</th>
                                    <th class="px-4 py-3 border border-gray-200 text-gray-600">Terdaftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $i => $user)
                                <tr class="border-t hover:bg-gray-50 {{ $user->id === Auth::id() ? 'bg-yellow-50' : '' }}">
                                    <td class="px-4 py-3 border border-gray-200 text-gray-500">{{ $i + 1 }}</td>
                                    <td class="px-4 py-3 border border-gray-200 font-medium text-gray-800">
                                        {{ $user->name }}
                                        @if($user->id === Auth::id())
                                            <span class="text-xs text-yellow-600">(Kamu)</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 border border-gray-200 text-gray-600">{{ $user->email }}</td>
                                    <td class="px-4 py-3 border border-gray-200 text-gray-600">{{ $user->no_hp ?? '-' }}</td>
                                    <td class="px-4 py-3 border border-gray-200">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                                            {{ $user->role === 'admin'
                                                ? 'bg-red-100 text-red-700'
                                                : 'bg-blue-100 text-blue-700' }}">
                                            {{ $user->role }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 border border-gray-200 text-gray-500">
                                        {{ $user->created_at->format('d M Y') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-md text-xs text-yellow-700">
                        <strong>Cara set admin:</strong> Jalankan di MySQL —
                        <code class="bg-yellow-100 px-1 py-0.5 rounded">
                            UPDATE users SET role='admin' WHERE email='emailkamu@gmail.com';
                        </code>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
