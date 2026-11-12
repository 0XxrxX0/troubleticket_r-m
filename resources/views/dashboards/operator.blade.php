<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Pelaporan Kerusakan</h1>
                <p class="text-xs text-gray-500 mt-1">SIMWT &bull; Laporkan gangguan mesin di lini produksi dan pantau proses perbaikannya</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <a href="{{ route('tickets.create') }}" class="inline-flex items-center px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold rounded-xl shadow-md transition transform active:scale-95">
                    <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Ajukan Trouble Ticket Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Status Counters -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-xs">
                <span class="text-xs font-semibold text-blue-600 uppercase">Open</span>
                <div class="text-2xl font-black text-blue-900 mt-1">{{ $stats['open'] }}</div>
                <span class="text-[11px] text-gray-400">Menunggu teknisi</span>
            </div>

            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-xs">
                <span class="text-xs font-semibold text-amber-600 uppercase">In Progress</span>
                <div class="text-2xl font-black text-amber-900 mt-1">{{ $stats['in_progress'] }}</div>
                <span class="text-[11px] text-gray-400">Dalam perbaikan</span>
            </div>

            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-xs">
                <span class="text-xs font-semibold text-orange-600 uppercase">Pending</span>
                <div class="text-2xl font-black text-orange-900 mt-1">{{ $stats['pending'] }}</div>
                <span class="text-[11px] text-gray-400">Menunggu part/akses</span>
            </div>

            <div class="bg-white p-4 rounded-xl border border-purple-300 bg-purple-50/40 shadow-xs">
                <span class="text-xs font-semibold text-purple-700 uppercase">Resolved</span>
                <div class="text-2xl font-black text-purple-900 mt-1">{{ $stats['resolved'] }}</div>
                <span class="text-[11px] text-purple-600 font-semibold">Harap konfirmasi!</span>
            </div>

            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-xs">
                <span class="text-xs font-semibold text-emerald-600 uppercase">Closed</span>
                <div class="text-2xl font-black text-emerald-900 mt-1">{{ $stats['closed'] }}</div>
                <span class="text-[11px] text-gray-400">Selesai dinilai</span>
            </div>
        </div>

        <!-- Notification if any ticket is resolved awaiting operator rating/close -->
        @if ($stats['resolved'] > 0)
            <div class="p-4 bg-purple-50 border-2 border-purple-300 rounded-xl flex items-start space-x-3 shadow-xs">
                <div class="p-2 bg-purple-600 text-white rounded-lg shrink-0 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                </div>
                <div class="flex-1">
                    <h3 class="font-bold text-purple-900 text-sm">Pekerjaan Telah Selesai - Butuh Konfirmasi Anda</h3>
                    <p class="text-xs text-purple-700 mt-0.5">Teknisi telah menyelesaikan tindakan perbaikan pada {{ $stats['resolved'] }} tiket Anda. Silakan tinjau hasil pekerjaan, foto bukti, dan berikan konfirmasi tutup tiket (rating bintang 1–5).</p>
                </div>
            </div>
        @endif

        <!-- List of Tickets -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-900">Riwayat & Status Tiket Saya</h2>
                <span class="text-xs text-gray-500">Total: {{ $tickets->total() }} tiket</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-semibold border-b border-gray-200 text-xs uppercase">
                        <tr>
                            <th class="px-6 py-3">No. Tiket</th>
                            <th class="px-6 py-3">Mesin & Lokasi</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Prioritas</th>
                            <th class="px-6 py-3">Teknisi</th>
                            <th class="px-6 py-3">Waktu Lapor</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($tickets as $ticket)
                            <tr class="hover:bg-gray-50/80 transition {{ $ticket->status === 'resolved' ? 'bg-purple-50/30' : '' }}">
                                <td class="px-6 py-4 font-bold text-gray-900">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="text-emerald-700 hover:underline">
                                        {{ $ticket->ticket_number }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900">{{ $ticket->machine->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $ticket->machine->asset_code }} &bull; {{ $ticket->machine->line_area ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $ticket->status_badge_color }}">
                                        {{ strtoupper(str_replace('_', ' ', $ticket->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold {{ $ticket->priority_badge_color }}">
                                        {{ strtoupper($ticket->priority) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    @if ($ticket->activeAssignment)
                                        <span class="font-semibold text-gray-800">{{ $ticket->activeAssignment->technician->name }}</span>
                                    @else
                                        <span class="text-gray-400 italic">Antrean Teknisi</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                                    {{ $ticket->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if ($ticket->status === 'resolved')
                                        <a href="{{ route('tickets.show', $ticket) }}" class="inline-flex items-center px-3 py-1.5 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-lg shadow-xs transition animate-pulse">
                                            Konfirmasi Hasil &rarr;
                                        </a>
                                    @else
                                        <a href="{{ route('tickets.show', $ticket) }}" class="inline-flex items-center px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium text-xs rounded-lg transition">
                                            Detail &rarr;
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                                    Anda belum pernah mengajukan tiket trouble. Klik tombol "Ajukan Trouble Ticket Baru" di atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-100">
                {{ $tickets->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
