@extends('layouts.app')

@section('title', 'Daftar Barang')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Daftar Barang Inventaris</h1>
            <p class="text-sm font-medium text-zinc-700">Cari, filter per ruangan, atau cetak stiker QR Code dengan cepat.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('items.labels.batch') }}" target="_blank"
               class="inline-flex items-center gap-2 bg-white hover:bg-zinc-100 font-bold px-4 py-2.5 rounded-xl neo-btn text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                <span>Cetak Label QR</span>
            </a>
            <a href="{{ route('items.create') }}"
               class="inline-flex items-center gap-2 bg-[#FACC15] hover:bg-[#fde047] font-bold px-5 py-2.5 rounded-xl neo-btn text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>FOTO BARANG</span>
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('items.index') }}" class="bg-white neo-box rounded-2xl p-4 sm:p-5 mb-6">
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

        <div class="flex flex-wrap items-center justify-between gap-3 mt-4 pt-3 border-t-2 border-zinc-200">
            <div class="flex items-center gap-2">
                <button type="submit" class="inline-flex items-center gap-2 bg-[#38BDF8] hover:bg-[#7dd3fc] font-bold px-4 py-2 rounded-xl neo-btn text-sm">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>Cari & Filter</span>
                </button>
                @if(request()->hasAny(['q', 'category_id', 'location_id', 'condition']))
                    <a href="{{ route('items.index') }}" class="bg-zinc-200 font-bold px-3 py-2 rounded-xl border-2 border-zinc-950 text-sm">
                        Reset
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-zinc-600">Tampilan:</span>
                <a href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}"
                   class="px-3 py-1.5 rounded-lg border-2 border-zinc-950 text-xs font-bold {{ $viewMode === 'grid' ? 'bg-[#FACC15]' : 'bg-white' }}">
                    Kartu Foto
                </a>
                <a href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}"
                   class="px-3 py-1.5 rounded-lg border-2 border-zinc-950 text-xs font-bold {{ $viewMode === 'table' ? 'bg-[#FACC15]' : 'bg-white' }}">
                    Tabel
                </a>
            </div>
        </div>
    </form>

    @if($items->isEmpty())
        <div class="bg-white neo-box rounded-2xl p-10 text-center">
            <svg class="w-12 h-12 mx-auto mb-3 text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <div class="text-lg font-bold mb-1">Belum ada barang yang cocok</div>
            <p class="text-sm text-zinc-600 mb-5">Coba ubah kata kunci pencarian atau langsung foto barang baru.</p>
            <a href="{{ route('items.create') }}" class="inline-flex items-center gap-2 bg-[#FACC15] font-bold px-6 py-3 rounded-xl neo-btn">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>FOTO BARANG BARU</span>
            </a>
        </div>
    @elseif($viewMode === 'table')
        <div class="bg-white neo-box rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FACC15] border-b-[3px] border-zinc-950 text-xs uppercase font-bold">
                            <th class="p-3.5">Foto</th>
                            <th class="p-3.5">Kode & Nama</th>
                            <th class="p-3.5">Kategori</th>
                            <th class="p-3.5">Ruangan</th>
                            <th class="p-3.5">Jumlah</th>
                            <th class="p-3.5">Kondisi</th>
                            <th class="p-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-zinc-200 text-sm">
                        @foreach($items as $item)
                            <tr class="hover:bg-amber-50">
                                <td class="p-3">
                                    <img src="{{ $item->photoUrl() }}" alt="{{ $item->name }}" loading="lazy" decoding="async" class="w-12 h-12 object-cover rounded-lg border-2 border-zinc-950">
                                </td>
                                <td class="p-3">
                                    <div class="text-xs font-bold text-zinc-500">{{ $item->code }}</div>
                                    <div class="font-bold">{{ $item->name }}</div>
                                </td>
                                <td class="p-3 font-medium">{{ $item->category->name }}</td>
                                <td class="p-3 font-medium">{{ $item->location->name }}</td>
                                <td class="p-3 font-bold">{{ $item->quantity }} {{ $item->unit }}</td>
                                <td class="p-3">
                                    <span class="px-2.5 py-1 rounded-md text-xs font-bold border-2 border-zinc-950 {{ $item->conditionBadgeClass() }}">
                                        {{ $item->conditionLabel() }}
                                    </span>
                                </td>
                                <td class="p-3 text-right">
                                    <a href="{{ route('items.show', $item) }}" class="inline-block bg-[#38BDF8] px-3 py-1.5 rounded-lg border-2 border-zinc-950 font-bold text-xs">
                                        Detail & QR
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($items as $item)
                <div class="bg-white neo-box rounded-2xl overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="relative border-b-[3px] border-zinc-950 bg-zinc-100 h-48">
                            <img src="{{ $item->photoUrl() }}" alt="{{ $item->name }}" loading="lazy" decoding="async" class="w-full h-full object-cover">
                            <span class="absolute top-3 left-3 bg-[#FACC15] border-2 border-zinc-950 px-2.5 py-1 rounded-lg text-xs font-bold">
                                {{ $item->code }}
                            </span>
                            @if($item->ai_detected)
                                <span class="absolute top-3 right-3 bg-white border-2 border-zinc-950 px-2 py-0.5 rounded-lg text-[11px] font-bold">
                                    Auto-Scan
                                </span>
                            @endif
                        </div>

                        <div class="p-4">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <h3 class="font-bold text-lg leading-snug">{{ $item->name }}</h3>
                                <span class="shrink-0 px-2.5 py-0.5 rounded-md text-xs font-bold border-2 border-zinc-950 {{ $item->conditionBadgeClass() }}">
                                    {{ $item->conditionLabel() }}
                                </span>
                            </div>
                            <div class="text-xs font-bold text-zinc-600 mb-1 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                                <span>{{ $item->category->name }}</span>
                            </div>
                            <div class="text-xs font-bold text-zinc-800 mb-2 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{{ $item->location->name }} • {{ $item->quantity }} {{ $item->unit }}</span>
                            </div>
                            @if($item->description)
                                <p class="text-xs text-zinc-600 line-clamp-2">{{ $item->description }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="p-4 pt-0 flex gap-2">
                        <a href="{{ route('items.show', $item) }}"
                           class="flex-1 text-center bg-[#38BDF8] hover:bg-[#7dd3fc] font-bold py-2.5 rounded-xl neo-btn text-sm">
                            Lihat Detail & QR
                        </a>
                        <a href="{{ route('items.label', $item) }}" target="_blank"
                           class="inline-flex items-center justify-center bg-white hover:bg-zinc-100 font-bold px-3.5 py-2.5 rounded-xl neo-btn text-sm" title="Cetak Label QR">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-6">
        {{ $items->links() }}
    </div>
@endsection
