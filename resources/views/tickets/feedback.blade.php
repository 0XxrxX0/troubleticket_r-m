<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Konfirmasi &amp; Feedback - TIKET {{ $ticket->ticket_number }} - SIMWT</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#f7f9f8] text-slate-800 antialiased font-sans min-h-screen py-5 sm:py-8 px-3.5 sm:px-4">

    <div class="max-w-xl mx-auto space-y-4" x-data="{
        rating: {{ $ticket->feedback?->rating ?? 0 }},
        hoverRating: 0
    }">

        {{-- ============================================================ --}}
        {{-- BACK LINK --}}
        {{-- ============================================================ --}}
        <div>
            <a href="{{ route('tickets.track', $ticket) }}" class="inline-flex items-center text-xs font-semibold text-gray-500 hover:text-emerald-700 transition space-x-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <span>Kembali ke Pantau Status Tiket</span>
            </a>
        </div>

        {{-- ============================================================ --}}
        {{-- PAGE HEADER --}}
        {{-- ============================================================ --}}
        <div class="pt-0.5">
            <span class="text-[11px] font-black uppercase tracking-wider text-[#00873e] block mb-0.5">PENYELESAIAN TIKET</span>
            <h1 class="text-2xl sm:text-3xl font-black text-[#1a3c2e] tracking-tight">Konfirmasi &amp; Feedback</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Tinjau hasil perbaikan dan beri rating.</p>
        </div>

        {{-- ============================================================ --}}
        {{-- CARD 1: STATUS BANNER --}}
        {{-- ============================================================ --}}
        @php
            $isFinished = in_array($ticket->status, ['resolved', 'closed']);
        @endphp

        @if($isFinished)
            <div class="bg-[#f0f9f3] rounded-2xl border border-emerald-100 p-4 flex items-center space-x-3.5">
                <div class="w-10 h-10 rounded-full bg-[#bbf7d0] text-emerald-800 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-black text-sm text-[#1a3c2e]">Perbaikan telah selesai</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Menunggu konfirmasi dari pemohon</p>
                </div>
            </div>
        @else
            <div class="bg-amber-50 rounded-2xl border border-amber-200 p-4 flex items-center space-x-3.5">
                <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-black text-sm text-amber-950">
                        @if($ticket->status === 'open')
                            Tiket Masih Dalam Antrean
                        @elseif($ticket->status === 'pending')
                            Pekerjaan Ditunda Sementara (Pending)
                        @else
                            Perbaikan Sedang Berlangsung
                        @endif
                    </h3>
                    <p class="text-xs text-amber-700 mt-0.5">
                        @if($ticket->status === 'open')
                            Menunggu klaim atau penugasan dari teknisi R&amp;M.
                        @elseif($ticket->status === 'pending')
                            {{ $ticket->pending_reason ?? 'Menunggu ketersediaan suku cadang/akses mesin.' }}
                        @else
                            Teknisi sedang melakukan pemeriksaan &amp; tindakan perbaikan.
                        @endif
                    </p>
                </div>
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- CARD 2: LAPORAN HASIL PERBAIKAN --}}
        {{-- ============================================================ --}}
        @php
            $tech = $ticket->repairReport?->technician ?? ($ticket->activeAssignment?->technician ?? $ticket->assignments->first()?->technician);
            $actionText = $ticket->repairReport?->action_taken
                ?: ($ticket->repairReport?->findings_analysis
                ?: ($isFinished
                    ? 'Seal pompa telah diganti dan sambungan diperiksa ulang. Uji fungsi berjalan normal serta tidak ditemukan kebocoran.'
                    : 'Teknisi sedang menangani kendala mesin ini. Laporan tindakan dan bukti foto akan muncul di sini setelah pekerjaan selesai diserahkan.'));
            $completedAt = $ticket->resolved_at
                ?: ($ticket->repairReport?->finished_at
                ?: null);
        @endphp
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 space-y-3.5">
            {{-- Top Row --}}
            <div class="flex items-center justify-between">
                <span class="text-xs font-black text-gray-800 tracking-wide uppercase">
                    {{ $ticket->ticket_number }}
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] sm:text-xs font-black uppercase tracking-wider {{ $isFinished ? 'bg-[#bbf7d0] text-emerald-900' : 'bg-amber-100 text-amber-900' }}">
                    {{ strtoupper($ticket->status === 'open' ? 'OPEN' : $ticket->status) }}
                </span>
            </div>

            {{-- Machine Info --}}
            <div>
                <h2 class="text-xl sm:text-2xl font-black text-gray-900 tracking-tight">
                    {{ $ticket->machine->name }}
                </h2>
                <p class="text-xs text-gray-500 font-medium mt-0.5">
                    {{ $ticket->machine->plant?->name ?? 'Plant 2 Bandung' }} &middot; {{ $ticket->machine->line_area ?: ($ticket->machine->specific_location ?: ($ticket->machine->department?->name ?? 'Workshop')) }}
                </p>
            </div>

            {{-- Divider & Laporan Hasil Perbaikan --}}
            <div class="border-t border-gray-100 pt-3.5 space-y-3">
                <div>
                    <h3 class="font-bold text-sm text-[#1a3c2e]">Laporan Hasil Perbaikan</h3>
                    <p class="text-xs text-gray-700 leading-relaxed font-normal mt-1.5">
                        {{ $actionText }}
                    </p>
                </div>

                {{-- 2 Columns Metadata --}}
                <div class="grid grid-cols-2 gap-4 pt-1">
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">WAKTU SELESAI</span>
                        <span class="text-xs font-bold text-gray-800 mt-0.5 block">
                            {{ $completedAt ? $completedAt->format('d M Y · H.i') : 'Sedang Dikerjakan' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">DIKERJAKAN OLEH</span>
                        <span class="text-xs font-bold text-gray-800 mt-0.5 block">
                            {{ $tech?->name ?? 'Tim R&M' }} &middot; {{ $tech?->department?->name ?? 'Mechanical' }}
                        </span>
                    </div>
                </div>

                {{-- Bukti Perbaikan --}}
                <div class="pt-2">
                    <span class="font-bold text-xs text-[#1a3c2e] block mb-2">Bukti perbaikan</span>

                    @if($ticket->repairAttachments && $ticket->repairAttachments->isNotEmpty())
                        <div class="grid grid-cols-2 gap-2.5">
                            @foreach($ticket->repairAttachments as $idx => $att)
                                <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank"
                                   class="relative group rounded-xl overflow-hidden border border-gray-200 bg-gray-50 aspect-video flex items-center justify-center">
                                    <img src="{{ asset('storage/' . $att->file_path) }}" alt="Bukti {{ $idx + 1 }}" class="w-full h-full object-cover">
                                    <span class="absolute bottom-0 inset-x-0 bg-black/60 text-white text-[9px] px-1 py-0.5 truncate text-center">Foto {{ $idx + 1 }}</span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        {{-- Placeholder matching Figma mockup --}}
                        <div class="grid grid-cols-2 gap-2.5">
                            <div class="bg-[#f0f9f3] rounded-2xl border border-emerald-100/80 p-5 flex flex-col items-center justify-center space-y-1.5 aspect-video sm:aspect-auto sm:h-24">
                                <svg class="w-6 h-6 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-xs text-gray-600 font-medium">Foto 1</span>
                            </div>
                            <div class="bg-[#f0f9f3] rounded-2xl border border-emerald-100/80 p-5 flex flex-col items-center justify-center space-y-1.5 aspect-video sm:aspect-auto sm:h-24">
                                <svg class="w-6 h-6 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-xs text-gray-600 font-medium">Foto 2</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- CARD 3: BAGAIMANA PENGALAMAN PERBAIKANNYA? (FEEDBACK FORM) --}}
        {{-- ============================================================ --}}
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 space-y-4">
            <div>
                <h3 class="font-bold text-base text-gray-900">Bagaimana pengalaman perbaikannya?</h3>
                <p class="text-xs text-gray-500 mt-0.5">Berikan rating untuk membantu meningkatkan kualitas layanan R&M.</p>
            </div>

            @if($ticket->feedback)
                {{-- Already Submitted Feedback State --}}
                <div class="bg-[#f0f9f3] rounded-2xl border border-emerald-100 p-4 text-center space-y-2">
                    <div class="flex items-center justify-center space-x-1 text-emerald-600">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-7 h-7 {{ $i <= $ticket->feedback->rating ? 'text-[#00873e] fill-current' : 'text-gray-300' }}" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" stroke="currentColor" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                        @endfor
                    </div>
                    <span class="text-xs font-bold text-emerald-800 block">Rating: {{ $ticket->feedback->rating }} dari 5 Bintang</span>
                    @if($ticket->feedback->notes)
                        <p class="text-xs text-gray-700 italic mt-1 bg-white p-2.5 rounded-xl border border-emerald-100">"{{ $ticket->feedback->notes }}"</p>
                    @endif
                    <p class="text-[11px] text-gray-500 pt-1">Feedback Anda telah tersimpan pada sistem.</p>
                </div>
            @elseif(! $isFinished)
                {{-- Disabled / Locked state when technician hasn't finished --}}
                <div class="p-6 bg-gray-50 rounded-2xl border border-dashed border-gray-200 text-center space-y-3">
                    <div class="flex items-center justify-center space-x-2 text-gray-300 opacity-60">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-8 h-8 fill-gray-100 stroke-gray-300" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                        @endfor
                    </div>
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 mb-1">
                            <span>🔒</span>
                            <span>Rating Belum Tersedia</span>
                        </span>
                        <p class="text-xs text-gray-700 font-bold mt-1">
                            Teknisi belum menyelesaikan proses perbaikan mesin ini.
                        </p>
                        <p class="text-[11px] text-gray-500 max-w-sm mx-auto mt-0.5 leading-relaxed">
                            Form penilaian bintang dan ulasan otomatis dapat diakses setelah teknisi menyelesaikan perbaikan dan status tiket menjadi <strong class="text-emerald-700">RESOLVED</strong>.
                        </p>
                    </div>
                    <div class="pt-1">
                        <a href="{{ route('tickets.track', $ticket) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-gray-200 hover:bg-gray-100 text-xs font-bold text-gray-700 rounded-xl transition shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            <span>Kembali ke Pantau Status</span>
                        </a>
                    </div>
                </div>
            @else
                {{-- Form to Submit Feedback --}}
                <form method="POST" action="{{ route('tickets.close', $ticket) }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="from_public" value="1">
                    <input type="hidden" name="rating" :value="rating">

                    {{-- 5 Interactive Star Rating --}}
                    <div class="text-center py-1">
                        <div class="flex items-center justify-center space-x-3 sm:space-x-4">
                            <template x-for="star in [1, 2, 3, 4, 5]" :key="star">
                                <button type="button"
                                        @click="rating = star"
                                        @mouseenter="hoverRating = star"
                                        @mouseleave="hoverRating = 0"
                                        class="p-1 focus:outline-none transition-transform hover:scale-110">
                                    <svg class="w-9 h-9 sm:w-10 sm:h-10 transition-colors"
                                         :class="(hoverRating ? star <= hoverRating : star <= rating)
                                            ? 'text-[#00873e] fill-current'
                                            : 'text-gray-300 stroke-current fill-transparent'"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                    </svg>
                                </button>
                            </template>
                        </div>
                        <span class="text-xs text-[#00873e] font-semibold block mt-2"
                              x-text="rating > 0 ? rating + ' Bintang Terpilih' : 'Pilih 1 sampai 5 bintang'">
                            Pilih 1 sampai 5 bintang
                        </span>
                        @error('rating')
                            <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Catatan / Ulasan --}}
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1.5">
                            Catatan / Ulasan (opsional)
                        </label>
                        <textarea name="notes" rows="3"
                                  placeholder="Tulis ulasan hasil perbaikan mesin atau catatan tambahan..."
                                  class="w-full text-xs rounded-xl border border-gray-200 bg-white text-gray-800 p-3.5 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition resize-none">{{ old('notes') }}</textarea>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit"
                            :disabled="rating === 0"
                            class="w-full py-3.5 px-4 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-sm rounded-2xl shadow-xs transition disabled:opacity-40 disabled:cursor-not-allowed">
                        Kirim Feedback
                    </button>
                </form>
            @endif
        </div>

        {{-- Footer --}}
        <div class="text-center pt-2 pb-6">
            <p class="text-[11px] text-gray-400 font-medium">SIMWT &middot; PT Mada Wikri Tunggal</p>
        </div>

    </div>

</body>
</html>