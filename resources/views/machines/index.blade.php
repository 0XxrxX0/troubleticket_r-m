<x-admin-layout title="Manajemen Data Master">
    @php
        $specializationMap = [
            'Mechanical' => 'Mechanical',
            'Electrical' => 'Electrical',
            'Instrumentation' => 'Instrumentation',
            'Hydraulic & Pneumatic' => 'Hydraulic',
            'Automation & PLC' => 'Automation',
            'Utility' => 'Utility',
        ];
        $specKeys = array_keys($specializationMap);
        $activeTab = $tab ?? request('tab', 'mesin');
    @endphp

    <div class="p-4 sm:p-5 lg:p-6 pb-12 space-y-4 lg:space-y-6" x-data="{ activeTab: '{{ $activeTab }}' }">

        {{-- ============================================================ --}}
        {{-- PAGE HEADER & ACTION BUTTON --}}
        {{-- ============================================================ --}}
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-black text-gray-900 tracking-tight">Manajemen Data Master</h1>
                <p class="text-xs text-gray-500 mt-0.5">Kelola aset mesin, status operasional, akun operator, dan teknisi R&amp;M.</p>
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
                         class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-gray-100 py-1.5 z-50 text-xs">
                        <a href="{{ route('machines.create') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 font-medium">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2.5"></span>
                            Tambah Mesin Baru
                        </a>
                        <a href="{{ route('users.create', ['role' => 'operator']) }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 font-medium">
                            <span class="w-2 h-2 rounded-full bg-blue-500 mr-2.5"></span>
                            Tambah Akun Pengguna / Operator
                        </a>
                        <a href="{{ route('users.create', ['role' => 'technician']) }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 font-medium">
                            <span class="w-2 h-2 rounded-full bg-amber-500 mr-2.5"></span>
                            Tambah Akun Teknisi R&amp;M
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- TAB SWITCHER NAVIGATION --}}
        {{-- ============================================================ --}}
        <div class="bg-white rounded-xl border border-gray-200/80 p-1 flex items-center space-x-1 max-w-lg shadow-xs">
            <button type="button"
               @click="activeTab = 'mesin'; history.replaceState(null, '', '{{ route('machines.index') }}?tab=mesin')"
               :class="activeTab === 'mesin' ? 'bg-[#eaf4ed] text-emerald-800 font-bold shadow-xs' : 'text-gray-500 hover:text-gray-900 font-semibold'"
               class="flex-1 text-center py-2 px-3 sm:px-4 rounded-lg text-xs transition cursor-pointer">
                Data Mesin
            </button>
            <button type="button"
               @click="activeTab = 'pengguna'; history.replaceState(null, '', '{{ route('machines.index') }}?tab=pengguna')"
               :class="activeTab === 'pengguna' ? 'bg-[#eaf4ed] text-emerald-800 font-bold shadow-xs' : 'text-gray-500 hover:text-gray-900 font-semibold'"
               class="flex-1 text-center py-2 px-3 sm:px-4 rounded-lg text-xs transition cursor-pointer">
                Data Pengguna
            </button>
            <button type="button"
               @click="activeTab = 'teknisi'; history.replaceState(null, '', '{{ route('machines.index') }}?tab=teknisi')"
               :class="activeTab === 'teknisi' ? 'bg-[#eaf4ed] text-emerald-800 font-bold shadow-xs' : 'text-gray-500 hover:text-gray-900 font-semibold'"
               class="flex-1 text-center py-2 px-3 sm:px-4 rounded-lg text-xs transition cursor-pointer">
                Data Teknisi R&amp;M
            </button>
        </div>

        {{-- ============================================================ --}}
        {{-- TAB 1: DATA MESIN --}}
        {{-- ============================================================ --}}
        <div x-show="activeTab === 'mesin'" x-cloak class="space-y-4">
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

                        <form method="GET" action="{{ route('machines.index') }}" class="flex items-center gap-2 flex-wrap">
                            <input type="hidden" name="tab" value="mesin">
                            <div class="relative">
                                <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input type="text" name="search" value="{{ request('tab') === 'mesin' ? request('search') : '' }}"
                                       placeholder="Cari ID / nama mesin..."
                                       class="pl-8 pr-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 w-48 sm:w-56 bg-white placeholder-gray-400">
                            </div>

                            <select name="plant_id" onchange="this.form.submit()" class="py-1.5 px-2.5 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 bg-white text-gray-700">
                                <option value="">Semua Plant ▾</option>
                                @foreach($plants as $p)
                                    <option value="{{ $p->id }}" {{ (request('tab') === 'mesin' && request('plant_id') == $p->id) ? 'selected' : '' }}>{{ $p->name }}</option>
                                @endforeach
                            </select>

                            @if(request('tab') === 'mesin' && (request('search') || request('plant_id') || request('status')))
                                <a href="{{ route('machines.index', ['tab' => 'mesin']) }}" class="text-xs text-gray-400 hover:text-gray-600 px-1 py-1">
                                    &times; Reset
                                </a>
                            @endif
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
        </div>

        {{-- ============================================================ --}}
        {{-- TAB 2: DATA PENGGUNA --}}
        {{-- ============================================================ --}}
        <div x-show="activeTab === 'pengguna'" x-cloak class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-4">
                {{-- Panel Header --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">Data Pengguna</h2>
                        <p class="text-[11px] text-gray-400 mt-0.5">Kelola akun operator pelapor kerusakan dan akun staf (Akun User / Operator)</p>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <a href="{{ route('users.create', ['role' => 'operator']) }}"
                           class="inline-flex items-center px-3.5 py-1.5 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-lg shadow-xs transition">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            Tambah Pengguna
                        </a>

                        <form method="GET" action="{{ route('machines.index') }}" class="flex items-center gap-2 flex-wrap">
                            <input type="hidden" name="tab" value="pengguna">
                            <div class="relative">
                                <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input type="text" name="search_user" value="{{ request('search_user') ?? (request('tab') === 'pengguna' ? request('search') : '') }}"
                                       placeholder="Cari nama / NIK / username..."
                                       class="pl-8 pr-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 w-48 sm:w-56 bg-white placeholder-gray-400">
                            </div>

                            <select name="user_role" onchange="this.form.submit()" class="py-1.5 px-2.5 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 bg-white text-gray-700">
                                <option value="">Semua Role ▾</option>
                                <option value="operator" {{ request('user_role') === 'operator' || request('role') === 'operator' ? 'selected' : '' }}>Operator</option>
                                <option value="admin" {{ request('user_role') === 'admin' || request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                            </select>

                            <select name="user_plant_id" onchange="this.form.submit()" class="py-1.5 px-2.5 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 bg-white text-gray-700">
                                <option value="">Semua Plant ▾</option>
                                @foreach($plants as $p)
                                    <option value="{{ $p->id }}" {{ (request('user_plant_id') == $p->id) ? 'selected' : '' }}>{{ $p->name }}</option>
                                @endforeach
                            </select>

                            @if(request('search_user') || request('user_role') || request('user_plant_id'))
                                <a href="{{ route('machines.index', ['tab' => 'pengguna']) }}" class="text-xs text-gray-400 hover:text-gray-600 px-1 py-1">
                                    &times; Reset
                                </a>
                            @endif
                        </form>
                    </div>
                </div>

                {{-- Table Data Pengguna --}}
                <div class="overflow-x-auto rounded-xl border border-gray-100">
                    <table class="w-full text-left">
                        <thead class="bg-[#eef6f0] border-b border-gray-100">
                            <tr class="text-[11px] font-bold text-gray-800">
                                <th class="px-5 py-3">Nama Pengguna</th>
                                <th class="px-5 py-3">NIK / Username</th>
                                <th class="px-5 py-3">Peran / Role</th>
                                <th class="px-5 py-3">Departemen</th>
                                <th class="px-5 py-3">Plant</th>
                                <th class="px-5 py-3">Email / Kontak</th>
                                <th class="px-5 py-3 text-center">Status Akun</th>
                                <th class="px-5 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-xs">
                            @forelse ($operators as $op)
                                <tr class="hover:bg-gray-50/60 transition">
                                    <td class="px-5 py-3.5 font-bold text-gray-800">{{ $op->name }}</td>
                                    <td class="px-5 py-3.5 text-gray-500 font-mono text-[11px]">{{ $op->nik ?? ($op->username ? '@' . $op->username : '-') }}</td>
                                    <td class="px-5 py-3.5">
                                        @if($op->role === 'admin')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                                ADMIN
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                                OPERATOR
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-gray-600">{{ $op->department?->name ?? 'Produksi' }}</td>
                                    <td class="px-5 py-3.5 text-gray-600">{{ $op->plant?->name ?? 'Plant 2 Bandung' }}</td>
                                    <td class="px-5 py-3.5 text-gray-500 text-[11px]">{{ $op->email }}</td>
                                    <td class="px-5 py-3.5 text-center">
                                        @if($op->is_active)
                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[10px] font-bold bg-[#daf0e1] text-emerald-800 uppercase">
                                                AKTIF
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[10px] font-bold bg-[#e9ecef] text-gray-600 uppercase">
                                                NONAKTIF
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-center">
                                        <a href="{{ route('users.edit', $op) }}"
                                           class="inline-flex items-center justify-center px-4 py-1 bg-[#eaf4ed] hover:bg-[#d8ecdc] text-emerald-800 text-xs font-semibold rounded-lg transition">
                                            Kelola
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-8 text-center text-xs text-gray-400 italic">
                                        Tidak ada akun pengguna yang sesuai dengan kriteria filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Footer Info --}}
                <div class="pt-1">
                    <span class="text-[11px] text-gray-400">
                        Menampilkan {{ $operators->count() }} akun pengguna &amp; operator terdaftar
                    </span>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- TAB 3: DATA TEKNISI R&M --}}
        {{-- ============================================================ --}}
        <div x-show="activeTab === 'teknisi'" x-cloak class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-4">
                {{-- Panel Header --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">Data Teknisi R&amp;M</h2>
                        <p class="text-[11px] text-gray-400 mt-0.5">Daftar personel teknisi Repair &amp; Maintenance yang menangani perbaikan (Akun Teknisi R&amp;M)</p>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <a href="{{ route('users.create', ['role' => 'technician']) }}"
                           class="inline-flex items-center px-3.5 py-1.5 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-lg shadow-xs transition">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            Tambah Teknisi
                        </a>

                        <form method="GET" action="{{ route('machines.index') }}" class="flex items-center gap-2 flex-wrap">
                            <input type="hidden" name="tab" value="teknisi">
                            <div class="relative">
                                <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input type="text" name="search_tech" value="{{ request('search_tech') ?? (request('tab') === 'teknisi' ? request('search') : '') }}"
                                       placeholder="Cari nama teknisi / NIK..."
                                       class="pl-8 pr-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 w-48 sm:w-56 bg-white placeholder-gray-400">
                            </div>

                            <select name="tech_plant_id" onchange="this.form.submit()" class="py-1.5 px-2.5 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 bg-white text-gray-700">
                                <option value="">Semua Plant ▾</option>
                                @foreach($plants as $p)
                                    <option value="{{ $p->id }}" {{ (request('tech_plant_id') == $p->id) ? 'selected' : '' }}>{{ $p->name }}</option>
                                @endforeach
                            </select>

                            @if(request('search_tech') || request('tech_plant_id'))
                                <a href="{{ route('machines.index', ['tab' => 'teknisi']) }}" class="text-xs text-gray-400 hover:text-gray-600 px-1 py-1">
                                    &times; Reset
                                </a>
                            @endif
                        </form>
                    </div>
                </div>

                {{-- Table Data Teknisi --}}
                <div class="overflow-x-auto rounded-xl border border-gray-100">
                    <table class="w-full text-left">
                        <thead class="bg-[#eef6f0] border-b border-gray-100">
                            <tr class="text-[11px] font-bold text-gray-800">
                                <th class="px-5 py-3">Nama Teknisi</th>
                                <th class="px-5 py-3">NIK / Username</th>
                                <th class="px-5 py-3">Departemen</th>
                                <th class="px-5 py-3">Keahlian</th>
                                <th class="px-5 py-3">Plant</th>
                                <th class="px-5 py-3">Kontak</th>
                                <th class="px-5 py-3 text-center">Status Akun</th>
                                <th class="px-5 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-xs">
                            @forelse ($technicians as $tech)
                                @php
                                    $spec = $specKeys[$tech->id % count($specKeys)];
                                @endphp
                                <tr class="hover:bg-gray-50/60 transition">
                                    <td class="px-5 py-3.5 font-bold text-gray-800">{{ $tech->name }}</td>
                                    <td class="px-5 py-3.5 text-gray-500 font-mono text-[11px]">{{ $tech->nik ?? ($tech->username ? '@' . $tech->username : '-') }}</td>
                                    <td class="px-5 py-3.5 text-gray-600">{{ $tech->department?->name ?? 'Maintenance' }}</td>
                                    <td class="px-5 py-3.5 text-gray-700 font-medium">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-100">
                                            {{ $spec }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-gray-600">{{ $tech->plant?->name ?? 'Plant 2 Bandung' }}</td>
                                    <td class="px-5 py-3.5 text-gray-500 font-mono text-[11px]">{{ $tech->phone ?? $tech->email }}</td>
                                    <td class="px-5 py-3.5 text-center">
                                        @if($tech->is_active)
                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[10px] font-bold bg-[#daf0e1] text-emerald-800 uppercase">
                                                AKTIF
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[10px] font-bold bg-[#e9ecef] text-gray-600 uppercase">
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
                                    <td colspan="8" class="px-5 py-8 text-center text-xs text-gray-400 italic">
                                        Tidak ada akun teknisi yang sesuai dengan kriteria filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Footer Info --}}
                <div class="pt-1">
                    <span class="text-[11px] text-gray-400">
                        Menampilkan {{ $technicians->count() }} personel teknisi terdaftar
                    </span>
                </div>
            </div>
        </div>

    </div>
</x-admin-layout>
