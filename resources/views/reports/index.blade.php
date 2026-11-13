<x-admin-layout title="Riwayat & Rekap Data">
    <div class="p-4 sm:p-5 lg:p-6 pb-12 space-y-4 lg:space-y-6">

        {{-- ============================================================ --}}
        {{-- PAGE HEADER --}}
        {{-- ============================================================ --}}
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-black text-gray-900 tracking-tight">Riwayat & Rekap Data</h1>
                <p class="text-xs text-gray-500 mt-0.5">Cari laporan berdasarkan periode, plant, lokasi, atau status lalu ekspor rekap.</p>
            </div>
            <div class="flex items-center space-x-2 shrink-0">
                <span class="inline-flex items-center text-[11px] font-bold text-gray-600">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                    LIVE SYNC
                </span>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- 4 KPI CARDS --}}
        {{-- ============================================================ --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Card 1: Total Tiket Bulan Ini --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400 font-medium">Total Tiket Bulan Ini</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-3xl font-black text-gray-900 mt-1">{{ $stats['total_month'] }}</div>
                <div class="text-[11px] text-gray-400 mt-1">Seluruh laporan masuk</div>
            </div>

            {{-- Card 2: Resolved --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400 font-medium">Resolved</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-3xl font-black text-gray-900 mt-1">{{ $stats['resolved_month'] }}</div>
                <div class="text-[11px] text-gray-400 mt-1">{{ number_format($stats['resolved_percent'], 1, ',', '') }}% dari total tiket</div>
            </div>

            {{-- Card 3: Pending --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400 font-medium">Pending</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-3xl font-black text-gray-900 mt-1">{{ str_pad($stats['pending_count'], 2, '0', STR_PAD_LEFT) }}</div>
                <div class="text-[11px] text-gray-400 mt-1">Perlu tindak lanjut</div>
            </div>

            {{-- Card 4: Rata-rata Respons --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400 font-medium">Rata-rata Respons</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-3xl font-black text-gray-900 mt-1">{{ $stats['avg_response'] }} mnt</div>
                <div class="text-[11px] text-gray-400 mt-1">Dari laporan ke klaim teknisi</div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- FILTER LAPORAN --}}
        {{-- ============================================================ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-gray-50 pb-2">
                <h2 class="text-xs font-bold text-gray-800 tracking-wider">Filter Laporan</h2>
                <span class="text-[11px] text-gray-400">Periode default: Bulan ini</span>
            </div>

            <form method="GET" action="{{ route('reports.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
                    {{-- Dari Tanggal --}}
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">DARI TANGGAL</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 bg-white py-2 px-3">
                    </div>

                    {{-- Sampai Tanggal --}}
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">SAMPAI TANGGAL</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 bg-white py-2 px-3">
                    </div>

                    {{-- Plant --}}
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">PLANT</label>
                        <select name="plant_id" class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 bg-white py-2 px-3 text-gray-700 font-medium">
                            <option value="">Semua Plant ▾</option>
                            @foreach ($plants as $p)
                                <option value="{{ $p->id }}" {{ request('plant_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Lokasi / Line --}}
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">LOKASI / LINE</label>
                        <select name="line_area" class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 bg-white py-2 px-3 text-gray-700 font-medium">
                            <option value="">Semua Lokasi ▾</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc }}" {{ request('line_area') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status Tiket --}}
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">STATUS TIKET</label>
                        <select name="status" class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 bg-white py-2 px-3 text-gray-700 font-medium">
                            <option value="">Semua Status ▾</option>
                            <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                            <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                </div>

                {{-- Submit and Reset buttons --}}
                <div class="flex items-center gap-2 pt-1">
                    <button type="submit" class="px-6 py-2 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-xs rounded-lg shadow-xs transition">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('reports.index') }}" class="px-6 py-2 bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 font-semibold text-xs rounded-lg transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- ============================================================ --}}
        {{-- EKSPOR REKAP LAPORAN --}}
        {{-- ============================================================ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-sm font-bold text-gray-900">Ekspor Rekap Laporan</h3>
                <p class="text-[11px] text-gray-400 mt-0.5">Unduh data sesuai filter aktif untuk kebutuhan rekap bulanan.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('reports.export-excel', request()->all()) }}"
                   class="inline-flex items-center px-4 py-2 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-xs rounded-lg shadow-sm transition">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                    Export Excel
                </a>
                <a href="{{ route('reports.export-csv', request()->all()) }}"
                   class="inline-flex items-center px-4 py-2 bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 font-bold text-xs rounded-lg shadow-xs transition">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                    Export CSV
                </a>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- TABEL: DAFTAR RIWAYAT TIKET --}}
        {{-- ============================================================ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-900">Daftar Riwayat Tiket</h3>
                <span class="text-[11px] text-gray-400">
                    {{ $tickets->total() }} data &bull; Bulan {{ now()->translatedFormat('F Y') }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/70 border-b border-gray-100">
                        <tr class="text-[11px] font-bold text-gray-500">
                            <th class="px-5 py-3">ID Tiket</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Mesin</th>
                            <th class="px-5 py-3">Plant</th>
                            <th class="px-5 py-3">Teknisi</th>
                            <th class="px-5 py-3 text-center">Status</th>
                            <th class="px-5 py-3 text-center">Prioritas</th>
                            <th class="px-5 py-3 text-right">Durasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-xs">
                        @forelse ($tickets as $t)
                            @php
                                $statusBadges = [
                                    'open'        => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'in_progress' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'pending'     => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'resolved'    => 'bg-teal-50 text-teal-700 border-teal-200',
                                    'closed'      => 'bg-gray-100 text-gray-600 border-gray-200',
                                ];

                                $priorityBadges = [
                                    'critical' => 'bg-red-50 text-red-700 border-red-200',
                                    'high'     => 'bg-orange-50 text-orange-700 border-orange-200',
                                    'medium'   => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                                    'low'      => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                ];

                                // Duration formatting: e.g. 1j 12m or 58m or —
                                if ($t->status === 'open') {
                                    $durationStr = '—';
                                } else {
                                    $endTime = $t->resolved_at ?? ($t->status === 'closed' ? $t->closed_at : now());
                                    $diffMins = (int) $t->created_at->diffInMinutes($endTime);
                                    if ($diffMins >= 60) {
                                        $hours = floor($diffMins / 60);
                                        $mins = $diffMins % 60;
                                        $durationStr = "{$hours}j {$mins}m";
                                    } else {
                                        $durationStr = max(1, $diffMins) . 'm';
                                    }
                                }
                            @endphp
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-5 py-3.5 font-bold text-gray-900">
                                    <a href="{{ route('tickets.show', $t) }}" class="hover:text-emerald-700">
                                        {{ $t->ticket_number }}
                                    </a>
                                </td>
                                <td class="px-5 py-3.5 text-gray-600 whitespace-nowrap">{{ $t->created_at->format('d M · H.i') }}</td>
                                <td class="px-5 py-3.5 text-gray-800 font-medium">{{ $t->machine->name }}</td>
                                <td class="px-5 py-3.5 text-gray-600">{{ $t->machine->plant->name ?? 'Plant 2 Bandung' }}</td>
                                <td class="px-5 py-3.5 text-gray-700">
                                    {{ $t->activeAssignment?->technician->name ?? 'Belum diklaim' }}
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[10px] font-bold border {{ $statusBadges[$t->status] ?? 'bg-gray-100 text-gray-600' }} uppercase">
                                        {{ strtoupper(str_replace('_', ' ', $t->status)) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[10px] font-bold border {{ $priorityBadges[$t->priority] ?? 'bg-gray-100 text-gray-600' }} uppercase">
                                        {{ strtoupper($t->priority) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right font-medium text-gray-700 whitespace-nowrap">
                                    {{ $durationStr }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-xs text-gray-400 italic">
                                    Tidak ada riwayat tiket yang sesuai dengan kriteria filter saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Table Footer & Pagination --}}
            <div class="px-5 py-3.5 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <span class="text-[11px] text-gray-400">
                    Menampilkan {{ $tickets->firstItem() ?? 0 }}-{{ $tickets->lastItem() ?? 0 }} dari {{ $tickets->total() }} laporan
                </span>
                <div>
                    {{ $tickets->links() }}
                </div>
            </div>
        </div>

    </div>
</x-admin-layout>
