@extends('layouts.app')

@section('title', 'Manajemen Pemasukan Kafe')

@section('content')
    <!-- NOTIFIKASI INFORMASI -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- 🎯 CONTROLLER FILTER WAKTU INTERAKTIF (FORM SUDAH AKTIF) -->
    <form action="/pemasukan" method="GET" id="formFilterPemasukan">
        <input type="hidden" name="filter" id="inputTipeFilter" value="{{ $filter }}">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold m-0">Pemasukan</h3>
            <div class="d-flex gap-2">
                <div class="btn-group shadow-sm">
                    <button type="button" onclick="ubahFilter('harian')" class="btn {{ $filter == 'harian' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Harian</button>
                    <button type="button" onclick="ubahFilter('bulanan')" class="btn {{ $filter == 'bulanan' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Bulanan</button>
                    <button type="button" onclick="ubahFilter('tahunan')" class="btn {{ $filter == 'tahunan' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Tahunan</button>
                </div>
                <!-- 🎯 DATE PICKER INTERAKTIF: Berfungsi mengganti tanggal filter data -->
                <div class="input-group shadow-sm" style="width: auto;">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-calendar"></i></span>
                    <input type="date" name="date" value="{{ $dateInput }}" onchange="document.getElementById('formFilterPemasukan').submit()" class="form-control border-start-0 ps-0 fw-bold bg-white" style="cursor: pointer; width: 150px;">
                </div>
            </div>
        </div>
    </form>

    <!-- 4 CARD RINGKASAN DATA FORMAT ASAL (SINKRON SULISTIAWAN / ADMIN) -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-0 h-100 justify-content-center bg-white">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-graph-up text-success fs-5 me-2"></i>
                    <span class="text-muted fw-bold" style="font-size: 14px;">Total Pemasukan Periode</span>
                </div>
                <h4 class="fw-bold mt-2 text-dark">Rp {{ number_format($total_pemasukan, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-0 h-100 justify-content-center bg-white">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-wallet2 text-danger fs-5 me-2"></i>
                    <span class="text-muted fw-bold" style="font-size: 14px;">Total Pengeluaran Periode</span>
                </div>
                <h4 class="fw-bold mt-2 text-dark">Rp {{ number_format($total_pengeluaran, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-0 h-100 justify-content-center bg-white">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-calculator text-warning fs-5 me-2"></i>
                    <span class="text-muted fw-bold" style="font-size: 14px;">Rata-Rata Per Transaksi</span>
                </div>
                <h4 class="fw-bold mt-2 text-dark">Rp {{ number_format($rata_rata, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-0 h-100 justify-content-center bg-white">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-file-earmark-text text-primary fs-5 me-2"></i>
                    <span class="text-muted fw-bold" style="font-size: 14px;">Volume Transaksi Sukses</span>
                </div>
                <h4 class="fw-bold mt-2 text-dark">{{ $total_transaksi }} Nota</h4>
            </div>
        </div>
    </div>

    <!-- GRAPHICAL ANALYSIS ZONE (TERKONEKSI DATABASE) -->
    <div class="row g-4 mb-5">
        <!-- LINE CHART -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-4 h-100 bg-white">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-activity text-success me-1"></i> Grafik Tren Omzet Harian</h6>
                <div style="height: 250px; width: 100%; position: relative;">
                    <canvas id="chartLinePemasukan" 
                            data-labels='{!! json_encode($chartLabels ?? []) !!}' 
                            data-values='{!! json_encode($chartData ?? []) !!}'></canvas>
                </div>
            </div>
        </div>
        
        <!-- DONUT CHART -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-4 h-100 bg-white">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-pie-chart-fill text-primary me-1"></i> Pemasukan Per Kategori</h6>
                <div class="d-flex justify-content-center align-items-center" style="height: 250px;">
                    <canvas id="chartDonutKategori" 
                            data-minuman="{{ $kategori_minuman ?? 0 }}" 
                            data-makanan="{{ $kategori_makanan ?? 0 }}"
                            data-lainnya="{{ $kategori_lainnya ?? 0 }}" style="max-height: 220px; max-width: 220px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL DATA RIWAYAT TRANSAKSI KASIR -->
    <div class="card border-0 shadow-sm p-4 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold m-0 bg-light border px-3 py-2 rounded shadow-sm">Daftar Pemasukan</h6>
            <button type="button" class="btn btn-sm btn-primary fw-bold px-3 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPemasukan">
                <i class="bi bi-plus-circle me-1"></i> Catat Pemasukan Baru
            </button>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover table-bordered text-center align-middle m-0" style="font-size: 13.5px;">
                <thead class="table-light text-secondary fw-semibold">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Jumlah Terjual</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                        <th>Metode Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftar_pemasukan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}.</td>
                            <td class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y H:i') }}</td>
                            <td class="fw-bold text-dark text-start ps-3">{{ $item->produk }}</td>
                            <td>
                                @if($item->kategori == 'Minuman')
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-2.5 py-1">Minuman</span>
                                @elseif($item->kategori == 'Makanan')
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-2.5 py-1">Makanan</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-2.5 py-1">{{ $item->kategori }}</span>
                                @endif
                            </td>
                            <td class="fw-bold">{{ $item->jumlah_terjual }}x</td>
                            <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td class="fw-bold text-dark">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                            <td><span class="badge bg-light text-dark border px-2">{{ $item->metode_pembayaran }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Tidak ada data transaksi pemasukan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL POP UP INPUT DATA PEMASUKAN -->
    <div class="modal fade" id="modalTambahPemasukan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Catat Transaksi Penjualan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/simpan-pemasukan" method="POST" id="formPemasukanAdmin">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Produk / Menu</label>
                            <input type="text" class="form-control" name="produk" placeholder="Contoh: Kopi Susu Aren" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori Produk</label>
                            <select class="form-select" name="kategori" required>
                                <option value="Minuman">Minuman</option>
                                <option value="Makanan">Makanan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Kuantitas (Qty)</label>
                                <input type="number" class="form-control text-center fw-bold" name="jumlah_terjual" id="inputQty" value="1" min="1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Harga Satuan (Rp)</label>
                                <input type="number" class="form-control" name="harga_satuan" id="inputHarga" placeholder="0" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Metode Pembayaran</label>
                            <select class="form-select fw-semibold" name="metode_pembayaran" required>
                                <option value="Tunai">Tunai</option>
                                <option value="QRIS">QRIS</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                            </select>
                        </div>
                        <div class="p-3 bg-light rounded-3 mb-4 border text-end">
                            <small class="text-muted fw-bold d-block" style="font-size: 11px;">Kalkulasi Total Pembayaran:</small>
                            <span class="fw-bold text-primary fs-5" id="labelTotalBayar">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary fw-bold">Simpan Transaksi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT ENGINE GRAPH DYNAMIC -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function ubahFilter(tipe) {
            document.getElementById('inputTipeFilter').value = tipe;
            document.getElementById('formFilterPemasukan').submit();
        }

        const inputQty = document.getElementById('inputQty');
        const inputHarga = document.getElementById('inputHarga');
        const labelTotalBayar = document.getElementById('labelTotalBayar');

        function hitungTotal() {
            const qty = parseInt(inputQty.value) || 0;
            const harga = parseFloat(inputHarga.value) || 0;
            labelTotalBayar.innerText = 'Rp ' + (qty * harga).toLocaleString('id-ID');
        }
        inputQty.addEventListener('input', hitungTotal);
        inputHarga.addEventListener('input', hitungTotal);

        document.addEventListener("DOMContentLoaded", function() {
            const elLineChart = document.getElementById('chartLinePemasukan');
            const labelsHarian = JSON.parse(elLineChart.dataset.labels || '[]');
            const valuesHarian = JSON.parse(elLineChart.dataset.values || '[]');

            const elDonutChart = document.getElementById('chartDonutKategori');
            const dataMinuman = parseFloat(elDonutChart.dataset.minuman) || 0;
            const dataMakanan = parseFloat(elDonutChart.dataset.makanan) || 0;
            const dataLainnya = parseFloat(elDonutChart.dataset.lainnya) || 0;

            // 1. Line Chart Render Engine
            new Chart(elLineChart.getContext('2d'), {
                type: 'line',
                data: {
                    labels: labelsHarian,
                    datasets: [{
                        label: 'Omzet Penjualan (Rp)',
                        data: valuesHarian,
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.05)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true } }
                }
            });

            // 2. Donut Chart Render Engine
            new Chart(elDonutChart.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Minuman', 'Makanan', 'Lainnya'],
                    datasets: [{
                        data: [dataMinuman, dataMakanan, dataLainnya],
                        backgroundColor: ['#3b82f6', '#ff7675', '#a4b0be']
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        });
    </script>
@endsection