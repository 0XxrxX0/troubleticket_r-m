<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    @if(Auth::user()->isOperator())
                        Daftar Tiket Saya
                    @elseif(Auth::user()->isTechnician())
                        Daftar Tiket & Pekerjaan
                    @else
                        Monitoring Seluruh Tiket
                    @endif
                </h1>
                <p class="text-xs text-gray-500 mt-1">Pencarian, filter status, dan riwayat penanganan gangguan mesin</p>
            </div>
            @if(!Auth::user()->isTechnician())
                <div class="mt-4 sm:mt-0">
                    <a href="{{ route('tickets.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        + Buat Tiket Baru
                    </a>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Filter Card -->
        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-xs">
            <form method="GET" action="{{ route('tickets.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
                @if(Auth::user()->isTechnician())
                    <input type="hidden" name="tab" value="{{ request('tab', 'all') }}">
                @endif

                <!-- Search -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Cari Tiket / Mesin / Pelapor</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nomor tiket, nama mesin, atau pelapor..." class="w-full text-xs rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Status</label>
                    <select name="status" class="w-full text-xs rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">-- Semua Status --</option>
                        <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <!-- Priority Filter -->
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Prioritas</label>
                    <select name="priority" class="w-full text-xs rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">-- Semua Prioritas --</option>
                        <option value="critical" {{ request('priority') === 'critical' ? 'selected' : '' }}>Critical</option>
                        <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                        <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                    </select>
                </div>

                <!-- Plant Filter -->
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Plant Lokasi</label>
                    <select name="plant_id" class="w-full text-xs rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">-- Semua Plant --</option>
                        @foreach ($plants as $plant)
                            <option value="{{ $plant->id }}" {{ request('plant_id') == $plant->id ? 'selected' : '' }}>{{ $plant->code }} - {{ $plant->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2 md:col-span-5 flex items-center justify-end space-x-2 pt-2 border-t border-gray-100">
                    <a href="{{ route('tickets.index') }}" class="px-3 py-1.5 text-xs text-gray-500 hover:text-gray-700">Reset Filter</a>
                    <button type="submit" class="px-4 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Table List -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-semibold border-b border-gray-200 text-xs uppercase">
                        <tr>
                            <th class="px-6 py-3">No. Tiket</th>
                            <th class="px-6 py-3">Mesin & Line</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3">Prioritas</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Pelapor</th>
                            <th class="px-6 py-3">Teknisi</th>
                            <th class="px-6 py-3">Waktu</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($tickets as $ticket)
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
                                <td class="px-6 py-4 text-xs">
                                    {{ $ticket->problemCategory?->name ?? '-' }}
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
                                <td class="px-6 py-4 text-xs font-medium text-gray-800">
                                    {{ $ticket->reporter->name }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    @if ($ticket->activeAssignment)
                                        <span class="font-semibold text-gray-900">{{ $ticket->activeAssignment->technician->name }}</span>
                                    @else
                                        <span class="text-gray-400 italic">Belum diklaim</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                                    {{ $ticket->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="inline-flex items-center px-3 py-1.5 bg-gray-100 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 font-medium text-xs rounded-lg transition">
                                        Detail &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center text-gray-400">
                                    Tidak ada tiket yang sesuai dengan kriteria pencarian Anda.
                                </td>
                            </tr>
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
