@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
    <main class="page-shell grid min-h-[70vh] items-center py-16 md:grid-cols-2">
        <div class="hidden pr-14 md:block">
            <p class="text-xs font-bold uppercase tracking-[.2em] text-coral-600">Area pengelola</p>
            <h1 class="mt-4 text-5xl leading-tight">Cerita perjalanan dimulai dari sini.</h1>
            <p class="mt-5 leading-7 text-forest-950/65">Masuk untuk mengelola paket wisata edukasi dan galeri Politeknik Pariwisata Nusantara.</p>
        </div>
        <div class="mx-auto w-full max-w-md rounded-3xl bg-white p-7 soft-shadow sm:p-10">
            <p class="text-xs font-bold uppercase tracking-[.2em] text-coral-600">Selamat datang kembali</p>
            <h2 class="mt-3 text-4xl">Masuk ke dashboard</h2>
            <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full rounded-xl border border-forest-950/15 px-4 py-3 outline-none focus:border-forest-800 focus:ring-2 focus:ring-forest-800/15">
                    @error('email') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold">Kata sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-forest-950/15 px-4 py-3 outline-none focus:border-forest-800 focus:ring-2 focus:ring-forest-800/15">
                    @error('password') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <label class="flex items-center gap-2 text-sm text-forest-950/70"><input type="checkbox" name="remember" value="1" class="rounded border-forest-950/30 text-forest-800 focus:ring-forest-800"> Ingat saya</label>
                <button class="w-full rounded-full bg-forest-900 px-5 py-4 text-sm font-bold text-white hover:bg-forest-800">Masuk</button>
            </form>
            <a href="{{ route('home') }}" class="mt-6 inline-block text-sm text-forest-950/60 hover:text-forest-950">← Kembali ke halaman utama</a>
        </div>
    </main>
@endsection
