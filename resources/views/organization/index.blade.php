<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Master Data Organisasi & Form</h1>
                <p class="text-xs text-gray-500 mt-1">SIMWT PT Mada Wikri Tunggal &bull; Kelola Master Plant, Departemen, dan Kategori Masalah Kerusakan</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6" x-data="{ tab: '{{ $activeTab }}' }">

        <!-- Navigation Tabs -->
        <div class="flex space-x-2 border-b border-gray-200">
            <button type="button" @click="tab = 'plants'" :class="tab === 'plants' ? 'border-emerald-600 text-emerald-800 font-bold bg-white' : 'border-transparent text-gray-500 hover:text-gray-700'" class="px-5 py-3 border-b-2 text-xs uppercase tracking-wider rounded-t-lg transition flex items-center">
                <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Master Plant ({{ $plants->count() }})
            </button>
            <button type="button" @click="tab = 'departments'" :class="tab === 'departments' ? 'border-emerald-600 text-emerald-800 font-bold bg-white' : 'border-transparent text-gray-500 hover:text-gray-700'" class="px-5 py-3 border-b-2 text-xs uppercase tracking-wider rounded-t-lg transition flex items-center">
                <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Departemen ({{ $departments->count() }})
            </button>
            <button type="button" @click="tab = 'categories'" :class="tab === 'categories' ? 'border-emerald-600 text-emerald-800 font-bold bg-white' : 'border-transparent text-gray-500 hover:text-gray-700'" class="px-5 py-3 border-b-2 text-xs uppercase tracking-wider rounded-t-lg transition flex items-center">
                <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                Kategori Masalah Kerusakan ({{ $problemCategories->count() }})
            </button>
        </div>

        <!-- 1. TAB PLANTS -->
        <div x-show="tab === 'plants'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Table Plants -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-gray-900">Daftar Plant & Lokasi Pabrik</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-50 text-gray-700 text-xs font-semibold uppercase">
                            <tr>
                                <th class="px-6 py-3">Kode Plant</th>
                                <th class="px-6 py-3">Nama Plant</th>
                                <th class="px-6 py-3">Alamat</th>
                                <th class="px-6 py-3">Jumlah Mesin</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @foreach ($plants as $p)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-3.5 font-bold text-gray-900 font-mono">{{ $p->code }}</td>
                                    <td class="px-6 py-3.5 font-semibold text-gray-900">{{ $p->name }}</td>
                                    <td class="px-6 py-3.5 text-gray-500">{{ $p->address ?? '-' }}</td>
                                    <td class="px-6 py-3.5 font-medium">{{ $p->machines_count }} Unit</td>
                                    <td class="px-6 py-3.5">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold {{ $p->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right">
                                        <form method="POST" action="{{ route('organization.plants.toggle', $p) }}">
                                            @csrf
                                            <button type="submit" class="text-xs font-semibold {{ $p->is_active ? 'text-gray-500' : 'text-emerald-700' }} hover:underline">
                                                {{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Form Tambah Plant -->
            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-xs h-fit space-y-4">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-gray-100 pb-2">
                    + Tambah Plant Baru
                </h3>
                <form method="POST" action="{{ route('organization.plants.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Kode Plant (Singkat) <span class="text-red-500">*</span></label>
                        <input type="text" name="code" required placeholder="Contoh: PL-01 atau P1" class="w-full text-xs rounded-lg border-gray-300 uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap Plant <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required placeholder="Contoh: Plant 1 Cikarang" class="w-full text-xs rounded-lg border-gray-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Alamat / Lokasi Kawasan</label>
                        <textarea name="address" rows="2" placeholder="Alamat pabrik..." class="w-full text-xs rounded-lg border-gray-300"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-lg transition shadow-xs">
                        Simpan Plant
                    </button>
                </form>
            </div>
        </div>

        <!-- 2. TAB DEPARTMENTS -->
        <div x-show="tab === 'departments'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Table Departments -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-gray-900">Daftar Departemen Organisasi</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-50 text-gray-700 text-xs font-semibold uppercase">
                            <tr>
                                <th class="px-6 py-3">Kode Dept</th>
                                <th class="px-6 py-3">Nama Departemen</th>
                                <th class="px-6 py-3">Keterangan</th>
                                <th class="px-6 py-3">Jumlah Anggota</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @foreach ($departments as $d)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-3.5 font-bold text-gray-900 font-mono">{{ $d->code }}</td>
                                    <td class="px-6 py-3.5 font-semibold text-gray-900">{{ $d->name }}</td>
                                    <td class="px-6 py-3.5 text-gray-500">{{ $d->description ?? '-' }}</td>
                                    <td class="px-6 py-3.5 font-medium">{{ $d->users_count }} Pengguna</td>
                                    <td class="px-6 py-3.5">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold {{ $d->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $d->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right">
                                        <form method="POST" action="{{ route('organization.departments.toggle', $d) }}">
                                            @csrf
                                            <button type="submit" class="text-xs font-semibold {{ $d->is_active ? 'text-gray-500' : 'text-emerald-700' }} hover:underline">
                                                {{ $d->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Form Tambah Departemen -->
            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-xs h-fit space-y-4">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-gray-100 pb-2">
                    + Tambah Departemen Baru
                </h3>
                <form method="POST" action="{{ route('organization.departments.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Kode Departemen <span class="text-red-500">*</span></label>
                        <input type="text" name="code" required placeholder="Contoh: PROD-STP, MAINT" class="w-full text-xs rounded-lg border-gray-300 uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama Departemen <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required placeholder="Contoh: Produksi Stamping & Press" class="w-full text-xs rounded-lg border-gray-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi Departemen</label>
                        <textarea name="description" rows="2" placeholder="Fungsi dan tanggung jawab departemen..." class="w-full text-xs rounded-lg border-gray-300"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-lg transition shadow-xs">
                        Simpan Departemen
                    </button>
                </form>
            </div>
        </div>

        <!-- 3. TAB PROBLEM CATEGORIES -->
        <div x-show="tab === 'categories'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Table Problem Categories -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-gray-900">Kategori Masalah / Kerusakan Gangguan</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-50 text-gray-700 text-xs font-semibold uppercase">
                            <tr>
                                <th class="px-6 py-3">Nama Kategori Kerusakan</th>
                                <th class="px-6 py-3">Deskripsi / Indikasi</th>
                                <th class="px-6 py-3">Total Tiket Terkait</th>
                                <th class="px-6 py-3">Status Form</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @foreach ($problemCategories as $cat)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-3.5 font-bold text-gray-900">{{ $cat->name }}</td>
                                    <td class="px-6 py-3.5 text-gray-500">{{ $cat->description ?? '-' }}</td>
                                    <td class="px-6 py-3.5 font-medium">{{ $cat->tickets_count }} Laporan</td>
                                    <td class="px-6 py-3.5">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold {{ $cat->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $cat->is_active ? 'Aktif di Form' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right">
                                        <form method="POST" action="{{ route('organization.categories.toggle', $cat) }}">
                                            @csrf
                                            <button type="submit" class="text-xs font-semibold {{ $cat->is_active ? 'text-gray-500' : 'text-emerald-700' }} hover:underline">
                                                {{ $cat->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Form Tambah Problem Category -->
            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-xs h-fit space-y-4">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-gray-100 pb-2">
                    + Tambah Kategori Kerusakan Baru
                </h3>
                <form method="POST" action="{{ route('organization.categories.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama Kategori Gangguan <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required placeholder="Contoh: Kelistrikan & PLC, Mekanikal & Transmisi" class="w-full text-xs rounded-lg border-gray-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Keterangan / Gejala Umum</label>
                        <textarea name="description" rows="3" placeholder="Contoh: Masalah motor terbakar, relay trip, error sensor photoelectric..." class="w-full text-xs rounded-lg border-gray-300"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-lg transition shadow-xs">
                        Simpan Kategori
                    </button>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
