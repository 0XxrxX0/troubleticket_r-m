<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Manajemen Data Mesin & Aset</h1>
                <p class="text-xs text-gray-500 mt-1">SIMWT PT Mada Wikri Tunggal &bull; Master aset mesin pabrik, status operasional, dan QR Code</p>
            </div>
            @if(Auth::user()->isAdmin())
                <div class="mt-4 sm:mt-0">
                    <a href="{{ route('machines.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        + Tambah Mesin Baru
                    </a>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Search & Filter -->
        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-xs">
            <form method="GET" action="{{ route('machines.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Cari Nama / Kode Aset / Line</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik kata kunci pencarian..." class="w-full text-xs rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Plant Lokasi</label>
                    <select name="plant_id" class="w-full text-xs rounded-lg border-gray-300">
                        <option value="">-- Semua Plant --</option>
                        @foreach ($plants as $plant)
                            <option value="{{ $plant->id }}" {{ request('plant_id') == $plant->id ? 'selected' : '' }}>{{ $plant->code }} - {{ $plant->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Status Mesin</label>
                    <select name="status" class="w-full text-xs rounded-lg border-gray-300">
                        <option value="">-- Semua Status --</option>
                        <option value="operational" {{ request('status') === 'operational' ? 'selected' : '' }}>Operational</option>
                        <option value="under_maintenance" {{ request('status') === 'under_maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                        <option value="breakdown" {{ request('status') === 'breakdown' ? 'selected' : '' }}>Breakdown</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive (Nonaktif)</option>
                    </select>
                </div>

                <div class="sm:col-span-4 flex justify-end space-x-2 pt-2 border-t border-gray-100">
                    <a href="{{ route('machines.index') }}" class="px-3 py-1.5 text-xs text-gray-500">Reset</a>
                    <button type="submit" class="px-4 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-lg shadow-xs">
                        Filter Mesin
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
                            <th class="px-6 py-3">Kode Aset</th>
                            <th class="px-6 py-3">Nama Mesin</th>
                            <th class="px-6 py-3">Plant & Lokasi Lini</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Trouble Aktif</th>
                            <th class="px-6 py-3 text-right">Label QR</th>
                            @if(Auth::user()->isAdmin())
                                <th class="px-6 py-3 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($machines as $mc)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="px-6 py-4 font-bold text-gray-900">{{ $mc->asset_code }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-900">
                                    {{ $mc->name }}
                                    <div class="text-[11px] text-gray-400 font-normal">{{ $mc->category ?? 'General Equipment' }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div class="font-medium text-gray-800">{{ $mc->plant->name }}</div>
                                    <div class="text-gray-500">{{ $mc->line_area ?? '-' }} &bull; {{ $mc->specific_location ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold
                                        @if($mc->status === 'operational') bg-emerald-100 text-emerald-800
                                        @elseif($mc->status === 'under_maintenance') bg-amber-100 text-amber-800
                                        @elseif($mc->status === 'breakdown') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-600 @endif">
                                        {{ strtoupper(str_replace('_', ' ', $mc->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    @if ($mc->active_tickets_count > 0)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                            {{ $mc->active_tickets_count }} Tiket Aktif
                                        </span>
                                    @else
                                        <span class="text-emerald-700 font-medium">Normal (0)</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('machines.print-qr', $mc) }}" target="_blank" class="inline-flex items-center px-2.5 py-1.5 bg-gray-100 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 text-xs font-semibold rounded-lg transition">
                                        <svg class="w-3.5 h-3.5 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                        Cetak QR
                                    </a>
                                </td>
                                @if(Auth::user()->isAdmin())
                                    <td class="px-6 py-4 text-right whitespace-nowrap space-x-1">
                                        <a href="{{ route('machines.edit', $mc) }}" class="text-xs text-blue-600 hover:underline">Edit</a>
                                        <span class="text-gray-300">|</span>
                                        <form method="POST" action="{{ route('machines.toggle-status', $mc) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="text-xs {{ $mc->status === 'inactive' ? 'text-emerald-600' : 'text-gray-500' }} hover:underline">
                                                {{ $mc->status === 'inactive' ? 'Aktifkan' : 'Nonaktifkan' }}
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                                    Belum ada data mesin yang tersimpan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-100">
                {{ $machines->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
