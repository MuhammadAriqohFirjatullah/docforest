@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto">
    <!-- Logo Section -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl shadow-lg mb-4">
            <svg class="h-8 w-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">DocForest</h1>
        <p class="text-gray-600 mt-2">Bergabunglah dengan ribuan pengguna</p>
    </div>

    <!-- Register Card -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-8 py-6">
            <h2 class="text-2xl font-bold text-white">Buat Akun Baru</h2>
            <p class="text-indigo-100 mt-1">Mulai kelola dokumen Anda sekarang</p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('register') }}" class="p-8 space-y-5">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">
                    Nama Lengkap
                </label>
                <input 
                    type="text" 
                    name="name" 
                    id="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Masukkan Nama"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all @error('name') border-red-500 ring-2 ring-red-500 @enderror"
                />
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">
                    Alamat Email
                </label>
                <input 
                    type="email" 
                    name="email" 
                    id="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="nama@email.com"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all @error('email') border-red-500 ring-2 ring-red-500 @enderror"
                />
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-900 mb-2">
                    Kata Sandi
                </label>
                <input 
                    type="password" 
                    name="password" 
                    id="password"
                    required
                    placeholder="••••••••"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all @error('password') border-red-500 ring-2 ring-red-500 @enderror"
                />
                <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter</p>
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-900 mb-2">
                    Konfirmasi Kata Sandi
                </label>
                <input 
                    type="password" 
                    name="password_confirmation" 
                    id="password_confirmation"
                    required
                    placeholder="••••••••"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all @error('password_confirmation') border-red-500 ring-2 ring-red-500 @enderror"
                />
                @error('password_confirmation')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Terms -->
            <div class="flex items-start">
                <input 
                    type="checkbox" 
                    name="terms" 
                    id="terms"
                    required
                    class="w-4 h-4 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 cursor-pointer mt-1"
                />
                <label for="terms" class="ml-2 text-sm text-gray-700 cursor-pointer">
                    Saya setuju dengan <a href="#" class="text-indigo-600 hover:underline font-medium">Syarat & Ketentuan</a> dan <a href="#" class="text-indigo-600 hover:underline font-medium">Kebijakan Privasi</a>
                </label>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit"
                class="w-full py-3 px-4 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white rounded-lg hover:from-indigo-700 hover:to-indigo-800 transition-all shadow-md hover:shadow-lg font-semibold flex items-center justify-center space-x-2 transform hover:scale-105 mt-6"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                <span>Buat Akun</span>
            </button>

            <!-- Divider -->
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-white text-gray-500">atau</span>
                </div>
            </div>

            <!-- Login Link -->
            <p class="text-center text-gray-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold">
                    Masuk di sini
                </a>
            </p>
        </form>
    </div>

    <!-- Footer Info -->
    <div class="mt-8 p-5 bg-blue-50 rounded-xl border border-blue-200">
        <div class="flex items-start space-x-3">
            <svg class="h-5 w-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2z"/>
            </svg>
            <div class="text-sm text-blue-800">
                <p class="font-semibold mb-1">💡 Catatan</p>
                <p>Akun baru Anda perlu disetujui oleh admin sebelum dapat menggunakan semua fitur.</p>
            </div>
        </div>
    </div>
</div>
@endsection
