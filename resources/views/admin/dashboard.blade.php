@extends('layouts.admin')

@section('title', 'Ringkasan')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-xs font-bold uppercase tracking-[.2em] text-coral-600">Ruang pengelola</p><h1 class="mt-2 text-4xl">Selamat datang, {{ auth()->user()->name }}</h1><p class="mt-2 text-sm text-forest-950/60">Kelola cerita dan pengalaman belajar kampus.</p></div>
        <a href="{{ route('admin.packages.create') }}" class="rounded-full bg-coral-500 px-5 py-3 text-sm font-bold text-white hover:bg-coral-600">+ Paket baru</a>
    </div>
    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([['Semua paket', $packageCount], ['Dipublikasikan', $publishedCount], ['Berita kampus', $newsCount], ['Pengguna', $userCount ?? '—']] as [$label, $count])
            <article class="rounded-2xl bg-white p-5"><p class="text-sm text-forest-950/55">{{ $label }}</p><p class="mt-3 text-3xl font-semibold">{{ $count }}</p></article>
        @endforeach
    </div>
    <section class="mt-8 rounded-2xl bg-white p-5 sm:p-7">
        <div class="flex items-center justify-between gap-4"><h2 class="text-2xl">Paket terbaru</h2><a href="{{ route('admin.packages.index') }}" class="text-sm font-semibold text-coral-600">Kelola semua →</a></div>
        <div class="mt-5 divide-y divide-forest-950/10">
            @forelse ($latestPackages as $package)
                <div class="flex flex-wrap items-center justify-between gap-3 py-4">
                    <div><p class="font-semibold">{{ $package->title }}</p><p class="mt-1 text-xs text-forest-950/55">{{ $package->category }} · {{ $package->location }}</p></div>
                    <div class="flex items-center gap-4"><span class="rounded-full px-3 py-1 text-xs {{ $package->is_published ? 'bg-emerald-100 text-emerald-900' : 'bg-amber-100 text-amber-900' }}">{{ $package->is_published ? 'Terbit' : 'Draft' }}</span><a href="{{ route('admin.packages.edit', $package) }}" class="text-sm font-semibold">Edit</a></div>
                </div>
            @empty
                <p class="py-6 text-sm text-forest-950/60">Belum ada paket. Tambahkan paket pertama Anda.</p>
            @endforelse
        </div>
    </section>
@endsection
