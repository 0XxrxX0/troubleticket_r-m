<x-admin-layout title="Dashboard">
<div class="p-4 sm:p-5 lg:p-6 space-y-4 lg:space-y-5 pb-12">

    <!-- ===== PAGE HEADER ===== -->
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 sm:gap-4">
        <div>
            <h1 class="text-xl font-black text-gray-900 tracking-tight">Monitoring Tiket Real-time</h1>
            <p class="text-xs text-gray-500 mt-0.5">Pantau seluruh tiket, respons klaim teknisi, dan status penanganan.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <!-- Live Sync Badge -->
            <span class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-emerald-300 bg-emerald-50 text-emerald-700 text-xs font-bold">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse mr-1.5"></span>
                LIVE SYNC
            </span>
            <a href="{{ route('tickets.create') }}"
               class="inline-flex items-center px-3.5 py-1.5 sm:px-4 sm:py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Buat Tiket
            </a>
        </div>
    </div>

    <!-- ===== KPI CARDS ===== -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">

        <!-- Open Tickets -->
        <div class="bg-white rounded-xl border border-gray-200 p-3.5 sm:p-4 shadow-xs hover:shadow-sm transition">
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-xs text-gray-500 font-medium">Open Tickets</span>
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-gray-900">{{ str_pad($stats['open'], 2, '0', STR_PAD_LEFT) }}</div>
            @php $openChange = $stats['open']; @endphp
            <div class="text-[11px] text-emerald-600 font-medium mt-1 flex items-center">
                <svg class="w-3 h-3 mr-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                <span class="truncate">{{ $stats['open'] }} tiket dibanding kemarin</span>
            </div>
        </div>

        <!-- In Progress -->
        <div class="bg-white rounded-xl border border-gray-200 p-3.5 sm:p-4 shadow-xs hover:shadow-sm transition">
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-xs text-gray-500 font-medium">In Progress</span>
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-gray-900">{{ str_pad($stats['in_progress'], 2, '0', STR_PAD_LEFT) }}</div>
            <div class="text-[11px] text-gray-500 font-medium mt-1 truncate">{{ $stats['in_progress'] }} tiket sedang dikerjakan</div>
        </div>

        <!-- Pending -->
        <div class="bg-white rounded-xl border border-gray-200 p-3.5 sm:p-4 shadow-xs hover:shadow-sm transition">
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-xs text-gray-500 font-medium">Pending</span>
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-gray-900">{{ str_pad($stats['pending'], 2, '0', STR_PAD_LEFT) }}</div>
            <div class="text-[11px] text-amber-600 font-medium mt-1 truncate">{{ $stats['pending'] }} menunggu sparepart</div>
        </div>

        <!-- Closed (Selesai) -->
        <div class="bg-white rounded-xl border border-gray-200 p-3.5 sm:p-4 shadow-xs hover:shadow-sm transition">
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-xs text-gray-500 font-medium">Closed (Selesai)</span>
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-gray-900">{{ str_pad($stats['resolved'] + $stats['closed'], 2, '0', STR_PAD_LEFT) }}</div>
            <div class="text-[11px] text-emerald-600 font-medium mt-1 flex items-center">
                <svg class="w-3 h-3 mr-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                <span class="truncate">{{ $stats['closed'] }} tiket tuntas</span>
            </div>
        </div>
    </div>

    <!-- ===== MIDDLE ROW: Aktivitas Klaim + Distribusi Status ===== -->
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-4 lg:gap-5">

        <!-- Aktivitas Klaim Teknisi (3 cols) -->
        <div class="lg:col-span-3 bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden">
            <div class="px-4 sm:px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-gray-900">Aktivitas Klaim Teknisi</h2>
                    <p class="text-[11px] text-gray-400 mt-0.5">Respons teknisi yang baru mengambil tiket</p>
                </div>
                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-bold tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse mr-1"></span>
                    LIVE
                </span>
            </div>

            <div class="divide-y divide-gray-50 px-4 sm:px-5">
                @forelse ($recentTickets->take(4) as $ticket)
                    <div class="py-2.5 flex items-start gap-2.5 sm:gap-3">
                        <!-- Check icon -->
                        <div class="w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-bold text-gray-900 truncate">
                                @if($ticket->activeAssignment)
                                    {{ $ticket->activeAssignment->technician->name }} mengambil <a href="{{ route('tickets.show', $ticket) }}" class="text-emerald-700 hover:underline">{{ $ticket->ticket_number }}</a>
                                @else
                                    <a href="{{ route('tickets.show', $ticket) }}" class="text-emerald-700 hover:underline">{{ $ticket->ticket_number }}</a> — belum diklaim
                                @endif
                            </div>
                            <div class="text-[11px] text-gray-400 mt-0.5 truncate">{{ $ticket->machine->name ?? '-' }} · {{ $ticket->machine->line_area ?? $ticket->machine->plant?->name ?? '-' }}</div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-[10px] text-gray-400">{{ $ticket->created_at->diffForHumans() }}</div>
                            @if($ticket->activeAssignment)
                                <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase bg-emerald-100 text-emerald-700">CLAIMED</span>
                            @else
                                <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase bg-amber-100 text-amber-700">OPEN</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-sm text-gray-400 italic">Belum ada aktivitas tiket.</div>
                @endforelse
            </div>
        </div>

        <!-- Distribusi Status (2 cols) -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden">
            <div class="px-4 sm:px-5 py-3 border-b border-gray-100">
                <h2 class="text-sm font-bold text-gray-900">Distribusi Status</h2>
            </div>
            <div class="px-4 sm:px-5 py-3.5 space-y-3">
                @php
                    $total = max($stats['total'], 1);
                    $distributions = [
                        ['label' => 'Open',        'count' => $stats['open'],        'color' => 'bg-blue-500',    'text' => 'text-blue-700'],
                        ['label' => 'In Progress',  'count' => $stats['in_progress'], 'color' => 'bg-emerald-500', 'text' => 'text-emerald-700'],
                        ['label' => 'Pending',      'count' => $stats['pending'],     'color' => 'bg-amber-500',   'text' => 'text-amber-700'],
                        ['label' => 'Closed (Selesai)', 'count' => $stats['resolved'] + $stats['closed'], 'color' => 'bg-emerald-600', 'text' => 'text-emerald-700'],
                    ];
                @endphp
                @foreach($distributions as $d)
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-semibold text-gray-700">{{ $d['label'] }}</span>
                            <span class="text-xs font-black text-gray-900">{{ $d['count'] }}</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-1.5 sm:h-2">
                            <div class="{{ $d['color'] }} h-1.5 sm:h-2 rounded-full transition-all duration-500"
                                 style="width: {{ $total > 0 ? round(($d['count'] / $total) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                @endforeach

                <!-- Extra stats -->
                <div class="pt-2.5 border-t border-gray-100 grid grid-cols-2 gap-2.5 sm:gap-3">
                    <div class="bg-red-50 rounded-lg p-2 sm:p-2.5">
                        <div class="text-[10px] text-red-500 font-bold uppercase tracking-wider">Critical</div>
                        <div class="text-base sm:text-lg font-black text-red-700">{{ $stats['critical'] }}</div>
                    </div>
                    <div class="bg-rose-50 rounded-lg p-2 sm:p-2.5">
                        <div class="text-[10px] text-rose-500 font-bold uppercase tracking-wider">Lewat SLA</div>
                        <div class="text-base sm:text-lg font-black text-rose-700">{{ $stats['sla_overdue'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== SELURUH TIKET TABLE ===== -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden">
        <!-- Table Header -->
        <div class="px-4 sm:px-5 py-3 border-b border-gray-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-gray-900">Seluruh Tiket</h2>
                    <p class="text-[11px] text-gray-400 mt-0.5">Data simulasi · diperbarui otomatis saat ada aktivitas</p>
                </div>
                <!-- Filter + Search -->
                <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2 flex-wrap">
                    <!-- Filter dropdowns styled as pills -->
                    <select name="status_filter" onchange="this.form.submit()"
                            class="text-xs border border-gray-200 rounded-lg px-2.5 sm:px-3 py-1.5 bg-gray-50 text-gray-700 font-semibold focus:border-emerald-400 focus:ring-emerald-400">
                        <option value="">Semua Status ▾</option>
                        <option value="open" {{ request('status_filter') == 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ request('status_filter') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="pending" {{ request('status_filter') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="resolved" {{ request('status_filter') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="closed" {{ request('status_filter') == 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                    <select name="priority_filter" onchange="this.form.submit()"
                            class="text-xs border border-gray-200 rounded-lg px-2.5 sm:px-3 py-1.5 bg-gray-50 text-gray-700 font-semibold focus:border-emerald-400 focus:ring-emerald-400">
                        <option value="">Semua Prioritas ▾</option>
                        <option value="critical" {{ request('priority_filter') == 'critical' ? 'selected' : '' }}>Critical</option>
                        <option value="high" {{ request('priority_filter') == 'high' ? 'selected' : '' }}>High</option>
                        <option value="medium" {{ request('priority_filter') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="low" {{ request('priority_filter') == 'low' ? 'selected' : '' }}>Low</option>
                    </select>
                    <div class="relative">
                        <svg class="w-3.5 h-3.5 text-gray-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari nomor tiket / mesin..."
                               class="pl-8 pr-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:border-emerald-400 focus:ring-emerald-400 w-36 sm:w-48"/>
                    </div>
                    @if(request('status_filter') || request('priority_filter') || request('search'))
                        <a href="{{ route('dashboard') }}" class="text-xs text-gray-400 hover:text-gray-600">× Reset</a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                        <th class="px-5 py-3">ID Tiket</th>
                        <th class="px-5 py-3">Mesin / Lokasi</th>
                        <th class="px-5 py-3">Pelapor</th>
                        <th class="px-5 py-3">Urgensi</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Teknisi</th>
                        <th class="px-5 py-3">Update</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-xs">
                    @php
                        // Apply inline filters from dashboard
                        $filteredTickets = $recentTickets;
                        if (request('status_filter')) {
                            $filteredTickets = $filteredTickets->where('status', request('status_filter'));
                        }
                        if (request('priority_filter')) {
                            $filteredTickets = $filteredTickets->where('priority', request('priority_filter'));
                        }
                        if (request('search')) {
                            $search = strtolower(request('search'));
                            $filteredTickets = $filteredTickets->filter(function($t) use ($search) {
                                return str_contains(strtolower($t->ticket_number), $search)
                                    || str_contains(strtolower($t->machine->name ?? ''), $search);
                            });
                        }
                    @endphp
                    @forelse ($filteredTickets as $ticket)
                        @php
                            $priorityMap = [
                                'critical' => 'bg-red-100 text-red-700 border border-red-200',
                                'high'     => 'bg-orange-100 text-orange-700 border border-orange-200',
                                'medium'   => 'bg-amber-100 text-amber-700 border border-amber-200',
                                'low'      => 'bg-green-100 text-green-700 border border-green-200',
                            ];
                            $statusMap = [
                                'open'        => 'bg-blue-100 text-blue-700 border border-blue-200',
                                'in_progress' => 'bg-emerald-100 text-emerald-700 border border-emerald-200',
                                'pending'     => 'bg-amber-100 text-amber-700 border border-amber-200',
                                'resolved'    => 'bg-teal-100 text-teal-700 border border-teal-200',
                                'closed'      => 'bg-gray-100 text-gray-700 border border-gray-200',
                            ];
                            $pClass = $priorityMap[$ticket->priority] ?? 'bg-gray-100 text-gray-700';
                            $sClass = $statusMap[$ticket->status] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('tickets.show', $ticket) }}" class="font-bold text-gray-900 hover:text-emerald-700">
                                    {{ $ticket->ticket_number }}
                                </a>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-gray-800">{{ $ticket->machine->name ?? '-' }}</div>
                                <div class="text-[10px] text-gray-400">{{ $ticket->machine->asset_code ?? '' }} · {{ $ticket->machine->line_area ?? $ticket->machine->plant?->name ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="text-gray-700">{{ $ticket->reporter->name ?? '-' }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-extrabold uppercase {{ $pClass }}">
                                    {{ strtoupper($ticket->priority) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase {{ $sClass }}">
                                    {{ strtoupper(str_replace('_', ' ', $ticket->status)) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                @if($ticket->activeAssignment)
                                    <span class="font-semibold text-gray-800">{{ $ticket->activeAssignment->technician->name }}</span>
                                @else
                                    <span class="text-amber-600 italic font-medium">Belum diklaim</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-gray-400">
                                {{ $ticket->updated_at->format('H:i') }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if($ticket->status === 'open' && !$ticket->activeAssignment)
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                       class="inline-flex items-center px-3 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[11px] font-bold border border-emerald-200 transition">
                                        Assign
                                    </a>
                                @else
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                       class="inline-flex items-center px-3 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-[11px] font-bold transition">
                                        Detail
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-sm text-gray-400 italic">
                                Belum ada tiket trouble yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Footer -->
        <div class="px-5 py-3 border-t border-gray-100 flex items-center justify-between">
            <span class="text-[11px] text-gray-400">
                Menampilkan {{ $filteredTickets->count() }} dari {{ $stats['total'] }} tiket
            </span>
            <a href="{{ route('tickets.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1">
                Lihat Semua Tiket
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>

</div>
</x-admin-layout>
