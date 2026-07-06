<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\BarangKeluar;
use App\Models\Stok;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;   
use Illuminate\Support\Facades\Hash; 

class AdminController extends Controller
{
    // 1. DASHBOARD ADMIN
    public function halamanDashboard(Request $request)
    {
        $filter = $request->get('filter', 'bulanan');
        $dateInput = $request->get('date', Carbon::now()->format('Y-m-d'));
        $carbonDate = Carbon::parse($dateInput);

        // Inisialisasi Query dasar untuk Pemasukan dan Pengeluaran Kasir
        $pemasukanQuery = DB::table('pemasukans');
        $pengeluaranQuery = DB::table('pengeluarans');

        // Sinkronisasi filter waktu agar kartu atas bergerak interaktif
        if ($filter == 'harian') {
            $pemasukanQuery->whereDate('tanggal', $carbonDate->format('Y-m-d'));
            $pengeluaranQuery->whereDate('tanggal', $carbonDate->format('Y-m-d'));
        } elseif ($filter == 'bulanan') {
            $pemasukanQuery->whereMonth('tanggal', $carbonDate->month)->whereYear('tanggal', $carbonDate->year);
            $pengeluaranQuery->whereMonth('tanggal', $carbonDate->month)->whereYear('tanggal', $carbonDate->year);
        } elseif ($filter == 'tahunan') {
            $pemasukanQuery->whereYear('tanggal', $carbonDate->year);
            $pengeluaranQuery->whereYear('tanggal', $carbonDate->year);
        }

        // 📊 [KARTU 1 & 2] Rumus Pemasukan Periode & Rata-Rata Per Transaksi
        $total_pemasukan = (clone $pemasukanQuery)->sum('total');
        $total_transaksi_pemasukan = (clone $pemasukanQuery)->count();
        $rata_rata = $total_transaksi_pemasukan > 0 ? ($total_pemasukan / $total_transaksi_pemasukan) : 0;

        // 📊 [KARTU 3 & 4] Rumus Pengeluaran Periode & Total Kuantitas Item yang dibeli
        $total_pengeluaran = (clone $pengeluaranQuery)->sum('total');
        $total_item_dibeli = (clone $pengeluaranQuery)->sum('jumlah');

        // 📦 Master Data Stok Utama Gudang (Bagian Bawah Dashboard)
        $stok_saat_ini = Stok::orderBy('nama_barang', 'asc')->get();

        return view('admin.dashboard', compact(
            'total_pemasukan', 'rata_rata', 'total_pengeluaran', 'total_item_dibeli',
            'stok_saat_ini', 'filter', 'dateInput'
        ));
    }

    // 2. FUNGSI HALAMAN PEMASUKAN ADMIN
    public function halamanPemasukanAdmin(Request $request)
    {
        $filter = $request->get('filter', 'bulanan');
        $dateInput = $request->get('date', Carbon::now()->format('Y-m-d'));
        $carbonDate = Carbon::parse($dateInput);

        $pemasukanQuery = DB::table('pemasukans')->whereIn('kategori', ['Minuman', 'Makanan']);

        if ($filter == 'harian') {
            $pemasukanQuery->whereDate('tanggal', $carbonDate->format('Y-m-d'));
        } elseif ($filter == 'bulanan') {
            $pemasukanQuery->whereMonth('tanggal', $carbonDate->month)->whereYear('tanggal', $carbonDate->year);
        } elseif ($filter == 'tahunan') {
            $pemasukanQuery->whereYear('tanggal', $carbonDate->year);
        }

        $daftar_pemasukan = $pemasukanQuery->orderBy('tanggal', 'desc')->get();
        $total_pemasukan = (clone $pemasukanQuery)->sum('total');
        $total_transaksi = (clone $pemasukanQuery)->count();
        $rata_rata = $total_transaksi > 0 ? ($total_pemasukan / $total_transaksi) : 0;

        $kategori_minuman = (clone $pemasukanQuery)->where('kategori', 'Minuman')->sum('total');
        $kategori_makanan = (clone $pemasukanQuery)->where('kategori', 'Makanan')->sum('total');

        $tren_pemasukan = (clone $pemasukanQuery)
            ->select(DB::raw('DATE(tanggal) as tgl'), DB::raw('SUM(total) as total_omzet'))
            ->groupBy(DB::raw('DATE(tanggal)'))
            ->orderBy('tgl', 'asc')
            ->take(7)
            ->get();

        $chartLabels = [];
        $chartData = [];
        foreach ($tren_pemasukan as $row) {
            $chartLabels[] = Carbon::parse($row->tgl)->format('d M');
            $chartData[] = (int) $row->total_omzet;
        }

        if (empty($chartLabels)) {
            $chartLabels = [Carbon::parse($dateInput)->format('d M')];
            $chartData = [0];
        }

        return view('admin.pemasukan', compact(
            'daftar_pemasukan', 'total_pemasukan', 'rata_rata', 'filter', 'dateInput',
            'kategori_minuman', 'kategori_makanan', 'chartLabels', 'chartData'
        ));
    }

