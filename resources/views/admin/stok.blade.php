@extends('layouts.app')

@section('title', 'Stok Bahan Baku')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="/stok" method="GET" id="formFilterWaktu">
        <input type="hidden" name="filter" id="inputTipeFilter" value="{{ $filter }}">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold m-0">Stok Bahan Baku, Bahan Masuk & Bahan Keluar (Admin)</h3>
            <div class="d-flex gap-2">
                <div class="btn-group shadow-sm">
                    <button type="button" onclick="ubahFilterWaktu('harian')" class="btn {{ $filter == 'harian' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Harian</button>
                    <button type="button" onclick="ubahFilterWaktu('bulanan')" class="btn {{ $filter == 'bulanan' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Bulanan</button>
                    <button type="button" onclick="ubahFilterWaktu('tahunan')" class="btn {{ $filter == 'tahunan' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Tahunan</button>
                </div>
                <div class="input-group shadow-sm" style="width: auto;">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-calendar"></i></span>
                    <input type="date" name="date" value="{{ $dateInput }}" onchange="document.getElementById('formFilterWaktu').submit()" class="form-control border-start-0 ps-0 fw-bold" style="cursor: pointer;">
                </div>
            </div>
        </div>
    </form>

    <!-- CARD RINGKASAN ATAS (SUDAH DIPERBAIKI SINKRON & RAPI) -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card summary-card p-3 text-center h-100 justify-content-center shadow-sm border-0">
                <div class="d-flex justify-content-center align-items-center mb-2">
                    <i class="bi bi-box-arrow-in-down text-success fs-5 me-2"></i>
                    <span class="text-muted fw-bold" style="font-size: 14px;">Total Barang Masuk</span>
                </div>
                <h4 class="fw-bold mt-2 text-success">{{ $total_masuk }} Unit/Kg</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card p-3 text-center h-100 justify-content-center shadow-sm border-0">
                <div class="d-flex justify-content-center align-items-center mb-2">
                    <i class="bi bi-box-arrow-up text-danger fs-5 me-2"></i>
                    <span class="text-muted fw-bold" style="font-size: 14px;">Total Barang Keluar</span>
                </div>
                <h4 class="fw-bold mt-2 text-danger">{{ $total_keluar }} Porsi/Unit</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card p-3 text-center h-100 justify-content-center shadow-sm border-0">
                <div class="d-flex justify-content-center align-items-center mb-2">
                    <i class="bi bi-inbox text-primary fs-5 me-2"></i>
                    <span class="text-muted fw-bold" style="font-size: 14px;">Stok Bahan Baku</span>
                </div>
                <h4 class="fw-bold mt-2 text-primary">{{ $total_stok }} Jenis</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card p-3 text-center h-100 justify-content-center shadow-sm border-0">
                <div class="d-flex justify-content-center align-items-center mb-2">
                    <i class="bi bi-exclamation-triangle text-purple fs-5 me-2" style="color: #6f42c1;"></i>
                    <span class="text-muted fw-bold" style="font-size: 14px;">Stok Menipis</span>
                </div>
                <h4 class="fw-bold mt-2" style="color: #6f42c1;">{{ $stok_menipis }} Item</h4>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- TABEL BARANG MASUK (TANPA HARGA RP) -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold bg-light border px-4 py-1 rounded shadow-sm text-center" style="min-width: 150px;">Barang Masuk</span>
                    <button type="button" class="btn btn-sm btn-success fw-bold" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#modalTambahMasuk">
                        + Tambah Barang Masuk
                    </button>
                </div>
                <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
                    <table class="table table-arutala table-bordered text-center align-middle m-0" style="font-size: 13px;">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Bahan</th>
                                <th>Jumlah</th>
                                <th>Satuan</th>
                                <th>Supplier</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barang_masuk as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}.</td>
                                    <td>{{ $item->nama_bahan }}</td>
                                    <td>{{ $item->jumlah }}</td>
                                    <td><span class="badge bg-light text-primary border border-primary">{{ $item->satuan }}</span></td>
                                    <td>{{ $item->supplier ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Belum ada data barang masuk pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TABEL BARANG KELUAR (HANYA INVENTORY: KATEGORI & TANPA RP) -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold bg-light border px-4 py-1 rounded shadow-sm text-center" style="min-width: 150px;">Barang keluar</span>
                    <button type="button" class="btn btn-sm btn-danger fw-bold" style="font-size: 12px; background-color: #ff4d4f;" data-bs-toggle="modal" data-bs-target="#modalTambahKeluar">
                        + Tambah Barang Keluar
                    </button>
                </div>
                <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
                    <table class="table table-arutala table-bordered text-center align-middle m-0" style="font-size: 13px;">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Bahan</th>
                                <th>Jumlah</th>
                                <th>Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barang_keluar as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}.</td>
                                    <td>{{ $item->nama_bahan }}</td>
                                    <td>{{ $item->jumlah }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $item->kategori }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Belum ada riwayat barang keluar pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> 
    
    <!-- TABEL MASTER STOK (BAWAH) -->
    <div class="row">
        <div class="col-md-12">
            <span class="fw-bold d-inline-block mb-2">Stok Bahan Baku Saat Ini</span>
            <div class="card border-0 shadow-sm p-0">
                <div class="table-responsive">
                    <table class="table table-arutala table-hover table-bordered text-center align-middle m-0" style="font-size: 14px;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok Tersedia</th>
                                <th>Satuan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody> 
                            @forelse ($stok_saat_ini as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}.</td>
                                    <td>{{ $item->nama_barang }}</td>
                                    <td>{{ $item->kategori }}</td>
                                    <td class="fw-bold fs-6">{{ $item->stok_tersedia }}</td>
                                    <td>{{ $item->satuan }}</td>
                                    <td class="fw-bold {{ $item->status == 'Aman' ? 'text-success' : 'text-danger' }}">
                                        {{ $item->status }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Sistem belum memiliki data stok master.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Barang Masuk -->
    <div class="modal fade" id="modalTambahMasuk" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-box-arrow-in-down me-2"></i>Tambah Barang Masuk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/simpan-barang-masuk" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Bahan</label>
                            <input type="text" class="form-control" name="nama_bahan" placeholder="Contoh: Biji Kopi Robusta" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Jumlah</label>
                                <input type="number" class="form-control" name="jumlah" placeholder="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Satuan</label>
                                <select class="form-select" name="satuan">
                                    <option value="Kg">Kg</option>
                                    <option value="Liter">Liter</option>
                                    <option value="Pcs">Pcs</option>
                                    <option value="Gram">Gram</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Supplier</label>
                            <input type="text" class="form-control" name="supplier" placeholder="Nama perusahaan/toko supplier">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Total Harga (Rp)</label>
                            <input type="number" class="form-control" name="total_harga" placeholder="Contoh: 500000" required>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success fw-bold">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Barang Keluar (SUDAH DITAMBAH PILIHAN KATEGORI MINUMAN/MAKANAN) -->
    <div class="modal fade" id="modalTambahKeluar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-box-arrow-up me-2"></i>Catat Pemakaian/Barang Keluar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/simpan-barang-keluar" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Bahan (Pilih yang ada di Stok)</label>
                            <select class="form-select" name="nama_bahan" required>
                                <option value="">-- Pilih Bahan --</option>
                                @foreach ($stok_saat_ini as $bahan)
                                    <option value="{{ $bahan->nama_barang }}" data-satuan="{{ $bahan->satuan }}">
                                        {{ $bahan->nama_barang }} (Sisa: {{ $bahan->stok_tersedia }} {{ $bahan->satuan }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori Produk Jadi</label>
                            <select class="form-select" name="kategori" required>
                                <option value="Minuman">Minuman</option>
                                <option value="Makanan">Makanan</option>
                            </select>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Jumlah Dipakai</label>
                                <input type="number" class="form-control" name="jumlah" placeholder="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Satuan</label>
                                <select class="form-select" name="satuan" required>
                                    <option value="Kg">Kg</option>
                                    <option value="Liter">Liter</option>
                                    <option value="Pcs">Pcs</option>
                                    <option value="Gram">Gram</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger fw-bold">Simpan Pemakaian</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function ubahFilterWaktu(tipe) {
            document.getElementById('inputTipeFilter').value = tipe;
            document.getElementById('formFilterWaktu').submit();
        }

        document.addEventListener('DOMContentLoaded', function () {
            const selectBahan = document.querySelector('#modalTambahKeluar select[name="nama_bahan"]');
            const selectSatuan = document.querySelector('#modalTambahKeluar select[name="satuan"]');

            if (selectBahan && selectSatuan) {
                selectBahan.addEventListener('change', function () {
                    const selectedOption = this.options[this.selectedIndex];
                    const satuanAsli = selectedOption.getAttribute('data-satuan');

                    if (satuanAsli) {
                        selectSatuan.value = satuanAsli.trim();
                        selectSatuan.style.pointerEvents = 'none';
                        selectSatuan.style.backgroundColor = '#e9ecef';
                    } else {
                        selectSatuan.style.pointerEvents = 'auto';
                        selectSatuan.style.backgroundColor = '#ffffff';
                    }
                });
            }
        });
    </script>
@endsection