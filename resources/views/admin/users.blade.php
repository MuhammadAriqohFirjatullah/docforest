@extends('layouts.app')

@section('content')
    <h1>Manajemen User</h1>
    <h2>Pending</h2>
    <ul>
        @foreach($pending as $p)
            <li>{{ $p->name }} ({{ $p->email }})
                <form method="POST" action="{{ route('admin.users.approve', $p) }}" style="display:inline">@csrf
                    <button type="submit">Setujui</button>
                </form>
            </li>
        @endforeach
    </ul>

    <h2>Approved</h2>
    <ul>
        @foreach($approved as $a)
            <li>{{ $a->name }} ({{ $a->email }})
                @if($a->role === 'staff')
                    <form method="POST" action="{{ route('admin.users.delete', $a) }}" style="display:inline">@csrf
                        <button type="submit" onclick="return confirm('Hapus akun {{ $a->name }}?')">Hapus</button>
                    </form>
                @endif
            </li>
        @endforeach
    </ul>
@endsection
