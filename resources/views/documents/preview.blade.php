@extends('layouts.app')

@section('content')
<div class="container" style="padding:24px; max-width:900px; margin:0 auto;">
    <h1 style="font-size:22px; margin-bottom:8px;">{{ $document->title }}</h1>
    @if($document->description)
        <p style="color:#555; margin-bottom:12px;">{{ $document->description }}</p>
    @endif

    <div style="margin-top:18px; padding:18px; background:#f8f9fa; border:1px solid #e9ecef; border-radius:6px; text-align:center;">
        <p style="margin:0 0 12px; color:#444;">Preview feature has been removed. You can download the file to view it locally.</p>
        <a href="{{ route('documents.download', $document) }}" class="btn btn-primary" style="background:#0d6efd; color:#fff; padding:10px 18px; text-decoration:none; border-radius:6px;">
            Unduh Dokumen
        </a>
    </div>
</div>
@endsection
