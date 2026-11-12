<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak · E-Report</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6 text-slate-800" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <div class="max-w-md w-full text-center">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-3xl bg-rose-100 text-rose-600 mb-6 shadow-sm">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
        </div>
        <span class="inline-block px-3 py-1 text-xs font-bold tracking-widest text-rose-700 uppercase bg-rose-50 border border-rose-200 rounded-full mb-3">Error 403</span>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Akses Terbatas</h1>
        <p class="text-sm text-slate-600 mb-8 leading-relaxed">
            Anda tidak memiliki izin untuk mengakses area atau tindakan ini. Pastikan Anda masuk dengan peran akun yang sesuai.
        </p>
        <div class="flex items-center justify-center gap-3">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold shadow-sm transition">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>

