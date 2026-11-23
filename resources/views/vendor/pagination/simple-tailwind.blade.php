@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex gap-2 items-center justify-between">
        @if ($paginator->onFirstPage())
            <span class="inline-flex items-center px-3.5 py-1.5 text-xs font-bold text-gray-300 bg-gray-50 border border-gray-200 cursor-not-allowed rounded-lg">
                &laquo; Sebelumnya
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center px-3.5 py-1.5 text-xs font-bold text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-[#daf0e1] hover:text-[#00873e] hover:border-emerald-300 transition">
                &laquo; Sebelumnya
            </a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center px-3.5 py-1.5 text-xs font-bold text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-[#daf0e1] hover:text-[#00873e] hover:border-emerald-300 transition">
                Berikutnya &raquo;
            </a>
        @else
            <span class="inline-flex items-center px-3.5 py-1.5 text-xs font-bold text-gray-300 bg-gray-50 border border-gray-200 cursor-not-allowed rounded-lg">
                Berikutnya &raquo;
            </span>
        @endif
    </nav>
@endif
