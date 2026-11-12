<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Semua Pengaduan Masuk</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Daftar seluruh laporan warga yang masuk ke sistem E-Report</p>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row gap-3 items-center justify-between">
        <!-- Search Input -->
        <div class="relative w-full md:max-w-md">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari judul laporan atau nama warga..."
                   class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-200 transition">
        </div>

        <!-- Filters (Status & Sort) -->
        <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            <div class="flex items-center gap-1.5 w-full sm:w-auto">
                <label for="statusFilter" class="text-xs font-bold text-slate-500 uppercase shrink-0">Status:</label>
                <select wire:model.live="status" id="statusFilter" class="w-full sm:w-auto px-3 py-2 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-200 bg-white">
                    <option value="">Semua Status</option>
                    <option value="pending">Menunggu</option>
                    <option value="proses">Diproses</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>

            <div class="flex items-center gap-1.5 w-full sm:w-auto">
                <label for="sortFilter" class="text-xs font-bold text-slate-500 uppercase shrink-0">Urutkan:</label>
                <select wire:model.live="sort" id="sortFilter" class="w-full sm:w-auto px-3 py-2 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-200 bg-white">
                    <option value="newest">Terbaru</option>
                    <option value="oldest">Terlama</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        @if($laporans->isEmpty())
            <div class="py-16 px-6 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Tidak ada pengaduan ditemukan</h3>
                <p class="text-xs text-slate-500 mt-1">Coba sesuaikan kata kunci pencarian atau filter yang Anda pilih.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50/70 border-b border-slate-100 text-slate-400 uppercase tracking-wider font-bold">
                        <tr>
                            <th class="py-3.5 px-6">Pelapor / Kontak</th>
                            <th class="py-3.5 px-6">Judul Laporan</th>
                            <th class="py-3.5 px-6">Tanggal</th>
                            <th class="py-3.5 px-6">Bukti Foto</th>
                            <th class="py-3.5 px-6">Status</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($laporans as $laporan)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="font-bold text-slate-900">{{ $laporan->pelapor->name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $laporan->pelapor->no_whatsapp ?: '-' }}</div>
                                </td>
                                <td class="py-4 px-6 max-w-sm">
                                    <a href="{{ route('admin.laporan.show', $laporan) }}" class="font-bold text-slate-900 hover:text-amber-700 transition block truncate">
                                        {{ $laporan->judul }}
                                    </a>
                                    <span class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $laporan->detail }}</span>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap text-slate-500 font-medium">
                                    {{ $laporan->tanggal->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    @if($laporan->foto)
                                        <a href="{{ Storage::url($laporan->foto) }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-700 hover:underline">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                            Lihat Foto
                                        </a>
                                    @else
                                        <span class="text-slate-400 italic text-[11px]">Tanpa foto</span>
                                    @endif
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

            <!-- Pagination -->
            @if($laporans->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $laporans->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

