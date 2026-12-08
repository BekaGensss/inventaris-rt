@extends('layouts.app')

@section('title', 'Master Kategori')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold">Master Kategori Barang</h1>
        <p class="text-sm font-medium text-zinc-700">Kode kategori digunakan otomatis untuk penomoran kode inventaris (contoh: RT-ELK-0001).</p>
    </div>

    <div x-data="{ editing: null }" class="grid lg:grid-cols-3 gap-6">
        <div class="bg-white neo-box rounded-2xl p-6 h-fit">
            <h2 class="text-lg font-bold mb-4">Tambah Kategori Baru</h2>
            <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-bold mb-1">Kode Singkat (Huruf/Angka)</label>
                    <input type="text" name="code" required maxlength="10" placeholder="Contoh: MED" class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold uppercase">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Nama Kategori</label>
                    <input type="text" name="name" required placeholder="Contoh: Peralatan Medis Ringan" class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Keterangan</label>
                    <textarea name="description" rows="2" class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-medium"></textarea>
                </div>
                <button type="submit" class="w-full bg-[#FACC15] font-bold py-3 rounded-xl neo-btn">
                    + Tambah Kategori
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white neo-box rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#A78BFA] border-b-[3px] border-zinc-950 text-xs uppercase font-bold">
                            <th class="p-3.5">Kode</th>
                            <th class="p-3.5">Nama Kategori</th>
                            <th class="p-3.5 text-center">Jumlah Barang</th>
                            <th class="p-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-zinc-200">
                        @foreach($categories as $cat)
                            <tr>
                                <td class="p-3.5 font-bold">{{ $cat->code }}</td>
                                <td class="p-3.5">
                                    <div class="font-bold">{{ $cat->name }}</div>
                                    @if($cat->description)
                                        <div class="text-xs text-zinc-600">{{ $cat->description }}</div>
                                    @endif
                                </td>
                                <td class="p-3.5 text-center font-bold">{{ $cat->items_count }}</td>
                                <td class="p-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button"
                                                @click="editing = {{ Js::from(['id' => $cat->id, 'code' => $cat->code, 'name' => $cat->name, 'description' => $cat->description ?? '', 'url' => route('categories.update', $cat)]) }}"
                                                class="bg-[#38BDF8] hover:bg-[#7dd3fc] px-3 py-1 rounded-lg border-2 border-zinc-950 font-bold text-xs">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-rose-300 hover:bg-rose-400 px-3 py-1 rounded-lg border-2 border-zinc-950 font-bold text-xs">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="editing" x-cloak
             class="fixed inset-0 z-50 bg-zinc-950/50 flex items-center justify-center p-4">
            <div @click.away="editing = null" class="bg-white neo-box rounded-2xl p-6 w-full max-w-md">
                <div class="flex items-center justify-between mb-4 pb-2 border-b-2 border-zinc-200">
                    <h3 class="text-lg font-bold">Edit Kategori</h3>
                    <button type="button" @click="editing = null" class="px-2.5 py-1 rounded-lg border-2 border-zinc-950 bg-zinc-100 font-bold text-xs">Tutup</button>
                </div>
                <template x-if="editing">
                    <form method="POST" :action="editing.url" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-sm font-bold mb-1">Kode Singkat</label>
                            <input type="text" name="code" x-model="editing.code" required maxlength="10" class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold uppercase">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">Nama Kategori</label>
                            <input type="text" name="name" x-model="editing.name" required class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-semibold">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">Keterangan</label>
                            <textarea name="description" x-model="editing.description" rows="2" class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-medium"></textarea>
                        </div>
                        <div class="flex gap-2 pt-1">
                            <button type="submit" class="flex-1 bg-[#FACC15] hover:bg-[#fde047] font-bold py-2.5 rounded-xl neo-btn text-sm">
                                Simpan Perubahan
                            </button>
                            <button type="button" @click="editing = null" class="bg-white font-bold px-4 py-2.5 rounded-xl neo-btn text-sm">
                                Batal
                            </button>
                        </div>
                    </form>
                </template>
            </div>
        </div>
    </div>
@endsection
