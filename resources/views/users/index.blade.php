<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Manajemen Pengguna & Akun</h1>
                <p class="text-xs text-gray-500 mt-1">SIMWT PT Mada Wikri Tunggal &bull; Kelola akun Operator, Teknisi R&M, dan Administrator</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <a href="{{ route('users.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    + Tambah Pengguna Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Search & Filter -->
        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-xs">
            <form method="GET" action="{{ route('users.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Cari NIK / Username / Nama / Email</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik kata kunci..." class="w-full text-xs rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Role / Peran</label>
                    <select name="role" class="w-full text-xs rounded-lg border-gray-300" onchange="this.form.submit()">
                        <option value="">-- Semua Role --</option>
                        <option value="operator" {{ request('role') === 'operator' ? 'selected' : '' }}>Operator</option>
                        <option value="technician" {{ request('role') === 'technician' ? 'selected' : '' }}>Teknisi (R&M)</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>
            </form>
        </div>

        <!-- User Table -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-semibold border-b border-gray-200 text-xs uppercase">
                        <tr>
                            <th class="px-6 py-3">NIK & Username</th>
                            <th class="px-6 py-3">Nama Lengkap & Kontak</th>
                            <th class="px-6 py-3">Role</th>
                            <th class="px-6 py-3">Plant & Departemen</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($users as $u)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ $u->nik ?? '-' }}</div>
                                    <div class="text-xs text-gray-400">@ {{ $u->username ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ $u->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $u->email }} &bull; {{ $u->phone ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold
                                        @if($u->role === 'admin') bg-red-100 text-red-800
                                        @elseif($u->role === 'technician') bg-amber-100 text-amber-800
                                        @else bg-blue-100 text-blue-800 @endif">
                                        {{ strtoupper($u->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div class="font-medium text-gray-800">{{ $u->plant?->name ?? 'Semua Plant' }}</div>
                                    <div class="text-gray-500">{{ $u->department?->name ?? 'Umum' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold {{ $u->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('users.edit', $u) }}" class="text-xs text-blue-600 font-semibold hover:underline">Edit Akun</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">Tidak ada data pengguna.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-100">
                {{ $users->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
