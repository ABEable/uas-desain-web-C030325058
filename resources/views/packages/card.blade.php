@php
    $image = $package->cover_image
        ? (str_starts_with($package->cover_image, 'http') ? $package->cover_image : \Illuminate\Support\Facades\Storage::disk('public')->url($package->cover_image))
        : 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=80';
@endphp
<article class="overflow-hidden rounded-md border border-neutral-200 bg-white">
    <a href="{{ route('packages.show', $package) }}" class="group block">
        <div class="relative overflow-hidden">
            <img class="h-60 w-full object-cover transition duration-500 group-hover:scale-105" src="{{ $image }}" alt="{{ $package->title }}" loading="lazy">
            <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-xs font-semibold text-forest-950">{{ $package->category }}</span>
            @if ($package->is_featured)
                <span class="absolute right-4 top-4 rounded-md bg-neutral-900 px-3 py-1.5 text-xs font-semibold text-white">Pilihan</span>
            @endif
        </div>
        <div class="p-5">
            <div class="flex items-center justify-between text-xs text-neutral-500">
                <span>{{ $package->location }}</span><span>{{ $package->duration_days }} hari</span>
            </div>
            <h3 class="mt-3 text-xl font-semibold text-neutral-900">{{ $package->title }}</h3>
            <p class="mt-2 min-h-12 text-sm leading-6 text-neutral-600">{{ $package->summary }}</p>
            <div class="mt-5 flex items-center justify-between border-t border-neutral-200 pt-4">
                <span class="text-sm font-bold text-neutral-900">Rp{{ number_format($package->price, 0, ',', '.') }} <span class="font-normal text-neutral-500">/ orang</span></span>
                <span class="text-lg text-neutral-700" aria-hidden="true">↗</span>
            </div>
        </div>
    </a>
</article>
