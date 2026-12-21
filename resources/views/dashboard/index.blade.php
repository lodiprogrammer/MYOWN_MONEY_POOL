@extends('layouts.director', ['activeNav' => 'home'])

@section('head_extra')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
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

        $authUser = auth()->user();
        $accountName = $authUser
            ? (trim((string) ($authUser->name ?? '')) ?: (trim((string) ($authUser->username ?? '')) ?: 'User'))
            : 'User';
        $appSubtitle = isset($title) && trim((string) $title) !== ''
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
                <button type="button" id="btnSeeAllExpense" style="border:0; background:none; padding:0; font-size:12px; color:var(--mp-primary-strong); font-weight:700; cursor:pointer;">
                    Lihat Semua ({{ count($safeExpenseRows) }})
                </button>
            </div>

            <div id="latestExpenseActivity">
                @forelse (array_slice($safeExpenseRows, 0, 5) as $exp)
                    @php
                        $expAmt = (int) (isset($exp['amount']) ? $exp['amount'] : 0);
                        $expDesc = !empty($exp['detail_note']) ? $exp['detail_note'] : (!empty($exp['master_note']) ? $exp['master_note'] : (isset($exp['label']) ? $exp['label'] : 'Pengeluaran'));
                        $expDateOnly = !empty($exp['date']) ? substr((string) $exp['date'], 0, 10) : '';
                        $expCreator = trim((string) ($exp['creator_name'] ?? ($exp['created_by_name'] ?? '')));
                        $expUpdater = trim((string) ($exp['updater_name'] ?? ($exp['updated_by_name'] ?? '')));
                        $expActorText = ($expUpdater !== '' && strcasecmp($expUpdater, $expCreator) !== 0)
                            ? ($expCreator . ' · Update: ' . $expUpdater)
                            : $expCreator;
                    @endphp
                    <div class="mp-activity-item">
                        <div class="mp-activity-left">
                            <span class="mp-activity-icon"><i class="fa fa-arrow-up"></i></span>
                            <div style="min-width:0;">
                                <p class="mp-activity-code">{{ isset($exp['label']) ? $exp['label'] : 'Pengeluaran' }}</p>
                                <p class="mp-activity-desc">
                                    {{ $expDesc }}
                                    @if ($expDateOnly !== '') • {{ $expDateOnly }} @endif
                                    @if ($expActorText !== '') • {{ $expActorText }} @endif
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

    <div id="expenseDetailModal" class="mp-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="expenseModalTitle">
        <div class="mp-modal-box">
            <div class="mp-sheet-handle"></div>
            <div class="mp-modal-head">
                <div>
                    <h3 class="mp-modal-title" id="expenseModalTitle">Detail Pengeluaran</h3>
                    <small style="color:var(--mp-text-muted);">Total: Rp{{ number_format($pengeluaranVal, 0, ',', '.') }}</small>
                </div>
                <button type="button" class="mp-close-btn" id="btnCloseExpenseModal" aria-label="Tutup">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            <div class="mp-sort-bar">
                <span style="font-size:12px; font-weight:700; color:var(--mp-text-muted);">Urutan:</span>
                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                    <button type="button" class="mp-sort-chip is-active" data-sort="date_desc">Tanggal DESC</button>
                    <button type="button" class="mp-sort-chip" data-sort="amount_desc">Nominal DESC</button>
                </div>
            </div>

            <input type="text" id="expenseSearchInput" class="mp-input" style="margin-bottom:10px;"
                placeholder="Cari catatan, voucher, akun pengeluaran, akun lawan, pembuat, atau tanggal..." autocomplete="off">

            <div id="expenseDetailList" class="mp-modal-list"></div>
        </div>
    </div>
@endsection

