<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Arutala Coffee Roastery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        arutalaDark: '#0A0A0A',
                        arutalaCoffee: '#3E2723',
                        arutalaGold: '#F6D365',
                        arutalaGreen: '#15803D',
                        arutalaGreenHover: '#166534'
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        a { text-decoration: none !important; }
    </style>
    @yield('styles')
</head>
<body class="bg-[#F5F6FA] font-sans antialiased text-neutral-800" 
      x-data="{ 
        sidebarOpen: true, 
        openProfilDropdown: false,
        activeTab: 'profil',
        toastShow: false,
        toastMsg: '',

        // 🎯 LOGIKA SYNC REVISI 4: Otomatis mendeteksi Flash Session dari Controller Laravel
        init() {
            @if(session('success'))
                localStorage.removeItem('arutala_avatar');
                this.toastMsg = '{{ session('success') }}';
                this.toastShow = true;
                setTimeout(() => { this.toastShow = false; }, 3500);
            @endif

            @if($errors->any())
                this.toastMsg = 'Gagal menyimpan perubahan. Periksa kembali form Anda.';
                this.toastShow = true;
                setTimeout(() => { this.toastShow = false; }, 3500);
            @endif
        }
      }">

    <div x-show="toastShow" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
         x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-5 right-5 z-50 flex items-center w-full max-w-xs p-4 text-neutral-800 bg-white rounded-xl shadow-xl border border-neutral-100" 
         x-cloak>
        <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-600 bg-green-50 rounded-lg">
            <i class="bi bi-check-circle-fill text-lg"></i>
        </div>
        <div class="ml-3 text-sm font-semibold" x-text="toastMsg"></div>
        <button type="button" @click="toastShow = false" class="ml-auto text-neutral-400 hover:text-neutral-900 focus:outline-none">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="flex min-h-screen relative w-full">
        <aside class="bg-[#0A0A0A] w-64 fixed inset-y-0 left-0 z-40 flex flex-col justify-between border-r border-neutral-900 transition-transform duration-300" 
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-64'">
            <div class="flex flex-col flex-grow">
                <div class="flex items-center p-6 text-white border-b border-neutral-900">
                    <div class="bg-white rounded-full flex justify-center items-center mr-3 w-11 h-11"><i class="bi bi-cup-hot-fill text-[#5C3A21] text-xl"></i></div>
                    <div>
                        <h6 class="font-bold text-sm tracking-wide leading-tight text-white m-0">Arutala Coffee</h6>
                        <small class="text-neutral-400 font-light text-xs">Roastery</small>
                    </div>
                </div>
                <nav class="mt-6 px-3 space-y-1">
                    <a href="/manager/dashboard" class="flex items-center gap-3 px-4 py-3.5 text-sm font-medium rounded-lg transition {{ request()->is('manager/dashboard') ? 'text-white bg-neutral-900 border-l-4 border-arutalaGreen' : 'text-neutral-400 hover:bg-neutral-900 hover:text-white' }}">
                        <i class="bi bi-house-door-fill text-lg"></i><span>Dashboard (Manager)</span>
                    </a>
                    <a href="/manager/stok" class="flex items-center gap-3 px-4 py-3.5 text-sm font-medium rounded-lg transition {{ request()->is('manager/stok') ? 'text-white bg-neutral-900 border-l-4 border-arutalaGreen' : 'text-neutral-400 hover:bg-neutral-900 hover:text-white' }}">
                        <i class="bi bi-journal-text text-lg"></i><span>Stok Bahan Baku</span>
                    </a>
                    <a href="/manager/pengaturan" class="flex items-center gap-3 px-4 py-3.5 text-sm font-medium rounded-lg transition {{ request()->is('manager/pengaturan') ? 'text-white bg-neutral-900 border-l-4 border-arutalaGreen' : 'text-neutral-400 hover:bg-neutral-900 hover:text-white' }}">
                        <i class="bi bi-gear-fill text-lg"></i><span>Pengaturan akun</span>
                    </a>
                </nav>
            </div>
            
            <div class="p-4 border-t border-neutral-900 bg-neutral-950/40 space-y-2">
                <a href="/logout" onclick="event.preventDefault(); document.getElementById('global-sidebar-logout-form').submit();" class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-red-500 hover:text-white hover:bg-red-900/30 rounded-lg transition-all">
                    <i class="bi bi-box-arrow-left text-base"></i><span>Keluar Aplikasi</span>
                </a>
                <form id="global-sidebar-logout-form" action="/logout" method="POST" class="hidden">@csrf</form>
                <span class="text-[10px] text-neutral-600 block text-center">v1.1.0 &copy; 2026 Arutala Tech</span>
            </div>
        </aside>

        <div class="flex-grow min-w-0 transition-all duration-300" :class="sidebarOpen ? 'ml-64' : 'ml-0'">
            <header class="bg-[#3E2723] h-[70px] px-6 flex items-center justify-between text-white shadow-md sticky top-0 z-30">
                <button @click="sidebarOpen = !sidebarOpen" class="focus:outline-none hover:opacity-80"><i class="bi bi-list text-2xl cursor-pointer"></i></button>
                
                <div class="relative">
                    <div class="flex items-center gap-3 select-none cursor-pointer" @click="openProfilDropdown = !openProfilDropdown">
                        <i class="bi bi-person text-lg text-neutral-300"></i>
                        <span class="font-bold text-sm tracking-wide text-white">{{ session('username') ?? 'Manager Arutala' }}</span>
                        
                        @if(isset($user) && $user->foto_profil)
                            <img src="{{ $user->foto_profil }}" class="w-9 h-9 rounded-full object-cover border border-amber-300 shadow-sm">
                        @else
                            <div class="w-9 h-9 bg-arutalaGold text-neutral-900 rounded-full font-bold text-xs flex items-center justify-center shadow-inner border border-amber-300">MA</div>
                        @endif
                    </div>

                    <div x-show="openProfilDropdown" @click.outside="openProfilDropdown = false" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-neutral-100 p-1 z-50 text-left text-neutral-800" x-cloak>
                        <a href="/manager/dashboard" class="flex items-center gap-2 px-3 py-2 text-xs font-semibold hover:bg-neutral-50 rounded-lg text-neutral-700"><i class="bi bi-speedometer2 text-neutral-400"></i> Dashboard</a>
                        <hr class="my-1 border-neutral-100">
                        <a href="/logout" onclick="event.preventDefault(); document.getElementById('global-topbar-logout-form').submit();" class="flex items-center gap-2 px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-50 rounded-lg">
                            <i class="bi bi-box-arrow-right text-red-400"></i> Keluar Aplikasi
                        </a>
                        <form id="global-topbar-logout-form" action="/logout" method="POST" class="hidden">@csrf</form>
                    </div>
                </div>
            </header>

            <main class="p-4 md:p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>