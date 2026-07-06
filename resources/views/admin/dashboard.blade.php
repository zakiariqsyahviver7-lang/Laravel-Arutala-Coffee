@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <form action="/dashboard" method="GET" id="formFilterDashboard">
        <input type="hidden" name="filter" id="inputTipeFilter" value="{{ $filter ?? 'bulanan' }}">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold m-0">Dashboard Admin</h3>
            <div class="d-flex gap-2">
                <div class="btn-group shadow-sm">
                    <button type="button" onclick="ubahFilterDashboard('harian')" class="btn {{ ($filter ?? 'bulanan') == 'harian' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Harian</button>
                    <button type="button" onclick="ubahFilterDashboard('bulanan')" class="btn {{ ($filter ?? 'bulanan') == 'bulanan' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Bulanan</button>
                    <button type="button" onclick="ubahFilterDashboard('tahunan')" class="btn {{ ($filter ?? 'bulanan') == 'tahunan' ? 'btn-primary text-white fw-bold' : 'btn-white bg-white border' }}">Tahunan</button>
                </div>
                <div class="input-group shadow-sm" style="width: auto;">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-calendar"></i></span>
                    <input type="date" name="date" value="{{ $dateInput ?? \Carbon\Carbon::now()->format('Y-m-d') }}" onchange="document.getElementById('formFilterDashboard').submit()" class="form-control border-start-0 ps-0 fw-bold" style="cursor: pointer;">
                </div>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-4 shadow-sm border-0 bg-white rounded-3 h-100 justify-content-center">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-bold d-block mb-1" style="font-size: 13px;">Total Pemasukan Periode</span>
                        <h3 class="fw-bold text-success m-0">Rp {{ number_format($total_pemasukan ?? 0, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success fs-4">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 shadow-sm border-0 bg-white rounded-3 h-100 justify-content-center">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-bold d-block mb-1" style="font-size: 13px;">Rata-Rata Per-Transaksi</span>
                        <h3 class="fw-bold text-primary m-0">Rp {{ number_format($rata_rata ?? 0, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary fs-4">
                        <i class="bi bi-calculator"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 shadow-sm border-0 bg-white rounded-3 h-100 justify-content-center">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-bold d-block mb-1" style="font-size: 13px;">Total Pengeluaran Periode</span>
                        <h3 class="fw-bold text-danger m-0">Rp {{ number_format($total_pengeluaran ?? 0, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 p-3 rounded-circle text-danger fs-4">
                        <i class="bi bi-cart-dash"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 shadow-sm border-0 bg-white rounded-3 h-100 justify-content-center">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-bold d-block mb-1" style="font-size: 13px;">Total Item Dibeli</span>
                        <h3 class="fw-bold text-warning m-0">{{ number_format($total_item_dibeli ?? 0, 0, ',', '.') }} Unit</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning fs-4">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-dark m-0"><i class="bi bi-archive-fill text-dark me-2"></i>Stok Bahan Baku Saat Ini</h5>
        </div>
        <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
            <table class="table table-hover table-bordered text-center align-middle m-0" style="font-size: 14px;">
                <thead class="table-dark text-white" style="position: sticky; top: 0; z-index: 2;">
                    <tr>
                        <th style="width: 5%">No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok Tersedia</th>
                        <th>Satuan Ukur</th>
                        <th>Status Kelayakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stok_saat_ini ?? [] as $index => $stok)
                        <tr>
                            <td>{{ $index + 1 }}.</td>
                            <td class="fw-bold text-dark text-start ps-4">{{ $stok->nama_barang }}</td>
                            <td><span class="badge bg-light text-secondary border px-3 py-1">{{ $stok->kategori ?? 'Bahan Baku' }}</span></td>
                            <td class="fw-bold fs-5">{{ $stok->stok_tersedia }}</td>
                            <td><span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-1fw-bold">{{ $stok->satuan }}</span></td>
                            <td>
                                @if(($stok->status ?? '') == 'Aman')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-1 fw-bold">Aman</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-1 fw-bold">Menipis</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>Belum ada data barang tercatat di dalam inventory gudang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function ubahFilterDashboard(tipe) {
            document.getElementById('inputTipeFilter').value = tipe;
            document.getElementById('formFilterDashboard').submit();
        }
    </script>
@endsection