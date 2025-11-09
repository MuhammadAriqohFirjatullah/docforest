@extends('layouts.app')

@section('content')
    <h1>Dokumen Pribadi</h1>
    <a href="{{ route('documents.create') }}">Upload baru</a>
    <table border="1" cellpadding="6">
        <tr><th>Nama</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
        @foreach($documents as $doc)
            <tr>
                <td>{{ $doc->title }}</td>
                <td>{{ $doc->created_at->format('Y-m-d') }}</td>
                <td>{{ $doc->status }}</td>
                <td>
                    <a href="{{ route('documents.show', $doc) }}">Lihat</a>
                    <a href="{{ route('documents.edit', $doc) }}">Edit</a>
                    <a href="{{ route('documents.download', $doc) }}">Unduh</a>
                    <form method="POST" action="{{ route('documents.destroy', $doc) }}" style="display:inline">@csrf
                        <button type="submit" onclick="return confirm('Hapus dokumen {{ $doc->title }}?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
