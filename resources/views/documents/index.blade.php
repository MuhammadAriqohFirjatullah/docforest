@extends('layouts.app')

@section('content')
    <h1>Dokumen Instansi</h1>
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
                    @if($doc->status === 'rahasia')
                        <form method="POST" action="{{ route('permission_requests.store') }}" style="display:inline">@csrf
                            <input type="hidden" name="document_id" value="{{ $doc->id }}" />
                            <button type="submit">Perizinan</button>
                        </form>
                    @else
                        <a href="{{ route('documents.download', $doc) }}">Unduh</a>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
@endsection
