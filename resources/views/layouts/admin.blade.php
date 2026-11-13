<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIMWT') }} - Admin Console</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-50" x-data="{ sidebarOpen: false }">

        <div class="flex h-screen overflow-hidden">

            <!-- ===== SIDEBAR ===== -->
            <aside class="w-44 bg-[#1a3c2e] flex flex-col shrink-0 h-full overflow-y-auto z-30"
                   :class="sidebarOpen ? 'block' : 'hidden md:flex'">

                <!-- Brand -->
                <div class="px-4 pt-5 pb-4 border-b border-white/10">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5">
                        <div class="w-9 h-9 bg-emerald-500 text-white rounded-lg flex items-center justify-center font-black text-base shadow">
                            MW
                        </div>
                        <div>
                            <div class="text-white font-black text-sm leading-tight">SIMWT</div>
                            <div class="text-emerald-300 text-[10px] font-medium leading-tight">ADMIN CONSOLE</div>
                        </div>
                    </a>
                </div>

                <!-- User Info -->
                <div class="px-4 py-3 border-b border-white/10">
                    <div class="text-emerald-400 text-[9px] font-bold uppercase tracking-widest mb-1">Signed in as</div>
                    <div class="text-white font-bold text-xs leading-tight">{{ Auth::user()->name }}</div>
                    <div class="text-emerald-300/70 text-[10px] mt-0.5">System Admin · MWT</div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-2 py-4 space-y-0.5">
                    <div class="text-emerald-400/60 text-[9px] font-bold uppercase tracking-widest px-2 mb-2">Menu Utama</div>

                    <a href="{{ route('dashboard') }}"
                       class="flex items-center space-x-2.5 px-3 py-2.5 rounded-lg text-xs font-semibold transition-all
                              {{ request()->routeIs('dashboard') ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('tickets.index') }}"
                       class="flex items-center space-x-2.5 px-3 py-2.5 rounded-lg text-xs font-semibold transition-all
                              {{ request()->routeIs('tickets.index') || request()->routeIs('tickets.show') ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span>Monitoring Tiket</span>
                    </a>

                    <a href="{{ route('tickets.create') }}"
                       class="flex items-center space-x-2.5 px-3 py-2.5 rounded-lg text-xs font-semibold transition-all
                              {{ request()->routeIs('tickets.create') ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Manajemen Tiket</span>
                    </a>

                    <a href="{{ route('machines.index') }}"
                       class="flex items-center space-x-2.5 px-3 py-2.5 rounded-lg text-xs font-semibold transition-all
                              {{ request()->routeIs('machines.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Data Mesin</span>
                    </a>

                    <a href="{{ route('users.index') }}"
                       class="flex items-center space-x-2.5 px-3 py-2.5 rounded-lg text-xs font-semibold transition-all
                              {{ request()->routeIs('users.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Pengguna & Teknisi</span>
                    </a>

                    <a href="{{ route('reports.index') }}"
                       class="flex items-center space-x-2.5 px-3 py-2.5 rounded-lg text-xs font-semibold transition-all
                              {{ request()->routeIs('reports.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span>Riwayat & Rekap</span>
                    </a>
                </nav>

                <!-- Footer Info -->
                <div class="px-4 py-4 border-t border-white/10">
                    <div class="text-emerald-400/60 text-[9px] font-bold uppercase tracking-widest mb-1">SIMWT · PT MADA WIKRI TUNGGAL</div>
                    <div class="text-emerald-300/50 text-[9px]">Admin Workspace · v1.0</div>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="flex items-center space-x-2 text-rose-400/80 hover:text-rose-300 text-[11px] font-medium transition-colors w-full">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- ===== MAIN CONTENT ===== -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

                <!-- Mobile top bar -->
                <div class="md:hidden bg-[#1a3c2e] px-4 py-3 flex items-center justify-between">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <span class="text-white font-bold text-sm">SIMWT Admin</span>
                    <div class="w-6"></div>
                </div>

                <!-- Flash Messages -->
                <div class="px-6 pt-4 space-y-2">
                    @if (session('success'))
                        <div x-data="{ show: true }" x-show="show" x-transition class="flex items-center justify-between p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-sm shadow-xs">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>{{ session('success') }}</span>
                            </div>
                            <button @click="show = false" class="text-emerald-500 hover:text-emerald-700 ml-4">&times;</button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div x-data="{ show: true }" x-show="show" x-transition class="flex items-center justify-between p-3 bg-red-50 border border-red-200 text-red-800 rounded-lg text-sm shadow-xs">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>{{ session('error') }}</span>
                            </div>
                            <button @click="show = false" class="text-red-500 hover:text-red-700 ml-4">&times;</button>
                        </div>
                    @endif
                    @if (session('warning'))
                        <div x-data="{ show: true }" x-show="show" x-transition class="flex items-center justify-between p-3 bg-amber-50 border border-amber-200 text-amber-800 rounded-lg text-sm shadow-xs">
                            <span>{{ session('warning') }}</span>
                            <button @click="show = false" class="ml-4">&times;</button>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="p-3 bg-red-50 border border-red-200 text-red-800 rounded-lg text-sm">
                            <div class="font-semibold mb-1">Harap periksa kembali isian formulir:</div>
                            <ul class="list-disc list-inside space-y-0.5 text-xs">
                                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