    // 3. FUNGSI HALAMAN PENGELUARAN ADMIN
    public function halamanPengeluaranAdmin(Request $request)
    {
        $filter = $request->get('filter', 'bulanan');
        $dateInput = $request->get('date', Carbon::now()->format('Y-m-d'));
        $carbonDate = Carbon::parse($dateInput);

        $pengeluaranQuery = DB::table('pengeluarans');

        if ($filter == 'harian') {
            $pengeluaranQuery->whereDate('tanggal', $carbonDate->format('Y-m-d'));
        } elseif ($filter == 'bulanan') {
            $pengeluaranQuery->whereMonth('tanggal', $carbonDate->month)->whereYear('tanggal', $carbonDate->year);
        } elseif ($filter == 'tahunan') {
            $pengeluaranQuery->whereYear('tanggal', $carbonDate->year);
        }

        $daftar_pengeluaran = $pengeluaranQuery->orderBy('tanggal', 'desc')->get();

        $total_pengeluaran = (clone $pengeluaranQuery)->sum('total');
        $total_transaksi = (clone $pengeluaranQuery)->count();
        $total_item_dibeli = (clone $pengeluaranQuery)->sum('jumlah');
        
        $hariDalamPeriode = $filter == 'bulanan' ? $carbonDate->daysInMonth : ($filter == 'tahunan' ? 365 : 1);
        $rata_rata = $hariDalamPeriode > 0 ? ($total_pengeluaran / $hariDalamPeriode) : 0;

        $cat_kopi = (clone $pengeluaranQuery)->where('kategori', 'Biji Kopi')->sum('total');
        $cat_susu = (clone $pengeluaranQuery)->where('kategori', 'Susu')->sum('total');
        $cat_pack = (clone $pengeluaranQuery)->where('kategori', 'Packaging')->sum('total');
        $cat_pastry = (clone $pengeluaranQuery)->where('kategori', 'Bahan Pastry')->sum('total');

        $tren_pengeluaran = (clone $pengeluaranQuery)
            ->select(DB::raw('DATE(tanggal) as tgl'), DB::raw('SUM(total) as total_dana'))
            ->groupBy(DB::raw('DATE(tanggal)'))
            ->orderBy('tgl', 'asc')
            ->take(7)
            ->get();

        $chartLabels = []; $chartData = [];
        foreach ($tren_pengeluaran as $row) {
            $chartLabels[] = Carbon::parse($row->tgl)->format('d M');
            $chartData[] = (int) $row->total_dana;
        }

        if (empty($chartLabels)) {
            $chartLabels = [Carbon::parse($dateInput)->format('d M')];
            $chartData = [0];
        }

        $stok_saat_ini = \App\Models\Stok::orderBy('nama_barang', 'asc')->get();

        return view('admin.pengeluaran', compact(
            'daftar_pengeluaran', 'total_pengeluaran', 'rata_rata', 'total_transaksi', 'total_item_dibeli',
            'filter', 'dateInput', 'cat_kopi', 'cat_susu', 'cat_pack', 'cat_pastry', 'chartLabels', 'chartData', 'stok_saat_ini'
        ));
    }

