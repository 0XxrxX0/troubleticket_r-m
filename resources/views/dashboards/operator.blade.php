<x-admin-layout title="Pengajuan Trouble Ticket">

<div class="max-w-xl mx-auto py-6 px-4 space-y-4.5" x-data="operatorTicketForm()" x-init="init()">

    {{-- ============================================================ --}}
    {{-- PAGE HEADER --}}
    {{-- ============================================================ --}}
    <div class="mb-2">
        <h1 class="text-2xl font-black text-[#1a3c2e] tracking-tight">Pengajuan Trouble Ticket</h1>
        <p class="text-xs text-gray-500 mt-1">Laporkan kendala aset dan operasional dengan lebih mudah.</p>
    </div>

    {{-- ============================================================ --}}
    {{-- STEP PROGRESS CARD --}}
    {{-- ============================================================ --}}
    <div class="bg-[#f0f9f3] rounded-2xl p-4 border border-emerald-100/90 shadow-2xs">
        <div class="flex items-center justify-between mb-2">
            <span class="text-[10px] font-black text-[#1a3c2e] uppercase tracking-wider">LANGKAH PENGAJUAN</span>
            <span class="text-[10px] font-extrabold text-emerald-700" x-text="stepText">1/5 TAHAP</span>
        </div>
        <div class="grid grid-cols-5 gap-1.5 mb-2">
            <div class="h-1.5 rounded-full transition-all duration-300" :class="step >= 1 ? 'bg-emerald-500' : 'bg-emerald-200/70'"></div>
            <div class="h-1.5 rounded-full transition-all duration-300" :class="step >= 2 ? 'bg-emerald-500' : 'bg-emerald-200/70'"></div>
            <div class="h-1.5 rounded-full transition-all duration-300" :class="step >= 3 ? 'bg-emerald-500' : 'bg-emerald-200/70'"></div>
            <div class="h-1.5 rounded-full transition-all duration-300" :class="step >= 4 ? 'bg-emerald-500' : 'bg-emerald-200/70'"></div>
            <div class="h-1.5 rounded-full transition-all duration-300" :class="step >= 5 ? 'bg-emerald-500' : 'bg-emerald-200/70'"></div>
        </div>
        <p class="text-[10px] text-gray-500 font-medium">Isi setiap bagian agar pengajuan cepat diproses.</p>
    </div>

    {{-- ============================================================ --}}
    {{-- FORM PENGAJUAN --}}
    {{-- ============================================================ --}}
    <form id="operatorTicketForm" method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data" @submit="onSubmitForm($event)" class="space-y-4">
        @csrf

        {{-- Hidden problem type field to pass along with description --}}
        <input type="hidden" name="problem_type" x-model="problemType">

        {{-- ------------------------------------------------------------ --}}
        {{-- SECTION 01: PEMOHON --}}
        {{-- ------------------------------------------------------------ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-3">
            <div class="flex items-center space-x-2">
                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black flex items-center justify-center">01</span>
                <h2 class="text-xs font-bold text-[#1a3c2e] uppercase tracking-wider">PEMOHON</h2>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-800 mb-1">Nama Anda <span class="text-red-500">*</span></label>
                <input type="text"
                       readonly
                       value="{{ auth()->user()->name }}{{ auth()->user()->nik ? ' (NIK: ' . auth()->user()->nik . ')' : '' }}"
                       placeholder="Ketik nama atau NIK karyawan"
                       class="w-full text-xs rounded-xl border border-gray-200 bg-gray-50/70 text-gray-800 px-3.5 py-2.5 cursor-not-allowed">
                <p class="text-[10px] text-gray-400 mt-1">Gunakan nama sesuai identitas karyawan pada sistem.</p>
            </div>
        </div>

        {{-- ------------------------------------------------------------ --}}
        {{-- SECTION 02: ASET & JENIS MASALAH --}}
        {{-- ------------------------------------------------------------ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-3">
            <div class="flex items-center space-x-2">
                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black flex items-center justify-center">02</span>
                <h2 class="text-xs font-bold text-[#1a3c2e] uppercase tracking-wider">ASET & JENIS MASALAH</h2>
            </div>

            {{-- Pilih Aset --}}
            <div>
                <label class="block text-xs font-bold text-gray-800 mb-1">
                    Pilih Aset <span class="text-gray-400 font-normal text-[11px]">(Opsional)</span>
                </label>
                <select name="machine_id" required x-model="selectedMachineId" @change="onMachineChange()"
                        class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 px-3 py-2.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                    <option value="">Ketik nama atau kode aset</option>
                    @foreach($machines as $m)
                        <option value="{{ $m->id }}"
                                data-plant-id="{{ $m->plant_id }}"
                                data-dept-id="{{ $m->department_id }}"
                                {{ (isset($preselectedMachineId) && $preselectedMachineId == $m->id) ? 'selected' : '' }}>
                            {{ $m->asset_code }} &bull; {{ $m->name }} ({{ $m->line_area ?? $m->plant?->name ?? '-' }})
                        </option>
                    @endforeach
                </select>
                <p class="text-[10px] text-gray-400 mt-1">Sesuaikan dengan label aset yang terpasang.</p>
                @error('machine_id') <p class="text-[10px] text-red-500 mt-0.5">{{ $message }}</p> @enderror
            </div>

            {{-- Jenis Masalah --}}
            <div>
                <label class="block text-xs font-bold text-gray-800 mb-1">Jenis Masalah <span class="text-red-500">*</span></label>
                <select x-model="problemType" required @change="updateStep()"
                        class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 px-3 py-2.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                    <option value="">Pilih jenis masalah</option>
                    <option value="Mesin Rusak / Mati Total (Breakdown)">Mesin Rusak / Mati Total (Breakdown)</option>
                    <option value="Kebocoran Oli / Fluida / Tekanan Udara">Kebocoran Oli / Fluida / Tekanan Udara</option>
                    <option value="Suara Abnormal / Getaran Berlebih">Suara Abnormal / Getaran Berlebih</option>
                    <option value="Suhu Motor / Mesin Terlalu Panas (Overheat)">Suhu Motor / Mesin Terlalu Panas (Overheat)</option>
                    <option value="Kualitas Produk Cacat / Presisi Berkurang">Kualitas Produk Cacat / Presisi Berkurang</option>
                    <option value="Alarm Sensor / Error Panel Kontrol / PLC">Alarm Sensor / Error Panel Kontrol / PLC</option>
                    <option value="Komponen Aus / Part Patah / Mekanikal">Komponen Aus / Part Patah / Mekanikal</option>
                    <option value="Gangguan Kelistrikan / Power Drop">Gangguan Kelistrikan / Power Drop</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            {{-- Kategori Masalah --}}
            <div>
                <label class="block text-xs font-bold text-gray-800 mb-1">Kategori Masalah <span class="text-red-500">*</span></label>
                <select name="problem_category_id" required x-model="selectedCategoryId" @change="updateStep()"
                        class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 px-3 py-2.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                    <option value="">Pilih kategori masalah</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('problem_category_id') <p class="text-[10px] text-red-500 mt-0.5">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- ------------------------------------------------------------ --}}
        {{-- SECTION 03: LOKASI PEMOHON --}}
        {{-- ------------------------------------------------------------ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-3">
            <div class="flex items-center space-x-2">
                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black flex items-center justify-center">03</span>
                <h2 class="text-xs font-bold text-[#1a3c2e] uppercase tracking-wider">LOKASI PEMOHON</h2>
            </div>

            {{-- Plant Anda --}}
            <div>
                <label class="block text-xs font-bold text-gray-800 mb-1">Plant Anda <span class="text-red-500">*</span></label>
                <select x-model="selectedPlantId" @change="updateStep()"
                        class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 px-3 py-2.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                    <option value="">Pilih plant</option>
                    @foreach($plants as $pl)
                        <option value="{{ $pl->id }}" {{ (auth()->user()->plant_id == $pl->id) ? 'selected' : '' }}>
                            {{ $pl->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Departemen Anda --}}
            <div>
                <label class="block text-xs font-bold text-gray-800 mb-1">Departemen Anda <span class="text-red-500">*</span></label>
                <select x-model="selectedDeptId" @change="updateStep()"
                        class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 px-3 py-2.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                    <option value="">Pilih departemen</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ (auth()->user()->department_id == $dept->id) ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- ------------------------------------------------------------ --}}
        {{-- SECTION 04: DETAIL MASALAH --}}
        {{-- ------------------------------------------------------------ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-3">
            <div class="flex items-center space-x-2">
                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black flex items-center justify-center">04</span>
                <h2 class="text-xs font-bold text-[#1a3c2e] uppercase tracking-wider">DETAIL MASALAH</h2>
            </div>

            {{-- Tuliskan Detail Masalah --}}
            <div>
                <label class="block text-xs font-bold text-gray-800 mb-1">Tuliskan Detail Masalah <span class="text-red-500">*</span></label>
                <textarea name="description" rows="3" required x-model="description" @input="updateStep()"
                          placeholder="Jelaskan kendala yang terjadi, sejak kapan, dan dampaknya terhadap pekerjaan..."
                          class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 px-3.5 py-2.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition leading-relaxed"></textarea>
                @error('description') <p class="text-[10px] text-red-500 mt-0.5">{{ $message }}</p> @enderror
            </div>

            {{-- Tingkat Prioritas --}}
            <div>
                <label class="block text-xs font-bold text-gray-800 mb-1">Tingkat Prioritas <span class="text-red-500">*</span></label>
                <select name="priority" required x-model="priority" @change="updateStep()"
                        class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 px-3 py-2.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                    <option value="medium">Medium (Standar Penanganan Normal)</option>
                    <option value="low">Low (Ringan / Tidak Mengganggu Target)</option>
                    <option value="high">High (Tinggi - Berpotensi Menghentikan Line)</option>
                    <option value="critical">Critical (Kritis - Line Produksi Terhenti Total)</option>
                </select>
            </div>

            {{-- Foto Masalah (Opsional) --}}
            <div>
                <label class="block text-xs font-bold text-gray-800 mb-1">
                    Foto Masalah <span class="text-gray-400 font-normal text-[11px]">(Opsional)</span>
                </label>
                <div class="border-2 border-dashed border-emerald-200 rounded-2xl bg-[#f0f9f3] p-4 text-center cursor-pointer hover:bg-emerald-50/70 transition relative"
                     @click="$refs.fileInput.click()">
                    <input type="file" x-ref="fileInput" name="damage_photos[]" multiple accept="image/*" class="hidden" @change="onFilesSelected($event)">
                    <div class="flex items-center justify-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-200/80 text-emerald-800 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <div class="text-left">
                            <div class="text-xs font-bold text-gray-800">Pilih foto atau tempel di sini</div>
                            <div class="text-[10px] text-gray-400">JPG, JPEG, PNG, WEBP, HEIC · Maks. 10 MB</div>
                        </div>
                    </div>

                    {{-- List File Terpilih --}}
                    <template x-if="fileNames.length > 0">
                        <div class="mt-3 pt-2.5 border-t border-emerald-200/60 text-left">
                            <span class="text-[10px] font-bold text-emerald-800" x-text="fileNames.length + ' foto siap diunggah:'"></span>
                            <ul class="text-[10px] text-gray-600 list-disc list-inside mt-0.5 space-y-0.5">
                                <template x-for="name in fileNames" :key="name">
                                    <li class="truncate" x-text="name"></li>
                                </template>
                            </ul>
                        </div>
                    </template>
                </div>
            </div>

            <p class="text-[10px] text-amber-700/90 font-medium italic pt-1">
                Pastikan semua data sudah benar sebelum mengirim.
            </p>
        </div>

        {{-- ------------------------------------------------------------ --}}
        {{-- SECTION 05: KEAMANAN (CAPTCHA) --}}
        {{-- ------------------------------------------------------------ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-3">
            <div class="flex items-center space-x-2">
                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black flex items-center justify-center">05</span>
                <h2 class="text-xs font-bold text-[#1a3c2e] uppercase tracking-wider">KEAMANAN</h2>
            </div>

            <p class="text-[11px] text-gray-500 leading-relaxed">
                Masukkan kode verifikasi yang ditampilkan sistem untuk memastikan pengajuan dilakukan oleh pengguna.
            </p>

            <div class="bg-[#f0f9f3] p-3 rounded-xl flex items-center justify-between border border-emerald-100">
                <div class="bg-white px-4 py-2 rounded-lg border border-emerald-200/60 shadow-2xs">
                    <div class="text-[8px] font-bold text-emerald-800 tracking-wider uppercase mb-0.5">KODE VERIFIKASI</div>
                    <div class="text-base font-black tracking-widest text-[#1a3c2e] font-mono select-none" x-text="captchaCodeFormatted">
                        4 &bull; 8 &bull; 2 &bull; 9
                    </div>
                </div>
                <button type="button" @click="generateCaptcha()"
                        title="Acak Ulang Kode"
                        class="w-9 h-9 bg-white hover:bg-emerald-50 rounded-xl border border-emerald-200/60 flex items-center justify-center text-emerald-700 shadow-xs transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </button>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-800 mb-1">Captcha <span class="text-red-500">*</span></label>
                <input type="text" x-model="captchaInput" @input="updateStep()" placeholder="Masukkan kode di atas" required
                       class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 px-3.5 py-2.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                <p x-show="captchaError" x-cloak class="text-[10px] text-red-500 font-semibold mt-1">Kode verifikasi captcha tidak cocok. Silakan coba lagi.</p>
            </div>
        </div>

        {{-- ------------------------------------------------------------ --}}
        {{-- BOTTOM ACTION CARD --}}
        {{-- ------------------------------------------------------------ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-3.5 flex items-center gap-3">
            <button type="button" @click="onCancel()"
                    class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 font-bold text-xs rounded-xl hover:bg-gray-50 transition">
                Batal
            </button>
            <button type="submit"
                    :disabled="isSubmitting"
                    class="flex-1 py-2.5 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-xs rounded-xl shadow-sm transition text-center flex items-center justify-center gap-2 disabled:opacity-50">
                <span x-show="!isSubmitting">Buat Ticket</span>
                <span x-show="isSubmitting" x-cloak>Memproses...</span>
            </button>
        </div>

        <div class="text-center text-[10px] text-gray-400 font-medium pb-8 pt-1">
            SIMWT &bull; PT Mada Wikri Tunggal
        </div>
    </form>

</div>

@push('scripts')
<script>
function operatorTicketForm() {
    return {
        step: 1,
        selectedMachineId: '{{ $preselectedMachineId ?? "" }}',
        problemType: '',
        selectedCategoryId: '',
        selectedPlantId: '{{ auth()->user()->plant_id ?? "" }}',
        selectedDeptId: '{{ auth()->user()->department_id ?? "" }}',
        description: '',
        priority: 'medium',
        captchaCode: '',
        captchaCodeFormatted: '',
        captchaInput: '',
        captchaError: false,
        fileNames: [],
        isSubmitting: false,

        init() {
            this.generateCaptcha();
            if (this.selectedMachineId) {
                this.onMachineChange();
            }
            this.updateStep();
        },

        get stepText() {
            return this.step + '/5 TAHAP';
        },

        generateCaptcha() {
            const random = Math.floor(1000 + Math.random() * 9000).toString();
            this.captchaCode = random;
            this.captchaCodeFormatted = random.split('').join('  ');
            this.captchaInput = '';
            this.captchaError = false;
        },

        onMachineChange() {
            const select = document.querySelector('select[name="machine_id"]');
            if (select && select.selectedIndex > 0) {
                const opt = select.options[select.selectedIndex];
                const plantId = opt.getAttribute('data-plant-id');
                const deptId = opt.getAttribute('data-dept-id');
                if (plantId) this.selectedPlantId = plantId;
                if (deptId) this.selectedDeptId = deptId;
            }
            this.updateStep();
        },

        updateStep() {
            let s = 1;
            if (this.selectedMachineId || this.problemType || this.selectedCategoryId) s = 2;
            if (this.selectedPlantId && this.selectedDeptId) s = 3;
            if (this.description && this.description.trim().length >= 5) s = 4;
            if (this.captchaInput && this.captchaInput.trim() === this.captchaCode) s = 5;
            this.step = s;
        },

        onFilesSelected(event) {
            const files = event.target.files;
            this.fileNames = [];
            for (let i = 0; i < files.length; i++) {
                this.fileNames.push(files[i].name);
            }
            this.updateStep();
        },

        onSubmitForm(e) {
            if (this.captchaInput.trim() !== this.captchaCode) {
                e.preventDefault();
                this.captchaError = true;
                return false;
            }
            this.captchaError = false;
            this.isSubmitting = true;
        },

        onCancel() {
            if (confirm('Batalkan pengisian tiket dan bersihkan formulir?')) {
                window.location.href = "{{ route('tickets.index') }}";
            }
        }
    };
}
</script>
@endpush

</x-admin-layout>
