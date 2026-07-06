<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth; 
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Memproses pembaruan informasi dasar profil dan foto avatar biner (Base64).
     */
    public function updateProfile(Request $request)
    {
        // 1. Validasi awal untuk data input dasar
        $request->validate([
            'name'          => 'required|string|max:255',
            'username'      => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9_]+$/' // Hanya huruf, angka, dan underscore. Tanpa spasi/strip.
            ],
            'phone'         => 'required|string|max:20', 
            'avatar_base64' => 'nullable|string',
        ], [
            'username.regex' => 'Username tidak boleh menggunakan spasi dan hanya boleh menggunakan huruf, angka, atau underscore (_).',
            'username.required' => 'Kolom username wajib diisi.',
        ]);

        // 2. Ambil Data User Berdasarkan ID Login
        $user = User::query()->find(Auth::id());
        
        if (!$user) {
            return redirect()->back()->with('error', 'Akun pengguna tidak ditemukan.');
        }

        // 🎯 KUNCI KEAMANAN BARU: Jika username yang diketik berbeda dengan di database
        if ($request->input('username') !== $user->username) {
            
            // A. Pastikan input password verifikasi diisi
            if (!$request->filled('password_verification')) {
                return redirect()->back()->withErrors([
                    'password_verification' => 'Konfirmasi password wajib diisi untuk dapat mengubah username akun!'
                ]);
            }

            // B. Cek apakah password verifikasi cocok dengan password Bcrypt di DB
            if (!Hash::check($request->input('password_verification'), $user->password)) {
                return redirect()->back()->withErrors([
                    'password_verification' => 'Password konfirmasi salah! Perubahan username ditolak oleh sistem keamanan.'
                ]);
            }
        }

        // 3. Simpan data ke kolom masing-masing jika validasi lolos
        $user->name = $request->input('name'); 
        $user->username = $request->input('username'); 
        $user->phone = $request->input('phone');

        // 4. Logika Decode Base64 Gambar Cropper.js jika Ada
        if ($request->filled('avatar_base64')) {
            $base64Data = $request->input('avatar_base64');

            if ($base64Data === 'HAPUS') {
                if ($user->foto_profil && Storage::disk('public')->exists('avatars/' . $user->foto_profil)) {
                    Storage::disk('public')->delete('avatars/' . $user->foto_profil);
                }
                $user->foto_profil = null;
            } 
            elseif (Str::contains($base64Data, 'data:image')) {
                list($type, $data) = explode(';', $base64Data);
                list(, $data)      = explode(',', $data);
                $extension         = explode('/', $type)[1];
                $decodedImage      = base64_decode($data);
                
                $fileName = 'avatar_' . $user->id_user . '_' . time() . '.' . $extension;
                Storage::disk('public')->put('avatars/' . $fileName, $decodedImage);

                if ($user->foto_profil && Storage::disk('public')->exists('avatars/' . $user->foto_profil)) {
                    Storage::disk('public')->delete('avatars/' . $user->foto_profil);
                }

                $user->foto_profil = $fileName;
            }
        }

        // 5. Rekam Semua Perubahan Sekaligus ke Database
        $user->save();

        // 6. UPDATE SESSION: Sinkronisasi data topbar & sidebar secara live
        session(['name' => $user->name]);
        session(['username' => $user->username]);

        return redirect()->back()->with('success', 'Informasi profil dan data akun Anda berhasil diperbarui!');
    }

    /**
     * Memproses validasi berlapis dan pembaruan password enkripsi akun.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ], [
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'new_password.min' => 'Password baru minimal harus 6 karakter.'
        ]);

        $user = User::query()->find(Auth::id());

        if (!$user) {
            return redirect()->back()->with('error', 'Akun pengguna tidak ditemukan.');
        }

        if (!Hash::check($request->input('old_password'), $user->password)) {
            return redirect()->back()->withErrors(['old_password' => 'Password saat ini yang Anda masukkan salah.']);
        }

        $user->password = Hash::make($request->input('new_password'));
        $user->save();

        return redirect()->back()->with('success', 'Kata sandi keamanan akun Anda berhasil diperbarui!');
    }
}