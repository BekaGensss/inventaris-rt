<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inventaris RT') - Bagian Rumah Tangga</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rt.jpg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-rt.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Space Grotesk"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .neo-box {
            border: 3px solid #09090b;
            box-shadow: 5px 5px 0px 0px #09090b;
        }
        .neo-box-sm {
            border: 2.5px solid #09090b;
            box-shadow: 3px 3px 0px 0px #09090b;
        }
        .neo-btn {
            border: 2.5px solid #09090b;
            box-shadow: 4px 4px 0px 0px #09090b;
            transition: transform 0.12s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.12s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .neo-btn:hover {
            transform: translate(-1px, -1px);
            box-shadow: 5px 5px 0px 0px #09090b;
        }
        .neo-btn:active {
            transform: translate(3px, 3px);
            box-shadow: 0px 0px 0px 0px #09090b;
        }
        .neo-input {
            border: 2.5px solid #09090b;
            background-color: #ffffff;
        }
        .neo-input:focus {
            outline: none;
            box-shadow: 3px 3px 0px 0px #09090b;
        }
        .sidebar-ease {
            transition-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; }
        }
    </style>
    @stack('head')
</head>
<body class="min-h-screen bg-[#FEFCE8] text-zinc-950 font-sans overflow-x-hidden"
      x-data="{ sidebarOpen: window.innerWidth >= 1024 }">

    <!-- Mobile Backdrop -->
    <div x-show="sidebarOpen"
         x-cloak
         x-transition:enter="transition-opacity duration-300 sidebar-ease"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity duration-250 sidebar-ease"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="no-print fixed inset-0 bg-zinc-950/40 backdrop-blur-[1px] z-40 lg:hidden"></div>

    <!-- Left Sidebar Navigation (Fixed icon positions so icons never jump during open/close) -->
    <aside :class="sidebarOpen ? 'translate-x-0 w-72' : '-translate-x-full lg:translate-x-0 lg:w-24'"
           class="no-print fixed inset-y-0 left-0 z-50 bg-white border-r-[3px] border-zinc-950 flex flex-col justify-between overflow-hidden transition-[width,transform] duration-300 sidebar-ease">

        <!-- Sidebar Header: exact h-16 matching top navbar, logo centered in 96px rail -->
        <div class="h-16 px-6 border-b-[3px] border-zinc-950 flex items-center justify-between gap-3 shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 bg-white neo-box-sm rounded-xl overflow-hidden flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/logo-rt.jpg') }}" alt="Logo Inventaris RT" class="w-full h-full object-cover">
                </div>
                <div class="whitespace-nowrap transition-opacity duration-200"
                     :class="sidebarOpen ? 'opacity-100' : 'lg:opacity-0 lg:pointer-events-none'">
                    <div class="font-bold text-base leading-tight tracking-tight">INVENTARIS RT</div>
                    <div class="text-[11px] font-bold text-zinc-600 uppercase tracking-wider">Bagian Rumah Tangga</div>
                </div>
            </a>

            <button @click="sidebarOpen = false" type="button"
                    class="lg:hidden p-1.5 rounded-lg border-2 border-zinc-950 bg-zinc-100 hover:bg-zinc-200 transition shrink-0"
                    aria-label="Tutup Menu">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Scrollable Menu Body -->
        <div class="flex-1 overflow-y-auto overflow-x-hidden p-3.5">
            <a href="{{ route('items.create') }}" title="Foto Barang"
               class="w-full mb-4 bg-[#FACC15] hover:bg-[#fde047] text-zinc-950 font-bold py-2.5 px-4 rounded-xl neo-btn flex items-center gap-3 text-sm whitespace-nowrap overflow-hidden">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="transition-opacity duration-200"
                      :class="sidebarOpen ? 'opacity-100' : 'lg:opacity-0'">FOTO BARANG</span>
            </a>

            <div class="text-[11px] font-bold uppercase tracking-wider text-zinc-500 px-4 mb-2 whitespace-nowrap transition-opacity duration-200"
                 :class="sidebarOpen ? 'opacity-100' : 'lg:opacity-0'">Menu Utama</div>

            <nav class="space-y-1.5">
                <a href="{{ route('dashboard') }}" title="Beranda"
                   class="flex items-center gap-3 py-2 px-4 rounded-xl font-bold text-sm border-2 transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('dashboard') ? 'bg-[#38BDF8] border-zinc-950 shadow-[3px_3px_0px_0px_#09090b]' : 'border-transparent hover:bg-zinc-100 hover:border-zinc-950' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="transition-opacity duration-200"
                          :class="sidebarOpen ? 'opacity-100' : 'lg:opacity-0'">Beranda</span>
                </a>

                <a href="{{ route('items.index') }}" title="Daftar Barang"
                   class="flex items-center gap-3 py-2.5 px-4 rounded-xl font-bold text-sm border-2 transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('items.*') && !request()->routeIs('items.create') ? 'bg-[#38BDF8] border-zinc-950 shadow-[3px_3px_0px_0px_#09090b]' : 'border-transparent hover:bg-zinc-100 hover:border-zinc-950' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <span class="transition-opacity duration-200"
                          :class="sidebarOpen ? 'opacity-100' : 'lg:opacity-0'">Daftar Barang</span>
                </a>

                <a href="{{ route('reports.index') }}" title="Laporan & Excel"
                   class="flex items-center gap-3 py-2.5 px-4 rounded-xl font-bold text-sm border-2 transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('reports.*') ? 'bg-[#38BDF8] border-zinc-950 shadow-[3px_3px_0px_0px_#09090b]' : 'border-transparent hover:bg-zinc-100 hover:border-zinc-950' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="transition-opacity duration-200"
                          :class="sidebarOpen ? 'opacity-100' : 'lg:opacity-0'">Laporan & Excel</span>
                </a>

                @if(auth()->user()?->hasPermission('can_manage_masters') || auth()->user()?->hasPermission('can_manage_users'))
                    <div class="pt-3 mt-3 border-t-2 border-zinc-200">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-zinc-500 px-4 mb-2 whitespace-nowrap transition-opacity duration-200"
                             :class="sidebarOpen ? 'opacity-100' : 'lg:opacity-0'">Kelola Master</div>
                    </div>

                    @if(auth()->user()?->hasPermission('can_manage_masters'))
                        <a href="{{ route('categories.index') }}" title="Kategori Barang"
                           class="flex items-center gap-3 py-2.5 px-4 rounded-xl font-bold text-sm border-2 transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('categories.*') ? 'bg-[#A78BFA] border-zinc-950 shadow-[3px_3px_0px_0px_#09090b]' : 'border-transparent hover:bg-zinc-100 hover:border-zinc-950' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <span class="transition-opacity duration-200"
                                  :class="sidebarOpen ? 'opacity-100' : 'lg:opacity-0'">Kategori Barang</span>
                        </a>

                        <a href="{{ route('locations.index') }}" title="Lokasi Ruangan"
                           class="flex items-center gap-3 py-2.5 px-4 rounded-xl font-bold text-sm border-2 transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('locations.*') ? 'bg-[#A78BFA] border-zinc-950 shadow-[3px_3px_0px_0px_#09090b]' : 'border-transparent hover:bg-zinc-100 hover:border-zinc-950' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="transition-opacity duration-200"
                                  :class="sidebarOpen ? 'opacity-100' : 'lg:opacity-0'">Lokasi Ruangan</span>
                        </a>
                    @endif

                    @if(auth()->user()?->hasPermission('can_manage_users'))
                        <a href="{{ route('users.index') }}" title="Akun & Hak Akses"
                           class="flex items-center gap-3 py-2.5 px-4 rounded-xl font-bold text-sm border-2 transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('users.index') ? 'bg-[#A78BFA] border-zinc-950 shadow-[3px_3px_0px_0px_#09090b]' : 'border-transparent hover:bg-zinc-100 hover:border-zinc-950' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <span class="transition-opacity duration-200"
                                  :class="sidebarOpen ? 'opacity-100' : 'lg:opacity-0'">Akun & Hak Akses</span>
                        </a>

                        <a href="{{ route('users.directory') }}" title="Daftar Akun"
                           class="flex items-center gap-3 py-2.5 px-4 rounded-xl font-bold text-sm border-2 transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('users.directory') ? 'bg-[#A78BFA] border-zinc-950 shadow-[3px_3px_0px_0px_#09090b]' : 'border-transparent hover:bg-zinc-100 hover:border-zinc-950' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span class="transition-opacity duration-200"
                                  :class="sidebarOpen ? 'opacity-100' : 'lg:opacity-0'">Daftar Akun</span>
                        </a>

                        <a href="{{ route('ai.settings.index') }}" title="API KEY AI"
                           class="flex items-center gap-3 py-2.5 px-4 rounded-xl font-bold text-sm border-2 transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('ai.settings.*') ? 'bg-[#FACC15] border-zinc-950 shadow-[3px_3px_0px_0px_#09090b]' : 'border-transparent hover:bg-zinc-100 hover:border-zinc-950' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                            </svg>
                            <span class="transition-opacity duration-200"
                                  :class="sidebarOpen ? 'opacity-100' : 'lg:opacity-0'">API KEY AI</span>
                        </a>
                    @endif
                @endif
            </nav>
        </div>

        <!-- User Profile Card at Sidebar Bottom (Links to Profile Settings) -->
        <div class="p-4 border-t-[3px] border-zinc-950 shrink-0">
            <a href="{{ route('profile.edit') }}" title="Pengaturan Profil"
               class="bg-[#FEFCE8] hover:bg-[#FEF08A] border-2 border-zinc-950 rounded-xl p-2 mb-2.5 flex items-center gap-2.5 overflow-hidden transition-colors {{ request()->routeIs('profile.*') ? 'bg-[#38BDF8]' : '' }}">
                <div class="w-9 h-9 rounded-lg bg-[#34D399] border-2 border-zinc-950 flex items-center justify-center text-xs font-bold shrink-0 overflow-hidden">
                    @if(auth()->user()->avatarUrl())
                        <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr(auth()->user()->name ?? 'RT', 0, 2)) }}
                    @endif
                </div>
                <div class="min-w-0 flex-1 whitespace-nowrap transition-opacity duration-200"
                     :class="sidebarOpen ? 'opacity-100' : 'lg:opacity-0'">
                    <div class="font-bold text-sm truncate">{{ auth()->user()->name }}</div>
                    <div class="text-[11px] font-bold text-zinc-600">
                        {{ auth()->user()->isAdmin() ? 'Admin RT' : 'Petugas RT' }} • Profil
                    </div>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Keluar Aplikasi"
                        class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl bg-rose-300 hover:bg-rose-400 font-bold text-sm neo-btn whitespace-nowrap overflow-hidden">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span class="transition-opacity duration-200"
                          :class="sidebarOpen ? 'opacity-100' : 'lg:opacity-0'">Keluar Aplikasi</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace Wrapper (Smoothly shifts between pl-72 and pl-24 on desktop) -->
    <div :class="sidebarOpen ? 'lg:pl-72' : 'lg:pl-24'"
         class="min-h-screen flex flex-col transition-[padding-left] duration-300 sidebar-ease">

        <!-- Top Bar: exact h-16 matching sidebar header -->
        <header class="no-print sticky top-0 z-30 bg-white border-b-[3px] border-zinc-950 px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button @click="sidebarOpen = !sidebarOpen" type="button"
                        class="w-10 h-10 rounded-xl bg-[#FEFCE8] hover:bg-[#FACC15] neo-box-sm flex flex-col items-center justify-center gap-1.5 transition-colors shrink-0"
                        aria-label="Buka atau Tutup Menu">
                    <span class="w-5 h-[2.5px] bg-zinc-950 rounded-full transition-all duration-300 sidebar-ease"
                          :class="sidebarOpen ? 'lg:w-3.5 lg:-translate-x-0.5' : ''"></span>
                    <span class="w-5 h-[2.5px] bg-zinc-950 rounded-full transition-all duration-300 sidebar-ease"></span>
                    <span class="w-5 h-[2.5px] bg-zinc-950 rounded-full transition-all duration-300 sidebar-ease"
                          :class="sidebarOpen ? 'lg:w-3.5 lg:-translate-x-0.5' : ''"></span>
                </button>
                <div class="font-bold text-sm sm:text-lg truncate">@yield('title', 'Inventaris RT')</div>
            </div>

            <div x-data="{
                    fullText: '',
                    shortText: '',
                    updateClock() {
                        const now = new Date();
                        const hariTanggal = new Intl.DateTimeFormat('id-ID', {
                            timeZone: 'Asia/Jakarta',
                            weekday: 'long',
                            day: 'numeric',
                            month: 'short',
                            year: 'numeric'
                        }).format(now);
                        const jamFull = new Intl.DateTimeFormat('id-ID', {
                            timeZone: 'Asia/Jakarta',
                            hour: '2-digit',
                            minute: '2-digit',
                            second: '2-digit',
                            hour12: false
                        }).format(now).replace(/\./g, ':');
                        const jamShort = jamFull.slice(0, 5);
                        this.fullText = hariTanggal + ' • ' + jamFull + ' WIB';
                        this.shortText = jamShort + ' WIB';
                    }
                 }"
                 x-init="updateClock(); setInterval(() => updateClock(), 1000)"
                 class="inline-flex items-center gap-1.5 sm:gap-2 bg-[#FEFCE8] neo-box-sm px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl text-xs sm:text-sm font-bold shrink-0">
                <svg class="w-4 h-4 shrink-0 text-zinc-950" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="hidden sm:inline" x-text="fullText"></span>
                <span class="sm:hidden" x-text="shortText"></span>
            </div>
        </header>

        <!-- Page Content (extra bottom padding on mobile for thumb-friendly bottom bar) -->
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 pt-5 pb-24 lg:py-6">
            @if(session('success'))
                <div class="no-print mb-6 bg-[#34D399] neo-box-sm rounded-xl p-4 flex items-center justify-between gap-3">
                    <div class="font-bold text-sm sm:text-base flex items-center gap-2">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="font-bold px-2.5 py-1 bg-white border-2 border-zinc-950 rounded-md text-xs">Tutup</button>
                </div>
            @endif

            @if($errors->any())
                <div class="no-print mb-6 bg-[#FB7185] neo-box-sm rounded-xl p-4">
                    <div class="font-bold mb-1">Mohon periksa kembali isian berikut:</div>
                    <ul class="list-disc list-inside text-sm font-medium">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Mobile Thumb-Friendly Bottom Bar (Easy 1-hand use on all phones) -->
    <nav class="no-print lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t-[3px] border-zinc-950 px-3 py-2">
        <div class="grid grid-cols-4 gap-2 items-center max-w-md mx-auto">
            <a href="{{ route('dashboard') }}"
               class="flex flex-col items-center justify-center py-1.5 rounded-xl border-2 transition {{ request()->routeIs('dashboard') ? 'bg-[#38BDF8] border-zinc-950 shadow-[2px_2px_0px_0px_#09090b] font-bold' : 'border-transparent font-semibold text-zinc-700' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="text-[11px] mt-0.5">Beranda</span>
            </a>

            <a href="{{ route('items.index') }}"
               class="flex flex-col items-center justify-center py-1.5 rounded-xl border-2 transition {{ request()->routeIs('items.*') && !request()->routeIs('items.create') ? 'bg-[#38BDF8] border-zinc-950 shadow-[2px_2px_0px_0px_#09090b] font-bold' : 'border-transparent font-semibold text-zinc-700' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span class="text-[11px] mt-0.5">Barang</span>
            </a>

            <a href="{{ route('items.create') }}"
               class="flex flex-col items-center justify-center py-1.5 rounded-xl bg-[#FACC15] border-2 border-zinc-950 shadow-[2px_2px_0px_0px_#09090b] font-bold">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="text-[11px] mt-0.5">Foto</span>
            </a>

            <a href="{{ route('reports.index') }}"
               class="flex flex-col items-center justify-center py-1.5 rounded-xl border-2 transition {{ request()->routeIs('reports.*') ? 'bg-[#38BDF8] border-zinc-950 shadow-[2px_2px_0px_0px_#09090b] font-bold' : 'border-transparent font-semibold text-zinc-700' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="text-[11px] mt-0.5">Laporan</span>
            </a>
        </div>
    </nav>

    @stack('scripts')
    <script>
        document.querySelectorAll('aside nav a').forEach(link => {
            link.addEventListener('mouseenter', () => {
                if (link.dataset.prefetched) return;
                const hint = document.createElement('link');
                hint.rel = 'prefetch';
                hint.href = link.href;
                document.head.appendChild(hint);
                link.dataset.prefetched = '1';
            }, { passive: true });
        });
    </script>
</body>
</html>
