<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label QR Mesin - {{ $machine->asset_code }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 0; background: white; }
            .label-card { box-shadow: none !important; border: 2px solid #000 !important; }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen p-6 flex flex-col items-center justify-center font-sans">

    <!-- Action Bar -->
    <div class="no-print mb-6 flex items-center space-x-3">
        <button onclick="window.print()" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm rounded-xl shadow-md transition flex items-center">
            <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Label (Print)
        </button>
        <button onclick="window.close()" class="px-4 py-2.5 bg-white border border-gray-300 text-gray-700 font-semibold text-sm rounded-xl hover:bg-gray-50 transition">
            Tutup Jendela
        </button>
    </div>

    <!-- Label Card -->
    <div class="label-card bg-white w-full max-w-sm border-2 border-gray-900 rounded-2xl p-6 shadow-xl text-center">
        <!-- Company Header -->
        <div class="border-b-2 border-gray-900 pb-3 mb-4">
            <h1 class="text-xl font-black text-gray-900 tracking-wider">PT MADA WIKRI TUNGGAL</h1>
            <p class="text-[11px] font-bold text-emerald-800 uppercase tracking-widest mt-0.5">Sistem Informasi Trouble Ticket (SIMWT)</p>
        </div>

        <!-- QR Code Container -->
        <div class="p-4 bg-white border-2 border-gray-200 rounded-xl inline-block shadow-inner mb-3">
            {!! $qrSvg !!}
        </div>

        <p class="text-xs text-gray-600 font-semibold mb-3">Scan QR code untuk lapor kerusakan mesin langsung di lokasi</p>

        <!-- Machine Information -->
        <div class="bg-gray-50 border border-gray-300 rounded-xl p-3 text-left space-y-1">
            <div class="flex justify-between items-center">
                <span class="text-[10px] font-bold text-gray-400 uppercase">KODE ASET:</span>
                <span class="text-sm font-black text-gray-900">{{ $machine->asset_code }}</span>
            </div>
            <div class="text-xs font-bold text-gray-800">{{ $machine->name }}</div>
            <div class="text-[11px] text-gray-600">{{ $machine->plant->name }}</div>
            <div class="text-[11px] text-gray-500 font-medium">Lini: {{ $machine->line_area ?? '-' }} &bull; {{ $machine->specific_location ?? '-' }}</div>
        </div>

        <!-- Footer -->
        <div class="mt-4 pt-3 border-t border-gray-200 text-[10px] text-gray-400 font-medium">
            URL: <span class="break-all">{{ $reportUrl }}</span>
        </div>
    </div>

</body>
</html>
