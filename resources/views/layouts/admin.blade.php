<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Arutala Coffee</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
    </style>
</head>
<body class="bg-[#f4f6f9] text-slate-800 antialiased">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-[#111115] text-slate-300 flex flex-col shrink-0 z-20">
            <div class="p-4 flex items-center gap-3 bg-[#111115] border-b border-zinc-800/40">
                <div class="w-9 h-9 bg-white text-zinc-900 rounded-xl flex items-center justify-center shadow-md">
                    <i class="bi bi-cup-hot-fill fs-5 text-dark"></i>
                </div>
                <div>
                    <h1 class="text-white font-bold text-base tracking-wide leading-tight">Arutala Coffee</h1>
                    <small class="text-xs text-zinc-500 font-medium">Roastery</small>
                </div>
            </div>
            
            <nav class="flex-1 py-3 text-sm font-medium">
                <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 hover:bg-zinc-800/40 hover:text-white border-l-4 border-transparent text-zinc-400 transition-all">
                    <i class="bi bi-house-door text-base"></i> Dashboard
                </a>
                <a href="/admin/pemasukan" class="flex items-center gap-3 px-4 py-3 hover:bg-zinc-800/40 hover:text-white border-l-4 border-transparent text-zinc-400 transition-all">
                    <i class="bi bi-database text-base"></i> Pemasukan
                </a>
                <a href="/admin/pengeluaran" class="flex items-center gap-3 px-4 py-3 hover:bg-zinc-800/40 hover:text-white border-l-4 border-transparent text-zinc-400 transition-all">
                    <i class="bi bi-currency-dollar text-base"></i> Pengeluaran
                </a>
                <a href="/admin/stok" class="flex items-center gap-3 px-4 py-3 hover:bg-zinc-800/40 hover:text-white border-l-4 border-transparent text-zinc-400 transition-all">
                    <i class="bi bi-clipboard-data text-base"></i> Stok Bahan Baku
                </a>
                <a href="/admin/pengaturan" class="flex items-center gap-3 px-4 py-3 bg-zinc-800/60 text-white border-l-4 border-[#d4a373] font-semibold transition-all">
                    <i class="bi bi-gear text-base text-[#d4a373]"></i> Pengaturan akun
                </a>
            </nav>

            <div class="p-4 border-t border-zinc-800/50 text-xs text-zinc-600 flex justify-between items-center bg-[#0d0d10]">
                <span>v1.1.0 © 2026</span>
                <a href="/logout" class="text-zinc-500 hover:text-red-400"><i class="bi bi-box-arrow-right"></i> Keluar</a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-[#54392d] flex items-center justify-between px-6 shadow-sm text-white select-none">
                <button type="button" class="text-xl text-white/90 hover:text-white"><i class="bi bi-list"></i></button>
                
                <div class="flex items-center gap-3">
                    <span class="text-sm font-semibold text-zinc-100/90"><i class="bi bi-person text-xs me-1"></i> {{ session('username', 'admin_zaki') }}</span>
                    <div class="w-8 h-8 rounded-full bg-amber-400 border border-amber-300 text-zinc-900 font-bold text-xs flex items-center justify-center shadow-sm">
                        {{ strtoupper(substr(session('username', 'AD'), 0, 2)) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>