    // 4. FUNGSI UNTUK HALAMAN STOK
    public function halamanStok(Request $request)
    {
        $filter = $request->get('filter', 'bulanan');
        $dateInput = $request->get('date', Carbon::now()->format('Y-m-d'));
        $carbonDate = Carbon::parse($dateInput);

        $masukQuery = DB::table('pengeluarans');
        $keluarQuery = BarangKeluar::query();

        if ($filter == 'harian') {
            $masukQuery->whereDate('tanggal', $carbonDate->format('Y-m-d'));
            $keluarQuery->whereDate('tanggal', $carbonDate->format('Y-m-d'));
        } elseif ($filter == 'bulanan') {
            $masukQuery->whereMonth('tanggal', $carbonDate->month)->whereYear('tanggal', $carbonDate->year);
            $keluarQuery->whereMonth('tanggal', $carbonDate->month)->whereYear('tanggal', $carbonDate->year);
        } elseif ($filter == 'tahunan') {
            $masukQuery->whereYear('tanggal', $carbonDate->year);
            $keluarQuery->whereYear('tanggal', $carbonDate->year);
        }

        $barang_masuk = $masukQuery->orderBy('created_at', 'desc')->get();
        $barang_keluar = $keluarQuery->orderBy('created_at', 'desc')->get();
        $stok_saat_ini = Stok::orderBy('nama_barang', 'asc')->get();

        $total_masuk = $masukQuery->sum('jumlah'); 
        $total_keluar = $keluarQuery->sum('jumlah'); 
        $total_stok = Stok::count(); 
        $stok_menipis = Stok::where('status', 'Menipis')->count(); 

        return view('admin.stok', compact(
            'barang_masuk', 'barang_keluar', 'stok_saat_ini', 'total_masuk', 
            'total_keluar', 'total_stok', 'stok_menipis', 'filter', 'dateInput'
        ));
    }
    
