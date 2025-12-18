@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-8">
    <!-- Document Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $document->title }}</h1>
                <p class="text-gray-600 mt-2">{{ $document->description ?? 'Tanpa deskripsi' }}</p>
            </div>
            <a href="{{ route('documents.personal') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">← Kembali</a>
        </div>
        
        <!-- Actions -->
        <div class="flex items-center space-x-3">
            <a href="{{ route('documents.download', $document) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">
                ⬇️ Download
            </a>
            @if(auth()->user() && auth()->user()->id === $document->uploader_id)
                <a href="{{ route('documents.edit', $document) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    ✏️ Edit
                </a>
            @endif
        </div>
    </div>

    <!-- Preview Area -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        @if($allowed ?? false)
            @php
                $ext = pathinfo($document->file_path, PATHINFO_EXTENSION);
                $isSupportedPreview = in_array(strtolower($ext), ['pdf', 'png', 'jpg', 'jpeg', 'gif']);
            @endphp
            
            @if(($fileExists ?? false) && $isSupportedPreview)
                <!-- Inline Preview (PDF/Image) - SUPPORTED -->
                <div style="width:100%;height:600px;background:#f3f4f6;display:flex;align-items:center;justify-content:center;">
                    <iframe 
                        src="{{ route('documents.inline', $document) }}" 
                        style="width:100%;height:100%;border:0;" 
                        allowfullscreen>
                    </iframe>
                </div>
            @else
                <!-- Fallback: Show File Info + Download Option -->
                <div style="display:flex;align-items:center;justify-content:center;width:100%;height:400px;background:#f9fafb;flex-direction:column;color:#6b7280;">
                    <svg style="width:4rem;height:4rem;margin-bottom:1rem;color:#d1d5db;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <p class="text-lg font-medium text-gray-900">{{ ucfirst($ext ?? 'Dokumen') }}</p>
                    <p class="text-sm text-gray-500 mt-2">
                        @if(!($fileExists ?? false))
                            File: {{ basename($document->file_path) }}
                        @else
                            Tipe file: <span class="font-mono bg-gray-100 px-2 py-1 rounded">{{ strtoupper($ext) }}</span>
                        @endif
                    </p>
                    <p class="text-sm text-gray-500 mt-4">Preview inline tidak tersedia untuk tipe file ini</p>
                    <a href="{{ route('documents.download', $document) }}" class="mt-6 px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-medium">
                        ⬇️ Download File
                    </a>
                </div>
            @endif
        @else
            <!-- Permission Denied -->
            <div style="display:flex;align-items:center;justify-content:center;width:100%;height:400px;background:#fef2f2;color:#991b1b;flex-direction:column;">
                <svg style="width:4rem;height:4rem;margin-bottom:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <p class="text-lg font-medium">Akses Ditolak</p>
                <p class="text-sm mt-2">Anda tidak memiliki izin untuk mengakses dokumen ini</p>
                <a href="{{ route('documents.index') }}" class="text-sm text-red-600 hover:underline mt-4">← Kembali ke daftar dokumen</a>
            </div>
        @endif
    </div>

    <!-- Document Info -->
    <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg p-4 border border-gray-200">
            <p class="text-sm text-gray-600">Status</p>
            <p class="text-lg font-semibold text-gray-900 mt-1">{{ ucfirst($document->status) }}</p>
        </div>
        <div class="bg-white rounded-lg p-4 border border-gray-200">
            <p class="text-sm text-gray-600">Tipe File</p>
            <p class="text-lg font-semibold text-gray-900 mt-1">{{ strtoupper(pathinfo($document->file_path, PATHINFO_EXTENSION) ?? 'N/A') }}</p>
        </div>
        <div class="bg-white rounded-lg p-4 border border-gray-200">
            <p class="text-sm text-gray-600">Diupload</p>
            <p class="text-lg font-semibold text-gray-900 mt-1">{{ $document->created_at->format('d M Y') }}</p>
        </div>
        <div class="bg-white rounded-lg p-4 border border-gray-200">
            <p class="text-sm text-gray-600">Pengupload</p>
            <p class="text-lg font-semibold text-gray-900 mt-1">{{ $document->uploader->name ?? 'Unknown' }}</p>
        </div>
    </div>
</div>
@endsection
