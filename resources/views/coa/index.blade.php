@extends('layouts.director', ['activeNav' => ''])

@section('content')
    @php
        $initSearch = (string) ($filters['search'] ?? '');
        $initType = (string) ($filters['type'] ?? '');
        $groupBadge = (isset($activeGroup) && !empty($activeGroup->group_name))
            ? strtoupper((string) $activeGroup->group_name)
            : 'HOUSE1';
        $flashStatus = session('status');
        $flashSuccess = session('success');
        $flashError = session('error');
    @endphp

    <header class="mp-hero">
        <div class="mp-hero-inner">
            <a href="{{ route('dashboard') }}" class="mp-back-link">
                <i class="fa fa-arrow-left"></i>
                <span>Chart of Accounts</span>
            </a>
            <span class="mp-badge-group">{{ $groupBadge }}</span>
        </div>
    </header>

    <main class="mp-main">
        <div class="mp-search-wrap" style="margin-bottom:10px;">
            <i class="fa fa-search"></i>
            <input type="text"
                id="coaSearchInput"
                class="mp-search-input"
                placeholder="Cari nomor atau nama akun..."
                value="{{ $initSearch }}"
                autocomplete="off">
        </div>

        <div class="mp-filter-bar" style="justify-content:space-between;">
            <div style="display:flex; align-items:center; gap:7px; flex-wrap:wrap;">
                <button type="button" class="mp-chip-btn" id="btnResetCoaFilters" title="Reset Filter">
                    <i class="fa fa-rotate-left"></i>
                </button>
                <button type="button" class="mp-chip-btn" id="btnOpenCoaFilterSheet">
                    <i class="fa fa-sliders"></i>
                    <span>Filter</span>
                </button>
                <button type="button" class="mp-chip-btn" id="btnOpenCoaTypeChip">
                    <i class="fa fa-tag"></i>
                    <span id="coaTypeChipText">{{ $initType !== '' ? ucfirst($initType) : 'Semua Tipe' }}</span>
                </button>
            </div>

            <div style="display:flex; align-items:center; gap:7px; flex-wrap:wrap;">
                <a href="{{ route('coa.create') }}" class="mp-quick-pill">
                    <i class="fa fa-plus"></i>
                    <span>Tambah COA</span>
                </a>
            </div>
        </div>

        <input type="hidden" id="filterCoaType" value="{{ $initType }}">

        <div id="coaCardsContainer"></div>

        <div id="coaLoadMoreWrap" style="display:none; margin-top:12px;">
            <button type="button" id="btnLoadMoreCoa" class="mp-load-more-btn">
                <i class="fa fa-arrow-down"></i> Muat Lebih Banyak
            </button>
        </div>
    </main>

    <div id="coaBackdrop" class="mp-backdrop"></div>

    <div id="coaFilterSheet" class="mp-sheet" role="dialog" aria-modal="true" aria-labelledby="coaFilterTitle">
        <div class="mp-sheet-handle"></div>
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:14px;">
            <h6 style="margin:0; font-size:17px; font-weight:800; color:var(--mp-text);" id="coaFilterTitle">Filter COA</h6>
            <button type="button" class="mp-close-btn close-coa-sheet-btn" aria-label="Tutup">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="mp-group">
            <label for="sheetCoaType" class="mp-label">Tipe Akun</label>
            <select id="sheetCoaType" class="mp-select">
                <option value="">Semua Tipe</option>
                <option value="asset">Asset</option>
                <option value="liability">Liability</option>
                <option value="equity">Equity</option>
                <option value="income">Income</option>
                <option value="expense">Expense</option>
            </select>
        </div>

        <div style="margin-top:16px;">
            <button type="button" id="btnApplyCoaFilter" class="mp-btn-submit" style="margin-top:0;">
                Terapkan Filter
            </button>
        </div>
    </div>

    <div id="coaHistorySheet" class="mp-sheet" role="dialog" aria-modal="true" aria-labelledby="coaHistoryTitle">
        <div class="mp-sheet-handle"></div>
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
            <div>
                <h6 style="margin:0; font-size:17px; font-weight:800; color:var(--mp-text);" id="coaHistoryTitle">Riwayat Perubahan COA</h6>
                <small style="color:var(--mp-text-muted);" id="historyCoaSubtitle">-</small>
            </div>
            <button type="button" class="mp-close-btn close-coa-sheet-btn" aria-label="Tutup">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div id="coaHistoryBody" style="max-height:55vh; overflow-y:auto; margin-top:10px;">
            <p style="color:var(--mp-text-muted); font-size:13px; margin:0;">Memuat riwayat...</p>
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

    const DATA_URL = "{{ route('coa.data') }}";
    const LOGS_BASE_URL = "{{ url('coa') }}";
    const COA_BASE_URL = "{{ url('coa') }}";
    const CSRF_TOKEN = "{{ csrf_token() }}";
    const FLASH_STATUS = {!! json_encode($flashStatus) !!};
    const FLASH_SUCCESS = {!! json_encode($flashSuccess) !!};
    const FLASH_ERROR = {!! json_encode($flashError) !!};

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

    function parseNameCell(rawHtml) {
        const str = String(rawHtml || '');
        try {
            const temp = document.createElement('div');
            temp.innerHTML = str;
            const mainEl = temp.querySelector('.font-weight-semibold') || temp.firstElementChild;
            const subEl = mainEl ? mainEl.nextElementSibling : null;
            return {
                name: mainEl ? (mainEl.textContent || '').trim() : stripHtml(str),
                meta: subEl ? (subEl.textContent || '').trim() : ''
            };
        } catch (e) {
            return { name: stripHtml(str), meta: '' };
        }
    }

    function parseActorCell(rawHtml) {
        const str = String(rawHtml || '');
        try {
            const temp = document.createElement('div');
            temp.innerHTML = str;
            const nameEl = temp.querySelector('.font-weight-semibold') || temp.firstElementChild;
            const timeEl = nameEl ? nameEl.nextElementSibling : null;
            return {
                user: nameEl ? (nameEl.textContent || '').trim() : '-',
                time: timeEl ? (timeEl.textContent || '').trim() : '-'
            };
        } catch (e) {
            return { user: stripHtml(str) || '-', time: '-' };
        }
    }

    function updateTypeChipLabel() {
        const val = String($('#filterCoaType').val() || '').trim();
        if (!val) {
            $('#coaTypeChipText').text('Semua Tipe');
            $('#btnOpenCoaTypeChip').removeClass('is-active');
        } else {
            $('#coaTypeChipText').text(val.charAt(0).toUpperCase() + val.slice(1));
            $('#btnOpenCoaTypeChip').addClass('is-active');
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
        $('#coaCardsContainer').html(html);
    }

    function renderCoaCards(rows, isAppend) {
        if (!isAppend) $('#coaCardsContainer').empty();

        if (!Array.isArray(rows) || rows.length === 0) {
            if (!isAppend) {
                $('#coaCardsContainer').html(
                    '<div class="mp-card" style="text-align:center; color:var(--mp-text-muted); padding:24px;">Belum ada data COA.</div>'
                );
            }
            return;
        }

        let html = '';
        rows.forEach(function (item) {
            try {
                if (!item || typeof item !== 'object') return;
                const id = item.id;
                const codeText = escapeHtml(stripHtml(item.number) || '-');
                const parsedName = parseNameCell(item.name);
                const nameText = escapeHtml(parsedName.name || '-');
                const metaText = escapeHtml(parsedName.meta);
                const typeText = escapeHtml(stripHtml(item.type) || '-');

                const statusRaw = String(item.is_active || '');
                const statusClean = stripHtml(statusRaw).toLowerCase();
                const isActive = statusRaw.toLowerCase().includes('aktif') || statusClean === 'aktif' || statusClean === '1';
                const statusBadge = isActive
                    ? '<span class="mp-status-posted">Aktif</span>'
                    : '<span class="mp-status-draft">Nonaktif</span>';

                const creator = parseActorCell(item.creator_info);
                const updater = parseActorCell(item.updater_info);
                const labelAttr = escapeHtml(stripHtml(item.number) + ' - ' + parsedName.name);

                html += '<div class="mp-card">'
                    + '<div class="mp-card-top">'
                    + '  <div class="mp-voucher-wrap">'
                    + '    <div class="mp-voucher-row">'
                    + '      <p class="mp-voucher">' + codeText + ' · ' + nameText + '</p>'
                    + '      <span class="mp-voucher-quick-badge">' + typeText + '</span>'
                    + '    </div>'
                    +      (metaText ? '<p class="mp-voucher-note">' + metaText + '</p>' : '')
                    + '  </div>'
                    + '  ' + statusBadge
                    + '</div>'
                    + '<div class="mp-meta-grid">'
                    + '  <div class="mp-meta-left">'
                    + '    <p class="mp-meta-lbl">Dibuat Oleh</p>'
                    + '    <p class="mp-meta-val">' + escapeHtml(creator.user) + '</p>'
                    + '    <p style="margin:2px 0 0; font-size:11px; color:var(--mp-text-muted);">' + escapeHtml(creator.time) + '</p>'
                    + '  </div>'
                    + '  <div>'
                    + '    <p class="mp-meta-lbl">Terakhir Update</p>'
                    + '    <p class="mp-meta-val">' + escapeHtml(updater.user) + '</p>'
                    + '    <p style="margin:2px 0 0; font-size:11px; color:var(--mp-text-muted);">' + escapeHtml(updater.time) + '</p>'
                    + '  </div>'
                    + '</div>'
                    + '<div class="mp-actions">'
                    + '  <button type="button" class="mp-act-btn mp-act-history btn-open-coa-history"'
                    + ' data-id="' + id + '"'
                    + ' data-number="' + codeText + '"'
                    + ' data-name="' + nameText + '">'
                    + '    <i class="fa fa-history"></i><span>History</span>'
                    + '  </button>'
                    + '  <a href="' + COA_BASE_URL + '/' + id + '/edit" class="mp-act-btn mp-act-edit">'
                    + '    <i class="fa fa-pencil"></i><span>Edit</span>'
                    + '  </a>'
                    + '  <form action="' + COA_BASE_URL + '/' + id + '" method="POST" style="margin:0;" class="form-delete-coa" data-coa-label="' + labelAttr + '">'
                    + '    <input type="hidden" name="_token" value="' + CSRF_TOKEN + '">'
                    + '    <input type="hidden" name="_method" value="DELETE">'
                    + '    <button type="submit" class="mp-act-btn mp-act-delete" title="Hapus"><i class="fa fa-trash"></i></button>'
                    + '  </form>'
                    + '</div></div>';
            } catch (err) {
                console.error('Gagal render item COA:', item, err);
            }
        });

        if (html === '' && !isAppend) {
            $('#coaCardsContainer').html(
                '<div class="mp-card" style="text-align:center; color:var(--mp-text-muted); padding:24px;">Belum ada data COA.</div>'
            );
            return;
        }

        $('#coaCardsContainer').append(html);
    }

    function fetchCoas(isAppend) {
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
                search_value: $('#coaSearchInput').val(),
                type: $('#filterCoaType').val()
            },
            success: function (res) {
                const rows = (res && Array.isArray(res.data)) ? res.data : [];
                const totalRecords = Number((res && (res.recordsFiltered ?? res.recordsTotal)) ?? rows.length);
                renderCoaCards(rows, isAppend);
                hasMore = (startIdx + rows.length) < totalRecords && rows.length > 0;
                $('#coaLoadMoreWrap').toggle(hasMore);
                if (hasMore) currentPage += 1;
            },
            error: function (xhr) {
                if (!isAppend) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : ('Gagal memuat data COA (HTTP ' + (xhr.status || 'error') + ').');
                    $('#coaCardsContainer').html(
                        '<div class="mp-card" style="text-align:center; color:var(--mp-danger-ink); padding:20px;">' + escapeHtml(msg) + '</div>'
                    );
                }
            },
            complete: function () { isLoading = false; }
        });
    }

    function openCoaSheet($sheet) {
        $('#coaBackdrop').addClass('is-open');
        setTimeout(function () { $sheet.addClass('is-open'); }, 10);
    }

    function closeAllCoaSheets() {
        $('.mp-sheet').removeClass('is-open');
        setTimeout(function () { $('#coaBackdrop').removeClass('is-open'); }, 220);
    }

    $('#btnOpenCoaFilterSheet, #btnOpenCoaTypeChip').on('click', function () {
        $('#sheetCoaType').val($('#filterCoaType').val());
        openCoaSheet($('#coaFilterSheet'));
    });

    $('#btnApplyCoaFilter').on('click', function () {
        const selectedType = String($('#sheetCoaType').val() || '');
        $('#filterCoaType').val(selectedType);
        updateTypeChipLabel();
        closeAllCoaSheets();
        fetchCoas(false);
    });

    $('#btnResetCoaFilters').on('click', function () {
        $('#coaSearchInput').val('');
        $('#filterCoaType').val('');
        updateTypeChipLabel();
        fetchCoas(false);
    });

    $('#coaSearchInput').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () { fetchCoas(false); }, 350);
    });

    $('#btnLoadMoreCoa').on('click', function () { fetchCoas(true); });

    function formatVal(val) {
        if (val === null || val === undefined || val === '') return '<span style="color:var(--mp-text-muted); font-style:italic;">kosong</span>';
        if (typeof val === 'boolean') return val ? 'Ya (Aktif)' : 'Tidak (Nonaktif)';
        return escapeHtml(val);
    }

    function renderLogs(logs) {
        return logs.map(function (log) {
            const isCreate = log.action === 'created';
            const isDelete = log.action === 'deleted';
            const badgeStyle = isCreate
                ? 'background:#d1fae5;color:#059669;'
                : (isDelete ? 'background:#fee2e2;color:#dc2626;' : 'background:#ffedd5;color:#d97706;');
            const actionLabel = isCreate ? 'DIBUAT' : (isDelete ? 'DIHAPUS' : 'DIUPDATE');

            let changesHtml = '';
            if (!isCreate && log.changes && typeof log.changes === 'object') {
                const rows = Object.entries(log.changes).map(function (entry) {
                    const field = entry[0], diff = entry[1];
                    return '<li style="margin-bottom:4px;"><strong>' + escapeHtml(field) + '</strong>: '
                        + '<span style="color:#dc2626;">' + formatVal(diff.old) + '</span>'
                        + ' <i class="fa fa-long-arrow-right" style="margin:0 4px; color:var(--mp-text-muted);"></i> '
                        + '<span style="color:#059669; font-weight:700;">' + formatVal(diff.new) + '</span></li>';
                }).join('');
                if (rows) {
                    changesHtml = '<ul style="list-style:none; padding:6px 0 0 10px; margin:6px 0 0; border-left:2px solid var(--mp-border); font-size:12px;">' + rows + '</ul>';
                }
            }

            return '<div style="padding:10px 12px; margin-bottom:8px; border-radius:12px; background:var(--mp-surface-soft); border:1px solid var(--mp-border);">'
                + '<div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:6px; font-size:12px;">'
                + '  <div>'
                + '    <span style="display:inline-block; padding:2px 8px; border-radius:999px; font-size:10px; font-weight:800; margin-right:6px; ' + badgeStyle + '">' + actionLabel + '</span>'
                + '    <strong style="color:var(--mp-text);">' + escapeHtml(log.user_name) + '</strong>'
                + (log.user_username ? ' <span style="color:var(--mp-text-muted);">(@' + escapeHtml(log.user_username) + ')</span>' : '')
                + '  </div>'
                + '  <span style="color:var(--mp-text-muted);"><i class="fa fa-clock-o"></i> ' + escapeHtml(log.time) + '</span>'
                + '</div>'
                + changesHtml
                + '</div>';
        }).join('');
    }

    $(document).on('click', '.btn-open-coa-history', function () {
        const coaId = $(this).data('id');
        const number = $(this).data('number') || '';
        const name = $(this).data('name') || '';

        $('#historyCoaSubtitle').text((number && name) ? (number + ' — ' + name) : ('COA #' + coaId));
        $('#coaHistoryBody').html('<p style="color:var(--mp-text-muted); font-size:13px; margin:0;"><i class="fa fa-spinner fa-spin"></i> Memuat riwayat...</p>');
        openCoaSheet($('#coaHistorySheet'));

        $.get(LOGS_BASE_URL + '/' + coaId + '/logs', function (logs) {
            if (!Array.isArray(logs) || !logs.length) {
                $('#coaHistoryBody').html('<p style="color:var(--mp-text-muted); font-size:13px; margin:0;">Belum ada log perubahan tercatat untuk akun ini.</p>');
                return;
            }
            $('#coaHistoryBody').html(renderLogs(logs));
        }).fail(function () {
            $('#coaHistoryBody').html('<p style="color:var(--mp-danger-ink); font-size:13px; margin:0;">Gagal memuat riwayat.</p>');
        });
    });

    $('.close-coa-sheet-btn, #coaBackdrop').on('click', closeAllCoaSheets);

    document.addEventListener('submit', async function (e) {
        const form = e.target.closest('.form-delete-coa');
        if (!form) return;

        e.preventDefault();
        const coaLabel = form.getAttribute('data-coa-label') || 'COA ini';

        if (typeof Swal !== 'undefined') {
            const result = await Swal.fire({
                title: 'Hapus COA?',
                text: 'Yakin ingin menghapus COA ' + coaLabel + '? Tindakan ini tidak bisa dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#94a3b8'
            });
            if (result && result.isConfirmed) {
                form.submit();
            }
            return;
        }

        if (window.confirm('Hapus COA ' + coaLabel + '?')) {
            form.submit();
        }
    }, true);

    if (FLASH_STATUS || FLASH_SUCCESS) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ title: 'Berhasil', text: FLASH_STATUS || FLASH_SUCCESS, icon: 'success', confirmButtonColor: '#E6A97A' });
        }
    } else if (FLASH_ERROR) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ title: 'Gagal', text: FLASH_ERROR, icon: 'error', confirmButtonColor: '#E6A97A' });
        }
    }

    updateTypeChipLabel();
    fetchCoas(false);
})(jQuery);
</script>
@endsection