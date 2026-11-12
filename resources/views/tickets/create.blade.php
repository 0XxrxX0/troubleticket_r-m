<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Form Pengajuan Trouble Ticket</h1>
                <p class="text-xs text-gray-500 mt-1">SIMWT PT Mada Wikri Tunggal &bull; Laporkan kerusakan mesin secara cepat dan akurat</p>
            </div>
            <a href="{{ route('tickets.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-700">
                &larr; Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">

            <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Section: Admin Creator Distinction -->
                @if(Auth::user()->isAdmin())
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl space-y-4">
                        <div class="flex items-center text-amber-900 font-bold text-xs uppercase tracking-wider">
                            <svg class="w-4 h-4 me-1.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Mode Penginputan Administrator (Pemisahan Pembuat vs Pelapor)
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Pelapor Lapangan (Orang yang melapor)</label>
                                <select name="reporter_id" class="w-full text-sm rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                                    <option value="{{ Auth::id() }}">Diri Sendiri (Admin sebagai Pelapor)</option>
                                    @foreach ($operators as $op)
                                        <option value="{{ $op->id }}" {{ old('reporter_id') == $op->id ? 'selected' : '' }}>
                                            {{ $op->nik }} - {{ $op->name }} ({{ $op->department?->name ?? 'Operator' }})
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-[11px] text-gray-500">Sistem akan mencatat Created By = Anda, dan Reporter ID = Operator terpilih.</span>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Penugasan Teknisi Awal (Opsional)</label>
                                <select name="initial_technician_id" class="w-full text-sm rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                                    <option value="">-- Biarkan Masuk Antrean Terbuka --</option>
                                    @foreach ($technicians as $tech)
                                        <option value="{{ $tech->id }}" {{ old('initial_technician_id') == $tech->id ? 'selected' : '' }}>
                                            {{ $tech->name }} ({{ $tech->department?->name ?? 'Maintenance' }})
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-[11px] text-gray-500">Jika dikosongkan, teknisi dapat mengklaim tiket secara mandiri.</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="p-3 bg-gray-50 border border-gray-200 rounded-lg flex items-center justify-between text-xs text-gray-600">
                        <span>Nama Pelapor: <strong class="text-gray-900">{{ Auth::user()->name }}</strong> (NIK: {{ Auth::user()->nik ?? '-' }})</span>
                        <span>Plant / Dept: <strong class="text-gray-900">{{ Auth::user()->plant?->name ?? '-' }} / {{ Auth::user()->department?->name ?? '-' }}</strong></span>
                    </div>
                @endif

                <!-- Section: Machine Selection -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                        Aset Mesin yang Bermasalah <span class="text-red-500">*</span>
                    </label>
                    <select name="machine_id" required class="w-full text-sm rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">-- Pilih Mesin dari Data Master / Hasil Scan QR --</option>
                        @foreach ($machines as $mc)
                            <option value="{{ $mc->id }}" {{ (old('machine_id', $preselectedMachineId) == $mc->id) ? 'selected' : '' }}>
                                [{{ $mc->asset_code }}] {{ $mc->name }} &bull; Lokasi: {{ $mc->line_area ?? '-' }} ({{ $mc->plant->name }})
                            </option>
                        @endforeach
                    </select>
                    @error('machine_id')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Section: Category & Priority -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                            Kategori Gangguan / Masalah <span class="text-red-500">*</span>
                        </label>
                        <select name="problem_category_id" required class="w-full text-sm rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">-- Pilih Kategori Kerusakan --</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('problem_category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('problem_category_id')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                            Tingkat Prioritas <span class="text-red-500">*</span>
                        </label>
                        <select name="priority" required class="w-full text-sm rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low (Dapat ditunda, tidak menghentikan lini)</option>
                            <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>Medium (Kerusakan minor / performa turun)</option>
                            <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High (Lini produksi terganggu)</option>
                            <option value="critical" {{ old('priority') === 'critical' ? 'selected' : '' }}>Critical (Mesin breakdown / bahaya keselamatan)</option>
                        </select>
                        @error('priority')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Section: Description -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                        Detail Gejala & Dampak Kerusakan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="description" rows="4" required placeholder="Jelaskan secara rinci kronologi kejadian, suara abnormal, kode alarm pada layar panel, atau kebocoran yang tampak..." class="w-full text-sm rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('description') }}</textarea>
                    <p class="text-[11px] text-gray-400 mt-1">Minimal 10 karakter. Informasi lengkap membantu teknisi mempersiapkan perkakas yang tepat.</p>
                    @error('description')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Section: Photos of Damage -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                        Foto Bukti Kerusakan (Opsional, Maks. 5MB per file)
                    </label>
                    <input type="file" name="damage_photos[]" multiple accept="image/*" class="w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer border border-gray-300 rounded-lg">
                    <span class="text-[11px] text-gray-400">Dapat memilih lebih dari satu foto kondisi fisik mesin atau layar alarm.</span>
                </div>

                <!-- Submit Button -->
                <div class="pt-4 border-t border-gray-200 flex items-center justify-end space-x-3">
                    <a href="{{ route('tickets.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-xs rounded-xl transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-md transition transform active:scale-95">
                        Kirim Trouble Ticket
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