    // 5. SIMPAN BARANG MASUK (🎯 REVISI TOTAL SINKRONISASI DATABASE 1.10)
    public function simpanBarangMasuk(Request $request) {
        $masukLama = DB::table('pengeluarans')->where('nama_bahan', $request->nama_bahan)->first();
        
        // Hitung harga satuan secara otomatis (Total Harga dibagi Jumlah)
        $harga_satuan = $request->jumlah > 0 ? ($request->total_harga / $request->jumlah) : 0;

        if ($masukLama) {
            DB::table('pengeluarans')->where('id', $masukLama->id)->update([
                'jumlah' => $masukLama->jumlah + $request->jumlah, 
                'harga_satuan' => $harga_satuan,
                'total' => $masukLama->total + $request->total_harga,
                'updated_at' => Carbon::now()
            ]);
        } else {
            // 🎯 KUNCI UTAMA: Memasukkan semua kolom yang berstatus NOT NULL di Database1.10.jpg
            DB::table('pengeluarans')->insert([
                'tanggal' => Carbon::now(),
                'nama_bahan' => $request->nama_bahan, 
                'kategori' => $request->kategori ?? 'Bahan Baku', 
                'jumlah' => $request->jumlah, 
                'satuan' => $request->satuan ?? 'Kg',
                'harga_satuan' => $harga_satuan, // 🔍 WAJIB DIISI (Tak Ternilai: Tidak)
                'total' => $request->total_harga, // 🔍 WAJIB DIISI (Tak Ternilai: Tidak)
                'supplier' => $request->supplier ?? 'Supplier Umum',
                'metode_pembayaran' => $request->metode_pembayaran ?? 'Cash', // 🔍 WAJIB DIISI (Tak Ternilai: Tidak)
                'keterangan' => $request->keterangan ?? 'Input barang masuk via gudang',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
        
        // Sinkronisasi data ke Master Stok Gudang
        $stok = Stok::where('nama_barang', $request->nama_bahan)->first();
        $stok ? $stok->increment('stok_tersedia', $request->jumlah) : Stok::create([
            'nama_barang' => $request->nama_bahan, 
            'kategori' => $request->kategori ?? 'Bahan Baku', 
            'stok_tersedia' => $request->jumlah,
            'satuan' => $request->satuan ?? 'Kg',
            'status' => $request->jumlah > 5 ? 'Aman' : 'Menipis'
        ]);
        
        return back()->with('success', 'Barang masuk berhasil disimpan dan otomatis sinkron ke laporan keuangan!');
    }

    // 6. FUNGSI SIMPAN BARANG KELUAR
    public function simpanBarangKeluar(Request $request)
    {
        $stok = Stok::where('nama_barang', $request->nama_bahan)->first();
        
        if (!$stok) {
            return back()->with('error', 'Gagal! Barang tidak ditemukan.');
        }

        if ($stok->stok_tersedia < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        BarangKeluar::create([
            'tanggal' => Carbon::now(),
            'nama_bahan' => $request->nama_bahan,
            'kategori' => $request->kategori, 
            'jumlah' => $request->jumlah,
            'satuan' => $request->satuan ?? $stok->satuan,
            'total' => 0 
        ]);

        $stok->stok_tersedia -= $request->jumlah;
        $stok->status = ($stok->stok_tersedia > 5) ? 'Aman' : 'Menipis';
        $stok->save();

        return back()->with('success', 'Barang keluar berhasil dicatat ke inventory!');
    }

    // 7. FUNGSI UPDATE MASTER STOK LENGKAP
    public function updateStok(Request $request, $id)
    {
        $stok = Stok::findOrFail($id);
        $stok->update([
            'nama_barang' => $request->nama_barang,
            'kategori'    => $request->kategori,
            'stok_tersedia'=> $request->stok_tersedia,
            'satuan'      => $request->satuan,
            'status'      => ($request->stok_tersedia > 5) ? 'Aman' : 'Menipis'
        ]);
        return back()->with('success', 'Data Master Stok berhasil diperbarui!');
    }

    // 8. FUNGSI HAPUS MASTER STOK
    public function hapusStok($id)
    {
        $stok = Stok::findOrFail($id);
        $stok->delete();
        return back()->with('success', 'Data Master Stok berhasil dihapus!');
    }

    // 9. UPDATE BARANG MASUK
    public function updateBarangMasuk(Request $request, $id)
    {
        $masuk = DB::table('pengeluarans')->where('id', $id)->first();
        $stok = Stok::where('nama_barang', $masuk->nama_bahan)->first();
        if ($stok) {
            $stok->stok_tersedia = ($stok->stok_tersedia - $masuk->jumlah) + $request->jumlah;
            $stok->status = ($stok->stok_tersedia > 5) ? 'Aman' : 'Menipis';
            $stok->save();
        }
        
        DB::table('pengeluarans')->where('id', $id)->update([
            'nama_bahan' => $request->nama_bahan,
            'jumlah' => $request->jumlah,
            'satuan' => $request->satuan,
            'supplier' => $request->supplier,
            'harga_satuan' => $request->jumlah > 0 ? ($request->total_harga / $request->jumlah) : 0,
            'total' => $request->total_harga, 
            'updated_at' => Carbon::now()
        ]);
        return back()->with('success', 'Riwayat barang masuk berhasil diubah!');
    }

    // 10. HAPUS BARANG MASUK
    public function hapusBarangMasuk($id)
    {
        $masuk = DB::table('pengeluarans')->where('id', $id)->first();
        $stok = Stok::where('nama_barang', $masuk->nama_bahan)->first();
        if ($stok) {
            $stok->stok_tersedia -= $masuk->jumlah;
            $stok->status = ($stok->stok_tersedia > 5) ? 'Aman' : 'Menipis';
            $stok->save();
        }
        DB::table('pengeluarans')->where('id', $id)->delete();
        return back()->with('success', 'Riwayat barang masuk berhasil dihapus!');
    }

    // 11. UPDATE BARANG KELUAR
    public function updateBarangKeluar(Request $request, $id)
    {
        $keluar = BarangKeluar::findOrFail($id);
        $stok = Stok::where('nama_barang', $keluar->nama_bahan)->first();
        
        if ($stok) {
            $simulasi_stok = ($stok->stok_tersedia + $keluar->jumlah) - $request->jumlah;
            if ($simulasi_stok < 0) {
                return back()->with('error', 'Perubahan gagal! Stok tidak mencukupi.');
            }
            $stok->stok_tersedia = $simulasi_stok;
            $stok->status = ($stok->stok_tersedia > 5) ? 'Aman' : 'Menipis';
            $stok->save();
        }
        
        $keluar->update([
            'jumlah' => $request->jumlah,
            'satuan' => $request->satuan,
            'kategori' => $request->kategori, 
            'total' => 0, 
        ]);
        return back()->with('success', 'Riwayat barang keluar berhasil diubah!');
    }

    // 12. HAPUS BARANG KELUAR
    public function hapusBarangKeluar($id)
    {
        $keluar = BarangKeluar::findOrFail($id);
        $stok = Stok::where('nama_barang', $keluar->nama_bahan)->first();
        if ($stok) {
            $stok->stok_tersedia += $keluar->jumlah;
            $stok->status = ($stok->stok_tersedia > 5) ? 'Aman' : 'Menipis';
            $stok->save();
        }
        $keluar->delete();
        return back()->with('success', 'Riwayat barang keluar berhasil dihapus!');
    }

    // 13. DASHBOARD MANAGER
    public function halamanManagerDashboard(Request $request)
    {
        $username_aktif = session('username');
        $user = DB::table('users')->where('username', $username_aktif)->first(); 

        $filter = $request->get('filter', 'bulanan');
        $dateInput = $request->get('date', Carbon::now()->format('Y-m-d'));
        $carbonDate = Carbon::parse($dateInput);

        $pemasukanQuery = DB::table('pemasukans');
        $pengeluaranQuery = DB::table('pengeluarans');

        if ($filter == 'harian') {
            $pemasukanQuery->whereDate('tanggal', $carbonDate->format('Y-m-d'));
            $pengeluaranQuery->whereDate('tanggal', $carbonDate->format('Y-m-d'));
        } elseif ($filter == 'bulanan') {
            $pemasukanQuery->whereMonth('tanggal', $carbonDate->month)->whereYear('tanggal', $carbonDate->year);
            $pengeluaranQuery->whereMonth('tanggal', $carbonDate->month)->whereYear('tanggal', $carbonDate->year);
        } elseif ($filter == 'tahunan') {
            $pemasukanQuery->whereYear('tanggal', $carbonDate->year);
            $pengeluaranQuery->whereYear('tanggal', $carbonDate->year);
        }

        $total_pemasukan = (clone $pemasukanQuery)->sum('total');
        $total_pengeluaran = (clone $pengeluaranQuery)->sum('total');
        $total_pesanan = (clone $pemasukanQuery)->count(); 

        $dataMasuk = (clone $pemasukanQuery)->get()->map(function($item) {
            return [
                'id' => $item->id,
                'tanggal_raw' => $item->tanggal,
                'tanggal' => Carbon::parse($item->tanggal)->format('d/m/Y'),
                'jenis' => 'Masuk',
                'kategori' => $item->kategori ?? 'Penjualan Kopi',
                'masuk' => $item->total,
                'keluar' => 0,
                'keterangan' => $item->produk ?? 'Pendapatan Toko'
            ];
        });

        $dataKeluar = (clone $pengeluaranQuery)->get()->map(function($item) {
            return [
                'id' => $item->id,
                'tanggal_raw' => $item->tanggal,
                'tanggal' => Carbon::parse($item->tanggal)->format('d/m/Y'),
                'jenis' => 'Keluar',
                'kategori' => $item->nama_bahan ?? 'Bahan Baku',
                'masuk' => 0,
                'keluar' => $item->total,
                'keterangan' => isset($item->supplier) ? 'Pembelian dari ' . $item->supplier : 'Pengeluaran Toko'
            ];
        });

        $allTransaksi = $dataMasuk->concat($dataKeluar)->sortByDesc('tanggal_raw')->values();
        $stok_menipis = Stok::where('status', 'Menipis')->get();

        return view('manager.dashboard', compact(
            'total_pemasukan', 'total_pengeluaran', 'total_pesanan', 
            'allTransaksi', 'stok_menipis', 'filter', 'dateInput', 'user'
        ));
    }

    // 14. MONITORING STOK INTERAKTIF MANAGER
    public function halamanManagerStok(Request $request)
    {
        $username_aktif = session('username');
        $user = DB::table('users')->where('username', $username_aktif)->first(); 

        $filter = $request->get('filter', 'bulanan');
        $dateInput = $request->get('date', Carbon::now()->format('Y-m-d'));
        $carbonDate = Carbon::parse($dateInput);

        $masukQuery = DB::table('pengeluarans');
        $keluarQuery = BarangKeluar::query();

        if ($filter == 'harian') {
            $masukQuery->whereDate('tanggal', $carbonDate->format('Y-m-d'));
            $keluarQuery->whereDate('tanggal', $carbonDate->format('Y-m-d'));
        } elseif ($filter == 'bulanan') {
            $masukQuery->whereMonth('tanggal', $carbonDate->month)->whereYear('tanggal', $carbonDate->year);
            $keluarQuery->whereMonth('tanggal', $carbonDate->month)->whereYear('tanggal', $carbonDate->year);
        } elseif ($filter == 'tahunan') {
            $masukQuery->whereYear('tanggal', $carbonDate->year);
            $keluarQuery->whereYear('tanggal', $carbonDate->year);
        }

        $riwayat_masuk = (clone $masukQuery)->orderBy('created_at', 'desc')->get();
        $riwayat_keluar = (clone $keluarQuery)->orderBy('created_at', 'desc')->get();
        $stok_gudang = Stok::orderBy('nama_barang', 'asc')->get();

        $total_dana_masuk_stok = (clone $masukQuery)->sum('total'); 
        $frekuensi_keluar = (clone $keluarQuery)->count(); 
        $total_macam_bahan = Stok::count(); 
        $stok_kritis = Stok::where('status', 'Menipis')->count(); 

        return view('manager.stok', compact(
            'riwayat_masuk', 'riwayat_keluar', 'stok_gudang', 'total_dana_masuk_stok', 
            'frekuensi_keluar', 'total_macam_bahan', 'stok_kritis', 'filter', 'dateInput', 'user'
        ));
    }

    // 15. PENGATURAN AKUN MANAGER
    public function halamanManagerPengaturan()
    {
        $username_aktif = session('username');
        $user = DB::table('users')->where('username', $username_aktif)->first();

        return view('manager.pengaturan', compact('user'));
    }

    // 16. PROCESS UPDATE PASSWORD
    public function updateManagerPengaturan(Request $request)
    {
        $username_aktif = session('username');
        $user = DB::table('users')->where('username', $username_aktif)->first();

        if (!$request->password_lama || !$request->password_baru || !$request->konfirmasi_password) {
            return back()->with('error', 'Semua kolom password wajib diisi!');
        }

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->with('error', 'Password lama yang Anda masukkan salah!');
        }

        if ($request->password_baru !== $request->konfirmasi_password) {
            return back()->with('error', 'Konfirmasi password baru tidak cocok!');
        }

        if (strlen($request->password_baru) < 6) {
            return back()->with('error', 'Password baru minimal harus 6 karakter!');
        }

        DB::table('users')->where('username', $username_aktif)->update([
            'password' => Hash::make($request->password_baru),
            'updated_at' => Carbon::now()
        ]);

        return back()->with('success', 'Password akun Anda berhasil diperbarui!');
    }

    // 17. UPDATE FOTO PROFIL MANAGER
    public function updateManagerProfil(Request $request)
    {
        $username_aktif = session('username');

        if (!$username_aktif) {
            return redirect('/')->with('error', 'Sesi Anda telah berakhir. Silakan masuk kembali.');
        }

        $foto_b64 = $request->input('cropped_image_data');
        
        $updateData = [
            'updated_at' => Carbon::now()
        ];

        if ($foto_b64 === 'HAPUS') {
            $updateData['foto_profil'] = null;
        } 
        elseif ($foto_b64 && str_contains($foto_b64, 'data:image')) {
            $updateData['foto_profil'] = $foto_b64;
        }

        DB::table('users')->where('username', $username_aktif)->update($updateData);

        return back()->with('success', 'Foto dan data profil Anda berhasil disimpan permanen!');
    }

    // 18. FUNGSI SIMPAN DATA PEMASUKAN KASIR
    public function simpanPemasukan(Request $request)
    {
        $request->validate([
            'produk' => 'required|string|max:255',
            'kategori' => 'required|string',
            'jumlah_terjual' => 'required|integer|min:1',
            'harga_satuan' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|string',
        ]);

        $total = $request->jumlah_terjual * $request->harga_satuan;

        DB::table('pemasukans')->insert([
            'tanggal' => Carbon::now(), 
            'produk' => $request->produk,
            'kategori' => $request->kategori,
            'jumlah_terjual' => $request->jumlah_terjual,
            'harga_satuan' => $request->harga_satuan,
            'total' => $total,
            'metode_pembayaran' => $request->metode_pembayaran,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        return back()->with('success', 'Transaksi pemasukan kasir berhasil direkam!');
    }

    // 19. FUNGSI SIMPAN PENGELUARAN INTEGRATED STOCK
    public function simpanPengeluaran(Request $request)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'kategori' => 'required|string',
            'jumlah' => 'required|numeric|min:1',
            'satuan' => 'required|string',
            'harga_satuan' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|string',
        ]);

        $total_harga = $request->jumlah * $request->harga_satuan;

        DB::transaction(function () use ($request, $total_harga) {
            
            DB::table('pengeluarans')->insert([
                'tanggal' => Carbon::now(),
                'nama_bahan' => $request->nama_bahan, 
                'kategori' => $request->kategori,
                'jumlah' => $request->jumlah,
                'satuan' => $request->satuan,
                'harga_satuan' => $request->harga_satuan,
                'total' => $total_harga,
                'metode_pembayaran' => $request->metode_pembayaran,
                'supplier' => $request->supplier ?? 'Supplier Umum Arutala',
                'keterangan' => $request->keterangan ?? 'Pembelian operasional kedai',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

            $stokSistem = Stok::where('nama_barang', $request->nama_bahan)->first();
            if ($stokSistem) {
                $stokBaru = $stokSistem->stok_tersedia + $request->jumlah;
                $stokSistem->update([
                    'stok_tersedia' => $stokBaru,
                    'status' => $stokBaru > 5 ? 'Aman' : 'Menipis',
                    'updated_at' => Carbon::now()
                ]);
            } else {
                Stok::create([
                    'nama_barang' => $request->nama_bahan,
                    'kategori' => 'Bahan Baku',
                    'stok_tersedia' => $request->jumlah,
                    'satuan' => $request->satuan,
                    'status' => $request->jumlah > 5 ? 'Aman' : 'Menipis',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);
            }
        });

        return redirect('/admin/pengeluaran')->with('success', 'Pengeluaran berhasil dicatat & Stok otomatis masuk ke Gudang Bahan Baku!');
    }

    // ==========================================================
    // 🎯 INTEGRASI BARU: FITUR INTERAKTIF PENGATURAN AKUN ADMIN
    // ==========================================================

    public function halamanAdminPengaturan()
    {
        $username_aktif = session('username');
        $user = DB::table('users')->where('username', $username_aktif)->first();

        if (!$user) {
            return redirect('/')->with('error', 'Silakan login kembali.');
        }

        return view('admin.pengaturan', compact('user'));
    }

    // 1. Proses Perbarui Data Profil Admin (🎯 REVISI: DISINKRONKAN KE NAMED ROUTES)
    public function updateAdminProfileData(Request $request)
    {
        $username_aktif = session('username');
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
        ]);

        $user = DB::table('users')->where('username', $username_aktif)->first();

        if ($request->username !== $username_aktif) {
            if (!$request->current_password_for_username || !Hash::check($request->current_password_for_username, $user->password)) {
                return redirect()->route('admin.pengaturan')->with('error', 'Konfirmasi password saat ini salah!');
            }
        }

        DB::table('users')->where('username', $username_aktif)->update([
            'name' => $request->name,
            'username' => $request->username,
            'phone' => $request->whatsapp,
            'updated_at' => Carbon::now()
        ]);

        session(['username' => $request->username]);
        return redirect()->route('admin.pengaturan')->with('success', 'Data profil Admin berhasil diperbarui!');
    }

    // 2. Proses Perbarui Password Admin (🎯 REVISI: DISINKRONKAN KE NAMED ROUTES)
    public function updateAdminPasswordData(Request $request)
    {
        $username_aktif = session('username');
        $user = DB::table('users')->where('username', $username_aktif)->first();

        if (!Hash::check($request->password_lama, $user->password)) {
            return redirect()->route('admin.pengaturan')->with('error', 'Password lama salah!');
        }

        if ($request->password_baru !== $request->konfirmasi_password) {
            return redirect()->route('admin.pengaturan')->with('error', 'Konfirmasi password baru tidak cocok!');
        }

        DB::table('users')->where('username', $username_aktif)->update([
            'password' => Hash::make($request->password_baru),
            'updated_at' => Carbon::now()
        ]);

        return redirect()->route('admin.pengaturan')->with('success', 'Password Akun Admin berhasil diubah!');
    }

    // 3. Proses Simpan / Hapus Foto Profil Admin (🎯 REVISI: DISINKRONKAN KE NAMED ROUTES)
    public function updateAdminProfilFoto(Request $request)
    {
        $username_aktif = session('username');
        $foto_b64 = $request->input('cropped_image_data');
        $updateData = ['updated_at' => Carbon::now()];

        if ($foto_b64 === 'HAPUS') {
            $updateData['foto_profil'] = null;
        } elseif ($foto_b64) {
            $updateData['foto_profil'] = $foto_b64;
        } else {
            return redirect()->route('admin.pengaturan')->with('error', 'Gagal memproses data gambar!');
        }

        DB::table('users')->where('username', $username_aktif)->update($updateData);
        return redirect()->route('admin.pengaturan')->with('success', 'Foto profil Admin berhasil diperbarui!');
    }
}