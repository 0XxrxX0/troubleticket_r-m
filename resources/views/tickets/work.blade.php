<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Detail Pekerjaan {{ $ticket->ticket_number }} — SIMWT</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background-color: #f5f7f5; }
        .bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; background: #fff; border-top: 1px solid #e5e7eb; z-index: 50; }
        .priority-critical { background-color: #fee2e2; color: #b91c1c; }
        .priority-high     { background-color: #ffedd5; color: #c2410c; }
        .priority-medium   { background-color: #fef9c3; color: #854d0e; }
        .priority-low      { background-color: #dbeafe; color: #1d4ed8; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen font-sans antialiased">

@php
    $priority = $ticket->priority;
    $badgeClass = match($priority) {
        'critical' => 'priority-critical',
        'high'     => 'priority-high',
        'medium'   => 'priority-medium',
        default    => 'priority-low',
    };
    $isPending   = $ticket->status === 'pending';
    $isResolved  = in_array($ticket->status, ['resolved', 'closed']);
    $currentStatus = $ticket->status; // in_progress | pending | resolved | closed
    $machine     = $ticket->machine;
    $locationStr = collect([
        $machine->line_area ?? null,
        $machine->specific_location ?? null,
        $machine->plant->name ?? null,
    ])->filter()->implode(' · ');
@endphp

<div class="max-w-md mx-auto pb-28" x-data="{
    selectedStatus: '{{ $currentStatus === 'pending' ? 'pending' : ($isResolved ? 'resolved' : 'in_progress') }}',
    showPendingNote: false,
    isResolved: {{ $isResolved ? 'true' : 'false' }},
    init() {
        this.showPendingNote = this.selectedStatus === 'pending';
        this.$watch('selectedStatus', v => { this.showPendingNote = v === 'pending'; });
    }
}">

    {{-- ===== HEADER ===== --}}
    <div class="px-4 pt-4 pb-4 bg-white border-b border-gray-100">
        {{-- Top Bar with back link & logout --}}
        <div class="flex items-center justify-between pb-3 mb-2 border-b border-gray-100">
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard') }}?tab=pekerjaan"
                   class="p-1 rounded-lg hover:bg-gray-100 transition" style="color:#00873e">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <p class="text-xs font-bold tracking-widest uppercase" style="color:#00873e">PEKERJAAN AKTIF</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari sistem?')">
                @csrf
                <button type="submit"
                    class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 active:scale-95 rounded-xl transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
        <h1 class="text-2xl font-black text-gray-900 mt-1">Detail Pekerjaan</h1>
        <p class="text-sm text-gray-500 mt-0.5">Periksa keluhan, update status, dan catat tindakan.</p>
    </div>

    @if(session('success'))
        <div class="mx-4 mt-3 p-3 bg-green-50 border border-green-200 rounded-xl text-sm text-green-800 font-medium">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mx-4 mt-3 p-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-800 font-medium">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    {{-- ===== TICKET INFO CARD ===== --}}
    <div class="mx-4 mt-4 bg-white rounded-2xl border border-gray-200 shadow-sm p-4">

        {{-- Ticket # + Priority --}}
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-gray-400">{{ $ticket->ticket_number }}</span>
            <span class="px-2.5 py-0.5 rounded text-[11px] font-bold {{ $badgeClass }}">{{ strtoupper($priority) }}</span>
        </div>

        {{-- Machine Name --}}
        <h2 class="text-xl font-black text-gray-900 leading-tight">{{ $machine->name ?? '-' }}</h2>
        <p class="text-xs text-gray-400 mt-0.5">ID Mesin &middot; {{ $machine->asset_code ?? '-' }}</p>

        {{-- Location Box --}}
        @if($locationStr)
        <div class="mt-3 p-3 rounded-xl" style="background:#f0f9f3">
            <p class="text-[10px] font-bold uppercase tracking-widest" style="color:#00873e">LOKASI MESIN</p>
            <p class="text-sm font-medium text-gray-800 mt-1">{{ $locationStr }}</p>
        </div>
        @endif

        {{-- Reported At --}}
        <div class="mt-3">
            <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400">DILAPORKAN</p>
            <p class="text-sm font-medium text-gray-800 mt-0.5">{{ $ticket->created_at->format('d M Y · H.i') }}</p>
        </div>

        <hr class="my-4 border-gray-100">

        {{-- Problem Detail --}}
        <h3 class="text-sm font-bold" style="color:#00873e">Detail masalah dari operator</h3>
        <p class="text-sm text-gray-600 mt-2 leading-relaxed">{{ $ticket->description }}</p>

        {{-- Damage Photos --}}
        @if($ticket->damageAttachments->isNotEmpty())
            <p class="text-xs font-semibold text-gray-500 mt-4 mb-2">Foto kerusakan dari operator</p>
            <div class="grid grid-cols-2 gap-2">
                @foreach($ticket->damageAttachments as $att)
                    <a href="{{ Storage::url($att->file_path) }}" target="_blank"
                       class="block aspect-video rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                        <img src="{{ Storage::url($att->file_path) }}"
                             alt="Foto kerusakan"
                             class="w-full h-full object-cover">
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ===== UPDATE STATUS ===== --}}
    @if(!$isResolved)
    <div class="mx-4 mt-4 bg-white rounded-2xl border border-gray-200 shadow-sm p-4">
        <h3 class="text-sm font-bold text-gray-900 mb-3">Update status pekerjaan</h3>

        <form method="POST" action="{{ route('tickets.update-status', $ticket) }}" id="statusForm">
            @csrf

            {{-- IN PROGRESS --}}
            <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer mb-2 transition"
                   :class="selectedStatus === 'in_progress'
                       ? 'border-green-500 bg-green-50'
                       : 'border-gray-200 bg-white'">
                <input type="radio" name="status" value="in_progress"
                       x-model="selectedStatus" class="hidden">
                <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center flex-shrink-0 transition"
                     :class="selectedStatus === 'in_progress' ? 'border-green-600 bg-green-600' : 'border-gray-300'">
                    <svg x-show="selectedStatus === 'in_progress'" class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-900 uppercase">IN PROGRESS</p>
                    <p class="text-xs text-gray-400">Sedang dikerjakan</p>
                </div>
            </label>

            {{-- PENDING SPAREPART --}}
            <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer mb-2 transition"
                   :class="selectedStatus === 'pending'
                       ? 'border-amber-400 bg-amber-50'
                       : 'border-gray-200 bg-white'">
                <input type="radio" name="status" value="pending"
                       x-model="selectedStatus" class="hidden">
                <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center flex-shrink-0 transition"
                     :class="selectedStatus === 'pending' ? 'border-amber-500 bg-amber-500' : 'border-gray-300'">
                    <svg x-show="selectedStatus === 'pending'" class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-900 uppercase">PENDING SPAREPART</p>
                    <p class="text-xs text-gray-400">Menunggu suku cadang</p>
                </div>
            </label>

            {{-- Pending notes (shown when pending selected) --}}
            <div x-show="showPendingNote" x-cloak class="mb-2 pl-2">
                <input type="hidden" name="pending_reason" value="Menunggu Sparepart">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan (opsional)</label>
                <input type="text" name="pending_notes"
                       placeholder="Contoh: Menunggu bearing 6205-2RS dari gudang..."
                       class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2"
                       style="--tw-ring-color:#00873e"
                       value="{{ $ticket->pending_notes ?? '' }}">
            </div>

            {{-- SELESAI (Resolved) --}}
            <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition"
                   :class="selectedStatus === 'resolved'
                       ? 'border-green-500 bg-green-50'
                       : 'border-gray-200 bg-white'">
                <input type="radio" name="status" value="resolved"
                       x-model="selectedStatus" class="hidden">
                <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center flex-shrink-0 transition"
                     :class="selectedStatus === 'resolved' ? 'border-green-600 bg-green-600' : 'border-gray-300'">
                    <svg x-show="selectedStatus === 'resolved'" class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-900 uppercase">SELESAI</p>
                    <p class="text-xs text-gray-400">Perbaikan selesai</p>
                </div>
            </label>
        </form>
    </div>

    {{-- ===== LAPORAN PERBAIKAN ===== --}}
    <div class="mx-4 mt-4 bg-white rounded-2xl border border-gray-200 shadow-sm p-4">
        <h3 class="text-sm font-bold text-gray-900">Laporan Perbaikan</h3>
        <p class="text-xs text-gray-400 mt-0.5 mb-4">Catat tindakan yang dilakukan agar riwayat pekerjaan dapat ditelusuri.</p>

        <form method="POST" action="{{ route('tickets.submit-repair', $ticket) }}" enctype="multipart/form-data" id="repairForm">
            @csrf

            {{-- Findings --}}
            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Analisis / Temuan Masalah</label>
                <textarea name="findings_analysis" rows="2"
                    placeholder="Contoh: Ditemukan bearing aus dan relay overload trip..."
                    class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 resize-none"
                    style="--tw-ring-color:#00873e">{{ old('findings_analysis', $ticket->repairReport?->findings_analysis) }}</textarea>
            </div>

            {{-- Action Taken --}}
            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Tindakan perbaikan</label>
                <textarea name="action_taken" rows="3"
                    placeholder="Contoh: Pemeriksaan motor, reset overload relay, pengecekan belt dan uji coba operasional..."
                    class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 resize-none"
                    style="--tw-ring-color:#00873e">{{ old('action_taken', $ticket->repairReport?->action_taken) }}</textarea>
            </div>

            {{-- Repair Photos --}}
            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-700 mb-2">Foto bukti hasil perbaikan</label>

                {{-- Existing repair photos --}}
                @if($ticket->repairAttachments->isNotEmpty())
                    <div class="grid grid-cols-2 gap-2 mb-3">
                        @foreach($ticket->repairAttachments as $att)
                            <a href="{{ Storage::url($att->file_path) }}" target="_blank"
                               class="block aspect-video rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                                <img src="{{ Storage::url($att->file_path) }}"
                                     alt="Foto perbaikan"
                                     class="w-full h-full object-cover">
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Upload area --}}
                <label for="repairPhotos"
                       class="flex flex-col items-center justify-center gap-1.5 p-4 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition text-center">
                    <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center" style="border-color:#00873e; color:#00873e">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <span class="text-xs font-semibold text-gray-600">Tambah foto hasil perbaikan</span>
                    <span class="text-[11px] text-gray-400">JPG / PNG / WEBP · Maks. 10 Mb</span>
                    <input id="repairPhotos" type="file" name="repair_photos[]"
                           accept="image/*" multiple class="hidden">
                </label>
                <div id="photoPreview" class="grid grid-cols-2 gap-2 mt-2 hidden"></div>
            </div>

            {{-- Submit --}}
            <button type="submit"
                onclick="
                    if(!document.querySelector('textarea[name=findings_analysis]').value.trim() || !document.querySelector('textarea[name=action_taken]').value.trim()) {
                        alert('Isi analisis/temuan dan tindakan perbaikan terlebih dahulu.');
                        return false;
                    }
                    if(!confirm('Simpan laporan perbaikan? Status tiket akan berubah menjadi RESOLVED.')) return false;
                    // Set status to resolved when submitting repair
                    document.querySelector('input[value=resolved]').checked = true;
                "
                class="w-full py-3.5 rounded-xl text-white font-bold text-sm flex items-center justify-center gap-2 transition active:opacity-80"
                style="background:#00873e">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Update Pekerjaan
            </button>

            <p class="text-[11px] text-gray-400 text-center mt-2">Pastikan status, catatan tindakan, dan foto bukti sudah sesuai sebelum menyimpan.</p>
        </form>

        {{-- Separate: update status only (not submit repair) --}}
        <div class="mt-4 pt-3 border-t border-gray-100">
            <button type="button"
                onclick="
                    if(confirm('Update status saja (tanpa laporan perbaikan)?')) {
                        document.getElementById('statusForm').submit();
                    }
                "
                class="w-full py-2.5 rounded-xl border text-sm font-semibold transition"
                :class="selectedStatus === 'pending' ? 'border-amber-400 text-amber-700' : 'border-green-500 text-green-700'">
                Update Status Saja
            </button>
        </div>
    </div>

    @else
    {{-- ===== RESOLVED / CLOSED STATE ===== --}}
    <div class="mx-4 mt-4 bg-white rounded-2xl border border-gray-200 shadow-sm p-4">
        <div class="flex items-center gap-2 mb-3">
            <div class="w-8 h-8 rounded-full flex items-center justify-center" style="background:#f0f9f3">
                <svg class="w-4 h-4" style="color:#00873e" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-900">Perbaikan Selesai</p>
                <p class="text-xs text-gray-400">Status: {{ strtoupper($ticket->status) }}</p>
            </div>
        </div>

        @if($ticket->repairReport)
            <div class="bg-gray-50 rounded-xl p-3 text-xs text-gray-700 space-y-2">
                <div>
                    <span class="font-bold text-gray-500 uppercase tracking-wide text-[10px]">TEMUAN / ANALISIS</span>
                    <p class="mt-1">{{ $ticket->repairReport->findings_analysis ?? '-' }}</p>
                </div>
                <div>
                    <span class="font-bold text-gray-500 uppercase tracking-wide text-[10px]">TINDAKAN</span>
                    <p class="mt-1">{{ $ticket->repairReport->action_taken ?? '-' }}</p>
                </div>
                @if($ticket->repairReport->additional_notes)
                <div>
                    <span class="font-bold text-gray-500 uppercase tracking-wide text-[10px]">CATATAN</span>
                    <p class="mt-1">{{ $ticket->repairReport->additional_notes }}</p>
                </div>
                @endif
            </div>
        @endif

        @if($ticket->repairAttachments->isNotEmpty())
            <p class="text-xs font-semibold text-gray-500 mt-3 mb-2">Foto hasil perbaikan</p>
            <div class="grid grid-cols-2 gap-2">
                @foreach($ticket->repairAttachments as $att)
                    <a href="{{ Storage::url($att->file_path) }}" target="_blank"
                       class="block aspect-video rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                        <img src="{{ Storage::url($att->file_path) }}" alt="Foto perbaikan" class="w-full h-full object-cover">
                    </a>
                @endforeach
            </div>
        @endif
    </div>
    @endif

    {{-- ===== BOTTOM NAVIGATION ===== --}}
    <nav class="bottom-nav">
        <div class="grid grid-cols-3 h-16 items-center px-4">
            {{-- Tiket Masuk --}}
            <a href="{{ route('dashboard') }}?tab=masuk"
               class="flex flex-col items-center justify-center text-xs font-semibold text-gray-400 py-1 gap-0.5">
                <svg class="w-5 h-5" fill="none" stroke="#9ca3af" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span>Tiket Masuk</span>
            </a>

            {{-- Pekerjaan (active) --}}
            <a href="{{ route('dashboard') }}?tab=pekerjaan"
               class="flex flex-col items-center justify-center text-xs font-bold py-1.5 px-3 rounded-2xl bg-[#eef8f1] gap-0.5" style="color:#00873e">
                <svg class="w-5 h-5" fill="none" stroke="#00873e" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Pekerjaan</span>
            </a>

            {{-- Riwayat --}}
            <a href="{{ route('dashboard') }}?tab=riwayat"
               class="flex flex-col items-center justify-center text-xs font-semibold text-gray-400 py-1 gap-0.5">
                <svg class="w-5 h-5" fill="none" stroke="#9ca3af" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Riwayat</span>
            </a>
        </div>
        {{-- Branding & Footer Logout --}}
        <div class="flex items-center justify-center gap-2 text-[10px] text-gray-400 pb-1">
            <span>SIMWT · PT Mada Wikri Tunggal</span>
            <span>&bull;</span>
            <form method="POST" action="{{ route('logout') }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin keluar?')">
                @csrf
                <button type="submit" class="text-red-500 hover:text-red-700 underline font-semibold">Keluar</button>
            </form>
        </div>
    </nav>

</div>{{-- /x-data --}}

<script>
    // Photo preview on file select
    document.getElementById('repairPhotos')?.addEventListener('change', function(e) {
        const preview = document.getElementById('photoPreview');
        preview.innerHTML = '';
        if (this.files.length) {
            preview.classList.remove('hidden');
            Array.from(this.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = ev => {
                    const div = document.createElement('div');
                    div.className = 'aspect-video rounded-xl overflow-hidden bg-gray-100 border border-gray-200';
                    div.innerHTML = `<img src="${ev.target.result}" class="w-full h-full object-cover">`;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        } else {
            preview.classList.add('hidden');
        }
    });
</script>

</body>
</html>
