<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'E-Report' }} · Sistem Aspirasi & Pengaduan Warga</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @livewireStyles
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-full flex flex-col text-slate-800 antialiased selection:bg-emerald-500 selection:text-white bg-slate-50">
    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/80 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand / Logo -->
                <div class="flex items-center gap-8">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 flex items-center justify-center text-white shadow-sm shadow-emerald-500/20 group-hover:scale-105 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5">
                                <span class="font-extrabold text-lg text-slate-900 tracking-tight">E-Report</span>
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ auth()->user()->role === 'admin' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }} uppercase">
                                    {{ auth()->user()->role === 'admin' ? 'Admin Portal' : 'Warga' }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 leading-none hidden sm:block">Aspirasi Lingkungan & Fasilitas</p>
                        </div>
                    </a>

                    <!-- Desktop Nav Links -->
                    <nav class="hidden md:flex items-center gap-1.5">
                        @if(auth()->user()->role === 'warga')
                            <a href="{{ route('warga.dashboard') }}" 
                               class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('warga.dashboard') ? 'bg-slate-100 text-emerald-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('warga.laporan.index') }}" 
                               class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('warga.laporan.index') ? 'bg-slate-100 text-emerald-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Pengaduan Saya
                            </a>
                            <a href="{{ route('warga.laporan.create') }}" 
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-sm font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm transition ml-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                                </svg>
                                Buat Laporan
                            </a>
                        @else
                            <a href="{{ route('admin.dashboard') }}" 
                               class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-slate-100 text-amber-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Dashboard Admin
                            </a>
                            <a href="{{ route('admin.laporan.index') }}" 
                               class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.laporan.index') ? 'bg-slate-100 text-amber-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                Kelola Pengaduan
                            </a>
                        @endif
                    </nav>
                </div>

                <!-- User Profile & Actions -->
                <div class="flex items-center gap-3">
                    @if(auth()->user()->role === 'warga')
                        <a href="{{ route('warga.profile') }}" class="hidden sm:flex items-center gap-2.5 px-3 py-1.5 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition">
                            <div class="w-8 h-8 rounded-lg overflow-hidden bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold text-xs shrink-0">
                                @if(auth()->user()->foto)
                                    <img src="{{ Storage::url(auth()->user()->foto) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                @endif
                            </div>
                            <div class="text-left">
                                <p class="text-xs font-bold text-slate-800 leading-tight truncate max-w-[120px]">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] text-slate-500">Edit Profil</p>
                            </div>
                        </a>
                    @else
                        <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200">
                            <div class="w-7 h-7 rounded-lg bg-amber-500 text-white flex items-center justify-center font-bold text-xs">
                                AD
                            </div>
                            <span class="text-xs font-bold text-amber-900">Petugas / Admin</span>
                        </div>
                    @endif

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" 
                                title="Keluar dari akun"
                                class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-slate-600 hover:text-rose-600 hover:bg-rose-50 rounded-xl border border-transparent hover:border-rose-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mobile subnav -->
            <div class="flex md:hidden items-center justify-around py-2.5 border-t border-slate-100 text-xs font-medium">
                @if(auth()->user()->role === 'warga')
                    <a href="{{ route('warga.dashboard') }}" class="{{ request()->routeIs('warga.dashboard') ? 'text-emerald-700 font-bold' : 'text-slate-600' }}">Dashboard</a>
                    <a href="{{ route('warga.laporan.index') }}" class="{{ request()->routeIs('warga.laporan.index') ? 'text-emerald-700 font-bold' : 'text-slate-600' }}">Pengaduan</a>
                    <a href="{{ route('warga.laporan.create') }}" class="text-emerald-600 font-bold">+ Buat</a>
                    <a href="{{ route('warga.profile') }}" class="{{ request()->routeIs('warga.profile') ? 'text-emerald-700 font-bold' : 'text-slate-600' }}">Profil</a>
                @else
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'text-amber-700 font-bold' : 'text-slate-600' }}">Dashboard</a>
                    <a href="{{ route('admin.laporan.index') }}" class="{{ request()->routeIs('admin.laporan.index') ? 'text-amber-700 font-bold' : 'text-slate-600' }}">Pengaduan</a>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Flash Alert Messages -->
        @if (session()->has('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/90 text-emerald-900 flex items-start gap-3 shadow-xs transition" x-data="{ show: true }" x-show="show">
                <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold">{{ session('success') }}</p>
                </div>
                <button type="button" @click="show = false" class="text-emerald-500 hover:text-emerald-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 flex items-start gap-3 shadow-xs" x-data="{ show: true }" x-show="show">
                <div class="w-6 h-6 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 mt-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold">{{ session('error') }}</p>
                </div>
                <button type="button" @click="show = false" class="text-rose-500 hover:text-rose-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="mt-auto border-t border-slate-200 bg-white py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} E-Report. Suara Warga untuk Perubahan Lingkungan yang Lebih Baik.</p>
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Sistem Aktif & Terhubung
                </span>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>

