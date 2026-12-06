@extends('layouts.app')

@section('content')
    @php
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $periodLabel = ($months[$selectedMonth] ?? '') . ' ' . $selectedYear;
        $prevPeriodLabel = ($months[$prevMonth] ?? '') . ' ' . $prevYear;
    @endphp

    {{-- Filter Bulan & Tahun --}}
    <div class="soft-card mb-3">
        <div class="soft-card-body py-3">
            <form method="GET" action="{{ route('dashboard') }}" class="row align-items-end">
                <div class="col-md-4 mb-2 mb-md-0">
                    <label for="dash-month" class="small font-weight-bold mb-1">Bulan</label>
                    <select name="month" id="dash-month" class="form-control form-control-sm" style="border-radius: 12px;">
                        @foreach ($months as $mNum => $mName)
                            <option value="{{ $mNum }}" {{ (int) $selectedMonth === $mNum ? 'selected' : '' }}>
                                {{ $mName }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-2 mb-md-0">
                    <label for="dash-year" class="small font-weight-bold mb-1">Tahun</label>
                    <input type="number" name="year" id="dash-year" class="form-control form-control-sm"
                        style="border-radius: 12px;" min="2000" max="2100" value="{{ $selectedYear }}">
                </div>

                <div class="col-md-5 d-flex">
                    <button type="submit" class="btn btn-sm btn-soft-blue mr-2">
                        <i class="fa fa-calendar mr-1"></i>Tampilkan Periode
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light border mr-2" style="border-radius: 12px;">
                        Bulan Ini
                    </a>
                    <a href="{{ route('account-mutation.create') }}" class="btn btn-sm btn-soft-yellow ml-auto">
                        <i class="fa fa-plus mr-1"></i>Input Mutasi
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Baris 1: Saldo Akhir Aset (Kumulatif s.d. Akhir Periode) --}}
    <div class="row mb-2">
        <div class="col-md-4 mb-3">
            <div class="stat-tile stat-tile-blue h-100">
                <div class="small font-weight-semibold mb-1"><i class="fa fa-university mr-1"></i>Total Aset (Saldo Akhir)</div>
                <div class="h5 font-weight-bold mb-1">Rp{{ number_format($totalAssetBalance, 0, ',', '.') }}</div>
                <div class="small text-muted">Kas + Pools s.d. {{ $periodLabel }}</div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stat-tile stat-tile-mint h-100">
                <div class="small font-weight-semibold mb-1"><i class="fa fa-credit-card mr-1"></i>Total Kas (Sisa Saldo)</div>
                <div class="h5 font-weight-bold mb-1">Rp{{ number_format($totalCashBalance, 0, ',', '.') }}</div>
                <div class="small text-muted">Akun kas aktif (1.01.xx)</div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stat-tile stat-tile-yellow h-100">
                <div class="small font-weight-semibold mb-1"><i class="fa fa-database mr-1"></i>Total Saldo Pools</div>
                <div class="h5 font-weight-bold mb-1">Rp{{ number_format($totalPoolBalance, 0, ',', '.') }}</div>
                <div class="small text-muted">Target acuan: Rp32.500.000</div>
            </div>
        </div>
    </div>

    {{-- Baris 2: Ringkasan Bulanan & Perbandingan Pengeluaran Bulan Lalu vs Bulan Ini --}}
    <div class="row mb-3">
        <div class="col-md-3 mb-3">
            <div class="soft-card h-100">
                <div class="soft-card-body py-3">
                    <div class="small text-muted mb-1"><i class="fa fa-arrow-down text-info mr-1"></i>Pemasukan ({{ $periodLabel }})</div>
                    <div class="h6 font-weight-bold mb-1">Rp{{ number_format($totalIncome, 0, ',', '.') }}</div>
                    <div class="small text-muted">Acuan gaji: Rp9.500.000</div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="soft-card h-100">
                <div class="soft-card-body py-3">
                    <div class="small text-muted mb-1"><i class="fa fa-arrow-up text-warning mr-1"></i>Pengeluaran ({{ $periodLabel }})</div>
                    <div class="h6 font-weight-bold mb-1">Rp{{ number_format($totalExpense, 0, ',', '.') }}</div>
                    <div class="small text-muted">
                        Bulan lalu ({{ $prevPeriodLabel }}): <strong>Rp{{ number_format($prevMonthExpense, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="soft-card h-100">
                <div class="soft-card-body py-3">
                    <div class="small text-muted mb-1"><i class="fa fa-exchange mr-1"></i>Selisih vs Bulan Lalu</div>
                    @if ($expenseDiff > 0)
                        <div class="h6 font-weight-bold text-danger mb-1">+Rp{{ number_format($expenseDiff, 0, ',', '.') }}</div>
                        <div class="small text-danger">Pengeluaran naik dari {{ $prevPeriodLabel }}</div>
                    @elseif ($expenseDiff < 0)
                        <div class="h6 font-weight-bold text-success mb-1">-Rp{{ number_format(abs($expenseDiff), 0, ',', '.') }}</div>
                        <div class="small text-success">Pengeluaran lebih hemat dari {{ $prevPeriodLabel }}</div>
                    @else
                        <div class="h6 font-weight-bold mb-1">Rp0</div>
                        <div class="small text-muted">Sama dengan {{ $prevPeriodLabel }}</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="soft-card h-100">
                <div class="soft-card-body py-3">
                    <div class="small text-muted mb-1"><i class="fa fa-shopping-bag text-success mr-1"></i>Total Belanja ({{ $periodLabel }})</div>
                    <div class="h6 font-weight-bold mb-1">Rp{{ number_format($totalShopping, 0, ',', '.') }}</div>
                    <div class="small text-muted">Alokasi pool bulan ini: Rp{{ number_format($totalPoolAllocation, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris 3: Diagram Bulat Pengeluaran & Rincian Kas/Pools --}}
    <div class="row">
        <div class="col-lg-6 mb-3">
            <div class="soft-card h-100">
                <div class="soft-card-header d-flex align-items-center justify-content-between">
                    <span class="font-weight-bold"><i class="fa fa-pie-chart mr-2 text-warning"></i>Diagram Pengeluaran — {{ $periodLabel }}</span>
                    <span class="badge badge-pill px-3 py-1" style="background:#ffedd5; color:#d97706;">Doughnut</span>
                </div>
                <div class="soft-card-body d-flex align-items-center justify-content-center" style="min-height: 290px;">
                    @if (count($expenseBreakdown) > 0)
                        <div style="width: 100%; max-width: 340px;">
                            <canvas id="expenseDoughnutChart"></canvas>
                        </div>
                    @else
                        <div class="text-center text-muted small">
                            <i class="fa fa-info-circle fa-2x mb-2 d-block text-muted"></i>
                            Belum ada pengeluaran terposting pada periode <strong>{{ $periodLabel }}</strong>.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-3">
            <div class="soft-card h-100">
                <div class="soft-card-header d-flex align-items-center justify-content-between">
                    <span class="font-weight-bold"><i class="fa fa-wallet mr-2 text-info"></i>Rincian Sisa Saldo Kas &amp; Pools</span>
                    <span class="badge badge-pill px-3 py-1" style="background:#e0f2fe; color:#0284c7;">
                        Selisih Bulanan: Rp{{ number_format($netCashflow, 0, ',', '.') }}
                    </span>
                </div>
                <div class="soft-card-body">
                    <div class="small font-weight-bold text-muted mb-2">Kas (1.01.xx)</div>
                    <div class="table-responsive mb-3">
                        <table class="table table-sm table-hover mb-0 small">
                            <tbody>
                                @forelse ($cashAccounts as $acc)
                                    <tr>
                                        <td>{{ $acc['label'] }}</td>
                                        <td class="text-right font-weight-bold">Rp{{ number_format($acc['balance'], 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-muted">Belum ada mutasi kas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="small font-weight-bold text-muted mb-2">Pools (1.02.xx)</div>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0 small">
                            <tbody>
                                @forelse ($poolAccounts as $pool)
                                    <tr>
                                        <td>{{ $pool['label'] }}</td>
                                        <td class="text-right font-weight-bold">Rp{{ number_format($pool['balance'], 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-muted">Belum ada alokasi pool.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    @if (count($expenseBreakdown) > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            (function () {
                const breakdown = @json($expenseBreakdown);
                const ctx = document.getElementById('expenseDoughnutChart');
                if (!ctx || !Array.isArray(breakdown) || !breakdown.length) return;

                const palette = [
                    '#fbbf24', '#38bdf8', '#34d399', '#fb7185',
                    '#a78bfa', '#f97316', '#2dd4bf', '#94a3b8'
                ];

                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: breakdown.map((i) => i.label),
                        datasets: [{
                            data: breakdown.map((i) => i.amount),
                            backgroundColor: breakdown.map((_, idx) => palette[idx % palette.length]),
                            borderColor: '#ffffff',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        cutout: '62%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 12,
                                    font: { size: 11 }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        const val = Number(context.raw || 0);
                                        return ' Rp' + val.toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
            })();
        </script>
    @endif
@endsection