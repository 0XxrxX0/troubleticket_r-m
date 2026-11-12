<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-extrabold uppercase bg-emerald-100 text-emerald-800 border border-emerald-300">
                        Admin Desktop Console
                    </span>
                    <span class="text-xs text-gray-400 font-mono">{{ now()->format('l, d F Y - H:i') }} WIB</span>
                </div>
                <h1 class="text-2xl font-black text-gray-900 tracking-tight mt-1">Dashboard Monitoring Operasional</h1>
                <p class="text-xs text-gray-500">SIMWT PT Mada Wikri Tunggal &bull; Pusat komando monitoring gangguan mesin dan respon perbaikan</p>
            </div>

            <!-- Top Action Controls -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('tickets.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    + Buat Tiket Baru
                </a>
                <a href="{{ route('machines.index') }}" class="inline-flex items-center px-3.5 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-semibold rounded-xl shadow-xs transition">
                    <svg class="w-4 h-4 me-1.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    Master Mesin
                </a>
                <a href="{{ route('reports.index') }}" class="inline-flex items-center px-3.5 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-semibold rounded-xl shadow-xs transition">
                    <svg class="w-4 h-4 me-1.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Rekap & Ekspor
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- FILTER BAR (Plant & Periode) -->
        <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-xs">
            <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                    <span class="text-xs font-bold text-gray-500 uppercase flex items-center">
                        <svg class="w-4 h-4 me-1 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        Filter Statistik:
                    </span>

                    <!-- Plant Selector -->
                    <div>
                        <select name="plant_id" onchange="this.form.submit()" class="text-xs rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 py-1.5 px-3">
                            <option value="">-- Semua Plant Pabrik --</option>
                            @foreach ($plants as $p)
                                <option value="{{ $p->id }}" {{ $plantId == $p->id ? 'selected' : '' }}>{{ $p->code }} - {{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Period Selector -->
                    <div>
                        <select name="period" onchange="this.form.submit()" class="text-xs rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 py-1.5 px-3">
                            <option value="all" {{ $period === 'all' ? 'selected' : '' }}>Semua Periode</option>
                            <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Hari Ini</option>
                            <option value="this_week" {{ $period === 'this_week' ? 'selected' : '' }}>Minggu Ini</option>
                            <option value="this_month" {{ $period === 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center space-x-2 text-xs text-gray-500">
                    @if($plantId || $period !== 'all')
                        <a href="{{ route('dashboard') }}" class="text-emerald-700 font-semibold hover:underline">
                            &times; Reset Filter
                        </a>
                    @endif
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-medium border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 me-1.5 animate-pulse"></span>
                        Live Real-time
                    </span>
                </div>
            </form>
        </div>

        <!-- KPI SUMMARY CARDS (Desktop Grid) -->
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3">
            <!-- Total -->
            <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-xs hover:border-gray-300 transition">
                <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider block">Total Tiket</span>
                <div class="text-2xl font-black text-gray-900 mt-1">{{ $stats['total'] }}</div>
                <span class="text-[10px] text-gray-400">Semua laporan</span>
            </div>

            <!-- Open -->
            <div class="bg-blue-50/70 p-4 rounded-2xl border border-blue-200 shadow-xs hover:border-blue-300 transition">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-blue-800 uppercase tracking-wider">Open</span>
                    <span class="w-2 h-2 rounded-full bg-blue-500 animate-ping"></span>
                </div>
                <div class="text-2xl font-black text-blue-900 mt-1">{{ $stats['open'] }}</div>
                <span class="text-[10px] text-blue-600 font-medium">Antrean terbuka</span>
            </div>

            <!-- In Progress -->
            <div class="bg-amber-50/70 p-4 rounded-2xl border border-amber-200 shadow-xs hover:border-amber-300 transition">
                <span class="text-[11px] font-bold text-amber-800 uppercase tracking-wider block">In Progress</span>
                <div class="text-2xl font-black text-amber-900 mt-1">{{ $stats['in_progress'] }}</div>
                <span class="text-[10px] text-amber-600 font-medium">Sedang dikerjakan</span>
            </div>

            <!-- Pending -->
            <div class="bg-orange-50/70 p-4 rounded-2xl border border-orange-200 shadow-xs hover:border-orange-300 transition">
                <span class="text-[11px] font-bold text-orange-800 uppercase tracking-wider block">Pending</span>
                <div class="text-2xl font-black text-orange-900 mt-1">{{ $stats['pending'] }}</div>
                <span class="text-[10px] text-orange-600 font-medium">Sparepart / kendala</span>
            </div>

            <!-- Resolved -->
            <div class="bg-purple-50/70 p-4 rounded-2xl border border-purple-200 shadow-xs hover:border-purple-300 transition">
                <span class="text-[11px] font-bold text-purple-800 uppercase tracking-wider block">Resolved</span>
                <div class="text-2xl font-black text-purple-900 mt-1">{{ $stats['resolved'] }}</div>
                <span class="text-[10px] text-purple-600 font-medium">Tinjau pelapor</span>
            </div>

            <!-- Closed -->
            <div class="bg-emerald-50/70 p-4 rounded-2xl border border-emerald-200 shadow-xs hover:border-emerald-300 transition">
                <span class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider block">Closed</span>
                <div class="text-2xl font-black text-emerald-900 mt-1">{{ $stats['closed'] }}</div>
                <span class="text-[10px] text-emerald-600 font-medium">Selesai terkonfirmasi</span>
            </div>

            <!-- Critical -->
            <div class="bg-red-50/80 p-4 rounded-2xl border border-red-200 shadow-xs hover:border-red-300 transition">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-red-800 uppercase tracking-wider">Critical</span>
                    <span class="w-2 h-2 rounded-full bg-red-600"></span>
                </div>
                <div class="text-2xl font-black text-red-900 mt-1">{{ $stats['critical'] }}</div>
                <span class="text-[10px] text-red-600 font-medium">Prioritas darurat</span>
            </div>

            <!-- SLA Alert -->
            <div class="bg-rose-50/80 p-4 rounded-2xl border border-rose-300 shadow-xs hover:border-rose-400 transition">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-rose-800 uppercase tracking-wider">Lewat SLA</span>
                    @if($stats['sla_overdue'] > 0)
                        <span class="w-2 h-2 rounded-full bg-rose-600 animate-pulse"></span>
                    @endif
                </div>
                <div class="text-2xl font-black text-rose-900 mt-1">{{ $stats['sla_overdue'] }}</div>
                <span class="text-[10px] text-rose-600 font-medium">>2 jam antre / >24 jam</span>
            </div>
        </div>

        <!-- MAIN TWO-COLUMN DESKTOP WORKSPACE -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- LEFT 2 COLS: MONITORING REAL-TIME TABLE -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                <h2 class="text-base font-bold text-gray-900">Monitoring Tiket Trouble Terkini</h2>
                            </div>
                            <p class="text-xs text-gray-500 mt-0.5">Pantau status, penugasan teknisi, dan intervensi langsung dari layar utama</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('tickets.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 inline-flex items-center">
                                Buka Semua Tiket &rarr;
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-gray-50/80 text-gray-700 font-semibold border-b border-gray-200 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-5 py-3">No. Tiket</th>
                                    <th class="px-5 py-3">Mesin & Lokasi</th>
                                    <th class="px-5 py-3">Pelapor / Pembuat</th>
                                    <th class="px-5 py-3">Prioritas</th>
                                    <th class="px-5 py-3">Status</th>
                                    <th class="px-5 py-3">Teknisi</th>
                                    <th class="px-5 py-3">Waktu</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-xs">
                                @forelse ($recentTickets as $ticket)
                                    <tr class="hover:bg-gray-50/80 transition">
                                        <td class="px-5 py-3.5 font-bold text-gray-900 whitespace-nowrap">
                                            <a href="{{ route('tickets.show', $ticket) }}" class="text-emerald-700 hover:underline">
                                                {{ $ticket->ticket_number }}
                                            </a>
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <div class="font-bold text-gray-900">{{ $ticket->machine->name }}</div>
                                            <div class="text-[11px] text-gray-500">{{ $ticket->machine->asset_code }} &bull; {{ $ticket->machine->line_area ?? '-' }}</div>
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <div class="font-semibold text-gray-800">{{ $ticket->reporter->name }}</div>
                                            @if($ticket->created_by !== $ticket->reporter_id)
                                                <div class="text-[10px] text-amber-600 font-medium">via Admin: {{ $ticket->creator->name }}</div>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-extrabold {{ $ticket->priority_badge_color }}">
                                                {{ strtoupper($ticket->priority) }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3.5 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $ticket->status_badge_color }}">
                                                {{ strtoupper(str_replace('_', ' ', $ticket->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3.5">
                                            @if ($ticket->activeAssignment)
                                                <div class="font-bold text-gray-800">{{ $ticket->activeAssignment->technician->name }}</div>
                                                <div class="text-[10px] text-gray-400">{{ $ticket->activeAssignment->assigned_at?->diffForHumans() }}</div>
                                            @else
                                                <span class="text-xs text-amber-600 font-semibold italic">Belum diklaim</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-gray-400 whitespace-nowrap">
                                            {{ $ticket->created_at->format('d/m H:i') }}
                                        </td>
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                            <a href="{{ route('tickets.show', $ticket) }}" class="inline-flex items-center px-2.5 py-1.5 bg-gray-100 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 text-xs font-semibold rounded-lg transition">
                                                Detail / Intervensi &rarr;
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-12 text-center text-gray-400 italic">
                                            Belum ada tiket trouble yang tercatat pada kriteria filter ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- RIGHT 1 COL: TECHNICIAN WORKLOAD, MACHINE SUMMARY, QUICK NAV -->
            <div class="space-y-6">

                <!-- 1. TECHNICIAN WORKLOAD TRACKER -->
                <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                        <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider flex items-center">
                            <svg class="w-4 h-4 me-1.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Beban Kerja Teknisi R&M
                        </h3>
                        <span class="text-[11px] font-bold text-emerald-700">{{ $stats['available_techs'] }} Siaga</span>
                    </div>

                    <div class="divide-y divide-gray-100 text-xs">
                        @forelse ($technicianWorkloads as $tech)
                            <div class="py-2.5 flex items-center justify-between">
                                <div>
                                    <div class="font-bold text-gray-900">{{ $tech->name }}</div>
                                    <div class="text-[11px] text-gray-400">NIK: {{ $tech->nik ?? '-' }} &bull; {{ $tech->department?->name ?? 'Maintenance' }}</div>
                                </div>
                                <div class="text-right">
                                    @if($tech->active_jobs_count > 0)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                            {{ $tech->active_jobs_count }} Tugas Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                            Standby (0)
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-gray-400 italic">Belum ada akun teknisi terdaftar.</div>
                        @endforelse
                    </div>
                </div>

                <!-- 2. MACHINE OPERATIONAL STATUS -->
                <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-xs space-y-3">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                        <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider flex items-center">
                            <svg class="w-4 h-4 me-1.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                            Kesiapan Mesin Pabrik
                        </h3>
                        <a href="{{ route('machines.index') }}" class="text-[11px] font-bold text-emerald-700 hover:underline">Kelola &rarr;</a>
                    </div>

                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between items-center p-2 bg-emerald-50 rounded-xl">
                            <span class="font-medium text-emerald-800">Mesin Beroperasi Normal (Operational)</span>
                            <span class="font-bold text-emerald-900">{{ $stats['active_machines'] }} Unit</span>
                        </div>
                        <div class="flex justify-between items-center p-2 bg-gray-50 rounded-xl">
                            <span class="font-medium text-gray-700">Total Mesin Terdaftar</span>
                            <span class="font-bold text-gray-900">{{ $stats['total_machines'] }} Unit</span>
                        </div>
                    </div>
                </div>

                <!-- 3. ADMIN SHORTCUTS -->
                <div class="bg-gradient-to-br from-emerald-800 to-teal-900 rounded-2xl p-5 text-white shadow-sm space-y-3">
                    <div class="text-xs font-bold uppercase tracking-wider text-emerald-200">Akses Cepat Administrator</div>
                    <div class="space-y-1.5 text-xs">
                        <a href="{{ route('tickets.create') }}" class="flex items-center justify-between p-2 rounded-lg bg-white/10 hover:bg-white/20 transition font-medium">
                            <span>+ Buat Tiket atas nama Operator</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="{{ route('machines.create') }}" class="flex items-center justify-between p-2 rounded-lg bg-white/10 hover:bg-white/20 transition font-medium">
                            <span>+ Tambah & Cetak QR Mesin</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="{{ route('users.index') }}" class="flex items-center justify-between p-2 rounded-lg bg-white/10 hover:bg-white/20 transition font-medium">
                            <span>Kelola Akun (Admin, Teknisi, Operator)</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="{{ route('reports.audit-logs') }}" class="flex items-center justify-between p-2 rounded-lg bg-white/10 hover:bg-white/20 transition font-medium">
                            <span>Lihat Audit Trail Lengkap</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </div>
</x-app-layout>
