<x-admin-layout title="Manajemen Data Master">
    <div class="p-4 sm:p-5 lg:p-6 pb-12 space-y-4 lg:space-y-6">

        {{-- ============================================================ --}}
        {{-- PAGE HEADER & ACTION BUTTON --}}
        {{-- ============================================================ --}}
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-black text-gray-900 tracking-tight">Manajemen Data Master</h1>
                <p class="text-xs text-gray-500 mt-0.5">Kelola aset mesin, status operasional, akun operator, dan teknisi R&M.</p>
            </div>
            <div class="flex items-center space-x-3 shrink-0">
                <span class="inline-flex items-center text-[11px] font-bold text-gray-600">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                    LIVE SYNC
                </span>

                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" type="button"
                            class="inline-flex items-center px-4 py-2 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-lg shadow-sm transition">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        Tambah Data
                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <div x-show="open" @click.away="open = false" x-cloak
                         class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-lg border border-gray-100 py-1.5 z-50 text-xs">
                        <a href="{{ route('machines.create') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 font-medium">
                            + Tambah Mesin Baru
                        </a>
                        <a href="{{ route('users.create') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 font-medium">
                            + Tambah Pengguna / Teknisi
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- TAB SWITCHER NAVIGATION --}}
        {{-- ============================================================ --}}
        <div class="bg-white rounded-xl border border-gray-200/80 p-1 flex items-center space-x-1 max-w-lg shadow-xs">
            <a href="{{ route('machines.index') }}"
               class="flex-1 text-center py-2 px-4 rounded-lg text-xs font-bold bg-[#eaf4ed] text-emerald-800 shadow-xs transition">
                Data Mesin
            </a>
            <a href="{{ route('users.index') }}"
               class="flex-1 text-center py-2 px-4 rounded-lg text-xs font-semibold text-gray-500 hover:text-gray-900 transition">
                Data Pengguna
            </a>
            <a href="{{ route('users.index', ['role' => 'technician']) }}"
               class="flex-1 text-center py-2 px-4 rounded-lg text-xs font-semibold text-gray-500 hover:text-gray-900 transition">
                Data Teknisi R&M
            </a>
        </div>

        {{-- ============================================================ --}}
        {{-- PANEL 1: DATA MESIN --}}
        {{-- ============================================================ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-4">
            {{-- Panel Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-gray-900">Data Mesin</h2>
                    <p class="text-[11px] text-gray-400 mt-0.5">Daftar aset dan status kesiapan operasional</p>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <a href="{{ route('machines.create') }}"
                       class="inline-flex items-center px-3.5 py-1.5 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-lg shadow-xs transition">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        Tambah Mesin
                    </a>

                    <form method="GET" action="{{ route('machines.index') }}" class="relative">
                        <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari ID / nama mesin..."
                               class="pl-8 pr-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 w-56 bg-white placeholder-gray-400">
                    </form>
                </div>
            </div>

            {{-- Table Data Mesin --}}
            <div class="overflow-x-auto rounded-xl border border-gray-100">
                <table class="w-full text-left">
                    <thead class="bg-[#eef6f0] border-b border-gray-100">
                        <tr class="text-[11px] font-bold text-gray-800">
                            <th class="px-5 py-3">ID Mesin</th>
                            <th class="px-5 py-3">Nama Mesin</th>
                            <th class="px-5 py-3">Plant</th>
                            <th class="px-5 py-3">Lokasi</th>
                            <th class="px-5 py-3 text-center">Status Operasional</th>
                            <th class="px-5 py-3 text-center">QR Code</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-xs">
                        @forelse ($machines as $mc)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-5 py-3.5 font-bold text-gray-900 whitespace-nowrap">{{ $mc->asset_code }}</td>
                                <td class="px-5 py-3.5 font-medium text-gray-900">{{ $mc->name }}</td>
                                <td class="px-5 py-3.5 text-gray-600">{{ $mc->plant->name ?? 'Plant 2 Bandung' }}</td>
                                <td class="px-5 py-3.5 text-gray-600">{{ $mc->line_area ?? ($mc->specific_location ?? 'Produksi 1') }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    @if($mc->status === 'operational')
                                        <span class="inline-flex items-center px-4 py-1 rounded-full text-[10px] font-bold bg-[#daf0e1] text-emerald-800 uppercase">
                                            AKTIF
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-4 py-1 rounded-full text-[10px] font-bold bg-[#e9ecef] text-gray-600 uppercase">
                                            NONAKTIF
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <a href="{{ route('machines.print-qr', $mc) }}" target="_blank"
                                       class="inline-flex items-center justify-center px-4 py-1 bg-[#eaf4ed] hover:bg-[#d8ecdc] text-emerald-800 text-xs font-semibold rounded-lg transition">
                                        Cetak QR
                                    </a>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <a href="{{ route('machines.edit', $mc) }}"
                                       class="inline-flex items-center justify-center px-4 py-1 bg-[#eaf4ed] hover:bg-[#d8ecdc] text-emerald-800 text-xs font-semibold rounded-lg transition">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-xs text-gray-400 italic">
                                    Tidak ada data mesin yang sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Footer Pagination --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pt-1">
                <span class="text-[11px] text-gray-400">
                    Menampilkan {{ $machines->firstItem() ?? 0 }} dari {{ $machines->total() }} mesin terdaftar
                </span>
                <div>
                    {{ $machines->links() }}
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- PANEL 2: DATA TEKNISI R&M --}}
        {{-- ============================================================ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-4">
            {{-- Panel Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-gray-900">Data Teknisi R&M</h2>
                    <p class="text-[11px] text-gray-400 mt-0.5">Kelola akun pelapor, operator, dan teknisi pemeliharaan</p>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <a href="{{ route('users.create') }}"
                       class="inline-flex items-center px-3.5 py-1.5 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-lg shadow-xs transition">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        Tambah Pengguna
                    </a>

                    <form method="GET" action="{{ route('machines.index') }}" class="relative">
                        <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="search_user" value="{{ request('search_user') }}"
                               placeholder="Cari nama / NIK..."
                               class="pl-8 pr-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 w-52 bg-white placeholder-gray-400">
                    </form>
                </div>
            </div>

            {{-- Table Data Teknisi --}}
            <div class="overflow-x-auto rounded-xl border border-gray-100">
                <table class="w-full text-left">
                    <thead class="bg-[#eef6f0] border-b border-gray-100">
                        <tr class="text-[11px] font-bold text-gray-800">
                            <th class="px-5 py-3">Nama Pengguna</th>
                            <th class="px-5 py-3">NIK / ID</th>
                            <th class="px-5 py-3">Departemen</th>
                            <th class="px-5 py-3">Plant</th>
                            <th class="px-5 py-3 text-center">Status Akun</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-xs">
                        @forelse ($technicians as $tech)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-5 py-3.5 font-bold text-gray-800">{{ $tech->name }}</td>
                                <td class="px-5 py-3.5 text-gray-500 font-mono text-[11px]">{{ $tech->nik ?? ($tech->username ? '@' . $tech->username : '-') }}</td>
                                <td class="px-5 py-3.5 text-gray-600">{{ $tech->department?->name ?? 'Maintenance' }}</td>
                                <td class="px-5 py-3.5 text-gray-600">{{ $tech->plant?->name ?? 'Plant 2 Bandung' }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    @if($tech->is_active)
                                        <span class="inline-flex items-center px-4 py-1 rounded-full text-[10px] font-bold bg-[#daf0e1] text-emerald-800 uppercase">
                                            AKTIF
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-4 py-1 rounded-full text-[10px] font-bold bg-[#e9ecef] text-gray-600 uppercase">
                                            NONAKTIF
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <a href="{{ route('users.edit', $tech) }}"
                                       class="inline-flex items-center justify-center px-4 py-1 bg-[#eaf4ed] hover:bg-[#d8ecdc] text-emerald-800 text-xs font-semibold rounded-lg transition">
                                        Kelola
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-xs text-gray-400 italic">
                                    Tidak ada data pengguna / teknisi yang sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-admin-layout>
