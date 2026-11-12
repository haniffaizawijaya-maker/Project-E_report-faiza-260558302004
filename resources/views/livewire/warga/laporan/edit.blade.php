<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Edit Pengaduan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Perbarui data laporan pengaduan Anda selama masih berstatus Menunggu</p>
        </div>
        <a href="{{ route('warga.laporan.show', $laporan) }}" class="text-xs font-bold text-slate-600 hover:text-slate-900 transition flex items-center gap-1">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        <form wire:submit="save" class="space-y-6">
            <!-- Judul Pengaduan -->
            <div>
                <label for="judul" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Judul Pengaduan <span class="text-rose-500">*</span>
                </label>
                <input wire:model="judul" type="text" id="judul" required
                       class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('judul') ? 'border-rose-400 focus:ring-rose-200' : 'border-slate-200 focus:border-emerald-500 focus:ring-emerald-200' }} text-sm text-slate-900 focus:outline-none focus:ring-2 transition">
                @error('judul')
                    <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Kejadian -->
            <div>
                <label for="tanggal" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Tanggal Kejadian <span class="text-rose-500">*</span>
                </label>
                <input wire:model="tanggal" type="date" id="tanggal" max="{{ date('Y-m-d') }}" required
                       class="w-full sm:w-64 px-4 py-2.5 rounded-xl border {{ $errors->has('tanggal') ? 'border-rose-400 focus:ring-rose-200' : 'border-slate-200 focus:border-emerald-500 focus:ring-emerald-200' }} text-sm text-slate-900 focus:outline-none focus:ring-2 transition">
                @error('tanggal')
                    <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Detail Laporan -->
            <div>
                <label for="detail" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Deskripsi Masalah <span class="text-rose-500">*</span>
                </label>
                <textarea wire:model="detail" id="detail" rows="5" required
                          class="w-full px-4 py-3 rounded-xl border {{ $errors->has('detail') ? 'border-rose-400 focus:ring-rose-200' : 'border-slate-200 focus:border-emerald-500 focus:ring-emerald-200' }} text-sm text-slate-900 focus:outline-none focus:ring-2 transition leading-relaxed"></textarea>
                @error('detail')
                    <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bukti Foto -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Ganti Foto Bukti (Opsional)
                </label>

                @if($laporan->foto && ! $foto)
                    <div class="mb-3 p-3 bg-slate-50 rounded-2xl border border-slate-200 inline-block">
                        <p class="text-[11px] font-bold text-slate-500 mb-1">Foto Saat Ini:</p>
                        <img src="{{ Storage::url($laporan->foto) }}" alt="Foto Lama" class="max-h-36 rounded-xl object-contain border border-slate-200">
                    </div>
                @endif
                
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-2xl hover:border-emerald-400 transition bg-slate-50/50">
                    <div class="space-y-2 text-center">
                        @if ($foto && method_exists($foto, 'isPreviewable') && $foto->isPreviewable())
                            <div class="mb-3">
                                <p class="text-xs font-semibold text-emerald-700 mb-2">Pratinjau Foto Pengganti:</p>
                                <img src="{{ $foto->temporaryUrl() }}" class="max-h-48 mx-auto rounded-xl object-contain border border-slate-200 shadow-xs">
                            </div>
                        @else
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif

                        <div class="flex text-xs text-slate-600 justify-center">
                            <label for="foto" class="relative cursor-pointer rounded-md font-bold text-emerald-600 hover:text-emerald-500 focus-within:outline-hidden">
                                <span>Pilih foto pengganti</span>
                                <input wire:model="foto" id="foto" type="file" accept="image/png,image/jpeg,image/webp" class="sr-only">
                            </label>
                            <p class="pl-1">atau tarik berkas ke sini</p>
                        </div>
                        <p class="text-[11px] text-slate-400">Format JPG, PNG, atau WEBP (maks. 2MB)</p>
                    </div>
                </div>

                <div wire:loading wire:target="foto" class="text-xs text-emerald-600 font-semibold mt-2 flex items-center gap-1.5">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Sedang memuat foto...
                </div>

                @error('foto')
                    <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('warga.laporan.show', $laporan) }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" wire:loading.attr="disabled"
                        class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-xs font-bold shadow-xs transition flex items-center gap-2 cursor-pointer disabled:opacity-60">
                    <span wire:loading.remove>Simpan Perubahan</span>
                    <span wire:loading class="inline-flex items-center gap-2">
                        <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Menyimpan...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
