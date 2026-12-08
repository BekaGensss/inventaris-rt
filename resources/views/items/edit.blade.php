@extends('layouts.app')

@section('title', 'Edit Barang - ' . $item->code)

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-5">
            <a href="{{ route('items.show', $item) }}" class="inline-flex items-center gap-2 bg-white px-4 py-2 rounded-xl neo-btn font-bold text-sm">
                ← Kembali
            </a>
        </div>

        <form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data" class="bg-white neo-box rounded-2xl p-6 space-y-4">
            @csrf
            @method('PUT')

            <div class="flex items-center justify-between border-b-2 border-zinc-200 pb-3">
                <h1 class="text-2xl font-bold">Edit Barang {{ $item->code }}</h1>
                <span class="bg-[#FACC15] border-2 border-zinc-950 px-3 py-1 rounded-lg text-xs font-bold">{{ $item->code }}</span>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                <img src="{{ $item->photoUrl() }}" alt="{{ $item->name }}" class="w-24 h-24 object-cover rounded-xl border-2 border-zinc-950 shrink-0">
                <div class="min-w-0 flex-1">
                    <label class="block text-sm font-bold mb-1">Ganti Foto (Opsional)</label>
                    <input type="file" name="photo" accept="image/*" capture="environment" class="w-full max-w-full text-xs font-bold">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold mb-1">Nama Barang</label>
                <input type="text" name="name" value="{{ old('name', $item->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-semibold">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold mb-1">Kategori</label>
                    <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $item->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Lokasi Ruangan</label>
                    <select name="location_id" required class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" @selected(old('location_id', $item->location_id) == $loc->id)>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-bold mb-1">Jumlah</label>
                    <input type="number" name="quantity" value="{{ old('quantity', $item->quantity) }}" min="1" required class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Satuan</label>
                    <input type="text" name="unit" value="{{ old('unit', $item->unit) }}" required class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-sm font-bold mb-1">Tanggal Catat</label>
                    <input type="date" name="recorded_at" value="{{ old('recorded_at', $item->recorded_at->format('Y-m-d')) }}" required class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold mb-1">Kondisi</label>
                <select name="condition" required class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                    <option value="baik" @selected(old('condition', $item->condition) === 'baik')>Baik</option>
                    <option value="perlu_servis" @selected(old('condition', $item->condition) === 'perlu_servis')>Perlu Servis</option>
                    <option value="rusak_berat" @selected(old('condition', $item->condition) === 'rusak_berat')>Rusak Berat</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold mb-1">Catatan</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-medium">{{ old('description', $item->description) }}</textarea>
            </div>

            <div class="pt-2 flex gap-3">
                <button type="submit" class="inline-flex items-center gap-2 bg-[#FACC15] hover:bg-[#fde047] font-bold px-6 py-3 rounded-xl neo-btn">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
                <a href="{{ route('items.show', $item) }}" class="bg-white font-bold px-5 py-3 rounded-xl neo-btn">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
