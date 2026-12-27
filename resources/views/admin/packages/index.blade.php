@extends('layouts.admin')

@section('title', 'Paket wisata')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-xs font-bold uppercase tracking-[.2em] text-coral-600">Modul khusus</p><h1 class="mt-2 text-4xl">Paket wisata & galeri</h1><p class="mt-2 text-sm text-forest-950/60">Atur pengalaman edukasi yang tampil di situs publik.</p></div>
        <a href="{{ route('admin.packages.create') }}" class="rounded-full bg-forest-900 px-5 py-3 text-sm font-bold text-white hover:bg-forest-800">+ Tambah paket</a>
    </div>
    <div class="mt-8 overflow-hidden rounded-2xl bg-white">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-sand-100 text-xs uppercase tracking-wide text-forest-950/60"><tr><th class="px-5 py-4">Paket</th><th class="px-5 py-4">Kategori</th><th class="px-5 py-4">Harga</th><th class="px-5 py-4">Status</th><th class="px-5 py-4 text-right">Aksi</th></tr></thead>
                <tbody class="divide-y divide-forest-950/10">
                    @forelse ($packages as $package)
                        <tr>
                            <td class="px-5 py-4"><p class="font-semibold">{{ $package->title }}</p><p class="mt-1 text-xs text-forest-950/55">{{ $package->location }} · {{ $package->duration_days }} hari</p></td>
                            <td class="px-5 py-4">{{ $package->category }}</td>
                            <td class="px-5 py-4">Rp{{ number_format($package->price, 0, ',', '.') }}</td>
                            <td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs {{ $package->is_published ? 'bg-emerald-100 text-emerald-900' : 'bg-amber-100 text-amber-900' }}">{{ $package->is_published ? 'Terbit' : 'Draft' }}</span></td>
                            <td class="px-5 py-4"><div class="flex justify-end gap-3"><a href="{{ route('admin.packages.edit', $package) }}" class="font-semibold text-forest-800">Edit</a><form method="POST" action="{{ route('admin.packages.destroy', $package) }}" onsubmit="return confirm('Hapus paket ini?')">@csrf @method('DELETE')<button class="font-semibold text-red-700">Hapus</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-forest-950/60">Belum ada paket wisata.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-forest-950/10 p-5">{{ $packages->links() }}</div>
    </div>
@endsection
