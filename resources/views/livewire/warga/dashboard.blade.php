<div class="space-y-8">
    <!-- Header Greeting & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gradient-to-r from-emerald-800 to-teal-700 rounded-3xl p-6 sm:p-8 text-white shadow-sm">
        <div>
            <span class="inline-block px-3 py-1 text-xs font-semibold uppercase tracking-wider bg-white/20 backdrop-blur-xs rounded-full mb-2">Panel Warga</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Halo, {{ auth()->user()->name }} 👋</h1>
            <p class="text-emerald-100 text-sm mt-1 max-w-xl">
                Pantau perkembangan penanganan pengaduan fasilitas dan lingkungan sekitar Anda secara transparan.
            </p>
        </div>
        <div>
            <a href="{{ route('warga.laporan.create') }}" 
               class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-white hover:bg-emerald-50 text-emerald-800 font-bold text-sm shadow-md hover:shadow-lg transition">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Buat Laporan Baru
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <!-- Total -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Laporan</p>
                <p class="text-2xl font-black text-slate-900 mt-0.5">{{ $total }}</p>
            </div>
        </div>

        <!-- Pending -->
        <div class="bg-white p-5 rounded-2xl border border-amber-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-amber-700 uppercase tracking-wider">Menunggu</p>
                <p class="text-2xl font-black text-amber-900 mt-0.5">{{ $stats['pending'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Proses -->
        <div class="bg-white p-5 rounded-2xl border border-blue-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-blue-700 uppercase tracking-wider">Diproses</p>
                <p class="text-2xl font-black text-blue-900 mt-0.5">{{ $stats['proses'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Selesai -->
        <div class="bg-white p-5 rounded-2xl border border-emerald-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Selesai</p>
                <p class="text-2xl font-black text-emerald-900 mt-0.5">{{ $stats['selesai'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Recent Complaints List -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Pengaduan Terbaru</h2>
                <p class="text-xs text-slate-500 mt-0.5">5 laporan terakhir yang Anda ajukan</p>
            </div>
            <a href="{{ route('warga.laporan.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 transition">
                Lihat Semua &rarr;
            </a>
        </div>

        @if($recent->isEmpty())
            <div class="py-12 px-6 text-center">
                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Belum ada pengaduan</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Jika ada kerusakan fasilitas umum, tumpukan sampah, atau keluhan lingkungan di sekitar Anda, laporkan segera.
                </p>
                <a href="{{ route('warga.laporan.create') }}" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition">
                    Laporkan Masalah Sekarang
                </a>
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($recent as $laporan)
                    <div class="p-5 sm:px-6 hover:bg-slate-50/70 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            @if($laporan->foto)
                                <img src="{{ Storage::url($laporan->foto) }}" alt="{{ $laporan->judul }}" class="w-14 h-14 rounded-xl object-cover shrink-0 border border-slate-200">
                            @else
                                <div class="w-14 h-14 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center shrink-0 border border-slate-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                            <div>
                                <a href="{{ route('warga.laporan.show', $laporan) }}" class="text-sm font-bold text-slate-900 hover:text-emerald-700 transition">
                                    {{ $laporan->judul }}
                                </a>
                                <p class="text-xs text-slate-500 mt-1 line-clamp-1 max-w-xl">{{ $laporan->detail }}</p>
                                <div class="flex items-center gap-3 mt-2 text-[11px] text-slate-400">
                                    <span>Tanggal Kejadian: <strong class="text-slate-600">{{ $laporan->tanggal->translatedFormat('d M Y') }}</strong></span>
                                    <span>&bull;</span>
                                    <span>Diajukan: {{ $laporan->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 self-end sm:self-center shrink-0">
                            @if($laporan->status === 'pending')
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-amber-50 text-amber-700 border border-amber-200 inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Menunggu
                                </span>
                            @elseif($laporan->status === 'proses')
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-blue-50 text-blue-700 border border-blue-200 inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                                    Diproses
                                </span>
                            @else
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Selesai
                                </span>
                            @endif

                            <a href="{{ route('warga.laporan.show', $laporan) }}" class="p-2 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition" title="Lihat Detail">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

