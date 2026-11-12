<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Rekap Laporan & Analitik Maintenance</h1>
                <p class="text-xs text-gray-500 mt-1">SIMWT PT Mada Wikri Tunggal &bull; Evaluasi performa penanganan perbaikan dan ekspor data</p>
            </div>
            <div class="mt-4 sm:mt-0 flex items-center space-x-2">
                <a href="{{ route('reports.export-excel', request()->all()) }}" class="inline-flex items-center px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Download Excel (.xlsx)
                </a>
                <a href="{{ route('reports.export-csv', request()->all()) }}" class="inline-flex items-center px-3.5 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs font-semibold rounded-lg shadow-xs transition">
                    Export CSV
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Top Troublesome Machines Widget -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs">
            <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-3">Top 5 Mesin dengan Frekuensi Kerusakan Tertinggi</h2>
            <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                @foreach ($frequentBreakdownMachines as $mc)
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-200">
                        <span class="text-[10px] font-bold text-gray-400 uppercase block">{{ $mc->asset_code }}</span>
                        <div class="font-bold text-gray-900 text-xs mt-0.5 truncate" title="{{ $mc->name }}">{{ $mc->name }}</div>
                        <div class="mt-2 flex items-center justify-between text-xs">
                            <span class="text-gray-500">Total Tiket:</span>
                            <span class="px-2 py-0.5 rounded font-black bg-red-100 text-red-800">{{ $mc->tickets_count }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Filter Form -->
        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-xs">
            <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full text-xs rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full text-xs rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Plant</label>
                    <select name="plant_id" class="w-full text-xs rounded-lg border-gray-300">
                        <option value="">-- Semua Plant --</option>
                        @foreach ($plants as $p)
                            <option value="{{ $p->id }}" {{ request('plant_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Status</label>
                    <select name="status" class="w-full text-xs rounded-lg border-gray-300">
                        <option value="">-- Semua Status --</option>
                        <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <div class="flex items-end space-x-2">
                    <button type="submit" class="w-full py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-lg shadow-xs">
                        Filter Rekap
                    </button>
                    <a href="{{ route('reports.index') }}" class="px-3 py-2 bg-gray-100 text-gray-600 font-semibold text-xs rounded-lg hover:bg-gray-200">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-semibold border-b border-gray-200 text-xs uppercase">
                        <tr>
                            <th class="px-6 py-3">No. Tiket</th>
                            <th class="px-6 py-3">Mesin</th>
                            <th class="px-6 py-3">Pelapor</th>
                            <th class="px-6 py-3">Teknisi</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Rating</th>
                            <th class="px-6 py-3">Tanggal Lapor</th>
                            <th class="px-6 py-3">Tanggal Selesai</th>
                            <th class="px-6 py-3 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($tickets as $t)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="px-6 py-4 font-bold text-gray-900">{{ $t->ticket_number }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900">{{ $t->machine->name }}</div>
                                    <div class="text-[11px] text-gray-400">{{ $t->machine->asset_code }} ({{ $t->machine->plant->code }})</div>
                                </td>
                                <td class="px-6 py-4 text-xs">{{ $t->reporter->name }}</td>
                                <td class="px-6 py-4 text-xs font-semibold">{{ $t->activeAssignment?->technician->name ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold border {{ $t->status_badge_color }}">
                                        {{ strtoupper(str_replace('_', ' ', $t->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs font-bold text-amber-500">
                                    {{ $t->feedback?->rating ? str_repeat('★', $t->feedback->rating) : '-' }}
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">{{ $t->resolved_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('tickets.show', $t) }}" class="text-xs text-emerald-700 font-bold hover:underline">Lihat &rarr;</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="px-6 py-8 text-center text-gray-400">Tidak ada tiket sesuai filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-100">
                {{ $tickets->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
