<x-admin-layout title="Audit Trail & Log Aktivitas">
    <div class="p-4 sm:p-5 lg:p-6 pb-12 space-y-4 lg:space-y-6">

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-black text-gray-900 tracking-tight">Audit Trail & Log Aktivitas Sistem</h1>
                <p class="text-xs text-gray-500 mt-0.5">SIMWT PT Mada Wikri Tunggal &bull; Rekaman lengkap perubahan data, klaim, status, dan intervensi administratif.</p>
            </div>
            <div class="flex items-center space-x-2 shrink-0">
                <a href="{{ route('reports.index') }}" class="inline-flex items-center px-3 py-1.5 bg-white border border-gray-200 text-xs font-semibold text-gray-600 rounded-lg hover:bg-gray-50 transition">
                    &larr; Rekap Laporan
                </a>
            </div>
        </div>

        {{-- Search Bar --}}
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-xs">
            <form method="GET" action="{{ route('reports.audit-logs') }}" class="flex items-center space-x-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aksi (claim, intervention, dll), pelaku, atau alasan..." class="flex-1 text-xs rounded-lg border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                <button type="submit" class="px-5 py-2 bg-[#00873e] hover:bg-[#007335] text-white font-bold text-xs rounded-lg transition shadow-xs">
                    Cari Log
                </button>
                @if(request('search'))
                    <a href="{{ route('reports.audit-logs') }}" class="px-4 py-2 bg-gray-100 text-gray-600 font-semibold text-xs rounded-lg hover:bg-gray-200 transition">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Logs Table --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50/70 text-gray-700 font-semibold border-b border-gray-100 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3">Waktu</th>
                            <th class="px-5 py-3">Pelaku (User)</th>
                            <th class="px-5 py-3">Tindakan (Action)</th>
                            <th class="px-5 py-3">Objek & ID</th>
                            <th class="px-5 py-3">Alasan / Catatan</th>
                            <th class="px-5 py-3 text-right">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 font-mono text-xs">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="px-5 py-3.5 text-gray-500 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                <td class="px-5 py-3.5 font-sans font-bold text-gray-900">
                                    {{ $log->user?->name ?? 'System' }}
                                    <span class="block text-[10px] text-gray-400 font-mono font-normal">{{ $log->user?->role ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-gray-100 text-gray-800 border border-gray-200">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-gray-700">
                                    {{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}
                                </td>
                                <td class="px-5 py-3.5 font-sans text-gray-700">
                                    {{ $log->reason ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-right text-gray-400 whitespace-nowrap">
                                    {{ $log->ip_address ?? '127.0.0.1' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-gray-400 italic font-sans text-xs">
                                    Belum ada catatan aktivitas di audit log.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3.5 border-t border-gray-100">
                {{ $logs->links() }}
            </div>
        </div>

    </div>
</x-admin-layout>
