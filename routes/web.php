<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController; 

// 1. RUTE OTENTIKASI (LOGIN & LOGOUT)

Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/proses-login', [AuthController::class, 'prosesLogin']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/logout', [AuthController::class, 'logout']);


// 2. RUTE HAK AKSES: ADMINISTRATOR (ADMIN)

Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // Rute Halaman Dashboard, Stok, Keuangan
    Route::get('/dashboard', [AdminController::class, 'halamanDashboard'])->name('admin.dashboard');
    Route::get('/stok', [AdminController::class, 'halamanStok'])->name('admin.stok');
    Route::get('/pemasukan', [AdminController::class, 'halamanPemasukanAdmin'])->name('admin.pemasukan');
    Route::get('/pengeluaran', [AdminController::class, 'halamanPengeluaranAdmin'])->name('admin.pengeluaran');
    
    // 🎯 RUTE HALAMAN PENGATURAN ADMIN (Menggunakan Named Routes)
    Route::get('/pengaturan', [AdminController::class, 'halamanAdminPengaturan'])->name('admin.pengaturan');
    Route::get('/pengaturan-akun', [AdminController::class, 'halamanAdminPengaturan']);

    // Rute Aksi Post Pengaturan Akun Admin
    Route::post('/pengaturan/profil', [AdminController::class, 'updateAdminProfileData'])->name('admin.profile.update');
    Route::post('/pengaturan/password', [AdminController::class, 'updateAdminPasswordData'])->name('admin.password.update');
    Route::post('/pengaturan/foto', [AdminController::class, 'updateAdminProfilFoto'])->name('admin.foto.update');
});


// ==========================================================
// 3. RUTE ADMIN - VERSI POLOS/FALLBACK (PENGAMAN FORM & SIDEBAR)
// ==========================================================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'halamanDashboard']);
    Route::get('/stok', [AdminController::class, 'halamanStok']);
    Route::get('/pemasukan', [AdminController::class, 'halamanPemasukanAdmin']);
    Route::get('/pengeluaran', [AdminController::class, 'halamanPengeluaranAdmin']);
    
    // Halaman Pengaturan Versi Polos (Menjamin kecocokan URL browser kamu)
    Route::get('/pengaturan', [AdminController::class, 'halamanAdminPengaturan']);
    Route::get('/pengaturan-akun', [AdminController::class, 'halamanAdminPengaturan']);
    
    // KUNCI AMAN: Aksi Form Versi Polos (Sesuai action="/pengaturan-akun/..." di Blade)
    Route::post('/pengaturan-akun/profil', [AdminController::class, 'updateAdminProfileData']);
    Route::post('/pengaturan-akun/password', [AdminController::class, 'updateAdminPasswordData']);
    Route::post('/pengaturan-akun/foto', [AdminController::class, 'updateAdminProfilFoto']);
});


// ==========================================================
// 4. RUTE HAK AKSES: MANAGER (PROTECTED BY AUTH)
// ==========================================================
Route::middleware(['auth'])->prefix('manager')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'halamanManagerDashboard'])->name('manager.dashboard');
    Route::get('/stok', [AdminController::class, 'halamanManagerStok'])->name('manager.stok'); 
    Route::get('/pengaturan', [AdminController::class, 'halamanManagerPengaturan'])->name('manager.pengaturan');
    
    Route::post('/pengaturan/update', [ProfileController::class, 'updateProfile'])->name('manager.profile.update');
    Route::post('/password/update', [ProfileController::class, 'updatePassword'])->name('manager.password.update');
});


// ==========================================================
// 5. RUTE PROSES DATA & CRUD GUDANG GLOBAL (ADMIN)
// ==========================================================
Route::middleware(['auth'])->group(function () {
    Route::post('/simpan-pemasukan', [AdminController::class, 'simpanPemasukan']);
    Route::post('/simpan-pengeluaran', [AdminController::class, 'simpanPengeluaran']);
    Route::post('/simpan-barang-masuk', [AdminController::class, 'simpanBarangMasuk']);
    Route::post('/simpan-barang-keluar', [AdminController::class, 'simpanBarangKeluar']);

    // Manajemen CRUD data riwayat Barang Masuk
    Route::post('/barang-masuk/update/{id}', [AdminController::class, 'updateBarangMasuk']);
    Route::get('/barang-masuk/delete/{id}', [AdminController::class, 'hapusBarangMasuk']);

    // Manajemen CRUD data riwayat Barang Keluar
    Route::post('/barang-keluar/update/{id}', [AdminController::class, 'updateBarangKeluar']);
    Route::get('/barang-keluar/delete/{id}', [AdminController::class, 'hapusBarangKeluar']);

    // Manajemen CRUD tabel Master Stok gudang fisik
    Route::post('/stok/update/{id}', [AdminController::class, 'updateStok']);
    Route::get('/stok/delete/{id}', [AdminController::class, 'hapusStok']);
});