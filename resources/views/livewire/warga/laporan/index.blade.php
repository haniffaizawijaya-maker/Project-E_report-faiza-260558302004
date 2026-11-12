<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Pengaduan Saya</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Daftar riwayat semua pengaduan aspirasi yang telah Anda kirimkan</p>
        </div>
        <div>
            <a href="{{ route('warga.laporan.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Buat Pengaduan Baru
            </a>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row gap-3 items-center justify-between">
        <div class="relative w-full sm:max-w-md">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari judul pengaduan..."
                   class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition">
        </div>

        <div class="flex items-center gap-2 w-full sm:w-auto">
            <label for="statusFilter" class="text-xs font-bold text-slate-500 uppercase shrink-0">Status:</label>
            <select wire:model.live="status" id="statusFilter" class="w-full sm:w-auto px-3 py-2 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 bg-white">
                <option value="">Semua Status</option>
                <option value="pending">Menunggu</option>
                <option value="proses">Diproses</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>
    </div>

    <!-- Content List -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        @if($laporans->isEmpty())
            <div class="py-16 px-6 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Tidak ada pengaduan ditemukan</h3>
                <p class="text-xs text-slate-500 mt-1">Coba sesuaikan kata kunci pencarian atau filter status Anda.</p>
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($laporans as $laporan)
                    <div class="p-5 sm:p-6 hover:bg-slate-50/70 transition flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            @if($laporan->foto)
                                <img src="{{ Storage::url($laporan->foto) }}" alt="{{ $laporan->judul }}" class="w-16 h-16 rounded-2xl object-cover shrink-0 border border-slate-200">
                            @else
                                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center shrink-0 border border-slate-200">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif

                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('warga.laporan.show', $laporan) }}" class="text-base font-bold text-slate-900 hover:text-emerald-700 transition">
                                        {{ $laporan->judul }}
                                    </a>
                                </div>
                                <p class="text-xs text-slate-600 line-clamp-2 max-w-2xl leading-relaxed">{{ $laporan->detail }}</p>
                                <div class="flex flex-wrap items-center gap-3 text-[11px] text-slate-400 pt-1">
                                    <span>Tanggal Kejadian: <strong class="text-slate-600">{{ $laporan->tanggal->translatedFormat('d M Y') }}</strong></span>
                                    <span>&bull;</span>
                                    <span>Dikirim: {{ $laporan->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Right Actions & Status -->
                        <div class="flex items-center gap-3 self-end md:self-center shrink-0 pt-2 md:pt-0 border-t md:border-t-0 border-slate-100 w-full md:w-auto justify-between md:justify-end">
                            <div>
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
                            </div>

                            <div class="flex items-center gap-1">
                                <a href="{{ route('warga.laporan.show', $laporan) }}" class="px-3 py-1.5 text-xs font-bold text-slate-700 hover:text-emerald-700 hover:bg-slate-100 rounded-lg transition">
                                    Detail
                                </a>

                                @if($laporan->status === 'pending')
                                    <a href="{{ route('warga.laporan.edit', $laporan) }}" class="px-3 py-1.5 text-xs font-bold text-slate-700 hover:text-amber-700 hover:bg-slate-100 rounded-lg transition">
                                        Edit
                                    </a>
                                    <button type="button" 
                                            wire:click="delete({{ $laporan->id }})"
                                            wire:confirm="Yakin ingin menghapus laporan pengaduan ini?"
                                            class="px-2.5 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-50 rounded-lg transition" 
                                            title="Hapus Laporan">
                                        Hapus
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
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

