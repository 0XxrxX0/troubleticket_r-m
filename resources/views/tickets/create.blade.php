<x-admin-layout title="Buat Tiket Baru">
<div class="p-4 sm:p-5 lg:p-6 pb-12 space-y-4" x-data="ticketForm()" x-init="init()">

    {{-- ============================================================ --}}
    {{-- BREADCRUMB & PAGE HEADER --}}
    {{-- ============================================================ --}}
    <nav class="text-xs text-gray-400 font-medium mb-4 flex items-center gap-1.5">
        <a href="{{ route('tickets.index') }}" class="hover:text-emerald-700 transition">Monitoring Tiket</a>
        <span>/</span>
        <span class="text-gray-700 font-bold">Buat Tiket</span>
    </nav>

    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2 mb-6">
        <div>
            <h1 class="text-xl font-black text-gray-900 tracking-tight">Buat Tiket Baru</h1>
            <p class="text-xs text-gray-500 mt-0.5">Buat laporan kerusakan atas nama operator atau pelapor dari panel admin.</p>
        </div>
        @if(Auth::user()->isAdmin())
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-[#daf0e1] text-emerald-800 uppercase tracking-wider shrink-0">
                Dibuat Oleh Admin
            </span>
        @endif
    </div>

    <form id="ticketForm" method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
        @csrf
        {{-- hidden field for technician assignment mode --}}
        <input type="hidden" name="assign_mode" x-bind:value="assignMode">

        <div class="flex flex-col lg:flex-row gap-6 items-start">

            {{-- ============================================================ --}}
            {{-- LEFT COLUMN: Aset & Detail Masalah --}}
            {{-- ============================================================ --}}
            <div class="flex-1 space-y-5 min-w-0">

                {{-- ===== SECTION 1: ASET & LOKASI MESIN ===== --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-4">
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">Aset & Lokasi Mesin</h2>
                        <p class="text-[11px] text-gray-400 mt-0.5">Pilih aset terdaftar agar ID mesin dan lokasi dapat di-validasi.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- ID / Nama Mesin --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">ID / Nama Mesin <span class="text-red-500">*</span></label>
                            <select name="machine_id" required x-model="machineId" @change="onMachineChange()"
                                    class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 py-2.5">
                                <option value="">-- Pilih Mesin --</option>
                                @foreach ($machines as $mc)
                                    <option value="{{ $mc->id }}"
                                            data-category="{{ $mc->category ?? 'Mechanical' }}"
                                            data-plant="{{ $mc->plant?->name ?? '' }}"
                                            data-plant-id="{{ $mc->plant_id }}"
                                            data-line="{{ $mc->line_area ?? '' }}"
                                            data-location="{{ $mc->specific_location ?? '' }}"
                                            data-status="{{ $mc->status }}"
                                            {{ (old('machine_id', $preselectedMachineId) == $mc->id) ? 'selected' : '' }}>
                                        {{ $mc->asset_code }} - {{ $mc->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('machine_id')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Kategori Aset (auto-filled) --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Kategori Aset <span class="text-red-500">*</span></label>
                            <input type="text" x-model="machineCategory" readonly placeholder="Mechanical"
                                   class="w-full text-xs rounded-lg border-gray-200 bg-gray-50 py-2.5 px-3 text-gray-600 cursor-default">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Plant (auto-filled) --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Plant</label>
                            <input type="text" x-model="machinePlant" readonly placeholder="Plant Ciawi"
                                   class="w-full text-xs rounded-lg border-gray-200 bg-gray-50 py-2.5 px-3 text-gray-600 cursor-default">
                        </div>

                        {{-- Lokasi / Line (auto-filled) --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Lokasi / Line <span class="text-red-500">*</span></label>
                            <input type="text" x-model="machineLine" readonly placeholder="Produksi 2 - Line B"
                                   class="w-full text-xs rounded-lg border-gray-200 bg-gray-50 py-2.5 px-3 text-gray-600 cursor-default">
                        </div>
                    </div>

                    {{-- Lokasi Spesifik (auto-filled) --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Lokasi Spesifik</label>
                        <input type="text" x-model="machineLocation" readonly placeholder="Conveyor kefeed - Area Timur"
                               class="w-full text-xs rounded-lg border-gray-200 bg-gray-50 py-2.5 px-3 text-gray-600 cursor-default">
                    </div>

                    {{-- Status Badge (auto-filled) --}}
                    <div x-show="machineId">
                        <span x-show="machineStatus === 'operational'"
                              class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold bg-[#daf0e1] text-emerald-800 uppercase">
                            Mesin Aktif
                        </span>
                        <span x-show="machineStatus !== 'operational' && machineId"
                              class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold bg-[#fee2e2] text-red-800 uppercase">
                            Mesin Tidak Aktif
                        </span>
                    </div>

                    {{-- Pelapor (Admin only) --}}
                    @if(Auth::user()->isAdmin())
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Pelapor <span class="text-red-500">*</span></label>
                        <select name="reporter_id" x-model="reporterId" @change="updateSummary()"
                                class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 py-2.5">
                            <option value="{{ Auth::id() }}">Diri Sendiri (Admin sebagai Pelapor)</option>
                            @foreach ($operators as $op)
                                <option value="{{ $op->id }}" {{ old('reporter_id') == $op->id ? 'selected' : '' }}>
                                    {{ $op->name }} ({{ $op->department?->name ?? 'Operator' }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-gray-400 mt-1">Sistem mencatat Created By = Anda, Reporter = Operator terpilih.</p>
                    </div>
                    @endif
                </div>

                {{-- ===== SECTION 2: DETAIL MASALAH ===== --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-4">
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">Detail Masalah</h2>
                        <p class="text-[11px] text-gray-400 mt-0.5">Jelaskan gangguan yang dilaporkan operator.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Jenis Masalah --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Masalah <span class="text-red-500">*</span></label>
                            <select name="problem_type" class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 py-2.5">
                                <option value="Kerusakan Mesin" {{ old('problem_type') === 'Kerusakan Mesin' ? 'selected' : '' }}>Kerusakan Mesin</option>
                                <option value="Gangguan Elektrikal" {{ old('problem_type') === 'Gangguan Elektrikal' ? 'selected' : '' }}>Gangguan Elektrikal</option>
                                <option value="Kebocoran" {{ old('problem_type') === 'Kebocoran' ? 'selected' : '' }}>Kebocoran</option>
                                <option value="Sensor / Alarm" {{ old('problem_type') === 'Sensor / Alarm' ? 'selected' : '' }}>Sensor / Alarm</option>
                                <option value="Lainnya" {{ old('problem_type') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>

                        {{-- Kategori Masalah --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Kategori Masalah <span class="text-red-500">*</span></label>
                            <select name="problem_category_id" required
                                    class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 py-2.5">
                                <option value="">-- Pilih Kategori --</option>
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
                    </div>

                    {{-- Tingkat Prioritas --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Tingkat Prioritas <span class="text-red-500">*</span></label>
                        <input type="hidden" name="priority" x-model="priority">
                        <div class="flex items-center gap-2 flex-wrap">
                            @foreach(['critical' => ['label' => 'Critical', 'active' => 'bg-[#fee2e2] text-red-700 border-red-300', 'idle' => 'bg-white text-gray-500 border-gray-200'], 'high' => ['label' => 'High', 'active' => 'bg-[#ffedd5] text-orange-700 border-orange-300', 'idle' => 'bg-white text-gray-500 border-gray-200'], 'medium' => ['label' => 'Medium', 'active' => 'bg-[#fef3c7] text-amber-700 border-amber-300', 'idle' => 'bg-white text-gray-500 border-gray-200'], 'low' => ['label' => 'Low', 'active' => 'bg-[#daf0e1] text-emerald-700 border-emerald-300', 'idle' => 'bg-white text-gray-500 border-gray-200']] as $pVal => $pConf)
                                <button type="button" @click="priority = '{{ $pVal }}'; updateSummary()"
                                        :class="priority === '{{ $pVal }}' ? '{{ $pConf['active'] }}' : '{{ $pConf['idle'] }}'"
                                        class="px-5 py-2 rounded-lg border text-xs font-bold transition-all focus:outline-none">
                                    {{ $pConf['label'] }}
                                </button>
                            @endforeach
                        </div>
                        @error('priority')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Deskripsi Kerusakan --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi Kerusakan <span class="text-red-500">*</span></label>
                        <textarea name="description" rows="4" required
                                  placeholder="Contoh: Mesin berhenti mendadak saat proses produksi. Terdapat alarm overload dan belt tidak bergerak setelah reset awal."
                                  class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 placeholder-gray-300 resize-none">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Foto Kerusakan (Opsional) --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Foto Kerusakan (opsional)</label>
                        <label for="damage_photos" class="cursor-pointer block">
                            <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center bg-gray-50 hover:bg-emerald-50 hover:border-emerald-300 transition group">
                                <div class="flex items-center justify-center mb-2">
                                    <div class="w-8 h-8 rounded-full bg-emerald-100 group-hover:bg-emerald-200 flex items-center justify-center transition">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    </div>
                                </div>
                                <p class="text-xs font-semibold text-emerald-700 group-hover:text-emerald-800">Pilih foto atau tarik file ke sini</p>
                                <p class="text-[11px] text-gray-400 mt-1">JPG, JPEG, PNG, WEBP, HEIC · Maks. 16 MB per file</p>
                                <p x-show="photoCount > 0" class="text-[11px] text-emerald-700 font-semibold mt-1" x-text="photoCount + ' file dipilih'"></p>
                            </div>
                        </label>
                        <input type="file" id="damage_photos" name="damage_photos[]" multiple accept="image/*"
                               class="hidden" @change="photoCount = $event.target.files.length">
                    </div>
                </div>

                {{-- Submit info + buttons --}}
                <div class="flex items-center justify-between pt-1 pb-2">
                    <p class="text-[11px] text-gray-400">Kolom bertanda <span class="text-red-500 font-bold">*</span> wajib diisi.</p>
                </div>
            </div>

            {{-- ============================================================ --}}
            {{-- RIGHT COLUMN: Pengaturan Tiket + Ringkasan --}}
            {{-- ============================================================ --}}
            <div class="lg:w-80 xl:w-96 shrink-0 space-y-5">

                {{-- ===== PENGATURAN TIKET ===== --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-4">
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">Pengaturan Tiket</h2>
                        <p class="text-[11px] text-gray-400 mt-0.5">Atur urgensi dan penugasan awal jika dibutuhkan.</p>
                    </div>

                    {{-- Prioritas Terpilih (read-only display) --}}
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Prioritas terpilih</label>
                        <div>
                            <span x-show="priority === 'critical'" class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-[#fee2e2] text-red-700 border border-red-200 uppercase">Critical</span>
                            <span x-show="priority === 'high'" class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-[#ffedd5] text-orange-700 border border-orange-200 uppercase">High</span>
                            <span x-show="priority === 'medium'" class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-[#fef3c7] text-amber-700 border border-amber-200 uppercase">Medium</span>
                            <span x-show="priority === 'low'" class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-[#daf0e1] text-emerald-700 border border-emerald-200 uppercase">Low</span>
                        </div>
                    </div>

                    {{-- Status Awal Tiket --}}
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Status awal tiket</label>
                        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-[#dbeafe] text-blue-700 border border-blue-200 uppercase">Open</span>
                    </div>

                    {{-- Penugasan Teknisi --}}
                    @if(Auth::user()->isAdmin())
                    <div class="space-y-2">
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Penugasan teknisi</label>

                        {{-- Option 1: Tugaskan Sekarang --}}
                        <label class="cursor-pointer">
                            <div :class="assignMode === 'assign' ? 'border-emerald-400 bg-[#f0faf4]' : 'border-gray-200 bg-white'"
                                 class="flex items-center gap-3 px-4 py-3 rounded-xl border transition">
                                <div :class="assignMode === 'assign' ? 'bg-emerald-500' : 'bg-white border-gray-300'"
                                     class="w-4 h-4 rounded-full border flex items-center justify-center shrink-0 transition">
                                    <div x-show="assignMode === 'assign'" class="w-2 h-2 rounded-full bg-white"></div>
                                </div>
                                <input type="radio" name="_assign_mode" value="assign" x-model="assignMode" class="hidden">
                                <span class="text-xs font-semibold text-gray-800">Tugaskan teknisi sekarang</span>
                                <svg x-show="assignMode === 'assign'" class="w-4 h-4 text-emerald-600 ml-auto shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                        </label>

                        {{-- Option 2: Biarkan belum diklaim --}}
                        <label class="cursor-pointer">
                            <div :class="assignMode === 'open' ? 'border-gray-400 bg-gray-50' : 'border-gray-200 bg-white'"
                                 class="flex items-center gap-3 px-4 py-3 rounded-xl border transition">
                                <div :class="assignMode === 'open' ? 'bg-gray-600' : 'bg-white border-gray-300'"
                                     class="w-4 h-4 rounded-full border flex items-center justify-center shrink-0 transition">
                                    <div x-show="assignMode === 'open'" class="w-2 h-2 rounded-full bg-white"></div>
                                </div>
                                <input type="radio" name="_assign_mode" value="open" x-model="assignMode" class="hidden">
                                <span class="text-xs font-semibold text-gray-600">Biarkan belum diklaim</span>
                            </div>
                        </label>

                        {{-- Pilih Teknisi R&M (shown when assign mode) --}}
                        <div x-show="assignMode === 'assign'" x-cloak class="space-y-2 mt-1">
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Pilih Teknisi R&M</label>
                            <select name="initial_technician_id" x-model="techId" @change="updateSummary()"
                                    class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 py-2.5">
                                <option value="">Pilih teknisi R&M ...</option>
                                @foreach ($technicians as $tech)
                                    <option value="{{ $tech->id }}" {{ old('initial_technician_id') == $tech->id ? 'selected' : '' }}>
                                        {{ $tech->name }} - {{ $tech->department?->name ?? 'Maintenance' }} - {{ $tech->plant?->name ?? 'Plant' }}
                                    </option>
                                @endforeach
                            </select>

                            {{-- Preview Teknisi yang Dipilih --}}
                            <template x-for="tech in technicians" :key="tech.id">
                                <div x-show="techId == tech.id"
                                     class="rounded-xl bg-[#f0faf4] border border-emerald-100 px-4 py-3">
                                    <div class="text-xs font-bold text-gray-900" x-text="tech.name"></div>
                                    <div class="text-[11px] text-gray-400 mt-0.5">
                                        <span x-text="tech.dept"></span> &bull; <span x-text="tech.plant"></span>
                                    </div>
                                    <div class="text-[11px] text-emerald-600 font-semibold mt-1">Belum kerja 2 tiket aktif &bull; Status: Tersedia</div>
                                </div>
                            </template>
                        </div>
                    </div>
                    @endif

                    {{-- Catatan Internal Admin (opsional) --}}
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Catatan internal admin (opsional)</label>
                        <textarea name="admin_notes" rows="3"
                                  placeholder="Tambahkan catatan umum tim internal atau admin..."
                                  class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 placeholder-gray-300 resize-none">{{ old('admin_notes') }}</textarea>
                    </div>
                </div>

                {{-- ===== RINGKASAN PENGAJUAN ===== --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-3">
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">Ringkasan Pengajuan</h2>
                        <p class="text-[11px] text-gray-400 mt-0.5">Informasi yang akan disimpan.</p>
                    </div>

                    <dl class="space-y-2 text-xs">
                        <div class="flex items-start justify-between gap-2">
                            <dt class="text-gray-500 font-medium shrink-0">Dibuat oleh</dt>
                            <dd class="text-gray-900 font-bold text-right">{{ Auth::user()->name }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-2">
                            <dt class="text-gray-500 font-medium shrink-0">Pelapor</dt>
                            <dd class="text-gray-900 font-bold text-right" id="summary-reporter">{{ Auth::user()->name }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-2">
                            <dt class="text-gray-500 font-medium shrink-0">Mesin</dt>
                            <dd class="text-gray-900 font-bold text-right" x-text="machineLabel || '-'"></dd>
                        </div>
                        <div class="flex items-start justify-between gap-2">
                            <dt class="text-gray-500 font-medium shrink-0">Lokasi</dt>
                            <dd class="text-gray-900 font-bold text-right" x-text="(machinePlant && machineLine) ? machinePlant + ' · ' + machineLine : '-'"></dd>
                        </div>
                        <div class="flex items-start justify-between gap-2">
                            <dt class="text-gray-500 font-medium shrink-0">Prioritas</dt>
                            <dd class="text-gray-900 font-bold text-right capitalize" x-text="priority || '-'"></dd>
                        </div>
                        <div class="flex items-start justify-between gap-2">
                            <dt class="text-gray-500 font-medium shrink-0">Status awal</dt>
                            <dd class="text-gray-900 font-bold text-right">Open</dd>
                        </div>
                    </dl>

                    <p class="text-[10px] text-gray-400 italic border-t border-gray-50 pt-2">
                        Nomor tiket dibuat otomatis setelah tiket berhasil disimpan.
                    </p>
                </div>

                {{-- ===== TIPS ===== --}}
                <div class="bg-[#f0faf4] rounded-xl border border-emerald-100 p-4">
                    <p class="text-[11px] font-bold text-emerald-800 mb-1">Sebelum membuat tiket</p>
                    <p class="text-[11px] text-emerald-700 leading-relaxed">
                        Pastikan identitas pelapor, jenis lokasi, prioritas, dan uraian masalah sudah benar.
                    </p>
                </div>

                {{-- ===== ACTION BUTTONS ===== --}}
                <div class="flex flex-col gap-2">
                    <button type="submit" form="ticketForm"
                            class="w-full inline-flex items-center justify-center px-6 py-3 bg-[#00873e] hover:bg-[#007335] text-white text-sm font-black rounded-xl shadow-sm transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                        </svg>
                        Buat Tiket
                    </button>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-bold rounded-xl transition">
                            Simpan Draft
                        </button>
                        <a href="{{ route('tickets.index') }}"
                           class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-bold rounded-xl transition">
                            Batal
                        </a>
                    </div>
                </div>

            </div>
            {{-- END RIGHT COLUMN --}}
        </div>
    </form>
</div>

@push('scripts')
<script>
function ticketForm() {
    // Build a lookup from machine select options
    const machineOptions = {!! json_encode($machines->map(function($m) {
        return [
            'id'       => $m->id,
            'label'    => $m->asset_code . ' - ' . $m->name,
            'category' => $m->category ?? 'Mechanical',
            'plant'    => $m->plant?->name ?? '',
            'line'     => $m->line_area ?? '',
            'location' => $m->specific_location ?? '',
            'status'   => $m->status,
        ];
    })) !!};

    const techOptions = {!! json_encode($technicians->map(function($t) {
        return [
            'id'    => $t->id,
            'name'  => $t->name,
            'dept'  => optional($t->department)->name ?? 'Maintenance',
            'plant' => optional($t->plant)->name ?? 'Plant',
        ];
    })) !!};

    const reporterOptions = {!! json_encode($operators->map(function($o) {
        return [
            'id'   => $o->id,
            'name' => $o->name,
        ];
    })) !!};

    return {
        machineId: '{{ old('machine_id', $preselectedMachineId) }}',
        machineLabel: '',
        machineCategory: '',
        machinePlant: '',
        machineLine: '',
        machineLocation: '',
        machineStatus: '',
        priority: '{{ old('priority', 'medium') }}',
        assignMode: '{{ old('initial_technician_id') ? 'assign' : 'open' }}',
        techId: '{{ old('initial_technician_id') }}',
        reporterId: '{{ old('reporter_id', Auth::id() ?? '') }}',
        photoCount: 0,
        technicians: techOptions,

        init() {
            if (this.machineId) this.onMachineChange();
        },

        onMachineChange() {
            const m = machineOptions.find(x => x.id == this.machineId);
            if (m) {
                this.machineLabel    = m.label;
                this.machineCategory = m.category;
                this.machinePlant    = m.plant;
                this.machineLine     = m.line;
                this.machineLocation = m.location;
                this.machineStatus   = m.status;
            } else {
                this.machineLabel = this.machineCategory = this.machinePlant =
                    this.machineLine = this.machineLocation = this.machineStatus = '';
            }
            this.updateSummary();
        },

        updateSummary() {
            // Reporter label (for DOM update)
            const r = reporterOptions.find(x => x.id == this.reporterId);
            const el = document.getElementById('summary-reporter');
            if (el) el.textContent = r ? r.name : '{{ Auth::user()?->name ?? 'Admin' }}';
        },
    }
}
</script>
@endpush
</x-admin-layout>
