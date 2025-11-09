@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Edit Dokumen</h1>
        <form method="POST" action="{{ route('documents.update', $document) }}">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label>Judul Dokumen</label>
                <input type="text" name="title" value="{{ old('title', $document->title) }}" class="form-control" required>
                @error('title')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control">{{ old('description', $document->description) }}</textarea>
                @error('description')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Status Dokumen</label>
                <select name="status" class="form-control" required>
                    <option value="umum" {{ $document->status === 'umum' ? 'selected' : '' }}>Umum</option>
                    <option value="rahasia" {{ $document->status === 'rahasia' ? 'selected' : '' }}>Rahasia</option>
                </select>
                @error('status')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Update Dokumen</button>
                <a href="{{ route('documents.personal') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection