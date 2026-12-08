@extends('layouts.app')

@section('title', 'Pengaturan Profil')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Pengaturan Profil</h1>
            <p class="text-sm font-medium text-zinc-700">Unggah foto profil, perbarui data akun, atau hapus akun Anda.</p>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
              x-data="{ preview: @js($user->avatarUrl()) }"
              class="bg-white neo-box rounded-2xl p-6 space-y-5">
            @csrf
            @method('PUT')

            <div class="flex flex-col sm:flex-row sm:items-center gap-5 pb-5 border-b-2 border-zinc-200">
                <div class="w-24 h-24 rounded-2xl border-[3px] border-zinc-950 shadow-[4px_4px_0px_0px_#09090b] overflow-hidden bg-[#34D399] flex items-center justify-center shrink-0">
                    <template x-if="preview">
                        <img :src="preview" alt="Foto Profil" class="w-full h-full object-cover">
                    </template>
                    <template x-if="!preview">
                        <span class="text-2xl font-bold">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                    </template>
                </div>

                <div class="flex-1">
                    <div class="font-bold text-base mb-1">Foto Profil</div>
                    <p class="text-xs font-medium text-zinc-600 mb-3">Format JPG, PNG, atau WEBP (maksimal 5 MB). Otomatis dikompres agar ringan.</p>
                    <label class="inline-flex items-center gap-2 bg-[#FACC15] hover:bg-[#fde047] font-bold px-4 py-2 rounded-xl neo-btn text-xs cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Pilih Foto Profil</span>
                        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="hidden"
                               @change="if ($event.target.files[0]) preview = URL.createObjectURL($event.target.files[0])">
                    </label>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-semibold">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4 pt-2 border-t-2 border-zinc-200">
                <div>
                    <label class="block text-sm font-bold mb-1">Kata Sandi Baru (Opsional)</label>
                    <input type="password" name="password" minlength="6" placeholder="Kosongkan jika tidak diganti"
                           class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-medium">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Ulangi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" minlength="6" placeholder="Ulangi kata sandi baru"
                           class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-medium">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="bg-[#34D399] hover:bg-[#6ee7b7] font-bold px-6 py-3 rounded-xl neo-btn text-sm">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>

        <div class="bg-[#FFF1F2] neo-box rounded-2xl p-6">
            <h2 class="text-lg font-bold text-rose-950 mb-1">Hapus Akun Saya</h2>
            <p class="text-xs font-semibold text-rose-900 mb-4">
                Menghapus akun bersifat permanen. Masukkan kata sandi Anda saat ini untuk konfirmasi.
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}"
                  onsubmit="return confirm('Yakin ingin menghapus akun Anda secara permanen?')"
                  class="flex flex-col sm:flex-row gap-3">
                @csrf
                @method('DELETE')
                <input type="password" name="current_password" required placeholder="Masukkan kata sandi saat ini..."
                       class="flex-1 px-3.5 py-2.5 rounded-xl neo-input text-sm font-medium">
                <button type="submit" class="bg-[#FB7185] hover:bg-rose-400 font-bold px-5 py-2.5 rounded-xl neo-btn text-sm shrink-0">
                    Hapus Akun Permanen
                </button>
            </form>
        </div>
    </div>
@endsection
