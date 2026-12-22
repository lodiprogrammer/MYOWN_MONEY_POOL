@extends('layouts.director', ['activeNav' => 'home'])

@section('head_extra')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        /* =========================================================
           DASHBOARD BUTTON CONSISTENCY & SOFT PASTEL POLISH
           ========================================================= */
        .mp-main button,
        .mp-main a.mp-tile-btn,
        .mp-modal-backdrop button {
            font-family: inherit;
            -webkit-tap-highlight-color: transparent;
        }

        .mp-main :is(button, a.mp-tile-btn, .mp-control):focus-visible,
        .mp-modal-backdrop :is(button, input):focus-visible {
            outline: none;
            border-color: var(--mp-primary-strong);
            box-shadow: 0 0 0 3px var(--mp-focus-ring);
        }

        .mp-filter-form {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .mp-filter-form .mp-control {
            height: 36px;
            padding: 0 11px;
            border-radius: 12px;
            border: 1px solid var(--mp-border);
            background: var(--mp-surface-soft);
            color: var(--mp-text);
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .mp-btn-action {
            height: 36px;
            padding: 0 13px;
            border-radius: 12px;
            border: 1px solid var(--mp-primary);
            background: var(--mp-primary-soft-bg);
            color: var(--mp-primary-ink);
            font-size: 12.5px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.12s ease;
        }

        .mp-btn-action:hover {
            background: var(--mp-primary);
            border-color: var(--mp-primary-strong);
            color: var(--mp-surface);
        }

        .mp-btn-action:active {
            transform: scale(0.97);
        }

        .mp-kpi-btn {
            appearance: none;
            text-align: left;
            width: 100%;
            border: 1px solid var(--mp-border);
            background: var(--mp-surface);
            border-radius: 18px;
            padding: 14px;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 6px;
            box-shadow: var(--mp-shadow-card);
            transition: border-color 0.15s ease, background-color 0.15s ease, transform 0.12s ease;
        }

        .mp-kpi-btn:hover {
            border-color: var(--mp-primary);
            background: var(--mp-surface-soft);
        }

        .mp-kpi-btn:active {
            transform: scale(0.98);
            background: var(--mp-primary-soft-bg);
        }

        .mp-tile-btn {
            appearance: none;
            text-decoration: none;
            width: 100%;
            min-height: 82px;
            border: 1px solid var(--mp-border-subtle);
            background: var(--mp-surface);
            border-radius: 18px;
            padding: 12px 10px;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 7px;
            box-shadow: var(--mp-shadow-card);
            transition: border-color 0.15s ease, background-color 0.15s ease, transform 0.12s ease;
        }

        .mp-tile-btn:hover {
            border-color: var(--mp-primary);
            background: var(--mp-surface-soft);
        }

        .mp-tile-btn:active {
            transform: scale(0.97);
            background: var(--mp-primary-soft-bg);
        }

        .mp-tile-icon {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--mp-primary-soft-bg);
            color: var(--mp-primary-ink);
            font-size: 14px;
        }

        .mp-tile-icon.is-sage {
            background: var(--mp-accent-lime-bg);
            color: var(--mp-accent-lime-ink);
        }

        .mp-tile-icon.is-warn {
            background: var(--mp-accent-pink-bg);
            color: var(--mp-accent-pink-ink);
        }

        .mp-tile-icon.is-warm {
            background: var(--mp-accent-sky-bg);
            color: var(--mp-accent-sky-ink);
        }

        .mp-tile-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--mp-text);
            line-height: 1.2;
            text-align: center;
        }

        .mp-link-inline {
            appearance: none;
            border: 1px solid transparent;
            background: transparent;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            color: var(--mp-primary-strong);
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .mp-link-inline:hover {
            background: var(--mp-primary-soft-bg);
            border-color: var(--mp-border);
        }

        .mp-activity-left-inner {
            min-width: 0;
        }

        /* =========================================================
           MODAL DETAIL & SALDO — MOBILE SAFE-AREA & SYMMETRIC LAYOUT
           ========================================================= */
        .mp-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 1080;
            background: rgba(53, 46, 42, 0.34);
            backdrop-filter: blur(4px);
            align-items: flex-end;
            justify-content: center;
            padding: 10px 10px calc(76px + env(safe-area-inset-bottom, 0px));
        }

        .mp-modal-backdrop.is-open {
            display: flex;
        }

        @media (min-width: 640px) {
            .mp-modal-backdrop.is-open {
                align-items: center;
                padding: 20px;
            }
        }

        .mp-modal-box {
            width: 100%;
            max-width: 720px;
            height: 100%;
            max-height: min(82dvh, 720px);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            background: var(--mp-surface);
            border: 1px solid var(--mp-border);
            border-radius: 22px;
            padding: 10px 14px 14px;
            box-shadow: 0 18px 42px rgba(53, 46, 42, 0.18);
        }

        @media (min-width: 640px) {
            .mp-modal-box {
                height: 84dvh;
                max-height: 84dvh;
                border-radius: 24px;
                padding: 14px 20px 20px;
            }
        }

        .mp-modal-head,
        .mp-sort-bar,
        .mp-acc-summary,
        #expenseSearchInput,
        #accountSearchInput {
            flex-shrink: 0;
        }

        #expenseSearchInput,
        #accountSearchInput {
            margin-bottom: 10px;
        }

        .mp-sheet-handle {
            width: 40px;
            height: 4px;
            border-radius: 999px;
            background: var(--mp-border);
            margin: 0 auto 10px;
            flex-shrink: 0;
        }

        .mp-modal-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 10px;
            margin-bottom: 10px;
            border-bottom: 1px solid var(--mp-border-subtle);
        }

        .mp-modal-title {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: var(--mp-text);
            line-height: 1.25;
        }

        .mp-modal-sub {
            margin: 3px 0 0;
            font-size: 12px;
            color: var(--mp-text-muted);
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .mp-close-btn {
            appearance: none;
            border: 1px solid var(--mp-border);
            background: var(--mp-surface-soft);
            color: var(--mp-text);
            border-radius: 12px;
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
        }

        .mp-close-btn:hover {
            border-color: var(--mp-primary);
            background: var(--mp-primary-soft-bg);
            color: var(--mp-primary-ink);
        }

        .mp-sort-bar {
            display: flex;
            align-items: center;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: none;
            padding-bottom: 2px;
            margin-bottom: 10px;
        }

        .mp-sort-bar::-webkit-scrollbar {
            display: none;
        }

        .mp-sort-label {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--mp-text-muted);
            flex-shrink: 0;
        }

        .mp-sort-chips {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .mp-sort-chip {
            appearance: none;
            height: 30px;
            border: 1px solid var(--mp-border);
            background: var(--mp-surface-soft);
            color: var(--mp-text-soft);
            border-radius: 999px;
            padding: 0 11px;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .mp-sort-chip.is-active {
            background: var(--mp-primary-soft-bg);
            border-color: var(--mp-primary);
            color: var(--mp-primary-ink);
        }

        .mp-modal-body {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
            padding-right: 2px;
        }

        .mp-modal-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .mp-acc-summary {
            background: var(--mp-primary-soft-bg);
            border: 1px solid var(--mp-border);
            border-radius: 16px;
            padding: 12px 14px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .mp-acc-summary-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--mp-text-soft);
        }

        .mp-acc-summary-val {
            font-size: 18px;
            font-weight: 800;
            color: var(--mp-text);
            font-variant-numeric: tabular-nums;
        }

        .mp-account-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid var(--mp-border-subtle);
            background: var(--mp-surface-soft);
            font-size: 12px;
        }

        .mp-account-row:nth-child(even) {
            background: var(--mp-surface);
            border-color: var(--mp-border);
        }

        .mp-account-name {
            font-weight: 700;
            color: var(--mp-text);
            min-width: 0;
        }

        .mp-account-bal {
            font-weight: 800;
            color: var(--mp-primary-strong);
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        /* =========================================================
           DETAIL PENGELUARAN — GRUP TANGGAL GANJIL/GENAP & ZEBRA ROW
           ========================================================= */
        .mp-exp-groups {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .mp-date-group {
            border-radius: 16px;
            padding: 8px;
            border: 1px solid var(--mp-border);
            overflow: hidden;
        }

        .mp-date-group.is-day-odd {
            background: var(--mp-accent-sky-bg);
        }

        .mp-date-group.is-day-even {
            background: var(--mp-accent-lime-bg);
        }

        .mp-date-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 2px 4px 8px;
        }

        .mp-date-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 999px;
            background: var(--mp-surface);
            border: 1px solid var(--mp-border);
            color: var(--mp-text);
            font-variant-numeric: tabular-nums;
        }

        .mp-date-group.is-day-odd .mp-date-pill {
            color: var(--mp-accent-sky-ink);
        }

        .mp-date-group.is-day-even .mp-date-pill {
            color: var(--mp-accent-lime-ink);
        }

        .mp-date-total {
            font-size: 12px;
            font-weight: 800;
            color: var(--mp-text-soft);
            font-variant-numeric: tabular-nums;
        }

        .mp-exp-rows {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .mp-exp-row {
            border-radius: 12px;
            padding: 10px 12px;
            border: 1px solid var(--mp-border-subtle);
            background: var(--mp-surface);
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            align-content: start;
            gap: 5px;
            height: auto;
            min-height: 0;
        }

        .mp-exp-row.is-row-even {
            background: var(--mp-surface-soft);
            border-color: var(--mp-border);
        }

        .mp-exp-top {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: baseline;
            gap: 10px;
        }

        .mp-exp-title {
            margin: 0;
            font-size: 13.5px;
            font-weight: 800;
            color: var(--mp-text);
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .mp-exp-amount {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--mp-primary-strong);
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .mp-exp-bottom {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
            min-width: 0;
        }

        .mp-exp-meta {
            font-size: 11px;
            font-weight: 600;
            color: var(--mp-text-muted);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px 8px;
            line-height: 1.35;
            min-width: 0;
        }

        .mp-exp-voucher {
            background: var(--mp-surface-soft);
            border: 1px solid var(--mp-border);
            border-radius: 7px;
            padding: 1px 7px;
            font-weight: 700;
            color: var(--mp-text-soft);
            white-space: nowrap;
        }

        .mp-exp-credits {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            width: 100%;
        }

        .mp-credit-chip {
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            background: var(--mp-primary-soft-bg);
            color: var(--mp-primary-ink);
            border: 1px solid var(--mp-border-subtle);
            line-height: 1.35;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        @media (min-width: 640px) {
            .mp-exp-bottom {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
            }

            .mp-exp-credits {
                width: auto;
                justify-content: flex-end;
                margin-left: auto;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $groupBadgeText = (isset($activeGroup) && !empty($activeGroup->group_name)) ? (string) $activeGroup->group_name : 'house1';
        $curMonth = isset($selectedMonth) ? (int) $selectedMonth : (int) date('n');
        $curYear = isset($selectedYear) ? (int) $selectedYear : (int) date('Y');

        $kasVal = (int) ($totalCashBalance ?? 0);
        $poolVal = (int) ($totalPoolBalance ?? 0);
        $asetVal = (int) ($totalAssetBalance ?? ($kasVal + $poolVal));
        $pengeluaranVal = (int) ($totalExpense ?? 0);

        $safeCashAccounts = (isset($cashAccounts) && is_array($cashAccounts)) ? $cashAccounts : [];
        $safePoolAccounts = (isset($poolAccounts) && is_array($poolAccounts)) ? $poolAccounts : [];
        $safeAssetAccounts = (isset($assetAccounts) && is_array($assetAccounts)) ? $assetAccounts : [];

        $safeChartBreakdown = (isset($chartExpenseBreakdown) && is_array($chartExpenseBreakdown)) ? $chartExpenseBreakdown : [];
        if (count($safeChartBreakdown) > 0) {
            $donutSeries = array_map(fn ($row) => max(0, (int) ($row['amount'] ?? 0)), $safeChartBreakdown);
            $donutLabels = array_map(fn ($row) => (string) ($row['label'] ?? 'Pengeluaran'), $safeChartBreakdown);
        } else {
            $donutSeries = [max(0, $kasVal), max(0, $poolVal), max(0, $pengeluaranVal)];
            $donutLabels = ['Kas', 'Pool', 'Pengeluaran'];
        }

        $safeExpenseRows = (isset($expenseBreakdown) && is_array($expenseBreakdown)) ? $expenseBreakdown : [];

        $authUser = auth()->user();
        $accountName = $authUser
            ? (trim((string) ($authUser->name ?? '')) ?: (trim((string) ($authUser->username ?? '')) ?: 'User'))
            : 'User';
        $appSubtitle = (isset($title) && trim((string) $title) !== '')
            ? trim((string) $title)
            : config('app.name', 'MoneyPool');
    @endphp

    @include('partials.page-hero', [
        'isDashboard'  => true,
        'heroTitle'    => 'Hello, ' . $accountName,
        'heroSubtitle' => $appSubtitle,
        'groupBadge'   => $groupBadgeText,
        'showThemeBtn' => true,
    ])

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
                <form method="GET" action="{{ route('dashboard') }}" class="mp-filter-form">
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
                    <button type="button" class="mp-btn-action" id="btnDetailPengeluaranInline">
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
                <span>Recent Expense Activity</span>
                <button type="button" id="btnSeeAllExpense" class="mp-link-inline">
                    View All ({{ count($safeExpenseRows) }})
                </button>
            </div>

            <div id="latestExpenseActivity">
                @forelse (array_slice($safeExpenseRows, 0, 5) as $exp)
                    @php
                        $expAmt = (int) ($exp['amount'] ?? 0);
                        $expDesc = !empty($exp['detail_note']) ? $exp['detail_note'] : (!empty($exp['master_note']) ? $exp['master_note'] : ($exp['label'] ?? 'Pengeluaran'));
                        $expDateOnly = !empty($exp['date']) ? substr((string) $exp['date'], 0, 10) : '';
                        $expCreator = trim((string) ($exp['creator_name'] ?? ''));
                    @endphp
                    <div class="mp-activity-item">
                        <div class="mp-activity-left">
                            <span class="mp-activity-icon"><i class="fa fa-arrow-up"></i></span>
                            <div class="mp-activity-left-inner">
                                <p class="mp-activity-code">{{ $exp['label'] ?? 'Pengeluaran' }}</p>
                                <p class="mp-activity-desc">
                                    {{ $expDesc }}
                                    @if ($expDateOnly !== '') · {{ $expDateOnly }} @endif
                                    @if ($expCreator !== '' && $expCreator !== '-') · {{ $expCreator }} @endif
                                </p>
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

    {{-- MODAL DETAIL PENGELUARAN --}}
    <div id="expenseDetailModal" class="mp-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="expenseModalTitle">
        <div class="mp-modal-box">
            <div class="mp-sheet-handle"></div>
            <div class="mp-modal-head">
                <div>
                    <h3 class="mp-modal-title" id="expenseModalTitle">Detail Pengeluaran</h3>
                    <p class="mp-modal-sub">Total: Rp{{ number_format($pengeluaranVal, 0, ',', '.') }}</p>
                </div>
                <button type="button" class="mp-close-btn" id="btnCloseExpenseModal" aria-label="Tutup">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            <div class="mp-sort-bar">
                <span class="mp-sort-label">Urutan:</span>
                <div class="mp-sort-chips">
                    <button type="button" class="mp-sort-chip is-active" data-sort="date_desc">Tanggal DESC</button>
                    <button type="button" class="mp-sort-chip" data-sort="date_asc">Tanggal ASC</button>
                    <button type="button" class="mp-sort-chip" data-sort="amount_desc">Nominal DESC</button>
                </div>
            </div>

            <input type="text"
                id="expenseSearchInput"
                class="mp-input"
                placeholder="Cari catatan, voucher, akun, lawan, pembuat, atau tanggal..."
                autocomplete="off">

            <div class="mp-modal-body">
                <div id="expenseDetailList" class="mp-exp-groups"></div>
            </div>
        </div>
    </div>

    {{-- MODAL SALDO AKUN --}}
    <div id="accountDetailModal" class="mp-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="accountModalTitle">
        <div class="mp-modal-box">
            <div class="mp-sheet-handle"></div>
            <div class="mp-modal-head">
                <div>
                    <h3 class="mp-modal-title" id="accountModalTitle">Saldo Akun</h3>
                    <p class="mp-modal-sub" id="accountModalSubtitle">Rincian saldo</p>
                </div>
                <button type="button" class="mp-close-btn" id="btnCloseAccountModal" aria-label="Tutup">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            <div class="mp-acc-summary">
                <span class="mp-acc-summary-label" id="accountSummaryLabel">Total</span>
                <span class="mp-acc-summary-val" id="accountSummaryValue">Rp0</span>
            </div>

            <input type="text"
                id="accountSearchInput"
                class="mp-input"
                placeholder="Cari nama atau kode akun..."
                autocomplete="off">

            <div class="mp-modal-body">
                <div id="accountDetailList" class="mp-modal-list"></div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
(function ($) {
    'use strict';



    const shared = window.mpShared || {};
    const escapeHtml = shared.escapeHtml || function (v) {
        if (v === null || v === undefined) return '';
        return String(v).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    };
    const formatRp = shared.formatRp || function (n) {
        return 'Rp' + (Number(n) || 0).toLocaleString('id-ID');
    };

    const DONUT_SERIES = @json($donutSeries);
    const DONUT_LABELS = @json($donutLabels);
    const EXPENSE_ROWS = @json($safeExpenseRows);
    const CASH_ACCOUNTS = @json($safeCashAccounts);
    const POOL_ACCOUNTS = @json($safePoolAccounts);
    const ASSET_ACCOUNTS = @json($safeAssetAccounts);

    const KAS_TOTAL = {{ $kasVal }};
    const POOL_TOTAL = {{ $poolVal }};
    const ASET_TOTAL = {{ $asetVal }};

    const CHART_VARS = [
        '--mp-chart-1', '--mp-chart-2', '--mp-chart-3',
        '--mp-chart-4', '--mp-chart-5', '--mp-chart-6', '--mp-chart-7'
    ];
    const FALLBACK_THEME_VARS = [
        '--mp-primary', '--mp-peach', '--mp-sky',
        '--mp-pink', '--mp-lime', '--mp-primary-start', '--mp-primary-strong'
    ];

    let activeSort = 'date_desc';
    let activeAccountKind = 'pool';
    let donutChart = null;

    function getThemeVar(name, fallback = '') {
        const el = document.querySelector('[data-mp-theme]') || document.documentElement;
        const val = getComputedStyle(el).getPropertyValue(name).trim();
        return val || fallback;
    }

    function getDonutColors(count = DONUT_SERIES.length) {
        const cssChartColors = CHART_VARS.map((v) => getThemeVar(v, '')).filter(Boolean);
        const pool = cssChartColors.length
            ? cssChartColors
            : FALLBACK_THEME_VARS.map((v) => getThemeVar(v, '')).filter(Boolean);
        const safePool = pool.length ? pool : [getThemeVar('--mp-primary', '#9E88EC')];
        const totalSlices = Math.max(1, Number(count) || safePool.length);

        return Array.from({ length: totalSlices }, (_, i) => safePool[i % safePool.length]);
    }

    function renderLegend(colors) {
        const total = DONUT_SERIES.reduce((a, b) => a + (Number(b) || 0), 0);
        const $box = $('#doughnutCustomLegend').empty();
        DONUT_SERIES.forEach((val, idx) => {
            const num = Number(val) || 0;
            const pct = total > 0 ? ((num / total) * 100).toFixed(0) : 0;
            const dotColor = colors[idx % colors.length];
            $box.append(`
                <div class="mp-legend-row">
                    <div class="mp-legend-left">
                        <span class="mp-legend-dot" style="background:${dotColor}"></span>
                        <span class="mp-legend-name">${escapeHtml(DONUT_LABELS[idx] || 'Item')}</span>
                    </div>
                    <div class="mp-legend-right">
                        <strong>${formatRp(num)}</strong>
                        <small>${pct}%</small>
                    </div>
                </div>
            `);
        });
    }

    function mountChart() {
        const colors = getDonutColors(DONUT_SERIES.length);
        if (donutChart && typeof donutChart.destroy === 'function') {
            donutChart.destroy();
        }
        donutChart = new ApexCharts(document.querySelector('#doughnutChart'), {
            chart: { type: 'donut', height: 210 },
            series: DONUT_SERIES,
            labels: DONUT_LABELS,
            colors: colors,
            legend: { show: false },
            dataLabels: { enabled: false },
            stroke: { width: 2, colors: [getThemeVar('--mp-surface', '#FFFFFF')] },
            plotOptions: { pie: { donut: { size: '68%' } } }
        });
        donutChart.render();
        renderLegend(colors);
    }

    function getDayParityClass(dateStr) {
        const m = String(dateStr || '').match(/(\d{2})$/);
        const day = m ? parseInt(m[1], 10) : 0;
        return (day % 2 === 0) ? 'is-day-even' : 'is-day-odd';
    }

    function renderExpenseModalList() {
        const q = String($('#expenseSearchInput').val() || '').trim().toLowerCase();
        const rows = (Array.isArray(EXPENSE_ROWS) ? EXPENSE_ROWS.slice() : []).filter((r) => {
            if (!r || typeof r !== 'object') return false;
            if (!q) return true;
            const creditsTxt = Array.isArray(r.credits) ? r.credits.map(c => c.label || '').join(' ') : '';
            const hay = [
                r.label, r.detail_note, r.master_note, r.voucher_number,
                r.date, r.creator_name, r.updater_name, creditsTxt
            ].map(x => String(x || '').toLowerCase()).join(' ');
            return hay.includes(q);
        });

        rows.sort((a, b) => {
            if (activeSort === 'amount_desc') return (Number(b.amount) || 0) - (Number(a.amount) || 0);
            if (activeSort === 'date_asc') {
                return String(a.date || '').localeCompare(String(b.date || '')) || ((Number(a.id) || 0) - (Number(b.id) || 0));
            }
            return String(b.date || '').localeCompare(String(a.date || '')) || ((Number(b.id) || 0) - (Number(a.id) || 0));
        });

        const $list = $('#expenseDetailList').empty();
        if (!rows.length) {
            $list.append('<div class="mp-account-row"><span class="mp-account-name">Tidak ada data pengeluaran cocok.</span></div>');
            return;
        }

        const groups = new Map();
        rows.forEach((r) => {
            const key = String(r.date || '').slice(0, 10) || 'Tanpa Tanggal';
            if (!groups.has(key)) {
                groups.set(key, { date: key, total: 0, items: [] });
            }
            const g = groups.get(key);
            g.total += Number(r.amount) || 0;
            g.items.push(r);
        });

        groups.forEach((g) => {
            const dayClass = getDayParityClass(g.date);
            const itemsHtml = g.items.map((item, idx) => {
                const rowZebra = (idx % 2 === 1) ? 'is-row-even' : 'is-row-odd';
                const note = String(item.detail_note || item.master_note || '').trim();
                const heading = note || (item.label || 'Pengeluaran');
                const subLabel = note ? (item.label || 'Pengeluaran') : '';
                const voucher = String(item.voucher_number || '').trim();
                const creator = String(item.creator_name || '').trim();
                const updater = String(item.updater_name || '').trim();
                const actor = (updater && updater.toLowerCase() !== creator.toLowerCase())
                    ? `Input: ${creator} · Update: ${updater}`
                    : (creator && creator !== '-' ? `Input: ${creator}` : '');

                const creditsHtml = Array.isArray(item.credits) && item.credits.length
                    ? `<div class="mp-exp-credits">${item.credits.map(c =>
                        `<span class="mp-credit-chip">${escapeHtml(c.label || 'Lawan')} · ${formatRp(c.amount)}</span>`
                    ).join('')}</div>`
                    : '';

                return `
                    <article class="mp-exp-row ${rowZebra}">
                        <div class="mp-exp-top">
                            <h4 class="mp-exp-title">#${idx + 1} · ${escapeHtml(heading)}</h4>
                            <span class="mp-exp-amount">${formatRp(item.amount)}</span>
                        </div>
                        <div class="mp-exp-bottom">
                            <div class="mp-exp-meta">
                                ${voucher ? `<span class="mp-exp-voucher">${escapeHtml(voucher)}</span>` : ''}
                                ${subLabel ? `<span>${escapeHtml(subLabel)}</span>` : ''}
                                ${actor ? `<span>${escapeHtml(actor)}</span>` : ''}
                            </div>
                            ${creditsHtml}
                        </div>
                    </article>
                `;
            }).join('');

            $list.append(`
                <section class="mp-date-group ${dayClass}">
                    <div class="mp-date-head">
                        <span class="mp-date-pill"><i class="fa fa-calendar"></i> ${escapeHtml(g.date)}</span>
                        <span class="mp-date-total">${formatRp(g.total)}</span>
                    </div>
                    <div class="mp-exp-rows">${itemsHtml}</div>
                </section>
            `);
        });
    }

    function openExpenseModal() {
        renderExpenseModalList();
        $('#expenseDetailModal').addClass('is-open');
    }

    function closeExpenseModal() {
        $('#expenseDetailModal').removeClass('is-open');
    }

    function getAccountSource(kind) {
        if (kind === 'cash') {
            return { title: 'Saldo Kas', sub: 'Rincian akun kas (1.01.xx)', label: 'Total Kas', total: KAS_TOTAL, rows: CASH_ACCOUNTS };
        }
        if (kind === 'asset') {
            const combined = (Array.isArray(ASSET_ACCOUNTS) && ASSET_ACCOUNTS.length)
                ? ASSET_ACCOUNTS
                : [...(CASH_ACCOUNTS || []), ...(POOL_ACCOUNTS || [])];
            return { title: 'Total Aset', sub: 'Kas + Pool', label: 'Total Aset', total: ASET_TOTAL, rows: combined };
        }
        return { title: 'Saldo Pool', sub: 'Rincian akun pool (1.02.xx)', label: 'Total Pool', total: POOL_TOTAL, rows: POOL_ACCOUNTS };
    }

    function renderAccountModalList() {
        const src = getAccountSource(activeAccountKind);
        $('#accountModalTitle').text(src.title);
        $('#accountModalSubtitle').text(src.sub);
        $('#accountSummaryLabel').text(src.label);
        $('#accountSummaryValue').text(formatRp(src.total));

        const q = String($('#accountSearchInput').val() || '').trim().toLowerCase();
        const rows = (Array.isArray(src.rows) ? src.rows : []).filter((a) => {
            if (!a || typeof a !== 'object') return false;
            if (!q) return true;
            const hay = `${a.number || ''} ${a.name || ''} ${a.label || ''}`.toLowerCase();
            return hay.includes(q);
        });

        const $list = $('#accountDetailList').empty();
        if (!rows.length) {
            $list.append('<div class="mp-account-row"><span class="mp-account-name">Tidak ada akun ditampilkan.</span><span class="mp-account-bal">Rp0</span></div>');
            return;
        }

        rows.forEach((a) => {
            const label = a.label || ((a.number ? `${a.number} — ` : '') + (a.name || 'Akun'));
            const bal = Number(a.balance ?? a.amount ?? 0) || 0;
            $list.append(`
                <div class="mp-account-row">
                    <span class="mp-account-name">${escapeHtml(label)}</span>
                    <span class="mp-account-bal">${formatRp(bal)}</span>
                </div>
            `);
        });
    }

    function openAccountModal(kind) {
        activeAccountKind = kind;
        $('#accountSearchInput').val('');
        renderAccountModalList();
        $('#accountDetailModal').addClass('is-open');
    }

    function closeAccountModal() {
        $('#accountDetailModal').removeClass('is-open');
    }

    $('#btnOpenExpenseModal, #btnTileExpense, #btnDetailPengeluaranInline, #btnSeeAllExpense').on('click', openExpenseModal);
    $('#btnCloseExpenseModal').on('click', closeExpenseModal);
    $('#expenseDetailModal').on('click', function (e) { if (e.target === this) closeExpenseModal(); });
    $('#expenseSearchInput').on('input', renderExpenseModalList);

    $('.mp-sort-chip[data-sort]').on('click', function () {
        activeSort = $(this).data('sort');
        $('.mp-sort-chip[data-sort]').removeClass('is-active');
        $(this).addClass('is-active');
        renderExpenseModalList();
    });

    $('#btnMetricKas').on('click', () => openAccountModal('cash'));
    $('#btnMetricPool').on('click', () => openAccountModal('pool'));
    $('#btnMetricAset').on('click', () => openAccountModal('asset'));
    $('#btnCloseAccountModal').on('click', closeAccountModal);
    $('#accountDetailModal').on('click', function (e) { if (e.target === this) closeAccountModal(); });
    $('#accountSearchInput').on('input', renderAccountModalList);

    mountChart();
    document.addEventListener('mp:theme-changed', () => requestAnimationFrame(mountChart));
})(jQuery);
</script>
@endsection