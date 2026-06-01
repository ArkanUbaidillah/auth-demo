<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Auth Demo — Laravel Breeze</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50">
    <div class="min-h-screen flex flex-col items-center justify-center">
        <div class="text-center max-w-lg px-6">
            <h1 class="text-4xl font-bold text-indigo-600 mb-4">Auth Demo</h1>
            <p class="text-gray-600 mb-8">
                Proyek latihan Laravel Authentication &amp; Breeze.<br>
                Mata Kuliah Pemrograman Web — Universitas Andalas
            </p>
            <div class="flex gap-4 justify-center">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="px-6 py-3 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                        Dashboard →
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="px-6 py-3 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                        class="px-6 py-3 bg-white border border-indigo-600 text-indigo-600 rounded-lg font-medium hover:bg-indigo-50 transition">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </div>
</body>
</html>
