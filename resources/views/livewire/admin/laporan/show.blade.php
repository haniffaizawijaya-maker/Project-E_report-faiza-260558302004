<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Top Bar -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.laporan.index') }}" class="text-xs font-bold text-slate-500 hover:text-amber-700 transition flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Antrean Pengaduan
        </a>
    </div>

    <!-- Main Detail Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <!-- Status Banner -->
        <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50/50">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Nomor Registrasi #{{ str_pad($laporan->id, 5, '0', STR_PAD_LEFT) }}</span>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight mt-1">{{ $laporan->judul }}</h1>
                <p class="text-xs text-slate-500 mt-1">Diterima sistem pada {{ $laporan->created_at->translatedFormat('l, d F Y - H:i') }} WIB</p>
            </div>

            <div>
                @if($laporan->status === 'pending')
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-extrabold">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        Status: Menunggu Verifikasi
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

        <div class="p-6 sm:p-8 space-y-6">
            <!-- Action / Status Update Bar -->
            <div class="p-5 rounded-2xl bg-amber-50/60 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-sm font-extrabold text-amber-950">Aksi Penanganan Petugas</h3>
                    <p class="text-xs text-amber-800 mt-0.5">Perbarui status laporan secara bertahap sesuai progres di lapangan</p>
                </div>

                <div class="flex items-center gap-2">
                    @if($laporan->status === 'pending')
                        <button type="button" 
                                wire:click="changeStatus('proses')"
                                class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            Mulai Proses Penanganan
                        </button>
                    @elseif($laporan->status === 'proses')
                        <button type="button" 
                                wire:click="changeStatus('selesai')"
                                class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            Tandai Telah Selesai
                        </button>
                    @else
                        <span class="text-xs font-bold text-emerald-700 inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Pengaduan ini telah selesai ditangani sepenuhnya.
                        </span>
                    @endif
                </div>
            </div>

            @error('status')
                <p class="text-xs text-rose-600 font-semibold">{{ $message }}</p>
            @enderror

            <!-- Identitas Pelapor Warga -->
            <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Identitas & Kontak Pelapor Warga</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Nama Warga</p>
                        <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $laporan->pelapor->name }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Alamat Email</p>
                        <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $laporan->pelapor->email }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Nomor WhatsApp</p>
                        <p class="text-sm font-bold text-emerald-700 mt-0.5">{{ $laporan->pelapor->no_whatsapp ?: '-' }}</p>
                    </div>
                    <div class="sm:col-span-3 pt-2 border-t border-slate-200/60">
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Alamat Domisili Warga</p>
                        <p class="text-xs font-medium text-slate-700 mt-0.5">{{ $laporan->pelapor->alamat ?: '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Detail Laporan -->
            <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Deskripsi Pengaduan</h3>
                <div class="p-5 rounded-2xl bg-white border border-slate-200 text-slate-800 text-sm leading-relaxed whitespace-pre-wrap">{{ $laporan->detail }}</div>
            </div>

            <!-- Tanggal Kejadian -->
            <div class="p-4 rounded-2xl bg-white border border-slate-200">
                <p class="text-xs font-bold text-slate-400 uppercase">Tanggal Kejadian Dilaporkan</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $laporan->tanggal->translatedFormat('l, d F Y') }}</p>
            </div>

            <!-- Foto Bukti -->
            @if($laporan->foto)
                <div>
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Foto Bukti Lapangan</h3>
                    <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200 inline-block">
                        <a href="{{ Storage::url($laporan->foto) }}" target="_blank" title="Klik untuk membuka ukuran penuh">
                            <img src="{{ Storage::url($laporan->foto) }}" alt="{{ $laporan->judul }}" class="max-h-96 rounded-xl object-contain border border-slate-200 hover:opacity-95 transition">
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

