@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Daftar Akun Pengguna</h1>
            <p class="text-sm font-medium text-zinc-700">Lihat profil, kelola data akun, ubah peran, atau reset kata sandi jika petugas lupa.</p>
        </div>
        <a href="{{ route('users.index') }}" class="bg-[#FACC15] hover:bg-[#fde047] font-bold px-4 py-2.5 rounded-xl neo-btn text-sm">
            + Buat Akun / Atur Saklar Akses
        </a>
    </div>

    <div x-data="{ editingUser: null, viewingUser: null }">
        <form method="GET" action="{{ route('users.directory') }}" class="bg-white neo-box rounded-2xl p-4 mb-6 flex flex-wrap gap-3">
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Cari nama atau email akun..."
                   class="flex-1 min-w-[220px] px-3.5 py-2.5 rounded-xl neo-input text-sm font-medium">
            <button type="submit" class="bg-[#38BDF8] hover:bg-[#7dd3fc] font-bold px-5 py-2.5 rounded-xl neo-btn text-sm">
                Cari
            </button>
            @if(request('q'))
                <a href="{{ route('users.directory') }}" class="bg-zinc-200 font-bold px-4 py-2.5 rounded-xl border-2 border-zinc-950 text-sm">
                    Reset
                </a>
            @endif
        </form>

        <div class="bg-white neo-box rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#A78BFA] border-b-[3px] border-zinc-950 text-xs uppercase font-bold">
                            <th class="p-3.5">Profil & Nama</th>
                            <th class="p-3.5">Email</th>
                            <th class="p-3.5">Peran</th>
                            <th class="p-3.5">Status</th>
                            <th class="p-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-zinc-200">
                        @forelse($users as $u)
                            @php
                                $userPayload = [
                                    'id' => $u->id,
                                    'name' => $u->name,
                                    'email' => $u->email,
                                    'role' => $u->role,
                                    'role_label' => $u->isAdmin() ? 'Admin RT' : 'Petugas RT',
                                    'is_active' => (bool) $u->is_active,
                                    'avatar' => $u->avatarUrl(),
                                    'initials' => strtoupper(substr($u->name, 0, 2)),
                                    'joined' => $u->created_at?->format('d M Y'),
                                    'url' => route('users.update', $u),
                                ];
                            @endphp
                            <tr class="hover:bg-amber-50">
                                <td class="p-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl border-2 border-zinc-950 bg-[#34D399] flex items-center justify-center text-xs font-bold shrink-0 overflow-hidden">
                                            @if($u->avatarUrl())
                                                <img src="{{ $u->avatarUrl() }}" alt="{{ $u->name }}" class="w-full h-full object-cover">
                                            @else
                                                {{ strtoupper(substr($u->name, 0, 2)) }}
                                            @endif
                                        </div>
                                        <div class="font-bold">
                                            {{ $u->name }}
                                            @if($u->id === auth()->id())
                                                <span class="ml-1 text-[10px] bg-[#FACC15] border border-zinc-950 px-1.5 py-0.5 rounded">Anda</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="p-3.5 font-medium text-zinc-700">{{ $u->email }}</td>
                                <td class="p-3.5">
                                    <span class="px-2.5 py-1 rounded-lg border-2 border-zinc-950 text-xs font-bold {{ $u->isAdmin() ? 'bg-[#A78BFA]' : 'bg-[#38BDF8]' }}">
                                        {{ $u->isAdmin() ? 'Admin RT' : 'Petugas RT' }}
                                    </span>
                                </td>
                                <td class="p-3.5">
                                    <span class="px-2.5 py-1 rounded-lg border-2 border-zinc-950 text-xs font-bold {{ $u->is_active ? 'bg-[#34D399]' : 'bg-zinc-200' }}">
                                        {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="p-3.5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button"
                                                @click="viewingUser = {{ Js::from($userPayload) }}"
                                                class="bg-[#FACC15] hover:bg-[#fde047] px-3 py-1.5 rounded-lg border-2 border-zinc-950 font-bold text-xs">
                                            Lihat Profil
                                        </button>
                                        <button type="button"
                                                @click="editingUser = {{ Js::from($userPayload) }}"
                                                class="bg-[#38BDF8] hover:bg-[#7dd3fc] px-3 py-1.5 rounded-lg border-2 border-zinc-950 font-bold text-xs">
                                            Edit / Reset Sandi
                                        </button>
                                        @if($u->id !== auth()->id())
                                            <form method="POST" action="{{ route('users.destroy', $u) }}"
                                                  onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-rose-300 hover:bg-rose-400 px-3 py-1.5 rounded-lg border-2 border-zinc-950 font-bold text-xs">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center font-bold text-zinc-500">Tidak ada akun ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-5">
            {{ $users->links() }}
        </div>

        <div x-show="viewingUser" x-cloak
             class="fixed inset-0 z-50 bg-zinc-950/50 flex items-center justify-center p-4">
            <div @click.away="viewingUser = null" class="bg-white neo-box rounded-2xl p-6 w-full max-w-md">
                <div class="flex items-center justify-between mb-4 pb-2 border-b-2 border-zinc-200">
                    <h3 class="text-lg font-bold">Detail Profil Pengguna</h3>
                    <button type="button" @click="viewingUser = null" class="px-2.5 py-1 rounded-lg border-2 border-zinc-950 bg-zinc-100 font-bold text-xs">Tutup</button>
                </div>
                <template x-if="viewingUser">
                    <div class="space-y-4">
                        <div class="flex items-center gap-4">
                            <div class="w-20 h-20 rounded-2xl border-[3px] border-zinc-950 shadow-[3px_3px_0px_0px_#09090b] bg-[#34D399] flex items-center justify-center overflow-hidden shrink-0">
                                <template x-if="viewingUser.avatar">
                                    <img :src="viewingUser.avatar" :alt="viewingUser.name" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!viewingUser.avatar">
                                    <span class="text-xl font-bold" x-text="viewingUser.initials"></span>
                                </template>
                            </div>
                            <div class="min-w-0">
                                <div class="font-bold text-xl leading-tight" x-text="viewingUser.name"></div>
                                <div class="text-xs font-medium text-zinc-600 mt-0.5 truncate" x-text="viewingUser.email"></div>
                                <div class="flex flex-wrap gap-1.5 mt-2">
                                    <span class="px-2 py-0.5 rounded border-2 border-zinc-950 text-xs font-bold bg-[#38BDF8]" x-text="viewingUser.role_label"></span>
                                    <span class="px-2 py-0.5 rounded border-2 border-zinc-950 text-xs font-bold"
                                          :class="viewingUser.is_active ? 'bg-[#34D399]' : 'bg-zinc-200'"
                                          x-text="viewingUser.is_active ? 'Aktif' : 'Nonaktif'"></span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-[#FEFCE8] border-2 border-zinc-950 rounded-xl p-3.5 text-xs space-y-1">
                            <div><span class="font-bold">Terdaftar sejak:</span> <span x-text="viewingUser.joined || '-'"></span></div>
                        </div>

                        <div class="flex gap-2">
                            <button type="button" @click="editingUser = viewingUser; viewingUser = null"
                                    class="flex-1 bg-[#38BDF8] hover:bg-[#7dd3fc] font-bold py-2.5 rounded-xl neo-btn text-sm">
                                Edit / Reset Sandi
                            </button>
                            <button type="button" @click="viewingUser = null"
                                    class="bg-white font-bold px-4 py-2.5 rounded-xl neo-btn text-sm">
                                Tutup
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div x-show="editingUser" x-cloak
             class="fixed inset-0 z-50 bg-zinc-950/50 flex items-center justify-center p-4">
            <div @click.away="editingUser = null" class="bg-white neo-box rounded-2xl p-6 w-full max-w-md">
                <div class="flex items-center justify-between mb-4 pb-2 border-b-2 border-zinc-200">
                    <h3 class="text-lg font-bold">Edit Akun & Reset Sandi</h3>
                    <button type="button" @click="editingUser = null" class="px-2.5 py-1 rounded-lg border-2 border-zinc-950 bg-zinc-100 font-bold text-xs">Tutup</button>
                </div>
                <template x-if="editingUser">
                    <form method="POST" :action="editingUser.url" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-sm font-bold mb-1">Nama Lengkap</label>
                            <input type="text" name="name" x-model="editingUser.name" required class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-semibold">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">Email</label>
                            <input type="email" name="email" x-model="editingUser.email" required class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-semibold">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">Peran (Role)</label>
                            <select name="role" x-model="editingUser.role" class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                                <option value="petugas_rt">Petugas RT</option>
                                <option value="admin_rt">Admin RT</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">Kata Sandi Baru (Opsional)</label>
                            <input type="password" name="password" minlength="6" placeholder="Kosongkan jika tidak ingin ganti sandi" class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-medium">
                        </div>
                        <div class="flex gap-2 pt-1">
                            <button type="submit" class="flex-1 bg-[#FACC15] hover:bg-[#fde047] font-bold py-2.5 rounded-xl neo-btn text-sm">
                                Simpan Perubahan
                            </button>
                            <button type="button" @click="editingUser = null" class="bg-white font-bold px-4 py-2.5 rounded-xl neo-btn text-sm">
                                Batal
                            </button>
                        </div>
                    </form>
                </template>
            </div>
        </div>
    </div>
@endsection
