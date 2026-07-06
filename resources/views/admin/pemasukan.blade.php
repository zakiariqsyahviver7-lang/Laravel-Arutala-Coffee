@extends('layouts.app')

@section('title', 'Pemasukan Toko')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="/pemasukan" method="GET" id="formFilterPemasukan">
        <input type="hidden" name="filter" id="inputTipeFilter" value="{{ $filter ?? 'bulanan' }}">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold m-0">Pemasukan Penjualan Produk (Admin)</h3>
            <div class="d-flex gap-2">
                <div class="btn-group shadow-sm">
                    <button type="button" onclick="ubahFilterPemasukan('harian')" class="btn {{ ($filter ?? 'bulanan') == 'harian' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Harian</button>
                    <button type="button" onclick="ubahFilterPemasukan('bulanan')" class="btn {{ ($filter ?? 'bulanan') == 'bulanan' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Bulanan</button>
                    <button type="button" onclick="ubahFilterPemasukan('tahunan')" class="btn {{ ($filter ?? 'bulanan') == 'tahunan' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Tahunan</button>
                </div>
                <div class="input-group shadow-sm" style="width: auto;">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-calendar"></i></span>
                    <input type="date" name="date" value="{{ $dateInput ?? \Carbon\Carbon::now()->format('Y-m-d') }}" onchange="document.getElementById('formFilterPemasukan').submit()" class="form-control border-start-0 ps-0 fw-bold" style="cursor: pointer;">
                </div>
            </div>
        </div>
    </form>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card p-4 shadow-sm border-0 bg-white rounded-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-bold d-block mb-1" style="font-size: 14px;">Total Pemasukan Periode</span>
                        <h2 class="fw-bold text-success m-0">Rp {{ number_format($total_pemasukan ?? 0, 0, ',', '.') }}</h2>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success fs-3">
                        <i class="bi bi-graph-up"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-4 shadow-sm border-0 bg-white rounded-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-bold d-block mb-1" style="font-size: 14px;">Rata-Rata Per Transaksi</span>
                        <h2 class="fw-bold text-primary m-0">Rp {{ number_format($rata_rata ?? 0, 0, ',', '.') }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary fs-3">
                        <i class="bi bi-calculator"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-3 h-100">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-activity text-primary me-2"></i>Grafik Tren Omzet Penjualan</h5>
                <div style="position: relative; height: 260px;">
                    <canvas id="chartTrenOmzet"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-3 h-100">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-pie-chart-fill text-warning me-2"></i>Proporsi Komposisi Menu Terjual</h5>
                <div style="position: relative; height: 260px;" class="d-flex justify-content-center align-items-center">
                    <canvas id="chartProporsiMenu"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-dark m-0">Daftar Riwayat Transaksi Kasir</h5>
            <button type="button" class="btn btn-sm btn-primary fw-bold px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahPemasukan">
                <i class="bi bi-plus-circle me-1"></i> Catat Pemasukan Baru
            </button>
        </div>
        <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
            <table class="table table-hover table-bordered text-center align-middle m-0" style="font-size: 14px;">
                <thead class="table-light text-secondary" style="position: sticky; top: 0; z-index: 2;">
                    <tr>
                        <th style="width: 5%">No</th>
                        <th>Tanggal Transaksi</th>
                        <th>Produk / Item Menu</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                        <th>Metode Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar_pemasukan ?? [] as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}.</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y H:i') }}</td>
                            <td class="fw-bold text-dark text-start ps-3">{{ $item->produk }}</td>
                            <td>
                                <span class="badge {{ $item->kategori == 'Minuman' ? 'bg-info bg-opacity-10 text-info' : 'bg-warning bg-opacity-10 text-warning' }} border fw-bold px-3 py-1">
                                    {{ $item->kategori }}
                                </span>
                            </td>
                            <td class="fw-bold">{{ $item->jumlah_terjual }}</td>
                            <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td class="fw-bold text-success">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-light text-secondary border px-2 py-1">{{ $item->metode_pembayaran }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-folder-x fs-2 d-block mb-2"></i>Belum ada data transaksi kasir pada periode penjualan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalTambahPemasukan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-cart-plus me-2"></i>Catat Transaksi Pemasukan Kasir</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/simpan-pemasukan" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Produk / Item Menu</label>
                            <input type="text" class="form-control" name="produk" placeholder="Contoh: Kopi Susu Gula Aren" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori Menu</label>
                            <select class="form-select" name="kategori" required>
                                <option value="Minuman">Minuman</option>
                                <option value="Makanan">Makanan</option>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Jumlah Terjual</label>
                                <input type="number" class="form-control" name="jumlah_terjual" min="1" placeholder="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Harga Satuan (Rp)</label>
                                <input type="number" class="form-control" name="harga_satuan" min="0" placeholder="Contoh: 25000" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Metode Pembayaran</label>
                            <select class="form-select" name="metode_pembayaran" required>
                                <option value="QRIS">QRIS</option>
                                <option value="Tunai">Tunai</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary fw-bold">Rekam Transaksi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 🎯 REVISI WADAH DATA: Sekarang menggunakan json_encode agar entitas tanda kutip aman (Bebas Garis Merah & Grafik Muncul) -->
    <div id="laravelChartData" 
         data-labels="{{ json_encode($chartLabels ?? []) }}" 
         data-values="{{ json_encode($chartData ?? []) }}"
         data-minuman="{{ $kategori_minuman ?? 0 }}"
         data-makanan="{{ $kategori_makanan ?? 0 }}">
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function ubahFilterPemasukan(tipe) {
            document.getElementById('inputTipeFilter').value = tipe;
            document.getElementById('formFilterPemasukan').submit();
        }

        document.addEventListener("DOMContentLoaded", function() {
            // Ambil element wadah data dari HTML
            const dataBridge = document.getElementById('laravelChartData');
            if (!dataBridge) return;

            // Ekstrak data dengan aman tanpa takut merusak sintaks kode browser
            const labelsData = JSON.parse(dataBridge.dataset.labels || '[]');
            const valuesData = JSON.parse(dataBridge.dataset.values || '[]');
            const nominalMinuman = parseInt(dataBridge.dataset.minuman) || 0;
            const nominalMakanan = parseInt(dataBridge.dataset.makanan) || 0;
            
            // 1. RENDER LINE CHART (TREN OMZET)
            const canvasLine = document.getElementById('chartTrenOmzet');
            if (canvasLine) {
                const ctxLine = canvasLine.getContext('2d');
                new Chart(ctxLine, {
                    type: 'line',
                    data: {
                        labels: labelsData.length ? labelsData : ['No Data'],
                        datasets: [{
                            label: 'Omzet Penjualan (Rp)',
                            data: valuesData.length ? valuesData : [0],
                            borderColor: '#198754',
                            backgroundColor: 'rgba(25, 135, 84, 0.05)',
                            fill: true,
                            tension: 0.3,
                            borderWidth: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true } }
                    }
                });
            }

            // 2. RENDER DONUT CHART (PROPORSI MENU)
            const canvasPie = document.getElementById('chartProporsiMenu');
            if (canvasPie) {
                const ctxPie = canvasPie.getContext('2d');
                new Chart(ctxPie, {
                    type: 'doughnut',
                    data: {
                        labels: ['Minuman', 'Makanan'],
                        datasets: [{
                            data: [nominalMinuman, nominalMakanan],
                            backgroundColor: ['#0dcaf0', '#ffc107'], // Cyan untuk Minuman, Kuning untuk Makanan
                            borderWidth: 2,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' }
                        }
                    }
                });
            }
        });
    </script>
@endsection