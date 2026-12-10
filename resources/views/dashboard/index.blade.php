@extends('layouts.app')

@section('link')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">
@endsection

@section('content')
    <style>
        .clickable-stat {
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .clickable-stat:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08);
        }
        .clickable-stat:focus {
            outline: 2px solid #0284c7;
            outline-offset: 2px;
        }
        .modal .dataTables_wrapper .dataTables_filter input,
        .modal .dataTables_wrapper .dataTables_length select {
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 2px 8px;
            font-size: 0.78rem;
        }
        .modal .pagination .page-link {
            border-radius: 8px;
            margin: 0 2px;
            font-size: 0.78rem;
        }
        .modal .pagination .page-item.active .page-link {
            background-color: #fde68a;
            border-color: #f59e0b;
            color: #1e293b;
            font-weight: 700;
        }
    </style>

    @php
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $periodLabel = ($months[$selectedMonth] ?? '') . ' ' . $selectedYear;
        $prevPeriodLabel = ($months[$prevMonth] ?? '') . ' ' . $prevYear;

        $assetList = $assetAccounts ?? array_merge($cashAccounts ?? [], $poolAccounts ?? []);
        $chartItems = $chartExpenseBreakdown ?? [];

        $balanceModalPayload = [
            'assets' => [
                'title' => 'Saldo Akhir — Total Aset',
                'subtitle' => 'Saldo akhir per COA Kas (1.01.xx) & Pools (1.02.xx) s.d. ' . $periodLabel,
                'total' => (int) ($totalAssetBalance ?? 0),
                'items' => $assetList,
            ],
            'cash' => [
                'title' => 'Saldo Akhir — Total Kas',
                'subtitle' => 'Saldo akhir per COA Kas (1.01.xx) s.d. ' . $periodLabel,
                'total' => (int) ($totalCashBalance ?? 0),
                'items' => $cashAccounts ?? [],
            ],
            'pools' => [
                'title' => 'Saldo Akhir — Total Pool',
                'subtitle' => 'Saldo akhir per COA Pools (1.02.xx) s.d. ' . $periodLabel,
                'total' => (int) ($totalPoolBalance ?? 0),
                'items' => $poolAccounts ?? [],
            ],
        ];

        $expenseHistoryItems = $expenseBreakdown ?? [];
    @endphp

    {{-- Banner Status Grup User Login --}}
    @if (!empty($activeGroup))
        <div class="soft-card mb-3">
            <div class="soft-card-body py-2 px-3 d-flex flex-wrap align-items-center justify-content-between small">
                <div>
                    <i class="fa fa-home text-primary mr-1"></i>
                    Grup aktif Anda: <strong>{{ $activeGroup->group_name }}</strong>
                    <span class="badge badge-pill ml-1" style="background:#e0f2fe;color:#0284c7;">
                        {{ $activeGroup->role ?? 'member' }}
                    </span>
                </div>
                @if (!empty($userGroupRows) && count($userGroupRows) > 1)
                    <div class="text-muted">
                        Semua grup:
                        @foreach ($userGroupRows as $ug)
                            <span class="badge badge-light border">{{ $ug->group_name }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="alert alert-warning small mb-3" style="border-radius: 14px;">
            <i class="fa fa-info-circle mr-1"></i>
            Akun <strong>{{ $user->name ?? 'Anda' }}</strong> belum terdaftar di grup mana pun. Hubungi admin atau masuk ke grup terlebih dahulu untuk melihat data keuangan grup.
        </div>
    @endif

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

    {{-- Baris 1: Saldo Akhir Aset, Kas, & Pool (Klik -> Modal Saldo Akhir per COA) --}}
    <div class="row mb-2">
        <div class="col-md-4 mb-3">
            <div role="button"
                 tabindex="0"
                 class="stat-tile stat-tile-blue clickable-stat h-100"
                 data-balance-modal-key="assets"
                 title="Klik untuk melihat saldo akhir per COA Total Aset">
                <div class="d-flex align-items-center justify-content-between small font-weight-semibold mb-1">
                    <span><i class="fa fa-university mr-1"></i>Total Aset (Saldo Akhir)</span>
                    <span class="small"><i class="fa fa-search-plus"></i> Saldo Akhir</span>
                </div>
                <div class="h5 font-weight-bold mb-1">Rp{{ number_format($totalAssetBalance, 0, ',', '.') }}</div>
                <div class="small text-muted">Saldo akhir Kas + Pools s.d. {{ $periodLabel }}</div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div role="button"
                 tabindex="0"
                 class="stat-tile stat-tile-mint clickable-stat h-100"
                 data-balance-modal-key="cash"
                 title="Klik untuk melihat saldo akhir per COA Total Kas">
                <div class="d-flex align-items-center justify-content-between small font-weight-semibold mb-1">
                    <span><i class="fa fa-credit-card mr-1"></i>Total Kas (Saldo Akhir)</span>
                    <span class="small"><i class="fa fa-search-plus"></i> Saldo Akhir</span>
                </div>
                <div class="h5 font-weight-bold mb-1">Rp{{ number_format($totalCashBalance, 0, ',', '.') }}</div>
                <div class="small text-muted">Saldo akhir COA Kas (1.01.xx) s.d. {{ $periodLabel }}</div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div role="button"
                 tabindex="0"
                 class="stat-tile stat-tile-yellow clickable-stat h-100"
                 data-balance-modal-key="pools"
                 title="Klik untuk melihat saldo akhir per COA Total Pool">
                <div class="d-flex align-items-center justify-content-between small font-weight-semibold mb-1">
                    <span><i class="fa fa-database mr-1"></i>Total Saldo Pools (Saldo Akhir)</span>
                    <span class="small"><i class="fa fa-search-plus"></i> Saldo Akhir</span>
                </div>
                <div class="h5 font-weight-bold mb-1">Rp{{ number_format($totalPoolBalance, 0, ',', '.') }}</div>
                <div class="small text-muted">Saldo akhir COA Pools (1.02.xx) s.d. {{ $periodLabel }}</div>
            </div>
        </div>
    </div>

    {{-- Baris 2: Ringkasan Bulanan (Pengeluaran -> Klik Buka Modal History DataTables) --}}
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
            <div role="button"
                 tabindex="0"
                 id="openExpenseHistoryCard"
                 class="soft-card clickable-stat h-100"
                 title="Klik untuk melihat history pengeluaran {{ $periodLabel }}">
                <div class="soft-card-body py-3">
                    <div class="d-flex align-items-center justify-content-between small text-muted mb-1">
                        <span><i class="fa fa-arrow-up text-warning mr-1"></i>Pengeluaran ({{ $periodLabel }})</span>
                        <span class="text-primary"><i class="fa fa-history"></i> History</span>
                    </div>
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

    {{-- Baris 3: Diagram Pengeluaran Doughnut & Saldo Akhir Kas/Pools --}}
    <div class="row">
        <div class="col-lg-6 mb-3">
            <div class="soft-card h-100">
                <div class="soft-card-header d-flex align-items-center justify-content-between">
                    <span class="font-weight-bold"><i class="fa fa-pie-chart mr-2 text-warning"></i>Diagram Pengeluaran — {{ $periodLabel }}</span>
                    <span class="badge badge-pill px-3 py-1" style="background:#ffedd5; color:#d97706;">Doughnut</span>
                </div>
                <div class="soft-card-body d-flex align-items-center justify-content-center" style="min-height: 290px;">
                    @if (count($chartItems) > 0)
                        <div style="width: 100%; max-width: 340px;">
                            <canvas id="expenseDoughnutChart"></canvas>
                        </div>
                    @else
                        <div class="text-center text-muted small">
                            <i class="fa fa-info-circle fa-2x mb-2 d-block text-muted"></i>
                            Belum ada pengeluaran pada periode <strong>{{ $periodLabel }}</strong>.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-3">
            <div class="soft-card h-100">
                <div class="soft-card-header d-flex align-items-center justify-content-between">
                    <span class="font-weight-bold"><i class="fa fa-wallet mr-2 text-info"></i>Saldo Akhir Kas &amp; Pools ({{ $periodLabel }})</span>
                    <span class="badge badge-pill px-3 py-1" style="background:#e0f2fe; color:#0284c7;">
                        Selisih Bulanan: Rp{{ number_format($netCashflow, 0, ',', '.') }}
                    </span>
                </div>
                <div class="soft-card-body">
                    <div class="small font-weight-bold text-muted mb-2">Saldo Akhir Kas (1.01.xx)</div>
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
                                        <td colspan="2" class="text-muted">Belum ada saldo kas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="small font-weight-bold text-muted mb-2">Saldo Akhir Pools (1.02.xx)</div>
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
                                        <td colspan="2" class="text-muted">Belum ada saldo pool.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris 4: Card Anggota Grup Dinamis dari Tabel groups --}}
    <div class="row">
        <div class="col-12 mb-3">
            <div class="soft-card">
                <div class="soft-card-header d-flex align-items-center justify-content-between">
                    <span class="font-weight-bold">
                        <i class="fa fa-users mr-2 text-primary"></i>
                        @if (!empty($activeGroup))
                            Anggota {{ $activeGroup->group_name }}
                        @else
                            Status Grup User
                        @endif
                    </span>
                    <span class="badge badge-pill px-3 py-1" style="background:#e0f2fe; color:#0284c7;">
                        {{ ($groupMembers ?? collect())->count() }} Anggota
                    </span>
                </div>
                <div class="soft-card-body">
                    @if (empty($activeGroup))
                        <div class="small text-muted mb-0">
                            Anda belum terdaftar di grup mana pun.
                        </div>
                    @elseif (!empty($groupMembers) && count($groupMembers) > 0)
                        <div class="row">
                            @foreach ($groupMembers as $member)
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="d-flex align-items-center justify-content-between p-2 border"
                                         style="border-radius: 12px; border-color: #f1f5f9 !important; background: #fafaf9;">
                                        <div>
                                            <div class="small font-weight-bold">{{ $member->name }}</div>
                                            <div class="small text-muted">
                                                {{ '@' . $member->username }}
                                                @if (!empty($member->group_name))
                                                    · <span class="text-info">{{ $member->group_name }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <span class="badge badge-pill px-2 py-1"
                                              style="{{ ($member->role ?? '') === 'owner' ? 'background:#ffedd5;color:#d97706;' : 'background:#e0f2fe;color:#0284c7;' }}">
                                            {{ $member->role ?? 'member' }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="small text-muted mb-0">
                            Belum ada data anggota pada grup <strong>{{ $activeGroup->group_name }}</strong>.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Saldo Akhir per COA (Total Aset, Total Kas, Total Pool) --}}
    <div class="modal fade" id="dashboardBalanceModal" tabindex="-1" role="dialog" aria-labelledby="dashboardBalanceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow" style="border-radius: 20px;">
                <div class="modal-header border-bottom" style="border-color: #f1f5f9 !important;">
                    <div>
                        <h6 class="modal-title font-weight-bold mb-0" id="dashboardBalanceModalLabel">
                            <i class="fa fa-list-alt text-primary mr-2"></i><span id="balanceModalTitle">Saldo Akhir per COA</span>
                        </h6>
                        <small class="text-muted" id="balanceModalSubtitle">-</small>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0 small">
                            <thead class="thead-light">
                                <tr>
                                    <th>COA</th>
                                    <th class="text-right">Saldo Akhir</th>
                                    <th class="text-right">Porsi</th>
                                </tr>
                            </thead>
                            <tbody id="balanceModalBody"></tbody>
                            <tfoot>
                                <tr class="font-weight-bold" style="background: #fafaf9;">
                                    <td>Total</td>
                                    <td class="text-right" id="balanceModalTotal">Rp0</td>
                                    <td class="text-right">100%</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="modal-footer border-top" style="border-color: #f1f5f9 !important;">
                    <a href="{{ route('general-ledger.index') }}" class="btn btn-sm btn-soft-blue">
                        <i class="fa fa-book mr-1"></i>Buka General Ledger
                    </a>
                    <button type="button" class="btn btn-sm btn-soft-yellow" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal History Pengeluaran (Per Detail + DataTables Paging + Urut Tanggal DESC) --}}
    <div class="modal fade" id="expenseHistoryModal" tabindex="-1" role="dialog" aria-labelledby="expenseHistoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow" style="border-radius: 20px;">
                <div class="modal-header border-bottom" style="border-color: #f1f5f9 !important;">
                    <div>
                        <h6 class="modal-title font-weight-bold mb-0" id="expenseHistoryModalLabel">
                            <i class="fa fa-history text-warning mr-2"></i>History Pengeluaran ({{ $periodLabel }})
                        </h6>
                        <small class="text-muted">Rincian per detail · Urut Tanggal DESC</small>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="table-responsive">
                        <table id="expenseHistoryDataTable" class="table table-hover table-striped table-sm mb-0 small w-100">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-nowrap">Tanggal</th>
                                    <th>COA</th>
                                    <th>Note</th>
                                    <th>Description</th>
                                    <th class="text-right text-nowrap">Nominal</th>
                                </tr>
                            </thead>
                            <tbody id="expenseHistoryBody"></tbody>
                            <tfoot>
                                <tr class="font-weight-bold" style="background: #fafaf9;">
                                    <td colspan="4" class="text-right">Total Pengeluaran</td>
                                    <td class="text-right" id="expenseHistoryTotal">Rp{{ number_format($totalExpense, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="modal-footer border-top" style="border-color: #f1f5f9 !important;">
                    <a href="{{ route('general-ledger.index') }}" class="btn btn-sm btn-soft-blue">
                        <i class="fa fa-book mr-1"></i>Buka General Ledger
                    </a>
                    <button type="button" class="btn btn-sm btn-soft-yellow" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>

    @if (count($chartItems) > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            (function () {
                const breakdown = @json($chartItems);
                const ctx = document.getElementById('expenseDoughnutChart');
                if (!ctx || !Array.isArray(breakdown) || !breakdown.length) return;

                if (window.expenseDoughnutInstance && typeof window.expenseDoughnutInstance.destroy === 'function') {
                    window.expenseDoughnutInstance.destroy();
                }

                const palette = [
                    '#fbbf24', '#38bdf8', '#34d399', '#fb7185',
                    '#a78bfa', '#f97316', '#2dd4bf', '#94a3b8'
                ];

                window.expenseDoughnutInstance = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: breakdown.map((i) => i.label),
                        datasets: [{
                            data: breakdown.map((i) => Number(i.amount || 0)),
                            backgroundColor: breakdown.map((_, idx) => palette[idx % palette.length]),
                            borderColor: '#ffffff',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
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
                                        return ' ' + context.label + ': Rp' + val.toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
            })();
        </script>
    @endif

    <script>
        (function () {
            const BALANCE_PAYLOAD = @json($balanceModalPayload);
            const EXPENSE_HISTORY = @json($expenseHistoryItems);
            const TOTAL_EXPENSE = @json((int) ($totalExpense ?? 0));

            const balTitleEl = document.getElementById('balanceModalTitle');
            const balSubtitleEl = document.getElementById('balanceModalSubtitle');
            const balBodyEl = document.getElementById('balanceModalBody');
            const balTotalEl = document.getElementById('balanceModalTotal');
            const balModalEl = document.getElementById('dashboardBalanceModal');

            const expModalEl = document.getElementById('expenseHistoryModal');
            const expBodyEl = document.getElementById('expenseHistoryBody');
            const expTotalEl = document.getElementById('expenseHistoryTotal');

            let expDtInstance = null;

            function formatRp(amount) {
                const num = Number(amount || 0);
                const sign = num < 0 ? '-' : '';
                return sign + 'Rp' + Math.abs(num).toLocaleString('id-ID');
            }

            function formatDateDisplay(rawDate) {
                if (!rawDate) return '-';
                const parts = String(rawDate).slice(0, 10).split('-');
                if (parts.length === 3) {
                    return parts[2] + '-' + parts[1] + '-' + parts[0];
                }
                return String(rawDate);
            }

            function escapeHtml(val) {
                if (val === null || val === undefined || val === '') return '-';
                return String(val)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function openBsModal(el) {
                if (!el) return;
                if (window.jQuery && typeof window.jQuery(el).modal === 'function') {
                    window.jQuery(el).modal('show');
                    return;
                }
                el.classList.add('show');
                el.style.display = 'block';
                el.removeAttribute('aria-hidden');
            }

            function closeFallbackModal(el) {
                if (!el) return;
                if (window.jQuery && typeof window.jQuery(el).modal === 'function') {
                    window.jQuery(el).modal('hide');
                }
                el.classList.remove('show');
                el.style.display = 'none';
                el.setAttribute('aria-hidden', 'true');
            }

            function renderBalanceModal(key) {
                const group = BALANCE_PAYLOAD[key];
                if (!group) return;

                balTitleEl.textContent = group.title || 'Saldo Akhir per COA';
                balSubtitleEl.textContent = group.subtitle || '';
                balTotalEl.textContent = formatRp(group.total);

                const items = Array.isArray(group.items) ? group.items : [];
                const absTotal = Math.abs(Number(group.total || 0));

                if (!items.length) {
                    balBodyEl.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-3">Belum ada saldo COA pada kelompok ini.</td></tr>';
                    return;
                }

                balBodyEl.innerHTML = items.map((item) => {
                    const bal = Number(item.balance || 0);
                    const pct = absTotal > 0 ? ((Math.abs(bal) / absTotal) * 100).toFixed(1) + '%' : '0.0%';

                    return '<tr>'
                        + '<td class="font-weight-semibold">' + escapeHtml(item.label) + '</td>'
                        + '<td class="text-right font-weight-bold text-nowrap">' + formatRp(bal) + '</td>'
                        + '<td class="text-right text-muted text-nowrap">' + pct + '</td>'
                        + '</tr>';
                }).join('');
            }

            document.querySelectorAll('[data-balance-modal-key]').forEach((card) => {
                card.addEventListener('click', function (e) {
                    e.preventDefault();
                    renderBalanceModal(this.getAttribute('data-balance-modal-key'));
                    openBsModal(balModalEl);
                });

                card.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        renderBalanceModal(this.getAttribute('data-balance-modal-key'));
                        openBsModal(balModalEl);
                    }
                });
            });

            function destroyExpenseDataTable() {
                if (window.jQuery && window.jQuery.fn && window.jQuery.fn.DataTable) {
                    if (expDtInstance) {
                        expDtInstance.destroy();
                        expDtInstance = null;
                    } else if (window.jQuery.fn.DataTable.isDataTable('#expenseHistoryDataTable')) {
                        window.jQuery('#expenseHistoryDataTable').DataTable().destroy();
                    }
                }
            }

            function initExpenseDataTable() {
                if (window.jQuery && window.jQuery.fn && window.jQuery.fn.DataTable) {
                    expDtInstance = window.jQuery('#expenseHistoryDataTable').DataTable({
                        paging: true,
                        pageLength: 10,
                        lengthMenu: [5, 10, 25, 50],
                        searching: true,
                        info: true,
                        autoWidth: false,
                        order: [[0, 'desc']]
                    });
                }
            }

            function renderExpenseHistoryModal() {
                destroyExpenseDataTable();

                const rows = Array.isArray(EXPENSE_HISTORY) ? EXPENSE_HISTORY : [];
                expTotalEl.textContent = formatRp(TOTAL_EXPENSE);

                expBodyEl.innerHTML = rows.map((row) => {
                    const isoDate = escapeHtml(String(row.date || '').slice(0, 10));
                    const dispDate = escapeHtml(formatDateDisplay(row.date));
                    const amt = Number(row.amount || 0);

                    return '<tr>'
                        + '<td class="text-nowrap" data-order="' + isoDate + '">' + dispDate + '</td>'
                        + '<td class="font-weight-semibold">' + escapeHtml(row.label) + '</td>'
                        + '<td>' + escapeHtml(row.master_note) + '</td>'
                        + '<td>' + escapeHtml(row.detail_note) + '</td>'
                        + '<td class="text-right font-weight-bold text-nowrap" data-order="' + amt + '">' + formatRp(amt) + '</td>'
                        + '</tr>';
                }).join('');

                initExpenseDataTable();
            }

            const expCardEl = document.getElementById('openExpenseHistoryCard');
            if (expCardEl) {
                expCardEl.addEventListener('click', function (e) {
                    e.preventDefault();
                    renderExpenseHistoryModal();
                    openBsModal(expModalEl);
                });

                expCardEl.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        renderExpenseHistoryModal();
                        openBsModal(expModalEl);
                    }
                });
            }

            [balModalEl, expModalEl].forEach((mEl) => {
                if (!mEl) return;
                mEl.querySelectorAll('[data-dismiss="modal"]').forEach((btn) => {
                    btn.addEventListener('click', () => closeFallbackModal(mEl));
                });
                mEl.addEventListener('click', function (e) {
                    if (e.target === mEl) {
                        closeFallbackModal(mEl);
                    }
                });
            });
        })();
    </script>
@endsection