@extends('layouts.director', ['activeNav' => 'home'])

@section('head_extra')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@endsection

@section('style')
<style>
    .mp-donut-layout {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
    margin-top: 6px;
}

@media (min-width: 540px) {
    .mp-donut-layout {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }
}

.mp-donut-chart-box {
    width: 100%;
    max-width: 240px;
    flex-shrink: 0;
    margin: 0 auto;
}

@media (min-width: 540px) {
    .mp-donut-chart-box {
        width: 220px;
        margin: 0;
    }
}

.mp-donut-legend {
    flex: 1;
    width: 100%;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.mp-legend-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 8px 10px;
    border-radius: 12px;
    background: #fafaf9;
    border: 1px solid #f1f5f9;
    min-width: 0;
}

.mp-legend-left {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
    flex: 1;
}

.mp-legend-dot {
    width: 10px;
    height: 10px;
    border-radius: 999px;
    flex-shrink: 0;
}

.mp-legend-name {
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.mp-legend-right {
    display: flex;
    align-items: baseline;
    gap: 8px;
    flex-shrink: 0;
    text-align: right;
}

.mp-legend-pct {
    font-size: 13px;
    font-weight: 800;
    color: #0f172a;
}

.mp-legend-amt {
    font-size: 11px;
    font-weight: 700;
    color: #92400e;
}
    .mp-kpi-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-bottom: 14px;
    }

    @media (min-width: 768px) {
        .mp-kpi-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }

    .mp-kpi-btn {
        background: #ffffff;
        border: 1px solid #e7e5e4;
        border-radius: 16px;
        padding: 13px 14px;
        text-align: left;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.03);
        transition: transform 0.12s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        width: 100%;
    }

    .mp-kpi-btn:active {
        transform: scale(0.96);
    }

    .mp-kpi-btn:hover {
        border-color: #d97706;
        box-shadow: 0 5px 14px rgba(217, 119, 6, 0.12);
    }

    .mp-kpi-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 6px;
    }

    .mp-kpi-label {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
    }

    .mp-kpi-pill {
        width: 28px;
        height: 28px;
        border-radius: 10px;
        background: #fef3c7;
        color: #b45309;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    .mp-kpi-pill.is-sage {
        background: #d1fae5;
        color: #065f46;
    }

    .mp-kpi-pill.is-warn {
        background: #ffedd5;
        color: #c2410c;
    }

    .mp-kpi-value {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        line-height: 1.25;
        word-break: break-word;
    }

    .mp-kpi-sub {
        font-size: 11px;
        font-weight: 600;
        color: #92400e;
        margin-top: 3px;
    }

    .mp-tiles-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 14px;
    }

    .mp-tile-btn {
        background: #ffffff;
        border: 1px solid #e7e5e4;
        border-radius: 12px;
        padding: 12px 6px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: #31373d;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        transition: transform 0.12s ease, border-color 0.15s ease;
        cursor: pointer;
    }

    .mp-tile-btn:active {
        transform: scale(0.94);
    }

    .mp-tile-btn:hover {
        border-color: #fbbf24;
        color: #1e293b;
    }

    .mp-tile-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: linear-gradient(180deg, #fffbeb 0%, #fde68a 100%);
        color: #b45309;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 7px;
    }

    .mp-tile-icon.is-sage {
        background: linear-gradient(180deg, #ecfdf5 0%, #a7f3d0 100%);
        color: #065f46;
    }

    .mp-tile-icon.is-warm {
        background: linear-gradient(180deg, #fff7ed 0%, #fed7aa 100%);
        color: #c2410c;
    }

    .mp-tile-label {
        font-size: 11px;
        font-weight: 600;
        color: #31373d;
        text-align: center;
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
    }

    .mp-section-sub {
        margin: 14px 0 8px;
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .mp-activity-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 4px;
        border-bottom: 1px solid #f1f5f9;
    }

    .mp-activity-item:last-child {
        border-bottom: 0;
    }

    .mp-activity-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .mp-activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(180deg, #fef3c7 0%, #fde68a 100%);
        color: #b45309;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 14px;
    }

    .mp-activity-code {
        font-size: 13px;
        font-weight: 700;
        color: #92400e;
        margin: 0;
    }

    .mp-activity-desc {
        font-size: 12px;
        color: #64748b;
        margin: 2px 0 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .mp-activity-amount {
        font-size: 14px;
        font-weight: 800;
        color: #1e293b;
        white-space: nowrap;
    }

    .mp-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.5);
        z-index: 1080;
        display: none;
        align-items: flex-end;
        justify-content: center;
        padding: 0;
    }

    @media (min-width: 640px) {
        .mp-modal-backdrop {
            align-items: center;
            padding: 16px;
        }
    }

    .mp-modal-backdrop.is-open {
        display: flex;
    }

    .mp-modal-box {
        background: #ffffff;
        width: 100%;
        max-width: 580px;
        max-height: 85vh;
        border-radius: 24px 24px 0 0;
        padding: 16px 18px 22px;
        display: flex;
        flex-direction: column;
        box-shadow: 0 -10px 30px rgba(15, 23, 42, 0.2);
    }

    @media (min-width: 640px) {
        .mp-modal-box {
            border-radius: 22px;
            max-height: 82vh;
        }
    }

    .mp-modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f1f5f9;
    }

    .mp-modal-title {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: #1e293b;
    }

    .mp-close-btn {
        border: 1px solid #e7e5e4;
        background: #fafaf9;
        color: #334155;
        border-radius: 10px;
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .mp-sort-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin: 10px 0;
        flex-wrap: wrap;
    }

    .mp-sort-chip {
        border: 1px solid #e7e5e4;
        background: #fafaf9;
        color: #475569;
        border-radius: 999px;
        padding: 5px 11px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .mp-sort-chip.is-active {
        background: #fef3c7;
        border-color: #d97706;
        color: #92400e;
    }

    .mp-modal-list {
        overflow-y: auto;
        flex: 1;
    }

    .mp-exp-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 4px;
        border-bottom: 1px solid #f1f5f9;
    }

    .mp-exp-row:last-child {
        border-bottom: 0;
    }
