<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>DocForest</title>
</head>
<body>
    <header style="padding:10px;border-bottom:1px solid #ccc;">
        <nav>
            <a href="{{ route('home') }}">Beranda</a> |

            <div class="menu-container" style="display:inline-block;">
                <span class="menu-toggle" tabindex="0" data-menu="dokumen" style="cursor:pointer;">Dokumen ▾</span>
                <div id="menu-dokumen" class="submenu" style="display:none; padding:6px; border:1px solid #ccc; background:#fff; position:relative;">
                    <a href="{{ route('documents.index') }}">Instansi</a> |
                    <a href="{{ route('documents.personal') }}">Pribadi</a>
                </div>
            </div>
            |

            @auth
                <a href="{{ route('documents.create') }}">Upload</a> |
                <a href="{{ route('notifications.index') }}">Notifikasi</a> |

                @if(auth()->user()->role === 'admin')
                    <div class="menu-container" style="display:inline-block;">
                        <span class="menu-toggle" tabindex="0" data-menu="manajemen" style="cursor:pointer;">Manajemen ▾</span>
                        <div id="menu-manajemen" class="submenu" style="display:none; padding:6px; border:1px solid #ccc; background:#fff; position:relative;">
                            <a href="{{ route('admin.users') }}">Manajemen User</a> |
                            <a href="{{ route('admin.documents') }}">Manajemen Dokumen</a>
                        </div>
                    </div>
                    |
                @endif

                <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button type="submit">Logout</button></form>
            @else
                <a href="{{ route('login') }}">Login</a> |
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </nav>
    </header>

    <script>
        // Simple submenu behaviour: show on hover/focus, toggle on click (works without external CSS)
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.menu-container').forEach(function (container) {
                var toggle = container.querySelector('.menu-toggle');
                var submenu = container.querySelector('.submenu');

                if (!toggle || !submenu) return;

                // show/hide helpers
                function show() { submenu.style.display = 'inline-block'; }
                function hide() { submenu.style.display = 'none'; }

                container.addEventListener('mouseenter', show);
                container.addEventListener('mouseleave', hide);

                toggle.addEventListener('focus', show);
                toggle.addEventListener('blur', hide);

                toggle.addEventListener('click', function (e) {
                    e.preventDefault();
                    submenu.style.display = (submenu.style.display === 'none' || submenu.style.display === '') ? 'inline-block' : 'none';
                });
            });
        });
    </script>

    <main style="padding:20px;">
        @if(session('status'))
            <div style="padding:8px;background:#dfd;margin-bottom:10px;">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div style="padding:8px;background:#fdd;margin-bottom:10px;">
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
