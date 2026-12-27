<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Politeknik Pariwisata Nusantara') · Jelajah Berpengetahuan</title>
    <meta name="description" content="@yield('description', 'Belajar pariwisata melalui perjalanan, budaya, dan pengalaman nyata bersama Politeknik Pariwisata Nusantara.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="relative z-30 border-b border-neutral-200 bg-white" x-data="{ open: false }">
        <div class="page-shell flex min-h-20 items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="Politeknik Pariwisata Nusantara">
                <span class="grid size-11 place-items-center rounded-full border border-neutral-300 text-lg font-bold text-neutral-900">P</span>
                <span class="leading-tight">
                    <span class="block text-sm font-bold tracking-wide">POLITEKNIK</span>
                    <span class="block text-xs tracking-[.2em] text-neutral-600">PARIWISATA NUSANTARA</span>
                </span>
            </a>
            <button type="button" class="rounded-lg border border-forest-950/15 px-3 py-2 text-sm md:hidden" @click="open = !open" :aria-expanded="open">Menu</button>
            <nav class="hidden items-center gap-8 text-sm font-medium md:flex">
                <a class="transition hover:text-neutral-500" href="{{ route('home') }}#tentang">Tentang</a>
                <a class="transition hover:text-neutral-500" href="{{ route('home') }}#program">Program Studi</a>
                <a class="transition hover:text-neutral-500" href="{{ route('packages.index') }}">Paket Eduwisata</a>
                <a class="transition hover:text-neutral-500" href="{{ route('home') }}#berita">Berita</a>
                @auth
                    <a class="rounded-md bg-neutral-900 px-5 py-3 text-white hover:bg-neutral-700" href="{{ route('admin.dashboard') }}">Dashboard</a>
                @else
                    <a class="rounded-md border border-neutral-300 px-5 py-3 text-neutral-900 hover:bg-neutral-100" href="{{ route('login') }}">Login admin</a>
                @endauth
            </nav>
        </div>
        <nav x-cloak x-show="open" x-transition class="page-shell flex flex-col gap-4 pb-5 text-sm md:hidden">
            <a href="{{ route('home') }}#tentang">Tentang kampus</a>
            <a href="{{ route('home') }}#program">Program studi</a>
            <a href="{{ route('packages.index') }}">Paket eduwisata</a>
            <a href="{{ route('home') }}#berita">Berita & pengumuman</a>
            @auth
                <a href="{{ route('admin.dashboard') }}">Dashboard admin</a>
            @else
                <a href="{{ route('login') }}">Login admin</a>
            @endauth
        </nav>
    </header>

    @if (session('status'))
        <div class="page-shell mt-5 rounded-xl bg-emerald-100 px-5 py-3 text-sm text-emerald-900" role="status">{{ session('status') }}</div>
    @endif
    @yield('content')

    <footer class="border-t border-neutral-200 bg-white py-14 text-neutral-900">
        <div class="page-shell grid gap-10 md:grid-cols-3">
            <div>
                <p class="font-semibold tracking-wide">POLITEKNIK PARIWISATA NUSANTARA</p>
                <p class="mt-4 max-w-sm text-sm leading-6 text-neutral-600">Mencetak insan pariwisata yang berwawasan, terampil, dan siap menghadirkan perjalanan yang bermakna.</p>
            </div>
            <div>
                <p class="font-semibold">Jelajahi</p>
                <div class="mt-4 grid gap-3 text-sm text-neutral-600">
                    <a href="{{ route('home') }}#program" class="hover:text-neutral-900">Program studi</a>
                    <a href="{{ route('packages.index') }}" class="hover:text-neutral-900">Paket eduwisata</a>
                    <a href="{{ route('home') }}#berita" class="hover:text-neutral-900">Berita kampus</a>
                </div>
            </div>
            <div>
                <p class="font-semibold">Kunjungi kami</p>
                <p class="mt-4 text-sm leading-6 text-neutral-600">Jl. Pesisir Nusantara No. 8<br>Indonesia · Senin–Jumat, 08.00–16.00</p>
                <a class="mt-4 inline-block text-sm text-neutral-900 underline decoration-neutral-300 underline-offset-4" href="mailto:halo@polpar-nusantara.ac.id">halo@polpar-nusantara.ac.id</a>
            </div>
        </div>
        <div class="page-shell mt-10 border-t border-neutral-200 pt-5 text-xs text-neutral-500">© {{ date('Y') }} Politeknik Pariwisata Nusantara. Belajar, menjelajah, bertumbuh.</div>
    </footer>
</body>
</html>
