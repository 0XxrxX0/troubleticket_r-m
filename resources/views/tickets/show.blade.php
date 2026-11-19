@php
    $techs = isset($availableTechnicians) && $availableTechnicians->isNotEmpty()
        ? $availableTechnicians
        : \App\Models\User::where('role', 'technician')->where('is_active', true)->get();

    $isAdmin = auth()->user()?->isAdmin() ?? false;
    $isResolved = in_array($ticket->status, ['resolved', 'closed']);
    $canIntervene = $isAdmin && ! $isResolved;

    $pageTitle = $canIntervene ? 'Manajemen Tiket & Intervensi' : 'Detail Tiket ' . $ticket->ticket_number;

    $priorityStatusColors = [
        'critical' => 'bg-red-50 text-red-700 border-red-200',
        'high'     => 'bg-amber-50 text-amber-700 border-amber-200',
        'medium'   => 'bg-yellow-50 text-yellow-700 border-yellow-200',
        'low'      => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    ];

    $statusColorClass = match($ticket->status) {
        'open' => 'bg-blue-50 text-blue-700 border-blue-200',
        'in_progress' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
        'resolved' => 'bg-teal-50 text-teal-700 border-teal-200',
        'closed' => 'bg-gray-100 text-gray-700 border-gray-200',
        default => 'bg-gray-100 text-gray-600 border-gray-200',
    };
@endphp

