@extends('layouts.director')

@section('head_extra')
<style>
    .mp-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 12px;
    }

    .mp-toolbar-group {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .mp-calendar-ico {
        color: var(--mp-primary-strong);
    }

    /* Bedakan peran aksi di card mutasi (aman untuk semua tema & DB theme) */
    .mp-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 12px;
    }

    .mp-act-btn {
        appearance: none;
        font-family: inherit;
        text-decoration: none;
        border-radius: 12px;
        height: 36px;
        padding: 0 12px;
        font-size: 12.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.12s ease;
    }

    .mp-act-btn:active {
        transform: scale(0.98);
    }

    .mp-act-history,
    .mp-act-edit {
        flex: 1 1 0;
        min-width: 0;
    }

    /* History: netral soft (beda dari Edit) */
    .mp-act-history {
        background: var(--mp-surface-soft);
        color: var(--mp-text-soft);
        border: 1px solid var(--mp-border);
    }

    .mp-act-history:hover {
        background: var(--mp-surface);
        border-color: var(--mp-text-muted);
        color: var(--mp-text);
    }

    /* Edit: primary soft pastel sesuai tema aktif */
    .mp-act-edit {
        background: var(--mp-primary-soft-bg);
        color: var(--mp-primary-ink);
        border: 1px solid var(--mp-primary);
    }

    .mp-act-edit:hover {
        background: var(--mp-primary);
        border-color: var(--mp-primary-strong);
        color: var(--mp-surface);
    }

    /* Delete: tetap merah pastel / danger */
    .mp-act-delete {
        flex: 0 0 40px;
        width: 40px;
        padding: 0;
        background: var(--mp-accent-pink-bg, #fbe8ea);
        color: var(--mp-danger-ink, #9f2d2d);
        border: 1px solid color-mix(in srgb, var(--mp-danger-ink, #9f2d2d) 28%, var(--mp-border));
    }

    .mp-act-delete:hover {
        background: var(--mp-danger-ink, #9f2d2d);
        border-color: var(--mp-danger-ink, #9f2d2d);
        color: var(--mp-surface);
    }

    /* Bedakan badge QUICK vs Posted */
    .mp-voucher-quick-badge {
        background: var(--mp-accent-sky-bg, var(--mp-surface-soft));
        color: var(--mp-accent-sky-ink, var(--mp-text-soft));
        border: 1px solid var(--mp-border);
    }

    .mp-status-posted {
        background: var(--mp-accent-lime-bg);
        color: var(--mp-accent-lime-ink);
        border: 1px solid var(--mp-lime);
    }

    .mp-status-draft {
        background: var(--mp-surface-soft);
        color: var(--mp-text-muted);
        border: 1px solid var(--mp-border);
    }

    .mp-sheet-title {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: var(--mp-text);
    }

    .mp-sheet-sub {
        color: var(--mp-text-muted);
    }

    .mp-sheet-loading {
        color: var(--mp-text-muted);
        font-size: 13px;
        margin: 0;
    }

    .mp-sheet-error {
        color: var(--mp-danger-ink);
        font-size: 13px;
        margin: 0;
    }

    .mp-history-item {
        padding: 10px 12px;
        margin-bottom: 8px;
        border-radius: 12px;
        background: var(--mp-surface-soft);
        border: 1px solid var(--mp-border);
    }

    .mp-history-head {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        font-size: 13px;
        color: var(--mp-text);
    }

    .mp-history-time {
        color: var(--mp-text-muted);
        white-space: nowrap;
    }

    .mp-empty-state {
        text-align: center;
        color: var(--mp-text-muted);
        padding: 24px;
    }

    .mp-error-state {
        text-align: center;
        color: var(--mp-danger-ink);
        padding: 20px;
    }

    .mp-coa-empty {
        color: var(--mp-text-muted);
    }

    .mp-btn-full {
        width: 100%;
        justify-content: center;
        padding: 12px 16px;
        font-size: 15px;
    }

    .mp-btn-close-sheet {
        padding: 6px 10px;
    }

    .mp-load-more-wrap {
        display: none;
        text-align: center;
        margin-top: 12px;
    }

    .mp-inline-form {
        margin: 0;
    }
</style>
@endsection

@section('content')
    @php
        $groupBadge = (isset($activeGroup) && !empty($activeGroup->group_name)) ? (string) $activeGroup->group_name : 'house1';
        $safeFilters = (isset($filters) && is_array($filters)) ? $filters : [];
        $fSearch = isset($safeFilters['search']) ? (string) $safeFilters['search'] : '';
        $fStatus = isset($safeFilters['status']) ? (string) $safeFilters['status'] : '';
        $fDateFrom = isset($safeFilters['date_from']) ? (string) $safeFilters['date_from'] : '';
        $fDateTo = isset($safeFilters['date_to']) ? (string) $safeFilters['date_to'] : '';
    @endphp

    @include('partials.page-hero', [
        'heroTitle'  => 'Account Mutation',
        'backUrl'    => route('dashboard'),
        'groupBadge' => $groupBadge,
    ])

    <main class="mp-main">
        <div class="mp-search-wrap">
            <i class="fa fa-search mp-search-ico"></i>
            <input type="text" id="mobileSearchInput" class="mp-search-input"
                placeholder="Cari nomor voucher atau catatan..." value="{{ $fSearch }}">
        </div>

        <div class="mp-toolbar">
            <div class="mp-toolbar-group">
                <button type="button" id="btnResetFilters" class="mp-btn mp-btn-amber" title="Reset Filter">
                    <i class="fa fa-refresh"></i>
                </button>
                <button type="button" id="btnOpenFilterSheet" class="mp-btn mp-btn-amber">
                    <i class="fa fa-sliders"></i>
                    <span>Filter</span>
                </button>
                <button type="button" id="btnDateFilterChip" class="mp-btn mp-btn-white">
                    <i class="fa fa-calendar mp-calendar-ico"></i>
                    <span id="dateRangeText">Rentang Tanggal</span>
                </button>
            </div>

            <div class="mp-toolbar-group">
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

        <div id="loadMoreWrap" class="mp-load-more-wrap">
            <button type="button" id="btnLoadMore" class="mp-btn mp-btn-white">
                Muat Lebih Banyak
            </button>
        </div>
    </main>

    <div id="mpBackdrop" class="mp-backdrop"></div>

    <div id="filterSheet" class="mp-sheet" role="dialog" aria-modal="true">
        <div class="mp-sheet-handle"></div>
        <div class="mp-card-head">
            <h6 class="mp-sheet-title">Filter Mutasi</h6>
            <button type="button" class="mp-btn mp-btn-white close-sheet-btn mp-btn-close-sheet">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="mp-group">
            <label for="sheetStatus" class="mp-label">Status</label>
            <select id="sheetStatus" class="mp-input">
                <option value="">Semua Status</option>
                <option value="posted">Posted</option>
                <option value="draft">Draft</option>
            </select>
        </div>

        <div class="mp-grid-2">
            <div class="mp-group">
                <label for="sheetDateFrom" class="mp-label">Dari Tanggal</label>
                <input type="date" id="sheetDateFrom" class="mp-input">
            </div>
            <div class="mp-group">
                <label for="sheetDateTo" class="mp-label">Sampai Tanggal</label>
                <input type="date" id="sheetDateTo" class="mp-input">
            </div>
        </div>

        <button type="button" id="btnApplyFilter" class="mp-btn mp-btn-amber mp-btn-full">
            Terapkan Filter
        </button>
    </div>

    <div id="historySheet" class="mp-sheet" role="dialog" aria-modal="true">
        <div class="mp-sheet-handle"></div>
        <div class="mp-card-head">
            <div>
                <h6 class="mp-sheet-title">Riwayat Perubahan</h6>
                <small id="historySheetSub" class="mp-sheet-sub">-</small>
            </div>
            <button type="button" class="mp-btn mp-btn-white close-sheet-btn mp-btn-close-sheet">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div id="historySheetBody">
            <p class="mp-sheet-loading">Memuat riwayat...</p>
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

    function getThemeVar(name, fallback) {
        const el = document.querySelector('[data-mp-theme]') || document.documentElement;
        const val = getComputedStyle(el).getPropertyValue(name).trim();
        return val || fallback;
    }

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

    function parseVoucherCell(rawHtml, fallbackId) {
        const rawStr = String(rawHtml || '');
        const isQuick = /QUICK/i.test(rawStr);

        let voucherText = '';
        let noteText = '';

        try {
            const temp = document.createElement('div');
            temp.innerHTML = rawStr;

            const boldEl = temp.querySelector('.font-weight-bold') || temp.firstElementChild;
            if (boldEl) {
                const cloneBold = boldEl.cloneNode(true);
                cloneBold.querySelectorAll('span').forEach(function (sp) {
                    if (/^\s*QUICK\s*$/i.test(sp.textContent || '')) {
                        sp.remove();
                    }
                });
                voucherText = (cloneBold.textContent || '').trim();

                const nextEl = boldEl.nextElementSibling;
                if (nextEl) {
                    noteText = (nextEl.textContent || '').trim();
                }
            } else {
                voucherText = stripHtml(rawStr);
            }
        } catch (e) {
            voucherText = stripHtml(rawStr);
        }

        if (!voucherText) {
            voucherText = '#' + fallbackId;
        }

        voucherText = voucherText.replace(/QUICK/gi, '').trim() || ('#' + fallbackId);
        noteText = noteText.replace(/^\[QUICK\]\s*/i, '').trim();

        return {
            voucher: voucherText,
            note: noteText,
            isQuick: isQuick
        };
    }

    function renderCoaSummaryHtml(summary) {
        if (!summary || typeof summary !== 'object') return '';
        const debits = Array.isArray(summary.debits) ? summary.debits : [];
        const credits = Array.isArray(summary.credits) ? summary.credits : [];

        if (!debits.length && !credits.length) {
            return '';
        }

        function buildLines(list, emptyText) {
            if (!list.length) {
                return '<div class="mp-coa-line"><span class="mp-coa-acc mp-coa-empty">' + escapeHtml(emptyText) + '</span></div>';
            }
            return list.map(function (row) {
                const numPart = row.number ? ('<strong>' + escapeHtml(row.number) + '</strong> · ') : '';
                const namePart = escapeHtml(row.name || 'COA');
                const amtText = escapeHtml(row.formatted_amount || formatRp(row.amount || 0));

                return '<div class="mp-coa-line">'
                    + '<span class="mp-coa-acc">' + numPart + namePart + '</span>'
                    + '<span class="mp-coa-amt">' + amtText + '</span>'
                    + '</div>';
            }).join('');
        }

        return '<div class="mp-coa-summary">'
            + '  <div class="mp-coa-box">'
            + '    <div class="mp-coa-box-title is-debit"><span>Debit</span><span>' + debits.length + ' COA</span></div>'
            +      buildLines(debits, 'Tidak ada debit')
            + '  </div>'
            + '  <div class="mp-coa-box">'
            + '    <div class="mp-coa-box-title is-credit"><span>Kredit</span><span>' + credits.length + ' COA</span></div>'
            +      buildLines(credits, 'Tidak ada kredit')
            + '  </div>'
            + '</div>';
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
        if (!isAppend) $('#mutationCardsContainer').empty();

        if (!Array.isArray(rows) || rows.length === 0) {
            if (!isAppend) {
                $('#mutationCardsContainer').html(
                    '<div class="mp-card mp-empty-state">Belum ada data Account Mutation.</div>'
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
                const parsed = parseVoucherCell(item.voucher_number, id);
                const voucherTitle = escapeHtml(parsed.voucher);
                const quickBadge = parsed.isQuick
                    ? '<span class="mp-voucher-quick-badge"><i class="fa fa-bolt"></i> QUICK</span>'
                    : '';
                const noteHtml = parsed.note
                    ? '<p class="mp-voucher-note">' + escapeHtml(parsed.note) + '</p>'
                    : '';
                const totalText = escapeHtml(stripHtml(item.total) || 'Rp0');
                const coaHtml = renderCoaSummaryHtml(item.coa_summary);

                html += '<div class="mp-card">'
                    + '<div class="mp-card-top">'
                    + '  <div class="mp-voucher-wrap">'
                    + '    <div class="mp-voucher-row">'
                    + '      <p class="mp-voucher">' + voucherTitle + '</p>'
                    +        quickBadge
                    + '    </div>'
                    +      noteHtml
                    + '  </div>'
                    + '  ' + badge
                    + '</div>'
                    + '<div class="mp-meta-grid">'
                    + '  <div class="mp-meta-left"><p class="mp-meta-lbl">Tanggal</p><p class="mp-meta-val">' + dateText + '</p></div>'
                    + '  <div><p class="mp-meta-lbl">Total</p><p class="mp-meta-val">' + totalText + '</p></div>'
                    + '</div>'
                    + coaHtml
                    + '<div class="mp-actions">'
                    + '  <button type="button" class="mp-act-btn mp-act-history btn-open-history" data-id="' + id + '" data-label="' + voucherTitle + '"><i class="fa fa-history"></i><span>History</span></button>'
                    + '  <a href="' + EDIT_BASE_URL + '/' + id + '/edit" class="mp-act-btn mp-act-edit"><i class="fa fa-pencil"></i><span>Edit</span></a>'
                    + '  <form action="' + EDIT_BASE_URL + '/' + id + '" method="POST" class="mp-inline-form form-delete-mutation" data-mutation-label="' + voucherTitle + '">'
                    + '    <input type="hidden" name="_token" value="' + CSRF_TOKEN + '">'
                    + '    <input type="hidden" name="_method" value="DELETE">'
                    + '    <button type="submit" class="mp-act-btn mp-act-delete" title="Hapus"><i class="fa fa-trash"></i></button>'
                    + '  </form>'
                    + '</div></div>';
            } catch (err) {
                console.error('Gagal render item mutasi:', item, err);
            }
        });

        if (html === '' && !isAppend) {
            $('#mutationCardsContainer').html(
                '<div class="mp-card mp-empty-state">Belum ada data Account Mutation.</div>'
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
                if (hasMore) currentPage += 1;
            },
            error: function (xhr, status, err) {
                console.error('AJAX account-mutation.data gagal:', xhr.status, status, err, xhr.responseText);
                if (!isAppend) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : ('Gagal memuat data mutasi (HTTP ' + (xhr.status || 'error') + ').');
                    $('#mutationCardsContainer').html(
                        '<div class="mp-card mp-error-state">' + escapeHtml(msg) + '</div>'
                    );
                }
            },
            complete: function () { isLoading = false; }
        });
    }

    function openSheet($sheet) {
        $('#mpBackdrop').addClass('is-open');
        setTimeout(function () { $sheet.addClass('is-open'); }, 10);
    }

    function closeAllSheets() {
        $('.mp-sheet').removeClass('is-open');
        setTimeout(function () { $('#mpBackdrop').removeClass('is-open'); }, 220);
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
        searchTimer = setTimeout(function () { fetchMutations(false); }, 350);
    });

    $('#btnLoadMore').on('click', function () { fetchMutations(true); });

    $(document).on('click', '.btn-open-history', function () {
        const id = $(this).data('id');
        const label = $(this).data('label');
        $('#historySheetSub').text('Mutasi ' + label);
        $('#historySheetBody').html('<p class="mp-sheet-loading"><i class="fa fa-spinner fa-spin"></i> Memuat riwayat...</p>');
        openSheet($('#historySheet'));

        $.get(LOGS_BASE_URL + '/' + id + '/logs', function (logs) {
            if (!Array.isArray(logs) || !logs.length) {
                $('#historySheetBody').html('<p class="mp-sheet-loading">Belum ada log perubahan tercatat.</p>');
                return;
            }
            const html = logs.map(function (log) {
                return '<div class="mp-history-item">'
                    + '<div class="mp-history-head">'
                    + '<strong>' + escapeHtml(log.action || 'update') + ' · ' + escapeHtml(log.user_name || 'Sistem') + '</strong>'
                    + '<span class="mp-history-time">' + escapeHtml(log.time || '-') + '</span>'
                    + '</div></div>';
            }).join('');
            $('#historySheetBody').html(html);
        }).fail(function () {
            $('#historySheetBody').html('<p class="mp-sheet-error">Gagal memuat riwayat.</p>');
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
                confirmButtonColor: getThemeVar('--mp-danger-ink', '#9f2d2d'),
                cancelButtonColor: getThemeVar('--mp-border', '#d8cfc6')
            });
            if (res.isConfirmed) form.submit();
            return;
        }

        if (window.confirm('Hapus mutasi ' + label + '?')) form.submit();
    }, true);

    if (FLASH_STATUS || FLASH_SUCCESS) {
        Swal.fire({
            title: 'Berhasil',
            text: FLASH_STATUS || FLASH_SUCCESS,
            icon: 'success',
            confirmButtonColor: getThemeVar('--mp-primary-strong', '#c88d63')
        });
    } else if (FLASH_ERROR) {
        Swal.fire({
            title: 'Gagal',
            text: FLASH_ERROR,
            icon: 'error',
            confirmButtonColor: getThemeVar('--mp-danger-ink', '#9f2d2d')
        });
    }

    updateDateText();
    fetchMutations(false);
})(jQuery);
</script>
@endsection