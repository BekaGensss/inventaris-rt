@extends('layouts.app')

@section('title', $item->name)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('items.index') }}" class="inline-flex items-center gap-2 bg-white px-4 py-2 rounded-xl neo-btn font-bold text-sm">
            ← Kembali ke Daftar
        </a>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('items.label', $item) }}" target="_blank"
               class="inline-flex items-center gap-2 bg-[#FACC15] hover:bg-[#fde047] px-4 py-2 rounded-xl neo-btn font-bold text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                <span>Cetak Label QR</span>
            </a>
            <a href="{{ route('items.edit', $item) }}"
               class="inline-flex items-center gap-2 bg-[#38BDF8] hover:bg-[#7dd3fc] px-4 py-2 rounded-xl neo-btn font-bold text-sm">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>Edit Data</span>
            </a>
            @if(auth()->user()?->hasPermission('can_delete'))
                <form method="POST" action="{{ route('items.destroy', $item) }}"
                      onsubmit="return confirm('Yakin ingin menghapus barang {{ $item->code }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-2 bg-[#FB7185] hover:bg-rose-400 px-4 py-2 rounded-xl neo-btn font-bold text-sm">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span>Hapus</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="space-y-6">
            <div class="bg-white neo-box rounded-2xl overflow-hidden">
                <img src="{{ $item->photoUrl() }}" alt="{{ $item->name }}" class="w-full h-72 object-cover border-b-[3px] border-zinc-950">
                <div class="p-4 flex items-center justify-between">
                    <span class="font-bold text-sm bg-[#FACC15] border-2 border-zinc-950 px-3 py-1 rounded-lg">{{ $item->code }}</span>
                    <span class="font-bold text-xs px-3 py-1 rounded-lg border-2 border-zinc-950 {{ $item->conditionBadgeClass() }}">
                        {{ $item->conditionLabel() }}
                    </span>
                </div>
            </div>

            <div class="bg-white neo-box rounded-2xl p-5 text-center">
                <div class="font-bold text-sm uppercase tracking-wider mb-3">QR Code Inventaris</div>
                <div id="itemQr" class="inline-block p-3 bg-white border-[3px] border-zinc-950 rounded-xl mb-3"></div>
                <div class="text-xs font-semibold text-zinc-600 mb-3">
                    Scan QR ini untuk membuka detail & update kondisi barang di lapangan.
                </div>
                <a href="{{ route('items.label', $item) }}" target="_blank"
                   class="flex items-center justify-center gap-2 w-full bg-[#FACC15] font-bold py-2.5 rounded-xl neo-btn text-sm">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Stiker QR</span>
                </a>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white neo-box rounded-2xl p-6">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    @if($item->ai_detected)
                        <span class="bg-[#34D399] border-2 border-zinc-950 px-2.5 py-0.5 rounded-lg text-xs font-bold">Terdeteksi Otomatis</span>
                    @endif
                    <span class="inline-flex items-center gap-1.5 bg-zinc-100 border-2 border-zinc-950 px-2.5 py-0.5 rounded-lg text-xs font-bold">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>{{ $item->recorded_at->format('d M Y') }}</span>
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold mb-4">{{ $item->name }}</h1>

                <div class="grid sm:grid-cols-2 gap-4 mb-4">
                    <div class="bg-[#FEFCE8] border-2 border-zinc-950 rounded-xl p-3.5">
                        <div class="text-xs font-bold text-zinc-600 uppercase">Kategori</div>
                        <div class="font-bold text-base">{{ $item->category->name }}</div>
                    </div>
                    <div class="bg-[#FEFCE8] border-2 border-zinc-950 rounded-xl p-3.5">
                        <div class="text-xs font-bold text-zinc-600 uppercase">Lokasi Ruangan</div>
                        <div class="font-bold text-base flex items-center gap-1.5 mt-0.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ $item->location->name }}</span>
                        </div>
                    </div>
                    <div class="bg-[#FEFCE8] border-2 border-zinc-950 rounded-xl p-3.5">
                        <div class="text-xs font-bold text-zinc-600 uppercase">Jumlah</div>
                        <div class="font-bold text-base">{{ $item->quantity }} {{ $item->unit }}</div>
                    </div>
                    <div class="bg-[#FEFCE8] border-2 border-zinc-950 rounded-xl p-3.5">
                        <div class="text-xs font-bold text-zinc-600 uppercase">Dicatat Oleh</div>
                        <div class="font-bold text-base">{{ $item->creator->name }}</div>
                    </div>
                </div>

                @if($item->description)
                    <div class="bg-zinc-50 border-2 border-zinc-950 rounded-xl p-4">
                        <div class="text-xs font-bold text-zinc-600 uppercase mb-1">Catatan / Deskripsi</div>
                        <p class="text-sm font-medium">{{ $item->description }}</p>
                    </div>
                @endif
            </div>

            <div class="bg-[#38BDF8] neo-box rounded-2xl p-6">
                <h2 class="text-lg font-bold mb-1">Update Kondisi atau Pindah Ruangan</h2>
                <p class="text-xs font-semibold text-zinc-900 mb-4">Perubahan akan langsung tercatat di riwayat barang di bawah.</p>

                <form method="POST" action="{{ route('items.logs.store', $item) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase mb-1">Kondisi Terbaru</label>
                            <select name="condition" class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                                <option value="baik" @selected($item->condition === 'baik')>Baik</option>
                                <option value="perlu_servis" @selected($item->condition === 'perlu_servis')>Perlu Servis</option>
                                <option value="rusak_berat" @selected($item->condition === 'rusak_berat')>Rusak Berat</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase mb-1">Lokasi Ruangan</label>
                            <select name="location_id" class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" @selected($item->location_id === $loc->id)>{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase mb-1">Catatan Perubahan</label>
                        <input type="text" name="notes" required
                               placeholder="Contoh: Dipindah ke Poli Umum / AC sudah dicuci"
                               class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-medium">
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                        <input type="file" name="photo" accept="image/*" capture="environment"
                               class="w-full sm:w-auto max-w-full text-xs font-bold bg-white border-2 border-zinc-950 rounded-xl p-2">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-[#FACC15] hover:bg-[#fde047] font-bold px-5 py-2.5 rounded-xl neo-btn text-sm">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Simpan Update</span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white neo-box rounded-2xl p-6">
                <h2 class="text-lg font-bold mb-4">Riwayat Kondisi & Mutasi Ruangan</h2>
                <div class="space-y-4">
                    @foreach($item->logs as $log)
                        <div class="border-l-4 border-zinc-950 pl-4 py-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-bold text-sm">{{ $log->actionLabel() }}</span>
                                <span class="text-xs font-bold text-zinc-500">{{ $log->created_at->format('d M Y H:i') }}</span>
                            </div>
                            <p class="text-sm font-medium text-zinc-800 mt-1">{{ $log->notes }}</p>
                            <div class="text-xs font-semibold text-zinc-600 mt-1">
                                Oleh: {{ $log->user->name }}
                                @if($log->toLocation)
                                    • Lokasi: {{ $log->toLocation->name }}
                                @endif
                            </div>
                            @if($log->photo_path)
                                <img src="{{ route('media.show', ['path' => $log->photo_path]) }}" alt="Bukti"
                                     class="mt-2 w-32 h-24 object-cover rounded-lg border-2 border-zinc-950">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById("itemQr"), {
        text: "{{ route('items.show', $item) }}",
        width: 150,
        height: 150,
        colorDark : "#09090b",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.M
    });
</script>
@endpush
