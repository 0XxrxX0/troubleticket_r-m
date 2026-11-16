@props(['title' => null])

@php
    $user = Auth::user();
    $role = $user->role;

    $roleLabel = match ($role) {
        'admin' => 'ADMIN CONSOLE',
        'technician' => 'TEKNISI WORKSPACE',
        default => 'OPERATOR PORTAL',
    };

    $roleCaption = match ($role) {
        'admin' => 'System Admin · MWT',
        'technician' => 'Repair & Maintenance',
        default => 'Pelapor Lapangan',
    };

    $iconDashboard = 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6';
    $iconTicket = 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z';
    $iconPlus = 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 3h6m-6 4h6m-6 4h4';
    $iconMachine = 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z';
    $iconUsers = 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z';
    $iconReport = 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z';
    $iconProfile = 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z';
    $iconQueue = 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10';

    $menus = [];

    if ($role === 'admin') {
        $menus = [
            ['label' => 'Dashboard', 'url' => route('dashboard'), 'icon' => $iconDashboard, 'active' => request()->routeIs('dashboard')],
            ['label' => 'Monitoring Tiket', 'url' => route('tickets.index'), 'icon' => $iconTicket, 'active' => request()->routeIs('tickets.index') || request()->routeIs('tickets.create')],
            ['label' => 'Data Master', 'url' => route('machines.index'), 'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z', 'active' => request()->routeIs('machines.*') || request()->routeIs('organization.*')],
            ['label' => 'Pengguna & Teknisi', 'url' => route('users.index'), 'icon' => $iconUsers, 'active' => request()->routeIs('users.*')],
            ['label' => 'Riwayat & Rekap', 'url' => route('reports.index'), 'icon' => $iconReport, 'active' => request()->routeIs('reports.*')],
        ];
    } elseif ($role === 'technician') {
        $menus = [
            ['label' => 'Dashboard', 'url' => route('dashboard'), 'icon' => $iconDashboard, 'active' => request()->routeIs('dashboard')],
            ['label' => 'Antrean Terbuka', 'url' => route('tickets.index', ['tab' => 'open']), 'icon' => $iconQueue, 'active' => request()->routeIs('tickets.index') && request('tab') === 'open'],
            ['label' => 'Pekerjaan Saya', 'url' => route('tickets.index', ['tab' => 'my_jobs']), 'icon' => $iconTicket, 'active' => request()->routeIs('tickets.index') && request('tab') === 'my_jobs'],
            ['label' => 'Riwayat Selesai', 'url' => route('tickets.index', ['tab' => 'history']), 'icon' => $iconReport, 'active' => request()->routeIs('tickets.index') && request('tab') === 'history'],
            ['label' => 'Data Mesin', 'url' => route('machines.index'), 'icon' => $iconMachine, 'active' => request()->routeIs('machines.*')],
        ];
    } else {
        $menus = [
            ['label' => 'Pengajuan Tiket', 'url' => route('dashboard'), 'icon' => $iconPlus, 'active' => request()->routeIs('dashboard') || request()->routeIs('tickets.create')],
            ['label' => 'Riwayat Tiket', 'url' => route('tickets.index'), 'icon' => $iconTicket, 'active' => request()->routeIs('tickets.index') && !request()->routeIs('tickets.create')],
        ];
    }
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ? $title . ' - ' : '' }}{{ config('app.name', 'SIMWT') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            /* Lock the page — no native browser scroll whatsoever */
            html, body {
                height: 100%;
                overflow: hidden;
                overscroll-behavior: none;
                -webkit-overflow-scrolling: touch;
            }

            [x-cloak] { display: none !important; }

            /* Slim custom scrollbars for scrollable inner panels only */
            ::-webkit-scrollbar {
                width: 5px;
                height: 5px;
            }
            ::-webkit-scrollbar-track {
                background: transparent;
            }
            ::-webkit-scrollbar-thumb {
                background: rgba(156, 163, 175, 0.4);
                border-radius: 9999px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: rgba(107, 114, 128, 0.7);
            }

            /* The inner scrollable panels should bounce-stop too */
            main, aside nav {
                overscroll-behavior: contain;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900" x-data="{ sidebarOpen: false }">
        <div class="flex h-full w-full overflow-hidden" style="position: fixed; inset: 0;">

            {{-- ===== SIDEBAR ===== --}}
            <aside class="w-56 bg-[#1a3c2e] flex flex-col shrink-0 h-full z-40 select-none"
                   :class="sidebarOpen ? 'flex fixed inset-y-0 left-0 shadow-2xl' : 'hidden md:flex'">

                {{-- Brand --}}
                <div class="px-4 py-3.5 border-b border-white/10 shrink-0">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 bg-emerald-500 text-white rounded-lg flex items-center justify-center font-black text-sm shadow">
                            MW
                        </div>
                        <div>
                            <div class="text-white font-black text-sm leading-tight">SIMWT</div>
                            <div class="text-emerald-300 text-[9px] font-bold tracking-wide leading-tight">{{ $roleLabel }}</div>
                        </div>
                    </a>
                </div>

                {{-- User Info --}}
                <div class="px-4 py-2.5 border-b border-white/10 shrink-0">
                    <div class="text-emerald-400 text-[9px] font-bold uppercase tracking-widest mb-0.5">Signed in as</div>
                    <div class="text-white font-bold text-xs leading-tight truncate">{{ $user->name }}</div>
                    <div class="text-emerald-300/70 text-[10px] mt-0.5">{{ $roleCaption }}</div>
                </div>

                {{-- Navigation --}}
                <nav class="flex-1 min-h-0 px-2.5 py-3 space-y-0.5 overflow-y-auto">
                    <div class="text-emerald-400/60 text-[9px] font-bold uppercase tracking-widest px-2 mb-1.5">Menu Utama</div>

                    @foreach ($menus as $item)
                        {{-- Sembunyikan "Manajemen Tiket" dari sidebar (hanya untuk highlight active state) --}}
                        @if($item['label'] === 'Manajemen Tiket')
                            @continue
                        @endif
                        <a href="{{ $item['url'] }}"
                           class="flex items-center space-x-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-all
                                  {{ $item['active'] ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                             <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                                @if ($item['label'] === 'Data Master' || $item['label'] === 'Data Mesin')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                @endif
                            </svg>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach

                    <div class="text-emerald-400/60 text-[9px] font-bold uppercase tracking-widest px-2 pt-3 mb-1.5">Akun</div>
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center space-x-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-all
                              {{ request()->routeIs('profile.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconProfile }}" />
                        </svg>
                        <span>Profil Saya</span>
                    </a>
                </nav>

                {{-- Footer + Logout --}}
                <div class="px-4 py-3 border-t border-white/10 shrink-0 mt-auto">
                    <div class="text-emerald-400/50 text-[9px] font-bold uppercase tracking-widest">SIMWT · PT MADA WIKRI TUNGGAL</div>
                    <div class="text-emerald-300/40 text-[9px] mt-0.5">Workspace · v1.0</div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2.5">
                        @csrf
                        <button type="submit" class="flex items-center space-x-1.5 text-rose-400/90 hover:text-rose-300 text-xs font-semibold transition-colors w-full text-left">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </aside>

            {{-- Overlay mobile --}}
            <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
                 class="fixed inset-0 bg-black/40 z-30 md:hidden"></div>

            {{-- ===== MAIN CONTENT ===== --}}
            <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">

                {{-- Mobile top bar --}}
                <div class="md:hidden bg-[#1a3c2e] px-4 py-3 flex items-center justify-between shrink-0">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-white p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <span class="text-white font-bold text-sm">SIMWT</span>
                    <div class="w-7"></div>
                </div>

                {{-- Flash Messages --}}
                @if (session('success') || session('error') || session('warning') || $errors->any())
                    <div class="px-4 sm:px-6 pt-4 space-y-2 shrink-0">
                        @if (session('success'))
                            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-sm">
                                <span>{{ session('success') }}</span>
                                <button @click="show = false" class="ml-4 text-emerald-500">&times;</button>
                            </div>
                        @endif
                        @if (session('error'))
                            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between p-3 bg-red-50 border border-red-200 text-red-800 rounded-lg text-sm">
                                <span>{{ session('error') }}</span>
                                <button @click="show = false" class="ml-4 text-red-500">&times;</button>
                            </div>
                        @endif
                        @if (session('warning'))
                            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between p-3 bg-amber-50 border border-amber-200 text-amber-800 rounded-lg text-sm">
                                <span>{{ session('warning') }}</span>
                                <button @click="show = false" class="ml-4 text-amber-500">&times;</button>
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                                <div class="font-semibold mb-1">Harap periksa kembali isian formulir:</div>
                                <ul class="list-disc list-inside space-y-0.5 text-xs">
                                    @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Page Content --}}
                <main class="flex-1 min-h-0 overflow-y-auto bg-gray-50/50">
                    {{ $slot }}
                </main>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
