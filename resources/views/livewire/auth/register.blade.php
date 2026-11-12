<div>
    <div class="mb-6 text-center">
        <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Pendaftaran Akun Warga</h2>
        <p class="text-xs text-slate-500 mt-1">Lengkapi data diri Anda untuk menyampaikan aspirasi lingkungan</p>
    </div>

    <form wire:submit="register" class="space-y-4">
        <!-- Nama Lengkap -->
        <div>
            <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
            <input wire:model="name" type="text" id="name" required placeholder="Contoh: Ayu Pratama"
                   class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-400 focus:ring-rose-200' : 'border-slate-200 focus:border-emerald-500 focus:ring-emerald-200' }} text-sm text-slate-900 focus:outline-none focus:ring-2 transition shadow-xs">
            @error('name')
                <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alamat Email</label>
            <input wire:model="email" type="email" id="email" required placeholder="nama@email.com"
                   class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-400 focus:ring-rose-200' : 'border-slate-200 focus:border-emerald-500 focus:ring-emerald-200' }} text-sm text-slate-900 focus:outline-none focus:ring-2 transition shadow-xs">
            @error('email')
                <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- WhatsApp -->
        <div>
            <label for="no_whatsapp" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nomor WhatsApp</label>
            <input wire:model="no_whatsapp" type="text" id="no_whatsapp" required placeholder="081234567890"
                   class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('no_whatsapp') ? 'border-rose-400 focus:ring-rose-200' : 'border-slate-200 focus:border-emerald-500 focus:ring-emerald-200' }} text-sm text-slate-900 focus:outline-none focus:ring-2 transition shadow-xs">
            @error('no_whatsapp')
                <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Alamat Domisili -->
        <div>
            <label for="alamat" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alamat Domisili</label>
            <textarea wire:model="alamat" id="alamat" rows="2" required placeholder="Nama jalan, RT/RW, nomor rumah..."
                      class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('alamat') ? 'border-rose-400 focus:ring-rose-200' : 'border-slate-200 focus:border-emerald-500 focus:ring-emerald-200' }} text-sm text-slate-900 focus:outline-none focus:ring-2 transition shadow-xs"></textarea>
            @error('alamat')
                <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kata Sandi</label>
            <input wire:model="password" type="password" id="password" required placeholder="Minimal 8 karakter (huruf & angka)"
                   class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-rose-400 focus:ring-rose-200' : 'border-slate-200 focus:border-emerald-500 focus:ring-emerald-200' }} text-sm text-slate-900 focus:outline-none focus:ring-2 transition shadow-xs">
            @error('password')
                <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Konfirmasi Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ulangi Kata Sandi</label>
            <input wire:model="password_confirmation" type="password" id="password_confirmation" required placeholder="Ketik ulang kata sandi"
                   class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('password_confirmation') ? 'border-rose-400 focus:ring-rose-200' : 'border-slate-200 focus:border-emerald-500 focus:ring-emerald-200' }} text-sm text-slate-900 focus:outline-none focus:ring-2 transition shadow-xs">
            @error('password_confirmation')
                <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" wire:loading.attr="disabled"
                    class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-bold text-sm shadow-sm shadow-emerald-600/20 transition flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60">
                <span wire:loading.remove>Daftarkan Akun</span>
                <span wire:loading class="inline-flex items-center gap-2">
                    <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Mendaftarkan...
                </span>
            </button>
        </div>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
        <p class="text-xs text-slate-500">
            Sudah memiliki akun? 
            <a href="{{ route('login') }}" class="font-bold text-emerald-600 hover:text-emerald-700 ml-1 underline underline-offset-2">Masuk di sini</a>
        </p>
    </div>
</div>

