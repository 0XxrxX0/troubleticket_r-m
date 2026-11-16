<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Pantau Status Tiket {{ $ticket->ticket_number }} - SIMWT</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#f7f9f8] text-slate-800 antialiased font-sans min-h-screen py-5 sm:py-8 px-3.5 sm:px-4">

    <div class="max-w-xl mx-auto space-y-4">

        {{-- ============================================================ --}}
        {{-- SUCCESS TOAST (AFTER CREATION) --}}
        {{-- ============================================================ --}}
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl p-3.5 text-xs flex items-center justify-between shadow-2xs">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="font-bold">{{ session('success') }}</span>
                </div>
                <span class="text-[10px] text-emerald-700 font-semibold">Tersimpan</span>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- PAGE HEADER --}}
        {{-- ============================================================ --}}
        <div class="pt-1 flex items-start justify-between">
            <div>
                <span class="text-[11px] font-black uppercase tracking-wider text-[#00873e] block mb-0.5">MONITORING TIKET</span>
                <h1 class="text-2xl sm:text-3xl font-black text-[#1a3c2e] tracking-tight">Pantau Status Tiket</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Pantau progres tiket dan teknisi R&M.</p>
            </div>
            <button type="button"
                    onclick="window.location.reload()"
                    title="Perbarui status"
                    class="mt-1 w-9 h-9 rounded-xl bg-white hover:bg-emerald-50 text-emerald-700 border border-gray-200 flex items-center justify-center text-sm font-bold shadow-2xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
            </button>
        </div>

        {{-- ============================================================ --}}
        {{-- CARD 1: TICKET & MACHINE SUMMARY --}}
        {{-- ============================================================ --}}
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 space-y-3.5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black text-gray-800 tracking-wide uppercase">
                    TIKET {{ $ticket->ticket_number }}
                </span>

                @php
                    $statusConfig = match($ticket->status) {
                        'open' => ['label' => 'OPEN', 'class' => 'bg-blue-100 text-blue-800'],
                        'in_progress' => ['label' => 'IN PROGRESS', 'class' => 'bg-[#bbf7d0] text-emerald-900'],
                        'pending' => ['label' => 'PENDING', 'class' => 'bg-amber-100 text-amber-900'],
                        'resolved' => ['label' => 'RESOLVED', 'class' => 'bg-teal-100 text-teal-900'],
                        'closed' => ['label' => 'CLOSED', 'class' => 'bg-gray-100 text-gray-700'],
                        default => ['label' => strtoupper($ticket->status), 'class' => 'bg-gray-100 text-gray-800'],
                    };
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] sm:text-xs font-black uppercase tracking-wider {{ $statusConfig['class'] }}">
                    {{ $statusConfig['label'] }}
                </span>
            </div>

            <div>
                <h2 class="text-xl sm:text-2xl font-black text-gray-900 tracking-tight">
                    {{ $ticket->machine->name ?? 'Aset Mesin' }}
                </h2>
                <p class="text-xs text-gray-500 font-medium mt-0.5">
                    {{ $ticket->machine->plant?->name ?? 'Plant' }} &middot; {{ $ticket->machine->line_area ?: ($ticket->machine->specific_location ?: ($ticket->machine->department?->name ?? 'Area Produksi')) }}
                </p>
            </div>

            <div class="border-t border-gray-100 pt-3.5 grid grid-cols-2 gap-4">
                <div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">DIAJUKAN</span>
                    <span class="text-xs font-bold text-gray-800 mt-0.5 block">
                        {{ $ticket->created_at->format('d M Y · H.i') }}
                    </span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">KATEGORI</span>
                    <span class="text-xs font-bold text-gray-800 mt-0.5 block">
                        {{ $ticket->problemCategory?->name ?? 'Mechanical' }} &middot; Perbaikan
                    </span>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- CARD 2: PERJALANAN TIKET (4 TAHAP) --}}
        {{-- ============================================================ --}}
        @php
            $stageNumber = match($ticket->status) {
                'open' => 1,
                'in_progress' => 2,
                'pending' => 3,
                'resolved', 'closed' => 4,
                default => 1,
            };
        @endphp
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-900">Perjalanan Tiket</h3>
                <span class="text-xs font-bold text-emerald-700">{{ $stageNumber }} dari 4 tahap</span>
            </div>

            {{-- 4 Segmented Progress Bars --}}
            <div class="grid grid-cols-4 gap-1.5 mb-2">
                <div class="h-1.5 rounded-full transition-all duration-300 {{ $stageNumber >= 1 ? 'bg-[#00873e]' : 'bg-emerald-200/60' }}"></div>
                <div class="h-1.5 rounded-full transition-all duration-300 {{ $stageNumber >= 2 ? 'bg-[#00873e]' : 'bg-emerald-200/60' }}"></div>
                <div class="h-1.5 rounded-full transition-all duration-300 {{ $stageNumber >= 3 ? 'bg-[#00873e]' : 'bg-emerald-200/60' }}"></div>
                <div class="h-1.5 rounded-full transition-all duration-300 {{ $stageNumber >= 4 ? 'bg-[#00873e]' : 'bg-emerald-200/60' }}"></div>
            </div>

            {{-- 4 Timeline Steps --}}
            <div class="space-y-4 pt-1">

                {{-- STEP 1: OPEN --}}
                <div class="flex items-start space-x-3.5">
                    @if($stageNumber >= 2)
                        <div class="w-7 h-7 rounded-full bg-[#bbf7d0] text-emerald-800 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    @else
                        <div class="w-7 h-7 rounded-full bg-[#00873e] text-white flex items-center justify-center shrink-0 font-black text-sm">
                            &bull;
                        </div>
                    @endif
                    <div>
                        <div class="font-bold text-sm text-gray-900">Open</div>
                        <div class="text-xs text-gray-500 mt-0.5">
                            Tiket diterima oleh sistem &middot; {{ $ticket->created_at->format('H.i') }}
                        </div>
                    </div>
                </div>

                {{-- STEP 2: IN PROGRESS --}}
                <div class="flex items-start space-x-3.5">
                    @if($stageNumber > 2)
                        <div class="w-7 h-7 rounded-full bg-[#bbf7d0] text-emerald-800 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    @elseif($stageNumber == 2)
                        <div class="w-7 h-7 rounded-full bg-[#00873e] text-white flex items-center justify-center shrink-0 font-black text-sm">
                            &bull;
                        </div>
                    @else
                        <div class="w-7 h-7 rounded-full bg-gray-100 text-gray-500 font-bold text-xs flex items-center justify-center shrink-0">
                            2
                        </div>
                    @endif
                    <div>
                        <div class="font-bold text-sm text-gray-900">In Progress</div>
                        <div class="text-xs text-gray-500 mt-0.5">
                            @if($ticket->claimed_at)
                                Teknisi R&M melakukan pemeriksaan &middot; {{ $ticket->claimed_at->format('H.i') }}
                            @elseif($stageNumber >= 2)
                                Teknisi R&M melakukan pemeriksaan &middot; {{ $ticket->updated_at->format('H.i') }}
                            @else
                                Teknisi R&M mengambil dan memeriksa tiket
                            @endif
                        </div>
                    </div>
                </div>

                {{-- STEP 3: PENDING --}}
                <div class="flex items-start space-x-3.5">
                    @if($stageNumber > 3)
                        <div class="w-7 h-7 rounded-full bg-[#bbf7d0] text-emerald-800 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    @elseif($stageNumber == 3)
                        <div class="w-7 h-7 rounded-full bg-amber-500 text-white flex items-center justify-center shrink-0 font-black text-sm">
                            &bull;
                        </div>
                    @else
                        <div class="w-7 h-7 rounded-full bg-gray-100 text-gray-500 font-bold text-xs flex items-center justify-center shrink-0">
                            3
                        </div>
                    @endif
                    <div>
                        <div class="font-bold text-sm text-gray-900">Pending</div>
                        <div class="text-xs text-gray-500 mt-0.5">
                            @if($ticket->status === 'pending' && $ticket->pending_reason)
                                {{ $ticket->pending_reason }}
                            @else
                                Menunggu tindak lanjut jika diperlukan
                            @endif
                        </div>
                    </div>
                </div>

                {{-- STEP 4: RESOLVED --}}
                <div class="flex items-start space-x-3.5">
                    @if($stageNumber >= 4)
                        <div class="w-7 h-7 rounded-full bg-[#bbf7d0] text-emerald-800 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    @else
                        <div class="w-7 h-7 rounded-full bg-gray-100 text-gray-500 font-bold text-xs flex items-center justify-center shrink-0">
                            4
                        </div>
                    @endif
                    <div>
                        <div class="font-bold text-sm text-gray-900">Resolved</div>
                        <div class="text-xs text-gray-500 mt-0.5">
                            @if($ticket->resolved_at)
                                Perbaikan selesai dan siap ditinjau &middot; {{ $ticket->resolved_at->format('H.i') }}
                            @else
                                Perbaikan selesai dan siap ditinjau
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- CARD 3: UPDATE TERAKHIR --}}
        {{-- ============================================================ --}}
        @php
            $latestUpdateText = match($ticket->status) {
                'open' => 'Tiket diterima oleh sistem. Menunggu respons klaim atau penugasan dari teknisi pemeliharaan.',
                'in_progress' => 'Pemeriksaan awal selesai. Teknisi sedang mengidentifikasi sumber gangguan sebelum menentukan tindakan perbaikan.',
                'pending' => 'Penanganan ditunda sementara: ' . ($ticket->pending_reason ?? 'Menunggu ketersediaan suku cadang/tindak lanjut.') . ($ticket->pending_notes ? ' (' . $ticket->pending_notes . ')' : ''),
                'resolved' => 'Perbaikan selesai dilaksanakan oleh teknisi. Sistem menunggu peninjauan dan konfirmasi verifikasi dari pemohon.',
                'closed' => 'Tiket telah selesai ditangani dan ditutup secara resmi.',
                default => 'Tiket sedang diproses dalam alur kerja pemeliharaan.',
            };

            if ($ticket->statusHistories->isNotEmpty() && $ticket->statusHistories->last()->notes) {
                $latestUpdateText = $ticket->statusHistories->last()->notes;
            }
        @endphp
        <div class="bg-[#f0f9f3] rounded-2xl border border-emerald-100/90 p-4 space-y-1.5">
            <div class="flex items-center space-x-1.5">
                <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <span class="text-[11px] font-black uppercase tracking-wider text-emerald-800">UPDATE TERAKHIR</span>
            </div>
            <p class="text-xs text-gray-700 leading-relaxed font-medium">
                {{ $latestUpdateText }}
            </p>
            <p class="text-[10px] text-gray-400 font-medium">
                Diperbarui {{ $ticket->updated_at->format('d M Y · H.i') }}
            </p>
        </div>

        {{-- ============================================================ --}}
        {{-- CARD 4: TEKNISI R&M YANG MENANGANI --}}
        {{-- ============================================================ --}}
        @php
            $tech = $ticket->activeAssignment?->technician;
            $isFinished = in_array($ticket->status, ['resolved', 'closed']);
        @endphp
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 space-y-3">
            <h3 class="text-sm font-bold text-gray-900">Teknisi R&M yang Menangani</h3>

            @if($tech)
                <div class="flex items-center space-x-3 pt-1">
                    <div class="w-12 h-12 rounded-full bg-[#bbf7d0] text-emerald-950 font-black text-sm flex items-center justify-center shrink-0">
                        {{ collect(explode(' ', $tech->name))->map(fn($p) => $p[0] ?? '')->take(2)->join('') }}
                    </div>
                    <div>
                        <h4 class="font-bold text-sm sm:text-base text-gray-900">{{ $tech->name }}</h4>
                        <p class="text-xs text-gray-500">R&M &middot; {{ $tech->department?->name ?? 'Mechanical' }}</p>
                    </div>
                </div>

                <p class="text-xs text-gray-400 mt-2">
                    Ditugaskan {{ $ticket->activeAssignment->assigned_at ? $ticket->activeAssignment->assigned_at->format('d M Y · H.i') : $ticket->created_at->format('d M Y · H.i') }}
                </p>

                <div class="pt-1">
                    @if($isFinished)
                        <a href="{{ route('tickets.feedback', $ticket) }}"
                           class="w-full py-3 px-4 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-xs rounded-xl shadow-xs transition text-center flex items-center justify-center gap-1.5">
                            <span>⭐ Beri Rating &amp; Konfirmasi Hasil Perbaikan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('tickets.feedback', $ticket) }}"
                           class="w-full py-2.5 px-4 bg-[#f0f9f3] hover:bg-emerald-100 text-emerald-800 font-bold text-xs rounded-xl transition text-center block">
                            Lihat informasi teknisi
                        </a>
                        <p class="text-[11px] text-gray-400 text-center font-medium mt-1.5">
                            🔒 Rating kepuasan baru dapat diberikan setelah perbaikan selesai (status: Resolved).
                        </p>
                    @endif
                </div>
            @else
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100 flex items-center space-x-3 text-xs text-gray-500">
                    <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="font-bold text-gray-800 block">Menunggu Respons Teknisi</span>
                        <span>Tiket baru diajukan dan sedang dalam antrean klaim tim teknisi R&M.</span>
                    </div>
                </div>

                <div class="pt-1">
                    @if($isFinished)
                        <a href="{{ route('tickets.feedback', $ticket) }}"
                           class="w-full py-3 px-4 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-xs rounded-xl shadow-xs transition text-center flex items-center justify-center gap-1.5">
                            <span>⭐ Beri Rating &amp; Konfirmasi Hasil Perbaikan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('tickets.feedback', $ticket) }}"
                           class="w-full py-2.5 px-4 bg-[#f0f9f3] hover:bg-emerald-100 text-emerald-800 font-bold text-xs rounded-xl transition text-center block">
                            Lihat informasi teknisi
                        </a>
                        <p class="text-[11px] text-gray-400 text-center font-medium mt-1.5">
                            🔒 Rating kepuasan baru dapat diberikan setelah perbaikan selesai (status: Resolved).
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- ============================================================ --}}
        {{-- ACTION BUTTON: AJUKAN TIKET LAIN --}}
        {{-- ============================================================ --}}
        <div class="pt-2">
            <a href="{{ route('tickets.create') }}"
               class="w-full py-3.5 px-4 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-xs rounded-xl shadow-xs transition text-center block">
                Ajukan Tiket Lain
            </a>
        </div>

        {{-- Footer Text --}}
        <div class="text-center pt-2 pb-6">
            <p class="text-[11px] text-gray-400 font-medium">SIMWT &middot; PT Mada Wikri Tunggal</p>
        </div>

    </div>

</body>
</html>