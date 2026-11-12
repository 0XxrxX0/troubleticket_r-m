<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Monitoring Operasional</h1>
                <p class="text-xs text-gray-500 mt-1">SIMWT &bull; Pantau seluruh aktivitas pelaporan dan perbaikan mesin pabrik secara terpusat</p>
            </div>
            <div class="mt-4 sm:mt-0 flex items-center space-x-2">
                <a href="{{ route('tickets.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    + Buat Tiket Baru
                </a>
                <a href="{{ route('reports.index') }}" class="inline-flex items-center px-3.5 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-lg shadow-xs transition">
                    <svg class="w-4 h-4 me-1.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Rekap
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- KPI Summary Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-xs">
                <span class="text-xs font-semibold text-gray-500 uppercase">Total Tiket</span>
                <div class="text-2xl font-black text-gray-900 mt-1">{{ $stats['total'] }}</div>
                <span class="text-[11px] text-gray-400">Sepanjang masa</span>
            </div>

            <div class="bg-blue-50 p-4 rounded-xl border border-blue-200 shadow-xs">
                <span class="text-xs font-semibold text-blue-700 uppercase">Open (Antrean)</span>
                <div class="text-2xl font-black text-blue-800 mt-1">{{ $stats['open'] }}</div>
                <span class="text-[11px] text-blue-600">Belum diklaim</span>
            </div>

            <div class="bg-amber-50 p-4 rounded-xl border border-amber-200 shadow-xs">
                <span class="text-xs font-semibold text-amber-700 uppercase">In Progress</span>
                <div class="text-2xl font-black text-amber-800 mt-1">{{ $stats['in_progress'] }}</div>
                <span class="text-[11px] text-amber-600">Sedang diperbaiki</span>
            </div>

            <div class="bg-orange-50 p-4 rounded-xl border border-orange-200 shadow-xs">
                <span class="text-xs font-semibold text-orange-700 uppercase">Pending</span>
                <div class="text-2xl font-black text-orange-800 mt-1">{{ $stats['pending'] }}</div>
                <span class="text-[11px] text-orange-600">Sparepart/akses</span>
            </div>

            <div class="bg-purple-50 p-4 rounded-xl border border-purple-200 shadow-xs">
                <span class="text-xs font-semibold text-purple-700 uppercase">Resolved</span>
                <div class="text-2xl font-black text-purple-800 mt-1">{{ $stats['resolved'] }}</div>
                <span class="text-[11px] text-purple-600">Menunggu review</span>
            </div>

            <div class="bg-emerald-50 p-4 rounded-xl border border-emerald-200 shadow-xs">
                <span class="text-xs font-semibold text-emerald-700 uppercase">Closed</span>
                <div class="text-2xl font-black text-emerald-800 mt-1">{{ $stats['closed'] }}</div>
                <span class="text-[11px] text-emerald-600">Selesai terkonfirmasi</span>
            </div>

            <div class="bg-red-50 p-4 rounded-xl border border-red-200 shadow-xs">
                <span class="text-xs font-semibold text-red-700 uppercase">Critical</span>
                <div class="text-2xl font-black text-red-800 mt-1">{{ $stats['critical'] }}</div>
                <span class="text-[11px] text-red-600">Butuh atensi segera</span>
            </div>
        </div>

        <!-- Monitoring Tiket Real-time -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Monitoring Tiket Terbaru</h2>
                    <p class="text-xs text-gray-500">Daftar aktivitas tiket trouble teranyar di seluruh lini produksi</p>
                </div>
                <div class="mt-3 sm:mt-0">
                    <a href="{{ route('tickets.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 inline-flex items-center">
                        Buka Semua Tiket &rarr;
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-semibold border-b border-gray-200 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3">No. Tiket</th>
                            <th class="px-6 py-3">Mesin & Lokasi</th>
                            <th class="px-6 py-3">Pelapor / Pembuat</th>
                            <th class="px-6 py-3">Prioritas</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Teknisi Bertugas</th>
                            <th class="px-6 py-3">Waktu</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($recentTickets as $ticket)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="px-6 py-4 font-bold text-gray-900">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="text-emerald-700 hover:underline">
                                        {{ $ticket->ticket_number }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900">{{ $ticket->machine->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $ticket->machine->asset_code }} &bull; {{ $ticket->machine->line_area ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-800">{{ $ticket->reporter->name }}</div>
                                    @if($ticket->created_by !== $ticket->reporter_id)
                                        <div class="text-[10px] text-gray-400">via: {{ $ticket->creator->name }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold {{ $ticket->priority_badge_color }}">
                                        {{ strtoupper($ticket->priority) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $ticket->status_badge_color }}">
                                        {{ strtoupper(str_replace('_', ' ', $ticket->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($ticket->activeAssignment)
                                        <div class="font-medium text-gray-800">{{ $ticket->activeAssignment->technician->name }}</div>
                                        <div class="text-[11px] text-gray-400">{{ $ticket->activeAssignment->assigned_at?->diffForHumans() }}</div>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Belum ada teknisi</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                                    {{ $ticket->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="inline-flex items-center px-3 py-1.5 bg-gray-100 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 text-xs font-medium rounded-md transition">
                                        Detail & Intervensi
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-gray-400 italic">
                                    Belum ada tiket trouble yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
