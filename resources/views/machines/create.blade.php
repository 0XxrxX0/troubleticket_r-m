<x-admin-layout title="Tambah Mesin Baru">
    <div class="p-4 sm:p-5 lg:p-6 pb-12 max-w-4xl space-y-4 lg:space-y-6">

        {{-- Header & Back link --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-black text-gray-900 tracking-tight">Tambah Mesin Baru</h1>
                <p class="text-xs text-gray-500 mt-0.5">Daftarkan aset mesin baru ke dalam database master SIMWT</p>
            </div>
            <a href="{{ route('machines.index') }}" class="inline-flex items-center px-3 py-1.5 bg-white border border-gray-200 text-xs font-semibold text-gray-600 rounded-lg hover:bg-gray-50 transition">
                &larr; Kembali ke Data Master
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 sm:p-8">
            <form method="POST" action="{{ route('machines.store') }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kode Aset (Asset ID) <span class="text-red-500">*</span></label>
                        <input type="text" name="asset_code" value="{{ old('asset_code') }}" required placeholder="Contoh: MC-STP-05"
                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Mesin <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Press Stamping Machine 600T"
                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kategori Mesin</label>
                        <input type="text" name="category" value="{{ old('category') }}" placeholder="Contoh: Press Machine / Robotic / CNC"
                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Status Operasional <span class="text-red-500">*</span></label>
                        <select name="status" required class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="operational" {{ old('status') === 'operational' ? 'selected' : '' }}>Operational (Siap Beroperasi)</option>
                            <option value="under_maintenance" {{ old('status') === 'under_maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                            <option value="breakdown" {{ old('status') === 'breakdown' ? 'selected' : '' }}>Breakdown (Rusak)</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive (Nonaktif)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Plant Lokasi <span class="text-red-500">*</span></label>
                        <select name="plant_id" required class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                            @foreach ($plants as $p)
                                <option value="{{ $p->id }}" {{ old('plant_id') == $p->id ? 'selected' : '' }}>{{ $p->code }} - {{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Departemen / Divisi</label>
                        <select name="department_id" class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">-- Tanpa Departemen Khusus --</option>
                            @foreach ($departments as $d)
                                <option value="{{ $d->id }}" {{ old('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Line / Area Produksi</label>
                        <input type="text" name="line_area" value="{{ old('line_area') }}" placeholder="Contoh: Line Stamping C"
                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Lokasi Spesifik</label>
                        <input type="text" name="specific_location" value="{{ old('specific_location') }}" placeholder="Contoh: Bay 5 Dekat Pintu Bongkar Muat"
                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('machines.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-lg transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-lg shadow-sm transition">
                        Simpan Mesin
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
