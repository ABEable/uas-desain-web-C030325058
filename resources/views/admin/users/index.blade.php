@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-xs font-bold uppercase tracking-[.2em] text-coral-600">Khusus admin</p><h1 class="mt-2 text-4xl">Pengguna</h1><p class="mt-2 text-sm text-forest-950/60">Atur akun dan akses pengelola konten.</p></div>
        <a href="{{ route('admin.users.create') }}" class="rounded-full bg-forest-900 px-5 py-3 text-sm font-bold text-white">+ Tambah pengguna</a>
    </div>
    <div class="mt-8 overflow-hidden rounded-2xl bg-white">
        <div class="overflow-x-auto"><table class="w-full min-w-[600px] text-left text-sm">
            <thead class="bg-sand-100 text-xs uppercase tracking-wide text-forest-950/60"><tr><th class="px-5 py-4">Nama</th><th class="px-5 py-4">Email</th><th class="px-5 py-4">Peran</th><th class="px-5 py-4 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-forest-950/10">
                @foreach ($users as $user)
                    <tr><td class="px-5 py-4 font-semibold">{{ $user->name }}</td><td class="px-5 py-4">{{ $user->email }}</td><td class="px-5 py-4">{{ ucfirst($user->role) }}</td><td class="px-5 py-4"><div class="flex justify-end gap-3"><a href="{{ route('admin.users.edit', $user) }}" class="font-semibold text-forest-800">Edit</a>@if (!auth()->user()->is($user))<form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini?')">@csrf @method('DELETE')<button class="font-semibold text-red-700">Hapus</button></form>@endif</div></td></tr>
                @endforeach
            </tbody>
        </table></div>
        <div class="border-t border-forest-950/10 p-5">{{ $users->links() }}</div>
    </div>
@endsection
