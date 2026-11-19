<x-admin-layout title="Riwayat & Rekap Data">
    <div class="p-4 sm:p-5 lg:p-6 pb-12 space-y-4 lg:space-y-6">

        {{-- ============================================================ --}}
        {{-- PAGE HEADER --}}
        {{-- ============================================================ --}}
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-black text-gray-900 tracking-tight">Riwayat & Rekap Data</h1>
                <p class="text-xs text-gray-500 mt-0.5">Cari laporan berdasarkan periode, plant, lokasi, atau status lalu ekspor rekap.</p>
            </div>
            <div class="flex items-center space-x-2 shrink-0">
                <span class="inline-flex items-center text-[11px] font-bold text-gray-600">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                    LIVE SYNC
                </span>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- 4 KPI CARDS --}}
        {{-- ============================================================ --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Card 1: Total Tiket Bulan Ini --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400 font-medium">Total Tiket Bulan Ini</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-3xl font-black text-gray-900 mt-1">{{ $stats['total_month'] }}</div>
                <div class="text-[11px] text-gray-400 mt-1">Seluruh laporan masuk</div>
            </div>

            {{-- Card 2: Resolved --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400 font-medium">Closed (Selesai)</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-3xl font-black text-gray-900 mt-1">{{ $stats['resolved_month'] }}</div>
                <div class="text-[11px] text-gray-400 mt-1">{{ number_format($stats['resolved_percent'], 1, ',', '') }}% dari total tiket</div>
            </div>

            {{-- Card 3: Pending --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400 font-medium">Pending</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-3xl font-black text-gray-900 mt-1">{{ str_pad($stats['pending_count'], 2, '0', STR_PAD_LEFT) }}</div>
                <div class="text-[11px] text-gray-400 mt-1">Perlu tindak lanjut</div>
            </div>

            {{-- Card 4: Rata-rata Respons --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400 font-medium">Rata-rata Respons</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-3xl font-black text-gray-900 mt-1">{{ $stats['avg_response'] }} mnt</div>
                <div class="text-[11px] text-gray-400 mt-1">Dari laporan ke klaim teknisi</div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- FILTER LAPORAN --}}
        {{-- ============================================================ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-gray-50 pb-2">
                <h2 class="text-xs font-bold text-gray-800 tracking-wider">Filter Laporan</h2>
                <span class="text-[11px] text-gray-400">Periode default: Bulan ini</span>
            </div>

            <form method="GET" action="{{ route('reports.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
                    {{-- Dari Tanggal --}}
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">DARI TANGGAL</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 bg-white py-2 px-3 text-gray-700 font-medium">
                    </div>

                    {{-- Sampai Tanggal --}}
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">SAMPAI TANGGAL</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 bg-white py-2 px-3 text-gray-700 font-medium">
                    </div>

                    {{-- Plant --}}
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">PLANT</label>
                        <select name="plant_id" class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 bg-white py-2 px-3 text-gray-700 font-medium">
                            <option value="">Semua Plant ▾</option>
                            @foreach ($plants as $p)
                                <option value="{{ $p->id }}" {{ request('plant_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Lokasi / Line --}}
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">LOKASI / LINE</label>
                        <select name="line_area" class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 bg-white py-2 px-3 text-gray-700 font-medium">
                            <option value="">Semua Lokasi ▾</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc }}" {{ request('line_area') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status Tiket --}}
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">STATUS TIKET</label>
                        <select name="status" class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 bg-white py-2 px-3 text-gray-700 font-medium">
                            <option value="">Semua Status ▾</option>
                            <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                            <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="closed" {{ (request('status') === 'closed' || request('status') === 'resolved') ? 'selected' : '' }}>Closed (Selesai)</option>
                        </select>
                    </div>
                </div>

                {{-- Submit and Reset buttons --}}
                <div class="flex items-center gap-2 pt-1">
                    <button type="submit" class="px-6 py-2 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-xs rounded-lg shadow-xs transition">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('reports.index') }}" class="px-6 py-2 bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 font-semibold text-xs rounded-lg transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- ============================================================ --}}
        {{-- EKSPOR REKAP LAPORAN (DENGAN POP-UP MODAL) --}}
        {{-- ============================================================ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
             x-data="exportModalHandler({
                 defaultStartDate: '{{ request('start_date', '') }}',
                 defaultEndDate: '{{ request('end_date', '') }}',
                 defaultDate: '{{ request('date', '') }}'
             })">
            <div>
                <h3 class="text-sm font-bold text-gray-900">Ekspor Rekap Laporan</h3>
                <p class="text-[11px] text-gray-400 mt-0.5">Unduh data riwayat laporan ke format Excel atau CSV dengan opsi pemilihan rentang tanggal.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="button"
                        @click="openModal('excel')"
                        class="inline-flex items-center px-4 py-2 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-xs rounded-lg shadow-sm transition">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Ekspor Laporan
                </button>
            </div>

            {{-- ============================================================ --}}
            {{-- MODAL POP-UP EKSPOR (RENTANG WAKTU & FORMAT EXCEL/CSV) --}}
            {{-- ============================================================ --}}
            <div x-show="showModal"
                 x-cloak
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-50 overflow-y-auto"
                 aria-labelledby="modal-title" role="dialog" aria-modal="true">

                {{-- Backdrop --}}
                <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-xs transition-opacity" @click="closeModal()"></div>

                <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                    <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100"
                         @click.outside="closeModal()"
                         x-transition:enter="ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave="ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

                        {{-- Modal Header --}}
                        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="text-sm font-bold text-gray-900" id="modal-title">Ekspor Rekap Laporan</h3>
                                    <p class="text-[11px] text-gray-500">Pilih rentang tanggal dan format dokumen yang ingin diunduh.</p>
                                </div>
                            </div>
                            <button type="button" @click="closeModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        {{-- Modal Form --}}
                        <form method="GET" :action="exportFormat === 'excel' ? '{{ route('reports.export-excel') }}' : '{{ route('reports.export-csv') }}'" class="p-6 space-y-5">
                            {{-- 1. Format Selection (Excel vs CSV) --}}
                            <div>
                                <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-2">1. PILIH FORMAT EKSPOR</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <label :class="exportFormat === 'excel' ? 'border-emerald-500 bg-emerald-50/40 ring-2 ring-emerald-500/20' : 'border-gray-200 hover:border-gray-300 bg-white'"
                                           class="relative flex flex-col p-3 rounded-xl border cursor-pointer transition select-none">
                                        <input type="radio" name="_format" value="excel" x-model="exportFormat" class="sr-only">
                                        <div class="flex items-center justify-between">
                                            <span class="font-bold text-xs text-gray-900 flex items-center gap-1.5">
                                                <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14H6v-2h6v2zm4-4H6v-2h10v2zm0-4H6V7h10v2z"/></svg>
                                                Export Excel (.xlsx)
                                            </span>
                                            <span x-show="exportFormat === 'excel'" class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                        </div>
                                        <span class="text-[10px] text-gray-500 mt-1">Spreadsheet lengkap dengan kolom & format rapi</span>
                                    </label>

                                    <label :class="exportFormat === 'csv' ? 'border-emerald-500 bg-emerald-50/40 ring-2 ring-emerald-500/20' : 'border-gray-200 hover:border-gray-300 bg-white'"
                                           class="relative flex flex-col p-3 rounded-xl border cursor-pointer transition select-none">
                                        <input type="radio" name="_format" value="csv" x-model="exportFormat" class="sr-only">
                                        <div class="flex items-center justify-between">
                                            <span class="font-bold text-xs text-gray-900 flex items-center gap-1.5">
                                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                Export CSV (.csv)
                                            </span>
                                            <span x-show="exportFormat === 'csv'" class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                        </div>
                                        <span class="text-[10px] text-gray-500 mt-1">File raw data ringan untuk olah data spreadsheet</span>
                                    </label>
                                </div>
                            </div>

                            {{-- 2. Date Range Selection --}}
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider">2. RENTANG WAKTU / TANGGAL</label>
                                    {{-- Mode Selector: Range vs Single --}}
                                    <div class="inline-flex p-0.5 bg-gray-100 rounded-lg text-[10px] font-semibold">
                                        <button type="button" @click="setMode('range')"
                                                :class="mode === 'range' ? 'bg-white text-gray-900 shadow-xs' : 'text-gray-500 hover:text-gray-800'"
                                                class="px-2 py-1 rounded-md transition font-bold">
                                            Rentang Periode
                                        </button>
                                        <button type="button" @click="setMode('single')"
                                                :class="mode === 'single' ? 'bg-white text-gray-900 shadow-xs' : 'text-gray-500 hover:text-gray-800'"
                                                class="px-2 py-1 rounded-md transition font-bold">
                                            Tanggal Tertentu
                                        </button>
                                    </div>
                                </div>

                                {{-- Quick Presets --}}
                                <div class="flex flex-wrap items-center gap-1">
                                    <button type="button" @click="setPreset('today')"
                                            :class="activePreset === 'today' ? 'bg-emerald-600 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700'"
                                            class="px-2 py-0.5 rounded text-[10px] font-medium transition">
                                        Hari Ini
                                    </button>
                                    <button type="button" @click="setPreset('yesterday')"
                                            :class="activePreset === 'yesterday' ? 'bg-emerald-600 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700'"
                                            class="px-2 py-0.5 rounded text-[10px] font-medium transition">
                                        Kemarin
                                    </button>
                                    <button type="button" @click="setPreset('7days')"
                                            :class="activePreset === '7days' ? 'bg-emerald-600 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700'"
                                            class="px-2 py-0.5 rounded text-[10px] font-medium transition">
                                        7 Hari Terakhir
                                    </button>
                                    <button type="button" @click="setPreset('this_month')"
                                            :class="activePreset === 'this_month' ? 'bg-emerald-600 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700'"
                                            class="px-2 py-0.5 rounded text-[10px] font-medium transition">
                                        Bulan Ini
                                    </button>
                                    <button type="button" @click="setPreset('last_month')"
                                            :class="activePreset === 'last_month' ? 'bg-emerald-600 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700'"
                                            class="px-2 py-0.5 rounded text-[10px] font-medium transition">
                                        Bulan Lalu
                                    </button>
                                    <button type="button" @click="setPreset('all')"
                                            :class="activePreset === 'all' ? 'bg-gray-800 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-700'"
                                            class="px-2.5 py-0.5 rounded text-[10px] font-medium transition">
                                        Semua Data
                                    </button>
                                </div>

                                {{-- Date Inputs --}}
                                <div class="bg-gray-50/80 p-3 rounded-xl border border-gray-100 space-y-2">
                                    <div x-show="mode === 'range'" class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">DARI TANGGAL</label>
                                            <input type="date" x-model="startDate" @change="onRangeChange()"
                                                   class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 bg-white py-1.5 px-2.5 font-medium">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">SAMPAI TANGGAL</label>
                                            <input type="date" x-model="endDate" @change="onRangeChange()"
                                                   class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 bg-white py-1.5 px-2.5 font-medium">
                                        </div>
                                    </div>

                                    <div x-show="mode === 'single'">
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">PILIH TANGGAL SPESIFIK</label>
                                        <input type="date" x-model="singleDate" @change="onSingleDateChange()"
                                               class="w-full text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 bg-white py-1.5 px-2.5 font-medium">
                                    </div>

                                    {{-- Periode Preview --}}
                                    <div class="flex items-center gap-1.5 text-[11px] text-gray-600 pt-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Periode: <strong x-text="dateSummaryText" class="text-gray-900"></strong></span>
                                    </div>
                                </div>

                                {{-- Dynamic Hidden inputs for export submission --}}
                                <input type="hidden" name="start_date" :value="effectiveStartDate">
                                <input type="hidden" name="end_date" :value="effectiveEndDate">
                                <input type="hidden" name="date" :value="mode === 'single' ? singleDate : ''">
                            </div>

                            {{-- 3. Carry-over Active Filter if present --}}
                            @if(request('plant_id') || request('line_area') || request('status') || request('priority'))
                                <div class="flex items-start gap-2 p-2.5 rounded-xl bg-emerald-50/60 border border-emerald-100 text-[11px] text-gray-600">
                                    <input type="checkbox" id="modal_include_filters" x-model="includeActiveFilters" class="mt-0.5 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                    <label for="modal_include_filters" class="cursor-pointer select-none">
                                        Terapkan juga filter aktif pada tabel (
                                        @if(request('plant_id')) Plant: <strong>{{ $plants->firstWhere('id', request('plant_id'))?->name ?? request('plant_id') }}</strong>; @endif
                                        @if(request('line_area')) Lokasi: <strong>{{ request('line_area') }}</strong>; @endif
                                        @if(request('status')) Status: <strong>{{ strtoupper(str_replace('_', ' ', request('status'))) }}</strong>; @endif
                                        @if(request('priority')) Prioritas: <strong>{{ strtoupper(request('priority')) }}</strong>; @endif
                                        )
                                    </label>
                                </div>

                                <template x-if="includeActiveFilters">
                                    <div>
                                        @if(request('plant_id')) <input type="hidden" name="plant_id" value="{{ request('plant_id') }}"> @endif
                                        @if(request('line_area')) <input type="hidden" name="line_area" value="{{ request('line_area') }}"> @endif
                                        @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                                        @if(request('priority')) <input type="hidden" name="priority" value="{{ request('priority') }}"> @endif
                                    </div>
                                </template>
                            @endif

                            {{-- Modal Footer Actions --}}
                            <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-100">
                                <button type="button" @click="closeModal()"
                                        class="px-4 py-2 bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 font-semibold text-xs rounded-xl transition">
                                    Batal
                                </button>
                                <button type="submit"
                                        class="inline-flex items-center px-5 py-2 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-xs rounded-xl shadow-xs transition hover:shadow-sm">
                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span x-text="exportFormat === 'excel' ? 'Unduh Excel (.xlsx)' : 'Unduh CSV (.csv)'"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- TABEL: DAFTAR RIWAYAT TIKET --}}
        {{-- ============================================================ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-900">Daftar Riwayat Tiket</h3>
                <span class="text-[11px] text-gray-400">
                    {{ $tickets->total() }} data &bull; Bulan {{ now()->translatedFormat('F Y') }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/70 border-b border-gray-100">
                        <tr class="text-[11px] font-bold text-gray-500">
                            <th class="px-5 py-3">ID Tiket</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Mesin</th>
                            <th class="px-5 py-3">Plant</th>
                            <th class="px-5 py-3">Teknisi</th>
                            <th class="px-5 py-3 text-center">Status</th>
                            <th class="px-5 py-3 text-center">Prioritas</th>
                            <th class="px-5 py-3 text-right">Durasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-xs">
                        @forelse ($tickets as $t)
                            @php
                                $statusBadges = [
                                    'open'        => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'in_progress' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'pending'     => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'resolved'    => 'bg-teal-50 text-teal-700 border-teal-200',
                                    'closed'      => 'bg-gray-100 text-gray-600 border-gray-200',
                                ];

                                $priorityBadges = [
                                    'critical' => 'bg-red-50 text-red-700 border-red-200',
                                    'high'     => 'bg-orange-50 text-orange-700 border-orange-200',
                                    'medium'   => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                                    'low'      => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                ];

                                // Duration formatting: e.g. 1j 12m or 58m or —
                                if ($t->status === 'open') {
                                    $durationStr = '—';
                                } else {
                                    $endTime = $t->resolved_at ?? ($t->status === 'closed' ? $t->closed_at : now());
                                    $diffMins = (int) $t->created_at->diffInMinutes($endTime);
                                    if ($diffMins >= 60) {
                                        $hours = floor($diffMins / 60);
                                        $mins = $diffMins % 60;
                                        $durationStr = "{$hours}j {$mins}m";
                                    } else {
                                        $durationStr = max(1, $diffMins) . 'm';
                                    }
                                }
                            @endphp
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-5 py-3.5 font-bold text-gray-900">
                                    <a href="{{ route('tickets.show', $t) }}" class="hover:text-emerald-700">
                                        {{ $t->ticket_number }}
                                    </a>
                                </td>
                                <td class="px-5 py-3.5 text-gray-600 whitespace-nowrap">{{ $t->created_at->format('d M · H.i') }}</td>
                                <td class="px-5 py-3.5 text-gray-800 font-medium">{{ $t->machine->name }}</td>
                                <td class="px-5 py-3.5 text-gray-600">{{ $t->machine->plant->name ?? 'Plant 2 Bandung' }}</td>
                                <td class="px-5 py-3.5 text-gray-700">
                                    {{ $t->activeAssignment?->technician->name ?? 'Belum diklaim' }}
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[10px] font-bold border {{ $statusBadges[$t->status] ?? 'bg-gray-100 text-gray-600' }} uppercase">
                                        {{ strtoupper(str_replace('_', ' ', $t->status)) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[10px] font-bold border {{ $priorityBadges[$t->priority] ?? 'bg-gray-100 text-gray-600' }} uppercase">
                                        {{ strtoupper($t->priority) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right font-medium text-gray-700 whitespace-nowrap">
                                    {{ $durationStr }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-xs text-gray-400 italic">
                                    Tidak ada riwayat tiket yang sesuai dengan kriteria filter saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Table Footer & Pagination --}}
            <div class="px-5 py-3.5 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <span class="text-[11px] text-gray-400">
                    Menampilkan {{ $tickets->firstItem() ?? 0 }}-{{ $tickets->lastItem() ?? 0 }} dari {{ $tickets->total() }} laporan
                </span>
                <div>
                    {{ $tickets->links() }}
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
    function exportModalHandler(config) {
        const isSingle = Boolean(
            config.defaultDate ||
            (config.defaultStartDate && config.defaultEndDate && config.defaultStartDate === config.defaultEndDate)
        );

        return {
            showModal: false,
            exportFormat: 'excel',
            mode: isSingle ? 'single' : 'range',
            singleDate: config.defaultDate || config.defaultStartDate || new Date().toISOString().slice(0, 10),
            startDate: config.defaultStartDate || '',
            endDate: config.defaultEndDate || '',
            activePreset: '',
            includeActiveFilters: true,

            openModal(format = 'excel') {
                this.exportFormat = format;
                this.showModal = true;
            },

            closeModal() {
                this.showModal = false;
            },

            setMode(newMode) {
                this.mode = newMode;
                this.activePreset = '';
                if (newMode === 'single') {
                    if (!this.singleDate) {
                        this.singleDate = this.startDate || this.formatDate(new Date());
                    }
                    this.startDate = this.singleDate;
                    this.endDate = this.singleDate;
                }
            },

            formatDate(d) {
                const year = d.getFullYear();
                const month = String(d.getMonth() + 1).padStart(2, '0');
                const day = String(d.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            },

            setPreset(preset) {
                this.activePreset = preset;
                const today = new Date();

                if (preset === 'today') {
                    const todayStr = this.formatDate(today);
                    this.mode = 'single';
                    this.singleDate = todayStr;
                    this.startDate = todayStr;
                    this.endDate = todayStr;
                } else if (preset === 'yesterday') {
                    const yesterday = new Date();
                    yesterday.setDate(today.getDate() - 1);
                    const yestStr = this.formatDate(yesterday);
                    this.mode = 'single';
                    this.singleDate = yestStr;
                    this.startDate = yestStr;
                    this.endDate = yestStr;
                } else if (preset === '7days') {
                    const past = new Date();
                    past.setDate(today.getDate() - 6);
                    this.mode = 'range';
                    this.startDate = this.formatDate(past);
                    this.endDate = this.formatDate(today);
                } else if (preset === 'this_month') {
                    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
                    this.mode = 'range';
                    this.startDate = this.formatDate(firstDay);
                    this.endDate = this.formatDate(today);
                } else if (preset === 'last_month') {
                    const firstDay = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                    const lastDay = new Date(today.getFullYear(), today.getMonth(), 0);
                    this.mode = 'range';
                    this.startDate = this.formatDate(firstDay);
                    this.endDate = this.formatDate(lastDay);
                } else if (preset === 'all') {
                    this.mode = 'range';
                    this.startDate = '';
                    this.endDate = '';
                    this.singleDate = '';
                }
            },

            onSingleDateChange() {
                this.activePreset = '';
                this.startDate = this.singleDate;
                this.endDate = this.singleDate;
            },

            onRangeChange() {
                this.activePreset = '';
            },

            get effectiveStartDate() {
                return this.mode === 'single' ? this.singleDate : this.startDate;
            },

            get effectiveEndDate() {
                return this.mode === 'single' ? this.singleDate : this.endDate;
            },

            get dateSummaryText() {
                if (this.mode === 'single') {
                    if (!this.singleDate) {
                        return 'Semua tanggal tiket';
                    }
                    return 'Hanya tanggal ' + this.formatHumanDate(this.singleDate);
                }

                if (this.startDate && this.endDate) {
                    if (this.startDate === this.endDate) {
                        return 'Hanya tanggal ' + this.formatHumanDate(this.startDate);
                    }
                    return this.formatHumanDate(this.startDate) + ' s/d ' + this.formatHumanDate(this.endDate);
                }

                if (this.startDate) {
                    return 'Mulai ' + this.formatHumanDate(this.startDate);
                }

                if (this.endDate) {
                    return 'Sampai ' + this.formatHumanDate(this.endDate);
                }

                return 'Semua data tiket';
            },

            formatHumanDate(dateStr) {
                if (!dateStr) return '';
                try {
                    const parts = dateStr.split('-');
                    if (parts.length === 3) {
                        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                        return parts[2] + ' ' + months[parseInt(parts[1], 10) - 1] + ' ' + parts[0];
                    }
                } catch (e) {}
                return dateStr;
            }
        };
    }
    </script>
    @endpush
</x-admin-layout>
