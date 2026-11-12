<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Top Bar -->
    <div class="flex items-center justify-between">
        <a href="{{ route('warga.laporan.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-700 transition flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Pengaduan
        </a>

        @if($laporan->status === 'pending')
            <div class="flex items-center gap-2">
                <a href="{{ route('warga.laporan.edit', $laporan) }}" class="px-3.5 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                    Edit Pengaduan
                </a>
                <button type="button" 
                        wire:click="delete"
                        wire:confirm="Yakin ingin membatalkan dan menghapus laporan pengaduan ini?"
                        class="px-3.5 py-1.5 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-bold border border-rose-200 transition">
                    Hapus
                </button>
            </div>
        @endif
    </div>

    <!-- Main Detail Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <!-- Status Banner -->
        <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Nomor Registrasi #{{ str_pad($laporan->id, 5, '0', STR_PAD_LEFT) }}</span>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight mt-1">{{ $laporan->judul }}</h1>
                <p class="text-xs text-slate-500 mt-1">Diajukan pada {{ $laporan->created_at->translatedFormat('l, d F Y - H:i') }} WIB</p>
            </div>

            <div>
                @if($laporan->status === 'pending')
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-extrabold">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        Status: Menunggu Peninjauan
                    </div>
                @elseif($laporan->status === 'proses')
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-blue-50 border border-blue-200 text-blue-800 text-xs font-extrabold">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-500 animate-pulse"></span>
                        Status: Sedang Ditindaklanjuti
                    </div>
                @else
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        Status: Selesai Ditangani
                    </div>
                @endif
            </div>
        </div>

        <!-- Body Content -->
        <div class="p-6 sm:p-8 space-y-6">
            <!-- Timeline / Flow Progress -->
            <div class="bg-slate-50/70 p-4 sm:p-5 rounded-2xl border border-slate-200/80">
                <p class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">Alur Penanganan Laporan</p>
                <div class="grid grid-cols-3 gap-2 text-center text-xs">
                    <div class="p-2.5 rounded-xl bg-white border {{ in_array($laporan->status, ['pending', 'proses', 'selesai']) ? 'border-emerald-300 text-emerald-700 font-bold shadow-xs' : 'border-slate-200 text-slate-400' }}">
                        1. Diterima
                    </div>
                    <div class="p-2.5 rounded-xl bg-white border {{ in_array($laporan->status, ['proses', 'selesai']) ? 'border-blue-300 text-blue-700 font-bold shadow-xs' : 'border-slate-200 text-slate-400' }}">
                        2. Verifikasi & Proses
                    </div>
                    <div class="p-2.5 rounded-xl bg-white border {{ $laporan->status === 'selesai' ? 'border-emerald-300 text-emerald-700 font-bold shadow-xs' : 'border-slate-200 text-slate-400' }}">
                        3. Selesai
                    </div>
                </div>
            </div>

            <!-- Detail Laporan -->
            <div>
                <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Deskripsi Pengaduan</h3>
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/60 text-slate-800 text-sm leading-relaxed whitespace-pre-wrap">{{ $laporan->detail }}</div>
            </div>

            <!-- Tanggal Kejadian -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-white border border-slate-200">
                    <p class="text-xs font-bold text-slate-400 uppercase">Tanggal Kejadian</p>
                    <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $laporan->tanggal->translatedFormat('d F Y') }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-white border border-slate-200">
                    <p class="text-xs font-bold text-slate-400 uppercase">Keterangan Petugas</p>
                    <p class="text-sm font-semibold text-slate-700 mt-0.5">{{ $laporan->statusDescription() }}</p>
                </div>
            </div>

            <!-- Foto Bukti -->
            @if($laporan->foto)
                <div>
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Lampiran Bukti Foto</h3>
                    <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200 inline-block">
                        <a href="{{ Storage::url($laporan->foto) }}" target="_blank" title="Klik untuk memperbesar">
                            <img src="{{ Storage::url($laporan->foto) }}" alt="{{ $laporan->judul }}" class="max-h-96 rounded-xl object-contain border border-slate-200 hover:opacity-95 transition">
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

