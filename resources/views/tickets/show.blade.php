<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center space-x-3">
                <a href="{{ route('tickets.index') }}" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition" title="Kembali">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <div class="flex items-center space-x-2">
                        <h1 class="text-2xl font-black text-gray-900">{{ $ticket->ticket_number }}</h1>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $ticket->status_badge_color }}">
                            {{ strtoupper(str_replace('_', ' ', $ticket->status)) }}
                        </span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold {{ $ticket->priority_badge_color }}">
                            PRIORITAS: {{ strtoupper($ticket->priority) }}
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Dibuat pada {{ $ticket->created_at->format('d F Y, H:i') }} WIB &bull; {{ $ticket->created_at->diffForHumans() }}</p>
                </div>
            </div>

            <!-- Technician Quick Claim Button on Header if Open -->
            @if(Auth::user()->isTechnician() && $ticket->isOpen())
                <div class="mt-4 sm:mt-0">
                    <form method="POST" action="{{ route('tickets.claim', $ticket) }}" onsubmit="return confirm('Klaim tiket pekerjaan ini sekarang? Status akan langsung berubah menjadi In Progress.');">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center">
                            <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Klaim Tiket Ini Sekarang
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- GRID LAYOUT -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- LEFT COLUMN: TICKET DETAILS, ACTION FORMS, REPAIR REPORT (2 COLS) -->
            <div class="lg:col-span-2 space-y-6">

                <!-- 1. ACTION BANNER FOR OPERATOR (When Status is Resolved) -->
                @if($ticket->isResolved() && (Auth::id() === $ticket->reporter_id || Auth::user()->isAdmin()))
                    <div class="bg-gradient-to-r from-purple-50 to-indigo-50 border-2 border-purple-400 rounded-2xl p-6 shadow-md" x-data="{ mode: 'confirm' }">
                        <div class="flex items-center space-x-3 mb-4">
                            <span class="p-2 bg-purple-600 text-white rounded-xl shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </span>
                            <div>
                                <h3 class="text-base font-bold text-purple-900">Perbaikan Mesin Telah Selesai Diperiksa Teknisi</h3>
                                <p class="text-xs text-purple-700">Silakan tinjau laporan perbaikan dan foto bukti di bawah. Apakah mesin sudah berfungsi normal kembali?</p>
                            </div>
                        </div>

                        <!-- Mode Switch -->
                        <div class="flex space-x-2 mb-4">
                            <button type="button" @click="mode = 'confirm'" :class="mode === 'confirm' ? 'bg-purple-700 text-white' : 'bg-white text-gray-700 border border-gray-200'" class="px-4 py-2 text-xs font-bold rounded-lg transition shadow-xs">
                                ✓ Terima Hasil & Tutup Tiket (Closed)
                            </button>
                            <button type="button" @click="mode = 'reject'" :class="mode === 'reject' ? 'bg-red-700 text-white' : 'bg-white text-gray-700 border border-gray-200'" class="px-4 py-2 text-xs font-bold rounded-lg transition shadow-xs">
                                ✕ Mesin Masih Terkendala (Tolak / Minta Tindak Lanjut)
                            </button>
                        </div>

                        <!-- Sub-Form: Confirm & Rating -->
                        <div x-show="mode === 'confirm'">
                            <form method="POST" action="{{ route('tickets.close', $ticket) }}" class="space-y-4 bg-white p-4 rounded-xl border border-purple-200">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Beri Nilai Rating Kepuasan Pelayanan Teknisi (1-5 Bintang) <span class="text-red-500">*</span></label>
                                    <div class="flex items-center space-x-4">
                                        @for ($i = 5; $i >= 1; $i--)
                                            <label class="inline-flex items-center cursor-pointer">
                                                <input type="radio" name="rating" value="{{ $i }}" {{ $i === 5 ? 'checked' : '' }} class="text-purple-600 focus:ring-purple-500">
                                                <span class="ms-1 text-sm font-bold text-amber-500">{{ str_repeat('★', $i) }}</span>
                                                <span class="ms-1 text-xs text-gray-500">({{ $i }})</span>
                                            </label>
                                        @endfor
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Ulasan / Catatan Konfirmasi (Opsional)</label>
                                    <textarea name="notes" rows="2" placeholder="Contoh: Mesin sudah diuji coba 10 stroke dan hasil lancar tanpa bunyi kasar." class="w-full text-xs rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500"></textarea>
                                </div>

                                <button type="submit" class="w-full py-2.5 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-lg shadow-sm transition">
                                    Konfirmasi Penerimaan & Tutup Tiket Resmi (Closed)
                                </button>
                            </form>
                        </div>

                        <!-- Sub-Form: Reject & Request Followup -->
                        <div x-show="mode === 'reject'">
                            <form method="POST" action="{{ route('tickets.reject', $ticket) }}" class="space-y-4 bg-white p-4 rounded-xl border border-red-200">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-red-700 mb-1">Alasan Penolakan / Gangguan yang Masih Terjadi <span class="text-red-500">*</span></label>
                                    <textarea name="notes" rows="3" required placeholder="Jelaskan kendala apa yang masih ditemukan saat mesin dihidupkan..." class="w-full text-xs rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500"></textarea>
                                </div>

                                <button type="submit" class="w-full py-2.5 bg-red-700 hover:bg-red-800 text-white font-bold text-xs rounded-lg shadow-sm transition">
                                    Kirim Catatan & Kembalikan Tiket ke Teknisi (In Progress)
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- 2. ACTION FOR TECHNICIAN (When In Progress or Pending) -->
                @if((Auth::user()->isTechnician() || Auth::user()->isAdmin()) && in_array($ticket->status, ['in_progress', 'pending']))
                    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm space-y-6" x-data="{ actionTab: '{{ $ticket->status === 'pending' ? 'resume' : 'report' }}', spareparts: [{ name: '', qty: 1, unit: 'pcs' }] }">
                        <div class="border-b border-gray-100 pb-3 flex items-center justify-between">
                            <h2 class="text-base font-bold text-gray-900 flex items-center">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 me-2 animate-ping"></span>
                                Tindakan Pengerjaan Teknisi
                            </h2>
                            <div class="flex space-x-2 text-xs font-semibold">
                                <button type="button" @click="actionTab = 'report'" :class="actionTab === 'report' ? 'bg-emerald-700 text-white' : 'bg-gray-100 text-gray-600'" class="px-3 py-1.5 rounded-lg transition">
                                    Laporan Penyelesaian (Resolved)
                                </button>
                                <button type="button" @click="actionTab = 'pending'" :class="actionTab === 'pending' ? 'bg-orange-600 text-white' : 'bg-gray-100 text-gray-600'" class="px-3 py-1.5 rounded-lg transition">
                                    Tunda Pengerjaan (Pending)
                                </button>
                            </div>
                        </div>

                        <!-- FORM SUBMIT REPAIR REPORT -->
                        <div x-show="actionTab === 'report'">
                            <form method="POST" action="{{ route('tickets.submit-repair', $ticket) }}" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">
                                        Analisis / Temuan Akar Masalah <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="findings_analysis" rows="2" required placeholder="Jelaskan komponen yang aus, putus, atau penyebab utama kerusakan..." class="w-full text-xs rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('findings_analysis', $ticket->repairReport?->findings_analysis) }}</textarea>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">
                                        Tindakan Perbaikan yang Dilakukan <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="action_taken" rows="3" required placeholder="Langkah perbaikan, penyetelan, kalibrasi, pengencangan baut, atau penggantian part..." class="w-full text-xs rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('action_taken', $ticket->repairReport?->action_taken) }}</textarea>
                                </div>

                                <!-- Spareparts Table Input -->
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <label class="block text-xs font-bold text-gray-700 uppercase">Suku Cadang / Sparepart yang Digunakan (Jika Ada)</label>
                                        <button type="button" @click="spareparts.push({ name: '', qty: 1, unit: 'pcs' })" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800">
                                            + Tambah Item Sparepart
                                        </button>
                                    </div>
                                    <div class="space-y-2">
                                        <template x-for="(sp, index) in spareparts" :key="index">
                                            <div class="flex items-center space-x-2">
                                                <input type="text" :name="'spareparts[' + index + '][name]'" x-model="sp.name" placeholder="Nama / Kode Suku Cadang (misal: Seal Silinder 180mm)" class="flex-1 text-xs rounded-lg border-gray-300">
                                                <input type="number" :name="'spareparts[' + index + '][qty]'" x-model="sp.qty" placeholder="Qty" class="w-20 text-xs rounded-lg border-gray-300">
                                                <input type="text" :name="'spareparts[' + index + '][unit]'" x-model="sp.unit" placeholder="Satuan (pcs/liter)" class="w-24 text-xs rounded-lg border-gray-300">
                                                <button type="button" @click="spareparts.splice(index, 1)" class="p-1.5 text-red-500 hover:text-red-700">&times;</button>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <!-- Photo of Repair Evidence -->
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">
                                        Upload Foto Bukti Hasil Perbaikan (Maks. 5MB per file)
                                    </label>
                                    <input type="file" name="repair_photos[]" multiple accept="image/*" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer border border-gray-300 rounded-lg">
                                    <span class="text-[11px] text-gray-400">Lampirkan foto kondisi mesin setelah diperbaiki atau penggantian suku cadang baru.</span>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Catatan Tambahan / Rekomendasi Preventive</label>
                                    <textarea name="additional_notes" rows="2" placeholder="Catatan untuk operator atau jadwal pengecekan ulang..." class="w-full text-xs rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('additional_notes', $ticket->repairReport?->additional_notes) }}</textarea>
                                </div>

                                <div class="pt-2">
                                    <button type="submit" class="w-full py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-sm transition">
                                        Simpan Laporan & Selesaikan (Update ke Status Resolved)
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- FORM UPDATE STATUS TO PENDING OR RESUME -->
                        <div x-show="actionTab === 'pending'">
                            <form method="POST" action="{{ route('tickets.update-status', $ticket) }}" class="space-y-4">
                                @csrf
                                <input type="hidden" name="status" value="{{ $ticket->status === 'pending' ? 'in_progress' : 'pending' }}">

                                @if($ticket->status === 'pending')
                                    <div class="p-4 bg-orange-50 border border-orange-200 rounded-xl">
                                        <p class="text-xs text-orange-800 font-semibold mb-1">Tiket ini saat ini berstatus Pending: {{ $ticket->pending_reason }}</p>
                                        <p class="text-xs text-orange-700 mb-3">Catatan: {{ $ticket->pending_notes }}</p>
                                        <button type="submit" class="w-full py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-lg transition">
                                            Lanjutkan Pengerjaan Sekarang (Ubah ke In Progress)
                                        </button>
                                    </div>
                                @else
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Alasan Penundaan (Substatus Pending) <span class="text-red-500">*</span></label>
                                        <select name="pending_reason" required class="w-full text-xs rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                                            <option value="Menunggu Sparepart (Pending Sparepart)">Menunggu Sparepart (Pending Sparepart)</option>
                                            <option value="Menunggu Akses Mesin / Jadwal Line Berhenti">Menunggu Akses Mesin / Jadwal Line Berhenti</option>
                                            <option value="Menunggu Dukungan Teknisi Vendor">Menunggu Dukungan Teknisi Vendor</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Rincian Hambatan & Rencana Tindak Lanjut <span class="text-red-500">*</span></label>
                                        <textarea name="pending_notes" rows="3" required placeholder="Sebutkan kode sparepart yang ditunggu dari purchasing, estimasi kedatangan, atau waktu rencana kerja..." class="w-full text-xs rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"></textarea>
                                    </div>

                                    <button type="submit" class="w-full py-2.5 bg-orange-600 hover:bg-orange-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                                        Simpan Penundaan (Ubah ke Pending)
                                    </button>
                                @endif
                            </form>
                        </div>
                    </div>
                @endif

                <!-- 3. INITIAL TROUBLE DETAILS CARD -->
                <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm space-y-4">
                    <h2 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-2">
                        Deskripsi Gangguan Kerusakan Awal
                    </h2>

                    <div class="text-sm text-gray-800 leading-relaxed whitespace-pre-line bg-gray-50 p-4 rounded-xl border border-gray-100">
                        {{ $ticket->description }}
                    </div>

                    <!-- Damage Photos Gallery -->
                    @if ($ticket->damageAttachments->isNotEmpty())
                        <div>
                            <span class="block text-xs font-bold text-gray-500 uppercase mb-2">Lampiran Bukti Kerusakan Awal:</span>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                @foreach ($ticket->damageAttachments as $att)
                                    <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="group block relative rounded-xl overflow-hidden border border-gray-200 aspect-video bg-gray-100 shadow-xs">
                                        <img src="{{ asset('storage/' . $att->file_path) }}" alt="{{ $att->file_name }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                                        <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-bold">
                                            Buka Foto &nearr;
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- 4. REPAIR REPORT CARD (If Submitted) -->
                @if ($ticket->repairReport)
                    <div class="bg-white rounded-2xl border border-emerald-200 p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                            <h2 class="text-base font-bold text-emerald-800 flex items-center">
                                <svg class="w-5 h-5 me-1.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Laporan Hasil Tindakan Perbaikan (R&M)
                            </h2>
                            <span class="text-xs text-gray-400">Oleh: <strong class="text-gray-700">{{ $ticket->repairReport->technician->name }}</strong></span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-100">
                                <span class="text-xs font-bold text-emerald-800 uppercase block mb-1">Analisis / Akar Penyebab:</span>
                                <p class="text-xs text-gray-800">{{ $ticket->repairReport->findings_analysis }}</p>
                            </div>

                            <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-100">
                                <span class="text-xs font-bold text-emerald-800 uppercase block mb-1">Tindakan Perbaikan:</span>
                                <p class="text-xs text-gray-800">{{ $ticket->repairReport->action_taken }}</p>
                            </div>
                        </div>

                        <!-- Spareparts Table -->
                        @if (!empty($ticket->repairReport->spareparts_used))
                            <div>
                                <span class="text-xs font-bold text-gray-700 uppercase block mb-1">Suku Cadang yang Digunakan:</span>
                                <div class="bg-gray-50 rounded-xl border border-gray-200 p-3">
                                    <ul class="divide-y divide-gray-200 text-xs">
                                        @foreach ($ticket->repairReport->spareparts_used as $sp)
                                            <li class="py-1.5 flex justify-between font-medium">
                                                <span class="text-gray-800">&bull; {{ $sp['name'] }}</span>
                                                <span class="text-gray-600 font-bold">{{ $sp['qty'] }} {{ $sp['unit'] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <!-- Repair Photos Gallery -->
                        @if ($ticket->repairAttachments->isNotEmpty())
                            <div>
                                <span class="block text-xs font-bold text-gray-500 uppercase mb-2">Foto Bukti Setelah Perbaikan:</span>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                    @foreach ($ticket->repairAttachments as $att)
                                        <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="group block relative rounded-xl overflow-hidden border border-gray-200 aspect-video bg-gray-100 shadow-xs">
                                            <img src="{{ asset('storage/' . $att->file_path) }}" alt="{{ $att->file_name }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                                            <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-bold">
                                                Buka Bukti &nearr;
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if ($ticket->repairReport->additional_notes)
                            <div class="text-xs text-gray-500 italic">
                                Catatan: {{ $ticket->repairReport->additional_notes }}
                            </div>
                        @endif
                    </div>
                @endif

                <!-- 5. FEEDBACK / CLOSED INFO (If closed) -->
                @if ($ticket->feedback)
                    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-2 mb-3">
                            <h2 class="text-base font-bold text-gray-900">Ulasan & Rating Konfirmasi Pelapor</h2>
                            <span class="text-xs text-gray-500">{{ $ticket->feedback->confirmed_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex items-center space-x-2 mb-2">
                            @if ($ticket->feedback->rating)
                                <span class="text-lg text-amber-500 font-bold">{{ str_repeat('★', $ticket->feedback->rating) }}</span>
                                <span class="text-xs font-bold text-gray-700">({{ $ticket->feedback->rating }} / 5 Bintang)</span>
                            @else
                                <span class="text-xs font-bold text-red-600">Perbaikan ditolak / minta tindak lanjut</span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-200">
                            {{ $ticket->feedback->notes ?: 'Tidak ada catatan ulasan tambahan.' }}
                        </p>
                    </div>
                @endif

                <!-- 6. TIMELINE / STATUS HISTORY -->
                <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm space-y-4">
                    <h2 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-2">
                        Audit Perjalanan Status (Timeline & Riwayat)
                    </h2>

                    <div class="flow-root">
                        <ul class="-mb-8">
                            @foreach ($ticket->statusHistories as $idx => $history)
                                <li>
                                    <div class="relative pb-8">
                                        @if(!$loop->last)
                                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                        @endif
                                        <div class="relative flex space-x-3">
                                            <div>
                                                <span class="h-8 w-8 rounded-full bg-emerald-100 text-emerald-800 border-2 border-emerald-300 flex items-center justify-center text-xs font-bold">
                                                    {{ $loop->iteration }}
                                                </span>
                                            </div>
                                            <div class="flex-1 pt-1.5 flex justify-between space-x-4">
                                                <div>
                                                    <p class="text-xs font-bold text-gray-900">
                                                        Status diubah ke <span class="text-emerald-700 uppercase">{{ strtoupper(str_replace('_', ' ', $history->to_status)) }}</span>
                                                        oleh <span class="text-gray-700">{{ $history->user->name }}</span>
                                                    </p>
                                                    @if($history->reason)
                                                        <p class="text-xs text-gray-600 mt-0.5">{{ $history->reason }}</p>
                                                    @endif
                                                    @if($history->notes)
                                                        <p class="text-[11px] text-gray-400 mt-0.5 italic">"{{ $history->notes }}"</p>
                                                    @endif
                                                </div>
                                                <div class="text-right text-[11px] whitespace-nowrap text-gray-400">
                                                    {{ $history->created_at->format('d/m/Y H:i') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: MACHINE INFO, REPORTER INFO, TECHNICIAN ASSIGNMENT, ADMIN INTERVENTION (1 COL) -->
            <div class="space-y-6">

                <!-- 1. MACHINE INFO CARD -->
                <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm space-y-3">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Informasi Mesin</span>
                        <a href="{{ route('machines.print-qr', $ticket->machine) }}" target="_blank" class="text-[11px] font-semibold text-emerald-700 hover:underline">
                            QR Code Mesin &nearr;
                        </a>
                    </div>

                    <div>
                        <div class="text-base font-extrabold text-gray-900">{{ $ticket->machine->name }}</div>
                        <div class="text-xs font-semibold text-emerald-700 mt-0.5">{{ $ticket->machine->asset_code }}</div>
                    </div>

                    <div class="pt-2 border-t border-gray-100 space-y-1.5 text-xs">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Plant / Lokasi:</span>
                            <span class="font-medium text-gray-800 text-right">{{ $ticket->machine->plant->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Departemen / Lini:</span>
                            <span class="font-medium text-gray-800 text-right">{{ $ticket->machine->department?->name ?? '-' }} ({{ $ticket->machine->line_area ?? '-' }})</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Lokasi Spesifik:</span>
                            <span class="font-medium text-gray-800 text-right">{{ $ticket->machine->specific_location ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Kategori Masalah:</span>
                            <span class="font-bold text-gray-800 text-right">{{ $ticket->problemCategory?->name ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- 2. PARTICIPANTS CARD (Pelapor & Pembuat) -->
                <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm space-y-3">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block border-b border-gray-100 pb-2">
                        Pelapor & Teknisi
                    </span>

                    <div class="space-y-3 text-xs">
                        <div>
                            <span class="text-gray-400 block text-[10px] uppercase font-bold">Pelapor Gangguan (Reporter):</span>
                            <span class="font-bold text-gray-900 text-sm">{{ $ticket->reporter->name }}</span>
                            <span class="block text-gray-500">NIK: {{ $ticket->reporter->nik ?? '-' }} &bull; {{ $ticket->reporter->phone ?? '-' }}</span>
                        </div>

                        @if ($ticket->created_by !== $ticket->reporter_id)
                            <div class="p-2.5 bg-gray-50 rounded-lg border border-gray-200">
                                <span class="text-gray-500 block text-[10px] uppercase font-bold">Pembuat Tiket di Sistem:</span>
                                <span class="font-semibold text-gray-800">{{ $ticket->creator->name }}</span>
                                <span class="block text-gray-400 text-[10px]">Administrator menginputkan tiket atas nama pelapor</span>
                            </div>
                        @endif

                        <div class="pt-2 border-t border-gray-100">
                            <span class="text-gray-400 block text-[10px] uppercase font-bold">Teknisi Bertugas (R&M):</span>
                            @if ($ticket->activeAssignment)
                                <div class="font-bold text-emerald-800 text-sm mt-0.5">{{ $ticket->activeAssignment->technician->name }}</div>
                                <span class="block text-gray-500 text-[11px]">
                                    Ditugaskan sejak: {{ $ticket->activeAssignment->assigned_at->format('d/m/Y H:i') }} ({{ $ticket->activeAssignment->type }})
                                </span>
                            @else
                                <span class="text-gray-400 italic">Belum ada penugasan teknisi</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 3. ADMIN INTERVENTION CARD (Admin Only) -->
                @if(Auth::user()->isAdmin())
                    <div class="bg-white rounded-2xl border border-red-200 p-5 shadow-sm space-y-4" x-data="{ tab: 'reassign' }">
                        <div class="border-b border-red-100 pb-2">
                            <h3 class="text-xs font-bold text-red-800 uppercase tracking-wider flex items-center">
                                <svg class="w-4 h-4 me-1.5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                Intervensi Administrator (Audit Trail)
                            </h3>
                            <p class="text-[11px] text-gray-500 mt-0.5">Override teknisi, ubah prioritas, eskalasi, atau tambahkan catatan internal tim.</p>
                        </div>

                        <!-- Tab Selectors -->
                        <div class="grid grid-cols-2 gap-1.5 text-[11px] font-bold">
                            <button type="button" @click="tab = 'reassign'" :class="tab === 'reassign' ? 'bg-red-700 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'" class="px-2 py-1.5 rounded-lg transition text-center">
                                Reassign Teknisi
                            </button>
                            <button type="button" @click="tab = 'priority'" :class="tab === 'priority' ? 'bg-red-700 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'" class="px-2 py-1.5 rounded-lg transition text-center">
                                Ubah Prioritas
                            </button>
                            <button type="button" @click="tab = 'escalate'" :class="tab === 'escalate' ? 'bg-red-700 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'" class="px-2 py-1.5 rounded-lg transition text-center">
                                Eskalasi SLA
                            </button>
                            <button type="button" @click="tab = 'note'" :class="tab === 'note' ? 'bg-red-700 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'" class="px-2 py-1.5 rounded-lg transition text-center">
                                Catatan Internal
                            </button>
                        </div>

                        <!-- Form Reassign -->
                        <div x-show="tab === 'reassign'">
                            <form method="POST" action="{{ route('tickets.intervene', $ticket) }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="action_type" value="reassign_technician">

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Pilih Teknisi Baru</label>
                                    <select name="new_technician_id" required class="w-full text-xs rounded-lg border-gray-300">
                                        @foreach ($availableTechnicians as $tech)
                                            <option value="{{ $tech->id }}" {{ $ticket->activeAssignment?->technician_id === $tech->id ? 'selected' : '' }}>
                                                {{ $tech->name }} ({{ $tech->department?->name ?? 'Maintenance' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Alasan Pengalihan (Wajib untuk Audit Log)</label>
                                    <textarea name="reason" rows="2" required placeholder="Contoh: Teknisi sebelumnya ditugaskan menangani breakdown mesin utama..." class="w-full text-xs rounded-lg border-gray-300"></textarea>
                                </div>

                                <button type="submit" class="w-full py-2 bg-red-700 hover:bg-red-800 text-white font-bold text-xs rounded-lg transition shadow-xs">
                                    Simpan Pengalihan Teknisi
                                </button>
                            </form>
                        </div>

                        <!-- Form Change Priority -->
                        <div x-show="tab === 'priority'">
                            <form method="POST" action="{{ route('tickets.intervene', $ticket) }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="action_type" value="change_priority">

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Prioritas Baru</label>
                                    <select name="new_priority" required class="w-full text-xs rounded-lg border-gray-300">
                                        <option value="low" {{ $ticket->priority === 'low' ? 'selected' : '' }}>Low</option>
                                        <option value="medium" {{ $ticket->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="high" {{ $ticket->priority === 'high' ? 'selected' : '' }}>High</option>
                                        <option value="critical" {{ $ticket->priority === 'critical' ? 'selected' : '' }}>Critical</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Alasan Perubahan Prioritas</label>
                                    <textarea name="reason" rows="2" required placeholder="Contoh: Permintaan urgent dari Manager Produksi karena order OEM..." class="w-full text-xs rounded-lg border-gray-300"></textarea>
                                </div>

                                <button type="submit" class="w-full py-2 bg-red-700 hover:bg-red-800 text-white font-bold text-xs rounded-lg transition shadow-xs">
                                    Simpan Perubahan Prioritas
                                </button>
                            </form>
                        </div>

                        <!-- Form Escalation -->
                        <div x-show="tab === 'escalate'">
                            <form method="POST" action="{{ route('tickets.intervene', $ticket) }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="action_type" value="escalate">

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Tingkat Eskalasi</label>
                                    <select name="escalation_level" required class="w-full text-xs rounded-lg border-gray-300">
                                        <option value="Level 1 - Supervisor Maintenance">Level 1 - Supervisor Maintenance</option>
                                        <option value="Level 2 - Manager Maintenance & Engineering">Level 2 - Manager Maintenance & Engineering</option>
                                        <option value="Level 3 - General Manager Factory">Level 3 - General Manager Factory</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Alasan & Tindakan Eskalasi</label>
                                    <textarea name="reason" rows="2" required placeholder="Contoh: Tiket pending sparepart lebih dari 48 jam, membutuhkan approval pembelian khusus vendor..." class="w-full text-xs rounded-lg border-gray-300"></textarea>
                                </div>

                                <button type="submit" class="w-full py-2 bg-red-700 hover:bg-red-800 text-white font-bold text-xs rounded-lg transition shadow-xs">
                                    Kirim Eskalasi Administratif
                                </button>
                            </form>
                        </div>

                        <!-- Form Internal Note -->
                        <div x-show="tab === 'note'">
                            <form method="POST" action="{{ route('tickets.intervene', $ticket) }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="action_type" value="internal_note">

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Internal Khusus Tim Admin & Teknisi</label>
                                    <textarea name="reason" rows="3" required placeholder="Catatan teknis khusus atau instruksi pengamanan yang tidak perlu dibagikan ke pelapor..." class="w-full text-xs rounded-lg border-gray-300"></textarea>
                                </div>

                                <button type="submit" class="w-full py-2 bg-gray-800 hover:bg-gray-900 text-white font-bold text-xs rounded-lg transition shadow-xs">
                                    Simpan Catatan Internal
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

            </div>
        </div>

    </div>
</x-app-layout>