<x-admin-layout :title="$pageTitle">

    <div class="p-4 sm:p-5 lg:p-6 pb-12 space-y-4 lg:space-y-6">

        {{-- ============================================================ --}}
        {{-- PAGE HEADER & BREADCRUMB --}}
        {{-- ============================================================ --}}
        <div>
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                <div>
                    <h1 class="text-xl font-black text-gray-900 tracking-tight">
                        {{ $canIntervene ? 'Manajemen Tiket & Intervensi' : 'Detail Tiket ' . $ticket->ticket_number }}
                    </h1>
                    <p class="text-xs text-gray-500 mt-0.5">
                        {{ $canIntervene ? 'Atur tingkat urgensi dan penugasan teknisi sesuai kondisi operasional.' : 'Informasi detail kerusakan mesin, laporan perbaikan, dan status penyelesaian.' }}
                    </p>
                </div>
                {{-- LIVE SYNC badge --}}
                <div class="flex items-center space-x-2 shrink-0">
                    <span class="inline-flex items-center text-[11px] font-bold text-gray-600">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                        LIVE SYNC
                    </span>
                </div>
            </div>

            {{-- Breadcrumb --}}
            <nav class="mt-3 flex items-center space-x-1.5 text-xs text-gray-400">
                @if(auth()->user()?->isTechnician())
                    <a href="{{ route('dashboard', ['tab' => 'pekerjaan']) }}" class="hover:text-emerald-700 font-medium">Pekerjaan Saya</a>
                    <span>/</span>
                    <span class="text-gray-700 font-semibold">{{ $ticket->ticket_number }}</span>
                @else
                    <a href="{{ route('tickets.index') }}" class="hover:text-emerald-700 font-medium">Monitoring Tiket</a>
                    <span>/</span>
                    <span class="text-gray-500 font-medium">{{ $ticket->ticket_number }}</span>
                    @if($canIntervene)
                        <span>/</span>
                        <span class="text-gray-700 font-semibold">Intervensi</span>
                    @endif
                @endif
            </nav>
        </div>

        {{-- ============================================================ --}}
        {{-- MAIN CONTENT --}}
        {{-- ============================================================ --}}
        <div class="grid grid-cols-1 {{ $canIntervene ? 'lg:grid-cols-3' : 'lg:grid-cols-1 max-w-4xl' }} gap-6 items-start">

            {{-- ======================================================== --}}
            {{-- MAIN COLUMN: Ticket Detail & Timeline --}}
            {{-- ======================================================== --}}
            <div class="{{ $canIntervene ? 'lg:col-span-2' : 'lg:col-span-1' }} space-y-6">

                {{-- MAIN TICKET CARD --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 space-y-5">

                    {{-- Top row: ID Tiket & Status / Priority Pills --}}
                    <div class="flex items-center justify-between">
                        <span class="text-base font-bold text-gray-900 tracking-tight">{{ $ticket->ticket_number }}</span>
                        <div class="flex items-center space-x-2">
                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-xs font-bold border {{ $statusColorClass }} uppercase">
                                {{ strtoupper(str_replace('_', ' ', $ticket->status)) }}
                            </span>
                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-xs font-bold border {{ $priorityStatusColors[$ticket->priority] ?? 'bg-gray-100 text-gray-600' }} uppercase">
                                {{ strtoupper($ticket->priority) }}
                            </span>
                        </div>
                    </div>

                    {{-- Machine Name --}}
                    <div>
                        <h2 class="text-xl font-extrabold text-gray-900 tracking-tight">{{ $ticket->machine->name }}</h2>
                    </div>

                    {{-- 4 Info Boxes in Light Mint Background --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="bg-[#f2f8f4] rounded-xl p-3 border border-emerald-50/50">
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">ID MESIN</div>
                            <div class="text-xs font-bold text-gray-800 mt-1">{{ $ticket->machine->asset_code }}</div>
                        </div>
                        <div class="bg-[#f2f8f4] rounded-xl p-3 border border-emerald-50/50">
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">PLANT / AREA</div>
                            <div class="text-xs font-bold text-gray-800 mt-1">{{ $ticket->machine->plant->name }}</div>
                        </div>
                        <div class="bg-[#f2f8f4] rounded-xl p-3 border border-emerald-50/50">
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">LOKASI LINE</div>
                            <div class="text-xs font-bold text-gray-800 mt-1">{{ $ticket->machine->line_area ?? ($ticket->machine->department?->name ?? 'Engineering') }}</div>
                        </div>
                        <div class="bg-[#f2f8f4] rounded-xl p-3 border border-emerald-50/50">
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">DILAPORKAN</div>
                            <div class="text-xs font-bold text-gray-800 mt-1">{{ $ticket->created_at->format('d M Y · H.i') }}</div>
                        </div>
                    </div>

                    {{-- Deskripsi Kerusakan --}}
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2 flex-wrap">
                            <h3 class="text-xs font-bold text-gray-800">Deskripsi Kerusakan</h3>
                            @if($ticket->problem_type)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-200/80">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    <span>Jenis: {{ $ticket->problem_type }}</span>
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-600 leading-relaxed bg-white">{{ $ticket->clean_description ?: $ticket->description }}</p>
                    </div>

                    {{-- Lampiran dari Operator --}}
                    <div>
                        <h3 class="text-xs font-semibold text-gray-800 mb-2.5">Lampiran dari Operator</h3>
                        <div class="grid grid-cols-3 gap-3">
                            @if ($ticket->damageAttachments->isNotEmpty())
                                @foreach ($ticket->damageAttachments as $index => $att)
                                    <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank"
                                       class="bg-[#f4faf6] border border-emerald-100/80 rounded-xl p-4 flex flex-col items-center justify-center text-center hover:bg-emerald-50 transition group aspect-video">
                                        <img src="{{ asset('storage/' . $att->file_path) }}" alt="{{ $att->file_name }}" class="max-h-16 object-contain rounded mb-1">
                                        <span class="text-[11px] text-gray-500 font-medium">Foto kerusakan {{ $index + 1 }}</span>
                                    </a>
                                @endforeach
                                @for ($i = $ticket->damageAttachments->count() + 1; $i <= 3; $i++)
                                    <div class="bg-[#f4faf6] border border-emerald-100/80 rounded-xl p-4 flex flex-col items-center justify-center text-center aspect-video">
                                        <div class="w-8 h-8 rounded border border-emerald-400/50 flex items-center justify-center text-emerald-600 mb-1.5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <span class="text-[11px] text-gray-400">Foto kerusakan {{ $i }}</span>
                                    </div>
                                @endfor
                            @else
                                @for ($i = 1; $i <= 3; $i++)
                                    <div class="bg-[#f4faf6] border border-emerald-100/80 rounded-xl p-4 flex flex-col items-center justify-center text-center aspect-video">
                                        <div class="w-8 h-8 rounded border border-emerald-400/50 flex items-center justify-center text-emerald-600 mb-1.5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <span class="text-[11px] text-gray-500 font-medium">Foto kerusakan {{ $i }}</span>
                                    </div>
                                @endfor
                            @endif
                        </div>
                    </div>

                    {{-- Aktivitas & Respons Teknisi --}}
                    <div class="mt-6 pt-5 border-t border-gray-100">
                        <h3 class="text-xs font-bold text-gray-800 mb-3">Aktivitas & Respons Teknisi</h3>
                        <div class="space-y-4">
                            {{-- Row 1: Tiket dibuat --}}
                            <div class="flex items-start justify-between">
                                <div class="flex items-start space-x-2.5">
                                    <div class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-gray-800">Tiket dibuat oleh {{ $ticket->reporter->name }}</div>
                                        <div class="text-[11px] text-gray-400">Operator · {{ $ticket->reporter->department?->name ?? 'Utility' }}</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-[11px] text-gray-400">{{ $ticket->created_at->format('H.i') }}</div>
                                    <div class="text-[10px] font-bold text-gray-500 uppercase">OPEN</div>
                                </div>
                            </div>

                            {{-- Row 2: Klaim / Penugasan Teknisi --}}
                            @if ($ticket->activeAssignment)
                                <div class="flex items-start justify-between">
                                    <div class="flex items-start space-x-2.5">
                                        <div class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        <div>
                                            <div class="text-xs font-bold text-gray-800">{{ $ticket->activeAssignment->technician->name }} mengklaim tiket</div>
                                            <div class="text-[11px] text-gray-400">Teknisi R&M · {{ $ticket->activeAssignment->technician->department?->name ?? 'Maintenance' }}</div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-[11px] text-gray-400">{{ $ticket->activeAssignment->assigned_at?->format('H.i') ?? '-' }}</div>
                                        <div class="text-[10px] font-bold text-emerald-600 uppercase">{{ strtoupper(str_replace('_', ' ', $ticket->status)) }}</div>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-start justify-between">
                                    <div class="flex items-start space-x-2.5">
                                        <div class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        <div>
                                            <div class="text-xs font-bold text-gray-800">Belum ada teknisi yang melakukan klaim</div>
                                            <div class="text-[11px] text-gray-400">Menunggu penugasan teknisi</div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-[11px] text-gray-400">—</div>
                                        <div class="text-[10px] font-bold text-gray-400 uppercase">WAITING</div>
                                    </div>
                                </div>
                            @endif

                            {{-- Other status histories if any --}}
                            @foreach ($ticket->statusHistories->where('reason', '!=', null)->take(4) as $hist)
                                @if (!str_contains($hist->reason, 'Tiket dibuat'))
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-start space-x-2.5">
                                            <div class="w-5 h-5 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center shrink-0 mt-0.5">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                            </div>
                                            <div>
                                                <div class="text-xs font-semibold text-gray-700">{{ $hist->reason }}</div>
                                                @if ($hist->notes)
                                                    <div class="text-[10px] text-gray-400 italic">"{{ $hist->notes }}"</div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-[11px] text-gray-400">{{ $hist->created_at->format('H.i') }}</div>
                                            <div class="text-[10px] font-bold text-gray-500 uppercase">{{ strtoupper(str_replace('_', ' ', $hist->to_status)) }}</div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                </div>

                {{-- REPAIR REPORT & OPERATOR CONFIRMATION (If Applicable) --}}
                @if ($ticket->repairReport)
                    <div class="bg-white rounded-2xl border border-emerald-100 shadow-xs p-6 space-y-4">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                            <h3 class="text-sm font-bold text-emerald-800 flex items-center">
                                <svg class="w-4 h-4 me-1.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Laporan Hasil Tindakan Perbaikan (Teknisi)
                            </h3>
                            <span class="text-xs text-gray-400">Oleh: <strong class="text-gray-700">{{ $ticket->repairReport->technician->name }}</strong></span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-emerald-50/40 p-3.5 rounded-xl border border-emerald-100/60">
                                <span class="text-xs font-bold text-emerald-800 uppercase block mb-1">Analisis / Akar Masalah:</span>
                                <p class="text-xs text-gray-800">{{ $ticket->repairReport->findings_analysis }}</p>
                            </div>
                            <div class="bg-emerald-50/40 p-3.5 rounded-xl border border-emerald-100/60">
                                <span class="text-xs font-bold text-emerald-800 uppercase block mb-1">Tindakan Perbaikan:</span>
                                <p class="text-xs text-gray-800">{{ $ticket->repairReport->action_taken }}</p>
                            </div>
                        </div>
                        @if ($ticket->repairAttachments->isNotEmpty())
                            <div>
                                <span class="block text-xs font-bold text-gray-500 uppercase mb-2">Foto Hasil Perbaikan:</span>
                                <div class="grid grid-cols-3 gap-3">
                                    @foreach ($ticket->repairAttachments as $rAtt)
                                        <a href="{{ asset('storage/' . $rAtt->file_path) }}" target="_blank" class="block rounded-xl overflow-hidden border border-gray-200 aspect-video bg-gray-50">
                                            <img src="{{ asset('storage/' . $rAtt->file_path) }}" alt="{{ $rAtt->file_name }}" class="w-full h-full object-cover">
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                @if ($ticket->feedback)
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-2 mb-3">
                            <h3 class="text-sm font-bold text-gray-900">Ulasan & Rating Konfirmasi Pelapor</h3>
                            <span class="text-xs text-gray-400">{{ $ticket->feedback->confirmed_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex items-center space-x-2 mb-2">
                            @if ($ticket->feedback->rating)
                                <span class="text-base text-amber-500 font-bold">{{ str_repeat('★', $ticket->feedback->rating) }}</span>
                                <span class="text-xs font-bold text-gray-700">({{ $ticket->feedback->rating }} / 5)</span>
                            @else
                                <span class="text-xs font-bold text-red-600">Perbaikan ditolak</span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-600 bg-gray-50 p-3 rounded-lg border border-gray-100">
                            {{ $ticket->feedback->notes ?: 'Tidak ada catatan ulasan tambahan.' }}
                        </p>
                    </div>
                @endif

            </div>

            @if($canIntervene)
                {{-- ======================================================== --}}
                {{-- RIGHT COLUMN (1 Col): Kontrol Intervensi Admin --}}
                {{-- ======================================================== --}}
                <div class="lg:col-span-1 space-y-6">

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 space-y-5">
                        <h3 class="text-sm font-bold text-gray-900">Kontrol Intervensi Admin</h3>

                        {{-- ── 1. Ubah Prioritas ── --}}
                        <div x-data="{ selectedPriority: '{{ $ticket->priority }}' }">
                            <label class="block text-xs text-gray-600 font-medium mb-2">Ubah Prioritas</label>
                            <form method="POST" action="{{ route('tickets.intervene', $ticket) }}">
                                @csrf
                                <input type="hidden" name="action_type" value="change_priority">
                                <input type="hidden" name="new_priority" :value="selectedPriority">

                                <div class="grid grid-cols-4 gap-2 mb-3">
                                    <button type="button" @click="selectedPriority = 'critical'"
                                        :class="selectedPriority === 'critical' ? 'bg-red-50 border-red-300 text-red-700 font-bold' : 'bg-white border-red-200 text-red-600 hover:bg-red-50'"
                                        class="py-1.5 px-1 text-center text-xs rounded-lg border transition">
                                        Critical
                                    </button>
                                    <button type="button" @click="selectedPriority = 'high'"
                                        :class="selectedPriority === 'high' ? 'bg-amber-50 border-amber-300 text-amber-700 font-bold' : 'bg-white border-amber-200 text-amber-600 hover:bg-amber-50'"
                                        class="py-1.5 px-1 text-center text-xs rounded-lg border transition">
                                        High
                                    </button>
                                    <button type="button" @click="selectedPriority = 'medium'"
                                        :class="selectedPriority === 'medium' ? 'bg-amber-50 border-amber-300 text-amber-700 font-bold' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-50'"
                                        class="py-1.5 px-1 text-center text-xs rounded-lg border transition">
                                        Medium
                                    </button>
                                    <button type="button" @click="selectedPriority = 'low'"
                                        :class="selectedPriority === 'low' ? 'bg-emerald-50 border-emerald-300 text-emerald-700 font-bold' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-50'"
                                        class="py-1.5 px-1 text-center text-xs rounded-lg border transition">
                                        Low
                                    </button>
                                </div>

                                <button type="submit" class="w-full py-2.5 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-xs rounded-lg shadow-xs transition">
                                    Simpan Prioritas
                                </button>
                            </form>
                        </div>

                        {{-- ── 2. Manual Assign / Override ── --}}
                        <div>
                            <div class="text-xs font-bold text-gray-800 mb-2">Manual Assign / Override</div>
                            <form method="POST" action="{{ route('tickets.intervene', $ticket) }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="action_type" value="reassign_technician">

                                <div>
                                    <label class="block text-xs text-gray-600 font-medium mb-1.5">Teknisi yang ditugaskan</label>
                                    <select name="new_technician_id" required class="w-full text-xs rounded-lg border-gray-200 bg-gray-50/50 py-2.5 px-3 focus:border-emerald-500 focus:ring-emerald-500">
                                        <option value="">Pilih teknisi R&M ▾</option>
                                        @foreach($techs as $tech)
                                            <option value="{{ $tech->id }}" {{ $ticket->activeAssignment?->technician_id === $tech->id ? 'selected' : '' }}>
                                                {{ $tech->name }} ({{ $tech->department?->name ?? 'Maintenance' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs text-gray-600 font-medium mb-1.5">Alasan pengalihan (opsional)</label>
                                    <textarea name="reason" rows="3" placeholder="Contoh: Teknisi sebelumnya sedang menangani pekerjaan urgent." class="w-full text-xs rounded-lg border-gray-200 bg-gray-50/50 p-2.5 focus:border-emerald-500 focus:ring-emerald-500 placeholder-gray-400"></textarea>
                                </div>

                                <button type="submit" class="w-full py-2.5 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-xs rounded-lg shadow-xs transition">
                                    Alihkan / Tetapkan Teknisi
                                </button>
                            </form>
                        </div>

                        {{-- ── 3. Catatan Audit ── --}}
                        <div class="p-3.5 bg-[#f2f8f4] border border-emerald-50/50 rounded-xl">
                            <div class="text-xs font-bold text-gray-800 mb-0.5">Catatan Audit</div>
                            <div class="text-[11px] text-gray-500 leading-relaxed">
                                Setiap perubahan prioritas dan penugasan dicatat beserta admin, waktu, dan alasannya.
                            </div>
                        </div>

                    </div>

                </div>
            @endif

        </div>

    </div>
</x-admin-layout>
