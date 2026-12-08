<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Resmi Inventaris RT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rt.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="bg-white text-zinc-950 p-8 font-sans">
    <div class="no-print max-w-5xl mx-auto mb-6 flex justify-end gap-2">
        <button onclick="window.print()" class="inline-flex items-center gap-2 bg-[#FACC15] border-2 border-zinc-950 font-bold px-5 py-2 rounded-lg text-sm">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    <div class="max-w-5xl mx-auto">
        <div class="border-b-4 border-zinc-950 pb-4 mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold uppercase">Bagian Rumah Tangga (RT)</h1>
                <p class="text-sm font-semibold">Laporan Rekapitulasi Data Inventaris Barang</p>
            </div>
            <div class="text-right text-xs font-bold">
                <div>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }} WIB</div>
                <div>Total Item: {{ $items->count() }}</div>
            </div>
        </div>

        <table class="w-full border-collapse border-2 border-zinc-950 text-xs mb-10">
            <thead>
                <tr class="bg-zinc-200">
                    <th class="border-2 border-zinc-950 p-2 text-left">No</th>
                    <th class="border-2 border-zinc-950 p-2 text-left">Kode</th>
                    <th class="border-2 border-zinc-950 p-2 text-left">Nama Barang</th>
                    <th class="border-2 border-zinc-950 p-2 text-left">Kategori</th>
                    <th class="border-2 border-zinc-950 p-2 text-left">Lokasi Ruangan</th>
                    <th class="border-2 border-zinc-950 p-2 text-center">Jml</th>
                    <th class="border-2 border-zinc-950 p-2 text-left">Kondisi</th>
                    <th class="border-2 border-zinc-950 p-2 text-left">Tgl Catat</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $i => $item)
                    <tr>
                        <td class="border border-zinc-950 p-2">{{ $i + 1 }}</td>
                        <td class="border border-zinc-950 p-2 font-bold">{{ $item->code }}</td>
                        <td class="border border-zinc-950 p-2 font-semibold">{{ $item->name }}</td>
                        <td class="border border-zinc-950 p-2">{{ $item->category->name }}</td>
                        <td class="border border-zinc-950 p-2">{{ $item->location->name }}</td>
                        <td class="border border-zinc-950 p-2 text-center">{{ $item->quantity }} {{ $item->unit }}</td>
                        <td class="border border-zinc-950 p-2 font-bold">{{ $item->conditionLabel() }}</td>
                        <td class="border border-zinc-950 p-2">{{ $item->recorded_at->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="grid grid-cols-2 gap-8 text-sm text-center mt-12">
            <div>
                <div class="mb-16 font-semibold">Petugas Pencatat Rumah Tangga,</div>
                <div class="font-bold underline">{{ auth()->user()->name }}</div>
            </div>
            <div>
                <div class="mb-16 font-semibold">Mengetahui, Admin / Koordinator RT</div>
                <div class="font-bold underline">( ________________________ )</div>
            </div>
        </div>
    </div>
</body>
</html>
