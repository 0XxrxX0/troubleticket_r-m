<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard Teknisi — SIMWT</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background-color: #f5f7f5; }
        .tab-active   { background-color: #00873e; color: #fff; }
        .tab-inactive { background-color: #e9ecef; color: #6c757d; }
        .priority-critical { background-color: #fee2e2; color: #b91c1c; }
        .priority-high     { background-color: #ffedd5; color: #c2410c; }
        .priority-medium   { background-color: #fef9c3; color: #854d0e; }
        .priority-low      { background-color: #dbeafe; color: #1d4ed8; }
        .bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; background: #fff; border-top: 1px solid #e5e7eb; z-index: 50; }
        .status-inprogress { border: 1.5px solid #00873e; color: #00873e; background: transparent; }
        .status-pending    { border: 1.5px solid #d97706; color: #d97706; background: transparent; }
    </style>
</head>
<body class="min-h-screen font-sans antialiased">

@php
    $activeTicketsAll   = $activeTickets;
    $inProgressTickets  = $activeTickets->where('status', 'in_progress')->values();
    $pendingTickets     = $activeTickets->where('status', 'pending')->values();
    $pendingCount       = $pendingTickets->count();
    $totalActiveCount   = $activeTicketsAll->count();
@endphp

<div class="max-w-md mx-auto pb-28" x-data="{
    activeTab: '{{ request()->query('tab', 'masuk') }}',
    activeFilter: '{{ $priorityFilter }}',
    jobFilter: 'all',
    searchQuery: '{{ addslashes($search) }}',
    setTab(tab) {
        this.activeTab = tab;
        const url = new URL(window.location.href);
        url.searchParams.set('tab', tab);
        window.history.replaceState({}, '', url.toString());
    },
    submitFilter(filter) {
        this.activeFilter = filter;
        const url = new URL(window.location.href);
        url.searchParams.set('priority', filter);
        url.searchParams.set('tab', 'masuk');
        if (this.searchQuery) url.searchParams.set('search', this.searchQuery);
        else url.searchParams.delete('search');
        window.location.href = url.toString();
    },
    submitSearch() {
        const url = new URL(window.location.href);
        if (this.searchQuery) url.searchParams.set('search', this.searchQuery);
        else url.searchParams.delete('search');
        url.searchParams.set('priority', this.activeFilter);
        url.searchParams.set('tab', 'masuk');
        window.location.href = url.toString();
    }
}">

    {{-- ===== DYNAMIC HEADER (berubah per tab) ===== --}}
    <div class="px-4 pt-6 pb-4 bg-white border-b border-gray-100">
        <p class="text-xs font-bold tracking-widest uppercase" style="color:#00873e">WORKSPACE TEKNISI</p>

        <div x-show="activeTab === 'masuk'">
            <h1 class="text-2xl font-black text-gray-900 mt-0.5">Dashboard Tiket Masuk</h1>
            <p class="text-sm text-gray-500 mt-0.5">Klaim laporan kerusakan yang belum ditangani teknisi.</p>
        </div>
        <div x-show="activeTab === 'pekerjaan'" x-cloak>
            <h1 class="text-2xl font-black text-gray-900 mt-0.5">Pekerjaan Aktif</h1>
            <p class="text-sm text-gray-500 mt-0.5">Daftar tiket yang sudah kamu klaim dan perlu ditangani.</p>
        </div>
        <div x-show="activeTab === 'riwayat'" x-cloak>
            <h1 class="text-2xl font-black text-gray-900 mt-0.5">Riwayat Pekerjaan</h1>
            <p class="text-sm text-gray-500 mt-0.5">Tiket yang sudah selesai atau ditutup.</p>
        </div>
    </div>

    {{-- ===== STAT CARDS (Tiket Masuk) ===== --}}
    <div x-show="activeTab === 'masuk'" class="grid grid-cols-3 gap-3 px-4 py-4 bg-white">
        <div class="bg-white rounded-xl border border-gray-200 p-3 text-center shadow-sm">
            <div class="text-2xl font-black" style="color:#00873e">{{ str_pad($stats['open_queue'], 2, '0', STR_PAD_LEFT) }}</div>
            <div class="text-[11px] text-gray-500 mt-0.5 leading-tight">Tiket terbuka</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-3 text-center shadow-sm">
            <div class="text-2xl font-black text-red-500">{{ str_pad($stats['critical_count'], 2, '0', STR_PAD_LEFT) }}</div>
            <div class="text-[11px] text-gray-500 mt-0.5 leading-tight">Critical</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-3 text-center shadow-sm">
            <div class="text-2xl font-black text-amber-500">{{ str_pad($stats['high_count'], 2, '0', STR_PAD_LEFT) }}</div>
            <div class="text-[11px] text-gray-500 mt-0.5 leading-tight">High</div>
        </div>
    </div>

    {{-- ===== STAT CARDS (Pekerjaan) ===== --}}
    <div x-show="activeTab === 'pekerjaan'" x-cloak class="grid grid-cols-2 gap-3 px-4 py-4 bg-white">
        <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
            <div class="text-3xl font-black" style="color:#00873e">{{ str_pad($totalActiveCount, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="text-xs text-gray-500 mt-1">Total Aktif</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
            <div class="text-3xl font-black text-amber-500">{{ str_pad($pendingCount, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="text-xs text-gray-500 mt-1">Pending Sparepart</div>
        </div>
    </div>

    {{-- ===== STAT CARDS (Riwayat) ===== --}}
    <div x-show="activeTab === 'riwayat'" x-cloak class="grid grid-cols-2 gap-3 px-4 py-4 bg-white">
        <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
            <div class="text-3xl font-black" style="color:#00873e">{{ str_pad($completedTickets->count(), 2, '0', STR_PAD_LEFT) }}</div>
            <div class="text-xs text-gray-500 mt-1">Total Selesai</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
            <div class="text-3xl font-black text-amber-500">{{ str_pad($completedTickets->where('feedback', '!=', null)->count(), 2, '0', STR_PAD_LEFT) }}</div>
            <div class="text-xs text-gray-500 mt-1">Sudah Dinilai</div>
        </div>
    </div>

    {{-- ============================== --}}
    {{-- TAB: TIKET MASUK               --}}
    {{-- ============================== --}}
    <div x-show="activeTab === 'masuk'">

        {{-- Search Bar --}}
        <div class="px-4 py-3 bg-gray-50 border-y border-gray-100">
            <div class="relative flex items-center">
                <svg class="absolute left-3 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1 0 6.5 6.5a7.5 7.5 0 0 0 10.6 10.6z"/>
                </svg>
                <input type="text" x-model="searchQuery" @keydown.enter="submitSearch()"
                    placeholder="Cari ID mesin atau nomor tiket..."
                    class="w-full pl-9 pr-4 py-2.5 text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:border-transparent"
                    style="--tw-ring-color:#00873e"/>
                <button @click="submitSearch()" class="ml-2 px-3 py-2 rounded-lg text-white text-xs font-semibold" style="background:#00873e">Cari</button>
            </div>
        </div>

        {{-- Priority Filter Chips --}}
        <div class="flex gap-2 px-4 py-3 bg-gray-50 overflow-x-auto">
            <button @click="submitFilter('all')"    :class="activeFilter==='all'?'tab-active':'tab-inactive'"    class="flex-shrink-0 px-3 py-1.5 rounded-full text-sm font-semibold transition">Semua {{ $priorityCounts['all'] }}</button>
            <button @click="submitFilter('critical')" :class="activeFilter==='critical'?'tab-active':'tab-inactive'" class="flex-shrink-0 px-3 py-1.5 rounded-full text-sm font-semibold transition">Critical {{ $priorityCounts['critical'] }}</button>
            <button @click="submitFilter('high')"   :class="activeFilter==='high'?'tab-active':'tab-inactive'"   class="flex-shrink-0 px-3 py-1.5 rounded-full text-sm font-semibold transition">High {{ $priorityCounts['high'] }}</button>
            <button @click="submitFilter('medium')" :class="activeFilter==='medium'?'tab-active':'tab-inactive'" class="flex-shrink-0 px-3 py-1.5 rounded-full text-sm font-semibold transition">Medium {{ $priorityCounts['medium'] }}</button>
        </div>

        {{-- Section Header --}}
        <div class="flex items-center justify-between px-4 py-2">
            <span class="font-bold text-sm" style="color:#00873e">Belum Diklaim</span>
            <span class="text-xs text-gray-400">{{ $openTickets->count() }} tiket</span>
        </div>

        {{-- Ticket Cards --}}
        <div class="px-4 space-y-3">
            @forelse ($openTickets as $ticket)
                @php
                    $badgeClass = match($ticket->priority) {
                        'critical' => 'priority-critical',
                        'high'     => 'priority-high',
                        'medium'   => 'priority-medium',
                        default    => 'priority-low',
                    };
                @endphp
                <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold text-gray-400">{{ $ticket->ticket_number }}</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $badgeClass }}">{{ strtoupper($ticket->priority) }}</span>
                    </div>
                    <h3 class="text-base font-black text-gray-900 leading-snug">{{ $ticket->machine->name ?? '-' }}</h3>
                    <p class="text-xs text-gray-400 mt-0.5">ID Mesin &middot; {{ $ticket->machine->asset_code ?? '-' }}</p>
                    <div class="grid grid-cols-2 gap-x-4 mt-3 text-xs">
                        <div>
                            <div class="font-bold text-gray-500 uppercase tracking-wide text-[10px]">LOKASI LINE</div>
                            <div class="text-gray-800 font-medium mt-0.5">{{ $ticket->machine->line_area ?? ($ticket->machine->plant->name ?? '-') }}</div>
                        </div>
                        <div>
                            <div class="font-bold text-gray-500 uppercase tracking-wide text-[10px]">WAKTU LAPORAN</div>
                            <div class="text-gray-800 font-medium mt-0.5">{{ $ticket->created_at->format('d M · H.i') }}</div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 mt-3 line-clamp-2">{{ $ticket->description }}</p>
                    <form method="POST" action="{{ route('tickets.claim', $ticket) }}" class="mt-3"
                          onsubmit="return confirm('Klaim tiket {{ $ticket->ticket_number }}?')">
                        @csrf
                        <button type="submit" class="w-full py-3 rounded-xl text-white font-bold text-sm flex items-center justify-center gap-1.5 transition active:opacity-80" style="background:#00873e">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                            Klaim Tiket
                        </button>
                    </form>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center shadow-sm">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="font-semibold text-gray-700 text-sm">Tidak ada tiket terbuka</p>
                    <p class="text-xs text-gray-400 mt-1">
                        @if($search)
                            Tidak ditemukan tiket dengan kata kunci "{{ $search }}"
                        @elseif($priorityFilter !== 'all')
                            Tidak ada tiket prioritas <span class="font-bold">{{ strtoupper($priorityFilter) }}</span>
                        @else
                            Semua laporan kerusakan telah tertangani.
                        @endif
                    </p>
                </div>
            @endforelse
        </div>

        {{-- Footer note --}}
        <div class="mx-4 mt-4 mb-2 p-3 bg-amber-50 border border-amber-200 rounded-xl">
            <p class="text-xs text-amber-800">⚡ Prioritaskan tiket <strong>Critical</strong> dan <strong>High</strong>. Setelah diklaim, tiket akan masuk ke daftar pekerjaan aktif.</p>
        </div>

    </div>{{-- /masuk --}}

    {{-- ============================== --}}
    {{-- TAB: PEKERJAAN AKTIF           --}}
    {{-- ============================== --}}
    <div x-show="activeTab === 'pekerjaan'" x-cloak>

        {{-- Search Bar --}}
        <div class="px-4 py-3 bg-gray-50 border-y border-gray-100">
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1 0 6.5 6.5a7.5 7.5 0 0 0 10.6 10.6z"/>
                </svg>
                <input type="text" x-model="jobSearch"
                    placeholder="Cari nomor tiket atau ID mesin..."
                    class="w-full pl-9 pr-4 py-2.5 text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:border-transparent"
                    style="--tw-ring-color:#00873e"/>
            </div>
        </div>

        {{-- Status Filter Chips --}}
        <div class="flex gap-2 px-4 py-3 bg-gray-50 overflow-x-auto">
            <button @click="jobFilter = 'all'"
                :class="jobFilter === 'all' ? 'tab-active' : 'tab-inactive'"
                class="flex-shrink-0 px-3 py-1.5 rounded-full text-sm font-semibold transition">
                Semua {{ $totalActiveCount }}
            </button>
            <button @click="jobFilter = 'in_progress'"
                :class="jobFilter === 'in_progress' ? 'tab-active' : 'tab-inactive'"
                class="flex-shrink-0 px-3 py-1.5 rounded-full text-sm font-semibold transition">
                In Progress {{ $inProgressTickets->count() }}
            </button>
            <button @click="jobFilter = 'pending'"
                :class="jobFilter === 'pending' ? 'tab-active' : 'tab-inactive'"
                class="flex-shrink-0 px-3 py-1.5 rounded-full text-sm font-semibold transition">
                Pending {{ $pendingCount }}
            </button>
        </div>

        {{-- Section Header --}}
        <div class="flex items-center justify-between px-4 py-2">
            <span class="font-bold text-sm" style="color:#00873e">Tiket yang Saya Tangani</span>
            <span class="text-xs text-gray-400">{{ $totalActiveCount }} tiket</span>
        </div>

        {{-- Ticket Cards (Pekerjaan) --}}
        <div class="px-4 space-y-3">
            @forelse ($activeTickets as $ticket)
                @php
                    $badgeClass = match($ticket->priority) {
                        'critical' => 'priority-critical',
                        'high'     => 'priority-high',
                        'medium'   => 'priority-medium',
                        default    => 'priority-low',
                    };
                    $isPending = $ticket->status === 'pending';
                    $statusLabel = $isPending ? 'PENDING SPAREPART' : 'IN PROGRESS';
                    $statusClass = $isPending ? 'status-pending' : 'status-inprogress';
                    $assetCode   = $ticket->machine->asset_code ?? '-';
                    $lineArea    = $ticket->machine->line_area ?? ($ticket->machine->plant->name ?? '-');
                    $elapsed     = $ticket->claimed_at
                        ? $ticket->claimed_at->diffForHumans(null, true)
                        : $ticket->created_at->diffForHumans(null, true);
                @endphp
                <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm"
                     x-show="jobFilter === 'all' || jobFilter === '{{ $ticket->status }}'"
                     x-cloak>
                    {{-- Row 1: Ticket # + Priority --}}
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold text-gray-400">{{ $ticket->ticket_number }}</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $badgeClass }}">{{ strtoupper($ticket->priority) }}</span>
                    </div>

                    {{-- Machine Name --}}
                    <h3 class="text-base font-black text-gray-900 leading-snug">{{ $ticket->machine->name ?? '-' }}</h3>

                    {{-- Asset Code --}}
                    <p class="text-xs text-gray-400 mt-0.5">ID Mesin &middot; {{ $assetCode }}</p>

                    {{-- Location + Elapsed --}}
                    <div class="grid grid-cols-2 gap-x-4 mt-3 text-xs">
                        <div>
                            <div class="font-bold text-gray-500 uppercase tracking-wide text-[10px]">LOKASI LINE</div>
                            <div class="text-gray-800 font-medium mt-0.5">{{ $lineArea }}</div>
                        </div>
                        <div>
                            <div class="font-bold text-gray-500 uppercase tracking-wide text-[10px]">WAKTU BERJALAN</div>
                            <div class="text-gray-800 font-medium mt-0.5">{{ $elapsed }}</div>
                        </div>
                    </div>

                    {{-- Description --}}
                    <p class="text-sm text-gray-600 mt-3 line-clamp-2">{{ $ticket->description }}</p>

                    {{-- Status + Action Row --}}
                    <div class="mt-4 flex items-center gap-2">
                        <span class="px-3 py-2 rounded-xl text-xs font-bold {{ $statusClass }}">{{ $statusLabel }}</span>
                        <a href="{{ route('tickets.show', $ticket) }}"
                           class="flex-1 py-2.5 rounded-xl text-white text-sm font-bold text-center transition active:opacity-80"
                           style="background:#00873e">
                            Detail Pekerjaan &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center shadow-sm">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                    </svg>
                    <p class="font-semibold text-gray-700 text-sm">Belum ada pekerjaan aktif</p>
                    <p class="text-xs text-gray-400 mt-1">Klaim tiket dari tab <button @click="setTab('masuk')" class="underline font-semibold" style="color:#00873e">Tiket Masuk</button>.</p>
                </div>
            @endforelse
        </div>

        {{-- Tips Pekerjaan --}}
        <div class="mx-4 mt-4 mb-2 p-4 bg-white border border-gray-200 rounded-2xl shadow-sm">
            <p class="text-xs font-bold text-gray-700 mb-1">Tips Pekerjaan</p>
            <p class="text-xs text-gray-500 leading-relaxed">Pilih salah satu tiket untuk melihat detail laporan, foto kerusakan, lokasi mesin, update status, dan mengisi laporan perbaikan.</p>
        </div>

    </div>{{-- /pekerjaan --}}

    {{-- ============================== --}}
    {{-- TAB: RIWAYAT                   --}}
    {{-- ============================== --}}
    <div x-show="activeTab === 'riwayat'" x-cloak class="px-4 py-4 space-y-3">
        @forelse ($completedTickets as $ticket)
            @php
                $statusBadge = $ticket->status === 'closed'
                    ? 'bg-emerald-100 text-emerald-700'
                    : 'bg-purple-100 text-purple-700';
            @endphp
            <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-xs font-semibold text-gray-400">{{ $ticket->ticket_number }}</span>
                    <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $statusBadge }}">{{ strtoupper($ticket->status) }}</span>
                </div>
                <h3 class="text-sm font-bold text-gray-900">{{ $ticket->machine->name ?? '-' }}</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $ticket->machine->asset_code ?? '-' }}</p>
                @if($ticket->feedback)
                    <p class="text-xs text-amber-500 font-semibold mt-1.5">★ {{ $ticket->feedback->rating }}/5 — {{ $ticket->feedback->comment ? Str::limit($ticket->feedback->comment, 40) : 'Tanpa catatan' }}</p>
                @else
                    <p class="text-xs text-gray-400 mt-1.5 italic">Menunggu review pelapor</p>
                @endif
                <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-100">
                    <span class="text-xs text-gray-400">{{ $ticket->resolved_at?->format('d M Y · H.i') ?? '-' }}</span>
                    <a href="{{ route('tickets.show', $ticket) }}" class="text-xs font-bold" style="color:#00873e">Lihat &rarr;</a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center shadow-sm">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="font-semibold text-gray-700 text-sm">Belum ada riwayat perbaikan</p>
                <p class="text-xs text-gray-400 mt-1">Riwayat muncul setelah tiket selesai ditangani.</p>
            </div>
        @endforelse
    </div>{{-- /riwayat --}}

    {{-- ===== BOTTOM NAVIGATION ===== --}}
    <nav class="bottom-nav">
        <div class="grid grid-cols-3 h-16">
            {{-- Tiket Masuk --}}
            <button @click="setTab('masuk')"
                class="flex flex-col items-center justify-center text-xs font-semibold transition gap-0.5"
                :class="activeTab === 'masuk' ? 'text-green-700' : 'text-gray-400'">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                     :stroke="activeTab === 'masuk' ? '#00873e' : '#9ca3af'" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <span>Tiket Masuk</span>
            </button>

            {{-- Pekerjaan --}}
            <button @click="setTab('pekerjaan')"
                class="flex flex-col items-center justify-center text-xs font-semibold transition gap-0.5"
                :class="activeTab === 'pekerjaan' ? 'text-green-700' : 'text-gray-400'">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                     :stroke="activeTab === 'pekerjaan' ? '#00873e' : '#9ca3af'" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
                <span>Pekerjaan</span>
            </button>

            {{-- Riwayat --}}
            <button @click="setTab('riwayat')"
                class="flex flex-col items-center justify-center text-xs font-semibold transition gap-0.5"
                :class="activeTab === 'riwayat' ? 'text-green-700' : 'text-gray-400'">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                     :stroke="activeTab === 'riwayat' ? '#00873e' : '#9ca3af'" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Riwayat</span>
            </button>
        </div>
        {{-- Branding --}}
        <div class="text-center text-[10px] text-gray-400 pb-1">SIMWT · PT Mada Wikri Tunggal</div>
    </nav>

</div>{{-- /x-data --}}
</body>
</html>
