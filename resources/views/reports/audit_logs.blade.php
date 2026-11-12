<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Audit Trail & Log Aktivitas Sistem</h1>
                <p class="text-xs text-gray-500 mt-1">SIMWT PT Mada Wikri Tunggal &bull; Rekaman lengkap perubahan data, klaim, status, dan intervensi administratif</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Search Bar -->
        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-xs">
            <form method="GET" action="{{ route('reports.audit-logs') }}" class="flex items-center space-x-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aksi (claim, intervention, dll), pelaku, atau alasan..." class="flex-1 text-xs rounded-lg border-gray-300">
                <button type="submit" class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-lg transition shadow-xs">
                    Cari Log
                </button>
                <a href="{{ route('reports.audit-logs') }}" class="px-3 py-2 bg-gray-100 text-gray-600 font-semibold text-xs rounded-lg hover:bg-gray-200">
                    Reset
                </a>
            </form>
        </div>

        <!-- Logs Table -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-semibold border-b border-gray-200 text-xs uppercase">
                        <tr>
                            <th class="px-6 py-3">Waktu</th>
                            <th class="px-6 py-3">Pelaku (User)</th>
                            <th class="px-6 py-3">Tindakan (Action)</th>
                            <th class="px-6 py-3">Objek & ID</th>
                            <th class="px-6 py-3">Alasan / Catatan</th>
                            <th class="px-6 py-3">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-mono text-xs">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="px-6 py-3.5 text-gray-500 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                <td class="px-6 py-3.5 font-sans font-bold text-gray-900">
                                    {{ $log->user?->name ?? 'System' }}
                                    <span class="block text-[10px] text-gray-400 font-mono font-normal">{{ $log->user?->role ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-gray-100 text-gray-800 border border-gray-200">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-gray-600">
                                    {{ class_basename($log->auditable_type ?? '-') }} #{{ $log->auditable_id ?? '-' }}
                                </td>
                                <td class="px-6 py-3.5 font-sans text-gray-700 max-w-xs truncate" title="{{ $log->reason }}">
                                    {{ $log->reason ?: '-' }}
                                </td>
                                <td class="px-6 py-3.5 text-gray-400 text-[11px]">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400 font-sans">Belum ada riwayat audit log tercatat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-100">
                {{ $logs->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
