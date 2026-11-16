<x-admin-layout title="Edit Akun Pengguna">
    <div class="p-4 sm:p-5 lg:p-6 pb-12 max-w-4xl space-y-4 lg:space-y-6">

        {{-- Header & Back link --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-black text-gray-900 tracking-tight">Kelola Akun Pengguna</h1>
                <p class="text-xs text-gray-500 mt-0.5">{{ $user->name }} &bull; NIK: {{ $user->nik ?? '-' }} &bull; Role: {{ strtoupper($user->role) }}</p>
            </div>
            <a href="{{ route('machines.index', ['tab' => $user->role === 'technician' ? 'teknisi' : 'pengguna']) }}" class="inline-flex items-center px-3 py-1.5 bg-white border border-gray-200 text-xs font-semibold text-gray-600 rounded-lg hover:bg-gray-50 transition">
                &larr; Kembali ke Data Master
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 sm:p-8">
            <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">NIK (Nomor Induk Karyawan) <span class="text-red-500">*</span></label>
                        <input type="text" name="nik" value="{{ old('nik', $user->nik) }}" required class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Username Login <span class="text-red-500">*</span></label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Alamat Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Role / Peran Sistem <span class="text-red-500">*</span></label>
                        <select name="role" required class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="operator" {{ old('role', $user->role) === 'operator' ? 'selected' : '' }}>Operator / User Lapangan</option>
                            <option value="technician" {{ old('role', $user->role) === 'technician' ? 'selected' : '' }}>Teknisi R&M (Maintenance)</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Ubah Password Baru (Kosongkan jika tidak diganti)</label>
                        <input type="password" name="password" placeholder="Minimal 6 karakter" class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Plant Penugasan</label>
                        <select name="plant_id" class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">-- Semua Plant / Fleksibel --</option>
                            @foreach ($plants as $p)
                                <option value="{{ $p->id }}" {{ old('plant_id', $user->plant_id) == $p->id ? 'selected' : '' }}>{{ $p->code }} - {{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Departemen</label>
                        <select name="department_id" class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">-- Umum / Lintas Divisi --</option>
                            @foreach ($departments as $d)
                                <option value="{{ $d->id }}" {{ old('department_id', $user->department_id) == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">No. Handphone / WA</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                        <span class="ms-2 text-xs font-bold text-gray-700">Status Akun Aktif (Dapat Login ke SIMWT)</span>
                    </label>
                    <p class="text-[11px] text-gray-400 ms-6 mt-0.5">Jika dinonaktifkan, pengguna tidak dapat masuk ke sistem.</p>
                </div>

                <div class="pt-4 border-t border-gray-100 flex justify-end space-x-2">
                    <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg hover:bg-gray-200 transition">Batal</a>
                    <button type="submit" class="px-6 py-2 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-lg shadow-sm transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
