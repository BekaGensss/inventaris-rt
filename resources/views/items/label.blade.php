<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Stiker Label QR - Inventaris RT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rt.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-[#FEFCE8] text-zinc-950 p-6 font-sans">
    <div class="no-print max-w-5xl mx-auto mb-6 flex items-center justify-between gap-4 bg-white border-[3px] border-zinc-950 shadow-[4px_4px_0px_0px_#09090b] rounded-xl p-4">
        <div>
            <h1 class="font-bold text-lg">Cetak Stiker Label QR Inventaris</h1>
            <p class="text-xs font-semibold text-zinc-600">Siap ditempel pada aset fisik Bagian Rumah Tangga.</p>
        </div>
        <div class="flex gap-2">
            <button onclick="window.print()" class="inline-flex items-center gap-2 bg-[#FACC15] border-2 border-zinc-950 shadow-[3px_3px_0px_0px_#09090b] font-bold px-5 py-2 rounded-xl text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Sekarang</span>
            </button>
            <button onclick="window.close()" class="bg-zinc-100 border-2 border-zinc-950 font-bold px-4 py-2 rounded-xl text-sm">
                Tutup
            </button>
        </div>
    </div>

    <div class="max-w-5xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($items as $item)
            <div class="bg-white border-[3px] border-zinc-950 rounded-xl p-4 flex items-center gap-4 break-inside-avoid">
                <div id="qr-{{ $item->id }}" class="shrink-0 p-1.5 border-2 border-zinc-950 rounded-lg bg-white"></div>
                <div class="min-w-0">
                    <div class="text-[10px] font-bold uppercase tracking-wider bg-[#FACC15] border border-zinc-950 inline-block px-2 py-0.5 rounded mb-1">
                        INVENTARIS • BAGIAN RT
                    </div>
                    <div class="font-bold text-sm leading-tight truncate">{{ $item->name }}</div>
                    <div class="font-bold text-base mt-0.5">{{ $item->code }}</div>
                    <div class="text-xs font-semibold text-zinc-600 truncate">{{ $item->location->name }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        @foreach($items as $item)
            new QRCode(document.getElementById("qr-{{ $item->id }}"), {
                text: "{{ route('items.show', $item) }}",
                width: 84,
                height: 84,
                colorDark: "#09090b",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.M
            });
        @endforeach
    </script>
</body>
</html>

