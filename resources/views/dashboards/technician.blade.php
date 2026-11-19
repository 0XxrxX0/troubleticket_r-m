@php
    $activeTicketsAll   = $activeTickets;
    $inProgressTickets  = $activeTickets->where('status', 'in_progress')->values();
    $pendingTickets     = $activeTickets->where('status', 'pending')->values();
    $pendingCount       = $pendingTickets->count();
    $totalActiveCount   = $activeTicketsAll->count();

    $requestedTab       = request()->query('tab', 'ringkasan');
    $validTabs          = ['ringkasan', 'masuk', 'pekerjaan', 'riwayat'];
    $currentTab         = in_array($requestedTab, $validTabs) ? $requestedTab : 'ringkasan';

    $tabTitles = [
        'ringkasan' => 'Workspace Teknisi',
        'masuk'     => 'Antrean Terbuka',
        'pekerjaan' => 'Pekerjaan Saya',
        'riwayat'   => 'Riwayat Selesai',
    ];
    $pageTitle = $tabTitles[$currentTab] ?? 'Workspace Teknisi';
@endphp

<x-admin-layout :title="$pageTitle">

<div class="p-4 sm:p-5 lg:p-6 pb-16 space-y-5 lg:space-y-6"
     x-data="{
        activeTab: '{{ $currentTab }}',
        activePriorityFilter: '{{ $priorityFilter }}',
        searchOpenQuery: '{{ addslashes($search) }}',
        jobStatusFilter: 'all',
        jobSearchQuery: '',
        setTab(tab) {
            const url = new URL('{{ route('dashboard') }}', window.location.origin);
            url.searchParams.set('tab', tab);
            window.location.href = url.toString();
        },
        submitOpenFilter(filter) {
            this.activePriorityFilter = filter;
            const url = new URL(window.location.href);
            url.searchParams.set('priority', filter);
            url.searchParams.set('tab', 'masuk');
            if (this.searchOpenQuery) url.searchParams.set('search', this.searchOpenQuery);
            else url.searchParams.delete('search');
            window.location.href = url.toString();
        },
        submitOpenSearch() {
            const url = new URL(window.location.href);
            if (this.searchOpenQuery) url.searchParams.set('search', this.searchOpenQuery);
            else url.searchParams.delete('search');
            url.searchParams.set('priority', this.activePriorityFilter);
            url.searchParams.set('tab', 'masuk');
            window.location.href = url.toString();
        }
     }">

    {{-- ============================================================ --}}
    {{-- PAGE HEADER --}}
    {{-- ============================================================ --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800">
                    TEKNISI WORKSPACE
                </span>
                <span class="text-xs text-gray-400">·</span>
                <span class="text-xs text-gray-500 font-medium">Repair &amp; Maintenance</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-gray-900 tracking-tight">{{ $pageTitle }}</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                @if($currentTab === 'masuk')
                    Daftar antrean tiket keluhan masuk yang siap diklaim dan ditangani teknisi.
                @elseif($currentTab === 'pekerjaan')
                    Daftar tiket penanganan aktif yang sedang Anda kerjakan saat ini.
                @elseif($currentTab === 'riwayat')
                    Daftar seluruh riwayat perbaikan mesin yang telah Anda selesaikan.
                @else
                    Kelola klaim antrean tiket laporan kerusakan, pantau perbaikan aktif, dan riwayat penyelesaian.
                @endif
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 shrink-0">
            <span class="inline-flex items-center text-[11px] font-bold text-gray-600 bg-white border border-gray-200/90 px-3 py-1.5 rounded-lg shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                LIVE SYNC
            </span>
            @if(!empty($averageRating))
                <button type="button" @click="setTab('riwayat')"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200/90 rounded-lg text-xs font-bold transition shadow-xs cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-amber-500 fill-amber-400 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span>{{ number_format($averageRating, 1) }}</span>
                    <span class="text-amber-600/75 text-[11px] font-medium hidden sm:inline">({{ $ratingCount ?? 0 }} ulasan)</span>
                </button>
            @endif
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- TAB 1: RINGKASAN (COMMAND CENTER DASHBOARD)                  --}}
    {{-- ============================================================ --}}
    <div x-show="activeTab === 'ringkasan'" class="space-y-5 lg:space-y-6">

        {{-- 4 Metric KPI Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
            {{-- Antrean Terbuka --}}
            <div @click="setTab('masuk')"
                 class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 sm:p-5 relative hover:border-emerald-300 transition cursor-pointer group">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-xs text-gray-500 font-semibold group-hover:text-emerald-700 transition">Antrean Terbuka</span>
                    <span class="w-2 h-2 rounded-full {{ $priorityCounts['critical'] > 0 ? 'bg-red-500 animate-ping' : 'bg-emerald-500' }}"></span>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                    {{ str_pad($priorityCounts['all'], 2, '0', STR_PAD_LEFT) }}
                </div>
                <div class="text-[11px] text-gray-500 mt-1 flex items-center gap-1.5">
                    @if($priorityCounts['critical'] > 0)
                        <span class="font-bold text-red-600">{{ $priorityCounts['critical'] }} Critical</span>
                        <span>·</span>
                    @endif
                    <span>{{ $priorityCounts['high'] }} High</span>
                </div>
            </div>

            {{-- Pekerjaan Aktif --}}
            <div @click="setTab('pekerjaan')"
                 class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 sm:p-5 relative hover:border-emerald-300 transition cursor-pointer group">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-xs text-gray-500 font-semibold group-hover:text-emerald-700 transition">Pekerjaan Aktif</span>
                    <span class="w-2 h-2 rounded-full {{ $pendingCount > 0 ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-emerald-700 tracking-tight">
                    {{ str_pad($totalActiveCount, 2, '0', STR_PAD_LEFT) }}
                </div>
                <div class="text-[11px] text-gray-500 mt-1">
                    {{ $inProgressTickets->count() }} In Progress · {{ $pendingCount }} Pending
                </div>
            </div>

            {{-- Total Selesai --}}
            <div @click="setTab('riwayat')"
                 class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 sm:p-5 relative hover:border-emerald-300 transition cursor-pointer group">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-xs text-gray-500 font-semibold group-hover:text-emerald-700 transition">Total Selesai</span>
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                    {{ str_pad($totalCompletedAll, 2, '0', STR_PAD_LEFT) }}
                </div>
                <div class="text-[11px] text-emerald-700 font-semibold mt-1">
                    {{ $thisMonthCompletedCount }} tiket bulan ini
                </div>
            </div>

            {{-- Rating Kepuasan --}}
            <div @click="setTab('riwayat')"
                 class="bg-gradient-to-br from-white to-amber-50/50 rounded-2xl border border-amber-200/80 shadow-xs p-4 sm:p-5 relative hover:border-amber-400 transition cursor-pointer group">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-xs text-amber-900/80 font-semibold group-hover:text-amber-800 transition">Rating Kepuasan</span>
                    <span class="text-xs">⭐</span>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-amber-700 tracking-tight flex items-center gap-1">
                    <span>{{ !empty($averageRating) ? number_format($averageRating, 1) : '-' }}</span>
                    @if(!empty($averageRating))
                        <span class="text-xs font-bold text-amber-600/80">/ 5.0</span>
                    @endif
                </div>
                <div class="text-[11px] text-amber-800/80 mt-1">
                    {{ !empty($ratingCount) && $ratingCount > 0 ? $ratingCount . ' total ulasan operator' : 'Belum ada ulasan' }}
                </div>
            </div>
        </div>

        {{-- Split 2-Column Section (Desktop) --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6">

            {{-- Kolom Kiri: Antrean Tiket Prioritas --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 sm:p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                        <div>
                            <h2 class="text-sm font-bold text-gray-900">Antrean Prioritas Menunggu Klaim</h2>
                            <p class="text-xs text-gray-400 mt-0.5">Segera klaim tiket terbuka untuk memulai perbaikan</p>
                        </div>
                        <span class="px-2.5 py-1 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs font-bold">
                            {{ $priorityCounts['all'] }} Tiket
                        </span>
                    </div>

                    <div class="divide-y divide-gray-100 mt-2">
                        @forelse($openTickets->take(4) as $ticket)
                            @php
                                $badgeClass = match($ticket->priority) {
                                    'critical' => 'bg-red-50 text-red-700 border-red-200',
                                    'high'     => 'bg-orange-50 text-orange-700 border-orange-200',
                                    'medium'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default    => 'bg-blue-50 text-blue-700 border-blue-200',
                                };
                            @endphp
                            <div class="py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-xs font-bold text-gray-900">{{ $ticket->ticket_number }}</span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $badgeClass }}">
                                            {{ strtoupper($ticket->priority) }}
                                        </span>
                                        <span class="text-[11px] text-gray-400">· {{ $ticket->created_at->diffForHumans(null, true) }}</span>
                                    </div>
                                    <div class="text-sm font-black text-gray-900 truncate">{{ $ticket->machine->name ?? '-' }}</div>
                                    <div class="text-xs text-gray-500 mt-0.5 truncate">
                                        ID: <span class="font-semibold text-gray-700">{{ $ticket->machine->asset_code ?? '-' }}</span> · 
                                        Line: <span class="font-medium text-gray-700">{{ $ticket->machine->line_area ?? ($ticket->machine->plant->name ?? '-') }}</span>
                                    </div>
                                    <p class="text-xs text-gray-600 mt-1 line-clamp-1 italic">
                                        @if($ticket->problem_type)
                                            <span class="not-italic font-bold text-amber-800 bg-amber-100 px-1.5 py-0.5 rounded text-[10px] mr-1">[{{ $ticket->problem_type }}]</span>
                                        @endif
                                        &ldquo;{{ $ticket->clean_description ?: $ticket->description }}&rdquo;
                                    </p>
                                </div>
                                <form method="POST" action="{{ route('tickets.claim', $ticket) }}" class="shrink-0"
                                      x-data="{ claiming: false }" @submit="claiming = true">
                                    @csrf
                                    <button type="submit" :disabled="claiming"
                                            class="w-full sm:w-auto px-3.5 py-2 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-xl transition shadow-xs flex items-center justify-center gap-1.5 active:scale-95 disabled:opacity-75">
                                        <span x-show="!claiming" class="flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                            <span>Klaim Tiket</span>
                                        </span>
                                        <span x-show="claiming" x-cloak class="flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 animate-spin text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                            <span>Mengklaim...</span>
                                        </span>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="py-10 text-center">
                                <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <p class="text-xs font-bold text-gray-700">Tidak ada antrean terbuka</p>
                                <p class="text-[11px] text-gray-400 mt-0.5">Semua laporan kerusakan saat ini telah tertangani.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                @if($openTickets->count() > 0)
                    <div class="pt-3 mt-2 border-t border-gray-100">
                        <button type="button" @click="setTab('masuk')"
                                class="text-xs font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1 cursor-pointer">
                            <span>Buka Semua Antrean Terbuka ({{ $priorityCounts['all'] }})</span>
                            <span>&rarr;</span>
                        </button>
                    </div>
                @endif
            </div>

            {{-- Kolom Kanan: Pekerjaan Aktif Saya --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 sm:p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                        <div>
                            <h2 class="text-sm font-bold text-gray-900">Pekerjaan yang Sedang Saya Tangani</h2>
                            <p class="text-xs text-gray-400 mt-0.5">Perbarui status atau isi form tindakan perbaikan mesin</p>
                        </div>
                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-lg text-xs font-bold">
                            {{ $totalActiveCount }} Aktif
                        </span>
                    </div>

                    <div class="divide-y divide-gray-100 mt-2">
                        @forelse($activeTickets->take(4) as $ticket)
                            @php
                                $isPending = $ticket->status === 'pending';
                                $statusBadge = $isPending ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200';
                                $statusText  = $isPending ? 'PENDING SPAREPART' : 'IN PROGRESS';
                                $elapsed     = $ticket->claimed_at ? $ticket->claimed_at->diffForHumans(null, true) : $ticket->created_at->diffForHumans(null, true);
                            @endphp
                            <div class="py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-xs font-bold text-gray-900">{{ $ticket->ticket_number }}</span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $statusBadge }}">
                                            {{ $statusText }}
                                        </span>
                                    </div>
                                    <div class="text-sm font-black text-gray-900 truncate">{{ $ticket->machine->name ?? '-' }}</div>
                                    <div class="text-xs text-gray-500 mt-0.5 truncate">
                                        Line: <span class="font-medium text-gray-700">{{ $ticket->machine->line_area ?? ($ticket->machine->plant->name ?? '-') }}</span> · 
                                        Waktu berjalan: <span class="font-semibold text-emerald-700">{{ $elapsed }}</span>
                                    </div>
                                    <p class="text-xs text-gray-600 mt-1 line-clamp-1 italic">
                                        @if($ticket->problem_type)
                                            <span class="not-italic font-bold text-amber-800 bg-amber-100 px-1.5 py-0.5 rounded text-[10px] mr-1">[{{ $ticket->problem_type }}]</span>
                                        @endif
                                        &ldquo;{{ $ticket->clean_description ?: $ticket->description }}&rdquo;
                                    </p>
                                </div>
                                <div class="shrink-0">
                                    <a href="{{ route('tickets.work', $ticket) }}"
                                       class="inline-flex items-center justify-center px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-[#00873e] text-xs font-bold rounded-xl transition border border-emerald-200/80 shadow-xs">
                                        <span>Detail &amp; Form</span>
                                        <span class="ml-1">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="py-10 text-center">
                                <div class="w-10 h-10 rounded-full bg-gray-50 text-gray-400 flex items-center justify-center mx-auto mb-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                </div>
                                <p class="text-xs font-bold text-gray-700">Belum ada pekerjaan aktif</p>
                                <p class="text-[11px] text-gray-400 mt-0.5">Klaim tiket baru dari tab Antrean Terbuka untuk memulai penanganan.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                @if($totalActiveCount > 0)
                    <div class="pt-3 mt-2 border-t border-gray-100">
                        <button type="button" @click="setTab('pekerjaan')"
                                class="text-xs font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1 cursor-pointer">
                            <span>Buka Semua Pekerjaan Saya ({{ $totalActiveCount }})</span>
                            <span>&rarr;</span>
                        </button>
                    </div>
                @endif
            </div>

        </div>

        {{-- Ulasan & Kepuasan Pelapor Terbaru (Ringkasan) --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 sm:p-5">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <div>
                    <h2 class="text-sm font-bold text-gray-900">Ulasan &amp; Evaluasi Kepuasan Terbaru</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Tanggapan dan rating bintang yang diberikan oleh operator setelah perbaikan selesai</p>
                </div>
                <button type="button" @click="setTab('riwayat')"
                        class="text-xs font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1 cursor-pointer">
                    <span>Lihat Riwayat Lengkap</span>
                    <span>&rarr;</span>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-3">
                @php
                    $reviewedTickets = $completedTickets->filter(fn($t) => $t->feedback && $t->feedback->rating)->take(3);
                @endphp

                @forelse($reviewedTickets as $ticket)
                    <div class="p-3.5 rounded-xl border border-amber-100 bg-amber-50/30 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-gray-900">{{ $ticket->ticket_number }}</span>
                                <div class="flex items-center gap-1">
                                    <div class="flex text-amber-400">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-3.5 h-3.5 {{ $i <= $ticket->feedback->rating ? 'text-amber-400 fill-current' : 'text-gray-200' }}" viewBox="0 0 24 24">
                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="text-xs font-black text-amber-900 ml-0.5">{{ $ticket->feedback->rating }}.0</span>
                                </div>
                            </div>
                            <div class="text-xs font-bold text-gray-900 truncate">{{ $ticket->machine->name ?? '-' }}</div>
                            <div class="text-[11px] text-gray-500 mt-0.5">ID: {{ $ticket->machine->asset_code ?? '-' }} · {{ $ticket->machine->line_area ?? '-' }}</div>
                            @if($ticket->feedback->notes)
                                <p class="text-xs text-gray-700 mt-2 bg-white rounded-lg p-2.5 border border-gray-100 italic leading-relaxed">
                                    &ldquo;{{ $ticket->feedback->notes }}&rdquo;
                                </p>
                            @endif
                        </div>
                        <div class="text-[10px] text-gray-400 mt-2.5 pt-2 border-t border-amber-100/60">
                            Diselesaikan pada {{ $ticket->closed_at ? $ticket->closed_at->format('d M Y') : ($ticket->resolved_at ? $ticket->resolved_at->format('d M Y') : '-') }}
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-8 text-center text-gray-400 text-xs">
                        Belum ada ulasan rating baru dari pemohon. Selesaikan perbaikan untuk mendapatkan evaluasi kepuasan.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- ============================================================ --}}
    {{-- TAB 2: ANTREAN TIKET MASUK (FULL LIST & ACTIONS)             --}}
    {{-- ============================================================ --}}
    <div x-show="activeTab === 'masuk'" class="space-y-4">

        {{-- Filter & Search Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 sm:p-5 space-y-3.5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="relative flex-1 max-w-lg">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1 0 6.5 6.5a7.5 7.5 0 0 0 10.6 10.6z"/>
                    </svg>
                    <input type="text" x-model="searchOpenQuery" @keydown.enter="submitOpenSearch()"
                           placeholder="Cari ID mesin atau nomor tiket..."
                           class="w-full pl-9 pr-20 py-2.5 text-xs text-gray-800 bg-gray-50/70 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:bg-white"
                           style="--tw-ring-color:#00873e"/>
                    <button type="button" @click="submitOpenSearch()"
                            class="absolute right-1.5 top-1/2 -translate-y-1/2 px-3 py-1.5 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-lg transition shadow-xs cursor-pointer">
                        Cari
                    </button>
                </div>

                {{-- Priority Filter Chips --}}
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
                    <button type="button" @click="submitOpenFilter('all')"
                            :class="activePriorityFilter === 'all' ? 'bg-[#00873e] text-white font-bold' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 font-semibold'"
                            class="px-3 py-1.5 rounded-lg text-xs transition cursor-pointer whitespace-nowrap">
                        Semua ({{ $priorityCounts['all'] }})
                    </button>
                    <button type="button" @click="submitOpenFilter('critical')"
                            :class="activePriorityFilter === 'critical' ? 'bg-red-600 text-white font-bold' : 'bg-red-50 text-red-700 hover:bg-red-100 font-semibold border border-red-200'"
                            class="px-3 py-1.5 rounded-lg text-xs transition cursor-pointer whitespace-nowrap">
                        Critical ({{ $priorityCounts['critical'] }})
                    </button>
                    <button type="button" @click="submitOpenFilter('high')"
                            :class="activePriorityFilter === 'high' ? 'bg-orange-600 text-white font-bold' : 'bg-orange-50 text-orange-700 hover:bg-orange-100 font-semibold border border-orange-200'"
                            class="px-3 py-1.5 rounded-lg text-xs transition cursor-pointer whitespace-nowrap">
                        High ({{ $priorityCounts['high'] }})
                    </button>
                    <button type="button" @click="submitOpenFilter('medium')"
                            :class="activePriorityFilter === 'medium' ? 'bg-amber-600 text-white font-bold' : 'bg-amber-50 text-amber-700 hover:bg-amber-100 font-semibold border border-amber-200'"
                            class="px-3 py-1.5 rounded-lg text-xs transition cursor-pointer whitespace-nowrap">
                        Medium ({{ $priorityCounts['medium'] }})
                    </button>
                    <button type="button" @click="submitOpenFilter('low')"
                            :class="activePriorityFilter === 'low' ? 'bg-blue-600 text-white font-bold' : 'bg-blue-50 text-blue-700 hover:bg-blue-100 font-semibold border border-blue-200'"
                            class="px-3 py-1.5 rounded-lg text-xs transition cursor-pointer whitespace-nowrap">
                        Low ({{ $priorityCounts['low'] }})
                    </button>
                </div>
            </div>

            {{-- Note Alert --}}
            <div class="p-3 bg-amber-50/80 border border-amber-200/80 rounded-xl flex items-center justify-between text-xs text-amber-900">
                <span class="flex items-center gap-2">
                    <span>⚡</span>
                    <span>Prioritaskan tiket <strong>Critical</strong> dan <strong>High</strong>. Setelah diklaim, tiket berpindah ke menu <strong>Pekerjaan Saya</strong>.</span>
                </span>
                <span class="font-bold text-amber-800 shrink-0 hidden md:inline">{{ $openTickets->count() }} antrean aktif</span>
            </div>
        </div>

        {{-- Responsive Ticket Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 lg:gap-5">
            @forelse ($openTickets as $ticket)
                @php
                    $badgeClass = match($ticket->priority) {
                        'critical' => 'bg-red-50 text-red-700 border-red-200',
                        'high'     => 'bg-orange-50 text-orange-700 border-orange-200',
                        'medium'   => 'bg-amber-50 text-amber-700 border-amber-200',
                        default    => 'bg-blue-50 text-blue-700 border-blue-200',
                    };
                @endphp
                <div class="bg-white rounded-2xl border border-gray-100 p-4 sm:p-5 shadow-xs hover:border-gray-200 transition-all flex flex-col justify-between">
                    <div>
                        {{-- Row 1: Nomor tiket + Priority badge --}}
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-gray-500 tracking-wider">{{ $ticket->ticket_number }}</span>
                            <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold border {{ $badgeClass }}">
                                {{ strtoupper($ticket->priority) }}
                            </span>
                        </div>

                        {{-- Machine Name & ID --}}
                        <h3 class="text-base font-black text-gray-900 leading-snug">{{ $ticket->machine->name ?? '-' }}</h3>
                        <p class="text-xs text-gray-400 mt-0.5">ID Mesin &middot; <span class="font-semibold text-gray-700">{{ $ticket->machine->asset_code ?? '-' }}</span></p>

                        {{-- Metadata Grid --}}
                        <div class="grid grid-cols-2 gap-x-3 gap-y-2 mt-3 pt-3 border-t border-gray-100 text-xs">
                            <div>
                                <div class="font-bold text-gray-400 uppercase tracking-wide text-[10px]">LOKASI LINE</div>
                                <div class="text-gray-800 font-semibold mt-0.5 truncate">{{ $ticket->machine->line_area ?? ($ticket->machine->plant->name ?? '-') }}</div>
                            </div>
                            <div>
                                <div class="font-bold text-gray-400 uppercase tracking-wide text-[10px]">WAKTU LAPORAN</div>
                                <div class="text-gray-800 font-semibold mt-0.5">{{ $ticket->created_at->format('d M · H.i') }}</div>
                            </div>
                            <div>
                                <div class="font-bold text-gray-400 uppercase tracking-wide text-[10px]">PELAPOR</div>
                                <div class="text-gray-700 font-medium mt-0.5 truncate">{{ $ticket->reporter->name ?? '-' }}</div>
                            </div>
                            <div>
                                <div class="font-bold text-gray-400 uppercase tracking-wide text-[10px]">KATEGORI</div>
                                <div class="text-gray-700 font-medium mt-0.5 truncate">{{ $ticket->problemCategory->name ?? '-' }}</div>
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="mt-3.5 p-3 rounded-xl bg-gray-50 border border-gray-100 text-xs text-gray-700 leading-relaxed line-clamp-3">
                            @if($ticket->problem_type)
                                <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 mr-1">
                                    {{ $ticket->problem_type }}
                                </span>
                            @endif
                            {{ $ticket->clean_description ?: $ticket->description }}
                        </div>

                        {{-- Foto Kerusakan dari Operator --}}
                        @if($ticket->damageAttachments && $ticket->damageAttachments->isNotEmpty())
                            <div class="mt-2.5 flex items-center gap-2 overflow-x-auto pb-1">
                                @foreach($ticket->damageAttachments as $att)
                                    <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank"
                                       class="shrink-0 w-12 h-12 rounded-lg overflow-hidden border border-gray-200 bg-gray-100 hover:opacity-85 transition block shadow-2xs">
                                        <img src="{{ asset('storage/' . $att->file_path) }}" alt="Foto kerusakan" class="w-full h-full object-cover">
                                    </a>
                                @endforeach
                                <span class="text-[10px] text-gray-500 font-medium shrink-0 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>{{ $ticket->damageAttachments->count() }} Foto</span>
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Claim Form Action --}}
                    <form method="POST" action="{{ route('tickets.claim', $ticket) }}" class="mt-4 pt-3 border-t border-gray-100"
                          x-data="{ claiming: false }"
                          @submit="claiming = true">
                        @csrf
                        <button type="submit"
                            :disabled="claiming"
                            class="w-full py-2.5 rounded-xl text-white font-bold text-xs flex items-center justify-center gap-1.5 transition active:scale-[0.99] disabled:opacity-75 shadow-xs cursor-pointer"
                            style="background:#00873e">
                            <span x-show="!claiming" class="flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span>Klaim Tiket Ini</span>
                            </span>
                            <span x-show="claiming" x-cloak class="flex items-center gap-2">
                                <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                <span>Mengklaim Tiket...</span>
                            </span>
                        </button>
                    </form>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-gray-100 p-12 text-center shadow-xs">
                    <div class="w-12 h-12 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="font-bold text-gray-800 text-sm">Tidak ada tiket terbuka</p>
                    <p class="text-xs text-gray-400 mt-1 max-w-sm mx-auto">
                        @if($search)
                            Tidak ditemukan tiket dengan kata kunci "{{ $search }}". Silakan reset pencarian.
                        @elseif($priorityFilter !== 'all')
                            Tidak ada tiket terbuka dengan prioritas {{ strtoupper($priorityFilter) }}.
                        @else
                            Semua laporan gangguan saat ini telah selesai atau sedang dalam proses penanganan.
                        @endif
                    </p>
                </div>
            @endforelse
        </div>

    </div>

    {{-- ============================================================ --}}
    {{-- TAB 3: PEKERJAAN SAYA (ACTIVE TICKETS)                       --}}
    {{-- ============================================================ --}}
    <div x-show="activeTab === 'pekerjaan'" class="space-y-4">

        {{-- Filter Status Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 sm:p-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1 0 6.5 6.5a7.5 7.5 0 0 0 10.6 10.6z"/>
                    </svg>
                    <input type="text" x-model="jobSearchQuery"
                           placeholder="Filter pekerjaan aktif saya..."
                           class="w-full pl-9 pr-4 py-2 text-xs text-gray-800 bg-gray-50/70 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:bg-white"
                           style="--tw-ring-color:#00873e"/>
                </div>

                {{-- Status Pills --}}
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
                    <button type="button" @click="jobStatusFilter = 'all'"
                            :class="jobStatusFilter === 'all' ? 'bg-[#00873e] text-white font-bold' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 font-semibold'"
                            class="px-3.5 py-1.5 rounded-lg text-xs transition cursor-pointer whitespace-nowrap">
                        Semua ({{ $totalActiveCount }})
                    </button>
                    <button type="button" @click="jobStatusFilter = 'in_progress'"
                            :class="jobStatusFilter === 'in_progress' ? 'bg-emerald-600 text-white font-bold' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100 font-semibold border border-emerald-200'"
                            class="px-3.5 py-1.5 rounded-lg text-xs transition cursor-pointer whitespace-nowrap">
                        In Progress ({{ $inProgressTickets->count() }})
                    </button>
                    <button type="button" @click="jobStatusFilter = 'pending'"
                            :class="jobStatusFilter === 'pending' ? 'bg-amber-600 text-white font-bold' : 'bg-amber-50 text-amber-800 hover:bg-amber-100 font-semibold border border-amber-200'"
                            class="px-3.5 py-1.5 rounded-lg text-xs transition cursor-pointer whitespace-nowrap">
                        Pending ({{ $pendingCount }})
                    </button>
                </div>
            </div>
        </div>

        {{-- Active Jobs & Completed Jobs Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 lg:gap-5">
            {{-- 1. Tiket Aktif (In Progress & Pending) --}}
            @foreach ($activeTickets as $ticket)
                @php
                    $badgeClass = match($ticket->priority) {
                        'critical' => 'bg-red-50 text-red-700 border-red-200',
                        'high'     => 'bg-orange-50 text-orange-700 border-orange-200',
                        'medium'   => 'bg-amber-50 text-amber-700 border-amber-200',
                        default    => 'bg-blue-50 text-blue-700 border-blue-200',
                    };
                    $isPending = $ticket->status === 'pending';
                    $statusLabel = $isPending ? 'PENDING SPAREPART' : 'IN PROGRESS';
                    $statusClass = $isPending ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200';
                    $assetCode   = $ticket->machine->asset_code ?? '-';
                    $lineArea    = $ticket->machine->line_area ?? ($ticket->machine->plant->name ?? '-');
                    $elapsed     = $ticket->claimed_at
                        ? $ticket->claimed_at->diffForHumans(null, true)
                        : $ticket->created_at->diffForHumans(null, true);
                @endphp
                <div class="bg-white rounded-2xl border border-gray-100 p-4 sm:p-5 shadow-xs hover:border-gray-200 transition-all flex flex-col justify-between"
                     x-show="(jobStatusFilter === 'all' || jobStatusFilter === '{{ $ticket->status }}') &&
                             (!jobSearchQuery || '{{ strtolower($ticket->ticket_number . ' ' . ($ticket->machine->name ?? '') . ' ' . $assetCode) }}'.includes(jobSearchQuery.toLowerCase()))">
                    <div>
                        {{-- Row 1: Nomor tiket + Priority --}}
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-gray-500 tracking-wider">{{ $ticket->ticket_number }}</span>
                            <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold border {{ $badgeClass }}">
                                {{ strtoupper($ticket->priority) }}
                            </span>
                        </div>

                        {{-- Machine Name & ID --}}
                        <h3 class="text-base font-black text-gray-900 leading-snug">{{ $ticket->machine->name ?? '-' }}</h3>
                        <p class="text-xs text-gray-400 mt-0.5">ID Mesin &middot; <span class="font-semibold text-gray-700">{{ $assetCode }}</span></p>

                        {{-- Metadata Grid --}}
                        <div class="grid grid-cols-2 gap-x-3 gap-y-2 mt-3 pt-3 border-t border-gray-100 text-xs">
                            <div>
                                <div class="font-bold text-gray-400 uppercase tracking-wide text-[10px]">LOKASI LINE</div>
                                <div class="text-gray-800 font-semibold mt-0.5 truncate">{{ $lineArea }}</div>
                            </div>
                            <div>
                                <div class="font-bold text-gray-400 uppercase tracking-wide text-[10px]">WAKTU BERJALAN</div>
                                <div class="text-emerald-700 font-bold mt-0.5">{{ $elapsed }}</div>
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="mt-3.5 p-3 rounded-xl bg-gray-50 border border-gray-100 text-xs text-gray-700 leading-relaxed line-clamp-3">
                            @if($ticket->problem_type)
                                <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 mr-1">
                                    {{ $ticket->problem_type }}
                                </span>
                            @endif
                            {{ $ticket->clean_description ?: $ticket->description }}
                        </div>

                        {{-- Foto Kerusakan dari Operator --}}
                        @if($ticket->damageAttachments && $ticket->damageAttachments->isNotEmpty())
                            <div class="mt-2.5 flex items-center gap-2 overflow-x-auto pb-1">
                                @foreach($ticket->damageAttachments as $att)
                                    <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank"
                                       class="shrink-0 w-12 h-12 rounded-lg overflow-hidden border border-gray-200 bg-gray-100 hover:opacity-85 transition block shadow-2xs">
                                        <img src="{{ asset('storage/' . $att->file_path) }}" alt="Foto kerusakan" class="w-full h-full object-cover">
                                    </a>
                                @endforeach
                                <span class="text-[10px] text-gray-500 font-medium shrink-0 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>{{ $ticket->damageAttachments->count() }} Foto</span>
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Status Badge & Action Button --}}
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center gap-2.5">
                        <span class="px-2.5 py-2 rounded-xl text-[10px] font-bold border {{ $statusClass }} shrink-0">
                            {{ $statusLabel }}
                        </span>
                        <a href="{{ route('tickets.work', $ticket) }}"
                           class="flex-1 py-2.5 rounded-xl text-white text-xs font-bold text-center transition active:opacity-90 shadow-xs flex items-center justify-center gap-1.5"
                           style="background:#00873e">
                            <span>Detail Pekerjaan</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            @endforeach

            @if ($activeTickets->isEmpty())
                <div class="col-span-full bg-white rounded-2xl border border-gray-100 p-12 text-center shadow-xs">
                    <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 3h6m-6 4h6m-6 4h4"/>
                        </svg>
                    </div>
                    <p class="font-bold text-gray-800 text-sm">Belum ada pekerjaan aktif</p>
                    <p class="text-xs text-gray-400 mt-1 max-w-sm mx-auto">
                        Anda tidak memiliki tiket yang sedang dalam proses penanganan. Silakan klaim tiket dari menu 
                        <button type="button" @click="setTab('masuk')" class="underline font-bold text-emerald-700 cursor-pointer">Antrean Terbuka</button>.
                    </p>
                </div>
            @endif
        </div>

    </div>

    {{-- ============================================================ --}}
    {{-- TAB 4: RIWAYAT SELESAI (COMPLETED TICKETS & FEEDBACK)        --}}
    {{-- ============================================================ --}}
    <div x-show="activeTab === 'riwayat'" class="space-y-4">

        {{-- Filter Riwayat Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 sm:p-5">
            <h2 class="text-sm font-bold text-gray-900 mb-3">Filter Riwayat Pekerjaan Saya</h2>

            <form method="GET" action="{{ route('dashboard') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <input type="hidden" name="tab" value="riwayat">

                {{-- ID Mesin / Nomor Tiket --}}
                <div class="sm:col-span-6 lg:col-span-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">ID Mesin / Nomor Tiket</label>
                    <div class="relative flex items-center">
                        <svg class="absolute left-3 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1 0 6.5 6.5a7.5 7.5 0 0 0 10.6 10.6z"/>
                        </svg>
                        <input type="text" name="history_search" value="{{ $historySearch ?? '' }}"
                               placeholder="Contoh: CV-07 atau TRB-0148"
                               class="w-full pl-9 pr-3 py-2 text-xs text-gray-800 bg-gray-50/70 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:bg-white"
                               style="--tw-ring-color:#00873e" />
                    </div>
                </div>

                {{-- Status Ulasan (Dropdown Select) --}}
                <div class="sm:col-span-6 lg:col-span-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Status Ulasan</label>
                    <div class="relative flex items-center">
                        <select name="history_review"
                                onchange="this.form.submit()"
                                class="w-full pl-3 pr-8 py-2 text-xs text-gray-800 bg-gray-50/70 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:bg-white cursor-pointer appearance-none transition"
                                style="--tw-ring-color:#00873e">
                            <option value="all" {{ ($historyReview ?? 'all') === 'all' ? 'selected' : '' }}>
                                Semua Ulasan ({{ $totalCompletedAll }})
                            </option>
                            <option value="reviewed" {{ ($historyReview ?? 'all') === 'reviewed' ? 'selected' : '' }}>
                                ⭐ Sudah Diulas ({{ $reviewedCount }})
                            </option>
                            <option value="unreviewed" {{ ($historyReview ?? 'all') === 'unreviewed' ? 'selected' : '' }}>
                                Belum Diulas ({{ $unreviewedCount }})
                            </option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2.5 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Tanggal Mulai --}}
                <div class="sm:col-span-6 lg:col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Dari Tanggal</label>
                    <input type="date" name="history_from" value="{{ $historyFrom ?? '' }}"
                           class="w-full px-3 py-2 text-xs text-gray-700 bg-gray-50/70 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:bg-white"
                           style="--tw-ring-color:#00873e" />
                </div>

                {{-- Tanggal Sampai --}}
                <div class="sm:col-span-6 lg:col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Sampai Tanggal</label>
                    <input type="date" name="history_to" value="{{ $historyTo ?? '' }}"
                           class="w-full px-3 py-2 text-xs text-gray-700 bg-gray-50/70 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:bg-white"
                           style="--tw-ring-color:#00873e" />
                </div>

                {{-- Tombol Submit Filter --}}
                <div class="sm:col-span-6 lg:col-span-2 flex items-center gap-1.5">
                    <button type="submit"
                            class="flex-1 py-2 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-xl transition shadow-xs cursor-pointer text-center flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        <span>Filter</span>
                    </button>
                    @if(request()->filled('history_search') || request()->filled('history_from') || request()->filled('history_to') || (($historyReview ?? 'all') !== 'all'))
                        <a href="{{ route('dashboard', ['tab' => 'riwayat']) }}"
                           title="Reset semua filter"
                           class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-500 hover:text-red-600 rounded-xl transition flex items-center justify-center shrink-0"
                           aria-label="Reset semua filter">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Section Subtitle & Count --}}
        <div class="flex items-center justify-between px-1">
            <h3 class="font-bold text-xs text-gray-700 uppercase tracking-wider">Daftar Pekerjaan Selesai Saya</h3>
            <span class="text-xs font-bold text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200/80">
                Menampilkan {{ $completedTickets->count() }} dari {{ $totalCompletedAll }} total riwayat selesai Anda
            </span>
        </div>

        {{-- Completed Cards Responsive Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 lg:gap-5">
            @forelse ($completedTickets as $ticket)
                @php
                    $statusLabel = strtoupper($ticket->status);
                    $machineName = $ticket->machine->name ?? '-';
                    $assetCode   = $ticket->machine->asset_code ?? '-';
                    $deptOrLine  = $ticket->machine->line_area ?? ($ticket->machine->department->name ?? null);
                    $plantName   = $ticket->machine->plant->name ?? null;
                    $subParts    = array_filter(['ID ' . $assetCode, $deptOrLine, $plantName]);
                    $machineSub  = implode(' · ', $subParts);

                    $actionText  = $ticket->repairReport?->action_taken
                        ?: ($ticket->repairReport?->findings_analysis ?: $ticket->description);

                    $technicianName = $ticket->repairReport?->technician?->name 
                        ?? ($ticket->assignments->firstWhere('status', 'active')?->technician?->name 
                        ?? ($ticket->assignments->last()?->technician?->name ?? 'Teknisi R&M'));

                    $completedDate = $ticket->closed_at ?? $ticket->resolved_at ?? $ticket->updated_at;
                    $formattedDate = $completedDate ? $completedDate->format('d M Y · H.i') : '-';
                @endphp
                <div class="bg-white rounded-2xl border border-gray-100 p-4 sm:p-5 shadow-xs hover:border-gray-200 transition-all flex flex-col justify-between">
                    <div>
                        {{-- Row 1: Nomor Tiket + Status badge --}}
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-xs font-bold text-gray-500 tracking-wider">{{ $ticket->ticket_number }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        {{-- Machine Name & Subtitle --}}
                        <h4 class="text-base font-black text-gray-900 leading-snug mt-1">{{ $machineName }}</h4>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $machineSub }}</p>

                        {{-- Tindakan Perbaikan --}}
                        <div class="mt-3 pt-3 border-t border-gray-100">
                            <div class="font-bold text-gray-400 uppercase tracking-wide text-[10px] mb-1">TINDAKAN PERBAIKAN</div>
                            <p class="text-xs text-gray-700 leading-relaxed bg-gray-50 p-2.5 rounded-xl border border-gray-100 line-clamp-3">
                                {{ $actionText }}
                            </p>
                        </div>

                        {{-- Teknisi & Waktu Selesai --}}
                        <div class="mt-2.5 pt-2 border-t border-gray-100 flex items-center justify-between text-[11px] text-gray-500">
                            <span class="flex items-center gap-1 truncate max-w-[60%]">
                                <span class="text-gray-400">Teknisi:</span>
                                <span class="font-bold text-gray-700 truncate">{{ $technicianName }} (Anda)</span>
                            </span>
                            <span class="text-gray-400 font-medium shrink-0">{{ $formattedDate }}</span>
                        </div>
                    </div>

                    {{-- Rating & Feedback dari Operator / Pemohon --}}
                    <div class="mt-4 pt-3 border-t border-gray-100">
                        @if($ticket->feedback && $ticket->feedback->rating)
                            <div class="bg-[#fefcf8] rounded-xl p-3 border border-amber-200/80">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5">
                                        <div class="flex text-amber-400">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-3.5 h-3.5 {{ $i <= $ticket->feedback->rating ? 'text-amber-400 fill-current' : 'text-gray-200' }}" viewBox="0 0 24 24">
                                                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                                </svg>
                                            @endfor
                                        </div>
                                        <span class="text-xs font-black text-amber-900">
                                            {{ $ticket->feedback->rating }}.0
                                        </span>
                                    </div>
                                    <span class="text-[10px] font-bold text-amber-800 uppercase tracking-wider">
                                        Ulasan Pemohon
                                    </span>
                                </div>
                                @if($ticket->feedback->notes)
                                    <p class="text-xs text-gray-700 mt-2 italic bg-white rounded-lg p-2.5 border border-amber-100 leading-relaxed">
                                        &ldquo;{{ $ticket->feedback->notes }}&rdquo;
                                    </p>
                                @endif
                            </div>
                        @elseif(in_array($ticket->status, ['resolved', 'closed']))
                            <div class="flex items-center justify-between text-xs text-gray-400 bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                                <span>Rating Pemohon:</span>
                                <span class="text-[11px] bg-white text-gray-500 px-2 py-0.5 rounded-md font-medium border border-gray-200">Belum diisi pemohon</span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-gray-100 p-12 text-center shadow-xs">
                    <div class="w-12 h-12 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="font-bold text-gray-800 text-sm">Tidak ada catatan riwayat perbaikan</p>
                    <p class="text-xs text-gray-400 mt-1 max-w-sm mx-auto">
                        Tidak ditemukan tiket yang sesuai dengan filter pencarian atau rentang tanggal.
                    </p>
                </div>
            @endforelse
        </div>

    </div>

</div>
</x-admin-layout>
