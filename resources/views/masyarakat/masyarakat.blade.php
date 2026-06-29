<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Bantuan Pangan')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-blue-700 text-white shadow">
        <div class="max-w-5xl mx-auto px-4 py-3 flex justify-between items-center">
            <span class="font-bold text-lg">🌾 Bantuan Pangan</span>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('masyarakat.dashboard') }}"
                   class="hover:underline {{ request()->routeIs('masyarakat.dashboard') ? 'font-bold' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('masyarakat.hasil') }}"
                   class="hover:underline {{ request()->routeIs('masyarakat.hasil') ? 'font-bold' : '' }}">
                    Hasil Kelayakan
                </a>
                <a href="{{ route('masyarakat.distribusi') }}"
                   class="hover:underline {{ request()->routeIs('masyarakat.distribusi') ? 'font-bold' : '' }}">
                    Distribusi
                </a>
                <a href="{{ route('masyarakat.profil.edit') }}"
                   class="hover:underline {{ request()->routeIs('masyarakat.profil.*') ? 'font-bold' : '' }}">
                    Profil
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:underline text-red-200">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="max-w-5xl mx-auto px-4 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- Content --}}
    <main class="max-w-5xl mx-auto px-4 py-6">
        @yield('content')
    </main>

</body>
</html>
