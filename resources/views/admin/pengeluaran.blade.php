@extends('layouts.app')

@section('title', 'Pengeluaran Toko')

@section('content')
    <!-- POP NOTIFIKASI SUKSES -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="/pengeluaran" method="GET" id="formFilterPengeluaran">
        <input type="hidden" name="filter" id="inputTipeFilter" value="{{ $filter ?? 'bulanan' }}">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold m-0">Manajemen Pengeluaran & Belanja Bahan Baku</h3>
            <div class="d-flex gap-2">
                <div class="btn-group shadow-sm">
                    <button type="button" onclick="ubahFilterPengeluaran('harian')" class="btn {{ ($filter ?? 'bulanan') == 'harian' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Harian</button>
                    <button type="button" onclick="ubahFilterPengeluaran('bulanan')" class="btn {{ ($filter ?? 'bulanan') == 'bulanan' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Bulanan</button>
                    <button type="button" onclick="ubahFilterPengeluaran('tahunan')" class="btn {{ ($filter ?? 'bulanan') == 'tahunan' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Tahunan</button>
                </div>
                <div class="input-group shadow-sm" style="width: auto;">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-calendar"></i></span>
                    <input type="date" name="date" value="{{ $dateInput ?? \Carbon\Carbon::now()->format('Y-m-d') }}" onchange="document.getElementById('formFilterPengeluaran').submit()" class="form-control border-start-0 ps-0 fw-bold" style="cursor: pointer;">
                </div>
            </div>
        </div>
    </form>

    <!-- METRIK KARTU RINGKASAN PENGELUARAN -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-0 bg-white rounded-3 h-100 justify-content-center">
                <div class="d-flex align-items-center gap-2 text-muted mb-1" style="font-size: 13px;">
                    <i class="bi bi-cart-dash text-danger"></i> <span class="fw-bold">Total Pengeluaran Periode</span>
                </div>
                <h4 class="fw-bold text-dark m-0">Rp {{ number_format($total_pengeluaran ?? 0, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-0 bg-white rounded-3 h-100 justify-content-center">
                <div class="d-flex align-items-center gap-2 text-muted mb-1" style="font-size: 13px;">
                    <i class="bi bi-calendar-range text-primary"></i> <span class="fw-bold">Rata-Rata Per Hari</span>
                </div>
                <h4 class="fw-bold text-dark m-0">Rp {{ number_format($rata_rata ?? 0, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-0 bg-white rounded-3 h-100 justify-content-center">
                <div class="d-flex align-items-center gap-2 text-muted mb-1" style="font-size: 13px;">
                    <i class="bi bi-receipt text-warning"></i> <span class="fw-bold">Total Transaksi</span>
                </div>
                <h4 class="fw-bold text-dark m-0">{{ $total_transaksi ?? 0 }} Transaksi</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-0 bg-white rounded-3 h-100 justify-content-center">
                <div class="d-flex align-items-center gap-2 text-muted mb-1" style="font-size: 13px;">
                    <i class="bi bi-box-seam text-success"></i> <span class="fw-bold">Total Item Dibeli</span>
                </div>
                <h4 class="fw-bold text-dark m-0">{{ $total_item_dibeli ?? 0 }} Unit/Kg</h4>
            </div>
        </div>
    </div>

    <!-- GRAFIK ANALYSIS -->
    <div class="row g-4 mb-4">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-3 h-100">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-graph-down-arrow text-danger me-2"></i>Grafik Analisis Pengeluaran</h6>
                <div style="position: relative; height: 250px;">
                    <canvas id="chartTrenPengeluaran"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-3 h-100">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-pie-chart text-purple me-2" style="color: #6f42c1;"></i>Pengeluaran Per Kategori</h6>
                <div style="position: relative; height: 250px;" class="d-flex justify-content-center align-items-center">
                    <canvas id="chartKategoriPengeluaran"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL DAFTAR PENGELUARAN -->
    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-dark m-0">Daftar Pengeluaran Operasional</h5>
            <button type="button" class="btn btn-sm btn-danger fw-bold px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahPengeluaran">
                <i class="bi bi-plus-circle me-1"></i> + Catat Pengeluaran Baru
            </button>
        </div>
        <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
            <table class="table table-hover table-bordered text-center align-middle m-0" style="font-size: 14px;">
                <thead class="table-light text-secondary" style="position: sticky; top: 0; z-index: 2;">
                    <tr>
                        <th style="width: 5%">No</th>
                        <th>Tanggal Belanja</th>
                        <th>Produk / Nama Bahan</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                        <th>Metode Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar_pengeluaran ?? [] as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}.</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y H:i') }}</td>
                            <td class="fw-bold text-dark text-start ps-3">{{ $item->nama_bahan ?? '-' }}</td>
                            <td>
                                <span class="badge bg-light text-dark border fw-bold px-3 py-1">{{ $item->kategori ?? '-' }}</span>
                            </td>
                            <td class="fw-bold">{{ $item->jumlah ?? 0 }} <small class="text-muted">{{ $item->satuan ?? 'Unit' }}</small></td>
                            <td>Rp {{ number_format($item->harga_satuan ?? 0, 0, ',', '.') }}</td>
                            <td class="fw-bold text-danger">Rp {{ number_format($item->total ?? 0, 0, ',', '.') }}</td>
                            <td><span class="badge bg-light text-secondary border px-2 py-1">{{ $item->metode_pembayaran ?? '-' }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada riwayat pengeluaran kasir pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL POP-UP TAMBAH DATA BELANJA -->
    <div class="modal fade" id="modalTambahPengeluaran" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-cart-plus me-2"></i>Catat Pengeluaran & Tambah Stok</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/simpan-pengeluaran" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Bahan Baku / Produk (Pilih/Ketik Baru)</label>
                            <input type="text" class="form-control" name="nama_bahan" id="inputNamaBahan" list="listBahanGudang" placeholder="Contoh: Biji Kopi Arabica" required autocomplete="off">
                            <datalist id="listBahanGudang">
                                <!-- 🎯 REVISI KUNCI: Proteksi Fallback DB murni jika controller luput melempar data -->
                                @foreach (($stok_saat_ini ?? \App\Models\Stok::orderBy('nama_barang', 'asc')->get()) as $stok)
                                    <option value="{{ $stok->nama_barang }}" data-satuan="{{ $stok->satuan }}"></option>
                                @endforeach
                            </datalist>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori Pengeluaran</label>
                            <select class="form-select" name="kategori" required>
                                <option value="Biji Kopi">Biji Kopi</option>
                                <option value="Susu">Susu</option>
                                <option value="Packaging">Packaging</option>
                                <option value="Bahan Pastry">Bahan Pastry</option>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Jumlah Kuantitas</label>
                                <input type="number" step="any" class="form-control" name="jumlah" placeholder="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Satuan Ukuran</label>
                                <select class="form-select" name="satuan" id="selectSatuanBahan" required>
                                    <option value="Kg">Kg</option>
                                    <option value="Liter">Liter</option>
                                    <option value="Pcs">Pcs</option>
                                    <option value="Gram">Gram</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Harga Satuan (Rp)</label>
                                <input type="number" class="form-control" name="harga_satuan" placeholder="Contoh: 15000" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Metode Bayar</label>
                                <select class="form-select" name="metode_pembayaran" required>
                                    <option value="Transfer Bank">Transfer Bank</option>
                                    <option value="QRIS">QRIS</option>
                                    <option value="Tunai">Tunai</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Nama Supplier / Toko</label>
                            <input type="text" class="form-control" name="supplier" placeholder="Contoh: PT Kopi Prima Indonesia">
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger fw-bold">Simpan & Masuk Gudang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JEMBATAN AMAN DATA HTML (ANTI GARIS MERAH) -->
    <div id="laravelExpenseChartData" 
         data-labels="{{ json_encode($chartLabels ?? []) }}" 
         data-values="{{ json_encode($chartData ?? []) }}"
         data-kopi="{{ $cat_kopi ?? 0 }}"
         data-susu="{{ $cat_susu ?? 0 }}"
         data-pack="{{ $cat_pack ?? 0 }}"
         data-pastry="{{ $cat_pastry ?? 0 }}">
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function ubahFilterPengeluaran(tipe) {
            document.getElementById('inputTipeFilter').value = tipe;
            document.getElementById('formFilterPengeluaran').submit();
        }

        document.addEventListener("DOMContentLoaded", function() {
            // JS Auto-lock Satuan Ukuran ketika Bahan Baku dipilih dari Datalist
            const inputBahan = document.getElementById('inputNamaBahan');
            if (inputBahan) {
                inputBahan.addEventListener('input', function() {
                    const val = this.value;
                    const opts = document.getElementById('listBahanGudang').options;
                    for (let i = 0; i < opts.length; i++) {
                        if (opts[i].value === val) {
                            const satuanAsli = opts[i].getAttribute('data-satuan');
                            if (satuanAsli) {
                                document.getElementById('selectSatuanBahan').value = satuanAsli.trim();
                            }
                            break;
                        }
                    }
                });
            }

            const dataBridge = document.getElementById('laravelExpenseChartData');
            if (!dataBridge) return;

            const labelsData = JSON.parse(dataBridge.dataset.labels || '[]');
            const valuesData = JSON.parse(dataBridge.dataset.values || '[]');
            const valKopi = parseInt(dataBridge.dataset.kopi) || 0;
            const valSusu = parseInt(dataBridge.dataset.susu) || 0;
            const valPack = parseInt(dataBridge.dataset.pack) || 0;
            const valPastry = parseInt(dataBridge.dataset.pastry) || 0;
            
            // 1. LINE CHART
            const canvasLine = document.getElementById('chartTrenPengeluaran');
            if (canvasLine) {
                new Chart(canvasLine.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: labelsData.length ? labelsData : ['No Data'],
                        datasets: [{
                            label: 'Dana Keluar (Rp)',
                            data: valuesData.length ? valuesData : [0],
                            borderColor: '#dc3545',
                            backgroundColor: 'rgba(220, 53, 69, 0.05)',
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

            // 2. DONUT CHART
            const canvasPie = document.getElementById('chartKategoriPengeluaran');
            if (canvasPie) {
                new Chart(canvasPie.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Biji Kopi', 'Susu', 'Packaging', 'Bahan Pastry'],
                        datasets: [{
                            data: [valKopi, valSusu, valPack, valPastry],
                            backgroundColor: ['#6f42c1', '#ffc107', '#20c997', '#fd7e14'], 
                            borderWidth: 2,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'right' }
                        }
                    }
                });
            }
        });
    </script>
@endsection