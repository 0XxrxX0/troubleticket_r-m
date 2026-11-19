<x-admin-layout title="Detail Pekerjaan {{ $ticket->ticket_number }}">
@php
    $priority = $ticket->priority;
    $badgeClass = match($priority) {
        'critical' => 'bg-red-50 text-red-700 border-red-200',
        'high'     => 'bg-orange-50 text-orange-700 border-orange-200',
        'medium'   => 'bg-amber-50 text-amber-700 border-amber-200',
        default    => 'bg-blue-50 text-blue-700 border-blue-200',
    };

    $isPending   = $ticket->status === 'pending';
    $isResolved  = in_array($ticket->status, ['resolved', 'closed']);
    $isClosed    = $ticket->status === 'closed';
    $currentStatus = $ticket->status;

    $machine     = $ticket->machine;
    $locationStr = collect([
        $machine->line_area ?? null,
        $machine->specific_location ?? null,
        $machine->plant->name ?? null,
    ])->filter()->implode(' · ');

    $elapsed = $ticket->claimed_at
        ? $ticket->claimed_at->diffForHumans(null, true)
        : $ticket->created_at->diffForHumans(null, true);

    $oldSpareparts = old('spareparts', $ticket->repairReport?->spareparts ?? []);
    if (empty($oldSpareparts)) {
        $initialSpareparts = [];
    } else {
        $initialSpareparts = array_values($oldSpareparts);
    }
@endphp

