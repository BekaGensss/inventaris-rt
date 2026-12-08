<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris RT - Bagian Rumah Tangga</title>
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
        .neo-box {
            border: 3px solid #09090b;
            box-shadow: 6px 6px 0px 0px #09090b;
        }
        .neo-box-sm {
            border: 2.5px solid #09090b;
            box-shadow: 3px 3px 0px 0px #09090b;
        }
        .neo-btn {
            border: 2.5px solid #09090b;
            box-shadow: 4px 4px 0px 0px #09090b;
            transition: transform 0.12s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.12s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .neo-btn:hover {
            transform: translate(-1px, -1px);
            box-shadow: 5px 5px 0px 0px #09090b;
        }
        .neo-btn:active {
            transform: translate(3px, 3px);
            box-shadow: 0px 0px 0px 0px #09090b;
        }
        .ai-grid-bg {
            background-color: #FEFCE8;
            background-image:
                linear-gradient(to right, rgba(9, 9, 11, 0.06) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(9, 9, 11, 0.06) 1px, transparent 1px);
            background-size: 36px 36px;
        }
    </style>
</head>
<body class="min-h-screen ai-grid-bg text-zinc-950 font-sans relative overflow-x-hidden flex flex-col">

    <!-- Animated AI Neural Network Background Canvas (Crisp & Visible) -->
    <canvas id="aiBgCanvas" class="fixed inset-0 w-full h-full pointer-events-none z-0 opacity-90"></canvas>

    <!-- Top Navigation Bar -->
    <header class="relative z-20 bg-white/95 backdrop-blur-sm border-b-[3px] border-zinc-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white neo-box-sm rounded-xl overflow-hidden shrink-0">
                    <img src="{{ asset('images/logo-rt.jpg') }}" alt="Logo Inventaris RT" class="w-full h-full object-cover">
                </div>
                <div>
                    <div class="font-bold text-base sm:text-lg leading-tight tracking-tight">INVENTARIS RT</div>
                    <div class="text-[11px] font-bold text-zinc-600 uppercase tracking-wider">Bagian Rumah Tangga</div>
                </div>
            </a>

            <div class="flex items-center gap-2.5 sm:gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="bg-[#FACC15] hover:bg-[#fde047] font-bold px-4 sm:px-5 py-2 rounded-xl neo-btn text-xs sm:text-sm">
                        Buka Beranda →
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="bg-[#FACC15] hover:bg-[#fde047] font-bold px-4 sm:px-5 py-2 rounded-xl neo-btn text-xs sm:text-sm">
                        Masuk Aplikasi →
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="relative z-10 flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-10 lg:py-12 flex flex-col justify-center">
        <div class="grid lg:grid-cols-12 gap-8 items-center">
            <!-- Left Hero Copy -->
            <div class="lg:col-span-7 space-y-5">
                <div class="inline-flex items-center gap-2 bg-[#34D399] border-2 border-zinc-950 shadow-[3px_3px_0px_0px_#09090b] px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider">
                    <span class="w-2.5 h-2.5 rounded-full bg-zinc-950 animate-pulse"></span>
                    <span>Sistem Inventaris Bagian Rumah Tangga</span>
                </div>

                <h1 class="text-4xl sm:text-5xl font-bold leading-[1.1] tracking-tight">
                    Catat Inventaris Rumah Tangga
                    <span class="inline-block bg-[#FACC15] border-[3px] border-zinc-950 px-3 py-0.5 rounded-xl shadow-[4px_4px_0px_0px_#09090b] mt-1">
                        Cukup 1x Foto.
                    </span>
                </h1>

                <p class="text-sm sm:text-base font-semibold text-zinc-800 max-w-2xl leading-relaxed bg-white/80 backdrop-blur-[2px] border-2 border-zinc-950 rounded-xl p-4">
                    Dirancang khusus untuk Bagian Rumah Tangga (RT) sebagai pengganti cara lama (foto, Google Drive, lalu ketik ulang di spreadsheet). Mendukung bantuan Smart Scan AI maupun mode fallback lokal dan pencatatan manual langsung, lengkap dengan stiker QR Code serta laporan Excel (.xlsx).
                </p>

                <!-- Primary CTA Buttons -->
                <div class="flex flex-wrap gap-3 pt-1">
                    @auth
                        <a href="{{ route('items.create') }}"
                           class="inline-flex items-center gap-2.5 bg-[#FACC15] hover:bg-[#fde047] font-bold px-6 py-3.5 rounded-xl neo-btn text-sm sm:text-base">
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Mulai Foto Barang</span>
                        </a>
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2 bg-white hover:bg-zinc-100 font-bold px-6 py-3.5 rounded-xl neo-btn text-sm sm:text-base">
                            <span>Buka Dashboard</span>
                        </a>
                    @else
                        <form method="POST" action="{{ route('login.demo') }}">
                            @csrf
                            <input type="hidden" name="role" value="petugas_rt">
                            <button type="submit"
                                    class="inline-flex items-center gap-2.5 bg-[#34D399] hover:bg-[#6ee7b7] font-bold px-5 py-3.5 rounded-xl neo-btn text-sm sm:text-base">
                                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                <span>Demo Petugas RT</span>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('login.demo') }}">
                            @csrf
                            <input type="hidden" name="role" value="admin_rt">
                            <button type="submit"
                                    class="inline-flex items-center gap-2.5 bg-[#38BDF8] hover:bg-[#7dd3fc] font-bold px-5 py-3.5 rounded-xl neo-btn text-sm sm:text-base">
                                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                <span>Demo Admin RT</span>
                            </button>
                        </form>

                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 bg-white hover:bg-zinc-100 font-bold px-5 py-3.5 rounded-xl neo-btn text-sm sm:text-base">
                            <span>Masuk Manual</span>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Right Workflow Card -->
            <div class="lg:col-span-5">
                <div class="bg-white neo-box rounded-2xl p-6 space-y-4">
                    <div class="flex items-center justify-between border-b-2 border-zinc-200 pb-3">
                        <span class="font-bold text-sm uppercase tracking-wider">Alur Kerja Terpadu</span>
                        <span class="bg-[#FACC15] border-2 border-zinc-950 px-2.5 py-0.5 rounded-lg text-xs font-bold">Tanpa Panduan Panjang</span>
                    </div>

                    <div class="bg-[#FFF1F2] border-2 border-zinc-950 rounded-xl p-4">
                        <div class="text-xs font-bold uppercase text-rose-900 mb-1">Cara Lama (Terpisah & Lambat)</div>
                        <div class="text-sm font-bold text-zinc-900">
                            Foto Barang → Upload Google Drive → Ketik Manual di Spreadsheet
                        </div>
                    </div>

                    <div class="bg-[#ECFDF5] border-2 border-zinc-950 rounded-xl p-4 space-y-3">
                        <div class="text-xs font-bold uppercase text-emerald-900">Cara Baru (Satu Aplikasi)</div>
                        <div class="flex items-start gap-3 text-sm font-bold leading-snug">
                            <span class="w-7 h-7 rounded-lg bg-[#FACC15] border-2 border-zinc-950 flex items-center justify-center shrink-0">1</span>
                            <span>Ambil atau pilih foto barang langsung dari HP maupun komputer</span>
                        </div>
                        <div class="flex items-start gap-3 text-sm font-bold leading-snug">
                            <span class="w-7 h-7 rounded-lg bg-[#38BDF8] border-2 border-zinc-950 flex items-center justify-center shrink-0">2</span>
                            <span>Smart Scan AI membantu isi draf form, atau pakai mode fallback & input manual jika tanpa AI</span>
                        </div>
                        <div class="flex items-start gap-3 text-sm font-bold leading-snug">
                            <span class="w-7 h-7 rounded-lg bg-[#34D399] border-2 border-zinc-950 flex items-center justify-center shrink-0">3</span>
                            <span>Tersimpan rapi di MySQL, siap cetak stiker QR Code & unduh Excel (.xlsx)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 Balanced Feature Cards -->
        <section class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-5 items-stretch">
            <div class="bg-white neo-box rounded-2xl p-5 flex flex-col">
                <div class="w-11 h-11 bg-[#FACC15] neo-box-sm rounded-xl flex items-center justify-center mb-4 shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h2 class="font-bold text-lg mb-1.5">AI Opsional + Fallback</h2>
                <p class="text-xs font-medium text-zinc-700 leading-relaxed">
                    Mendukung deteksi otomatis berbagai API Key AI, namun tetap berjalan lancar dengan mode fallback lokal dan input manual.
                </p>
            </div>

            <div class="bg-white neo-box rounded-2xl p-5 flex flex-col">
                <div class="w-11 h-11 bg-[#38BDF8] neo-box-sm rounded-xl flex items-center justify-center mb-4 shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                </div>
                <h2 class="font-bold text-lg mb-1.5">Stiker QR & Riwayat</h2>
                <p class="text-xs font-medium text-zinc-700 leading-relaxed">
                    Setiap barang mendapat kode unik dan QR Code siap cetak untuk ditempel, lengkap dengan riwayat kondisi dan pindah ruangan.
                </p>
            </div>

            <div class="bg-white neo-box rounded-2xl p-5 flex flex-col">
                <div class="w-11 h-11 bg-[#34D399] neo-box-sm rounded-xl flex items-center justify-center mb-4 shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h2 class="font-bold text-lg mb-1.5">Export Excel (.xlsx)</h2>
                <p class="text-xs font-medium text-zinc-700 leading-relaxed">
                    Unduh laporan inventaris format Excel asli (.xlsx) rapi dengan sekali klik tanpa error, siap cetak resmi.
                </p>
            </div>

            <div class="bg-white neo-box rounded-2xl p-5 flex flex-col">
                <div class="w-11 h-11 bg-[#A78BFA] neo-box-sm rounded-xl flex items-center justify-center mb-4 shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h2 class="font-bold text-lg mb-1.5">Aman & Responsif HP</h2>
                <p class="text-xs font-medium text-zinc-700 leading-relaxed">
                    Kontrol akses saklar ON/OFF, enkripsi AES-256, kompresi foto otomatis, serta navigasi jempol yang nyaman di semua HP.
                </p>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t-[3px] border-zinc-950 bg-white py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs font-bold text-zinc-700">
            <div>Sistem Inventaris Bagian Rumah Tangga</div>
            <div>Laravel + PHP 8.3 + MySQL • Smart Scan & Fallback Mode</div>
        </div>
    </footer>

    <!-- Interactive AI Neural Network Background Script (High-Visibility + Mouse Interactive) -->
    <script>
        (function () {
            const canvas = document.getElementById('aiBgCanvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let w, h, nodes = [];
            const mouse = { x: -9999, y: -9999 };
            const nodeCount = window.innerWidth < 768 ? 32 : 68;
            const colors = ['#38BDF8', '#34D399', '#FACC15', '#A78BFA'];

            function resize() {
                w = canvas.width = window.innerWidth;
                h = canvas.height = window.innerHeight;
            }

            function init() {
                resize();
                nodes = Array.from({ length: nodeCount }, (_, i) => ({
                    x: Math.random() * w,
                    y: Math.random() * h,
                    vx: (Math.random() - 0.5) * 0.65,
                    vy: (Math.random() - 0.5) * 0.65,
                    r: 4 + Math.random() * 3.5,
                    color: colors[i % colors.length]
                }));
            }

            function draw() {
                ctx.clearRect(0, 0, w, h);

                for (let i = 0; i < nodes.length; i++) {
                    const a = nodes[i];
                    a.x += a.vx;
                    a.y += a.vy;
                    if (a.x < 0 || a.x > w) a.vx *= -1;
                    if (a.y < 0 || a.y > h) a.vy *= -1;

                    // Connect nearby nodes
                    for (let j = i + 1; j < nodes.length; j++) {
                        const b = nodes[j];
                        const dist = Math.hypot(a.x - b.x, a.y - b.y);
                        if (dist < 195) {
                            ctx.beginPath();
                            ctx.moveTo(a.x, a.y);
                            ctx.lineTo(b.x, b.y);
                            ctx.strokeStyle = 'rgba(9, 9, 11, ' + (0.28 * (1 - dist / 195)).toFixed(3) + ')';
                            ctx.lineWidth = 1.8;
                            ctx.stroke();
                        }
                    }

                    // Connect to mouse pointer
                    const mDist = Math.hypot(a.x - mouse.x, a.y - mouse.y);
                    if (mDist < 220) {
                        ctx.beginPath();
                        ctx.moveTo(a.x, a.y);
                        ctx.lineTo(mouse.x, mouse.y);
                        ctx.strokeStyle = 'rgba(56, 189, 248, ' + (0.55 * (1 - mDist / 220)).toFixed(3) + ')';
                        ctx.lineWidth = 2.2;
                        ctx.stroke();
                    }

                    ctx.beginPath();
                    ctx.arc(a.x, a.y, a.r, 0, Math.PI * 2);
                    ctx.fillStyle = a.color;
                    ctx.fill();
                    ctx.lineWidth = 2;
                    ctx.strokeStyle = '#09090b';
                    ctx.stroke();
                }

                requestAnimationFrame(draw);
            }

            window.addEventListener('resize', resize, { passive: true });
            window.addEventListener('mousemove', (e) => {
                mouse.x = e.clientX;
                mouse.y = e.clientY;
            }, { passive: true });
            window.addEventListener('mouseleave', () => {
                mouse.x = -9999;
                mouse.y = -9999;
            }, { passive: true });

            init();
            draw();
        })();
    </script>
</body>
</html>
