@extends('layouts.admin')

@section('title', $managedUser->exists ? 'Edit pengguna' : 'Pengguna baru')

@section('content')
    <div class="mb-7"><a href="{{ route('admin.users.index') }}" class="text-sm text-forest-950/60">← Kembali ke pengguna</a><h1 class="mt-3 text-4xl">{{ $managedUser->exists ? 'Edit pengguna' : 'Tambah pengguna' }}</h1></div>
    <form method="POST" action="{{ $managedUser->exists ? route('admin.users.update', $managedUser) : route('admin.users.store') }}" class="max-w-2xl rounded-2xl bg-white p-5 sm:p-8">
        @csrf
        @if ($managedUser->exists) @method('PUT') @endif
        @if ($errors->any()) <div class="mb-6 rounded-xl bg-red-50 p-4 text-sm text-red-800">{{ $errors->first() }}</div> @endif
        <div class="space-y-5">
            <div><label for="name" class="mb-2 block text-sm font-semibold">Nama *</label><input id="name" name="name" required value="{{ old('name', $managedUser->name) }}" class="w-full rounded-xl border border-forest-950/15 px-4 py-3"></div>
            <div><label for="email" class="mb-2 block text-sm font-semibold">Email *</label><input id="email" name="email" type="email" required value="{{ old('email', $managedUser->email) }}" class="w-full rounded-xl border border-forest-950/15 px-4 py-3"></div>
            <div><label for="role" class="mb-2 block text-sm font-semibold">Peran *</label><select id="role" name="role" required class="w-full rounded-xl border border-forest-950/15 px-4 py-3"><option value="editor" @selected(old('role', $managedUser->role ?: 'editor') === 'editor')>Editor — paket dan konten</option><option value="admin" @selected(old('role', $managedUser->role) === 'admin')>Admin — semua modul termasuk pengguna</option></select></div>
            <div><label for="password" class="mb-2 block text-sm font-semibold">Kata sandi {{ $managedUser->exists ? '(kosongkan jika tidak diubah)' : '*' }}</label><input id="password" name="password" type="password" minlength="8" {{ $managedUser->exists ? '' : 'required' }} autocomplete="new-password" class="w-full rounded-xl border border-forest-950/15 px-4 py-3"></div>
            <div><label for="password_confirmation" class="mb-2 block text-sm font-semibold">Konfirmasi kata sandi {{ $managedUser->exists ? '' : '*' }}</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" {{ $managedUser->exists ? '' : 'required' }} autocomplete="new-password" class="w-full rounded-xl border border-forest-950/15 px-4 py-3"></div>
        </div>
        <div class="mt-8 flex justify-end"><button class="rounded-full bg-forest-900 px-6 py-3 text-sm font-bold text-white">Simpan pengguna</button></div>
    </form>
@endsection
