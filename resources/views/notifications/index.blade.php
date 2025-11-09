@extends('layouts.app')

@section('content')
    <h1>Notifikasi</h1>
    <ul>
        @foreach($notes as $n)
            <li>
                {{ $n->created_at->format('Y-m-d H:i') }} - {{ $n->message }}

                @php $pr = $n->permissionRequest; @endphp
                @if($pr && $pr->status === 'pending')
                    @php $canAct = auth()->user() && (auth()->user()->role === 'admin' || auth()->id() === ($pr->document->uploader_id ?? null)); @endphp
                    @if($canAct)
                        <form method="POST" action="{{ route('permission_requests.approve', $pr->id) }}" style="display:inline">@csrf
                            <button type="submit">Setujui</button>
                        </form>
                        <form method="POST" action="{{ route('permission_requests.reject', $pr->id) }}" style="display:inline; margin-left:6px;">@csrf
                            <button type="submit">Tolak</button>
                        </form>
                    @endif
                @endif
            </li>
        @endforeach
    </ul>
@endsection
