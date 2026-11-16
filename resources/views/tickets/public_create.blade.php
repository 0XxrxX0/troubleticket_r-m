<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Pengajuan Trouble Ticket - SIMWT PT Mada Wikri Tunggal</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#f7f9f8] text-slate-800 antialiased font-sans min-h-screen py-5 sm:py-8 px-3.5 sm:px-4">

    <div class="max-w-xl mx-auto space-y-4" x-data="publicTicketForm()" x-init="init()" x-cloak>

        {{-- ============================================================ --}}
        {{-- SUCCESS RECEIPT CARD (DISPLAYED AFTER SUBMISSION) --}}
        {{-- ============================================================ --}}
        @if(session('created_ticket'))
            <div class="bg-white rounded-2xl border-2 border-emerald-500/80 shadow-md p-5 space-y-4 animate-fade-in">
                <div class="flex items-start space-x-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 mb-1">
                            Berhasil Dikirim
                        </span>
                        <h2 class="text-base font-black text-[#1a3c2e]">Pengajuan Trouble Ticket Diterima</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Tiket Anda telah tersimpan dan diteruskan ke tim teknisi R&M.</p>
                    </div>
                </div>

                <div class="bg-[#f0f9f3] rounded-xl p-3.5 border border-emerald-100 space-y-2 text-xs">
                    <div class="flex items-center justify-between pb-2 border-b border-emerald-200/60">
                        <span class="text-gray-500 font-medium">Nomor Tiket:</span>
                        <span class="font-black text-[#00873e] text-sm tracking-wide">{{ session('created_ticket.ticket_number') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 font-medium">Aset / Mesin:</span>
                        <span class="font-bold text-gray-800 text-right">{{ session('created_ticket.machine_name') }} ({{ session('created_ticket.machine_code') }})</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 font-medium">Pemohon:</span>
                        <span class="font-bold text-gray-800">{{ session('created_ticket.reporter_name') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 font-medium">Lokasi:</span>
                        <span class="font-medium text-gray-700">{{ session('created_ticket.plant_name') }} - {{ session('created_ticket.department_name') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 font-medium">Prioritas:</span>
                        <span class="font-bold text-emerald-800 bg-white px-2 py-0.5 rounded border border-emerald-200 text-[11px]">{{ session('created_ticket.priority') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 font-medium">Waktu Pengajuan:</span>
                        <span class="font-medium text-gray-600">{{ session('created_ticket.created_at') }}</span>
                    </div>
                </div>

                <div class="pt-1">
                    <a href="{{ route('tickets.create') }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-xl shadow-xs transition">
                        Ajukan Tiket Lain
                    </a>
                </div>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- PAGE TITLE & SUBTITLE --}}
        {{-- ============================================================ --}}
        <div class="pt-1">
            <h1 class="text-2xl sm:text-3xl font-black text-[#1a3c2e] tracking-tight">Pengajuan Trouble Ticket</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Laporkan kendala aset dan operasional dengan lebih mudah.</p>
        </div>

        {{-- ============================================================ --}}
        {{-- STEP PROGRESS CARD (1/5 - 5/5) --}}
        {{-- ============================================================ --}}
        <div class="bg-[#f0f9f3] rounded-2xl p-4 border border-emerald-100/90 shadow-2xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-black text-[#1a3c2e] uppercase tracking-wider">LANGKAH PENGAJUAN</span>
                <span class="text-[10px] font-extrabold text-emerald-700" x-text="completedStepText">1/5 TAHAP</span>
            </div>
            <div class="grid grid-cols-5 gap-1.5 mb-2">
                <div class="h-1.5 rounded-full transition-all duration-300" :class="step1Done ? 'bg-emerald-500' : 'bg-emerald-200/70'"></div>
                <div class="h-1.5 rounded-full transition-all duration-300" :class="step2Done ? 'bg-emerald-500' : 'bg-emerald-200/70'"></div>
                <div class="h-1.5 rounded-full transition-all duration-300" :class="step3Done ? 'bg-emerald-500' : 'bg-emerald-200/70'"></div>
                <div class="h-1.5 rounded-full transition-all duration-300" :class="step4Done ? 'bg-emerald-500' : 'bg-emerald-200/70'"></div>
                <div class="h-1.5 rounded-full transition-all duration-300" :class="step5Done ? 'bg-emerald-500' : 'bg-emerald-200/70'"></div>
            </div>
            <p class="text-[10px] text-gray-500 font-medium">Isi setiap bagian agar pengajuan cepat diproses.</p>
        </div>

        {{-- Validation Error Banner --}}
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-3.5 text-xs space-y-1">
                <div class="font-bold flex items-center">
                    <svg class="w-4 h-4 mr-1 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Mohon periksa kembali isian form Anda:
                </div>
                <ul class="list-disc list-inside text-[11px] text-red-700 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- MAIN FORM --}}
        {{-- ============================================================ --}}
        <form id="publicTicketForm" method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data" @submit="handleSubmit($event)" class="space-y-4">
            @csrf

            {{-- Hidden fields --}}
            <input type="hidden" name="from_public" value="1">
            <input type="hidden" name="reporter_id" :value="selectedEmployee ? selectedEmployee.id : ''">
            <input type="hidden" name="problem_type" :value="problemType">
            <input type="hidden" name="captcha_expected" :value="captchaCode">

            {{-- ------------------------------------------------------------ --}}
            {{-- SECTION 01: PEMOHON (AUTOCOMPLETE FROM COMPANY DB) --}}
            {{-- ------------------------------------------------------------ --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 space-y-3" id="section-01">
                <div class="flex items-center space-x-2">
                    <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black flex items-center justify-center">01</span>
                    <h2 class="text-xs font-bold text-[#1a3c2e] uppercase tracking-wider">PEMOHON</h2>
                </div>

                <div class="relative" @click.outside="isDropdownOpen = false">
                    <label class="block text-xs font-bold text-gray-800 mb-1">
                        Nama Anda <span class="text-red-500">*</span>
                    </label>

                    {{-- Search Input --}}
                    <div class="relative">
                        <input type="text"
                               x-model="searchQuery"
                               @focus="isDropdownOpen = true"
                               @input="onSearchInput()"
                               placeholder="Ketik nama atau NIK karyawan"
                               autocomplete="off"
                               class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 px-3.5 py-2.5 pr-9 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition"
                               :class="{'border-red-400 bg-red-50/30': reporterError}">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Autocomplete Results Dropdown --}}
                    <div x-show="isDropdownOpen && searchQuery.length > 0"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-white rounded-xl border border-gray-200 shadow-lg z-50 divide-y divide-gray-100 text-xs">
                        <template x-for="emp in filteredEmployees" :key="emp.id">
                            <button type="button"
                                    @click="selectEmployee(emp)"
                                    class="w-full text-left px-3.5 py-2.5 hover:bg-emerald-50 transition flex items-center justify-between group">
                                <div class="flex items-center space-x-2.5">
                                    <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-800 font-black text-[10px] flex items-center justify-center shrink-0"
                                         x-text="getInitials(emp.name)"></div>
                                    <div>
                                        <div class="font-bold text-gray-800 group-hover:text-emerald-700" x-text="emp.name"></div>
                                        <div class="text-[10px] text-gray-500 flex items-center gap-1.5">
                                            <span x-show="emp.nik" class="bg-gray-100 text-gray-600 px-1 rounded font-mono" x-text="'NIK: ' + emp.nik"></span>
                                            <span x-text="emp.department_name || 'Umum'"></span>
                                            <span>&bull;</span>
                                            <span x-text="emp.plant_name || 'Plant'"></span>
                                        </div>
                                    </div>
                                </div>
                                <span class="text-emerald-600 text-[10px] font-bold group-hover:underline">Pilih &rarr;</span>
                            </button>
                        </template>
                        <div x-show="filteredEmployees.length === 0" class="px-4 py-3 text-center text-gray-400 text-xs">
                            Karyawan tidak ditemukan dalam database. Pastikan ejaan nama atau NIK sudah benar.
                        </div>
                    </div>

                    {{-- Selected Employee Badge --}}
                    <div x-show="selectedEmployee" class="mt-2.5 p-2.5 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between">
                        <div class="flex items-center space-x-2 text-xs">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <span class="font-bold text-[#1a3c2e]" x-text="selectedEmployee?.name"></span>
                                <span x-show="selectedEmployee?.nik" class="text-emerald-700 text-[10px] ml-1 font-mono" x-text="'(' + selectedEmployee?.nik + ')'"></span>
                                <span class="text-gray-500 text-[10px] block" x-text="(selectedEmployee?.department_name || '') + ' · ' + (selectedEmployee?.plant_name || '')"></span>
                            </div>
                        </div>
                        <button type="button" @click="clearEmployee()" class="text-[10px] font-bold text-red-600 hover:text-red-800 hover:underline px-2 py-1">
                            Ganti
                        </button>
                    </div>

                    <p x-show="reporterError" class="text-[11px] text-red-600 font-semibold mt-1" x-text="reporterError"></p>
                    <p class="text-[10px] text-gray-400 mt-1">Gunakan nama sesuai identitas karyawan pada sistem.</p>
                </div>
            </div>

            {{-- ------------------------------------------------------------ --}}
            {{-- SECTION 02: ASET & JENIS MASALAH --}}
            {{-- ------------------------------------------------------------ --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 space-y-3" id="section-02">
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
                                {{ $m->asset_code }} - {{ $m->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-gray-400 mt-1">Sesuaikan dengan label aset yang terpasang.</p>
                </div>

                {{-- Jenis Masalah --}}
                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">
                        Jenis Masalah <span class="text-red-500">*</span>
                    </label>
                    <select x-model="problemType" required
                            class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 px-3 py-2.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                        <option value="">Pilih jenis masalah</option>
                        <option value="Gangguan Mesin (Breakdown)">Gangguan Mesin (Breakdown)</option>
                        <option value="Kerusakan Mekanikal">Kerusakan Mekanikal</option>
                        <option value="Gangguan Kelistrikan & Kontrol">Gangguan Kelistrikan & Kontrol</option>
                        <option value="Kebocoran Oli / Fluida">Kebocoran Oli / Fluida</option>
                        <option value="Getaran / Suara Tidak Wajar">Getaran / Suara Tidak Wajar</option>
                        <option value="Masalah Sensor & Safety">Masalah Sensor & Safety</option>
                        <option value="Penurunan Kualitas Output">Penurunan Kualitas Output</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                {{-- Kategori Masalah --}}
                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">
                        Kategori Masalah <span class="text-red-500">*</span>
                    </label>
                    <select name="problem_category_id" required x-model="selectedCategoryId"
                            class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 px-3 py-2.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                        <option value="">Pilih kategori masalah</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- ------------------------------------------------------------ --}}
            {{-- SECTION 03: LOKASI PEMOHON --}}
            {{-- ------------------------------------------------------------ --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 space-y-3" id="section-03">
                <div class="flex items-center space-x-2">
                    <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black flex items-center justify-center">03</span>
                    <h2 class="text-xs font-bold text-[#1a3c2e] uppercase tracking-wider">LOKASI PEMOHON</h2>
                </div>

                {{-- Plant Anda --}}
                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">
                        Plant Anda <span class="text-red-500">*</span>
                    </label>
                    <select name="plant_id" x-model="selectedPlantId"
                            class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 px-3 py-2.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                        <option value="">Pilih plant</option>
                        @foreach($plants as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Departemen Anda --}}
                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">
                        Departemen Anda <span class="text-red-500">*</span>
                    </label>
                    <select name="department_id" x-model="selectedDeptId"
                            class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 px-3 py-2.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                        <option value="">Pilih departemen</option>
                        @foreach($departments as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- ------------------------------------------------------------ --}}
            {{-- SECTION 04: DETAIL MASALAH --}}
            {{-- ------------------------------------------------------------ --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 space-y-3.5" id="section-04">
                <div class="flex items-center space-x-2">
                    <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black flex items-center justify-center">04</span>
                    <h2 class="text-xs font-bold text-[#1a3c2e] uppercase tracking-wider">DETAIL MASALAH</h2>
                </div>

                {{-- Tuliskan Detail Masalah --}}
                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">
                        Tuliskan Detail Masalah <span class="text-red-500">*</span>
                    </label>
                    <textarea name="description"
                              rows="4"
                              required
                              minlength="10"
                              x-model="description"
                              placeholder="Jelaskan kendala yang terjadi, sejak kapan, dan dampaknya terhadap pekerjaan..."
                              class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 p-3.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition"></textarea>
                </div>

                {{-- Tingkat Prioritas --}}
                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">
                        Tingkat Prioritas <span class="text-red-500">*</span>
                    </label>
                    <select name="priority" x-model="priority" required
                            class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 px-3 py-2.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                        <option value="medium">Medium - Gangguan Standar (Operasional Terpengaruh)</option>
                        <option value="low">Low - Gangguan Ringan (Mesin Masih Bisa Beroperasi)</option>
                        <option value="high">High - Mesin Berhenti Total (Line Stop)</option>
                        <option value="critical">Critical - Kritis / Keselamatan Kerja & Emergency</option>
                    </select>
                </div>

                {{-- Foto Masalah (Opsional) --}}
                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">
                        Foto Masalah <span class="text-gray-400 font-normal text-[11px]">(Opsional)</span>
                    </label>

                    {{-- Upload Trigger Box matching Figma mockup --}}
                    <div @click="$refs.photoInput.click()"
                         class="cursor-pointer border-2 border-dashed border-emerald-200 hover:border-emerald-400 bg-[#f9fdfa] rounded-2xl p-4 flex items-center space-x-3 transition">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100/90 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-gray-800 block">Pilih foto atau tempel di sini</span>
                            <span class="text-[10px] text-gray-400 block">JPG, JPEG, PNG, WEBP, HEIC &middot; Maks. 10 MB</span>
                        </div>
                    </div>

                    <input type="file"
                           x-ref="photoInput"
                           name="damage_photos[]"
                           multiple
                           accept="image/*"
                           class="hidden"
                           @change="handleFileSelect($event)">

                    {{-- Selected Files Preview --}}
                    <div x-show="selectedFiles.length > 0" class="mt-2.5 grid grid-cols-3 gap-2">
                        <template x-for="(file, idx) in selectedFiles" :key="idx">
                            <div class="relative group rounded-xl overflow-hidden border border-gray-200 bg-gray-50 aspect-video flex items-center justify-center">
                                <img :src="file.preview" class="w-full h-full object-cover">
                                <button type="button"
                                        @click="removeFile(idx)"
                                        class="absolute top-1 right-1 w-5 h-5 rounded-full bg-red-600 text-white flex items-center justify-center text-xs font-bold hover:bg-red-700 shadow-xs">
                                    &times;
                                </button>
                                <span class="absolute bottom-0 inset-x-0 bg-black/60 text-white text-[9px] px-1 py-0.5 truncate" x-text="file.name"></span>
                            </div>
                        </template>
                    </div>

                    <p class="text-[11px] text-amber-700 font-medium mt-3 flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Pastikan semua data sudah benar sebelum mengirim.
                    </p>
                </div>
            </div>

            {{-- ------------------------------------------------------------ --}}
            {{-- SECTION 05: KEAMANAN --}}
            {{-- ------------------------------------------------------------ --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 space-y-3" id="section-05">
                <div class="flex items-center space-x-2">
                    <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black flex items-center justify-center">05</span>
                    <h2 class="text-xs font-bold text-[#1a3c2e] uppercase tracking-wider">KEAMANAN</h2>
                </div>

                <p class="text-[11px] text-gray-500 leading-relaxed">
                    Masukkan kode verifikasi yang ditampilkan sistem untuk memastikan pengajuan dilakukan oleh pengguna.
                </p>

                {{-- Captcha Display Box --}}
                <div class="bg-[#f0f9f3] rounded-2xl p-3.5 border border-emerald-100/90 flex items-center justify-between">
                    <div>
                        <span class="text-[9px] font-extrabold uppercase tracking-wider text-emerald-800 block mb-0.5">KODE VERIFIKASI</span>
                        <div class="flex items-center space-x-2.5 font-mono text-xl sm:text-2xl font-black text-[#1a3c2e] tracking-widest select-none" x-text="captchaCodeFormatted">
                            8 4 9 2
                        </div>
                    </div>
                    <button type="button"
                            @click="generateCaptcha()"
                            title="Acak ulang kode"
                            class="w-9 h-9 rounded-xl bg-white hover:bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center text-sm font-bold shadow-2xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </button>
                </div>

                {{-- Captcha Input --}}
                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1">
                        Captcha <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="captcha_input"
                           x-model="captchaInput"
                           required
                           autocomplete="off"
                           placeholder="Masukkan kode di atas"
                           maxlength="6"
                           class="w-full text-xs font-mono rounded-xl border border-gray-200 bg-white text-gray-800 px-3.5 py-2.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition"
                           :class="{'border-red-400 bg-red-50/30': captchaError}">
                    <p x-show="captchaError" class="text-[11px] text-red-600 font-semibold mt-1" x-text="captchaError"></p>
                    @error('captcha_input')
                        <p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- ------------------------------------------------------------ --}}
            {{-- BOTTOM ACTION CARD --}}
            {{-- ------------------------------------------------------------ --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-3.5 flex items-center space-x-2.5">
                <button type="button"
                        @click="resetForm()"
                        class="flex-1 py-3 px-4 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold text-xs transition text-center">
                    Batal
                </button>
                <button type="submit"
                        :disabled="isSubmitting"
                        class="flex-2 py-3 px-6 rounded-xl bg-[#00873e] hover:bg-[#007335] text-white font-black text-xs shadow-sm transition flex items-center justify-center space-x-1.5 disabled:opacity-60 disabled:cursor-not-allowed">
                    <span x-show="!isSubmitting">Buat Ticket</span>
                    <span x-show="isSubmitting" class="flex items-center space-x-1">
                        <svg class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        <span>Mengirim Tiket...</span>
                    </span>
                </button>
            </div>

            {{-- Footer Text --}}
            <div class="text-center pt-2 pb-6">
                <p class="text-[11px] text-gray-400 font-medium">SIMWT &middot; PT Mada Wikri Tunggal</p>
            </div>
        </form>

    </div>

    {{-- ============================================================ --}}
    {{-- ALPINE.JS PUBLIC FORM CONTROLLER --}}
    {{-- ============================================================ --}}
    <script>
    function publicTicketForm() {
        const rawEmployees = @json($employees ?? []);

        return {
            employees: rawEmployees,
            searchQuery: '',
            filteredEmployees: [],
            selectedEmployee: null,
            isDropdownOpen: false,
            reporterError: '',

            selectedMachineId: '{{ old('machine_id', $preselectedMachineId ?? '') }}',
            problemType: '{{ old('problem_type', '') }}',
            selectedCategoryId: '{{ old('problem_category_id', '') }}',

            selectedPlantId: '{{ old('plant_id', '') }}',
            selectedDeptId: '{{ old('department_id', '') }}',

            description: '{{ old('description', '') }}',
            priority: '{{ old('priority', 'medium') }}',

            selectedFiles: [],

            captchaCode: '',
            captchaInput: '',
            captchaError: '',

            isSubmitting: false,

            init() {
                this.generateCaptcha();
                this.onSearchInput();

                // If machine preselected via query parameter
                if (this.selectedMachineId) {
                    this.onMachineChange();
                }

                // If user was logged in operator, pre-fill their identity
                @if(auth()->check())
                    const authUserId = {{ auth()->id() }};
                    const match = this.employees.find(e => e.id === authUserId);
                    if (match) {
                        this.selectEmployee(match);
                    }
                @endif
            },

            // Step completed status
            get step1Done() { return !!this.selectedEmployee; },
            get step2Done() { return !!this.selectedMachineId && (!!this.selectedCategoryId || !!this.problemType); },
            get step3Done() { return !!this.selectedPlantId && !!this.selectedDeptId; },
            get step4Done() { return this.description.trim().length >= 10; },
            get step5Done() {
                const inVal = (this.captchaInput || '').replace(/\s+/g, '');
                const expVal = (this.captchaCode || '').replace(/\s+/g, '');
                return inVal.length > 0 && inVal === expVal;
            },

            get completedStepCount() {
                let count = 0;
                if (this.step1Done) count++;
                if (this.step2Done) count++;
                if (this.step3Done) count++;
                if (this.step4Done) count++;
                if (this.step5Done) count++;
                return Math.max(1, count);
            },

            get completedStepText() {
                return this.completedStepCount + '/5 TAHAP';
            },

            get captchaCodeFormatted() {
                return this.captchaCode.split('').join(' ');
            },

            onSearchInput() {
                const q = this.searchQuery.trim().toLowerCase();
                if (!q) {
                    this.filteredEmployees = this.employees.slice(0, 10);
                    return;
                }
                this.filteredEmployees = this.employees.filter(e => {
                    const nameMatch = (e.name || '').toLowerCase().includes(q);
                    const nikMatch = (e.nik || '').toLowerCase().includes(q);
                    const deptMatch = (e.department_name || '').toLowerCase().includes(q);
                    return nameMatch || nikMatch || deptMatch;
                }).slice(0, 8);
                this.isDropdownOpen = true;
            },

            selectEmployee(emp) {
                this.selectedEmployee = emp;
                this.searchQuery = emp.name + (emp.nik ? ' (' + emp.nik + ')' : '');
                this.isDropdownOpen = false;
                this.reporterError = '';

                // Auto-fill plant & dept if not set
                if (emp.plant_id && !this.selectedPlantId) {
                    this.selectedPlantId = emp.plant_id;
                }
                if (emp.department_id && !this.selectedDeptId) {
                    this.selectedDeptId = emp.department_id;
                }
            },

            clearEmployee() {
                this.selectedEmployee = null;
                this.searchQuery = '';
                this.isDropdownOpen = true;
                this.onSearchInput();
            },

            getInitials(name) {
                if (!name) return 'K';
                return name.split(' ')
                           .map(p => p[0])
                           .slice(0, 2)
                           .join('')
                           .toUpperCase();
            },

            onMachineChange() {
                const selectEl = document.querySelector('select[name="machine_id"]');
                if (!selectEl) return;
                const opt = selectEl.options[selectEl.selectedIndex];
                if (opt && opt.dataset) {
                    const plantId = opt.dataset.plantId;
                    const deptId = opt.dataset.deptId;
                    if (plantId) this.selectedPlantId = plantId;
                    if (deptId) this.selectedDeptId = deptId;
                }
            },

            handleFileSelect(event) {
                const files = event.target.files;
                if (!files) return;
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    if (file.size > 10 * 1024 * 1024) {
                        alert('Ukuran file ' + file.name + ' melebihi batas 10 MB.');
                        continue;
                    }
                    this.selectedFiles.push({
                        name: file.name,
                        size: (file.size / 1024).toFixed(1) + ' KB',
                        preview: URL.createObjectURL(file)
                    });
                }
            },

            removeFile(index) {
                this.selectedFiles.splice(index, 1);
            },

            generateCaptcha() {
                // Generate random 4 digits (e.g. 8492)
                const code = Math.floor(1000 + Math.random() * 9000).toString();
                this.captchaCode = code;
                this.captchaInput = '';
                this.captchaError = '';
            },

            handleSubmit(event) {
                this.reporterError = '';
                this.captchaError = '';

                // 1. Validate employee
                if (!this.selectedEmployee) {
                    event.preventDefault();
                    this.reporterError = 'Wajib memilih nama Anda dari daftar karyawan database perusahaan.';
                    const el = document.getElementById('section-01');
                    if (el) el.scrollIntoView({ behavior: 'smooth' });
                    return false;
                }

                // 2. Validate captcha
                const inVal = (this.captchaInput || '').replace(/\s+/g, '');
                const expVal = (this.captchaCode || '').replace(/\s+/g, '');
                if (inVal !== expVal || expVal === '') {
                    event.preventDefault();
                    this.captchaError = 'Kode verifikasi keamanan salah. Silakan coba lagi.';
                    this.generateCaptcha();
                    const el = document.getElementById('section-05');
                    if (el) el.scrollIntoView({ behavior: 'smooth' });
                    return false;
                }

                this.isSubmitting = true;
                return true;
            },

            resetForm() {
                if (confirm('Apakah Anda yakin ingin membatalkan pengisian tiket?')) {
                    window.location.href = '{{ route('tickets.create') }}';
                }
            }
        };
    }
    </script>
</body>
</html>