<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title : 'Account Mutation' }} — MoneyPool</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: #f5f5f4;
            color: #1e293b;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        .mp-page {
            min-height: 100vh;
            padding-bottom: 88px;
        }

        .mp-hero {
            background: linear-gradient(115deg, #fffbeb 0%, #fef3c7 52%, #fde68a 100%);
            border-bottom: 1px solid #e7e5e4;
            padding: 16px 18px 18px;
        }

        .mp-hero-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .mp-back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #1e293b;
            font-weight: 700;
            font-size: 16px;
            text-decoration: none;
        }

        .mp-back-link:hover {
            color: #b45309;
        }

        .mp-badge-group {
            background: #d1fae5;
            color: #065f46;
            font-size: 11px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            white-space: nowrap;
        }

        .mp-main {
            max-width: 1120px;
            margin: 14px auto 0;
            padding: 0 14px;
        }

        .mp-search-wrap {
            position: relative;
            margin-bottom: 12px;
        }

        .mp-search-ico {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #92400e;
            pointer-events: none;
        }

        .mp-search-input {
            width: 100%;
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 20px;
            padding: 11px 16px 11px 42px;
            font-size: 16px;
            color: #1e293b;
            outline: none;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .mp-search-input:focus {
            border-color: #d97706;
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.14);
        }

        .mp-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 14px;
        }

        .mp-btn {
            border: 0;
            border-radius: 16px;
            padding: 9px 13px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.12s ease;
        }

        .mp-btn:active {
            transform: scale(0.94);
        }

        .mp-btn-amber {
            background: linear-gradient(180deg, #fbbf24 0%, #d97706 100%);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(217, 119, 6, 0.22);
        }

        .mp-btn-soft-amber {
            background: #fef08a;
            color: #713f12;
        }

        .mp-btn-sage {
            background: #d1fae5;
            color: #065f46;
        }

        .mp-btn-white {
            background: #ffffff;
            color: #1e293b;
            border: 1px solid #e7e5e4;
        }

        .mp-card {
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 16px;
            padding: 14px 16px;
            margin-bottom: 12px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
        }

        .mp-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f1f5f9;
        }

        .mp-voucher {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
        }

        .mp-status-posted {
            background: #d1fae5;
            color: #065f46;
            font-size: 11px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .mp-status-draft {
            background: #ffedd5;
            color: #c2410c;
            font-size: 11px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .mp-meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding: 10px 0 4px;
        }

        .mp-meta-left {
            border-right: 1px solid #f1f5f9;
            padding-right: 8px;
        }

        .mp-meta-lbl {
            margin: 0 0 2px;
            font-size: 12px;
            color: #64748b;
        }

        .mp-meta-val {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
        }

        .mp-actions {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 8px;
            margin-top: 12px;
        }

        .mp-act-btn {
            border: 0;
            border-radius: 14px;
            padding: 10px 12px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.12s ease;
        }

        .mp-act-btn:active {
            transform: scale(0.95);
        }

        .mp-act-history {
            background: #f5f5f4;
            color: #334155;
        }

        .mp-act-edit {
            background: #fef08a;
            color: #713f12;
        }

        .mp-act-delete {
            background: #fee2e2;
            color: #dc2626;
            padding: 10px 14px;
        }

        .mp-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1060;
            display: none;
        }

        .mp-backdrop.is-open {
            display: block;
        }

        .mp-sheet {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            max-width: 560px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 24px 24px 0 0;
            padding: 14px 18px 24px;
            z-index: 1070;
            transform: translateY(100%);
            transition: transform 0.25s ease;
            max-height: 82vh;
            overflow-y: auto;
            box-shadow: 0 -10px 30px rgba(15, 23, 42, 0.16);
        }

        .mp-sheet.is-open {
            transform: translateY(0);
        }

        .mp-sheet-handle {
            width: 40px;
            height: 4px;
            border-radius: 999px;
            background: #d6d3d1;
            margin: 0 auto 12px;
        }

        .mp-form-group {
            margin-bottom: 12px;
        }

        .mp-form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 4px;
        }

        .mp-form-control {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 16px;
            color: #1e293b;
            background: #ffffff;
            outline: none;
        }

        .mp-form-control:focus {
            border-color: #d97706;
        }

        .mp-skel {
            height: 14px;
            border-radius: 8px;
            background: #e7e5e4;
            margin-bottom: 8px;
            animation: mpPulse 1.2s infinite ease-in-out;
        }

        @keyframes mpPulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        .mp-bottom-nav {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1050;
            background: #ffffff;
            border-top: 1px solid #e7e5e4;
            box-shadow: 0 -6px 20px rgba(15, 23, 42, 0.06);
            padding: 8px 16px calc(8px + env(safe-area-inset-bottom, 0px));
        }

        .mp-bottom-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-around;
        }

        .mp-nav-link {
            background: transparent;
            border: 0;
            padding: 4px 16px;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .mp-nav-link.is-active,
        .mp-nav-link:hover {
            color: #b45309;
        }

        .mp-nav-link i {
            font-size: 18px;
        }
    </style>
</head>
<body>
    @php
        $safeFilters = (isset($filters) && is_array($filters)) ? $filters : [];
        $fSearch = isset($safeFilters['search']) ? (string) $safeFilters['search'] : '';
        $fStatus = isset($safeFilters['status']) ? (string) $safeFilters['status'] : '';
        $fDateFrom = isset($safeFilters['date_from']) ? (string) $safeFilters['date_from'] : '';
        $fDateTo = isset($safeFilters['date_to']) ? (string) $safeFilters['date_to'] : '';
    @endphp

    <div class="mp-page">
        <header class="mp-hero">
            <div class="mp-hero-inner">
                <a href="{{ route('dashboard') }}" class="mp-back-link">
                    <i class="fa fa-arrow-left"></i>
                    <span>Account Mutation</span>
                </a>
                <span class="mp-badge-group">house1</span>
            </div>
        </header>

        <main class="mp-main">
            <div class="mp-search-wrap">
                <i class="fa fa-search mp-search-ico"></i>
                <input type="text" id="mobileSearchInput" class="mp-search-input"
                    placeholder="Cari nomor voucher atau catatan..." value="{{ $fSearch }}">
            </div>

            <div class="mp-toolbar">
                <div style="display:flex; flex-wrap:wrap; align-items:center; gap:8px;">
                    <button type="button" id="btnResetFilters" class="mp-btn mp-btn-amber" title="Reset Filter">
                        <i class="fa fa-refresh"></i>
                    </button>
                    <button type="button" id="btnOpenFilterSheet" class="mp-btn mp-btn-amber">
                        <i class="fa fa-sliders"></i>
                        <span>Filter</span>
                    </button>
                    <button type="button" id="btnDateFilterChip" class="mp-btn mp-btn-white">
                        <i class="fa fa-calendar" style="color:#b45309;"></i>
                        <span id="dateRangeText">Rentang Tanggal</span>
                    </button>
                </div>

                <div style="display:flex; align-items:center; gap:8px;">
                    <a href="{{ route('account-mutation.quick') }}" class="mp-btn mp-btn-sage">
                        <i class="fa fa-bolt"></i>
                        <span>Quick Entry</span>
                    </a>
                    <a href="{{ route('account-mutation.create') }}" class="mp-btn mp-btn-soft-amber">
                        <i class="fa fa-plus"></i>
                        <span>Baru</span>
                    </a>
                </div>
            </div>

            <input type="hidden" id="filterStatus" value="{{ $fStatus }}">
            <input type="hidden" id="filterDateFrom" value="{{ $fDateFrom }}">
            <input type="hidden" id="filterDateTo" value="{{ $fDateTo }}">

            <div id="mutationCardsContainer"></div>

            <div id="loadMoreWrap" style="display:none; text-align:center; margin-top:12px;">
                <button type="button" id="btnLoadMore" class="mp-btn mp-btn-white">
                    Muat Lebih Banyak
                </button>
            </div>
        </main>
    </div>

    <div id="mpBackdrop" class="mp-backdrop"></div>

    {{-- Bottom Sheet Filter --}}
    <div id="filterSheet" class="mp-sheet" role="dialog" aria-modal="true">
        <div class="mp-sheet-handle"></div>
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
            <h6 style="margin:0; font-size:16px; font-weight:700; color:#1e293b;">Filter Mutasi</h6>
            <button type="button" class="mp-btn mp-btn-white close-sheet-btn" style="padding:6px 10px;">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="mp-form-group">
            <label for="sheetStatus" class="mp-form-label">Status</label>
            <select id="sheetStatus" class="mp-form-control">
                <option value="">Semua Status</option>
                <option value="posted">Posted</option>
                <option value="draft">Draft</option>
            </select>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
            <div class="mp-form-group">
                <label for="sheetDateFrom" class="mp-form-label">Dari Tanggal</label>
                <input type="date" id="sheetDateFrom" class="mp-form-control">
            </div>
            <div class="mp-form-group">
                <label for="sheetDateTo" class="mp-form-label">Sampai Tanggal</label>
                <input type="date" id="sheetDateTo" class="mp-form-control">
            </div>
        </div>

        <button type="button" id="btnApplyFilter" class="mp-btn mp-btn-amber" style="width:100%; justify-content:center; padding:12px 16px; font-size:15px;">
            Terapkan Filter
        </button>
    </div>

    {{-- Bottom Sheet History --}}
    <div id="historySheet" class="mp-sheet" role="dialog" aria-modal="true">
        <div class="mp-sheet-handle"></div>
        <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:12px;">
            <div>
                <h6 style="margin:0; font-size:16px; font-weight:700; color:#1e293b;">Riwayat Perubahan</h6>
                <small id="historySheetSub" style="color:#64748b;">-</small>
            </div>
            <button type="button" class="mp-btn mp-btn-white close-sheet-btn" style="padding:6px 10px;">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div id="historySheetBody">
            <p style="color:#64748b; font-size:13px; margin:0;">Memuat riwayat...</p>
        </div>
    </div>

    {{-- Bottom Navigation: Home, PIN, Logout --}}
    <nav class="mp-bottom-nav" aria-label="Bottom Navigation">
        <div class="mp-bottom-inner">
            <a href="{{ route('dashboard') }}" class="mp-nav-link">
                <i class="fa fa-home"></i>
                <span>Home</span>
            </a>

            <a href="{{ route('account-mutation.quick') }}" class="mp-nav-link">
                <i class="fa fa-bolt"></i>
                <span>Quick Entry</span>
            </a>

            <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="mp-nav-link">
                    <i class="fa fa-sign-out"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </nav>

    <script>
    (function ($) {
        const DATA_URL = "{{ route('account-mutation.data') }}";
        const LOGS_BASE_URL = "{{ url('account-mutation') }}";
        const EDIT_BASE_URL = "{{ url('account-mutation') }}";
        const CSRF_TOKEN = "{{ csrf_token() }}";
        const FLASH_STATUS = {!! json_encode(session('status')) !!};
        const FLASH_SUCCESS = {!! json_encode(session('success')) !!};
        const FLASH_ERROR = {!! json_encode(session('error')) !!};

        let currentPage = 1;
        const perPage = 10;
        let isLoading = false;
        let hasMore = true;
        let searchTimer = null;

        function escapeHtml(val) {
            if (val === null || val === undefined || val === '') return '-';
            return String(val)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function stripHtml(htmlStr) {
            if (!htmlStr) return '';
            try {
                const div = document.createElement('div');
                div.innerHTML = String(htmlStr);
                return (div.textContent || div.innerText || '').trim();
            } catch (e) {
                return String(htmlStr).replace(/<[^>]*>/g, '').trim();
            }
        }

        function updateDateText() {
            const from = $('#filterDateFrom').val();
            const to = $('#filterDateTo').val();
            if (from && to) {
                $('#dateRangeText').text(from + ' s/d ' + to);
            } else if (from) {
                $('#dateRangeText').text('Mulai ' + from);
            } else if (to) {
                $('#dateRangeText').text('S/d ' + to);
            } else {
                $('#dateRangeText').text('Rentang Tanggal');
            }
        }

        function renderSkeletons(count = 3) {
            let html = '';
            for (let i = 0; i < count; i++) {
                html += '<div class="mp-card">'
                    + '<div class="mp-skel" style="width:50%;"></div>'
                    + '<div class="mp-skel" style="width:82%;"></div>'
                    + '<div class="mp-skel" style="width:36%;"></div>'
                    + '</div>';
            }
            $('#mutationCardsContainer').html(html);
        }

        function renderCards(rows, isAppend) {
            if (!isAppend) {
                $('#mutationCardsContainer').empty();
            }

            if (!Array.isArray(rows) || rows.length === 0) {
                if (!isAppend) {
                    $('#mutationCardsContainer').html(
                        '<div class="mp-card" style="text-align:center; color:#64748b; padding:24px;">Belum ada data Account Mutation.</div>'
                    );
                }
                return;
            }

            let html = '';
            rows.forEach(function (item) {
                try {
                    if (!item || typeof item !== 'object') return;
                    const id = item.id;
                    const statusRaw = String(item.status || '');
                    const statusClean = stripHtml(statusRaw).toLowerCase();
                    const isPosted = statusRaw.toLowerCase().includes('posted') || statusClean === 'posted';
                    const badge = isPosted
                        ? '<span class="mp-status-posted">Posted</span>'
                        : '<span class="mp-status-draft">Draft</span>';

                    const dateText = escapeHtml(stripHtml(item.date) || '-');
                    const voucherRaw = stripHtml(item.voucher_number);
                    const voucherTitle = escapeHtml(voucherRaw || ('#' + id));
                    const totalText = escapeHtml(stripHtml(item.total) || 'Rp0');

                    const editUrl = EDIT_BASE_URL + '/' + id + '/edit';
                    const destroyUrl = EDIT_BASE_URL + '/' + id;

                    html += '<div class="mp-card">'
                        + '<div class="mp-card-top">'
                        + '  <div style="min-width:0;">'
                        + '    <p class="mp-voucher">' + voucherTitle + '</p>'
                        + '  </div>'
                        + '  ' + badge
                        + '</div>'
                        + '<div class="mp-meta-grid">'
                        + '  <div class="mp-meta-left">'
                        + '    <p class="mp-meta-lbl">Tanggal</p>'
                        + '    <p class="mp-meta-val">' + dateText + '</p>'
                        + '  </div>'
                        + '  <div>'
                        + '    <p class="mp-meta-lbl">Total</p>'
                        + '    <p class="mp-meta-val">' + totalText + '</p>'
                        + '  </div>'
                        + '</div>'
                        + '<div class="mp-actions">'
                        + '  <button type="button" class="mp-act-btn mp-act-history btn-open-history" data-id="' + id + '" data-label="' + voucherTitle + '">'
                        + '    <i class="fa fa-history"></i><span>History</span>'
                        + '  </button>'
                        + '  <a href="' + editUrl + '" class="mp-act-btn mp-act-edit">'
                        + '    <i class="fa fa-pencil"></i><span>Edit</span>'
                        + '  </a>'
                        + '  <form action="' + destroyUrl + '" method="POST" style="margin:0;" class="form-delete-mutation" data-mutation-label="' + voucherTitle + '">'
                        + '    <input type="hidden" name="_token" value="' + CSRF_TOKEN + '">'
                        + '    <input type="hidden" name="_method" value="DELETE">'
                        + '    <button type="submit" class="mp-act-btn mp-act-delete" title="Hapus"><i class="fa fa-trash"></i></button>'
                        + '  </form>'
                        + '</div>'
                        + '</div>';
                } catch (err) {
                    console.error('Gagal render item mutasi:', item, err);
                }
            });

            if (html === '' && !isAppend) {
                $('#mutationCardsContainer').html(
                    '<div class="mp-card" style="text-align:center; color:#64748b; padding:24px;">Belum ada data Account Mutation.</div>'
                );
                return;
            }

            $('#mutationCardsContainer').append(html);
        }

        function fetchMutations(isAppend) {
            if (isLoading) return;
            isLoading = true;

            if (!isAppend) {
                currentPage = 1;
                hasMore = true;
                renderSkeletons(3);
            }

            const startIdx = (currentPage - 1) * perPage;

            $.ajax({
                url: DATA_URL,
                method: 'GET',
                data: {
                    draw: currentPage,
                    start: startIdx,
                    length: perPage,
                    search_value: $('#mobileSearchInput').val(),
                    status: $('#filterStatus').val(),
                    date_from: $('#filterDateFrom').val(),
                    date_to: $('#filterDateTo').val()
                },
                success: function (res) {
                    const rows = (res && Array.isArray(res.data)) ? res.data : [];
                    const totalRecords = Number((res && (res.recordsFiltered ?? res.recordsTotal)) ?? rows.length);
                    renderCards(rows, isAppend);

                    hasMore = (startIdx + rows.length) < totalRecords && rows.length > 0;
                    $('#loadMoreWrap').toggle(hasMore);
                    if (hasMore) {
                        currentPage += 1;
                    }
                },
                error: function () {
                    if (!isAppend) {
                        $('#mutationCardsContainer').html(
                            '<div class="mp-card" style="text-align:center; color:#dc2626; padding:20px;">Gagal memuat data mutasi.</div>'
                        );
                    }
                },
                complete: function () {
                    isLoading = false;
                }
            });
        }

        function openSheet($sheet) {
            $('#mpBackdrop').addClass('is-open');
            setTimeout(function () {
                $sheet.addClass('is-open');
            }, 10);
        }

        function closeAllSheets() {
            $('.mp-sheet').removeClass('is-open');
            setTimeout(function () {
                $('#mpBackdrop').removeClass('is-open');
            }, 220);
        }

        $('#btnOpenFilterSheet, #btnDateFilterChip').on('click', function () {
            $('#sheetStatus').val($('#filterStatus').val());
            $('#sheetDateFrom').val($('#filterDateFrom').val());
            $('#sheetDateTo').val($('#filterDateTo').val());
            openSheet($('#filterSheet'));
        });

        $('#btnApplyFilter').on('click', function () {
            $('#filterStatus').val($('#sheetStatus').val());
            $('#filterDateFrom').val($('#sheetDateFrom').val());
            $('#filterDateTo').val($('#sheetDateTo').val());
            updateDateText();
            closeAllSheets();
            fetchMutations(false);
        });

        $('#btnResetFilters').on('click', function () {
            $('#mobileSearchInput').val('');
            $('#filterStatus, #filterDateFrom, #filterDateTo').val('');
            updateDateText();
            fetchMutations(false);
        });

        $('#mobileSearchInput').on('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                fetchMutations(false);
            }, 350);
        });

        $('#btnLoadMore').on('click', function () {
            fetchMutations(true);
        });

        $(document).on('click', '.btn-open-history', function () {
            const id = $(this).data('id');
            const label = $(this).data('label');
            $('#historySheetSub').text('Mutasi ' + label);
            $('#historySheetBody').html('<p style="color:#64748b; font-size:13px; margin:0;"><i class="fa fa-spinner fa-spin"></i> Memuat riwayat...</p>');
            openSheet($('#historySheet'));

            $.get(LOGS_BASE_URL + '/' + id + '/logs', function (logs) {
                if (!Array.isArray(logs) || !logs.length) {
                    $('#historySheetBody').html('<p style="color:#64748b; font-size:13px; margin:0;">Belum ada log perubahan tercatat.</p>');
                    return;
                }
                const html = logs.map(function (log) {
                    return '<div style="padding:10px 12px; margin-bottom:8px; border-radius:12px; background:#fafaf9; border:1px solid #e7e5e4;">'
                        + '<div style="display:flex; justify-content:space-between; font-size:13px;">'
                        + '<strong>' + escapeHtml(log.action || 'update') + ' · ' + escapeHtml(log.user_name || 'Sistem') + '</strong>'
                        + '<span style="color:#64748b;">' + escapeHtml(log.time || '-') + '</span>'
                        + '</div>'
                        + '</div>';
                }).join('');
                $('#historySheetBody').html(html);
            }).fail(function () {
                $('#historySheetBody').html('<p style="color:#dc2626; font-size:13px; margin:0;">Gagal memuat riwayat.</p>');
            });
        });

        $('.close-sheet-btn, #mpBackdrop').on('click', closeAllSheets);

        document.addEventListener('submit', async function (e) {
            const form = e.target.closest('.form-delete-mutation');
            if (!form) return;

            e.preventDefault();
            const label = form.getAttribute('data-mutation-label') || 'mutasi ini';

            if (typeof Swal !== 'undefined') {
                const res = await Swal.fire({
                    title: 'Hapus Mutasi?',
                    text: 'Yakin ingin menghapus mutasi ' + label + '? Data jurnal terkait juga akan dihapus.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#94a3b8'
                });
                if (res.isConfirmed) {
                    form.submit();
                }
                return;
            }

            if (window.confirm('Hapus mutasi ' + label + '?')) {
                form.submit();
            }
        }, true);

        $('#logoutForm').on('submit', async function (e) {
            e.preventDefault();
            const form = this;
            if (typeof Swal !== 'undefined') {
                const res = await Swal.fire({
                    title: 'Logout?',
                    text: 'Yakin ingin keluar dari aplikasi?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#d97706',
                    cancelButtonColor: '#94a3b8'
                });
                if (res.isConfirmed) {
                    form.submit();
                }
                return;
            }
            if (window.confirm('Yakin ingin keluar dari aplikasi?')) {
                form.submit();
            }
        });

        if (FLASH_STATUS || FLASH_SUCCESS) {
            Swal.fire({
                title: 'Berhasil',
                text: FLASH_STATUS || FLASH_SUCCESS,
                icon: 'success',
                confirmButtonColor: '#d97706'
            });
        } else if (FLASH_ERROR) {
            Swal.fire({
                title: 'Gagal',
                text: FLASH_ERROR,
                icon: 'error',
                confirmButtonColor: '#d97706'
            });
        }

        updateDateText();
        fetchMutations(false);
    })(jQuery);
    </script>
</body>
</html>