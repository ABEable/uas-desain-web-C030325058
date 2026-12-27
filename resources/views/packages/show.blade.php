@extends('layouts.app')

@section('title', $package->title)
@section('description', $package->summary)

@php
    $cover = $package->cover_image
        ? (str_starts_with($package->cover_image, 'http') ? $package->cover_image : \Illuminate\Support\Facades\Storage::disk('public')->url($package->cover_image))
        : 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1800&q=85';
@endphp

@section('content')
    <main>
        <section class="border-b border-neutral-200 bg-white">
            <div class="page-shell py-12">
                <a href="{{ route('packages.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">← Semua paket</a>
                <p class="mt-6 text-xs font-bold uppercase tracking-[.2em] text-neutral-500">{{ $package->category }} · {{ $package->location }}</p>
                <h1 class="mt-3 max-w-4xl text-4xl font-bold sm:text-5xl">{{ $package->title }}</h1>
                <p class="mt-4 max-w-2xl text-lg leading-7 text-neutral-600">{{ $package->summary }}</p>
            </div>
        </section>

        <section class="page-shell grid gap-12 py-14 lg:grid-cols-[1fr_340px]">
            <div>
                <img src="{{ $cover }}" alt="{{ $package->title }}" class="mb-8 max-h-[480px] w-full rounded-md border border-neutral-200 object-cover">
                <div class="flex flex-wrap gap-3">
                    <span class="rounded-full bg-sand-100 px-4 py-2 text-sm">{{ $package->duration_days }} hari pengalaman</span>
                    <span class="rounded-full bg-sand-100 px-4 py-2 text-sm">Lokasi: {{ $package->location }}</span>
                </div>
                <h2 class="mt-10 text-3xl">Tentang perjalanan ini</h2>
                <div class="mt-4 whitespace-pre-line leading-8 text-forest-950/70">{{ $package->description }}</div>
                <h2 class="mt-10 text-3xl">Yang akan Anda pelajari</h2>
                <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                    @foreach ($package->highlights ?? [] as $highlight)
                        <li class="flex gap-3 rounded-xl bg-sand-100 p-4 text-sm leading-6"><span class="text-coral-600">✳</span>{{ $highlight }}</li>
                    @endforeach
                </ul>
                @if ($package->gallery_images)
                    <h2 class="mt-12 text-3xl">Galeri perjalanan</h2>
                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        @foreach ($package->gallery_images as $image)
                            <img src="{{ str_starts_with($image, 'http') ? $image : \Illuminate\Support\Facades\Storage::disk('public')->url($image) }}" alt="Galeri {{ $package->title }}" class="h-64 w-full rounded-2xl object-cover" loading="lazy">
                        @endforeach
                    </div>
                @endif
            </div>
            <aside class="h-fit rounded-md border border-neutral-200 bg-white p-7 lg:sticky lg:top-8">
                <p class="text-xs font-bold uppercase tracking-[.2em] text-neutral-500">Investasi pengalaman</p>
                <p class="mt-3 text-3xl font-semibold">Rp{{ number_format($package->price, 0, ',', '.') }}</p>
                <p class="mt-1 text-sm text-neutral-500">per orang · {{ $package->duration_days }} hari</p>
                <div class="my-6 border-t border-neutral-200"></div>
                <p class="text-sm leading-6 text-neutral-600">Tertarik dengan paket ini? Hubungi tim kami untuk jadwal dan informasi peserta.</p>
                <a href="mailto:halo@polpar-nusantara.ac.id?subject={{ rawurlencode('Informasi '.$package->title) }}" class="mt-6 block rounded-md bg-neutral-900 px-5 py-4 text-center text-sm font-bold text-white hover:bg-neutral-700">Tanyakan paket ini</a>
                <p class="mt-4 text-center text-xs text-neutral-500">Kami akan membantu merancang pengalaman belajar Anda.</p>
            </aside>
        </section>

        @if ($relatedPackages->isNotEmpty())
            <section class="border-t border-neutral-200 bg-neutral-50">
                <div class="page-shell section-space">
                    <h2 class="text-4xl">Jelajahi juga</h2>
                    <div class="mt-8 grid gap-6 md:grid-cols-3">
                        @foreach ($relatedPackages as $related)
                            @include('packages.card', ['package' => $related])
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </main>
@endsection
