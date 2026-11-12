<div class="max-w-4xl mx-auto space-y-8">
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Pengaturan Akun Warga</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola informasi identitas pribadi, kontak, dan keamanan kata sandi Anda</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Info Card -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-base font-extrabold text-slate-900">Informasi Pribadi & Kontak</h2>
                <p class="text-xs text-slate-500">Pastikan nomor WhatsApp dan alamat Anda selalu aktif dan valid</p>
            </div>

            <form wire:submit="updateProfile" class="space-y-5">
                <!-- Foto Profil -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Foto Profil</label>
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl overflow-hidden bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center shrink-0 border border-slate-200">
                            @if ($foto && method_exists($foto, 'isPreviewable') && $foto->isPreviewable())
                                <img src="{{ $foto->temporaryUrl() }}" class="w-full h-full object-cover">
                            @elseif (auth()->user()->foto)
                                <img src="{{ Storage::url(auth()->user()->foto) }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-lg">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                            @endif
                        </div>
                        <div>
                            <input wire:model="foto" type="file" id="profileFoto" accept="image/png,image/jpeg,image/webp" class="text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                            <p class="text-[11px] text-slate-400 mt-1">Format JPG, PNG, WEBP (maks. 2MB)</p>
                        </div>
                    </div>
                    @error('foto')
                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama -->
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                    <input wire:model="name" type="text" id="name" required
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-200' }} text-sm text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition">
                    @error('name')
                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email (Readonly) -->
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Alamat Email (Tetap)</label>
                    <input type="email" value="{{ auth()->user()->email }}" disabled
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-500 cursor-not-allowed">
                    <p class="text-[11px] text-slate-400 mt-1">Email terikat dengan identitas akun Anda.</p>
                </div>

                <!-- WhatsApp -->
                <div>
                    <label for="no_whatsapp" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nomor WhatsApp</label>
                    <input wire:model="no_whatsapp" type="text" id="no_whatsapp" required placeholder="081234567890"
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('no_whatsapp') ? 'border-rose-400' : 'border-slate-200' }} text-sm text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition">
                    @error('no_whatsapp')
                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Alamat -->
                <div>
                    <label for="alamat" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alamat Domisili</label>
                    <textarea wire:model="alamat" id="alamat" rows="2" required
                              class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('alamat') ? 'border-rose-400' : 'border-slate-200' }} text-sm text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition"></textarea>
                    @error('alamat')
                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" wire:loading.attr="disabled"
                            class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition flex items-center gap-2 cursor-pointer disabled:opacity-60">
                        <span wire:loading.remove wire:target="updateProfile">Simpan Profil</span>
                        <span wire:loading wire:target="updateProfile">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Password Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-6 h-fit">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-base font-extrabold text-slate-900">Ubah Kata Sandi</h2>
                <p class="text-xs text-slate-500">Perbarui kata sandi secara berkala</p>
            </div>

            <form wire:submit="updatePassword" class="space-y-4">
                <div>
                    <label for="current_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kata Sandi Saat Ini</label>
                    <input wire:model="current_password" type="password" id="current_password" required
                           class="w-full px-3.5 py-2 rounded-xl border {{ $errors->has('current_password') ? 'border-rose-400' : 'border-slate-200' }} text-sm text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition">
                    @error('current_password')
                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kata Sandi Baru</label>
                    <input wire:model="password" type="password" id="password" required
                           class="w-full px-3.5 py-2 rounded-xl border {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-200' }} text-sm text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition">
                    @error('password')
                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ulangi Kata Sandi Baru</label>
                    <input wire:model="password_confirmation" type="password" id="password_confirmation" required
                           class="w-full px-3.5 py-2 rounded-xl border {{ $errors->has('password_confirmation') ? 'border-rose-400' : 'border-slate-200' }} text-sm text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition">
                    @error('password_confirmation')
                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" wire:loading.attr="disabled"
                            class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-xs transition flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60">
                        <span wire:loading.remove wire:target="updatePassword">Perbarui Kata Sandi</span>
                        <span wire:loading wire:target="updatePassword">Memproses...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
