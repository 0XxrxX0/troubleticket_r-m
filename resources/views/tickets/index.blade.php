<x-admin-layout title="Monitoring Tiket">
<div class="p-4 sm:p-5 lg:p-6 pb-12 space-y-4 lg:space-y-5">

    {{-- ============================================================ --}}
    {{-- PAGE HEADER --}}
    {{-- ============================================================ --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-gray-900 tracking-tight">Monitoring Tiket</h1>
            <p class="text-xs text-gray-500 mt-0.5">Pantau semua laporan kerusakan, status penanganan, dan respons klaim teknisi.</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <span class="inline-flex items-center text-[11px] font-bold text-gray-600">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                LIVE SYNC
            </span>
            @if(!Auth::user()->isTechnician())
                <a href="{{ route('tickets.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-lg shadow-sm transition">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    Buat Tiket
                </a>
            @endif
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- 4 KPI CARDS --}}
    {{-- ============================================================ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- Open --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-xs p-4 relative">
            <div class="flex items-center justify-between mb-1">
                <span class="text-xs text-gray-500 font-medium">Open</span>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            </div>
            <div class="text-3xl font-black text-gray-900 tracking-tight">{{ str_pad($stats['open'], 2, '0', STR_PAD_LEFT) }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Menunggu klaim teknisi</div>
        </div>

        {{-- In Progress --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-xs p-4 relative">
            <div class="flex items-center justify-between mb-1">
                <span class="text-xs text-gray-500 font-medium">In Progress</span>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            </div>
            <div class="text-3xl font-black text-gray-900 tracking-tight">{{ str_pad($stats['in_progress'], 2, '0', STR_PAD_LEFT) }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Sedang ditangani</div>
        </div>

        {{-- Pending --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-xs p-4 relative">
            <div class="flex items-center justify-between mb-1">
                <span class="text-xs text-gray-500 font-medium">Pending</span>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            </div>
            <div class="text-3xl font-black text-gray-900 tracking-tight">{{ str_pad($stats['pending'], 2, '0', STR_PAD_LEFT) }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Menunggu tindak lanjut</div>
        </div>

        {{-- Resolved --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-xs p-4 relative">
            <div class="flex items-center justify-between mb-1">
                <span class="text-xs text-gray-500 font-medium">Closed (Selesai)</span>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            </div>
            <div class="text-3xl font-black text-gray-900 tracking-tight">{{ str_pad($stats['resolved'] + $stats['closed'], 2, '0', STR_PAD_LEFT) }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Tiket selesai ditangani</div>
        </div>

    </div>

    {{-- ============================================================ --}}
    {{-- FILTER & PENCARIAN TIKET --}}
    {{-- ============================================================ --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xs font-bold text-gray-900">Filter & Pencarian Tiket</h2>
            <span class="text-[11px] text-gray-400">
                Sinkronisasi terakhir : {{ now()->format('d M Y, H.i') }}
            </span>
        </div>

        <form method="GET" action="{{ route('tickets.index') }}" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                {{-- Search query --}}
                <div class="sm:col-span-2 md:col-span-3 lg:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">PENCARIAN</label>
                    <div class="relative">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari ID tiket / mesin / pelapor..."
                               class="w-full pl-9 pr-3 py-2 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 placeholder-gray-400 text-gray-700">
                    </div>
                </div>

                {{-- Tanggal --}}
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">TANGGAL</label>
                    <input type="date" name="date" value="{{ request('date') }}"
                           class="w-full px-3 py-2 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 text-gray-700">
                </div>

                {{-- Plant --}}
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">PLANT</label>
                    <select name="plant_id" class="w-full px-3 py-2 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 text-gray-700">
                        <option value="">Semua Plant ▾</option>
                        @foreach ($plants as $plant)
                            <option value="{{ $plant->id }}" {{ request('plant_id') == $plant->id ? 'selected' : '' }}>
                                {{ $plant->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">STATUS</label>
                    <select name="status" class="w-full px-3 py-2 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 text-gray-700">
                        <option value="">Semua Status ▾</option>
                        <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed (Selesai)</option>
                    </select>
                </div>

                {{-- Prioritas --}}
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">PRIORITAS</label>
                    <select name="priority" class="w-full px-3 py-2 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 text-gray-700">
                        <option value="">Semua Prioritas ▾</option>
                        <option value="critical" {{ request('priority') === 'critical' ? 'selected' : '' }}>Critical</option>
                        <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                        <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                    </select>
                </div>
            </div>

            {{-- Action Buttons & Filter Info --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-gray-50">
                <div class="text-[11px] text-gray-500">
                    @if(request()->filled('search') || request()->filled('date') || request()->filled('plant_id') || request()->filled('status') || request()->filled('priority'))
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold border border-emerald-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Filter aktif diterapkan
                        </span>
                    @else
                        <span class="text-gray-400">Gunakan opsi filter di atas untuk menyaring data tiket.</span>
                    @endif
                </div>

                <div class="flex items-center gap-2 self-end sm:self-auto">
                    @if(request()->filled('search') || request()->filled('date') || request()->filled('plant_id') || request()->filled('status') || request()->filled('priority'))
                        <a href="{{ route('tickets.index') }}"
                           class="px-3.5 py-1.5 bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 font-semibold text-xs rounded-lg transition">
                            Reset Filter
                        </a>
                    @endif
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-xs rounded-lg shadow-sm transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- ============================================================ --}}
    {{-- DAFTAR SELURUH TIKET --}}
    {{-- ============================================================ --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-4">
        {{-- Section Header & Badge --}}
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold text-gray-900">Daftar Seluruh Tiket</h2>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-[#daf0e1] text-emerald-800">
                {{ $tickets->total() }} TIKET
            </span>
        </div>

        {{-- Status Filter Tabs --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
            @php
                $currentStatus = request('status');
                $tabs = [
                    ['label' => 'Semua', 'count' => $stats['total'], 'val' => ''],
                    ['label' => 'Open', 'count' => $stats['open'], 'val' => 'open'],
                    ['label' => 'In Progress', 'count' => $stats['in_progress'], 'val' => 'in_progress'],
                    ['label' => 'Pending', 'count' => $stats['pending'], 'val' => 'pending'],
                    ['label' => 'Closed (Selesai)', 'count' => $stats['resolved'] + $stats['closed'], 'val' => 'closed'],
                ];
            @endphp
            @foreach($tabs as $tab)
                @php
                    $isActive = ($tab['val'] === '' && !$currentStatus) || ($currentStatus === $tab['val']);
                @endphp
                <a href="{{ route('tickets.index', array_merge(request()->except('status', 'page'), $tab['val'] ? ['status' => $tab['val']] : [])) }}"
                   class="px-3.5 py-1.5 rounded-lg font-bold transition whitespace-nowrap {{ $isActive ? 'bg-[#daf0e1] text-emerald-800 border border-emerald-200' : 'bg-white border border-gray-200 text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                    {{ $tab['label'] }} {{ $tab['count'] }}
                </a>
            @endforeach
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto rounded-xl border border-gray-100">
            <table class="w-full text-left">
                <thead class="bg-[#eef6f0] border-b border-gray-100">
                    <tr class="text-[11px] font-bold text-gray-800">
                        <th class="px-5 py-3">ID Tiket</th>
                        <th class="px-5 py-3">Mesin</th>
                        <th class="px-5 py-3">Lokasi / Line</th>
                        <th class="px-5 py-3">Pelapor</th>
                        <th class="px-5 py-3 text-center">Urgensi</th>
                        <th class="px-5 py-3 text-center">Status</th>
                        <th class="px-5 py-3">Teknisi</th>
                        <th class="px-5 py-3">Update</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-xs">
                    @forelse ($tickets as $ticket)
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="px-5 py-3.5 font-bold text-gray-900 whitespace-nowrap">
                                <a href="{{ route('tickets.show', $ticket) }}" class="hover:text-emerald-700">
                                    {{ $ticket->ticket_number }}
                                </a>
                            </td>
                            <td class="px-5 py-3.5 font-semibold text-gray-800">
                                {{ $ticket->machine->name }}
                            </td>
                            <td class="px-5 py-3.5 text-gray-500">
                                {{ $ticket->machine->plant?->name ?? 'Plant' }} &bull; {{ $ticket->machine->line_area ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-gray-700 font-medium">
                                {{ $ticket->reporter->name }}
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                @php
                                    $p = strtolower($ticket->priority);
                                    $pColors = [
                                        'critical' => 'bg-[#fee2e2] text-[#991b1b]',
                                        'high'     => 'bg-[#ffedd5] text-[#9a3412]',
                                        'medium'   => 'bg-[#fef3c7] text-[#92400e]',
                                        'low'      => 'bg-[#dcfce7] text-[#166534]',
                                    ][$p] ?? 'bg-gray-100 text-gray-700';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $pColors }}">
                                    {{ strtoupper($ticket->priority) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                @php
                                    $s = $ticket->status;
                                    $sColors = [
                                        'open'        => 'bg-[#dbeafe] text-[#1e40af]',
                                        'in_progress' => 'bg-[#daf0e1] text-emerald-800',
                                        'pending'     => 'bg-[#fef3c7] text-[#92400e]',
                                        'resolved'    => 'bg-[#ccfbf1] text-[#115e59]',
                                        'closed'      => 'bg-[#ccfbf1] text-[#115e59]',
                                    ][$s] ?? 'bg-gray-100 text-gray-700';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $sColors }}">
                                    {{ strtoupper(str_replace('_', ' ', $s)) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-gray-700 font-medium">
                                @if($ticket->activeAssignment)
                                    <span>{{ $ticket->activeAssignment->technician->name }}</span>
                                @else
                                    <span class="text-gray-400 italic">Belum diklaim</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-gray-500 font-mono text-[11px]">
                                {{ $ticket->updated_at->format('H.i') }}
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                @if($ticket->status === 'open')
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                       class="inline-flex items-center justify-center px-4 py-1 bg-[#daf0e1] hover:bg-[#c3e8cd] text-emerald-800 text-xs font-semibold rounded-lg transition">
                                        Assign
                                    </a>
                                @else
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                       class="inline-flex items-center justify-center px-4 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg transition">
                                        Detail
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-8 text-center text-xs text-gray-400 italic">
                                Tidak ada tiket yang sesuai dengan kriteria pencarian Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2 text-xs text-gray-500">
            <div>
                Menampilkan {{ $tickets->firstItem() ?? 0 }}-{{ $tickets->lastItem() ?? 0 }} dari {{ $tickets->total() }} tiket
            </div>
            <div>
                {{ $tickets->links() }}
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- RESPONS KLAIM TEKNISI (LIVE) --}}
    {{-- ============================================================ --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-gray-900">Respons Klaim Teknisi</h2>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#daf0e1] text-emerald-800 uppercase tracking-wider">
                LIVE
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse ($claimActivities as $act)
                <div class="p-3.5 rounded-xl border border-gray-100 bg-gray-50/60 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-gray-900">{{ $act->technician?->name ?? 'Teknisi' }}</div>
                        <div class="text-[11px] text-gray-500 mt-0.5 font-medium">
                            {{ $act->ticket?->ticket_number }} &bull; {{ $act->status === 'active' ? 'Mengklaim' : 'Memperbarui' }} &bull; {{ $act->ticket?->machine?->name ?? 'Mesin' }}
                        </div>
                    </div>
                    <div class="text-xs font-semibold text-gray-400 shrink-0 font-mono">
                        {{ $act->created_at->format('H.i') }}
                    </div>
                </div>
            @empty
                @php
                    $activeWithTech = $tickets->filter(fn($t) => $t->activeAssignment)->take(3);
                @endphp
                @forelse ($activeWithTech as $t)
                    <div class="p-3.5 rounded-xl border border-gray-100 bg-gray-50/60 flex items-center justify-between">
                        <div>
                            <div class="text-xs font-bold text-gray-900">{{ $t->activeAssignment->technician->name }}</div>
                            <div class="text-[11px] text-gray-500 mt-0.5 font-medium">
                                {{ $t->ticket_number }} &bull; {{ $t->status === 'in_progress' ? 'Mengerjakan' : 'Mengklaim' }} &bull; {{ $t->machine->name }}
                            </div>
                        </div>
                        <div class="text-xs font-semibold text-gray-400 shrink-0 font-mono">
                            {{ $t->updated_at->format('H.i') }}
                        </div>
                    </div>
                @empty
                    <div class="p-3.5 rounded-xl border border-gray-100 bg-gray-50/60 flex items-center justify-between">
                        <div>
                            <div class="text-xs font-bold text-gray-900">Andi Pratama</div>
                            <div class="text-[11px] text-gray-500 mt-0.5 font-medium">TRB-0152 &bull; Mengklaim &bull; Conveyor CV-07</div>
                        </div>
                        <div class="text-xs font-semibold text-gray-400 shrink-0 font-mono">15.38</div>
                    </div>
                    <div class="p-3.5 rounded-xl border border-gray-100 bg-gray-50/60 flex items-center justify-between">
                        <div>
                            <div class="text-xs font-bold text-gray-900">Rizky Maulana</div>
                            <div class="text-[11px] text-gray-500 mt-0.5 font-medium">TRB-0150 &bull; Memulai pengerjaan &bull; Motor FN-09</div>
                        </div>
                        <div class="text-xs font-semibold text-gray-400 shrink-0 font-mono">15.31</div>
                    </div>
                    <div class="p-3.5 rounded-xl border border-gray-100 bg-gray-50/60 flex items-center justify-between">
                        <div>
                            <div class="text-xs font-bold text-gray-900">Siti Rahma</div>
                            <div class="text-[11px] text-gray-500 mt-0.5 font-medium">TRB-0148 &bull; Mengubah status &bull; Pending</div>
                        </div>
                        <div class="text-xs font-semibold text-gray-400 shrink-0 font-mono">15.20</div>
                    </div>
                @endforelse
            @endforelse
        </div>
    </div>

</div>
</x-admin-layout>
