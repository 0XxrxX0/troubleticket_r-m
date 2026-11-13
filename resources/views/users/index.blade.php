<x-admin-layout title="Pengguna & Teknisi">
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
    @endphp

    <div class="p-4 sm:p-5 lg:p-6 pb-12 space-y-4 lg:space-y-6">

        {{-- ============================================================ --}}
        {{-- PAGE HEADER & ACTION BUTTON --}}
        {{-- ============================================================ --}}
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-black text-gray-900 tracking-tight">Pengguna & Teknisi</h1>
                <p class="text-xs text-gray-500 mt-0.5">Kelola akun operator sebagai pelapor dan teknisi R&M yang menangani perbaikan.</p>
            </div>
            <div class="flex items-center space-x-3 shrink-0">
                <span class="inline-flex items-center text-[11px] font-bold text-gray-600">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                    LIVE SYNC
                </span>
                <a href="{{ route('users.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-lg shadow-sm transition">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    Tambah Akun
                </a>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- 4 KPI CARDS --}}
        {{-- ============================================================ --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Card 1: Total Akun --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400 font-medium">Total Akun</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-3xl font-black text-gray-900 mt-1">{{ str_pad($stats['total'], 2, '0', STR_PAD_LEFT) }}</div>
                <div class="text-[11px] text-gray-400 mt-1">Seluruh akun terdaftar</div>
            </div>

            {{-- Card 2: Teknisi R&M --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400 font-medium">Teknisi R&M</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-3xl font-black text-gray-900 mt-1">{{ str_pad($stats['technicians_total'], 2, '0', STR_PAD_LEFT) }}</div>
                <div class="text-[11px] text-gray-400 mt-1">{{ $stats['technicians_active'] }} aktif &bull; {{ $stats['technicians_inactive'] }} nonaktif</div>
            </div>

            {{-- Card 3: Operator --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400 font-medium">Operator</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-3xl font-black text-gray-900 mt-1">{{ str_pad($stats['operators'], 2, '0', STR_PAD_LEFT) }}</div>
                <div class="text-[11px] text-gray-400 mt-1">Pelapor dari tiap departemen</div>
            </div>

            {{-- Card 4: Akun Nonaktif --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400 font-medium">Akun Nonaktif</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-3xl font-black text-gray-900 mt-1">{{ str_pad($stats['inactive'], 2, '0', STR_PAD_LEFT) }}</div>
                <div class="text-[11px] text-gray-400 mt-1">Perlu ditinjau admin</div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- DAFTAR AKUN: FILTER & PENCARIAN --}}
        {{-- ============================================================ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-3">
            <div class="flex items-center justify-between border-b border-gray-50 pb-2">
                <h2 class="text-xs font-bold text-gray-800 tracking-wider">Daftar Akun</h2>
                <span class="text-[11px] text-gray-400">Terakhir diperbarui : {{ now()->format('d M Y') }}</span>
            </div>

            <form method="GET" action="{{ route('users.index') }}" class="flex flex-col md:flex-row items-end gap-3 flex-wrap">
                {{-- Search --}}
                <div class="flex-1 min-w-[220px]">
                    <div class="relative">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari nama / NIK / username..."
                               class="w-full pl-9 pr-3 py-2 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 bg-white">
                    </div>
                </div>

                {{-- Role Filter --}}
                <div class="w-full sm:w-auto">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">ROLE</label>
                    <select name="role" class="w-full sm:w-36 py-2 px-3 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 bg-white text-gray-700 font-medium">
                        <option value="">Semua Role ▾</option>
                        <option value="technician" {{ request('role') === 'technician' ? 'selected' : '' }}>Teknisi R&M</option>
                        <option value="operator" {{ request('role') === 'operator' ? 'selected' : '' }}>Operator</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>

                {{-- Plant Filter --}}
                <div class="w-full sm:w-auto">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">PLANT</label>
                    <select name="plant_id" class="w-full sm:w-40 py-2 px-3 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 bg-white text-gray-700 font-medium">
                        <option value="">Semua Plant ▾</option>
                        @foreach($plants as $p)
                            <option value="{{ $p->id }}" {{ request('plant_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Status Filter --}}
                <div class="w-full sm:w-auto">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">STATUS AKUN</label>
                    <select name="status" class="w-full sm:w-36 py-2 px-3 text-xs border border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 bg-white text-gray-700 font-medium">
                        <option value="">Semua Status ▾</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2">
                    <button type="submit" class="px-6 py-2 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-xs rounded-lg shadow-xs transition">
                        Terapkan
                    </button>
                    @if(request('search') || request('role') || request('plant_id') || request('status'))
                        <a href="{{ route('users.index') }}" class="text-xs text-gray-400 hover:text-gray-600 px-2 py-2">
                            &times; Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- ============================================================ --}}
        {{-- TABLE 1: AKUN TEKNISI R&M --}}
        {{-- ============================================================ --}}
        @if(!request('role') || request('role') === 'technician')
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
                <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-gray-900">Akun Teknisi R&M</h3>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-[#eaf4ed] text-emerald-800">
                        {{ $technicians->count() }} AKUN
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50/70 border-b border-gray-100">
                            <tr class="text-[11px] font-bold text-gray-500">
                                <th class="px-5 py-3">Nama Teknisi</th>
                                <th class="px-5 py-3">NIK / Username</th>
                                <th class="px-5 py-3">Departemen</th>
                                <th class="px-5 py-3">Keahlian</th>
                                <th class="px-5 py-3">Plant</th>
                                <th class="px-5 py-3">Kontak</th>
                                <th class="px-5 py-3 text-center">Status Akun</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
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
                                    <td class="px-5 py-3.5 text-gray-600 font-medium">{{ $spec }}</td>
                                    <td class="px-5 py-3.5 text-gray-600">{{ $tech->plant?->name ?? 'Plant 2 Bandung' }}</td>
                                    <td class="px-5 py-3.5 text-gray-500 font-mono text-[11px]">{{ $tech->phone ?? $tech->email }}</td>
                                    <td class="px-5 py-3.5 text-center">
                                        @if($tech->is_active)
                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">
                                                AKTIF
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-500 border border-gray-200 uppercase">
                                                NONAKTIF
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <a href="{{ route('users.edit', $tech) }}"
                                           class="inline-flex items-center px-3 py-1 bg-emerald-50/70 hover:bg-emerald-100 text-emerald-800 text-[11px] font-semibold rounded-lg transition">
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
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- TABLE 2: AKUN USER / OPERATOR --}}
        {{-- ============================================================ --}}
        @if(!request('role') || request('role') === 'operator')
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
                <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-gray-900">Akun User / Operator</h3>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-[#eaf4ed] text-emerald-800">
                        {{ $operators->count() }} AKUN
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50/70 border-b border-gray-100">
                            <tr class="text-[11px] font-bold text-gray-500">
                                <th class="px-5 py-3">Nama Operator</th>
                                <th class="px-5 py-3">NIK / Username</th>
                                <th class="px-5 py-3">Departemen</th>
                                <th class="px-5 py-3">Plant</th>
                                <th class="px-5 py-3">Email / Kontak</th>
                                <th class="px-5 py-3 text-center">Status Akun</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-xs">
                            @forelse ($operators as $op)
                                <tr class="hover:bg-gray-50/60 transition">
                                    <td class="px-5 py-3.5 font-bold text-gray-800">{{ $op->name }}</td>
                                    <td class="px-5 py-3.5 text-gray-500 font-mono text-[11px]">{{ $op->nik ?? ($op->username ? '@' . $op->username : '-') }}</td>
                                    <td class="px-5 py-3.5 text-gray-600">{{ $op->department?->name ?? 'Produksi' }}</td>
                                    <td class="px-5 py-3.5 text-gray-600">{{ $op->plant?->name ?? 'Plant 2 Bandung' }}</td>
                                    <td class="px-5 py-3.5 text-gray-500 text-[11px]">{{ $op->email }}</td>
                                    <td class="px-5 py-3.5 text-center">
                                        @if($op->is_active)
                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">
                                                AKTIF
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-500 border border-gray-200 uppercase">
                                                NONAKTIF
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <a href="{{ route('users.edit', $op) }}"
                                           class="inline-flex items-center px-3 py-1 bg-emerald-50/70 hover:bg-emerald-100 text-emerald-800 text-[11px] font-semibold rounded-lg transition">
                                            Kelola
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-8 text-center text-xs text-gray-400 italic">
                                        Tidak ada akun operator yang sesuai dengan kriteria filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- TABLE 3: AKUN ADMINISTRATOR (If filtered or present) --}}
        {{-- ============================================================ --}}
        @if(request('role') === 'admin' || (!request('role') && $admins->isNotEmpty()))
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
                <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-gray-900">Akun Administrator Sistem</h3>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-purple-50 text-purple-800">
                        {{ $admins->count() }} AKUN
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50/70 border-b border-gray-100">
                            <tr class="text-[11px] font-bold text-gray-500">
                                <th class="px-5 py-3">Nama Administrator</th>
                                <th class="px-5 py-3">NIK / Username</th>
                                <th class="px-5 py-3">Departemen</th>
                                <th class="px-5 py-3">Plant</th>
                                <th class="px-5 py-3">Email / Kontak</th>
                                <th class="px-5 py-3 text-center">Status Akun</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-xs">
                            @foreach ($admins as $adm)
                                <tr class="hover:bg-gray-50/60 transition">
                                    <td class="px-5 py-3.5 font-bold text-gray-800">{{ $adm->name }}</td>
                                    <td class="px-5 py-3.5 text-gray-500 font-mono text-[11px]">{{ $adm->nik ?? ($adm->username ? '@' . $adm->username : '-') }}</td>
                                    <td class="px-5 py-3.5 text-gray-600">{{ $adm->department?->name ?? 'IT & System Admin' }}</td>
                                    <td class="px-5 py-3.5 text-gray-600">{{ $adm->plant?->name ?? 'Head Office / All Plant' }}</td>
                                    <td class="px-5 py-3.5 text-gray-500 text-[11px]">{{ $adm->email }}</td>
                                    <td class="px-5 py-3.5 text-center">
                                        @if($adm->is_active)
                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">
                                                AKTIF
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-500 border border-gray-200 uppercase">
                                                NONAKTIF
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <a href="{{ route('users.edit', $adm) }}"
                                           class="inline-flex items-center px-3 py-1 bg-emerald-50/70 hover:bg-emerald-100 text-emerald-800 text-[11px] font-semibold rounded-lg transition">
                                            Kelola
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Footer Note --}}
        <div class="text-[11px] text-gray-400">
            Aksi Kelola mencakup edit profil, reset kata sandi, perubahan role, dan aktivasi / nonaktif akun.
        </div>

    </div>
</x-admin-layout>
