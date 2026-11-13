<x-admin-layout title="Edit Data Mesin">
    <div class="p-4 sm:p-5 lg:p-6 pb-12 max-w-4xl space-y-4 lg:space-y-6">

        {{-- Header & Back link --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-black text-gray-900 tracking-tight">Edit Data Mesin: {{ $machine->name }}</h1>
                <p class="text-xs text-gray-500 mt-0.5">Perbarui data aset atau ubah status operasional mesin</p>
            </div>
            <a href="{{ route('machines.index') }}" class="inline-flex items-center px-3 py-1.5 bg-white border border-gray-200 text-xs font-semibold text-gray-600 rounded-lg hover:bg-gray-50 transition">
                &larr; Kembali ke Data Master
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 sm:p-8">
            <form method="POST" action="{{ route('machines.update', $machine) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kode Aset (Asset ID) <span class="text-red-500">*</span></label>
                        <input type="text" name="asset_code" value="{{ old('asset_code', $machine->asset_code) }}" required
                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Mesin <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $machine->name) }}" required
                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kategori Mesin</label>
                        <input type="text" name="category" value="{{ old('category', $machine->category) }}"
                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Status Operasional <span class="text-red-500">*</span></label>
                        <select name="status" required class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="operational" {{ old('status', $machine->status) === 'operational' ? 'selected' : '' }}>Operational (Siap Beroperasi)</option>
                            <option value="under_maintenance" {{ old('status', $machine->status) === 'under_maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                            <option value="breakdown" {{ old('status', $machine->status) === 'breakdown' ? 'selected' : '' }}>Breakdown (Rusak)</option>
                            <option value="inactive" {{ old('status', $machine->status) === 'inactive' ? 'selected' : '' }}>Inactive (Nonaktif)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Plant Lokasi <span class="text-red-500">*</span></label>
                        <select name="plant_id" required class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                            @foreach ($plants as $p)
                                <option value="{{ $p->id }}" {{ old('plant_id', $machine->plant_id) == $p->id ? 'selected' : '' }}>{{ $p->code }} - {{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Departemen / Divisi</label>
                        <select name="department_id" class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">-- Tanpa Departemen Khusus --</option>
                            @foreach ($departments as $d)
                                <option value="{{ $d->id }}" {{ old('department_id', $machine->department_id) == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Line / Area Produksi</label>
                        <input type="text" name="line_area" value="{{ old('line_area', $machine->line_area) }}"
                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Lokasi Spesifik</label>
                        <input type="text" name="specific_location" value="{{ old('specific_location', $machine->specific_location) }}"
                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('machines.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-lg transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-lg shadow-sm transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
