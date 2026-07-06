@extends('layouts.manager')
@section('content')
    <form action="/manager/stok" method="GET" id="formFilterStokManager">
        <input type="hidden" name="filter" id="inputFilterStok" value="{{ $filter }}">
        
        <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
            <h4 class="fw-bold m-0" style="color: #1a1a1a;"><i class="bi bi-box-seam me-2 text-success"></i>Monitoring Stok Gudang</h4>
            <div class="d-flex gap-2">
                <div class="btn-group border">
                    <button type="button" onclick="pemicuFilterStok('harian')" class="btn btn-sm {{ $filter == 'harian' ? 'btn-success text-white fw-bold' : 'btn-light bg-white border-end' }}">Harian</button>
                    <button type="button" onclick="pemicuFilterStok('bulanan')" class="btn btn-sm {{ $filter == 'bulanan' ? 'btn-success text-white fw-bold' : 'btn-light bg-white border-end' }}">Bulanan</button>
                    <button type="button" onclick="pemicuFilterStok('tahunan')" class="btn btn-sm {{ $filter == 'tahunan' ? 'btn-success text-white fw-bold' : 'btn-light' }}">Tahunan</button>
                </div>
                <div class="input-group" style="width: auto;">
                    <input type="date" name="date" value="{{ $dateInput }}" onchange="document.getElementById('formFilterStokManager').submit()" class="form-control form-control-sm fw-bold" style="cursor: pointer;">
                </div>
            </div>
        </div>
    </form>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded text-primary fs-4"><i class="bi bi-boxes"></i></div>
                    <div>
                        <span class="text-muted fw-bold d-block" style="font-size: 12px;">Jenis Bahan Baku</span>
                        <h5 class="fw-bold m-0 text-dark">{{ $total_macam_bahan }} Variasi</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-danger bg-opacity-10 p-3 rounded text-danger fs-4"><i class="bi bi-exclamation-octagon-fill"></i></div>
                    <div>
                        <span class="text-muted fw-bold d-block" style="font-size: 12px;">Stok Status Kritis</span>
                        <h5 class="fw-bold m-0 text-danger">{{ $stok_kritis }} Bahan</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded text-success fs-4"><i class="bi bi-arrow-down-left-square-fill"></i></div>
                    <div>
                        <span class="text-muted fw-bold d-block" style="font-size: 12px;">Biaya Restock Bahan</span>
                        <h5 class="fw-bold m-0 text-success">Rp {{ number_format($total_dana_masuk_stok, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 p-3 rounded text-warning fs-4"><i class="bi bi-arrow-up-right-square-fill"></i></div>
                    <div>
                        <span class="text-muted fw-bold d-block" style="font-size: 12px;">Intensitas Keluar</span>
                        <h5 class="fw-bold m-0 text-warning">{{ $frekuensi_keluar }} Kali Ambil</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
        <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-layers-half me-2 text-secondary"></i>Kondisi Fisik Gudang (Real-Time)</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center m-0" style="font-size: 14px;">
                <thead class="table-light text-secondary">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th class="text-start">Nama Bahan Baku</th>
                        <th>Kategori</th>
                        <th>Stok Tersedia di Gudang</th>
                        <th>Satuan Takaran</th>
                        <th>Status Kelayakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stok_gudang as $index => $gudang)
                        <tr>
                            <td>{{ $index + 1 }}.</td>
                            <td class="fw-bold text-dark text-start">{{ $gudang->nama_barang }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $gudang->kategori }}</span></td>
                            <td>
                                <span class="fs-6 fw-bold {{ $gudang->status == 'Menipis' ? 'text-danger' : 'text-success' }}">
                                    {{ $gudang->stok_tersedia }}
                                </span>
                            </td>
                            <td class="text-secondary">{{ $gudang->satuan }}</td>
                            <td>
                                <span class="badge {{ $gudang->status == 'Menipis' ? 'bg-danger text-danger' : 'bg-success text-success' }} bg-opacity-10 fw-bold px-3 py-1">
                                    <i class="bi {{ $gudang->status == 'Menipis' ? 'bi-dash-circle-fill' : 'bi-check-circle-fill' }} me-1"></i>
                                    {{ $gudang->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>Gudang Arutala masih kosong.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3 bg-white">
                <h6 class="fw-bold text-success mb-3"><i class="bi bi-box-arrow-in-down me-2"></i>Log Pasokan Masuk (Periode Terfilter)</h6>
                <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                    <table class="table table-sm table-bordered text-center align-middle m-0" style="font-size: 13px;">
                        <thead class="table-success text-success sticky-top" style="z-index: 2;">
                            <tr>
                                <th>Tanggal</th>
                                <th>Bahan Baku</th>
                                <th>Jumlah</th>
                                <th>Total Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat_masuk as $masuk)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($masuk->tanggal)->format('d/m/Y') }}</td>
                                    <td class="fw-bold text-start">{{ $masuk->nama_bahan }}</td>
                                    <td>{{ $masuk->jumlah }} {{ $masuk->satuan }}</td>
                                    <td class="text-end fw-bold">Rp {{ number_format($masuk->total, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Tidak ada restock bahan baku.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3 bg-white">
                <h6 class="fw-bold text-danger mb-3"><i class="bi bi-box-arrow-up me-2"></i>Log Pemakaian Keluar (Periode Terfilter)</h6>
                <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                    <table class="table table-sm table-bordered text-center align-middle m-0" style="font-size: 13px;">
                        <thead class="table-danger text-danger sticky-top" style="z-index: 2;">
                            <tr>
                                <th>Tanggal</th>
                                <th>Bahan Baku</th>
                                <th>Kuantitas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat_keluar as $keluar)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($keluar->tanggal)->format('d/m/Y') }}</td>
                                    <td class="fw-bold text-start">{{ $keluar->nama_bahan }}</td>
                                    <td class="text-danger fw-bold">{{ $keluar->jumlah }} {{ $keluar->satuan }}</td>
                                    <td class="text-start text-muted">Dipakai Produksi Kafe</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Tidak ada pengambilan bahan baku.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function pemicuFilterStok(tipe) {
            document.getElementById('inputFilterStok').value = tipe;
            document.getElementById('formFilterStokManager').submit();
        }
    </script>
@endsection