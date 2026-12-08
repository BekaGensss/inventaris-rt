@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="bg-[#FACC15] neo-box rounded-2xl p-6 sm:p-8 mb-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
        <div>
            <div class="inline-block bg-white border-2 border-zinc-950 px-3 py-1 rounded-lg text-xs font-bold mb-3">
                MODE CEPAT BAGIAN RUMAH TANGGA
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold leading-tight mb-2">
                Halo, {{ auth()->user()->name }}!
            </h1>
            <p class="text-sm sm:text-base font-semibold text-zinc-900 max-w-2xl">
                Mau catat barang baru? Tidak perlu buka Google Drive atau spreadsheet. Klik tombol di samping, foto barangnya, lalu biarkan AI membantu mengisi datanya.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto shrink-0">
            <a href="{{ route('items.create') }}"
               class="bg-white hover:bg-zinc-100 text-zinc-950 font-bold px-6 py-4 rounded-xl neo-btn text-center text-base sm:text-lg flex items-center justify-center gap-3">
                <svg class="w-6 h-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>FOTO BARANG</span>
            </a>
            <a href="{{ route('reports.excel') }}"
               class="bg-[#34D399] hover:bg-[#6ee7b7] text-zinc-950 font-bold px-5 py-4 rounded-xl neo-btn text-center text-sm sm:text-base flex items-center justify-center gap-2">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>Unduh Excel</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 mb-8">
        <div class="bg-[#38BDF8] neo-box rounded-2xl p-5">
            <div class="text-xs font-bold uppercase tracking-wider mb-1">Total Barang</div>
            <div class="text-3xl sm:text-4xl font-bold">{{ $totalItems }}</div>
            <div class="text-xs font-bold mt-2 bg-white/80 inline-block px-2 py-0.5 rounded border border-zinc-950">
                {{ $totalUnits }} Total Unit • {{ $totalLocations }} Ruangan
            </div>
        </div>

        <div class="bg-[#34D399] neo-box rounded-2xl p-5">
            <div class="text-xs font-bold uppercase tracking-wider mb-1">Kondisi Baik</div>
            <div class="text-3xl sm:text-4xl font-bold">{{ $goodCount }}</div>
            <div class="text-xs font-bold mt-2 bg-white/80 inline-block px-2 py-0.5 rounded border border-zinc-950">
                {{ $totalItems > 0 ? round(($goodCount / $totalItems) * 100) : 0 }}% Siap Pakai
            </div>
        </div>

        <div class="bg-[#FDE047] neo-box rounded-2xl p-5">
            <div class="text-xs font-bold uppercase tracking-wider mb-1">Perlu Servis</div>
            <div class="text-3xl sm:text-4xl font-bold">{{ $serviceCount }}</div>
            <div class="text-xs font-bold mt-2 bg-white/80 inline-block px-2 py-0.5 rounded border border-zinc-950">
                Butuh Perawatan
            </div>
        </div>

        <div class="bg-[#FB7185] neo-box rounded-2xl p-5">
            <div class="text-xs font-bold uppercase tracking-wider mb-1">Rusak Berat</div>
            <div class="text-3xl sm:text-4xl font-bold">{{ $brokenCount }}</div>
            <div class="text-xs font-bold mt-2 bg-white/80 inline-block px-2 py-0.5 rounded border border-zinc-950">
                Perlu Penggantian
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white neo-box rounded-2xl p-5 sm:p-6">
            <h2 class="text-lg font-bold mb-4">Barang per Kategori</h2>
            <div class="h-64">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

        <div class="bg-white neo-box rounded-2xl p-5 sm:p-6">
            <h2 class="text-lg font-bold mb-4">Ringkasan Kondisi Barang</h2>
            <div class="h-64 flex items-center justify-center">
                <canvas id="conditionChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white neo-box rounded-2xl p-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold">Barang Terbaru Dicatat</h2>
                <a href="{{ route('items.index') }}" class="text-sm font-bold underline">Lihat Semua →</a>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                @foreach($latestItems as $item)
                    <a href="{{ route('items.show', $item) }}"
                       class="block bg-[#FEFCE8] hover:bg-[#FEF08A] rounded-xl neo-box-sm p-3 transition">
                        <div class="flex gap-3 items-center">
                            <img src="{{ $item->photoUrl() }}" alt="{{ $item->name }}" loading="lazy" decoding="async"
                                 class="w-16 h-16 object-cover rounded-lg border-2 border-zinc-950 bg-white shrink-0">
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-bold text-zinc-600">{{ $item->code }}</div>
                                <div class="font-bold text-sm truncate">{{ $item->name }}</div>
                                <div class="text-xs font-semibold text-zinc-700 truncate flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span class="truncate">{{ $item->location->name }}</span>
                                </div>
                                <span class="inline-block mt-1 px-2 py-0.5 text-[11px] font-bold rounded border border-zinc-950 {{ $item->conditionBadgeClass() }}">
                                    {{ $item->conditionLabel() }}
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="bg-white neo-box rounded-2xl p-5 sm:p-6">
            <h2 class="text-lg font-bold mb-4">Perlu Perhatian</h2>
            @if($attentionItems->isEmpty())
                <div class="bg-[#34D399] border-2 border-zinc-950 rounded-xl p-4 font-bold text-sm">
                    Semua barang saat ini dalam kondisi baik!
                </div>
            @else
                <div class="space-y-3">
                    @foreach($attentionItems as $item)
                        <a href="{{ route('items.show', $item) }}"
                           class="block p-3 rounded-xl border-2 border-zinc-950 bg-zinc-50 hover:bg-amber-100">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-xs font-bold">{{ $item->code }}</span>
                                <span class="px-2 py-0.5 text-[11px] font-bold rounded border border-zinc-950 {{ $item->conditionBadgeClass() }}">
                                    {{ $item->conditionLabel() }}
                                </span>
                            </div>
                            <div class="font-bold text-sm">{{ $item->name }}</div>
                            <div class="text-xs text-zinc-600 font-medium flex items-center gap-1 mt-0.5">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{{ $item->location->name }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const catLabels = @json($catLabels);
    const catCounts = @json($catCounts);

    new Chart(document.getElementById('categoryChart'), {
        type: 'bar',
        data: {
            labels: catLabels,
            datasets: [{
                label: 'Jumlah Barang',
                data: catCounts,
                backgroundColor: ['#38BDF8', '#FACC15', '#34D399', '#A78BFA', '#FB7185', '#FDBA74'],
                borderColor: '#09090b',
                borderWidth: 2,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });

    new Chart(document.getElementById('conditionChart'), {
        type: 'doughnut',
        data: {
            labels: ['Baik', 'Perlu Servis', 'Rusak Berat'],
            datasets: [{
                data: [{{ $goodCount }}, {{ $serviceCount }}, {{ $brokenCount }}],
                backgroundColor: ['#34D399', '#FDE047', '#FB7185'],
                borderColor: '#09090b',
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { font: { weight: 'bold' } } }
            }
        }
    });
</script>
@endpush
