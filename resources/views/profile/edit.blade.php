@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white dark:bg-slate-900 rounded-xl p-8 shadow-sm">
        <h1 class="text-2xl font-bold mb-4">Edit Profil</h1>

        @if(session('status'))
            <div class="mb-4 p-3 bg-emerald-100 text-emerald-800 rounded">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2 border rounded-lg bg-white dark:bg-slate-800" />
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Ubah Password (opsional)</label>
                <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg bg-white dark:bg-slate-800" />
                @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full px-4 py-2 border rounded-lg bg-white dark:bg-slate-800" />
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg">Simpan</button>
                <a href="{{ route('home') }}" class="px-6 py-2 border rounded-lg">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
