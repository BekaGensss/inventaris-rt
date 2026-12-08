@extends('layouts.app')

@section('title', 'API KEY AI')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold">Pengaturan API Key AI</h1>
            <p class="text-sm font-medium text-zinc-700">Tempel API Key dari provider AI mana saja — sistem otomatis mendeteksi jenis providernya tanpa perlu edit file .env.</p>
        </div>

        <div class="bg-white neo-box rounded-2xl p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                <div class="font-bold text-base">Status Smart Scan AI Saat Ini</div>
                @if($activeSetting)
                    <span class="px-3 py-1 rounded-xl border-2 border-zinc-950 bg-[#34D399] text-xs font-bold">
                        Aktif: {{ $activeSetting->provider_label }}
                    </span>
                @elseif($envFallback)
                    <span class="px-3 py-1 rounded-xl border-2 border-zinc-950 bg-[#38BDF8] text-xs font-bold">
                        Aktif via .env
                    </span>
                @else
                    <span class="px-3 py-1 rounded-xl border-2 border-zinc-950 bg-[#FACC15] text-xs font-bold">
                        Mode Simulasi Lokal
                    </span>
                @endif
            </div>

            @if($activeSetting)
                <div class="bg-[#FEFCE8] border-2 border-zinc-950 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1 text-xs sm:text-sm">
                        <div><span class="font-bold">Provider Terdeteksi:</span> {{ $activeSetting->provider_label }}</div>
                        <div><span class="font-bold">Model Vision:</span> {{ $activeSetting->model }}</div>
                        <div><span class="font-bold">API Key Tersimpan (Terenkripsi AES-256):</span> <code class="bg-white px-2 py-0.5 rounded border border-zinc-950 font-bold">{{ $activeSetting->masked_key }}</code></div>
                        @if($activeSetting->updater)
                            <div class="text-xs text-zinc-600">Diperbarui oleh {{ $activeSetting->updater->name }} • {{ $activeSetting->updated_at->diffForHumans() }}</div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('ai.settings.destroy') }}"
                          onsubmit="return confirm('Nonaktifkan API Key AI dan kembali ke Mode Lokal?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-[#FB7185] hover:bg-rose-400 font-bold px-4 py-2.5 rounded-xl neo-btn text-xs shrink-0">
                            Nonaktifkan Key
                        </button>
                    </form>
                </div>
            @else
                <p class="text-xs sm:text-sm font-medium text-zinc-600">
                    Belum ada API Key yang dipasang di aplikasi. Fitur Foto Barang tetap berjalan lancar menggunakan Mode Simulasi Lokal.
                </p>
            @endif
        </div>

        <form method="POST" action="{{ route('ai.settings.store') }}"
              x-data="apiKeyDetector()"
              class="bg-white neo-box rounded-2xl p-6 space-y-4">
            @csrf

            <div>
                <h2 class="text-lg font-bold mb-1">Pasang / Ganti API Key Baru</h2>
                <p class="text-xs font-medium text-zinc-600">Mendukung deteksi otomatis: Google Gemini, OpenRouter, Anthropic Claude, OpenAI, Groq, dan DeepSeek.</p>
            </div>

            <div>
                <label class="block text-sm font-bold mb-1.5">Tempel API Key AI Anda</label>
                <input type="password" name="api_key" x-model="keyInput" @input="detect()" required
                       autocomplete="off" spellcheck="false"
                       placeholder="Contoh: AIza..., sk-or-v1-..., sk-ant-..., sk-proj-..., gsk_..., atau sk-..."
                       class="w-full px-4 py-3 rounded-xl neo-input text-sm font-bold">
            </div>

            <div x-show="detectedLabel" x-cloak x-transition
                 class="p-3.5 rounded-xl border-2 border-zinc-950 bg-[#38BDF8] flex items-center justify-between gap-3">
                <div class="text-xs sm:text-sm font-bold">
                    Terdeteksi Otomatis: <span x-text="detectedLabel"></span>
                </div>
                <span class="bg-white border-2 border-zinc-950 px-2.5 py-0.5 rounded-lg text-xs font-bold" x-text="detectedModel"></span>
            </div>

            <div class="bg-[#FEFCE8] border-2 border-zinc-950 rounded-xl p-3.5 text-xs font-medium text-zinc-700">
                Keamanan: API Key langsung dienkripsi menggunakan AES-256 sebelum disimpan ke MySQL, tidak pernah dikirim balik ke browser, dan hanya bisa diakses oleh Admin RT.
            </div>

            <button type="submit" class="w-full sm:w-auto bg-[#FACC15] hover:bg-[#fde047] font-bold px-6 py-3 rounded-xl neo-btn text-sm">
                Simpan & Deteksi Otomatis
            </button>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function apiKeyDetector() {
        return {
            keyInput: '',
            detectedLabel: '',
            detectedModel: '',
            detect() {
                const k = (this.keyInput || '').trim();
                if (k.length < 4) {
                    this.detectedLabel = '';
                    this.detectedModel = '';
                    return;
                }
                if (k.startsWith('AIza') || k.startsWith('AQ.')) {
                    this.detectedLabel = 'Google Gemini';
                    this.detectedModel = 'gemini-flash-lite-latest';
                } else if (k.startsWith('sk-or-')) {
                    this.detectedLabel = 'OpenRouter (Multi-Model)';
                    this.detectedModel = 'google/gemini-2.0-flash-001';
                } else if (k.startsWith('sk-ant-')) {
                    this.detectedLabel = 'Anthropic Claude';
                    this.detectedModel = 'claude-3-5-sonnet-latest';
                } else if (k.startsWith('sk-proj-')) {
                    this.detectedLabel = 'OpenAI (GPT Vision)';
                    this.detectedModel = 'gpt-4o-mini';
                } else if (k.startsWith('gsk_')) {
                    this.detectedLabel = 'Groq Vision';
                    this.detectedModel = 'llama-4-scout';
                } else if (k.startsWith('sk-')) {
                    this.detectedLabel = 'OpenAI / DeepSeek (Verifikasi Otomatis Saat Disimpan)';
                    this.detectedModel = 'auto-probe';
                } else {
                    this.detectedLabel = 'OpenRouter / Provider Kompatibel';
                    this.detectedModel = 'auto';
                }
            }
        }
    }
</script>
@endpush
