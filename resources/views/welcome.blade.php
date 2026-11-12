<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Report · Sistem Aspirasi & Pengaduan Warga Lingkungan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-full flex flex-col bg-slate-50 text-slate-800 antialiased selection:bg-emerald-500 selection:text-white">
    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand Logo -->
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 flex items-center justify-center text-white shadow-md shadow-emerald-500/20 group-hover:scale-105 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold text-slate-900 tracking-tight">E-Report</span>
                        <p class="text-[11px] text-slate-500 font-medium">Layanan Aspirasi Warga</p>
                    </div>
                </a>

                <!-- Nav Buttons -->
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs sm:text-sm shadow-xs transition">
                            <span>Buka Dashboard</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-xs sm:text-sm font-bold text-slate-700 hover:text-emerald-700 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 px-4 sm:px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow-sm shadow-emerald-600/20 transition">
                            <span>Daftar Warga</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1">
        <!-- Hero Section -->
        <section class="relative overflow-hidden pt-12 pb-20 sm:pt-20 sm:pb-28 border-b border-slate-200/70 bg-gradient-to-b from-white to-slate-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs font-bold tracking-wide mb-6">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Portal Aspirasi & Layanan Keluhan Warga Terpadu
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-slate-900 tracking-tight max-w-4xl mx-auto leading-tight sm:leading-none">
                    Suara Anda Membangun <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Lingkungan yang Lebih Baik</span>
                </h1>

                <p class="mt-6 text-sm sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
                    Sampaikan pengaduan kerusakan fasilitas publik, sampah, penerangan jalan, atau ketertiban lingkungan secara transparan, mudah, dan terpantau hingga tuntas.
                </p>

                <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
                    @auth
                        <a href="{{ route('warga.laporan.create') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-md shadow-emerald-600/25 transition">
                            Tulis Laporan Pengaduan &rarr;
                        </a>
                        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-white hover:bg-slate-50 text-slate-800 font-bold text-sm border border-slate-200 shadow-xs transition">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-md shadow-emerald-600/25 transition">
                            Laporkan Masalah Sekarang &rarr;
                        </a>
                        <a href="{{ route('login') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-white hover:bg-slate-50 text-slate-800 font-bold text-sm border border-slate-200 shadow-xs transition">
                            Masuk ke Akun
                        </a>
                    @endauth
                </div>

                <!-- Stats Feature Pills -->
                <div class="mt-14 max-w-3xl mx-auto grid grid-cols-1 sm:grid-cols-3 gap-4 text-left">
                    <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-800">Cepat & Responsif</p>
                            <p class="text-[11px] text-slate-500">Notifikasi status berkala</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-800">Privasi Terjaga</p>
                            <p class="text-[11px] text-slate-500">Data pribadi terlindungi</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-800">Alur Transparan</p>
                            <p class="text-[11px] text-slate-500">Tahapan penanganan jelas</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Workflow Step-by-Step -->
        <section class="py-16 sm:py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-14">
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Alur Penanganan</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">Bagaimana Pengaduan Diproses?</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2">Empat tahapan terstruktur mulai dari laporan Anda dikirim hingga penanganan selesai.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 relative">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-extrabold flex items-center justify-center mb-4 text-sm">1</div>
                        <h3 class="font-bold text-slate-900 text-base mb-1">Tulis Laporan</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Jelaskan lokasi, tanggal kejadian, dan unggah bukti foto pendukung melalui formulir.</p>
                    </div>

                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 relative">
                        <div class="w-10 h-10 rounded-xl bg-amber-500 text-white font-extrabold flex items-center justify-center mb-4 text-sm">2</div>
                        <h3 class="font-bold text-slate-900 text-base mb-1">Verifikasi Petugas</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Admin memeriksa kelengkapan informasi dan meninjau kondisi di lapangan.</p>
                    </div>

                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 relative">
                        <div class="w-10 h-10 rounded-xl bg-blue-600 text-white font-extrabold flex items-center justify-center mb-4 text-sm">3</div>
                        <h3 class="font-bold text-slate-900 text-base mb-1">Tindak Lanjut</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Tim teknis lapangan melakukan perbaikan fisik fasilitas atau koordinasi penanganan.</p>
                    </div>

                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200/80 relative">
                        <div class="w-10 h-10 rounded-xl bg-emerald-700 text-white font-extrabold flex items-center justify-center mb-4 text-sm">4</div>
                        <h3 class="font-bold text-slate-900 text-base mb-1">Selesai & Tuntas</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Status laporan diubah menjadi Selesai dan warga dapat memverifikasi hasilnya.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 bg-slate-900 text-slate-400 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-6 text-xs">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold">
                    E
                </div>
                <div>
                    <p class="font-bold text-white text-sm">E-Report Lingkungan</p>
                    <p class="text-slate-400 text-[11px]">Sistem Informasi Pengaduan & Layanan Aspirasi Warga</p>
                </div>
            </div>
            <p>&copy; {{ date('Y') }} E-Report. Seluruh hak cipta dilindungi undang-undang.</p>
        </div>
    </footer>
</body>
</html>
