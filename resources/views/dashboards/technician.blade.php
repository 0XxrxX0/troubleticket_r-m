<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Teknisi Maintenance (R&M)</h1>
                <p class="text-xs text-gray-500 mt-1">SIMWT &bull; Kelola antrean pekerjaan terbuka, proses perbaikan aktif, dan laporan tindakan teknis</p>
            </div>
            <div class="mt-4 sm:mt-0 flex items-center space-x-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 me-2 animate-pulse"></span>
                    Teknisi Aktif Bertugas
                </span>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6" x-data="{ tab: 'open' }">

        <!-- Stats Chips -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <button @click="tab = 'open'" :class="tab === 'open' ? 'ring-2 ring-blue-500 bg-blue-50' : 'bg-white'" class="p-4 rounded-xl border border-gray-200 text-left transition shadow-xs">
                <span class="text-xs font-semibold text-blue-700 uppercase">Antrean Terbuka</span>
                <div class="text-3xl font-black text-blue-900 mt-1">{{ $stats['open_queue'] }}</div>
                <span class="text-xs text-blue-600">Tiket menunggu klaim</span>
            </button>

            <button @click="tab = 'active'" :class="tab === 'active' ? 'ring-2 ring-amber-500 bg-amber-50' : 'bg-white'" class="p-4 rounded-xl border border-gray-200 text-left transition shadow-xs">
                <span class="text-xs font-semibold text-amber-700 uppercase">Pekerjaan Aktif</span>
                <div class="text-3xl font-black text-amber-900 mt-1">{{ $stats['active_jobs'] }}</div>
                <span class="text-xs text-amber-600">Sedang Anda kerjakan</span>
            </button>

            <button @click="tab = 'active'" :class="tab === 'active' ? 'ring-2 ring-orange-500 bg-orange-50' : 'bg-white'" class="p-4 rounded-xl border border-gray-200 text-left transition shadow-xs">
                <span class="text-xs font-semibold text-orange-700 uppercase">Pending Sparepart</span>
                <div class="text-3xl font-black text-orange-900 mt-1">{{ $stats['pending_jobs'] }}</div>
                <span class="text-xs text-orange-600">Menunggu part / akses</span>
            </button>

            <button @click="tab = 'completed'" :class="tab === 'completed' ? 'ring-2 ring-emerald-500 bg-emerald-50' : 'bg-white'" class="p-4 rounded-xl border border-gray-200 text-left transition shadow-xs">
                <span class="text-xs font-semibold text-emerald-700 uppercase">Selesai Diperbaiki</span>
                <div class="text-3xl font-black text-emerald-900 mt-1">{{ $stats['completed_jobs'] }}</div>
                <span class="text-xs text-emerald-600">Resolved / Closed</span>
            </button>
        </div>

        <!-- Navigation Tabs -->
        <div class="border-b border-gray-200 flex space-x-6 text-sm font-semibold">
            <button @click="tab = 'open'" :class="tab === 'open' ? 'border-b-2 border-emerald-700 text-emerald-700 pb-3' : 'text-gray-500 hover:text-gray-700 pb-3'">
                Antrean Tiket Masuk (Open) <span class="ms-1 px-2 py-0.5 rounded-full text-xs bg-blue-100 text-blue-800">{{ $openTickets->count() }}</span>
            </button>
            <button @click="tab = 'active'" :class="tab === 'active' ? 'border-b-2 border-emerald-700 text-emerald-700 pb-3' : 'text-gray-500 hover:text-gray-700 pb-3'">
                Daftar Pekerjaan Aktif Saya <span class="ms-1 px-2 py-0.5 rounded-full text-xs bg-amber-100 text-amber-800">{{ $activeTickets->count() }}</span>
            </button>
            <button @click="tab = 'completed'" :class="tab === 'completed' ? 'border-b-2 border-emerald-700 text-emerald-700 pb-3' : 'text-gray-500 hover:text-gray-700 pb-3'">
                Riwayat Selesai
            </button>
        </div>

        <!-- TAB 1: Antrean Tiket Masuk (Open) -->
        <div x-show="tab === 'open'" class="space-y-4">
            @if ($openTickets->isEmpty())
                <div class="bg-white p-12 text-center rounded-xl border border-gray-200 text-gray-500 shadow-xs">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="font-semibold text-gray-700">Tidak ada tiket trouble dalam antrean terbuka.</p>
                    <p class="text-xs text-gray-400 mt-1">Seluruh laporan kerusakan telah tertangani dengan baik.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($openTickets as $ticket)
                        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-xs hover:shadow-md transition flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-bold text-emerald-700">{{ $ticket->ticket_number }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $ticket->priority_badge_color }}">
                                        {{ strtoupper($ticket->priority) }}
                                    </span>
                                </div>
                                <h3 class="font-bold text-gray-900 text-base leading-snug">{{ $ticket->machine->name }}</h3>
                                <p class="text-xs text-gray-500 mt-0.5 font-medium">
                                    {{ $ticket->machine->asset_code }} &bull; {{ $ticket->machine->line_area ?? '-' }} ({{ $ticket->machine->plant->name }})
                                </p>

                                <div class="mt-3 p-3 bg-gray-50 rounded-lg text-xs text-gray-700 border border-gray-100 line-clamp-3">
                                    {{ $ticket->description }}
                                </div>

                                <div class="mt-3 flex items-center justify-between text-[11px] text-gray-400">
                                    <span>Pelapor: <strong class="text-gray-700">{{ $ticket->reporter->name }}</strong></span>
                                    <span>{{ $ticket->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <div class="mt-5 pt-4 border-t border-gray-100 flex items-center space-x-2">
                                <a href="{{ route('tickets.show', $ticket) }}" class="flex-1 text-center py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-xs rounded-lg transition">
                                    Tinjau Detail
                                </a>

                                <form method="POST" action="{{ route('tickets.claim', $ticket) }}" class="flex-1" onsubmit="return confirm('Apakah Anda yakin ingin mengklaim tiket ini sekarang?');">
                                    @csrf
                                    <button type="submit" class="w-full py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs rounded-lg transition flex items-center justify-center">
                                        <svg class="w-3.5 h-3.5 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Klaim Pekerjaan
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- TAB 2: Pekerjaan Aktif Saya -->
        <div x-show="tab === 'active'" class="space-y-4">
            @if ($activeTickets->isEmpty())
                <div class="bg-white p-12 text-center rounded-xl border border-gray-200 text-gray-500 shadow-xs">
                    <p class="font-semibold text-gray-700">Anda belum memiliki pekerjaan aktif saat ini.</p>
                    <p class="text-xs text-gray-400 mt-1">Silakan klaim tiket dari tab "Antrean Tiket Masuk".</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($activeTickets as $ticket)
                        <div class="bg-white rounded-xl border {{ $ticket->status === 'pending' ? 'border-orange-300 bg-orange-50/20' : 'border-amber-300 bg-amber-50/20' }} p-5 shadow-xs flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs font-bold text-gray-900">{{ $ticket->ticket_number }}</span>
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $ticket->status_badge_color }}">
                                            {{ strtoupper(str_replace('_', ' ', $ticket->status)) }}
                                        </span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $ticket->priority_badge_color }}">
                                        {{ strtoupper($ticket->priority) }}
                                    </span>
                                </div>

                                <h3 class="font-bold text-gray-900 text-lg">{{ $ticket->machine->name }}</h3>
                                <p class="text-xs text-gray-500">
                                    {{ $ticket->machine->asset_code }} &bull; {{ $ticket->machine->line_area ?? '-' }} &bull; {{ $ticket->machine->specific_location ?? '-' }}
                                </p>

                                @if($ticket->status === 'pending')
                                    <div class="mt-3 p-3 bg-orange-50 border border-orange-200 rounded-lg text-xs text-orange-900">
                                        <div class="font-bold mb-0.5">Status: {{ $ticket->pending_reason }}</div>
                                        <div>Catatan: {{ $ticket->pending_notes }}</div>
                                    </div>
                                @endif

                                <div class="mt-3 text-xs text-gray-700 bg-white p-3 rounded-lg border border-gray-200">
                                    <span class="font-semibold text-gray-800">Gejala Kerusakan:</span>
                                    <p class="mt-0.5">{{ $ticket->description }}</p>
                                </div>
                            </div>

                            <div class="mt-5 pt-4 border-t border-gray-200 flex items-center justify-between">
                                <span class="text-xs text-gray-500">
                                    Mulai sejak: <strong>{{ $ticket->claimed_at?->diffForHumans() ?? $ticket->created_at->diffForHumans() }}</strong>
                                </span>
                                <a href="{{ route('tickets.show', $ticket) }}" class="inline-flex items-center px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs rounded-lg shadow-xs transition">
                                    Buka & Lapor Tindakan &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- TAB 3: Riwayat Pekerjaan Selesai -->
        <div x-show="tab === 'completed'" class="bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-semibold border-b border-gray-200 text-xs uppercase">
                        <tr>
                            <th class="px-6 py-3">No. Tiket</th>
                            <th class="px-6 py-3">Mesin</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Rating User</th>
                            <th class="px-6 py-3">Waktu Selesai</th>
                            <th class="px-6 py-3 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($completedTickets as $ticket)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-bold text-gray-900">{{ $ticket->ticket_number }}</td>
                                <td class="px-6 py-4">{{ $ticket->machine->name }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold border {{ $ticket->status_badge_color }}">
                                        {{ strtoupper(str_replace('_', ' ', $ticket->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($ticket->feedback)
                                        <span class="text-amber-500 font-bold">★ {{ $ticket->feedback->rating }}/5</span>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Menunggu review</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500">{{ $ticket->resolved_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="text-xs font-semibold text-emerald-700 hover:underline">Lihat &rarr;</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada riwayat perbaikan selesai.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
