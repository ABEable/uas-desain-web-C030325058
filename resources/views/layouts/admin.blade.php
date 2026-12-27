<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Pengelola Polpar Nusantara</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-sand-50">
    <header class="border-b border-forest-950/10 bg-white">
        <div class="page-shell flex min-h-18 items-center justify-between gap-5">
            <a href="{{ route('admin.dashboard') }}" class="font-bold tracking-wide">POLPAR <span class="font-normal text-forest-950/55">· Pengelola</span></a>
            <div class="flex items-center gap-4 text-sm">
                <span class="hidden text-forest-950/60 sm:inline">{{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role) }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="font-semibold text-coral-600 hover:text-coral-500">Keluar</button></form>
            </div>
        </div>
    </header>
    <div class="page-shell grid gap-8 py-8 lg:grid-cols-[220px_1fr]">
        <aside>
            <nav class="flex gap-2 overflow-x-auto lg:flex-col">
                <a href="{{ route('admin.dashboard') }}" class="shrink-0 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-forest-900 text-white' : 'hover:bg-sand-100' }}">Ringkasan</a>
                <a href="{{ route('admin.packages.index') }}" class="shrink-0 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('admin.packages.*') ? 'bg-forest-900 text-white' : 'hover:bg-sand-100' }}">Paket wisata & galeri</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}" class="shrink-0 rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs('admin.users.*') ? 'bg-forest-900 text-white' : 'hover:bg-sand-100' }}">Pengguna</a>
                @endif
                <a href="{{ route('home') }}" class="shrink-0 rounded-xl px-4 py-3 text-sm font-semibold hover:bg-sand-100">Lihat situs publik ↗</a>
            </nav>
        </aside>
        <main class="min-w-0">
            @if (session('status'))
                <div class="mb-6 rounded-xl bg-emerald-100 px-5 py-3 text-sm text-emerald-900" role="status">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
