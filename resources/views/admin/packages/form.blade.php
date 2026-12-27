@extends('layouts.admin')

@section('title', $package->exists ? 'Edit paket' : 'Paket baru')

@section('content')
    <div class="mb-7">
        <a href="{{ route('admin.packages.index') }}" class="text-sm text-forest-950/60 hover:text-forest-950">← Kembali ke daftar paket</a>
        <h1 class="mt-3 text-4xl">{{ $package->exists ? 'Edit paket wisata' : 'Tambah paket wisata' }}</h1>
        <p class="mt-2 text-sm text-forest-950/60">Lengkapi detail pengalaman, harga, dan galeri untuk halaman publik.</p>
    </div>
    <form method="POST" enctype="multipart/form-data" action="{{ $package->exists ? route('admin.packages.update', $package) : route('admin.packages.store') }}" class="rounded-2xl bg-white p-5 sm:p-8" x-data="{ highlights: @js(old('highlights', $package->highlights ?? ['', '', ''])) }">
        @csrf
        @if ($package->exists) @method('PUT') @endif
        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 p-4 text-sm text-red-800"><p class="font-semibold">Periksa kembali isian berikut:</p><ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <div class="grid gap-5 md:grid-cols-2">
            <div class="md:col-span-2"><label for="title" class="mb-2 block text-sm font-semibold">Nama paket *</label><input id="title" name="title" required maxlength="160" value="{{ old('title', $package->title) }}" class="w-full rounded-xl border border-forest-950/15 px-4 py-3 focus:border-forest-800 focus:outline-none focus:ring-2 focus:ring-forest-800/15"></div>
            <div><label for="slug" class="mb-2 block text-sm font-semibold">Slug (opsional)</label><input id="slug" name="slug" value="{{ old('slug', $package->slug) }}" placeholder="dibuat-otomatis-dari-nama" class="w-full rounded-xl border border-forest-950/15 px-4 py-3 focus:border-forest-800 focus:outline-none focus:ring-2 focus:ring-forest-800/15"></div>
            <div><label for="category" class="mb-2 block text-sm font-semibold">Kategori *</label><input id="category" name="category" required maxlength="80" value="{{ old('category', $package->category) }}" placeholder="Budaya, Alam, Kuliner..." class="w-full rounded-xl border border-forest-950/15 px-4 py-3 focus:border-forest-800 focus:outline-none focus:ring-2 focus:ring-forest-800/15"></div>
            <div><label for="duration_days" class="mb-2 block text-sm font-semibold">Durasi (hari) *</label><input id="duration_days" name="duration_days" type="number" min="1" max="30" required value="{{ old('duration_days', $package->duration_days) }}" class="w-full rounded-xl border border-forest-950/15 px-4 py-3 focus:border-forest-800 focus:outline-none focus:ring-2 focus:ring-forest-800/15"></div>
            <div><label for="price" class="mb-2 block text-sm font-semibold">Harga per orang (Rp) *</label><input id="price" name="price" type="number" min="0" max="100000000" required value="{{ old('price', $package->price) }}" class="w-full rounded-xl border border-forest-950/15 px-4 py-3 focus:border-forest-800 focus:outline-none focus:ring-2 focus:ring-forest-800/15"></div>
            <div class="md:col-span-2"><label for="location" class="mb-2 block text-sm font-semibold">Lokasi *</label><input id="location" name="location" required maxlength="160" value="{{ old('location', $package->location) }}" class="w-full rounded-xl border border-forest-950/15 px-4 py-3 focus:border-forest-800 focus:outline-none focus:ring-2 focus:ring-forest-800/15"></div>
            <div class="md:col-span-2"><label for="summary" class="mb-2 block text-sm font-semibold">Ringkasan singkat *</label><textarea id="summary" name="summary" required maxlength="500" rows="2" class="w-full rounded-xl border border-forest-950/15 px-4 py-3 focus:border-forest-800 focus:outline-none focus:ring-2 focus:ring-forest-800/15">{{ old('summary', $package->summary) }}</textarea></div>
            <div class="md:col-span-2"><label for="description" class="mb-2 block text-sm font-semibold">Deskripsi lengkap *</label><textarea id="description" name="description" required maxlength="12000" rows="6" class="w-full rounded-xl border border-forest-950/15 px-4 py-3 focus:border-forest-800 focus:outline-none focus:ring-2 focus:ring-forest-800/15">{{ old('description', $package->description) }}</textarea></div>
        </div>

        <div class="mt-7">
            <div class="flex items-center justify-between gap-3"><label class="text-sm font-semibold">Poin pembelajaran *</label><button type="button" @click="if (highlights.length < 10) highlights.push('')" class="text-sm font-semibold text-coral-600">+ Tambah poin</button></div>
            <template x-for="(highlight, index) in highlights" :key="index">
                <div class="mt-3 flex gap-2"><input name="highlights[]" x-model="highlights[index]" required maxlength="160" :aria-label="`Poin pembelajaran ${index + 1}`" class="min-w-0 flex-1 rounded-xl border border-forest-950/15 px-4 py-3 focus:border-forest-800 focus:outline-none"><button type="button" @click="if (highlights.length > 1) highlights.splice(index, 1)" class="rounded-xl px-3 text-red-700" aria-label="Hapus poin">×</button></div>
            </template>
            @error('highlights') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div class="mt-7 grid gap-5 md:grid-cols-2">
            <div>
                <label for="cover_image" class="mb-2 block text-sm font-semibold">Foto sampul</label>
                <input id="cover_image" name="cover_image" type="file" accept="image/*" class="w-full rounded-xl border border-forest-950/15 px-4 py-3 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-sand-100 file:px-4 file:py-2">
                <p class="mt-2 text-xs text-forest-950/55">JPG, PNG, atau WebP · maksimal 5 MB</p>
                @error('cover_image') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="gallery_images" class="mb-2 block text-sm font-semibold">Foto galeri (maks. 8 foto)</label>
                <input id="gallery_images" name="gallery_images[]" type="file" accept="image/*" multiple class="w-full rounded-xl border border-forest-950/15 px-4 py-3 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-sand-100 file:px-4 file:py-2">
                @error('gallery_images.*') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>
        @if ($package->cover_image)
            @php($currentCover = str_starts_with($package->cover_image, 'http') ? $package->cover_image : \Illuminate\Support\Facades\Storage::disk('public')->url($package->cover_image))
            <p class="mt-5 text-sm font-semibold">Foto sampul saat ini</p><img src="{{ $currentCover }}" class="mt-2 h-40 w-64 rounded-xl object-cover" alt="Foto sampul saat ini">
        @endif
        @if ($package->gallery_images)
            <div class="mt-5"><p class="text-sm font-semibold">Galeri saat ini</p><div class="mt-2 flex flex-wrap gap-2">@foreach ($package->gallery_images as $image)<img src="{{ str_starts_with($image, 'http') ? $image : \Illuminate\Support\Facades\Storage::disk('public')->url($image) }}" class="h-20 w-28 rounded-lg object-cover" alt="Foto galeri saat ini">@endforeach</div><p class="mt-2 text-xs text-forest-950/55">Mengunggah foto baru akan mengganti galeri saat ini.</p></div>
        @endif
        <div class="mt-7 flex flex-wrap gap-6 border-t border-forest-950/10 pt-6">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $package->is_featured)) class="rounded border-forest-950/30 text-forest-800 focus:ring-forest-800"> Tandai sebagai pilihan</label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $package->is_published)) class="rounded border-forest-950/30 text-forest-800 focus:ring-forest-800"> Publikasikan di situs</label>
        </div>
        <div class="mt-8 flex flex-wrap justify-end gap-3">
            <a href="{{ route('admin.packages.index') }}" class="rounded-full border border-forest-950/20 px-5 py-3 text-sm font-semibold">Batal</a>
            <button class="rounded-full bg-forest-900 px-6 py-3 text-sm font-bold text-white hover:bg-forest-800">Simpan paket</button>
        </div>
    </form>
@endsection
