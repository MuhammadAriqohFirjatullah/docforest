<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DocForest</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

    <style>
        * {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Hide Alpine elements until JS initializes */
        [x-cloak] { display: none !important; }

        :root {
            --brand: #4f46e5;
            --brand-dark: #4338ca;
            --brand-light: #6366f1;
            --accent: #ec4899;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
            background: linear-gradient(135deg, #f5f7fa 0%, #f0f4f8 100%);
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .sidebar-link {
            @apply px-4 py-3 rounded-lg transition-all duration-200 ease-in-out relative overflow-hidden;
        }

        .sidebar-link::before {
            content: '';
            @apply absolute left-0 top-0 h-full w-1 bg-indigo-500 transform -translate-x-full transition-all duration-200;
        }

        .sidebar-link.active {
            @apply bg-indigo-50 text-indigo-700 font-semibold;
        }

        .sidebar-link.active::before {
            @apply translate-x-0;
        }

        .sidebar-link:hover:not(.active) {
            @apply bg-gray-50 text-gray-900;
        }

        .stat-card {
            @apply bg-white rounded-xl p-6 shadow-sm border border-gray-100 transition-all duration-300 hover:shadow-md hover:border-gray-200 group;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .badge-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .animate-slide-in {
            animation: slideIn 0.3s ease-out;
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }

        .card-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .card-gradient.blue {
            background: linear-gradient(135deg, #667eea 0%, #4f46e5 100%);
        }

        .card-gradient.green {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .card-gradient.purple {
            background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
        }

        .card-gradient.pink {
            background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);
        }

        .doc-card {
            @apply bg-white rounded-xl p-5 shadow-sm border border-gray-100 transition-all duration-300 hover:shadow-lg hover:border-indigo-200 cursor-pointer;
        }

        .doc-card:hover {
            transform: translateY(-4px);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-white to-slate-50 text-gray-800">
    @php
        $unreadCount = auth()->check() ? auth()->user()->notificationsApp()->where('is_read', false)->count() : 0;
        $currentRoute = Route::currentRouteName();
    @endphp

    <div x-data="{ sidebarOpen: true }" class="flex min-h-screen">
        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'w-64' : 'w-20'" class="fixed left-0 top-0 h-screen bg-gradient-to-b from-indigo-600 to-indigo-700 text-white transition-all duration-300 ease-out shadow-2xl z-40 overflow-y-auto">
            <!-- Logo -->
            <div class="sticky top-0 bg-gradient-to-b from-indigo-600 to-indigo-700 p-4 border-b border-indigo-500">
                <a href="{{ route('home') }}" class="flex items-center justify-center space-x-3">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg backdrop-blur-sm">
                        <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                    <div x-show="sidebarOpen" class="animate-fade-in">
                        <div class="font-bold text-lg">DocForest</div>
                        <div class="text-xs text-indigo-200">Manajemen Dokumen</div>
                    </div>
                </a>
            </div>

            <!-- Navigation Menu -->
            <nav class="p-4 space-y-2">
                @auth
                    <!-- Dashboard -->
                    <a href="{{ route('home') }}" class="sidebar-link {{ $currentRoute === 'home' ? 'active' : 'text-indigo-100 hover:text-white' }} flex items-center space-x-3">
                        <x-icon name="home" class="h-5 w-5 shrink-0" />
                        <span x-show="sidebarOpen" class="text-sm font-medium">Beranda</span>
                    </a>

                    <!-- Dokumen -->
                    <a href="{{ route('documents.personal') }}" class="sidebar-link {{ in_array($currentRoute, ['documents.personal', 'documents.show']) ? 'active' : 'text-indigo-100 hover:text-white' }} flex items-center space-x-3">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span x-show="sidebarOpen" class="text-sm font-medium">Dokumen Saya</span>
                    </a>

                    <!-- Dokumen Instansi -->
                    <a href="{{ route('documents.index') }}" class="sidebar-link {{ $currentRoute === 'documents.index' ? 'active' : 'text-indigo-100 hover:text-white' }} flex items-center space-x-3">
                        <x-icon name="documents-management" class="h-5 w-5 flex-shrink-0" />
                        <span x-show="sidebarOpen" class="text-sm font-medium">Dokumen Instansi</span>
                    </a>

                    <!-- Upload -->
                    <a href="{{ route('documents.create') }}" class="sidebar-link {{ $currentRoute === 'documents.create' ? 'active' : 'text-indigo-100 hover:text-white' }} flex items-center space-x-3">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span x-show="sidebarOpen" class="text-sm font-medium">Upload Dokumen</span>
                    </a>

                    <!-- Notifikasi -->
                    <a href="{{ route('notifications.index') }}" class="sidebar-link {{ $currentRoute === 'notifications.index' ? 'active' : 'text-indigo-100 hover:text-white' }} flex items-center space-x-3">
                        <div class="relative">
                            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            @if($unreadCount > 0)
                                <span class="absolute -top-2 -right-2 h-5 w-5 bg-red-500 text-white text-xs flex items-center justify-center rounded-full font-bold badge-pulse">{{ min($unreadCount, 9) }}{{ $unreadCount > 9 ? '+' : '' }}</span>
                            @endif
                        </div>
                        <span x-show="sidebarOpen" class="text-sm font-medium">Notifikasi</span>
                    </a>

                    @if(auth()->user()->role === 'admin')
                        <div x-show="sidebarOpen" class="pt-4 mt-4 border-t border-indigo-500">
                            <h3 class="px-4 py-2 text-xs font-semibold text-indigo-200 uppercase tracking-wider">Admin</h3>
                        </div>

                        <!-- Manajemen User -->
                        <a href="{{ route('admin.users') }}" class="sidebar-link {{ $currentRoute === 'admin.users' ? 'active' : 'text-indigo-100 hover:text-white' }} flex items-center space-x-3">
                            <x-icon name="users-management" class="h-5 w-5 shrink-0" />
                            <span x-show="sidebarOpen" class="text-sm font-medium">Manajemen User</span>
                        </a>

                        <!-- Approval Requests -->
                        <a href="{{ route('admin.approvals') }}" class="sidebar-link {{ $currentRoute === 'admin.approvals' ? 'active' : 'text-indigo-100 hover:text-white' }} flex items-center space-x-3">
                            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span x-show="sidebarOpen" class="text-sm font-medium">Persetujuan</span>
                        </a>
                    @endif
                @endauth
            </nav>

            <!-- User Profile Section -->
            @auth
            <div x-show="sidebarOpen" class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-indigo-800 to-transparent p-4 border-t border-indigo-500">
                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 rounded-lg p-3 hover:bg-indigo-600 transition-colors">
                    <img class="h-10 w-10 rounded-full border-2 border-indigo-300" src="{{ auth()->user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=4f46e5&color=fff' }}" alt="{{ auth()->user()->name }}">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-indigo-200 truncate">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Pengguna' }}</p>
                    </div>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-sm text-indigo-200 hover:text-white hover:bg-indigo-600 rounded-lg transition-colors">
                        Logout
                    </button>
                </form>
            </div>
            @endauth

            <!-- Toggle Button -->
            <button @click="sidebarOpen = !sidebarOpen" class="absolute -right-3 top-20 bg-white text-indigo-600 rounded-full p-1 shadow-lg hover:shadow-xl transition-shadow">
                <svg class="h-4 w-4" :class="!sidebarOpen && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
        </aside>

        <!-- Main Content -->
        <main :class="sidebarOpen ? 'ml-64' : 'ml-20'" class="flex-1 transition-all duration-300">
            <!-- Top Navigation Bar -->
            <header class="sticky top-0 z-30 bg-white border-b border-gray-200 shadow-sm">
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="flex-1">
                        @if(isset($pageTitle))
                            <h1 class="text-2xl font-bold text-gray-900">{{ $pageTitle }}</h1>
                        @endif
                    </div>
                    @auth
                    <div class="flex items-center space-x-4">
                        <!-- Search Bar -->
                        <div class="hidden md:flex items-center bg-gray-100 rounded-lg px-4 py-2 space-x-2">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" placeholder="Cari dokumen..." class="bg-transparent outline-none text-sm text-gray-700 placeholder-gray-500 w-48">
                        </div>

                        <!-- User Menu Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-gray-900">
                                <img class="h-8 w-8 rounded-full" src="{{ auth()->user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=4f46e5&color=fff' }}" alt="{{ auth()->user()->name }}">
                                <svg class="h-4 w-4 text-gray-400" :class="open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg ring-1 ring-gray-200 py-2 z-50 animate-fade-in">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil Saya</a>
                                <hr class="my-2">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endauth
                </div>
            </header>

            <!-- Main Content Area -->
            <div class="p-6 lg:p-8">
                <!-- Alerts -->
                @if(session('status'))
                    <div x-data="{ show: true }" x-show="show" class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 p-4 flex items-start space-x-4 animate-slide-in">
                        <svg class="h-5 w-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <div class="flex-1">
                            <h3 class="font-medium text-emerald-900">Sukses!</h3>
                            <p class="text-sm text-emerald-800 mt-1">{{ session('status') }}</p>
                        </div>
                        <button @click="show = false" class="text-emerald-600 hover:text-emerald-900">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 6.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div x-data="{ show: true }" x-show="show" class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 flex items-start space-x-4 animate-slide-in">
                        <svg class="h-5 w-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <div class="flex-1">
                            <h3 class="font-medium text-red-900">Terjadi Kesalahan!</h3>
                            <ul class="text-sm text-red-800 mt-2 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button @click="show = false" class="text-red-600 hover:text-red-900">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 6.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                @endif

                <!-- Page Content -->
                <div>

                <!-- Fallback JS for dropdowns if Alpine fails -->
                <script>
                    (function(){
                        // small helper to toggle dropdown menus for elements with .js-dropdown-toggle
                        function initDropdownFallback(){
                            const toggles = document.querySelectorAll('.js-dropdown-toggle');
                            if(!toggles.length) return;

                            // close all menus
                            function closeAll(){
                                document.querySelectorAll('.js-dropdown-menu').forEach(m=>{
                                    m.style.display = 'none';
                                    m.dataset.open = 'false';
                                });
                            }

                            toggles.forEach(btn=>{
                                btn.addEventListener('click', function(e){
                                    e.stopPropagation();
                                    // find nearest menu: sibling .js-dropdown-menu inside same parent or next sibling
                                    let menu = btn.closest('.relative')?.querySelector('.js-dropdown-menu');
                                    if(!menu) {
                                        // try nextElementSibling
                                        menu = btn.nextElementSibling && btn.nextElementSibling.classList && btn.nextElementSibling.classList.contains('js-dropdown-menu') ? btn.nextElementSibling : null;
                                    }
                                    if(!menu) return;
                                    const isOpen = menu.dataset.open === 'true';
                                    closeAll();
                                    if(!isOpen){
                                        menu.style.display = 'block';
                                        menu.dataset.open = 'true';
                                    }
                                });
                            });

                            // click outside closes menus
                            document.addEventListener('click', function(){ closeAll(); });
                        }

                        // run on DOM ready
                        if (document.readyState === 'loading') {
                            document.addEventListener('DOMContentLoaded', initDropdownFallback);
                        } else {
                            initDropdownFallback();
                        }
                    })();
                </script>
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

</body>
</html>
