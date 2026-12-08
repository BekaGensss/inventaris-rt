@extends('layouts.app')

@section('title', 'Foto & Catat Barang')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <svg class="w-7 h-7 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold">Foto & Catat Barang</h1>
                    <p class="text-sm font-medium text-zinc-700">Ambil atau pilih foto barang, lalu sistem otomatis membantu mengisi formulir.</p>
                </div>
            </div>
            <span class="px-3 py-1.5 rounded-xl border-2 border-zinc-950 text-xs font-bold {{ $aiLiveMode ? 'bg-[#34D399]' : 'bg-[#FACC15]' }}">
                {{ $aiLiveMode ? 'Smart Scan Aktif' : 'Smart Scan Lokal' }}
            </span>
        </div>

        <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data"
              x-data="aiSnapForm()" class="space-y-6">
            @csrf
            <input type="hidden" name="ai_detected" :value="aiUsed ? 1 : 0">
            <input type="hidden" name="ai_raw_response" :value="aiRawJson">

            <div class="bg-white neo-box rounded-2xl p-5 sm:p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="font-bold text-base">1. Ambil atau Pilih Foto Barang</span>
                    <span x-show="analyzing" class="text-xs font-bold bg-[#FACC15] border-2 border-zinc-950 px-3 py-1 rounded-lg animate-pulse" style="display: none;">
                        Sedang menganalisis foto barang...
                    </span>
                </div>

                <label for="photoInput"
                       class="block cursor-pointer border-[3px] border-dashed border-zinc-950 bg-[#FEFCE8] hover:bg-[#FEF08A] rounded-2xl p-6 text-center transition">
                    <template x-if="!previewUrl">
                        <div>
                            <svg class="w-12 h-12 mx-auto mb-3 text-zinc-950" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <div class="text-lg font-bold mb-1">Klik di sini untuk Foto / Upload Barang</div>
                            <div class="text-xs font-semibold text-zinc-600">Di HP langsung membuka kamera belakang • Maksimal 5 MB (JPG/PNG/WEBP)</div>
                        </div>
                    </template>
                    <template x-if="previewUrl">
                        <div>
                            <img :src="previewUrl" alt="Preview Foto Barang"
                                 class="max-h-72 mx-auto rounded-xl border-[3px] border-zinc-950 shadow-[4px_4px_0px_0px_#09090b] mb-3 object-contain bg-white">
                            <div class="inline-flex items-center gap-1.5 bg-white border-2 border-zinc-950 px-3 py-1 rounded-lg text-xs font-bold">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span>Ganti Foto</span>
                            </div>
                        </div>
                    </template>
                    <input id="photoInput" type="file" name="photo" accept="image/*" capture="environment" required
                           @change="handlePhoto($event)" class="hidden">
                </label>

                <div x-show="aiMessage" x-transition
                     class="mt-4 p-3.5 rounded-xl border-2 border-zinc-950 bg-[#34D399] text-sm font-bold flex items-center justify-between gap-2"
                     style="display: none;">
                    <span x-text="aiMessage"></span>
                </div>
            </div>

            <div class="bg-white neo-box rounded-2xl p-5 sm:p-6 space-y-4">
                <div class="font-bold text-base border-b-2 border-zinc-200 pb-2">
                    2. Periksa & Lengkapi Detail Barang
                </div>

                <div>
                    <label class="block text-sm font-bold mb-1">Nama Barang</label>
                    <input type="text" name="name" x-model="name" required
                           placeholder="Contoh: Kursi Roda Standar Lipat"
                           class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-semibold">
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold mb-1">Kategori Barang</label>
                        <select name="category_id" x-model="categoryId" required
                                class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-1">Lokasi Ruangan</label>
                        <select name="location_id" required
                                class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                            <option value="">-- Pilih Lokasi Ruangan --</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" @selected(old('location_id') == $loc->id)>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-bold mb-1">Jumlah</label>
                        <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required
                               class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-1">Satuan</label>
                        <input type="text" name="unit" value="{{ old('unit', 'Unit') }}" required
                               placeholder="Unit / Set / Buah"
                               class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                    </div>

                    <div class="col-span-2 sm:col-span-1">
                        <label class="block text-sm font-bold mb-1">Tanggal Catat</label>
                        <input type="date" name="recorded_at" value="{{ old('recorded_at', now()->toDateString()) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold mb-2">Kondisi Barang Saat Ini</label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="condition" value="baik" x-model="condition" class="sr-only peer">
                            <div class="text-center py-3 px-2 rounded-xl border-2 border-zinc-950 font-bold text-xs sm:text-sm bg-zinc-50 peer-checked:bg-[#34D399] peer-checked:shadow-[3px_3px_0px_0px_#09090b]">
                                Baik
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="condition" value="perlu_servis" x-model="condition" class="sr-only peer">
                            <div class="text-center py-3 px-2 rounded-xl border-2 border-zinc-950 font-bold text-xs sm:text-sm bg-zinc-50 peer-checked:bg-[#FDE047] peer-checked:shadow-[3px_3px_0px_0px_#09090b]">
                                Perlu Servis
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="condition" value="rusak_berat" x-model="condition" class="sr-only peer">
                            <div class="text-center py-3 px-2 rounded-xl border-2 border-zinc-950 font-bold text-xs sm:text-sm bg-zinc-50 peer-checked:bg-[#FB7185] peer-checked:shadow-[3px_3px_0px_0px_#09090b]">
                                Rusak Berat
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold mb-1">Catatan / Deskripsi Singkat</label>
                    <textarea name="description" x-model="description" rows="3"
                              placeholder="Keterangan fisik barang atau catatan tambahan..."
                              class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-medium"></textarea>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 bg-[#FACC15] hover:bg-[#fde047] text-zinc-950 font-bold py-4 px-6 rounded-xl neo-btn text-lg">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>SIMPAN BARANG & BUAT QR CODE</span>
                </button>
                <a href="{{ route('items.index') }}"
                   class="bg-white hover:bg-zinc-100 text-zinc-950 font-bold py-4 px-6 rounded-xl neo-btn text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function aiSnapForm() {
        return {
            previewUrl: null,
            analyzing: false,
            aiUsed: false,
            aiRawJson: '',
            aiMessage: '',
            name: @json(old('name', '')),
            categoryId: @json(old('category_id', '')),
            condition: @json(old('condition', 'baik')),
            description: @json(old('description', '')),

            async handlePhoto(event) {
                const file = event.target.files[0];
                if (!file) return;

                this.previewUrl = URL.createObjectURL(file);
                this.analyzing = true;
                this.aiMessage = '';

                const formData = new FormData();
                formData.append('photo', file);

                try {
                    const res = await fetch('{{ route('ai.analyze') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: formData
                    });

                    const json = await res.json();
                    if (json.ok && json.data) {
                        this.name = json.data.name || this.name;
                        if (json.data.category_id) {
                            this.categoryId = String(json.data.category_id);
                        }
                        if (json.data.condition) {
                            this.condition = json.data.condition;
                        }
                        this.description = json.data.description || this.description;
                        this.aiUsed = true;
                        this.aiRawJson = JSON.stringify(json.data);

                        const modeText = json.data.mode === 'fallback'
                            ? 'Smart Scan berhasil mengisi formulir otomatis. Silakan cek & sesuaikan!'
                            : 'Smart Scan berhasil mengenali barang dari foto!';
                        this.aiMessage = modeText;
                    }
                } catch (e) {
                    this.aiMessage = 'Smart Scan tidak merespons, silakan isi formulir secara manual.';
                } finally {
                    this.analyzing = false;
                }
            }
        }
    }
</script>
@endpush