<div class="p-4 sm:p-5 lg:p-6 pb-16 space-y-5 lg:space-y-6"
     x-data="{
        selectedStatusMode: '{{ $isPending ? 'pending' : ($isResolved ? 'selesai' : 'in_progress') }}',
        spareparts: {{ json_encode($initialSpareparts) }},
        addSparepart() {
            this.spareparts.push({ name: '', qty: 1, unit: 'pcs' });
        },
        removeSparepart(index) {
            this.spareparts.splice(index, 1);
        },
        previewModalOpen: false,
        previewImageUrl: '',
        openPreview(url) {
            this.previewImageUrl = url;
            this.previewModalOpen = true;
        }
     }">

    {{-- ============================================================ --}}
    {{-- BREADCRUMBS & TOP BAR --}}
    {{-- ============================================================ --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-2 text-xs">
            <a href="{{ route('dashboard', ['tab' => 'pekerjaan']) }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-gray-100 text-gray-700 font-bold rounded-lg border border-gray-200 shadow-xs transition">
                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Pekerjaan Saya</span>
            </a>
            <span class="text-gray-300 hidden sm:inline">/</span>
            <span class="text-gray-400 font-mono font-bold hidden sm:inline">{{ $ticket->ticket_number }}</span>
        </div>

        {{-- Status Badges --}}
        <div class="flex items-center gap-2">
            <span class="px-2.5 py-1 rounded-lg text-xs font-bold border {{ $badgeClass }}">
                PRIORITAS {{ strtoupper($priority) }}
            </span>

            @if($isClosed)
                <span class="px-3 py-1 rounded-lg text-xs font-bold bg-gray-100 text-gray-700 border border-gray-200">
                    CLOSED (SELESAI PENUH)
                </span>
            @elseif($isResolved)
                <span class="px-3 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    CLOSED (SELESAI)
                </span>
            @elseif($isPending)
                <span class="px-3 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 animate-pulse">
                    PENDING SPAREPART
                </span>
            @else
                <span class="px-3 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    SEDANG DIKERJAKAN (IN PROGRESS)
                </span>
            @endif
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- PAGE TITLE & SUMMARY HEADER --}}
    {{-- ============================================================ --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 sm:p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-black tracking-wider uppercase text-emerald-700">DETAIL PEKERJAAN TEKNISI</span>
                    <span class="text-xs text-gray-300">·</span>
                    <span class="text-xs font-mono font-bold text-gray-500">{{ $ticket->ticket_number }}</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-black text-gray-900 leading-tight">
                    {{ $machine->name ?? '-' }}
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1 flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span>ID Mesin: <strong class="text-gray-800 font-semibold">{{ $machine->asset_code ?? '-' }}</strong></span>
                    <span>·</span>
                    <span>Lokasi: <strong class="text-gray-800 font-semibold">{{ $locationStr ?: '-' }}</strong></span>
                    <span>·</span>
                    <span>Kategori: <strong class="text-gray-800 font-semibold">{{ $ticket->problemCategory->name ?? 'Umum' }}</strong></span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 sm:gap-3 bg-gray-50/80 p-3 rounded-xl border border-gray-100 shrink-0">
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-gray-400">WAKTU BERJALAN</div>
                    <div class="text-sm font-black text-emerald-700 mt-0.5">{{ $elapsed }}</div>
                </div>
                <div class="h-7 w-px bg-gray-200 mx-1"></div>
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-gray-400">PELAPOR</div>
                    <div class="text-xs font-bold text-gray-800 mt-0.5 truncate max-w-[140px]">{{ $ticket->reporter->name ?? 'Operator' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- MAIN 2-COLUMN RESPONSIVE GRID --}}
    {{-- ============================================================ --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-start">

        {{-- ======================================================== --}}
        {{-- KOLOM KIRI (5 COLS): INFORMASI TIKET, KERUSAKAN, & FOTO  --}}
        {{-- ======================================================== --}}
        <div class="lg:col-span-5 space-y-5">

            {{-- Card 1: Laporan Kerusakan dari Operator --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 sm:p-5 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <h2 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span>Keluhan &amp; Kerusakan</span>
                    </h2>
                    <span class="text-[11px] font-semibold text-gray-400">
                        {{ $ticket->created_at->format('d M Y · H.i') }}
                    </span>
                </div>

                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5 flex-wrap">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-gray-400">DESKRIPSI MASALAH DARI OPERATOR</div>
                        @if($ticket->problem_type)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-200/80">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                <span>Jenis: {{ $ticket->problem_type }}</span>
                            </span>
                        @endif
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3.5 border border-gray-100 text-xs sm:text-sm text-gray-700 leading-relaxed italic">
                        &ldquo;{{ $ticket->clean_description ?: $ticket->description }}&rdquo;
                    </div>
                </div>

                {{-- Detail Spesifikasi Mesin & Dept --}}
                <div class="grid grid-cols-2 gap-3 pt-2 text-xs">
                    <div class="bg-gray-50/60 p-2.5 rounded-xl border border-gray-100">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block">PLANT</span>
                        <span class="font-bold text-gray-800 mt-0.5 block">{{ $machine->plant->name ?? '-' }}</span>
                    </div>
                    <div class="bg-gray-50/60 p-2.5 rounded-xl border border-gray-100">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block">DEPARTEMEN</span>
                        <span class="font-bold text-gray-800 mt-0.5 block">{{ $machine->department->name ?? 'Produksi' }}</span>
                    </div>
                </div>

                {{-- Foto Kerusakan dari Operator --}}
                <div class="pt-2">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-2">FOTO BUKTI DARI OPERATOR</div>
                    @if($ticket->damageAttachments->isNotEmpty())
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            @foreach($ticket->damageAttachments as $att)
                                <button type="button"
                                        @click="openPreview('{{ asset('storage/' . $att->file_path) }}')"
                                        class="group relative block aspect-video rounded-xl overflow-hidden bg-gray-100 border border-gray-200 shadow-2xs hover:opacity-95 transition cursor-pointer">
                                    <img src="{{ asset('storage/' . $att->file_path) }}"
                                         alt="Foto kerusakan"
                                         class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                                        </svg>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @else
                        <div class="p-4 rounded-xl bg-gray-50 border border-dashed border-gray-200 text-center text-xs text-gray-400">
                            Tidak ada lampiran foto kerusakan dari operator.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Card 2: Riwayat Perjalanan Status (Timeline) --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 sm:p-5">
                <h2 class="text-sm font-bold text-gray-900 pb-3 border-b border-gray-100 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Riwayat Status Pengerjaan</span>
                </h2>

                <div class="mt-4 space-y-4 relative before:absolute before:inset-0 before:left-3.5 before:w-0.5 before:bg-gray-100">
                    {{-- Status: Dilaporkan --}}
                    <div class="relative flex items-start gap-3 pl-1">
                        <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold shrink-0 z-10">
                            1
                        </div>
                        <div class="text-xs">
                            <div class="font-bold text-gray-900">Tiket Dilaporkan</div>
                            <div class="text-gray-500 text-[11px] mt-0.5">{{ $ticket->created_at->format('d M Y · H.i') }}</div>
                            <div class="text-gray-400 text-[11px]">Oleh: {{ $ticket->reporter->name ?? 'Operator' }}</div>
                        </div>
                    </div>

                    {{-- Status: Diklaim --}}
                    @if($ticket->claimed_at)
                    <div class="relative flex items-start gap-3 pl-1">
                        <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold shrink-0 z-10">
                            2
                        </div>
                        <div class="text-xs">
                            <div class="font-bold text-gray-900">Tiket Diklaim &amp; In Progress</div>
                            <div class="text-gray-500 text-[11px] mt-0.5">{{ $ticket->claimed_at->format('d M Y · H.i') }}</div>
                            <div class="text-gray-400 text-[11px]">Teknisi: {{ $ticket->activeAssignment->technician->name ?? auth()->user()->name }}</div>
                        </div>
                    </div>
                    @endif

                    {{-- Status Histories --}}
                    @foreach($ticket->statusHistories as $idx => $history)
                        @if($history->to_status === 'pending')
                            <div class="relative flex items-start gap-3 pl-1">
                                <div class="w-6 h-6 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-bold shrink-0 z-10">
                                    P
                                </div>
                                <div class="text-xs">
                                    <div class="font-bold text-amber-800">Status: Pending Sparepart</div>
                                    <div class="text-gray-500 text-[11px] mt-0.5">{{ $history->created_at->format('d M Y · H.i') }}</div>
                                    @if($history->notes)
                                        <div class="text-gray-600 text-[11px] mt-1 italic">&ldquo;{{ $history->notes }}&rdquo;</div>
                                    @endif
                                </div>
                            </div>
                        @elseif($history->to_status === 'resolved')
                            <div class="relative flex items-start gap-3 pl-1">
                                <div class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs font-bold shrink-0 z-10">
                                    ✓
                                </div>
                                <div class="text-xs">
                                    <div class="font-bold text-emerald-800">Status: Closed (Selesai)</div>
                                    <div class="text-gray-500 text-[11px] mt-0.5">{{ $history->created_at->format('d M Y · H.i') }}</div>
                                    <div class="text-emerald-700 text-[11px] font-medium">Laporan perbaikan telah diserahkan</div>
                                </div>
                            </div>
                        @endif
                    @endforeach

                    @if($ticket->status === 'closed')
                        <div class="relative flex items-start gap-3 pl-1">
                            <div class="w-6 h-6 rounded-full bg-gray-800 text-white flex items-center justify-center text-xs font-bold shrink-0 z-10">
                                ★
                            </div>
                            <div class="text-xs">
                                <div class="font-bold text-gray-900">Tiket Ditutup (Closed)</div>
                                <div class="text-gray-500 text-[11px] mt-0.5">{{ $ticket->closed_at ? $ticket->closed_at->format('d M Y · H.i') : '-' }}</div>
                                <div class="text-emerald-700 font-semibold text-[11px]">Hasil perbaikan telah diverifikasi pemohon</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- ======================================================== --}}
        {{-- KOLOM KANAN (7 COLS): TINDAKAN, STATUS, & LAPORAN        --}}
        {{-- ======================================================== --}}
        <div class="lg:col-span-7 space-y-5">

            @if(!$isResolved)
                {{-- Card: Status & Tindakan Pengerjaan --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 sm:p-5 space-y-4">
                    <div class="pb-3 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-sm font-bold text-gray-900">Status Pengerjaan Saat Ini</h2>
                                <p class="text-xs text-gray-400 mt-0.5">Pilih status untuk mengubah kondisi tiket atau menyelesaikan perbaikan</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold border {{ $isPending ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200' }}">
                                {{ $isPending ? 'STATUS: PENDING' : 'STATUS: IN PROGRESS' }}
                            </span>
                        </div>

                        {{-- 3-WAY STATUS OPTION CARDS --}}
                        <div class="grid grid-cols-3 gap-2 sm:gap-3 mt-3.5">
                            {{-- Option 1: In Progress --}}
                            <button type="button" @click="selectedStatusMode = 'in_progress'"
                                    :class="selectedStatusMode === 'in_progress' ? 'border-emerald-600 bg-emerald-50/80 text-emerald-950 ring-2 ring-emerald-500 shadow-xs' : 'border-gray-200 bg-white hover:bg-gray-50 text-gray-700'"
                                    class="p-2.5 sm:p-3 rounded-xl border text-left transition cursor-pointer flex flex-col justify-between">
                                <div class="flex items-center justify-between">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500" :class="selectedStatusMode === 'in_progress' ? 'animate-pulse' : ''"></span>
                                    <span class="text-[9px] font-bold uppercase tracking-wider text-emerald-700">AKTIF</span>
                                </div>
                                <div class="mt-2">
                                    <div class="text-xs sm:text-sm font-black">In Progress</div>
                                    <div class="text-[10px] text-gray-500 mt-0.5 hidden sm:block">Sedang dikerjakan</div>
                                </div>
                            </button>

                            {{-- Option 2: Pending Sparepart --}}
                            <button type="button" @click="selectedStatusMode = 'pending'"
                                    :class="selectedStatusMode === 'pending' ? 'border-amber-500 bg-amber-50/80 text-amber-950 ring-2 ring-amber-400 shadow-xs' : 'border-gray-200 bg-white hover:bg-gray-50 text-gray-700'"
                                    class="p-2.5 sm:p-3 rounded-xl border text-left transition cursor-pointer flex flex-col justify-between">
                                <div class="flex items-center justify-between">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    <span class="text-[9px] font-bold uppercase tracking-wider text-amber-700">PAUSE</span>
                                </div>
                                <div class="mt-2">
                                    <div class="text-xs sm:text-sm font-black">Pending</div>
                                    <div class="text-[10px] text-gray-500 mt-0.5 hidden sm:block">Menunggu part</div>
                                </div>
                            </button>

                            {{-- Option 3: Selesai (Resolved) --}}
                            <button type="button" @click="selectedStatusMode = 'selesai'"
                                    :class="selectedStatusMode === 'selesai' ? 'border-blue-600 bg-blue-50/80 text-blue-950 ring-2 ring-blue-500 shadow-xs' : 'border-gray-200 bg-white hover:bg-gray-50 text-gray-700'"
                                    class="p-2.5 sm:p-3 rounded-xl border text-left transition cursor-pointer flex flex-col justify-between">
                                <div class="flex items-center justify-between">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span class="text-[9px] font-bold uppercase tracking-wider text-emerald-700">SELESAI</span>
                                </div>
                                <div class="mt-2">
                                    <div class="text-xs sm:text-sm font-black">Selesai (Closed)</div>
                                    <div class="text-[10px] text-gray-500 mt-0.5 hidden sm:block">Perbaikan selesai &amp; tutup tiket</div>
                                </div>
                            </button>
                        </div>
                    </div>

                    {{-- TAB CONTENT 1: IN PROGRESS --}}
                    <div x-show="selectedStatusMode === 'in_progress'" class="space-y-3">
                        @if($isPending)
                            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-1">
                                <div class="font-bold flex items-center gap-1.5">
                                    <span>⚠️</span>
                                    <span>Pekerjaan saat ini berstatus Pending: <strong>{{ $ticket->pending_reason ?? 'Menunggu Sparepart' }}</strong></span>
                                </div>
                                @if($ticket->pending_notes)
                                    <p class="text-amber-800 italic">&ldquo;{{ $ticket->pending_notes }}&rdquo;</p>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('tickets.update-status', $ticket) }}">
                                @csrf
                                <input type="hidden" name="status" value="in_progress">
                                <button type="submit"
                                        class="w-full py-3 bg-[#00873e] hover:bg-[#007335] text-white text-xs font-bold rounded-xl transition shadow-xs flex items-center justify-center gap-2 cursor-pointer active:scale-[0.99]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Lanjutkan Pekerjaan (Kembali ke In Progress)</span>
                                </button>
                            </form>
                        @else
                            <div class="p-3.5 rounded-xl bg-emerald-50/80 border border-emerald-200 text-xs text-emerald-900 space-y-2">
                                <div class="flex items-center gap-2 font-bold">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span>Pekerjaan sedang aktif berjalan.</span>
                                </div>
                                <p class="text-emerald-800 leading-relaxed">
                                    Waktu pengerjaan saat ini: <strong>{{ $elapsed }}</strong>.
                                    Bila pekerjaan telah selesai dan siap diuji coba, pilih tab <strong>Selesai</strong> di atas untuk menyerahkan laporan hasil perbaikan.
                                </p>
                            </div>
                        @endif
                    </div>

                    {{-- TAB CONTENT 2: PENDING SPAREPART --}}
                    <div x-show="selectedStatusMode === 'pending'" x-cloak class="space-y-3">
                        <form method="POST" action="{{ route('tickets.update-status', $ticket) }}" class="space-y-3">
                            @csrf
                            <input type="hidden" name="status" value="pending">

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Alasan Pending / Penundaan</label>
                                <select name="pending_reason" required
                                        class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:bg-white"
                                        style="--tw-ring-color:#00873e">
                                    <option value="Menunggu Sparepart (Pending Sparepart)">Menunggu Suku Cadang (Sparepart Gudang / Pembelian)</option>
                                    <option value="Menunggu Teknisi Ahli / Vendor Luar">Menunggu Teknisi Ahli / Vendor Luar</option>
                                    <option value="Menunggu Izin Kerja / Shift Berhenti">Menunggu Izin Kerja / Shift Berhenti</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Sparepart / Detail Kebutuhan</label>
                                <input type="text" name="pending_notes" required
                                       value="{{ old('pending_notes', $ticket->pending_notes) }}"
                                       placeholder="Contoh: Menunggu kontaktor Schneider 40A atau bearing 6205 dari gudang..."
                                       class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:bg-white"
                                       style="--tw-ring-color:#00873e">
                            </div>

                            <button type="submit"
                                    class="w-full py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl transition shadow-xs cursor-pointer active:scale-[0.99] flex items-center justify-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Simpan Status: Pending Sparepart</span>
                            </button>
                        </form>
                    </div>

                    {{-- TAB CONTENT 3: SELESAI (RESOLVED) --}}
                    <div x-show="selectedStatusMode === 'selesai'" x-cloak class="space-y-4">
                        <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-900">
                            <div class="font-bold flex items-center gap-1.5">
                                <span>ℹ️</span>
                                <span>Penyelesaian Pekerjaan Perbaikan</span>
                            </div>
                            <p class="mt-1 text-blue-800 leading-relaxed">
                                Isi formulir di bawah ini dengan temuan dan tindakan yang Anda ambil, lalu klik <strong>Simpan &amp; Set Status Selesai</strong> untuk menyelesaikan tiket.
                            </p>
                        </div>

                        {{-- Formulir Laporan Perbaikan Lengkap --}}
                        <form method="POST" action="{{ route('tickets.submit-repair', $ticket) }}" enctype="multipart/form-data" class="space-y-4"
                              x-data="{ submitting: false }" @submit="submitting = true">
                            @csrf

                            {{-- Analisis / Akar Masalah --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">
                                    Analisis &amp; Temuan Akar Masalah <span class="text-red-500">*</span>
                                </label>
                                <textarea name="findings_analysis" rows="3" required
                                          placeholder="Contoh: Bearing motor spindle aus akibat pelumasan berkurang dan lonjakan beban arus..."
                                          class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-gray-50/70 border border-gray-200 rounded-xl focus:ring-2 focus:bg-white resize-y"
                                          style="--tw-ring-color:#00873e">{{ old('findings_analysis', $ticket->repairReport?->findings_analysis) }}</textarea>
                                <span class="text-[11px] text-gray-400">Minimal 10 karakter penjelasan temuan teknis.</span>
                            </div>

                            {{-- Tindakan Perbaikan --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">
                                    Tindakan Perbaikan yang Dilakukan <span class="text-red-500">*</span>
                                </label>
                                <textarea name="action_taken" rows="3" required
                                          placeholder="Contoh: Penggantian bearing baru, pembersihan housing, penyetelan celah mekanik, dan pengetesan selama 15 menit..."
                                          class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-gray-50/70 border border-gray-200 rounded-xl focus:ring-2 focus:bg-white resize-y"
                                          style="--tw-ring-color:#00873e">{{ old('action_taken', $ticket->repairReport?->action_taken) }}</textarea>
                                <span class="text-[11px] text-gray-400">Minimal 10 karakter tindakan yang telah dieksekusi.</span>
                            </div>

                            {{-- Catatan Tambahan (Opsional) --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">
                                    Catatan Tambahan / Saran Pencegahan <span class="text-gray-400 font-normal">(Opsional)</span>
                                </label>
                                <textarea name="additional_notes" rows="2"
                                          placeholder="Contoh: Disarankan pengecekan pelumasan berkala tiap awal shift..."
                                          class="w-full px-3.5 py-2.5 text-xs bg-gray-50/70 border border-gray-200 rounded-xl focus:ring-2 focus:bg-white resize-y"
                                          style="--tw-ring-color:#00873e">{{ old('additional_notes', $ticket->repairReport?->additional_notes) }}</textarea>
                            </div>

                            {{-- Suku Cadang / Sparepart yang Digunakan --}}
                            <div class="pt-2 border-t border-gray-100">
                                <div class="flex items-center justify-between mb-2">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-800">Suku Cadang / Sparepart yang Digunakan</label>
                                        <p class="text-[11px] text-gray-400">Tambahkan daftar suku cadang bila ada komponen yang diganti</p>
                                    </div>
                                    <button type="button" @click="addSparepart()"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold rounded-lg border border-emerald-200 transition cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                        <span>Tambah Part</span>
                                    </button>
                                </div>

                                {{-- Spareparts Dynamic Table --}}
                                <div class="space-y-2 mt-2">
                                    <template x-for="(part, index) in spareparts" :key="index">
                                        <div class="flex items-center gap-2 bg-gray-50 p-2 rounded-xl border border-gray-200">
                                            <div class="flex-1">
                                                <input type="text" :name="`spareparts[${index}][name]`" x-model="part.name"
                                                       placeholder="Nama / Kode Sparepart (misal: Bearing 6205)"
                                                       class="w-full px-3 py-1.5 text-xs bg-white border border-gray-200 rounded-lg focus:ring-2"
                                                       style="--tw-ring-color:#00873e" required>
                                            </div>
                                            <div class="w-20">
                                                <input type="number" :name="`spareparts[${index}][qty]`" x-model="part.qty" min="1"
                                                       placeholder="Jumlah"
                                                       class="w-full px-2.5 py-1.5 text-xs bg-white border border-gray-200 rounded-lg text-center focus:ring-2"
                                                       style="--tw-ring-color:#00873e" required>
                                            </div>
                                            <div class="w-24">
                                                <input type="text" :name="`spareparts[${index}][unit]`" x-model="part.unit"
                                                       placeholder="Satuan (pcs)"
                                                       class="w-full px-2.5 py-1.5 text-xs bg-white border border-gray-200 rounded-lg text-center focus:ring-2"
                                                       style="--tw-ring-color:#00873e">
                                            </div>
                                            <button type="button" @click="removeSparepart(index)"
                                                    class="p-1.5 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </template>

                                    <div x-show="spareparts.length === 0" class="text-xs text-gray-400 italic py-2">
                                        Tidak ada penggunaan suku cadang baru (hanya penyetelan / perbaikan mekanik).
                                    </div>
                                </div>
                            </div>

                            {{-- Foto Bukti Hasil Perbaikan --}}
                            <div class="pt-2 border-t border-gray-100"
                                 x-data="{
                                    files: [],
                                    handleFiles(event) {
                                        this.files = Array.from(event.target.files).map(file => ({
                                            name: file.name,
                                            url: URL.createObjectURL(file)
                                        }));
                                    }
                                 }">
                                <label class="block text-xs font-bold text-gray-800 mb-1">
                                    Foto Bukti Hasil Perbaikan <span class="text-gray-400 font-normal">(Maks. 5 MB/foto)</span>
                                </label>

                                <label class="flex flex-col items-center justify-center gap-2 p-5 border-2 border-dashed border-gray-200 hover:border-emerald-500 rounded-2xl cursor-pointer bg-gray-50/70 hover:bg-emerald-50/30 transition text-center group">
                                    <div class="w-9 h-9 rounded-full bg-white group-hover:bg-emerald-100 text-gray-400 group-hover:text-emerald-700 border border-gray-200 group-hover:border-emerald-300 flex items-center justify-center transition shadow-2xs">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <span class="text-xs font-bold text-gray-700 group-hover:text-emerald-800">
                                        Klik untuk memilih atau mengambil foto hasil perbaikan
                                    </span>
                                    <span class="text-[11px] text-gray-400">Format: JPG, PNG, WEBP</span>
                                    <input type="file" name="repair_photos[]" multiple accept="image/*" class="hidden"
                                           @change="handleFiles($event)">
                                </label>

                                {{-- Live Image Previews --}}
                                <div class="grid grid-cols-3 gap-2.5 mt-3" x-show="files.length > 0" x-cloak>
                                    <template x-for="(file, idx) in files" :key="idx">
                                        <div class="relative aspect-video rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                                            <img :src="file.url" class="w-full h-full object-cover">
                                            <span class="absolute bottom-1 left-1 right-1 px-1.5 py-0.5 bg-black/60 text-white text-[9px] rounded truncate block" x-text="file.name"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            {{-- Tombol Submit Selesai --}}
                            <div class="pt-4 border-t border-gray-100 space-y-2">
                                <button type="submit"
                                        :disabled="submitting"
                                        class="w-full py-3.5 bg-[#00873e] hover:bg-[#007335] text-white text-xs sm:text-sm font-bold rounded-xl transition shadow-xs flex items-center justify-center gap-2 cursor-pointer active:scale-[0.99] disabled:opacity-75">
                                    <span x-show="!submitting" class="flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>Simpan &amp; Selesaikan Tiket (Closed)</span>
                                    </span>
                                    <span x-show="submitting" x-cloak class="flex items-center gap-2">
                                        <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                        <span>Menyelesaikan &amp; Menutup Tiket...</span>
                                    </span>
                                </button>
                                <p class="text-[11px] text-gray-400 text-center leading-relaxed">
                                    Setelah disimpan, tiket resmi berstatus <strong>Closed (Selesai)</strong> dan pelapor dapat memberikan ulasan penilaian performa layanan.
                                </p>
                            </div>
                        </form>
                    </div>

                </div>

            @else
                {{-- TAMPILAN JIKA STATUS SUDAH RESOLVED ATAU CLOSED --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-5 sm:p-6 space-y-5">
                    <div class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                        <div class="w-10 h-10 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-lg shrink-0">
                            ✓
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-emerald-900">Perbaikan Berhasil Diselesaikan</h3>
                            <p class="text-xs text-emerald-700 mt-0.5">
                                Laporan perbaikan telah diserahkan pada {{ ($ticket->closed_at ?? $ticket->resolved_at) ? ($ticket->closed_at ?? $ticket->resolved_at)->format('d M Y · H.i') : '-' }}.
                            </p>
                        </div>
                    </div>

                    {{-- Ringkasan Laporan Perbaikan --}}
                    @if($ticket->repairReport)
                        <div class="space-y-4 pt-1">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block mb-1">ANALISIS &amp; TEMUAN</span>
                                <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 text-xs sm:text-sm text-gray-800 leading-relaxed">
                                    {{ $ticket->repairReport->findings_analysis }}
                                </div>
                            </div>

                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block mb-1">TINDAKAN PERBAIKAN</span>
                                <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 text-xs sm:text-sm text-gray-800 leading-relaxed">
                                    {{ $ticket->repairReport->action_taken }}
                                </div>
                            </div>

                            @if($ticket->repairReport->additional_notes)
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block mb-1">CATATAN TAMBAHAN</span>
                                    <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 text-xs text-gray-700 leading-relaxed italic">
                                        &ldquo;{{ $ticket->repairReport->additional_notes }}&rdquo;
                                    </div>
                                </div>
                            @endif

                            {{-- Spareparts Yang Digunakan --}}
                            @if(!empty($ticket->repairReport->spareparts))
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block mb-1.5">SPAREPART YANG DIGUNAKAN</span>
                                    <div class="rounded-xl border border-gray-100 overflow-hidden">
                                        <table class="w-full text-left text-xs">
                                            <thead class="bg-gray-50 text-gray-600 font-bold border-b border-gray-100">
                                                <tr>
                                                    <th class="px-3 py-2">Nama Sparepart</th>
                                                    <th class="px-3 py-2 text-center">Jumlah</th>
                                                    <th class="px-3 py-2 text-center">Satuan</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-100 text-gray-800">
                                                @foreach($ticket->repairReport->spareparts as $item)
                                                    <tr>
                                                        <td class="px-3 py-2 font-medium">{{ $item['name'] ?? '-' }}</td>
                                                        <td class="px-3 py-2 text-center font-bold">{{ $item['qty'] ?? 1 }}</td>
                                                        <td class="px-3 py-2 text-center text-gray-500">{{ $item['unit'] ?? 'pcs' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif

                            {{-- Foto Hasil Perbaikan --}}
                            @if($ticket->repairAttachments->isNotEmpty())
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block mb-2">FOTO BUKTI HASIL PERBAIKAN</span>
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                        @foreach($ticket->repairAttachments as $att)
                                            <button type="button"
                                                    @click="openPreview('{{ Storage::url($att->file_path) }}')"
                                                    class="group relative block aspect-video rounded-xl overflow-hidden bg-gray-100 border border-gray-200 shadow-2xs hover:opacity-95 transition cursor-pointer">
                                                <img src="{{ Storage::url($att->file_path) }}"
                                                     alt="Foto perbaikan"
                                                     class="w-full h-full object-cover">
                                                <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                                                    </svg>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Feedback dari Pemohon jika sudah closed --}}
                    @if($ticket->feedback)
                        <div class="pt-4 border-t border-gray-100 bg-[#fefcf8] rounded-xl p-4 border border-amber-200/90">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-amber-900 uppercase tracking-wider">Ulasan &amp; Rating Pemohon</span>
                                <div class="flex items-center gap-1">
                                    <div class="flex text-amber-400">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $ticket->feedback->rating ? 'text-amber-400 fill-current' : 'text-gray-200' }}" viewBox="0 0 24 24">
                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="text-xs font-black text-amber-900 ml-1">{{ $ticket->feedback->rating }}.0</span>
                                </div>
                            </div>
                            @if($ticket->feedback->notes)
                                <p class="text-xs text-gray-700 italic bg-white rounded-lg p-2.5 border border-amber-100 leading-relaxed">
                                    &ldquo;{{ $ticket->feedback->notes }}&rdquo;
                                </p>
                            @endif
                        </div>
                    @else
                        <div class="p-3 bg-gray-50 rounded-xl border border-gray-200 text-xs text-gray-500 text-center">
                            Menunggu konfirmasi verifikasi dan rating kepuasan dari operator pelapor.
                        </div>
                    @endif
                </div>
            @endif

        </div>

    </div>

    {{-- ============================================================ --}}
    {{-- MODAL LIGHTBOX PHOTO PREVIEW --}}
    {{-- ============================================================ --}}
    <div x-show="previewModalOpen" x-cloak
         class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4"
         @click.self="previewModalOpen = false"
         @keydown.escape.window="previewModalOpen = false">
        <div class="relative max-w-4xl max-h-[90vh] bg-transparent rounded-2xl overflow-hidden flex flex-col items-center">
            <button type="button" @click="previewModalOpen = false"
                    class="absolute top-2 right-2 w-9 h-9 rounded-full bg-black/60 text-white flex items-center justify-center hover:bg-black transition cursor-pointer text-lg font-bold">
                &times;
            </button>
            <img :src="previewImageUrl" class="max-w-full max-h-[85vh] object-contain rounded-xl shadow-2xl">
        </div>
    </div>

</div>
</x-admin-layout>
