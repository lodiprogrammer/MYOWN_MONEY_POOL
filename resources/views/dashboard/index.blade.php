@extends('layouts.app')

@section('content')
    <div class="row mb-3">
        <div class="col-md-4 mb-3">
            <div class="stat-tile stat-tile-yellow h-100">
                <div class="small font-weight-semibold mb-1"><i class="fa fa-piggy-bank mr-1"></i>Target Total Pools</div>
                <div class="h5 font-weight-bold mb-1">Rp32.500.000</div>
                <div class="small text-muted">9 pos alokasi grup house1</div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stat-tile stat-tile-blue h-100">
                <div class="small font-weight-semibold mb-1"><i class="fa fa-arrow-down mr-1"></i>Pemasukan Acuan</div>
                <div class="h5 font-weight-bold mb-1">Rp9.500.000</div>
                <div class="small text-muted">Rencana bulanan</div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stat-tile stat-tile-mint h-100">
                <div class="small font-weight-semibold mb-1"><i class="fa fa-arrow-up mr-1"></i>Biaya Hidup &amp; Jajan</div>
                <div class="h5 font-weight-bold mb-1">Rp6.623.000</div>
                <div class="small text-muted">Biaya hidup + jajan acuan</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-3">
            <div class="soft-card h-100">
                <div class="soft-card-header d-flex align-items-center justify-content-between">
                    <span class="font-weight-bold"><i class="fa fa-th-large mr-2 text-warning"></i>Progres Pools</span>
                    <span class="badge badge-pill px-3 py-1" style="background:#ffedd5; color:#d97706;">house1</span>
                </div>
                <div class="soft-card-body">
                    <p class="text-muted small mb-0">
                        Belum ada data mutasi pool. Setelah tabel <code>pools</code> &amp; <code>transactions</code> dibuat, progres tiap pool akan tampil di sini.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-3">
            <div class="soft-card h-100">
                <div class="soft-card-header d-flex align-items-center justify-content-between">
                    <span class="font-weight-bold"><i class="fa fa-exchange mr-2 text-info"></i>Ringkasan {{ now()->translatedFormat('F Y') }}</span>
                    <span class="badge badge-pill px-3 py-1" style="background:#e0f2fe; color:#0284c7;">Bulanan</span>
                </div>
                <div class="soft-card-body">
                    <p class="text-muted small mb-0">
                        Belum ada transaksi tercatat. Nanti akan menampilkan pemasukan, pengeluaran, dan sisa arus kas bulan ini.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection