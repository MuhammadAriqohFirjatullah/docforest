@extends('layouts.app')

@section('content')
    <h1>Manajemen Dokumen</h1>
    <table border="1" cellpadding="6">
        <tr><th>Nama</th><th>Uploader</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
        @foreach($documents as $doc)
            <tr>
                <td>{{ $doc->title }}</td>
                <td>{{ $doc->uploader->name ?? '-' }}</td>
                <td>{{ $doc->created_at->format('Y-m-d') }}</td>
                <td>{{ $doc->status }}</td>
                <td>
                    <a href="{{ route('documents.show', $doc) }}">Lihat</a>
                    <a href="{{ route('documents.download', $doc) }}">Unduh</a>
                    <form method="POST" action="{{ route('admin.documents.delete', $doc) }}" style="display:inline">@csrf
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
