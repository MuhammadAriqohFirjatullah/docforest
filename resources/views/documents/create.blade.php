@extends('layouts.app')

@section('content')
    <h1>Upload Dokumen</h1>
    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
        @csrf
        <div>
            <label>Judul</label>
            <input type="text" name="title" required />
        </div>
        <div>
            <label>Deskripsi</label>
            <textarea name="description"></textarea>
        </div>
        <div>
            <label>File</label>
            <input type="file" name="file" required />
        </div>
        <div>
            <label>Status</label>
            <select name="status">
                <option value="umum">Umum</option>
                <option value="rahasia">Rahasia</option>
            </select>
        </div>
        <button type="submit">Upload</button>
    </form>
@endsection
