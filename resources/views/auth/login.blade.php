<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Inventaris RT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rt.jpg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-rt.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Space Grotesk"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .neo-box { border: 3px solid #09090b; box-shadow: 6px 6px 0px 0px #09090b; }
        .neo-btn { border: 2.5px solid #09090b; box-shadow: 4px 4px 0px 0px #09090b; transition: all 0.1s ease; }
        .neo-btn:active { transform: translate(3px, 3px); box-shadow: 0 0 0 0 #09090b; }
        .neo-input { border: 2.5px solid #09090b; }
        .neo-input:focus { outline: none; box-shadow: 3px 3px 0px 0px #09090b; }
    </style>
</head>
<body class="min-h-screen bg-[#FEFCE8] text-zinc-950 font-sans flex items-center justify-center p-4">

    <div class="w-full max-w-4xl grid md:grid-cols-2 gap-6 items-stretch">
        <div class="bg-[#FACC15] neo-box rounded-2xl p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-2.5 bg-white border-2 border-zinc-950 px-3 py-1.5 rounded-xl font-bold text-xs mb-5">
                    <img src="{{ asset('images/logo-rt.jpg') }}" alt="Logo Inventaris RT" class="w-6 h-6 rounded-md border border-zinc-950 object-cover">
                    <span>BAGIAN RUMAH TANGGA (RT)</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-bold leading-tight mb-3">
                    Inventaris RT
                </h1>
                <p class="text-base font-semibold text-zinc-900 mb-6">
                    Cukup foto barang, AI langsung bantu isi datanya. Tidak perlu lagi pindah-pindah dari kamera, Google Drive, lalu ketik ulang di spreadsheet.
                </p>
            </div>

            <div class="space-y-3">
                <div class="bg-white border-2 border-zinc-950 rounded-xl p-3 font-bold text-sm flex items-center gap-3">
                    <svg class="w-6 h-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>1x Foto Barang, AI Langsung Kenali Nama & Kondisi</span>
                </div>
                <div class="bg-[#34D399] border-2 border-zinc-950 rounded-xl p-3 font-bold text-sm flex items-center gap-3">
                    <svg class="w-6 h-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span>Cetak Stiker QR Code & Unduh Laporan Excel</span>
                </div>
            </div>
        </div>

        <div class="bg-white neo-box rounded-2xl p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <h2 class="text-2xl font-bold mb-1">Masuk Aplikasi</h2>
                <p class="text-sm font-medium text-zinc-600 mb-5">Gunakan tombol masuk cepat di bawah untuk demo langsung.</p>

                @if($errors->any())
                    <div class="mb-4 bg-[#FB7185] border-2 border-zinc-950 rounded-xl p-3 text-sm font-bold">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="space-y-3 mb-6">
                    <form method="POST" action="{{ route('login.demo') }}">
                        @csrf
                        <input type="hidden" name="role" value="petugas_rt">
                        <button type="submit"
                                class="w-full bg-[#34D399] hover:bg-[#6ee7b7] text-zinc-950 font-bold py-3 px-4 rounded-xl neo-btn flex items-center justify-between">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                <span>Masuk Cepat: Demo Petugas RT</span>
                            </span>
                            <span>→</span>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('login.demo') }}">
                        @csrf
                        <input type="hidden" name="role" value="admin_rt">
                        <button type="submit"
                                class="w-full bg-[#38BDF8] hover:bg-[#7dd3fc] text-zinc-950 font-bold py-3 px-4 rounded-xl neo-btn flex items-center justify-between">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                <span>Masuk Cepat: Demo Admin RT</span>
                            </span>
                            <span>→</span>
                        </button>
                    </form>
                </div>

                <div class="relative flex py-2 items-center mb-4">
                    <div class="flex-grow border-t-2 border-zinc-300"></div>
                    <span class="flex-shrink mx-3 text-xs font-bold text-zinc-500 uppercase">atau masuk manual</span>
                    <div class="flex-grow border-t-2 border-zinc-300"></div>
                </div>

                <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               placeholder="petugas.rt@inventaris.local"
                               class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-medium">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Kata Sandi</label>
                        <input type="password" name="password" required placeholder="••••••••"
                               class="w-full px-3.5 py-2.5 rounded-xl neo-input text-sm font-medium">
                    </div>
                    <button type="submit"
                            class="w-full bg-zinc-950 hover:bg-zinc-800 text-white font-bold py-3 rounded-xl neo-btn">
                        Masuk
                    </button>
                </form>
            </div>

            <div class="mt-5 pt-3 border-t-2 border-zinc-200 text-xs text-zinc-600 font-medium">
                Akun Demo: <span class="font-bold text-zinc-950">petugas.rt@inventaris.local</span> / <span class="font-bold text-zinc-950">password</span>
            </div>
        </div>
    </div>

</body>
</html>
