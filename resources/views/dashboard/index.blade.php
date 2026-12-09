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
        #dashboardCoaModal .dataTables_wrapper .dataTables_filter input,
        #dashboardCoaModal .dataTables_wrapper .dataTables_length select {
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 2px 8px;
            font-size: 0.78rem;
        }
        #dashboardCoaModal .pagination .page-link {
            border-radius: 8px;
            margin: 0 2px;
            font-size: 0.78rem;
        }
        #dashboardCoaModal .pagination .page-item.active .page-link {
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

        $assetAccounts = array_merge($cashAccounts ?? [], $poolAccounts ?? []);
        $expenseModalItems = array_map(function ($row) {
            return [
                'label' => $row['label'] ?? '-',
                'balance' => (int) ($row['amount'] ?? 0),
            ];
        }, $expenseBreakdown ?? []);

        $modalPayload = [
            'assets' => [
                'title' => 'Rincian Total Aset (Saldo Akhir)',
                'subtitle' => 'Mutasi Kas (1.01.xx) & Pools (1.02.xx) s.d. ' . $periodLabel . ' (urut tanggal terbaru)',
                'total' => (int) ($totalAssetBalance ?? 0),
                'items' => $assetAccounts,
                'transactions' => $modalTransactions['assets'] ?? [],
            ],
            'cash' => [
                'title' => 'Rincian Total Kas (Sisa Saldo)',
                'subtitle' => 'Mutasi COA Kas aktif (1.01.xx) s.d. ' . $periodLabel . ' (urut tanggal terbaru)',
                'total' => (int) ($totalCashBalance ?? 0),
                'items' => $cashAccounts ?? [],
                'transactions' => $modalTransactions['cash'] ?? [],
            ],
            'pools' => [
                'title' => 'Rincian Total Saldo Pools',
                'subtitle' => 'Mutasi COA Pools (1.02.xx) s.d. ' . $periodLabel . ' (urut tanggal terbaru)',
                'total' => (int) ($totalPoolBalance ?? 0),
                'items' => $poolAccounts ?? [],
                'transactions' => $modalTransactions['pools'] ?? [],
            ],
            'expenses' => [
                'title' => 'Rincian Pengeluaran (' . $periodLabel . ')',
                'subtitle' => 'Mutasi COA Expense bulan ' . $periodLabel . ' (urut tanggal terbaru)',
                'total' => (int) ($totalExpense ?? 0),
                'items' => $expenseModalItems,
                'transactions' => $modalTransactions['expenses'] ?? [],
            ],
        ];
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

    {{-- Baris 1: Saldo Akhir Aset (Kumulatif s.d. Akhir Periode — Klik untuk Modal Rincian COA) --}}
    <div class="row mb-2">
        <div class="col-md-4 mb-3">
            <div role="button"
                 tabindex="0"
                 class="stat-tile stat-tile-blue clickable-stat h-100"
                 data-toggle="modal"
                 data-target="#dashboardCoaModal"
                 data-modal-key="assets"
                 title="Klik untuk melihat rincian mutasi COA pembentuk Total Aset">
                <div class="d-flex align-items-center justify-content-between small font-weight-semibold mb-1">
                    <span><i class="fa fa-university mr-1"></i>Total Aset (Saldo Akhir)</span>
                    <span class="small"><i class="fa fa-search-plus"></i> Detail COA</span>
                </div>
                <div class="h5 font-weight-bold mb-1">Rp{{ number_format($totalAssetBalance, 0, ',', '.') }}</div>
                <div class="small text-muted">Kas + Pools s.d. {{ $periodLabel }} · Klik untuk detail</div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div role="button"
                 tabindex="0"
                 class="stat-tile stat-tile-mint clickable-stat h-100"
                 data-toggle="modal"
                 data-target="#dashboardCoaModal"
                 data-modal-key="cash"
                 title="Klik untuk melihat rincian mutasi COA pembentuk Total Kas">
                <div class="d-flex align-items-center justify-content-between small font-weight-semibold mb-1">
                    <span><i class="fa fa-credit-card mr-1"></i>Total Kas (Sisa Saldo)</span>
                    <span class="small"><i class="fa fa-search-plus"></i> Detail COA</span>
                </div>
                <div class="h5 font-weight-bold mb-1">Rp{{ number_format($totalCashBalance, 0, ',', '.') }}</div>
                <div class="small text-muted">Akun kas aktif (1.01.xx) · Klik untuk detail</div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div role="button"
                 tabindex="0"
                 class="stat-tile stat-tile-yellow clickable-stat h-100"
                 data-toggle="modal"
                 data-target="#dashboardCoaModal"
                 data-modal-key="pools"
                 title="Klik untuk melihat rincian mutasi COA pembentuk Total Saldo Pools">
                <div class="d-flex align-items-center justify-content-between small font-weight-semibold mb-1">
                    <span><i class="fa fa-database mr-1"></i>Total Saldo Pools</span>
                    <span class="small"><i class="fa fa-search-plus"></i> Detail COA</span>
                </div>
                <div class="h5 font-weight-bold mb-1">Rp{{ number_format($totalPoolBalance, 0, ',', '.') }}</div>
                <div class="small text-muted">Target acuan: Rp32.500.000 · Klik untuk detail</div>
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
            <div role="button"
                 tabindex="0"
                 class="soft-card clickable-stat h-100"
                 data-toggle="modal"
                 data-target="#dashboardCoaModal"
                 data-modal-key="expenses"
                 title="Klik untuk melihat rincian mutasi COA Pengeluaran bulan {{ $periodLabel }}">
                <div class="soft-card-body py-3">
                    <div class="d-flex align-items-center justify-content-between small text-muted mb-1">
                        <span><i class="fa fa-arrow-up text-warning mr-1"></i>Pengeluaran ({{ $periodLabel }})</span>
                        <span class="text-primary"><i class="fa fa-search-plus"></i> Detail</span>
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

    {{-- Modal Rincian COA & Transaksi (DataTables + Urut Tanggal DESC) --}}
    <div class="modal fade" id="dashboardCoaModal" tabindex="-1" role="dialog" aria-labelledby="dashboardCoaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow" style="border-radius: 20px;">
                <div class="modal-header border-bottom" style="border-color: #f1f5f9 !important;">
                    <div>
                        <h6 class="modal-title font-weight-bold mb-0" id="dashboardCoaModalLabel">
                            <i class="fa fa-list-alt text-primary mr-2"></i><span id="modalCoaTitle">Rincian COA</span>
                        </h6>
                        <small class="text-muted" id="modalCoaSubtitle">-</small>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    {{-- Ringkasan Saldo per COA --}}
                    <div class="mb-3">
                        <div class="small font-weight-bold text-muted mb-2">Ringkasan per COA</div>
                        <div class="table-responsive">
                            <table class="table table-hover table-sm mb-0 small">
                                <thead class="thead-light">
                                    <tr>
                                        <th>COA</th>
                                        <th class="text-right">Nominal / Saldo</th>
                                        <th class="text-right">Porsi</th>
                                    </tr>
                                </thead>
                                <tbody id="modalCoaSummaryBody"></tbody>
                                <tfoot>
                                    <tr class="font-weight-bold" style="background: #fafaf9;">
                                        <td>Total</td>
                                        <td class="text-right" id="modalCoaTotal">Rp0</td>
                                        <td class="text-right">100%</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    {{-- Tabel Rincian Mutasi (Tanggal, COA, Nominal, Note Detail, Note Master) + DataTables Paging --}}
                    <div>
                        <div class="small font-weight-bold text-muted mb-2">
                            Rincian Mutasi <span class="badge badge-light border ml-1">Urut Tanggal DESC</span>
                        </div>
                        <div class="table-responsive">
                            <table id="modalTransactionsTable" class="table table-hover table-striped table-sm mb-0 small w-100">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-nowrap">Tanggal</th>
                                        <th>COA</th>
                                        <th class="text-right text-nowrap">Nominal</th>
                                        <th>Note Detail</th>
                                        <th>Note Master</th>
                                    </tr>
                                </thead>
                                <tbody id="modalTransactionsBody"></tbody>
                            </table>
                        </div>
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

    <script>
        (function () {
            const MODAL_PAYLOAD = @json($modalPayload);
            const titleEl = document.getElementById('modalCoaTitle');
            const subtitleEl = document.getElementById('modalCoaSubtitle');
            const summaryBodyEl = document.getElementById('modalCoaSummaryBody');
            const totalEl = document.getElementById('modalCoaTotal');
            const txBodyEl = document.getElementById('modalTransactionsBody');
            const modalEl = document.getElementById('dashboardCoaModal');

            let dtInstance = null;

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

            function destroyDataTable() {
                if (window.jQuery && window.jQuery.fn && window.jQuery.fn.DataTable) {
                    if (dtInstance) {
                        dtInstance.destroy();
                        dtInstance = null;
                    } else if (window.jQuery.fn.DataTable.isDataTable('#modalTransactionsTable')) {
                        window.jQuery('#modalTransactionsTable').DataTable().destroy();
                    }
                }
            }

            function initDataTable() {
                if (window.jQuery && window.jQuery.fn && window.jQuery.fn.DataTable) {
                    dtInstance = window.jQuery('#modalTransactionsTable').DataTable({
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

            function renderModal(key) {
                const group = MODAL_PAYLOAD[key];
                if (!group) return;

                destroyDataTable();

                titleEl.textContent = group.title || 'Rincian COA';
                subtitleEl.textContent = group.subtitle || '';
                totalEl.textContent = formatRp(group.total);

                // 1. Render ringkasan per COA
                const items = Array.isArray(group.items) ? group.items : [];
                const absTotal = Math.abs(Number(group.total || 0));

                if (!items.length) {
                    summaryBodyEl.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-2">Belum ada data COA pada kelompok ini.</td></tr>';
                } else {
                    summaryBodyEl.innerHTML = items.map((item) => {
                        const bal = Number(item.balance || 0);
                        const pct = absTotal > 0 ? ((Math.abs(bal) / absTotal) * 100).toFixed(1) + '%' : '0.0%';

                        return '<tr>'
                            + '<td class="font-weight-semibold">' + escapeHtml(item.label) + '</td>'
                            + '<td class="text-right font-weight-bold text-nowrap">' + formatRp(bal) + '</td>'
                            + '<td class="text-right text-muted text-nowrap">' + pct + '</td>'
                            + '</tr>';
                    }).join('');
                }

                // 2. Render transaksi (sudah urut tanggal desc) untuk DataTables
                const txs = Array.isArray(group.transactions) ? group.transactions : [];
                txBodyEl.innerHTML = txs.map((tx) => {
                    const isoDate = escapeHtml(String(tx.date || '').slice(0, 10));
                    const dispDate = escapeHtml(formatDateDisplay(tx.date));
                    const amt = Number(tx.amount || 0);

                    return '<tr>'
                        + '<td class="text-nowrap" data-order="' + isoDate + '">' + dispDate + '</td>'
                        + '<td class="font-weight-semibold">' + escapeHtml(tx.coa) + '</td>'
                        + '<td class="text-right font-weight-bold text-nowrap" data-order="' + amt + '">' + formatRp(amt) + '</td>'
                        + '<td>' + escapeHtml(tx.detail_note) + '</td>'
                        + '<td>' + escapeHtml(tx.master_note) + '</td>'
                        + '</tr>';
                }).join('');

                initDataTable();
            }

            function showModal(key) {
                renderModal(key);

                if (window.jQuery && typeof window.jQuery(modalEl).modal === 'function') {
                    window.jQuery(modalEl).modal('show');
                    return;
                }

                if (modalEl) {
                    modalEl.classList.add('show');
                    modalEl.style.display = 'block';
                    modalEl.removeAttribute('aria-hidden');
                }
            }

            function hideFallbackModal() {
                if (!modalEl) return;
                if (window.jQuery && typeof window.jQuery(modalEl).modal === 'function') {
                    window.jQuery(modalEl).modal('hide');
                }
                modalEl.classList.remove('show');
                modalEl.style.display = 'none';
                modalEl.setAttribute('aria-hidden', 'true');
            }

            document.querySelectorAll('[data-modal-key]').forEach((card) => {
                card.addEventListener('click', function (e) {
                    e.preventDefault();
                    showModal(this.getAttribute('data-modal-key'));
                });

                card.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        showModal(this.getAttribute('data-modal-key'));
                    }
                });
            });

            if (modalEl) {
                modalEl.querySelectorAll('[data-dismiss="modal"]').forEach((btn) => {
                    btn.addEventListener('click', hideFallbackModal);
                });
                modalEl.addEventListener('click', function (e) {
                    if (e.target === modalEl) {
                        hideFallbackModal();
                    }
                });
            }
        })();
    </script>
@endsection