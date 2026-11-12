<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gradient-to-r from-slate-900 to-slate-800 rounded-3xl p-6 sm:p-8 text-white shadow-sm">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 text-xs font-semibold uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-500/30 rounded-full mb-2">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                Pusat Kendali Pengaduan
            </div>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Dashboard Administrator</h1>
            <p class="text-slate-300 text-sm mt-1 max-w-xl">
                Pantau antrean pengaduan warga, verifikasi bukti di lapangan, dan update status penyelesaian secara real-time.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.laporan.index') }}" 
               class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-extrabold text-sm shadow-md transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Kelola Semua Pengaduan
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Total -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Laporan</p>
            <p class="text-2xl font-black text-slate-900 mt-1">{{ $total }}</p>
            <span class="text-[11px] text-slate-500 mt-2 block">Seluruh aspirasi masuk</span>
        </div>

        <!-- Pending -->
        <div class="bg-white p-5 rounded-2xl border border-amber-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-amber-700 uppercase tracking-wider">Menunggu</p>
            <p class="text-2xl font-black text-amber-900 mt-1">{{ $stats['pending'] ?? 0 }}</p>
            <span class="text-[11px] text-amber-600 font-semibold mt-2 block">Butuh Verifikasi</span>
        </div>

        <!-- Proses -->
        <div class="bg-white p-5 rounded-2xl border border-blue-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-blue-700 uppercase tracking-wider">Diproses</p>
            <p class="text-2xl font-black text-blue-900 mt-1">{{ $stats['proses'] ?? 0 }}</p>
            <span class="text-[11px] text-blue-600 font-semibold mt-2 block">Sedang Tindak Lanjut</span>
        </div>

        <!-- Selesai -->
        <div class="bg-white p-5 rounded-2xl border border-emerald-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Selesai</p>
            <p class="text-2xl font-black text-emerald-900 mt-1">{{ $stats['selesai'] ?? 0 }}</p>
            <span class="text-[11px] text-emerald-600 font-semibold mt-2 block">Tuntas Ditangani</span>
        </div>

        <!-- Total Warga -->
        <div class="col-span-2 lg:col-span-1 bg-white p-5 rounded-2xl border border-purple-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-purple-700 uppercase tracking-wider">Warga Terdaftar</p>
            <p class="text-2xl font-black text-purple-900 mt-1">{{ $citizens }}</p>
            <span class="text-[11px] text-purple-600 font-semibold mt-2 block">Pengguna Aktif</span>
        </div>
    </div>

    <!-- Antrean Pengaduan Terbaru -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-black text-slate-900 tracking-tight">Antrean Pengaduan Terbaru</h2>
                <p class="text-xs text-slate-500 mt-0.5">5 laporan terkini yang memerlukan tindak lanjut petugas</p>
            </div>
            <a href="{{ route('admin.laporan.index') }}" class="text-xs font-bold text-amber-700 hover:text-amber-800 transition">
                Buka Pengelolaan Lengkap &rarr;
            </a>
        </div>

        @if($recent->isEmpty())
            <div class="py-12 px-6 text-center">
                <p class="text-sm font-bold text-slate-700">Belum ada data pengaduan</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50/70 border-b border-slate-100 text-slate-400 uppercase tracking-wider font-bold">
                        <tr>
                            <th class="py-3 px-6">Pelapor</th>
                            <th class="py-3 px-6">Judul & Masalah</th>
                            <th class="py-3 px-6">Tanggal</th>
                            <th class="py-3 px-6">Status</th>
                            <th class="py-3 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recent as $laporan)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="font-bold text-slate-900">{{ $laporan->pelapor->name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $laporan->pelapor->no_whatsapp }}</div>
                                </td>
                                <td class="py-4 px-6 max-w-md">
                                    <div class="font-bold text-slate-900 truncate">{{ $laporan->judul }}</div>
                                    <div class="text-[11px] text-slate-500 line-clamp-1">{{ $laporan->detail }}</div>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap text-slate-500 font-medium">
                                    {{ $laporan->tanggal->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    @if($laporan->status === 'pending')
                                        <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                            Menunggu
                                        </span>
                                    @elseif($laporan->status === 'proses')
                                        <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                            Diproses
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Selesai
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap text-right">
                                    <a href="{{ route('admin.laporan.show', $laporan) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition">
                                        Tinjau
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

