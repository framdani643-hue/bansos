<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Sistem Bantuan Pangan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root{
            --grain-50:#FBF8F1; --grain-100:#F3ECDC; --grain-200:#E6D9BC;
            --grain-400:#C9A964; --grain-600:#A67C2E; --grain-800:#6B4E1F; --grain-900:#3D2C12;
            --terracotta-500:#C1623E; --terracotta-600:#A24E2F;
            --leaf-500:#5F7C4C; --leaf-600:#4A6339; --leaf-100:#E4EBDB;
            --ink:#2A2620;
        }
        body{ font-family:'Inter',ui-sans-serif,system-ui,sans-serif; background:var(--grain-50); color:var(--ink); }
        .font-display{ font-family:'Fraunces',Georgia,serif; }
    </style>
</head>
<body class="min-h-screen">

    {{-- Top Navigation --}}
    <nav class="bg-white/80 backdrop-blur-md border-b border-[var(--grain-200)] sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:var(--leaf-500)">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M12 2v20M12 2c-4 2-6 5-6 9s2 7 6 9M12 2c4 2 6 5 6 9s-2 7-6 9"/></svg>
                    </div>
                    <span class="font-display text-base tracking-tight" style="color:var(--grain-900)">Bantuan Pangan</span>
                </div>
                <div class="flex items-center gap-1">
                    @auth
                        @php($unreadCount = Auth::user()?->unreadNotificationsCount() ?? 0)
                    @endauth
                    <a href="{{ route('masyarakat.dashboard') }}" class="px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('masyarakat.dashboard') ? 'bg-[var(--leaf-100)]' : 'hover:bg-[var(--grain-100)]' }}" style="color:var(--grain-800)">Dashboard</a>
                    <a href="{{ route('masyarakat.hasil') }}" class="px-3 py-2 text-sm font-medium rounded-lg transition-colors hover:bg-[var(--grain-100)]" style="color:var(--grain-800)">Hasil</a>
                    <a href="{{ route('masyarakat.distribusi') }}" class="px-3 py-2 text-sm font-medium rounded-lg transition-colors hover:bg-[var(--grain-100)]" style="color:var(--grain-800)">Bantuan</a>
                    <a href="{{ route('masyarakat.profil.edit') }}" class="px-3 py-2 text-sm font-medium rounded-lg transition-colors hover:bg-[var(--grain-100)]" style="color:var(--grain-800)">Profil</a>
                    <div class="relative mx-1">
                        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">
                            Notifikasi {{ $unreadCount ?? 0 }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="ml-2">
                        @csrf
                        <button type="submit" class="px-3 py-2 text-sm font-medium rounded-lg transition-colors hover:bg-red-50 text-red-600">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
        @yield('content')
    </main>

</body>
</html>
