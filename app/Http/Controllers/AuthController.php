<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    /**
     * Memproses otentikasi masuk pengguna Arutala Coffee (Multi-Role)
     */
    public function prosesLogin(Request $request)
    {
        // 1. Validasi input aman dari form login
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // 2. Jalankan login menggunakan sistem keamanan resmi Laravel Auth Guard
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();

            // Tetap simpan session kustom lama kamu agar halaman blade lain tidak error
            Session::put('username', $user->username);
            Session::put('role', $user->role);

            // 3. Pengalihan rute secara otomatis berdasarkan Role/Jabatan
            $roleUser = strtolower($user->role ?? '');

            if ($roleUser === 'admin') {
                return redirect()->intended('/dashboard');
            } elseif ($roleUser === 'manager') {
                return redirect()->intended('/manager/dashboard');
            }
        }

        // Jika data tidak cocok / gagal login
        return back()->with('error', 'Username atau password salah!');
    }

    /**
     * Memproses keluar aplikasi secara aman
     */
    public function logout(Request $request)
    {
        // Bersihkan session kustom
        $request->session()->forget('username');
        $request->session()->forget('role');

        // Bersihkan sistem autentikasi Laravel
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->to('/');
    }
}