@extends('layouts.app')

@section('title', 'Dashboard Manager')

@section('content')
    <!-- FORM FILTER WAKTU -->
    <form action="/manager/dashboard" method="GET" id="formFilterManager">
        <input type="hidden" name="filter" id="inputTipeFilter" value="{{ $filter }}">
        
        <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
            <h4 class="fw-bold m-0" style="color: #1a1a1a;">Dashboard Tren Keuangan</h4>
            <div class="d-flex gap-2">
                <div class="btn-group border">
                    <button type="button" onclick="jalankanFilterManager('harian')" class="btn btn-sm {{ $filter == 'harian' ? 'btn-success text-white fw-bold' : 'btn-light bg-white border-end' }}">Harian</button>
                    <button type="button" onclick="jalankanFilterManager('bulanan')" class="btn btn-sm {{ $filter == 'bulanan' ? 'btn-success text-white fw-bold' : 'btn-light bg-white border-end' }}">Bulanan</button>
                    <button type="button" onclick="jalankanFilterManager('tahunan')" class="btn btn-sm {{ $filter == 'tahunan' ? 'btn-success text-white fw-bold' : 'btn-light' }}">Tahunan</button>
                </div>
                <div class="input-group" style="width: auto;">
                    <input type="date" name="date" value="{{ $dateInput }}" onchange="document.getElementById('formFilterManager').submit()" class="form-control form-control-sm fw-bold" style="cursor: pointer;">
                </div>
            </div>
        </div>
    </form>

    <!-- KARTU DATA RINGKASAN -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded text-success fs-4"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <span class="text-muted fw-bold" style="font-size: 13px;">Total Pemasukan</span>
                        <h5 class="fw-bold m-0 text-success">Rp {{ number_format($total_pemasukan ?? 0, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-danger bg-opacity-10 p-3 rounded text-danger fs-4"><i class="bi bi-wallet2"></i></div>
                    <div>
                        <span class="text-muted fw-bold" style="font-size: 13px;">Total Pengeluaran</span>
                        <h5 class="fw-bold m-0 text-danger">Rp {{ number_format($total_pengeluaran ?? 0, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-info bg-opacity-10 p-3 rounded text-info fs-4"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <span class="text-muted fw-bold" style="font-size: 13px;">Total Transaksi Masuk</span>
                        <h5 class="fw-bold m-0 text-info">{{ $total_pesanan ?? 0 }} Pesanan</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL MUTASI TRANSAKSI GABUNGAN -->
    <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold m-0" style="color: #1a1a1a;">Detail Riwayat Transaksi</h5>
            <button class="btn btn-sm btn-outline-dark fw-bold" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
        </div>

        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
            <table class="table table-bordered text-center align-middle m-0" style="font-size: 14px;">
                <thead class="table-light text-secondary" style="position: sticky; top: 0; z-index: 2;">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Kategori / Bahan Baku</th>
                        <th>Masuk (Rp)</th>
                        <th>Keluar (Rp)</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($allTransaksi as $index => $tx)
                        <tr>
                            <td>{{ $index + 1 }}.</td>
                            <td>{{ $tx['tanggal'] }}</td>
                            <td>
                                <span class="badge {{ $tx['jenis'] == 'Masuk' ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $tx['jenis'] == 'Masuk' ? 'text-success' : 'text-danger' }} fw-bold px-3 py-1">
                                    {{ $tx['jenis'] }}
                                </span>
                            </td>
                            <td>{{ $tx['kategori'] }}</td>
                            <td class="{{ $tx['masuk'] > 0 ? 'fw-bold text-success' : '' }}">
                                {{ $tx['masuk'] > 0 ? number_format($tx['masuk'], 0, ',', '.') : '-' }}
                            </td>
                            <td class="{{ $tx['keluar'] > 0 ? 'fw-bold text-danger' : '' }}">
                                {{ $tx['keluar'] > 0 ? number_format($tx['keluar'], 0, ',', '.') : '-' }}
                            </td>
                            <td class="text-start text-muted" style="font-size: 13px;">{{ $tx['keterangan'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-folder-x fs-2 d-block mb-2"></i>Tidak ada transaksi pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- AREA GRAFIK DAN PERINGATAN STOK -->
    <div class="row g-4">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-3 bg-white" style="min-height: 250px;">
                <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-graph-up-arrow text-success me-2"></i>Grafik Visual Tren</h6>
                <div style="position: relative; height: 200px;">
                    <canvas id="slopeChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-3 bg-white">
                <h6 class="fw-bold mb-3 border-bottom pb-2 text-dark"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Bahan Baku Menipis</h6>
                <div class="d-flex flex-column gap-2" style="max-height: 190px; overflow-y: auto;">
                    @forelse ($stok_menipis as $stok)
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                            <span class="fw-bold text-dark" style="font-size: 13px;">{{ $stok->nama_barang }}</span>
                            <span class="badge bg-danger bg-opacity-10 text-danger fw-bold rounded-pill px-2 py-1" style="font-size: 11px;">
                                Sisa {{ $stok->stok_tersedia }} {{ $stok->satuan }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4 my-auto">
                            <i class="bi bi-check-circle-fill text-success fs-3 d-block mb-1"></i>
                            <span style="font-size: 13px;" class="fw-bold text-dark">Gudang Aman!</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT GRAFIK TREN & PENGOPERASIAN FILTER JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function jalankanFilterManager(tipe) {
            document.getElementById('inputTipeFilter').value = tipe;
            document.getElementById('formFilterManager').submit();
        }

        document.addEventListener("DOMContentLoaded", function() {
            const chartCanvas = document.getElementById('slopeChart');
            
            if (chartCanvas) {
                const ctxSlope = chartCanvas.getContext('2d');
                
                const totalPemasukan = parseInt("{{ $total_pemasukan ?? 0 }}") || 0;
                const totalPengeluaran = parseInt("{{ $total_pengeluaran ?? 0 }}") || 0;

                new Chart(ctxSlope, {
                    type: 'line',
                    data: {
                        labels: ['Target', 'Realisasi Berjalan'],
                        datasets: [
                            { 
                                label: 'Masuk', 
                                data: [100000, totalPemasukan], 
                                borderColor: '#198754', 
                                backgroundColor: 'rgba(25, 135, 84, 0.05)',
                                fill: true,
                                tension: 0.2
                            },
                            { 
                                label: 'Keluar', 
                                data: [50000, totalPengeluaran], 
                                borderColor: '#dc3545', 
                                backgroundColor: 'rgba(220, 53, 69, 0.05)',
                                fill: true,
                                tension: 0.2
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { 
                            legend: { position: 'bottom' } 
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
        });
    </script>
@endsection