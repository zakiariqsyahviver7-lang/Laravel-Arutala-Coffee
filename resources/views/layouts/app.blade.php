<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Arutala Coffee Roastery</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        #sidebar {
            transition: all 0.3s ease-in-out;
            z-index: 1000; 
        }
        #main-content {
            transition: all 0.3s ease-in-out;
        }
        /* Desain Khusus Menu Navigation */
        .nav-link-admin {
            color: #ffffff;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            font-size: 15px;
        }
        /* Warna saat menu disorot (hover) atau sedang aktif */
        .nav-link-admin:hover, .nav-link-admin.active {
            background-color: rgba(255, 255, 255, 0.1); 
            border-left: 4px solid #F6D365; /* Garis aksen kuning */
            color: #ffffff;
        }
        .dropdown-item:hover {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body style="background-color: #F5F6FA; overflow-x: hidden;">

    <div class="d-flex">
        <!-- SIDEBAR (WARNA HITAM) -->
        <div class="position-fixed d-flex flex-column justify-content-between" id="sidebar" style="width: 260px; background-color: #0A0A0A; min-height: 100vh; margin-left: 0;">
            
            <div>
                <!-- LOGO ARUTALA -->
                <div class="d-flex align-items-center p-4 text-white">
                    <div class="bg-white rounded d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                        <i class="bi bi-cup-hot-fill" style="color: #0A0A0A; font-size: 22px;"></i>
                    </div>
                    <h6 class="mb-0 fw-bold">Arutala Coffee<br><small class="fw-normal" style="font-size: 13px;">Roastery</small></h6>
                </div>
                
                <!-- MENU NAVIGASI DINAMIS BERDASARKAN ROLE / URL PATTERN -->
                <ul class="nav flex-column mt-2">
                    @if(request()->is('manager*') || Session::get('role') == 'manager')
                        <!-- 👑 SIDEBAR KHUSUS ROLE MANAGER -->
                        <li class="nav-item">
                            <a class="nav-link-admin {{ request()->is('manager/dashboard') ? 'active' : '' }}" href="/manager/dashboard">
                                <i class="bi bi-house-door-fill"></i> Dashboard Manager
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-admin {{ request()->is('manager/stok') ? 'active' : '' }}" href="/manager/stok">
                                <i class="bi bi-clipboard2-data"></i> Stok Bahan Baku
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-admin {{ request()->is('manager/pengaturan') ? 'active' : '' }}" href="/manager/pengaturan">
                                <i class="bi bi-gear"></i> Pengaturan akun
                            </a>
                        </li>
                    @else
                        <!-- 👨‍💻 SIDEBAR KHUSUS ROLE ADMIN -->
                        <li class="nav-item">
                            <a class="nav-link-admin {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">
                                <i class="bi bi-house-door-fill"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-admin {{ request()->is('pemasukan') ? 'active' : '' }}" href="/pemasukan">
                                <i class="bi bi-database"></i> Pemasukan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-admin {{ request()->is('pengeluaran') ? 'active' : '' }}" href="/pengeluaran">
                                <i class="bi bi-currency-dollar"></i> Pengeluaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-admin {{ request()->is('stok') ? 'active' : '' }}" href="/stok">
                                <i class="bi bi-clipboard2-data"></i> Stok Bahan Baku
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-admin {{ request()->is('pengaturan-akun') ? 'active' : '' }}" href="/pengaturan-akun">
                                <i class="bi bi-gear"></i> Pengaturan akun
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            <!-- WATERMARK DI BAGIAN BAWAH SIDEBAR (Sesuai Screenshot) -->
            <div class="p-3 text-center" style="color: rgba(255,255,255,0.4); font-size: 11px; border-top: 1px solid rgba(255,255,255,0.05);">
                v1.1.0 © 2026 Arutala Tech
            </div>
        </div>

        <!-- MAIN CONTENT CONTAINER -->
        <div class="flex-grow-1" id="main-content" style="margin-left: 260px;">
            
            <!-- TOP NAVBAR (WARNA COKLAT) -->
            <div class="w-100 d-flex align-items-center justify-content-between text-white shadow-sm" style="background-color: #5C3A21; height: 70px; padding: 0 30px;">
                <div>
                    <i class="bi bi-list fs-3" id="toggle-sidebar" style="cursor: pointer;"></i>
                </div>
                
                <!-- MENU PROFIL DROPDOWN -->
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center gap-3 text-decoration-none text-white dropdown-toggle" id="dropdownMenuProfil" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                        <i class="bi bi-person fs-5"></i>
                        <span class="fw-bold" style="font-size: 14px;">
                            {{ Session::get('username') ?? (isset($user) ? $user->nama : 'User Arutala') }}
                        </span>
                        <!-- Deteksi Foto Profil Berbentuk Base64 Gambar atau Fallback UI-Avatar -->
                        <img src="{{ isset($user) && $user->foto_profil ? $user->foto_profil : 'https://ui-avatars.com/api/?name='.urlencode(Session::get('username') ?? 'User').'&background=F6D365&color=0A0A0A' }}" alt="Profile" class="rounded-circle shadow-sm object-fit-cover" width="35" height="35">
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-2" aria-labelledby="dropdownMenuProfil" style="min-width: 230px; border-radius: 10px;">
                        <li class="px-3 py-2 border-bottom mb-2">
                            <div class="d-flex flex-column">
                                <span class="fw-bold text-dark lh-sm" style="font-size: 14px;">
                                    {{ Session::get('username') ?? 'Nama Pengguna' }}
                                </span>
                                <small class="text-muted text-truncate mt-1" style="font-size: 11px; max-width: 200px;">
                                    {{ Session::get('username') ? strtolower(Session::get('username')).'@arutala.com' : 'user@arutala.com' }}
                                </small>
                                <span class="badge bg-light text-dark border align-self-start mt-2 fw-bold" style="font-size: 10px; padding: 5px 8px;">
                                    <i class="bi bi-shield-check text-success me-1"></i> {{ ucfirst(Session::get('role') ?? 'User') }}
                                </span>
                            </div>
                        </li>
                        
                        <li>
                            @if(request()->is('manager*') || Session::get('role') == 'manager')
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded py-2 text-dark" style="font-size: 13px;" href="/manager/dashboard">
                                    <i class="bi bi-speedometer2 text-muted"></i> Dashboard Manager
                                </a>
                            @else
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded py-2 text-dark" style="font-size: 13px;" href="/dashboard">
                                    <i class="bi bi-speedometer2 text-muted"></i> Dashboard Admin
                                </a>
                            @endif
                        </li>
                        <li>
                            @if(request()->is('manager*') || Session::get('role') == 'manager')
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded py-2 text-dark" style="font-size: 13px;" href="/manager/pengaturan">
                                    <i class="bi bi-gear text-muted"></i> Pengaturan Akun
                                </a>
                            @else
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded py-2 text-dark" style="font-size: 13px;" href="/pengaturan-akun">
                                    <i class="bi bi-gear text-muted"></i> Pengaturan Akun
                                </a>
                            @endif
                        </li>
                        
                        <li><hr class="dropdown-divider"></li>
                        
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 rounded py-2 text-danger fw-bold" style="font-size: 13px;" href="/logout" onclick="event.preventDefault(); document.getElementById('navbar-logout-form').submit();">
                                <i class="bi bi-box-arrow-right"></i> Keluar Aplikasi
                            </a>
                            <form id="navbar-logout-form" action="/logout" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- HALAMAN CONTENT UTAMA -->
            <div class="p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const toggleBtn = document.getElementById('toggle-sidebar');
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');

            toggleBtn.addEventListener('click', function() {
                if (sidebar.style.marginLeft === '-260px') {
                    sidebar.style.marginLeft = '0';
                    mainContent.style.marginLeft = '260px';
                } else {
                    sidebar.style.marginLeft = '-260px';
                    mainContent.style.marginLeft = '0';
                }
            });
        });
    </script>
</body>
</html>