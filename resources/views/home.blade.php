@extends('layouts.app')

@section('title', 'Belajar Pariwisata dari Perjalanan Nyata')

@section('content')
    <main>
        <section class="border-b border-neutral-200 bg-white text-neutral-900">
            <div class="page-shell grid min-h-[520px] items-center py-16 md:grid-cols-[1.05fr_.95fr]">
                <div class="max-w-2xl">
                    <p class="mb-6 text-xs font-semibold uppercase tracking-[.24em] text-neutral-500">Belajar di luar ruang kelas</p>
                    <h1 class="text-4xl font-bold leading-tight sm:text-5xl lg:text-6xl">Perjalanan yang membuka wawasan.</h1>
                    <p class="mt-7 max-w-xl text-base leading-7 text-neutral-600 sm:text-lg">Temukan cara baru memahami budaya, alam, dan keramahan Indonesia melalui pendidikan pariwisata yang dekat dengan kehidupan nyata.</p>
                    <div class="mt-9 flex flex-wrap gap-3">
                        <a href="{{ route('packages.index') }}" class="rounded-md bg-neutral-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">Jelajahi paket eduwisata <span aria-hidden="true">→</span></a>
                        <a href="#tentang" class="rounded-md border border-neutral-300 px-6 py-3 text-sm font-semibold hover:bg-neutral-100">Kenali kampus</a>
                    </div>
                    <div class="mt-14 flex gap-10 border-t border-neutral-200 pt-6">
                        <div><p class="text-2xl font-semibold">12+</p><p class="mt-1 text-xs text-neutral-500">tahun pengalaman</p></div>
                        <div><p class="text-2xl font-semibold">4</p><p class="mt-1 text-xs text-neutral-500">program vokasi</p></div>
                        <div><p class="text-2xl font-semibold">100%</p><p class="mt-1 text-xs text-neutral-500">praktik bermakna</p></div>
                    </div>
                </div>
                <div class="hidden justify-self-end md:block">
                    <div class="w-64 rounded-lg border border-neutral-200 p-2">
                        <img class="h-[340px] w-full rounded object-cover" src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=900&q=85" alt="Pemandangan perjalanan edukatif di pesisir" loading="eager">
                    </div>
                </div>
            </div>
        </section>

        <section id="tentang" class="page-shell section-space grid gap-12 md:grid-cols-2 md:items-center">
            <div class="relative">
                <img class="h-[420px] w-full rounded-[2rem] object-cover" src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1200&q=85" alt="Mahasiswa belajar dan berdiskusi dalam perjalanan" loading="lazy">
                <div class="soft-shadow absolute -bottom-6 right-4 max-w-[230px] rounded-2xl bg-white p-5 sm:right-8">
                    <p class="text-xs font-semibold uppercase tracking-widest text-coral-600">Belajar bersama</p>
                    <p class="mt-2 font-semibold">Pengalaman nyata, cerita yang dibawa pulang.</p>
                </div>
            </div>
            <div class="py-5 md:pl-8">
                <p class="text-xs font-bold uppercase tracking-[.2em] text-coral-600">Sambutan direktur</p>
                <h2 class="mt-4 text-4xl leading-tight sm:text-5xl">Pariwisata dimulai dari rasa ingin tahu.</h2>
                <p class="mt-6 leading-7 text-forest-950/70">Selamat datang di Politeknik Pariwisata Nusantara. Kami percaya setiap perjalanan adalah ruang belajar. Di sini mahasiswa mengembangkan keahlian profesional sekaligus kepekaan terhadap budaya, komunitas, dan kelestarian lingkungan.</p>
                <p class="mt-4 leading-7 text-forest-950/70">Mari bertumbuh bersama dan menciptakan masa depan pariwisata Indonesia yang lebih baik.</p>
                <p class="mt-7 font-semibold">Dr. Ratna Widyasari, M.Par.</p>
                <p class="text-sm text-forest-950/60">Direktur</p>
                <div class="mt-10 grid grid-cols-2 gap-6 border-t border-forest-950/10 pt-6">
                    <div><p class="font-serif text-2xl">Visi</p><p class="mt-2 text-sm leading-6 text-forest-950/65">Menjadi pusat pendidikan vokasi pariwisata yang unggul dan berdampak.</p></div>
                    <div><p class="font-serif text-2xl">Misi</p><p class="mt-2 text-sm leading-6 text-forest-950/65">Belajar, berkolaborasi, dan berinovasi bersama industri dan masyarakat.</p></div>
                </div>
            </div>
        </section>

        <section id="program" class="border-y border-neutral-200 bg-neutral-50">
            <div class="page-shell section-space">
                <div class="flex flex-wrap items-end justify-between gap-5">
                    <div><p class="text-xs font-bold uppercase tracking-[.2em] text-coral-600">Belajar sesuai minat</p><h2 class="mt-3 text-4xl sm:text-5xl">Program studi</h2></div>
                    <p class="max-w-md text-sm leading-6 text-forest-950/65">Kurikulum vokasi yang menggabungkan fondasi akademik dengan praktik industri pariwisata.</p>
                </div>
                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @forelse ($programs as $program)
                        <article class="rounded-2xl bg-white p-6 transition hover:-translate-y-1">
                            <span class="grid size-11 place-items-center rounded-full bg-sand-100 text-lg text-forest-800">✳</span>
                            <p class="mt-6 text-xs font-semibold uppercase tracking-widest text-coral-600">{{ $program->degree }}</p>
                            <h3 class="mt-2 text-2xl">{{ $program->name }}</h3>
                            <p class="mt-3 text-sm leading-6 text-forest-950/65">{{ $program->description }}</p>
                        </article>
                    @empty
                        <p class="text-forest-950/60">Informasi program studi akan segera tersedia.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="page-shell section-space">
            <div class="flex flex-wrap items-end justify-between gap-5">
                <div><p class="text-xs font-bold uppercase tracking-[.2em] text-coral-600">Ruang untuk bertumbuh</p><h2 class="mt-3 text-4xl sm:text-5xl">Fasilitas kampus</h2></div>
                <p class="max-w-md text-sm leading-6 text-forest-950/65">Lingkungan belajar yang mendukung kreativitas, kolaborasi, dan praktik profesional.</p>
            </div>
            <div class="mt-10 grid gap-5 md:grid-cols-3">
                @forelse ($facilities as $facility)
                    <article class="overflow-hidden rounded-2xl bg-white shadow-sm">
                        @if ($facility->image_url)
                            <img class="h-52 w-full object-cover" src="{{ $facility->image_url }}" alt="{{ $facility->name }}" loading="lazy">
                        @else
                            <div class="h-52 bg-gradient-to-br from-forest-800 to-forest-950"></div>
                        @endif
                        <div class="p-6"><h3 class="text-2xl">{{ $facility->name }}</h3><p class="mt-2 text-sm leading-6 text-forest-950/65">{{ $facility->description }}</p></div>
                    </article>
                @empty
                    <p class="text-forest-950/60">Informasi fasilitas akan segera tersedia.</p>
                @endforelse
            </div>
        </section>

        <section class="border-y border-neutral-200 bg-neutral-50">
            <div class="page-shell section-space">
                <div class="flex flex-wrap items-end justify-between gap-5">
                    <div><p class="text-xs font-bold uppercase tracking-[.2em] text-neutral-500">Belajar sambil menjelajah</p><h2 class="mt-3 text-4xl sm:text-5xl">Paket wisata edukasi</h2></div>
                    <a href="{{ route('packages.index') }}" class="rounded-md border border-neutral-300 px-6 py-3 text-sm font-semibold hover:bg-neutral-100">Lihat semua paket <span aria-hidden="true">→</span></a>
                </div>
                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @forelse ($packages as $package)
                        @include('packages.card', ['package' => $package])
                    @empty
                        <div class="rounded-md border border-neutral-200 bg-white p-7 text-neutral-600">Paket perjalanan baru sedang disiapkan.</div>
                    @endforelse
                </div>
            </div>
        </section>

        <section id="berita" class="page-shell section-space">
            <div class="grid gap-14 lg:grid-cols-[1.4fr_.8fr]">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[.2em] text-coral-600">Kabar dari kampus</p>
                    <h2 class="mt-3 text-4xl sm:text-5xl">Berita terbaru</h2>
                    <div class="mt-8 divide-y divide-forest-950/10">
                        @forelse ($news as $item)
                            <article class="grid gap-4 py-5 sm:grid-cols-[130px_1fr]">
                                @if ($item->image_url)
                                    <img class="h-28 w-full rounded-xl object-cover" src="{{ $item->image_url }}" alt="" loading="lazy">
                                @else
                                    <div class="h-28 rounded-xl bg-sand-100"></div>
                                @endif
                                <div>
                                    <p class="text-xs text-forest-950/50">{{ $item->published_at->locale('id')->translatedFormat('d F Y') }}</p>
                                    <h3 class="mt-2 text-2xl">{{ $item->title }}</h3>
                                    <p class="mt-2 text-sm leading-6 text-forest-950/65">{{ $item->excerpt }}</p>
                                </div>
                            </article>
                        @empty
                            <p class="py-6 text-sm text-forest-950/60">Berita kampus akan segera hadir.</p>
                        @endforelse
                    </div>
                </div>
                <aside>
                    <p class="text-xs font-bold uppercase tracking-[.2em] text-coral-600">Jangan terlewat</p>
                    <h2 class="mt-3 text-4xl">Pengumuman</h2>
                    <div class="mt-8 space-y-4">
                        @forelse ($announcements as $announcement)
                            <article class="rounded-2xl bg-sand-100 p-5">
                                <p class="text-xs text-forest-950/50">{{ $announcement->published_at->locale('id')->translatedFormat('d F Y') }}</p>
                                <h3 class="mt-2 text-xl">{{ $announcement->title }}</h3>
                                <p class="mt-2 text-sm leading-6 text-forest-950/65">{{ Str::limit($announcement->body, 140) }}</p>
                            </article>
                        @empty
                            <p class="rounded-2xl bg-sand-100 p-5 text-sm text-forest-950/60">Belum ada pengumuman.</p>
                        @endforelse
                    </div>
                </aside>
            </div>
        </section>

        <section class="page-shell pb-20">
            <div class="border-y border-neutral-200 bg-neutral-50 px-7 py-12 sm:px-12 md:flex md:items-center md:justify-between">
                <div><p class="text-xs font-bold uppercase tracking-[.2em] text-neutral-500">Ayo mulai perjalananmu</p><h2 class="mt-3 max-w-2xl text-3xl font-bold sm:text-4xl">Siap belajar dari dunia yang lebih luas?</h2></div>
                <a href="{{ route('packages.index') }}" class="mt-7 inline-flex shrink-0 rounded-md bg-neutral-900 px-6 py-3 text-sm font-bold text-white hover:bg-neutral-700 md:mt-0">Temukan pengalaman <span class="ml-3" aria-hidden="true">→</span></a>
            </div>
        </section>
    </main>
@endsection
