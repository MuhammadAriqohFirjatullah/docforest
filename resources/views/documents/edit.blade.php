@extends('layouts.app')

@section('content')
<div class="container max-w-3xl mx-auto py-8">
    <h1 class="text-2xl font-bold mb-4">Edit Dokumen</h1>

    @if($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('status'))
        <div class="mb-4 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded">{{ session('status') }}</div>
    @endif

    <form action="{{ route('documents.update', $document) }}" method="POST" class="bg-white rounded-lg p-6 shadow-sm border border-gray-100">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Judul</label>
            <input type="text" name="title" value="{{ old('title', $document->title) }}" class="mt-1 block w-full border border-gray-200 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="description" rows="4" class="mt-1 block w-full border border-gray-200 rounded px-3 py-2">{{ old('description', $document->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" class="mt-1 block w-full border border-gray-200 rounded px-3 py-2">
                <option value="umum" {{ old('status', $document->status) === 'umum' ? 'selected' : '' }}>Umum</option>
                <option value="rahasia" {{ old('status', $document->status) === 'rahasia' ? 'selected' : '' }}>Rahasia</option>
            </select>
        </div>

        <div class="mb-6 text-sm text-gray-600">
            <p>File saat ini: <span class="font-medium text-indigo-600">{{ pathinfo($document->file_path, PATHINFO_BASENAME) }}</span> — <a href="{{ route('documents.download', $document) }}" class="text-emerald-600">Unduh</a></p>
        </div>

        <div class="flex items-center space-x-3">
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Simpan Perubahan</button>
            <a href="{{ route('documents.personal') }}" class="px-4 py-2 bg-gray-100 rounded hover:bg-gray-200">Batal</a>
        </div>
    </form>
</div>
@endsection
