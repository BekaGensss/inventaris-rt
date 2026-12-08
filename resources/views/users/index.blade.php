@extends('layouts.app')

@section('title', 'Akun & Hak Akses')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Manajemen Akun & Hak Akses</h1>
            <p class="text-sm font-medium text-zinc-700">Buat akun baru, ubah peran, dan atur hak akses setiap pengguna dengan saklar geser ON / OFF.</p>
        </div>
        <a href="{{ route('users.directory') }}" class="bg-white hover:bg-zinc-100 font-bold px-4 py-2.5 rounded-xl neo-btn text-sm">
            Lihat Daftar Akun →
        </a>
    </div>

    <div x-data="userAccessManager()">
        <div x-show="toast" x-cloak x-transition
             class="mb-4 bg-[#34D399] neo-box-sm rounded-xl px-4 py-3 text-sm font-bold flex items-center justify-between">
            <span x-text="toast"></span>
        </div>

        <div class="grid lg:grid-cols-3 gap-6 items-start">
            <div class="bg-white neo-box rounded-2xl p-6 h-fit">
                <h2 class="text-lg font-bold mb-4">Buat Akun Baru</h2>
                <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               placeholder="Contoh: Siti Aminah"
                               class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               placeholder="siti.rt@inventaris.local"
                               class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Kata Sandi (Min. 6 karakter)</label>
                        <input type="password" name="password" required minlength="6"
                               placeholder="••••••••"
                               class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Peran (Role)</label>
                        <select name="role" required class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-bold">
                            <option value="petugas_rt">Petugas RT</option>
                            <option value="admin_rt">Admin RT</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-[#FACC15] hover:bg-[#fde047] font-bold py-3 rounded-xl neo-btn text-sm">
                        + Buat Akun
                    </button>
                </form>
            </div>

            <div class="lg:col-span-2 space-y-4">
                @foreach($users as $user)
                    @php
                        $perms = $user->permissions ?? \App\Models\User::defaultPermissionsForRole($user->role);
                    @endphp
                    <div class="bg-white neo-box rounded-2xl p-5"
                         x-data="{
                            role: @js($user->role),
                            isActive: @js((bool) $user->is_active),
                            perms: @js([
                                'can_export' => (bool) ($perms['can_export'] ?? true),
                                'can_delete' => (bool) ($perms['can_delete'] ?? false),
                                'can_manage_masters' => (bool) ($perms['can_manage_masters'] ?? false),
                                'can_manage_users' => (bool) ($perms['can_manage_users'] ?? false),
                            ]),
                            async toggle(field, val) {
                                const prevRole = this.role;
                                const prevActive = this.isActive;
                                const prevPerms = { ...this.perms };

                                if (field === 'is_active') {
                                    this.isActive = val;
                                } else if (field !== 'role') {
                                    this.perms[field] = val;
                                }

                                const res = await sendToggle('{{ route('users.toggle', $user) }}', field, val);
                                if (res && res.ok) {
                                    this.role = res.role;
                                    this.isActive = res.is_active;
                                    this.perms = res.permissions;
                                } else {
                                    this.role = prevRole;
                                    this.isActive = prevActive;
                                    this.perms = prevPerms;
                                }
                            }
                         }">
                        <div class="flex flex-wrap items-start justify-between gap-3 pb-4 mb-4 border-b-2 border-zinc-200">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-xl border-2 border-zinc-950 flex items-center justify-center font-bold text-sm shrink-0 overflow-hidden"
                                     :class="isActive ? 'bg-[#34D399]' : 'bg-zinc-200'">
                                    @if($user->avatarUrl())
                                        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                                    @else
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    @endif
                                </div>
                                <div>
                                    <div class="font-bold text-base flex items-center gap-2">
                                        <span>{{ $user->name }}</span>
                                        @if($user->id === auth()->id())
                                            <span class="text-[11px] bg-[#FACC15] border border-zinc-950 px-2 py-0.5 rounded font-bold">Anda</span>
                                        @endif
                                    </div>
                                    <div class="text-xs font-medium text-zinc-600">{{ $user->email }}</div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <select x-model="role" @change="toggle('role', role)"
                                        class="px-3 py-1.5 rounded-xl border-2 border-zinc-950 text-xs font-bold bg-[#FEFCE8]">
                                    <option value="petugas_rt">Petugas RT</option>
                                    <option value="admin_rt">Admin RT</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            <div class="flex items-center justify-between gap-2 bg-[#FEFCE8] border-2 border-zinc-950 rounded-xl px-3 py-2.5">
                                <span class="text-xs font-bold">Status Akun</span>
                                <button type="button" @click="toggle('is_active', !isActive)"
                                        class="relative inline-flex items-center w-14 h-7 rounded-full border-2 border-zinc-950 transition-colors duration-200 shrink-0"
                                        :class="isActive ? 'bg-[#34D399]' : 'bg-zinc-300'">
                                    <span class="text-[9px] font-bold absolute left-1.5 transition-opacity" :class="isActive ? 'opacity-100' : 'opacity-0'">ON</span>
                                    <span class="text-[9px] font-bold absolute right-1.5 transition-opacity" :class="isActive ? 'opacity-0' : 'opacity-100'">OFF</span>
                                    <span class="w-5 h-5 rounded-full bg-white border-2 border-zinc-950 transform transition-transform duration-200"
                                          :class="isActive ? 'translate-x-7' : 'translate-x-0.5'"></span>
                                </button>
                            </div>

                            <div class="flex items-center justify-between gap-2 bg-[#FEFCE8] border-2 border-zinc-950 rounded-xl px-3 py-2.5">
                                <span class="text-xs font-bold">Export Excel</span>
                                <button type="button" @click="toggle('can_export', !perms.can_export)"
                                        class="relative inline-flex items-center w-14 h-7 rounded-full border-2 border-zinc-950 transition-colors duration-200 shrink-0"
                                        :class="perms.can_export ? 'bg-[#34D399]' : 'bg-zinc-300'">
                                    <span class="text-[9px] font-bold absolute left-1.5 transition-opacity" :class="perms.can_export ? 'opacity-100' : 'opacity-0'">ON</span>
                                    <span class="text-[9px] font-bold absolute right-1.5 transition-opacity" :class="perms.can_export ? 'opacity-0' : 'opacity-100'">OFF</span>
                                    <span class="w-5 h-5 rounded-full bg-white border-2 border-zinc-950 transform transition-transform duration-200"
                                          :class="perms.can_export ? 'translate-x-7' : 'translate-x-0.5'"></span>
                                </button>
                            </div>

                            <div class="flex items-center justify-between gap-2 bg-[#FEFCE8] border-2 border-zinc-950 rounded-xl px-3 py-2.5">
                                <span class="text-xs font-bold">Hapus Barang</span>
                                <button type="button" @click="toggle('can_delete', !perms.can_delete)"
                                        class="relative inline-flex items-center w-14 h-7 rounded-full border-2 border-zinc-950 transition-colors duration-200 shrink-0"
                                        :class="perms.can_delete ? 'bg-[#34D399]' : 'bg-zinc-300'">
                                    <span class="text-[9px] font-bold absolute left-1.5 transition-opacity" :class="perms.can_delete ? 'opacity-100' : 'opacity-0'">ON</span>
                                    <span class="text-[9px] font-bold absolute right-1.5 transition-opacity" :class="perms.can_delete ? 'opacity-0' : 'opacity-100'">OFF</span>
                                    <span class="w-5 h-5 rounded-full bg-white border-2 border-zinc-950 transform transition-transform duration-200"
                                          :class="perms.can_delete ? 'translate-x-7' : 'translate-x-0.5'"></span>
                                </button>
                            </div>

                            <div class="flex items-center justify-between gap-2 bg-[#FEFCE8] border-2 border-zinc-950 rounded-xl px-3 py-2.5">
                                <span class="text-xs font-bold">Master Data</span>
                                <button type="button" @click="toggle('can_manage_masters', !perms.can_manage_masters)"
                                        class="relative inline-flex items-center w-14 h-7 rounded-full border-2 border-zinc-950 transition-colors duration-200 shrink-0"
                                        :class="perms.can_manage_masters ? 'bg-[#34D399]' : 'bg-zinc-300'">
                                    <span class="text-[9px] font-bold absolute left-1.5 transition-opacity" :class="perms.can_manage_masters ? 'opacity-100' : 'opacity-0'">ON</span>
                                    <span class="text-[9px] font-bold absolute right-1.5 transition-opacity" :class="perms.can_manage_masters ? 'opacity-0' : 'opacity-100'">OFF</span>
                                    <span class="w-5 h-5 rounded-full bg-white border-2 border-zinc-950 transform transition-transform duration-200"
                                          :class="perms.can_manage_masters ? 'translate-x-7' : 'translate-x-0.5'"></span>
                                </button>
                            </div>

                            <div class="flex items-center justify-between gap-2 bg-[#FEFCE8] border-2 border-zinc-950 rounded-xl px-3 py-2.5">
                                <span class="text-xs font-bold">Kelola Akun</span>
                                <button type="button" @click="toggle('can_manage_users', !perms.can_manage_users)"
                                        class="relative inline-flex items-center w-14 h-7 rounded-full border-2 border-zinc-950 transition-colors duration-200 shrink-0"
                                        :class="perms.can_manage_users ? 'bg-[#34D399]' : 'bg-zinc-300'">
                                    <span class="text-[9px] font-bold absolute left-1.5 transition-opacity" :class="perms.can_manage_users ? 'opacity-100' : 'opacity-0'">ON</span>
                                    <span class="text-[9px] font-bold absolute right-1.5 transition-opacity" :class="perms.can_manage_users ? 'opacity-0' : 'opacity-100'">OFF</span>
                                    <span class="w-5 h-5 rounded-full bg-white border-2 border-zinc-950 transform transition-transform duration-200"
                                          :class="perms.can_manage_users ? 'translate-x-7' : 'translate-x-0.5'"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="pt-2">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function userAccessManager() {
        return {
            toast: '',
            async sendToggle(url, field, value) {
                try {
                    const res = await fetch(url, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ field, value })
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        alert(data.message || 'Gagal memperbarui hak akses.');
                        return null;
                    }
                    this.toast = 'Hak akses berhasil diperbarui.';
                    setTimeout(() => this.toast = '', 2500);
                    return data;
                } catch (e) {
                    alert('Terjadi kesalahan koneksi.');
                    return null;
                }
            }
        }
    }
</script>
@endpush
