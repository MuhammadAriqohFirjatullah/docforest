@extends('layouts.app')

@php
    $totalDocuments = auth()->user()->documents()->count();
    $unreadNotifications = auth()->user()->notificationsApp()->where('is_read', false)->count();
    $pendingApprovals = \App\Models\PermissionRequest::where('status', 'pending')->count();
    $approvedRequests = \App\Models\PermissionRequest::where('status', 'approved')->count();
@endphp

@section('content')
<!-- Welcome Section -->
<div class="mb-8">
    <div class="bg-gradient-to-r from-indigo-600 via-indigo-500 to-purple-600 rounded-xl p-8 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}! 👋</h1>
                <p class="text-indigo-100">Kelola dokumen Anda dengan mudah dan aman di DocForest.</p>
            </div>
            <div class="hidden lg:block">
                <svg class="h-24 w-24 text-indigo-300 opacity-20" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Documents -->
    <div class="stat-card">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-indigo-100 rounded-lg group-hover:bg-indigo-200 transition-colors">
                <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">Total</span>
        </div>
        <h3 class="text-gray-600 text-sm font-medium mb-1">Total Dokumen</h3>
        <p class="text-3xl font-bold text-gray-900">{{ $totalDocuments }}</p>
        <p class="text-xs text-gray-500 mt-2">Dokumen yang Anda kelola</p>
    </div>

    <!-- Unread Notifications -->
    <div class="stat-card">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition-colors">
                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
            </div>
            @if($unreadNotifications > 0)
                <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-3 py-1 rounded-full badge-pulse">{{ $unreadNotifications }} Baru</span>
            @else
                <span class="text-xs font-semibold text-gray-500 bg-gray-50 px-3 py-1 rounded-full">Terbaru</span>
            @endif
        </div>
        <h3 class="text-gray-600 text-sm font-medium mb-1">Notifikasi</h3>
        <p class="text-3xl font-bold text-gray-900">{{ $unreadNotifications }}</p>
        <p class="text-xs text-gray-500 mt-2">
            <a href="{{ route('notifications.index') }}" class="text-blue-600 hover:text-blue-700 font-medium">Lihat semua →</a>
        </p>
    </div>

    <!-- Pending Approvals -->
    <div class="stat-card">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-amber-100 rounded-lg group-hover:bg-amber-200 transition-colors">
                <svg class="h-6 w-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            @if($pendingApprovals > 0)
                <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-3 py-1 rounded-full">Menunggu</span>
            @else
                <span class="text-xs font-semibold text-gray-500 bg-gray-50 px-3 py-1 rounded-full">Kosong</span>
            @endif
        </div>
        <h3 class="text-gray-600 text-sm font-medium mb-1">Permohonan Pending</h3>
        <p class="text-3xl font-bold text-gray-900">{{ $pendingApprovals }}</p>
        <p class="text-xs text-gray-500 mt-2">Menunggu persetujuan Anda</p>
    </div>

    <!-- Approved Requests -->
    <div class="stat-card">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 bg-emerald-100 rounded-lg group-hover:bg-emerald-200 transition-colors">
                <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full">Selesai</span>
        </div>
        <h3 class="text-gray-600 text-sm font-medium mb-1">Permohonan Disetujui</h3>
        <p class="text-3xl font-bold text-gray-900">{{ $approvedRequests }}</p>
        <p class="text-xs text-gray-500 mt-2">Permohonan yang disetujui</p>
    </div>
</div>

<!-- Quick Actions & Recent Documents -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Quick Actions -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center space-x-2">
                <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <span>Aksi Cepat</span>
            </h2>
            <div class="space-y-3">
                <a href="{{ route('documents.create') }}" class="flex items-center space-x-3 p-3 bg-gradient-to-r from-indigo-50 to-indigo-100 rounded-lg hover:from-indigo-100 hover:to-indigo-200 transition-all group">
                    <svg class="h-5 w-5 text-indigo-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="font-medium text-indigo-900">Upload Dokumen</span>
                </a>
                <a href="{{ route('documents.personal') }}" class="flex items-center space-x-3 p-3 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg hover:from-blue-100 hover:to-blue-200 transition-all group">
                    <svg class="h-5 w-5 text-blue-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="font-medium text-blue-900">Lihat Dokumen</span>
                </a>
                <a href="{{ route('notifications.index') }}" class="flex items-center space-x-3 p-3 bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg hover:from-purple-100 hover:to-purple-200 transition-all group">
                    <svg class="h-5 w-5 text-purple-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="font-medium text-purple-900">Notifikasi</span>
                </a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.users') }}" class="flex items-center space-x-3 p-3 bg-gradient-to-r from-rose-50 to-rose-100 rounded-lg hover:from-rose-100 hover:to-rose-200 transition-all group">
                        <svg class="h-5 w-5 text-rose-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 8.646 4 4 0 010-8.646M12 1C6.477 1 2 5.477 2 11s4.477 10 10 10 10-4.477 10-10S17.523 1 12 1z" />
                        </svg>
                        <span class="font-medium text-rose-900">Manajemen User</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Activity & Info -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center space-x-2">
                <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Informasi Sistem</span>
            </h2>
            <div class="space-y-3 text-sm">
                <div class="flex items-start space-x-3 p-3 bg-blue-50 rounded-lg">
                    <svg class="h-5 w-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="font-medium text-blue-900">Kelola Dokumen dengan Mudah</p>
                        <p class="text-blue-700 text-xs">Upload, simpan, dan kelola dokumen Anda dengan sistem yang aman dan terorganisir.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3 p-3 bg-indigo-50 rounded-lg">
                    <x-icon name="access-control" class="h-5 w-5 text-indigo-600 shrink-0 mt-0.5" />
                    <div>
                        <p class="font-medium text-indigo-900">Kontrol Akses Dokumen</p>
                        <p class="text-indigo-700 text-xs">Atur izin akses dokumen dan kelola siapa saja yang dapat melihat atau mengedit file Anda.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3 p-3 bg-emerald-50 rounded-lg">
                    <svg class="h-5 w-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                    </svg>
                    <div>
                        <p class="font-medium text-emerald-900">Pantau Aktivitas</p>
                        <p class="text-emerald-700 text-xs">Lihat notifikasi, permintaan akses, dan tracking aktivitas dokumen Anda secara real-time.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(auth()->check() && auth()->user()->role === 'admin')
    <!-- Card: Manajemen Dokumen -->
    <a href="{{ route('admin.documents') }}" class="group relative overflow-hidden rounded-xl bg-white shadow-md ring-1 ring-gray-100 hover:shadow-lg transition-shadow">
                <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <x-icon name="documents-management" class="h-8 w-8 text-orange-600" />
                <svg class="h-5 w-5 text-gray-400 group-hover:text-gray-600 transition-colors" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Manajemen Dokumen</h3>
            <p class="mt-1 text-sm text-gray-600">Kelola semua dokumen</p>
            <div class="mt-4 flex items-center text-xs text-orange-600 font-medium">
                Kelola <svg class="ml-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>
            </div>
        </div>
    </a>
@endif
</div>
@endsection
