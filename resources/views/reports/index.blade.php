@extends('layouts.app')

@section('title', 'Laporan & Export Excel')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Laporan Inventaris & Export Excel</h1>
            <p class="text-sm font-medium text-zinc-700">Saring data sesuai kebutuhan lalu unduh ke format Excel atau cetak resmi.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('reports.excel', request()->query()) }}"
               class="inline-flex items-center gap-2 bg-[#34D399] hover:bg-[#6ee7b7] font-bold px-5 py-2.5 rounded-xl neo-btn text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>Download Excel (.xlsx)</span>
            </a>
            <a href="{{ route('reports.csv', request()->query()) }}"
               class="inline-flex items-center gap-2 bg-white hover:bg-zinc-100 font-bold px-4 py-2.5 rounded-xl neo-btn text-sm">
                <span>CSV</span>
            </a>
            <a href="{{ route('reports.print', request()->query()) }}" target="_blank"
               class="inline-flex items-center gap-2 bg-[#FACC15] hover:bg-[#fde047] font-bold px-5 py-2.5 rounded-xl neo-btn text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Laporan</span>
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('reports.index') }}" class="bg-white neo-box rounded-2xl p-4 sm:p-5 mb-6">
        <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2">
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari nama barang atau kode (misal: Kursi Roda)..."
                       class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-medium">
            </div>

            <select name="category_id" class="px-3 py-2.5 rounded-xl neo-input text-sm font-bold">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="location_id" class="px-3 py-2.5 rounded-xl neo-input text-sm font-bold">
                <option value="">Semua Ruangan</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc->id }}" @selected(request('location_id') == $loc->id)>{{ $loc->name }}</option>
                @endforeach
            </select>

            <select name="condition" class="px-3 py-2.5 rounded-xl neo-input text-sm font-bold">
                <option value="">Semua Kondisi</option>
                <option value="baik" @selected(request('condition') === 'baik')>Baik</option>
                <option value="perlu_servis" @selected(request('condition') === 'perlu_servis')>Perlu Servis</option>
                <option value="rusak_berat" @selected(request('condition') === 'rusak_berat')>Rusak Berat</option>
            </select>
        </div>

        <div class="flex flex-wrap items-center gap-2 mt-3 pt-3 border-t-2 border-zinc-200">
            <button type="submit" class="inline-flex items-center gap-2 bg-[#38BDF8] hover:bg-[#7dd3fc] font-bold px-4 py-2 rounded-xl neo-btn text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span>Cari & Terapkan Filter</span>
            </button>
            @if(request()->hasAny(['q', 'category_id', 'location_id', 'condition']))
                <a href="{{ route('reports.index') }}" class="bg-zinc-200 font-bold px-3.5 py-2 rounded-xl border-2 border-zinc-950 text-sm">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div class="bg-white neo-box rounded-2xl overflow-hidden">
        <div class="p-4 bg-zinc-50 border-b-2 border-zinc-950 font-bold text-sm">
            Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} item inventaris
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#FACC15] border-b-[3px] border-zinc-950 text-xs uppercase font-bold">
                        <th class="p-3">Kode</th>
                        <th class="p-3">Nama Barang</th>
                        <th class="p-3">Kategori</th>
                        <th class="p-3">Ruangan</th>
                        <th class="p-3">Jumlah</th>
                        <th class="p-3">Kondisi</th>
                        <th class="p-3">Tgl Catat</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-zinc-200">
                    @forelse($items as $item)
                        <tr>
                            <td class="p-3 font-bold whitespace-nowrap">{{ $item->code }}</td>
                            <td class="p-3 font-bold">{{ $item->name }}</td>
                            <td class="p-3">{{ $item->category->name }}</td>
                            <td class="p-3">{{ $item->location->name }}</td>
                            <td class="p-3 font-bold whitespace-nowrap">{{ $item->quantity }} {{ $item->unit }}</td>
                            <td class="p-3 whitespace-nowrap">
                                <span class="inline-block whitespace-nowrap px-2.5 py-0.5 rounded border-2 border-zinc-950 text-xs font-bold {{ $item->conditionBadgeClass() }}">
                                    {{ $item->conditionLabel() }}
                                </span>
                            </td>
                            <td class="p-3 whitespace-nowrap">{{ $item->recorded_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center font-bold text-zinc-500">Tidak ada data sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        {{ $items->links() }}
    </div>
@endsection
