@extends('layouts.app')

@section('title', 'Paket Wisata Edukasi')

@section('content')
    <main>
        <section class="border-b border-neutral-200 bg-white py-16 text-neutral-900 sm:py-20">
            <div class="page-shell">
                <p class="text-xs font-bold uppercase tracking-[.2em] text-neutral-500">Koleksi pengalaman belajar</p>
                <h1 class="mt-4 max-w-3xl text-4xl font-bold sm:text-5xl">Jelajahi, pelajari, dan bawa pulang cerita.</h1>
                <p class="mt-5 max-w-2xl leading-7 text-neutral-600">Pilih perjalanan edukatif yang mempertemukan Anda dengan warisan budaya, alam, dan masyarakat lokal.</p>
                <form method="GET" action="{{ route('packages.index') }}" class="mt-9 grid gap-3 rounded-md border border-neutral-200 bg-white p-3 sm:grid-cols-[1fr_220px_auto]">
                    <label class="sr-only" for="q">Cari paket</label>
                    <input id="q" name="q" value="{{ request('q') }}" placeholder="Cari destinasi atau pengalaman..." class="min-w-0 rounded-md border border-neutral-300 px-4 py-3 text-sm text-neutral-900 outline-none placeholder:text-neutral-400 focus:ring-2 focus:ring-neutral-400">
                    <label class="sr-only" for="category">Kategori</label>
                    <select id="category" name="category" class="rounded-md border border-neutral-300 bg-white px-4 py-3 text-sm text-neutral-900 focus:ring-2 focus:ring-neutral-400">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-md bg-neutral-900 px-6 py-3 text-sm font-semibold text-white hover:bg-neutral-700">Cari paket</button>
                </form>
            </div>
        </section>

        <section class="page-shell section-space">
            <div class="mb-8 flex items-center justify-between">
                <p class="text-sm text-forest-950/60"><span class="font-semibold text-forest-950">{{ $packages->total() }}</span> pengalaman untuk dijelajahi</p>
                @if (request()->hasAny(['q', 'category']))
                    <a class="text-sm font-semibold text-coral-600" href="{{ route('packages.index') }}">Hapus filter</a>
                @endif
            </div>
            @if ($packages->isNotEmpty())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($packages as $package)
                        @include('packages.card', ['package' => $package])
                    @endforeach
                </div>
                <div class="mt-10">{{ $packages->links() }}</div>
            @else
                <div class="rounded-md border border-neutral-200 bg-neutral-50 px-6 py-16 text-center">
                    <p class="text-xs font-bold uppercase tracking-[.2em] text-coral-600">Belum ditemukan</p>
                    <h2 class="mt-3 text-3xl">Coba kata kunci lainnya</h2>
                    <p class="mt-2 text-sm text-forest-950/60">Belum ada paket yang sesuai dengan pencarian Anda.</p>
                    <a href="{{ route('packages.index') }}" class="mt-6 inline-flex rounded-md bg-neutral-900 px-5 py-3 text-sm font-semibold text-white">Tampilkan semua paket</a>
                </div>
            @endif
        </section>
    </main>
@endsection