@section('script')
<script>
(function ($) {
    const shared = window.mpShared || {};
    const escapeHtml = shared.escapeHtml || function (val) {
        if (val === null || val === undefined) return '';
        return String(val)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    };
    const formatRp = shared.formatRp || function (num) {
        const n = Number(num) || 0;
        return 'Rp' + n.toLocaleString('id-ID');
    };

    const DONUT_SERIES = {!! json_encode($donutSeries) !!};
    const DONUT_LABELS = {!! json_encode($donutLabels) !!};
    const EXPENSE_ROWS = {!! json_encode($safeExpenseRows) !!};
    const CASH_ACCOUNTS = {!! json_encode($safeCashAccounts) !!};
    const POOL_ACCOUNTS = {!! json_encode($safePoolAccounts) !!};
    const ASSET_ACCOUNTS = {!! json_encode($safeAssetAccounts) !!};

    const KAS_TOTAL = {{ $kasVal }};
    const POOL_TOTAL = {{ $poolVal }};
    const ASET_TOTAL = {{ $asetVal }};

    const DONUT_PALETTES = {
        'gojo-young': ['#E89A86', '#F7DFC4', '#E4EBF0', '#F2E3E0', '#EAEDE3', '#C9745E', '#B89B8B'],
        'gojo':       ['#A88BF6', '#D6CCF2', '#E6E1FB', '#EFE4FC', '#9272E8', '#C4B5FD', '#7C62D6'],
        'eren':       ['#857A72', '#E2BE96', '#C4D3D9', '#D8C3B4', '#CBCBB8', '#6E645C', '#A99985'],
        'cyber-red':  ['#E35D6B', '#F6BC63', '#C6D1DA', '#F7C6C9', '#E3D6C3', '#C94655', '#F0717D'],
        'zenitsu':    ['#F2B33D', '#F9C978', '#D2E0DE', '#F7D6AF', '#EFE1B8', '#D99620', '#E5B85C'],
        'zoro':       ['#669170', '#97B398', '#D8B482', '#B4CBB8', '#C97C74', '#4E7859', '#88A98E']
    };

    let activeSort = 'date_desc';
    let donutChart = null;
    let cleanedSeries = [];
    let cleanedLabels = [];
    let totalSum = 0;

    function getActiveThemeName() {
        const t = (document.body && document.body.getAttribute('data-mp-theme')) ||
                  document.documentElement.getAttribute('data-mp-theme') ||
                  'gojo-young';
        return DONUT_PALETTES[t] ? t : 'gojo-young';
    }

    function getThemeCssVar(name, fallback) {
        const val = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
        return val || fallback;
    }

    function getDonutColors(theme) {
        return DONUT_PALETTES[theme] || DONUT_PALETTES['gojo-young'];
    }

    function formatDateOnly(rawDate) {
        if (!rawDate) return '-';
        const str = String(rawDate).trim();
        const match = str.match(/^(\d{4}-\d{2}-\d{2})/);
        if (match) return match[1];
        return str.replace(/\s+\d{2}:\d{2}(:\d{2})?.*$/, '').trim() || '-';
    }

    function normalizeAccountList(raw) {
        if (!raw) return [];
        if (Array.isArray(raw)) {
            return raw.map(function (item) {
                if (typeof item === 'string') {
                    const txt = item.trim();
                    return txt ? { label: txt, amount: null } : null;
                }
                if (item && typeof item === 'object') {
                    const lbl = String(
                        item.label ||
                        item.account_label ||
                        item.coa_label ||
                        item.account_name ||
                        item.name ||
                        item.coa_name ||
                        item.account_number ||
                        ''
                    ).trim();
                    if (!lbl) return null;
                    const amtRaw = (item.amount !== undefined && item.amount !== null)
                        ? item.amount
                        : ((item.debit !== undefined && item.debit !== null) ? item.debit : item.credit);
                    const amt = (amtRaw !== undefined && amtRaw !== null && amtRaw !== '') ? Number(amtRaw) : null;
                    return { label: lbl, amount: amt };
                }
                return null;
            }).filter(Boolean);
        }
        if (typeof raw === 'string' && raw.trim() !== '') {
            return [{ label: raw.trim(), amount: null }];
        }
        return [];
    }

    function resolveExpenseAccount(row) {
        if (!row || typeof row !== 'object') return [];
        const candidates = [
            row.debits,
            row.debit_accounts,
            row.voucher_debits,
            row.debit_label
        ];
        for (let i = 0; i < candidates.length; i++) {
            const list = normalizeAccountList(candidates[i]);
            if (list.length > 0) return list;
        }
        const selfLabel = String(row.label || row.coa_label || row.account_name || 'Pengeluaran').trim();
        return [{ label: selfLabel, amount: Number(row.amount) || null }];
    }

    function resolveCounterpartAccounts(row) {
        if (!row || typeof row !== 'object') return [];
        const candidates = [
            row.credits,
            row.credit_accounts,
            row.voucher_credits,
            row.counterparts,
            row.counter_accounts,
            row.sources,
            row.credit_sources,
            row.funding_sources,
            row.lawan,
            row.source_label,
            row.payment_source,
            row.counter_account
        ];
        for (let i = 0; i < candidates.length; i++) {
            const list = normalizeAccountList(candidates[i]);
            if (list.length > 0) return list;
        }
        return [];
    }

    function resolveInputAccountName(row) {
        if (!row || typeof row !== 'object') return '-';
        const candidates = [
            row.creator_name,
            row.created_by_name,
            row.user_name,
            row.input_by_name,
            row.input_by,
            row.author_name,
            row.creator && (row.creator.name || row.creator.username),
            row.user && (row.user.name || row.user.username),
            row.created_by
        ];
        for (let i = 0; i < candidates.length; i++) {
            const val = candidates[i];
            if (val !== undefined && val !== null && String(val).trim() !== '') {
                return String(val).trim();
            }
        }
        return '-';
    }

    function resolveUpdaterAccountName(row) {
        if (!row || typeof row !== 'object') return '';
        const candidates = [
            row.updater_name,
            row.updated_by_name,
            row.editor_name,
            row.modified_by_name,
            row.updater && (row.updater.name || row.updater.username),
            row.editor && (row.editor.name || row.editor.username)
        ];
        for (let i = 0; i < candidates.length; i++) {
            const val = candidates[i];
            if (val !== undefined && val !== null && String(val).trim() !== '') {
                return String(val).trim();
            }
        }
        return '';
    }

    function formatActorSummary(row) {
        const creator = resolveInputAccountName(row);
        const updater = resolveUpdaterAccountName(row);
        const isDifferentUpdater = updater !== '' && updater.toLowerCase() !== creator.toLowerCase();

        if (isDifferentUpdater) {
            return 'Input: ' + escapeHtml(creator) + ' · Update: ' + escapeHtml(updater);
        }
        return 'Input: ' + escapeHtml(creator);
    }

    function renderExpenseDetailList() {
        const query = String($('#expenseSearchInput').val() || '').trim().toLowerCase();
        let items = Array.isArray(EXPENSE_ROWS) ? EXPENSE_ROWS.slice() : [];

        if (query) {
            items = items.filter(function (row) {
                if (!row || typeof row !== 'object') return false;
                const desc = String(row.detail_note || row.master_note || '').toLowerCase();
                const lbl = String(row.label || '').toLowerCase();
                const dt = formatDateOnly(row.date).toLowerCase();
                const voucher = String(row.voucher_number || '').toLowerCase();
                const creator = resolveInputAccountName(row).toLowerCase();
                const updater = resolveUpdaterAccountName(row).toLowerCase();
                const expAccText = resolveExpenseAccount(row).map(function (s) { return s.label; }).join(' ').toLowerCase();
                const lawanText = resolveCounterpartAccounts(row).map(function (s) { return s.label; }).join(' ').toLowerCase();

                return desc.includes(query) ||
                    lbl.includes(query) ||
                    dt.includes(query) ||
                    voucher.includes(query) ||
                    creator.includes(query) ||
                    updater.includes(query) ||
                    expAccText.includes(query) ||
                    lawanText.includes(query);
            });
        }

        items.sort(function (a, b) {
            if (activeSort === 'amount_desc') {
                const diffAmt = (Number(b.amount) || 0) - (Number(a.amount) || 0);
                if (diffAmt !== 0) return diffAmt;
                const db = formatDateOnly(b.date);
                const da = formatDateOnly(a.date);
                if (db !== da) return db.localeCompare(da);
                return (Number(b.id) || 0) - (Number(a.id) || 0);
            }

            const da = formatDateOnly(a.date);
            const db = formatDateOnly(b.date);
            if (db !== da) return db.localeCompare(da);
            const idDiff = (Number(b.id) || 0) - (Number(a.id) || 0);
            if (idDiff !== 0) return idDiff;
            return (Number(b.amount) || 0) - (Number(a.amount) || 0);
        });

        if (!items.length) {
            $('#expenseDetailList').html(
                '<div style="text-align:center; color:var(--mp-text-muted); padding:24px; font-size:13px;">Tidak ada data pengeluaran yang cocok.</div>'
            );
            return;
        }

        const html = items.map(function (row, idx) {
            const amt = Number(row.amount) || 0;
            const note = row.detail_note || row.master_note || row.label || '-';
            const dt = formatDateOnly(row.date);
            const voucher = row.voucher_number ? String(row.voucher_number).trim() : '';
            const actorSummaryHtml = formatActorSummary(row);

            const expAccounts = resolveExpenseAccount(row);
            const lawanAccounts = resolveCounterpartAccounts(row);

            const expChips = expAccounts.map(function (acc) {
                const amtPart = (acc.amount !== null && !Number.isNaN(acc.amount) && acc.amount > 0)
                    ? (' <strong>' + escapeHtml(formatRp(acc.amount)) + '</strong>')
                    : '';
                return '<span class="mp-mini-badge-debit"><i class="fa fa-arrow-up"></i> ' + escapeHtml(acc.label) + amtPart + '</span>';
            }).join('');

            const lawanChips = lawanAccounts.length > 0
                ? lawanAccounts.map(function (acc) {
                    const amtPart = (acc.amount !== null && !Number.isNaN(acc.amount) && acc.amount > 0)
                        ? (' <strong>' + escapeHtml(formatRp(acc.amount)) + '</strong>')
                        : '';
                    return '<span class="mp-mini-badge-lawan"><i class="fa fa-exchange"></i> ' + escapeHtml(acc.label) + amtPart + '</span>';
                }).join('')
                : '<span class="mp-mini-badge-lawan"><i class="fa fa-exchange"></i> -</span>';

            return `
                <div class="mp-mini-mut-card">
                    <div class="mp-mini-mut-top">
                        <div style="min-width:0; flex:1;">
                            <p class="mp-mini-mut-title">#${idx + 1} · ${escapeHtml(note)}</p>
                            ${voucher ? '<p class="mp-mini-mut-voucher">' + escapeHtml(voucher) + '</p>' : ''}
                        </div>
                        <div class="mp-mini-mut-amt">${formatRp(amt)}</div>
                    </div>
                    <div class="mp-mini-mut-body">
                        <div class="mp-mini-mut-line">
                            <span style="color:var(--mp-text-muted); font-weight:700; min-width:54px;">Akun:</span>
                            ${expChips}
                        </div>
                        <div class="mp-mini-mut-line">
                            <span style="color:var(--mp-text-muted); font-weight:700; min-width:54px;">Lawan:</span>
                            ${lawanChips}
                        </div>
                        <div class="mp-mini-mut-foot">
                            <span class="mp-mini-mut-user"><i class="fa fa-user-o"></i> ${actorSummaryHtml}</span>
                            <span><i class="fa fa-calendar-o"></i> ${escapeHtml(dt)}</span>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        $('#expenseDetailList').html(html);
    }

    function openExpenseModal() {
        activeSort = 'date_desc';
        $('.mp-sort-chip').removeClass('is-active');
        $('.mp-sort-chip[data-sort="date_desc"]').addClass('is-active');
        $('#expenseSearchInput').val('');
        renderExpenseDetailList();
        $('#expenseDetailModal').addClass('is-open');
        setTimeout(function () { $('#expenseSearchInput').focus(); }, 120);
    }

    function renderCustomDonutLegend(labels, series, sum, colors) {
        const $leg = $('#doughnutCustomLegend');
        if (!$leg.length) return;

        if (sum <= 0) {
            $leg.html(
                '<div class="mp-legend-row">'
                + '<div class="mp-legend-left"><span class="mp-legend-dot" style="background:var(--mp-border);"></span><span class="mp-legend-name">Belum ada data</span></div>'
                + '<div class="mp-legend-right"><span class="mp-legend-pct">0%</span><span class="mp-legend-amt">Rp0</span></div>'
                + '</div>'
            );
            return;
        }

        const html = labels.map(function (lbl, idx) {
            const val = Math.max(0, Number(series[idx]) || 0);
            const pct = ((val / sum) * 100).toFixed(0);
            const color = colors[idx % colors.length];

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

    function syncDonutTheme(themeName) {
        const activeTheme = themeName || getActiveThemeName();
        const colors = getDonutColors(activeTheme);
        const textColor = getThemeCssVar('--mp-text', '#332D29');
        const mutedColor = getThemeCssVar('--mp-text-muted', '#6B635C');
        const surfaceColor = getThemeCssVar('--mp-surface', '#FFFFFF');

        renderCustomDonutLegend(cleanedLabels, cleanedSeries, totalSum, colors);

        if (donutChart) {
            donutChart.updateOptions({
                colors: colors,
                stroke: {
                    width: 3,
                    colors: [surfaceColor]
                },
                plotOptions: {
                    pie: {
                        donut: {
                            labels: {
                                name: { color: mutedColor },
                                value: { color: textColor },
                                total: { color: mutedColor }
                            }
                        }
                    }
                }
            }, false, false);
        }
    }

    const donutEl = document.querySelector('#doughnutChart');
    if (donutEl && typeof ApexCharts !== 'undefined') {
        cleanedSeries = (Array.isArray(DONUT_SERIES) ? DONUT_SERIES : []).map(function (v) {
            return Math.max(0, Number(v) || 0);
        });
        cleanedLabels = (Array.isArray(DONUT_LABELS) && DONUT_LABELS.length === cleanedSeries.length)
            ? DONUT_LABELS
            : cleanedSeries.map(function (_, i) { return 'Kategori ' + (i + 1); });

        totalSum = cleanedSeries.reduce(function (a, b) { return a + b; }, 0);

        const initTheme = getActiveThemeName();
        const initColors = getDonutColors(initTheme);
        const initText = getThemeCssVar('--mp-text', '#332D29');
        const initMuted = getThemeCssVar('--mp-text-muted', '#6B635C');
        const initSurface = getThemeCssVar('--mp-surface', '#FFFFFF');

        renderCustomDonutLegend(cleanedLabels, cleanedSeries, totalSum, initColors);

        donutChart = new ApexCharts(donutEl, {
            series: totalSum > 0 ? cleanedSeries : [1],
            labels: totalSum > 0 ? cleanedLabels : ['Belum ada data'],
            chart: {
                type: 'donut',
                height: 220
            },
            colors: initColors,
            stroke: {
                width: 3,
                colors: [initSurface]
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
                                color: initMuted,
                                offsetY: 18
                            },
                            value: {
                                show: true,
                                fontSize: '16px',
                                fontWeight: 800,
                                color: initText,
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
                                color: initMuted,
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

    document.addEventListener('mp:theme-changed', function (e) {
        const nextTheme = (e && e.detail && e.detail.theme) ? e.detail.theme : getActiveThemeName();
        syncDonutTheme(nextTheme);
    });

    function closeExpenseModal() {
        $('#expenseDetailModal').removeClass('is-open');
    }

    $('#btnOpenExpenseModal, #btnTileExpense, #btnDetailPengeluaranInline, #btnSeeAllExpense').on('click', openExpenseModal);
    $('#btnCloseExpenseModal').on('click', closeExpenseModal);
    $('#expenseDetailModal').on('click', function (e) { if (e.target === this) closeExpenseModal(); });

    $('.mp-sort-chip').on('click', function () {
        activeSort = $(this).data('sort') || 'date_desc';
        $('.mp-sort-chip').removeClass('is-active');
        $(this).addClass('is-active');
        renderExpenseDetailList();
    });

    $('#expenseSearchInput').on('input', renderExpenseDetailList);

    function showAccountBreakdownPopup(title, totalVal, accounts) {
        const list = Array.isArray(accounts) ? accounts : [];
        const primaryColor = getThemeCssVar('--mp-primary-strong', '#C9745E');
        const borderColor = getThemeCssVar('--mp-border-subtle', '#EFECE5');

        let rowsHtml = '';
        if (list.length) {
            rowsHtml = '<div style="text-align:left; margin-top:10px; max-height:240px; overflow-y:auto;">'
                + list.map(function (acc) {
                    return '<div style="display:flex; justify-content:space-between; gap:8px; padding:8px 0; border-bottom:1px solid ' + borderColor + '; font-size:13px;">'
                        + '<span>' + escapeHtml(acc.label || acc.name || '-') + '</span>'
                        + '<strong>' + formatRp(acc.balance || 0) + '</strong>'
                        + '</div>';
                }).join('')
                + '</div>';
        }

        Swal.fire({
            title: title,
            html: '<div style="font-size:18px; font-weight:800; color:' + primaryColor + ';">' + formatRp(totalVal) + '</div>' + rowsHtml,
            confirmButtonColor: primaryColor
        });
    }

    $('#btnMetricKas').on('click', function () { showAccountBreakdownPopup('Saldo Kas', KAS_TOTAL, CASH_ACCOUNTS); });
    $('#btnMetricPool').on('click', function () { showAccountBreakdownPopup('Saldo Pool', POOL_TOTAL, POOL_ACCOUNTS); });
    $('#btnMetricAset').on('click', function () { showAccountBreakdownPopup('Total Aset (Kas + Pool)', ASET_TOTAL, ASSET_ACCOUNTS); });
})(jQuery);
</script>
@endsection