</style>
@endsection

@section('content')
    @php
        $groupBadgeText = (isset($activeGroup) && !empty($activeGroup->group_name)) ? (string) $activeGroup->group_name : 'house1';
        $curMonth = isset($selectedMonth) ? (int) $selectedMonth : (int) date('n');
        $curYear = isset($selectedYear) ? (int) $selectedYear : (int) date('Y');

        $kasVal = (int) (isset($totalCashBalance) ? $totalCashBalance : 0);
        $poolVal = (int) (isset($totalPoolBalance) ? $totalPoolBalance : 0);
        $asetVal = (int) (isset($totalAssetBalance) ? $totalAssetBalance : ($kasVal + $poolVal));
        $pengeluaranVal = (int) (isset($totalExpense) ? $totalExpense : 0);

        $safeCashAccounts = (isset($cashAccounts) && is_array($cashAccounts)) ? $cashAccounts : [];
        $safePoolAccounts = (isset($poolAccounts) && is_array($poolAccounts)) ? $poolAccounts : [];
        $safeAssetAccounts = (isset($assetAccounts) && is_array($assetAccounts)) ? $assetAccounts : [];

        $safeChartBreakdown = (isset($chartExpenseBreakdown) && is_array($chartExpenseBreakdown)) ? $chartExpenseBreakdown : [];
        if (count($safeChartBreakdown) > 0) {
            $donutSeries = array_map(function ($row) {
                return max(0, (int) (isset($row['amount']) ? $row['amount'] : 0));
            }, $safeChartBreakdown);
            $donutLabels = array_map(function ($row) {
                return (string) (isset($row['label']) ? $row['label'] : 'Pengeluaran');
            }, $safeChartBreakdown);
        } else {
            $donutSeries = [max(0, $kasVal), max(0, $poolVal), max(0, $pengeluaranVal)];
            $donutLabels = ['Kas', 'Pool', 'Pengeluaran'];
        }

        $safeExpenseRows = (isset($expenseBreakdown) && is_array($expenseBreakdown)) ? $expenseBreakdown : [];
    @endphp

    <header class="mp-hero mp-hero--dashboard">
        <div class="mp-hero-inner mp-hero-inner--top">
            <div>
                <div class="mp-logo-box">
                    <i class="fa fa-pie-chart"></i>
                </div>
                <h1 class="mp-greeting">
                    <strong>Hello Director</strong><br>
                    Analyze data. Improve<br>
                    productivity
                </h1>
            </div>

            <span class="mp-badge-group mp-badge-group--hero">{{ $groupBadgeText }}</span>
        </div>
    </header>

    <main class="mp-main">
        <div class="mp-kpi-grid">
            <button type="button" class="mp-kpi-btn" id="btnMetricKas">
                <div class="mp-kpi-top">
                    <span class="mp-kpi-label">Kas</span>
                    <span class="mp-kpi-pill is-sage"><i class="fa fa-money"></i></span>
                </div>
                <div class="mp-kpi-value">Rp{{ number_format($kasVal, 0, ',', '.') }}</div>
                <div class="mp-kpi-sub">Tap lihat akun kas</div>
            </button>

            <button type="button" class="mp-kpi-btn" id="btnMetricPool">
                <div class="mp-kpi-top">
                    <span class="mp-kpi-label">Pool</span>
                    <span class="mp-kpi-pill"><i class="fa fa-database"></i></span>
                </div>
                <div class="mp-kpi-value">Rp{{ number_format($poolVal, 0, ',', '.') }}</div>
                <div class="mp-kpi-sub">Tap lihat akun pool</div>
            </button>

            <button type="button" class="mp-kpi-btn" id="btnMetricAset">
                <div class="mp-kpi-top">
                    <span class="mp-kpi-label">Total Aset</span>
                    <span class="mp-kpi-pill is-sage"><i class="fa fa-university"></i></span>
                </div>
                <div class="mp-kpi-value">Rp{{ number_format($asetVal, 0, ',', '.') }}</div>
                <div class="mp-kpi-sub">Kas + Pool</div>
            </button>

            <button type="button" class="mp-kpi-btn" id="btnOpenExpenseModal">
                <div class="mp-kpi-top">
                    <span class="mp-kpi-label">Pengeluaran</span>
                    <span class="mp-kpi-pill is-warn"><i class="fa fa-arrow-up"></i></span>
                </div>
                <div class="mp-kpi-value">Rp{{ number_format($pengeluaranVal, 0, ',', '.') }}</div>
                <div class="mp-kpi-sub">Tap detail (DESC)</div>
            </button>
        </div>

        <div class="mp-tiles-grid">
            <a href="{{ route('account-mutation.quick') }}" class="mp-tile-btn">
                <div class="mp-tile-icon"><i class="fa fa-bolt"></i></div>
                <span class="mp-tile-label">Quick Entry</span>
            </a>

            <a href="{{ route('account-mutation.index') }}" class="mp-tile-btn">
                <div class="mp-tile-icon is-sage"><i class="fa fa-exchange"></i></div>
                <span class="mp-tile-label">Mutasi</span>
            </a>

            <button type="button" class="mp-tile-btn" id="btnTileExpense">
                <div class="mp-tile-icon is-warn"><i class="fa fa-list-alt"></i></div>
                <span class="mp-tile-label">Pengeluaran</span>
            </button>

            <a href="{{ route('general-ledger.index') }}" class="mp-tile-btn">
                <div class="mp-tile-icon is-sage"><i class="fa fa-book"></i></div>
                <span class="mp-tile-label">Ledger</span>
            </a>

            <a href="{{ route('coa.index') }}" class="mp-tile-btn">
                <div class="mp-tile-icon"><i class="fa fa-sitemap"></i></div>
                <span class="mp-tile-label">COA</span>
            </a>

            <a href="{{ route('account-mutation.create') }}" class="mp-tile-btn">
                <div class="mp-tile-icon"><i class="fa fa-plus-circle"></i></div>
                <span class="mp-tile-label">Jurnal Baru</span>
            </a>

            <a href="{{ route('general-ledger.print') }}" class="mp-tile-btn">
                <div class="mp-tile-icon is-sage"><i class="fa fa-print"></i></div>
                <span class="mp-tile-label">Cetak GL</span>
            </a>

            <a href="{{ route('profile.edit') }}" class="mp-tile-btn">
                <div class="mp-tile-icon is-warm"><i class="fa fa-user"></i></div>
                <span class="mp-tile-label">Profil</span>
            </a>
        </div>

        <section class="mp-card">
            <div class="mp-card-head">
                <h2 class="mp-card-title">Diagram Doughnut</h2>
                <form method="GET" action="{{ route('dashboard') }}" style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                    <select name="month" class="mp-control" onchange="this.form.submit()">
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $curMonth === $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('M') }}
                            </option>
                        @endfor
                    </select>
                    <select name="year" class="mp-control" onchange="this.form.submit()">
                        @for ($y = date('Y') - 2; $y <= date('Y') + 1; $y++)
                            <option value="{{ $y }}" {{ $curYear === $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>
                    <button type="button" class="mp-btn-outline-amber" id="btnDetailPengeluaranInline">
                        <i class="fa fa-eye"></i>
                        <span>Detail DESC</span>
                    </button>
                </form>
            </div>

            <div class="mp-donut-layout">
    <div id="doughnutChart" class="mp-donut-chart-box"></div>
    <div id="doughnutCustomLegend" class="mp-donut-legend"></div>
</div>

            <div class="mp-section-sub">
                <span>Latest Expense Activity</span>
                <button type="button" id="btnSeeAllExpense" style="border:0; background:none; padding:0; font-size:12px; color:#b45309; font-weight:700; cursor:pointer;">
                    Lihat Semua ({{ count($safeExpenseRows) }})
                </button>
            </div>

            <div id="latestExpenseActivity">
                @forelse (array_slice($safeExpenseRows, 0, 5) as $exp)
                    @php
                        $expAmt = (int) (isset($exp['amount']) ? $exp['amount'] : 0);
                        $expDesc = !empty($exp['detail_note']) ? $exp['detail_note'] : (!empty($exp['master_note']) ? $exp['master_note'] : (isset($exp['label']) ? $exp['label'] : 'Pengeluaran'));
                    @endphp
                    <div class="mp-activity-item">
                        <div class="mp-activity-left">
                            <span class="mp-activity-icon"><i class="fa fa-arrow-up"></i></span>
                            <div style="min-width:0;">
                                <p class="mp-activity-code">{{ isset($exp['label']) ? $exp['label'] : 'Pengeluaran' }}</p>
                                <p class="mp-activity-desc">{{ $expDesc }} {{ !empty($exp['date']) ? ('• ' . $exp['date']) : '' }}</p>
                            </div>
                        </div>
                        <span class="mp-activity-amount">Rp{{ number_format($expAmt, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <div class="mp-activity-item">
                        <div class="mp-activity-left">
                            <span class="mp-activity-icon"><i class="fa fa-exchange"></i></span>
                            <div>
                                <p class="mp-activity-code">Belum ada pengeluaran pada periode ini</p>
                                <p class="mp-activity-desc">Tap Quick Entry untuk mencatat transaksi baru</p>
                            </div>
                        </div>
                        <span class="mp-activity-amount">Rp0</span>
                    </div>
                @endforelse
            </div>
        </section>
    </main>

    <div id="expenseDetailModal" class="mp-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="expenseModalTitle">
        <div class="mp-modal-box">
            <div class="mp-sheet-handle"></div>
            <div class="mp-modal-head">
                <div>
                    <h3 class="mp-modal-title" id="expenseModalTitle">Detail Pengeluaran</h3>
                    <small style="color:#64748b;">Total: Rp{{ number_format($pengeluaranVal, 0, ',', '.') }}</small>
                </div>
                <button type="button" class="mp-close-btn" id="btnCloseExpenseModal" aria-label="Tutup">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            <div class="mp-sort-bar">
                <span style="font-size:12px; font-weight:700; color:#64748b;">Urutan:</span>
                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                    <button type="button" class="mp-sort-chip is-active" data-sort="amount_desc">Nominal DESC</button>
                    <button type="button" class="mp-sort-chip" data-sort="date_desc">Tanggal DESC</button>
                </div>
            </div>

            <input type="text" id="expenseSearchInput" class="mp-input" style="margin-bottom:10px;"
                placeholder="Cari catatan, detail, akun, atau tanggal..." autocomplete="off">

            <div id="expenseDetailList" class="mp-modal-list"></div>
        </div>
    </div>
@endsection

@section('script')
<script>
(function ($) {
    const { escapeHtml, formatRp } = window.mpShared;
    const DONUT_SERIES = {!! json_encode($donutSeries) !!};
    const DONUT_LABELS = {!! json_encode($donutLabels) !!};
    const EXPENSE_ROWS = {!! json_encode($safeExpenseRows) !!};
    const CASH_ACCOUNTS = {!! json_encode($safeCashAccounts) !!};
    const POOL_ACCOUNTS = {!! json_encode($safePoolAccounts) !!};
    const ASSET_ACCOUNTS = {!! json_encode($safeAssetAccounts) !!};

    const KAS_TOTAL = {{ $kasVal }};
    const POOL_TOTAL = {{ $poolVal }};
    const ASET_TOTAL = {{ $asetVal }};

    let activeSort = 'amount_desc';

    const DONUT_COLORS = ['#d97706', '#10b981', '#ea580c', '#f59e0b', '#059669', '#b45309', '#78716c'];

function renderCustomDonutLegend(labels, series, totalSum) {
    const $leg = $('#doughnutCustomLegend');
    if (!$leg.length) return;

    if (totalSum <= 0) {
        $leg.html(
            '<div class="mp-legend-row">'
            + '<div class="mp-legend-left"><span class="mp-legend-dot" style="background:#cbd5e1;"></span><span class="mp-legend-name">Belum ada data</span></div>'
            + '<div class="mp-legend-right"><span class="mp-legend-pct">0%</span><span class="mp-legend-amt">Rp0</span></div>'
            + '</div>'
        );
        return;
    }

    const html = labels.map(function (lbl, idx) {
        const val = Math.max(0, Number(series[idx]) || 0);
        const pct = ((val / totalSum) * 100).toFixed(0);
        const color = DONUT_COLORS[idx % DONUT_COLORS.length];

        return '<div class="mp-legend-row">'
            + '<div class="mp-legend-left">'
            + '  <span class="mp-legend-dot" style="background:' + color + ';"></span>'
            + '  <span class="mp-legend-name" title="' + escapeHtml(lbl) + '">' + escapeHtml(lbl) + '</span>'
            + '</div>'
            + '<div class="mp-legend-right">'
            + '  <span class="mp-legend-pct">' + pct + '%</span>'
            + '  <span class="mp-legend-amt">' + formatRp(val) + '</span>'
            + '</div>'
            + '</div>';
    }).join('');

    $leg.html(html);
}

const donutEl = document.querySelector('#doughnutChart');
if (donutEl && typeof ApexCharts !== 'undefined') {
    const cleanedSeries = (Array.isArray(DONUT_SERIES) ? DONUT_SERIES : []).map(function (v) {
        return Math.max(0, Number(v) || 0);
    });
    const cleanedLabels = (Array.isArray(DONUT_LABELS) && DONUT_LABELS.length === cleanedSeries.length)
        ? DONUT_LABELS
        : cleanedSeries.map(function (_, i) { return 'Kategori ' + (i + 1); });

    const totalSum = cleanedSeries.reduce(function (a, b) { return a + b; }, 0);
    renderCustomDonutLegend(cleanedLabels, cleanedSeries, totalSum);

    const donutChart = new ApexCharts(donutEl, {
        series: totalSum > 0 ? cleanedSeries : [1],
        labels: totalSum > 0 ? cleanedLabels : ['Belum ada data'],
        chart: {
            type: 'donut',
            height: 220
        },
        colors: DONUT_COLORS,
        stroke: {
            width: 3,
            colors: ['#ffffff']
        },
        plotOptions: {
            pie: {
                donut: {
                    size: '68%',
                    labels: {
                        show: true,
                        name: {
                            show: true,
                            fontSize: '12px',
                            fontWeight: 600,
                            color: '#64748b',
                            offsetY: 18
                        },
                        value: {
                            show: true,
                            fontSize: '16px',
                            fontWeight: 800,
                            color: '#0f172a',
                            offsetY: -12,
                            formatter: function (val) {
                                return totalSum > 0 ? formatRp(val) : 'Rp0';
                            }
                        },
                        total: {
                            show: true,
                            label: 'Total',
                            fontSize: '12px',
                            fontWeight: 600,
                            color: '#64748b',
                            formatter: function () {
                                return totalSum > 0 ? formatRp(totalSum) : 'Rp0';
                            }
                        }
                    }
                }
            }
        },
        dataLabels: {
            enabled: false
        },
        legend: {
            show: false
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return totalSum > 0 ? formatRp(val) : 'Rp0';
                }
            }
        }
    });
    donutChart.render();
}

    function renderExpenseDetailList() {
        const query = String($('#expenseSearchInput').val() || '').trim().toLowerCase();
        let items = Array.isArray(EXPENSE_ROWS) ? EXPENSE_ROWS.slice() : [];

        if (query) {
            items = items.filter(function (row) {
                const desc = String(row.detail_note || row.master_note || '').toLowerCase();
                const lbl = String(row.label || '').toLowerCase();
                const dt = String(row.date || '').toLowerCase();
                return desc.includes(query) || lbl.includes(query) || dt.includes(query);
            });
        }

        items.sort(function (a, b) {
            if (activeSort === 'date_desc') {
                const da = String(a.date || '');
                const db = String(b.date || '');
                if (db !== da) return db.localeCompare(da);
                return (Number(b.amount) || 0) - (Number(a.amount) || 0);
            }
            const diff = (Number(b.amount) || 0) - (Number(a.amount) || 0);
            if (diff !== 0) return diff;
            return String(b.date || '').localeCompare(String(a.date || ''));
        });

        if (!items.length) {
            $('#expenseDetailList').html(
                '<div style="text-align:center; color:#64748b; padding:24px; font-size:13px;">Tidak ada data pengeluaran yang cocok.</div>'
            );
            return;
        }

        const html = items.map(function (row, idx) {
            const amt = Number(row.amount) || 0;
            const lbl = row.label || 'Pengeluaran';
            const note = row.detail_note || row.master_note || '-';
            const dt = row.date || '';

            return `<div class="mp-exp-row">
                <div style="min-width:0;">
                    <div style="font-size:14px; font-weight:700; color:#1e293b;">#${idx + 1} · ${escapeHtml(note)}</div>
                    <div style="font-size:12px; color:#64748b; margin-top:2px;">${escapeHtml(lbl)}${dt ? ' • ' + escapeHtml(dt) : ''}</div>
                </div>
                <div style="font-size:14px; font-weight:800; color:#b45309; white-space:nowrap;">${formatRp(amt)}</div>
            </div>`;
        }).join('');

        $('#expenseDetailList').html(html);
    }

    function openExpenseModal() {
        $('#expenseSearchInput').val('');
        renderExpenseDetailList();
        $('#expenseDetailModal').addClass('is-open');
        setTimeout(function () { $('#expenseSearchInput').focus(); }, 120);
    }

    function closeExpenseModal() {
        $('#expenseDetailModal').removeClass('is-open');
    }

    $('#btnOpenExpenseModal, #btnTileExpense, #btnDetailPengeluaranInline, #btnSeeAllExpense').on('click', openExpenseModal);
    $('#btnCloseExpenseModal').on('click', closeExpenseModal);
    $('#expenseDetailModal').on('click', function (e) { if (e.target === this) closeExpenseModal(); });

    $('.mp-sort-chip').on('click', function () {
        activeSort = $(this).data('sort') || 'amount_desc';
        $('.mp-sort-chip').removeClass('is-active');
        $(this).addClass('is-active');
        renderExpenseDetailList();
    });

    $('#expenseSearchInput').on('input', renderExpenseDetailList);

    function showAccountBreakdownPopup(title, totalVal, accounts) {
        const list = Array.isArray(accounts) ? accounts : [];
        let rowsHtml = '';
        if (list.length) {
            rowsHtml = '<div style="text-align:left; margin-top:10px; max-height:240px; overflow-y:auto;">'
                + list.map(function (acc) {
                    return '<div style="display:flex; justify-content:space-between; gap:8px; padding:8px 0; border-bottom:1px solid #f1f5f9; font-size:13px;">'
                        + '<span>' + escapeHtml(acc.label || acc.name || '-') + '</span>'
                        + '<strong>' + formatRp(acc.balance || 0) + '</strong>'
                        + '</div>';
                }).join('')
                + '</div>';
        }

        Swal.fire({
            title: title,
            html: '<div style="font-size:18px; font-weight:800; color:#b45309;">' + formatRp(totalVal) + '</div>' + rowsHtml,
            confirmButtonColor: '#d97706'
        });
    }

    $('#btnMetricKas').on('click', function () { showAccountBreakdownPopup('Saldo Kas', KAS_TOTAL, CASH_ACCOUNTS); });
    $('#btnMetricPool').on('click', function () { showAccountBreakdownPopup('Saldo Pool', POOL_TOTAL, POOL_ACCOUNTS); });
    $('#btnMetricAset').on('click', function () { showAccountBreakdownPopup('Total Aset (Kas + Pool)', ASET_TOTAL, ASSET_ACCOUNTS); });
})(jQuery);
</script>
@endsection