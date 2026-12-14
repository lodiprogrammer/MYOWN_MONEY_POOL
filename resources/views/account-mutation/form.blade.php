@extends('layouts.director')

@section('style')
<style>
    .mp-page {
        padding-bottom: 150px;
    }

    .mp-detail-card {
        background: #fafaf9;
        border: 1px solid #e7e5e4;
        border-radius: 14px;
        padding: 14px;
        margin-bottom: 12px;
        min-width: 0;
    }

    .mp-detail-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }

    .mp-row-badge {
        font-size: 12px;
        font-weight: 800;
        color: #92400e;
        background: #fef3c7;
        padding: 4px 10px;
        border-radius: 999px;
    }

    .mp-btn-remove {
        border: 1px solid #fecaca;
        border-radius: 10px;
        padding: 6px 10px;
        background: #fef2f2;
        color: #dc2626;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .mp-balance-pill {
        font-size: 12px;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #64748b;
        white-space: nowrap;
    }

    /* Fixed bar di atas bottom nav supaya selalu ngikut saat di-scroll */
    .mp-fixed-add-bar {
        position: fixed;
        left: 14px;
        right: 14px;
        bottom: 72px;
        max-width: 732px;
        margin: 0 auto;
        z-index: 1045;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        background: rgba(255, 251, 235, 0.97);
        backdrop-filter: blur(8px);
        border: 1px solid #fcd34d;
        border-radius: 14px;
        padding: 9px 12px;
        box-shadow: 0 8px 20px rgba(180, 83, 9, 0.18);
    }

    .mp-sticky-meta {
        font-size: 12px;
        font-weight: 700;
        color: #78350f;
        line-height: 1.3;
        min-width: 0;
    }

    .mp-sticky-meta strong {
        display: block;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-top: 1px;
    }

    .mp-btn-sticky-add {
        border: 0;
        border-radius: 12px;
        padding: 9px 14px;
        font-size: 13px;
        font-weight: 800;
        background: linear-gradient(180deg, #fbbf24 0%, #d97706 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(217, 119, 6, 0.25);
        white-space: nowrap;
        flex-shrink: 0;
    }

    .mp-btn-sticky-add:active {
        transform: scale(0.95);
    }

    .mp-summary-box {
        background: #fafaf9;
        border: 1px solid #e7e5e4;
        border-radius: 14px;
        padding: 14px;
        margin-top: 12px;
    }

    .mp-link-full {
        display: block;
        text-align: center;
        margin-top: 12px;
        font-size: 13px;
        font-weight: 700;
        color: #b45309;
        text-decoration: none;
    }

    .mp-link-full:hover {
        text-decoration: underline;
    }

    .mp-coa-list {
        overflow-y: auto;
        margin-top: 10px;
        max-height: 55vh;
    }

    .mp-coa-item {
        width: 100%;
        text-align: left;
        background: #ffffff;
        border: 0;
        border-bottom: 1px solid #f1f5f9;
        padding: 12px 10px;
        font-size: 15px;
        color: #1e293b;
        cursor: pointer;
    }

    .mp-coa-item:hover,
    .mp-coa-item:active {
        background: #fef9c3;
    }
</style>
@endsection

@section('content')
    @php
        $editing = (isset($isEdit) && $isEdit) || (isset($mutation) && $mutation->exists);
        $mutationDate = ($editing && isset($mutation) && $mutation->date) ? $mutation->date->format('Y-m-d') : date('Y-m-d');
        $oldDate = old('date', $mutationDate);
        $currentStatus = (isset($mutation) && isset($mutation->status)) ? (string) $mutation->status : 'posted';
        $oldStatus = old('status', $currentStatus);
        $currentNote = ($editing && isset($mutation) && isset($mutation->note)) ? trim((string) $mutation->note) : '';
        $oldNote = old('note', $currentNote);
        $voucherBadge = ($editing && isset($mutation) && !empty($mutation->voucher_number)) ? (string) $mutation->voucher_number : '';

        $coaList = (isset($coas) ? collect($coas) : collect())->map(function ($c) {
            return [
                'id' => $c->id,
                'number' => $c->number,
                'name' => $c->name,
            ];
        })->values()->all();

        $oldDetails = old('details');
        if (is_array($oldDetails)) {
            $initialRows = $oldDetails;
        } elseif ($editing && isset($mutation) && $mutation->relationLoaded('details')) {
            $initialRows = $mutation->details->map(function ($d) {
                return [
                    'coa_id' => $d->coa_id,
                    'account_number' => $d->account_number,
                    'description' => $d->description,
                    'debit' => $d->debit,
                    'credit' => $d->credit,
                ];
            })->values()->all();
        } else {
            $initialRows = [];
        }
    @endphp

    <header class="mp-hero">
        <div class="mp-hero-inner mp-hero-inner--narrow">
            <a href="{{ route('account-mutation.index') }}" class="mp-back-link">
                <i class="fa fa-arrow-left"></i>
                <span>{{ $editing ? 'Edit Mutasi' : 'Jurnal Lengkap' }}</span>
            </a>
            <a href="{{ route('account-mutation.quick') }}" class="mp-quick-pill">
                <i class="fa fa-bolt"></i>
                <span>Quick Entry</span>
            </a>
        </div>
    </header>

    <main class="mp-main mp-main--narrow">
        @if ($errors->any())
            <div class="mp-alert-error">
                <i class="fa fa-exclamation-triangle"></i> {{ $errors->first() }}
            </div>
        @endif

        <form id="form-account-mutation" method="POST" novalidate
            action="{{ $editing ? route('account-mutation.update', $mutation->id) : route('account-mutation.store') }}">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <section class="mp-card">
                <div class="mp-card-head">
                    <h2 class="mp-card-title">
                        Informasi Mutasi
                        @if ($voucherBadge !== '')
                            <span style="margin-left:6px; background:#fef3c7; color:#92400e; font-size:11px; padding:3px 8px; border-radius:999px;">{{ $voucherBadge }}</span>
                        @endif
                    </h2>
                    <span id="balance-indicator" class="mp-balance-pill">Selisih: Rp0</span>
                </div>

                <div class="mp-grid-2 mp-grid-2--stack-xs">
                    <div class="mp-group">
                        <label for="date" class="mp-label">Tanggal *</label>
                        <input type="date" name="date" id="date" class="mp-input" value="{{ $oldDate }}">
                    </div>

                    <div class="mp-group">
                        <label for="status" class="mp-label">Status</label>
                        <select name="status" id="status" class="mp-input">
                            <option value="posted" {{ $oldStatus === 'posted' ? 'selected' : '' }}>Posted</option>
                            <option value="draft" {{ $oldStatus === 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>
                </div>

                <div class="mp-group" style="margin-bottom:0;">
                    <label for="note" class="mp-label">Catatan (Opsional)</label>
                    <textarea name="note" id="note" rows="2" class="mp-input"
                        placeholder="Contoh: Gaji bulanan / alokasi pool / belanja">{{ $oldNote }}</textarea>
                </div>
            </section>

            <section class="mp-card">
                <div class="mp-card-head">
                    <div>
                        <h2 class="mp-card-title">Rincian Jurnal</h2>
                        <small style="color:#64748b;">Minimal 2 baris seimbang (Debit &amp; Credit)</small>
                    </div>
                    <button type="button" class="mp-btn mp-btn-soft-amber" id="btn-add-row-top">
                        <i class="fa fa-plus"></i><span>Tambah</span>
                    </button>
                </div>

                <div id="mutation-detail-cards"></div>

                <div class="mp-summary-box">
                    <div class="mp-grid-2 mp-grid-2--stack-xs" style="margin-bottom:0;">
                        <div style="margin-bottom:0; min-width:0;">
                            <label class="mp-label">Total Debit</label>
                            <input type="text" id="totaldebit" class="mp-input" style="text-align:right; font-weight:700;" value="0" readonly>
                        </div>
                        <div style="margin-bottom:0; min-width:0;">
                            <label class="mp-label">Total Credit</label>
                            <input type="text" id="totalcredit" class="mp-input" style="text-align:right; font-weight:700;" value="0" readonly>
                        </div>
                    </div>
                </div>
            </section>

            <div class="mp-fixed-add-bar">
                <div class="mp-sticky-meta">
                    <span>Baris: <span id="form-row-count">2</span></span>
                    <strong id="form-sticky-balance">Selisih: Rp0</strong>
                </div>
                <button type="button" class="mp-btn-sticky-add" id="btn-add-row-sticky">
                    <i class="fa fa-plus-circle"></i>
                    <span>Tambah Baris</span>
                </button>
            </div>

            <section class="mp-card">
                <button type="submit" class="mp-btn-submit">
                    <i class="fa fa-save"></i> {{ $editing ? 'Simpan Perubahan' : 'Simpan Mutasi' }}
                </button>
                <a href="{{ route('account-mutation.quick') }}" class="mp-link-full">
                    Pindah ke Mode Quick Entry
                </a>
            </section>
        </form>
    </main>

    <div id="coaPickerBackdrop" class="mp-backdrop"></div>
    <div id="coaPickerSheet" class="mp-sheet" role="dialog" aria-modal="true">
        <div class="mp-sheet-handle"></div>
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
            <h6 style="margin:0; font-size:16px; font-weight:700; color:#1e293b;">Pilih Akun COA</h6>
            <button type="button" id="btnCloseCoaPicker" class="mp-btn-remove" style="background:#f5f5f4; border-color:#e7e5e4; color:#334155;">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <input type="text" id="coaPickerSearch" class="mp-input" placeholder="Ketik kode atau nama akun COA..." autocomplete="off">
        <div id="coaPickerList" class="mp-coa-list"></div>
    </div>
@endsection

@section('script')
<script>
(function ($) {
    const { escapeHtml, digitsOnly, formatRp, warn } = window.mpShared;
    const COA_ITEMS = {!! json_encode($coaList) !!};
    const INITIAL_ROWS = {!! json_encode($initialRows) !!};
    const $container = $('#mutation-detail-cards');

    let $activeCardForCoa = null;

    function toInt(val) {
        const d = digitsOnly(val);
        return d ? (parseInt(d, 10) || 0) : 0;
    }

    function formatDot(val) {
        return toInt(val).toLocaleString('id-ID');
    }

    function findCoaById(id) {
        return COA_ITEMS.find(function (c) { return String(c.id) === String(id); }) || null;
    }

    function buildCoaOptions(selectedId) {
        let opts = '<option value="">-- Pilih COA --</option>';
        COA_ITEMS.forEach(function (c) {
            const sel = String(c.id) === String(selectedId) ? ' selected' : '';
            opts += `<option value="${c.id}" data-number="${escapeHtml(c.number)}"${sel}>${escapeHtml(c.number)} — ${escapeHtml(c.name)}</option>`;
        });
        return opts;
    }

    function renderCoaPickerList(query) {
        const q = String(query || '').trim().toLowerCase();
        const matches = COA_ITEMS.filter(function (c) {
            if (!q) return true;
            return String(c.number || '').toLowerCase().includes(q) ||
                   String(c.name || '').toLowerCase().includes(q);
        });

        if (!matches.length) {
            $('#coaPickerList').html('<div style="text-align:center; color:#64748b; font-size:13px; padding:20px;">Tidak ada akun COA cocok.</div>');
            return;
        }

        const html = matches.map(function (c) {
            return `<button type="button" class="mp-coa-item" data-id="${escapeHtml(c.id)}">
                <strong>${escapeHtml(c.number)}</strong> — ${escapeHtml(c.name)}
            </button>`;
        }).join('');

        $('#coaPickerList').html(html);
    }

    function openCoaPicker($card) {
        $activeCardForCoa = $card;
        $('#coaPickerSearch').val('');
        renderCoaPickerList('');
        $('#coaPickerBackdrop').addClass('is-open');
        setTimeout(function () {
            $('#coaPickerSheet').addClass('is-open');
            $('#coaPickerSearch').focus();
        }, 10);
    }

    function closeCoaPicker() {
        $('#coaPickerSheet').removeClass('is-open');
        setTimeout(function () {
            $('#coaPickerBackdrop').removeClass('is-open');
            $activeCardForCoa = null;
        }, 220);
    }

    $(document).on('click', '.row-coa-picker-btn', function () {
        openCoaPicker($(this).closest('.mp-detail-card'));
    });

    $('#coaPickerSearch').on('input', function () {
        renderCoaPickerList($(this).val());
    });

    $(document).on('click', '.mp-coa-item', function () {
        if (!$activeCardForCoa) return;
        const coa = findCoaById($(this).data('id'));
        if (!coa) return;

        $activeCardForCoa.find('.row-coa').val(String(coa.id)).trigger('change');
        $activeCardForCoa.find('.row-number').val(coa.number || '');
        $activeCardForCoa.find('.row-coa-display').val(`${coa.number} — ${coa.name}`).removeClass('is-invalid-field');
        closeCoaPicker();
    });

    $('#btnCloseCoaPicker, #coaPickerBackdrop').on('click', closeCoaPicker);

    function addDetailCard(data = {}) {
        const idx = $container.find('.mp-detail-card').length;
        const coa = findCoaById(data.coa_id || '');
        const displayLabel = coa ? `${coa.number} — ${coa.name}` : '';
        const codeVal = data.account_number || (coa ? coa.number : '');

        const cardHtml = `
            <div class="mp-detail-card">
                <div class="mp-detail-head">
                    <span class="mp-row-badge">Baris #<span class="row-index">${idx + 1}</span></span>
                    <button type="button" class="mp-btn-remove btn-remove-row" title="Hapus baris">
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </div>
                <div class="mp-grid-2 mp-grid-2--stack-xs">
                    <div class="mp-group">
                        <label class="mp-label">Kode COA</label>
                        <input type="text" class="mp-input row-number" value="${escapeHtml(codeVal)}" placeholder="Otomatis" readonly>
                    </div>
                    <div class="mp-group">
                        <label class="mp-label">Akun COA *</label>
                        <input type="text" class="mp-input row-coa-display row-coa-picker-btn"
                            placeholder="Tap pilih COA..." value="${escapeHtml(displayLabel)}" readonly>
                        <select name="details[${idx}][coa_id]" style="display:none;" class="row-coa">${buildCoaOptions(data.coa_id || '')}</select>
                    </div>
                </div>
                <div class="mp-group">
                    <label class="mp-label">Keterangan</label>
                    <input type="text" name="details[${idx}][description]" class="mp-input row-desc"
                        placeholder="Keterangan baris" value="${escapeHtml(data.description || '')}">
                </div>
                <div class="mp-grid-2 mp-grid-2--stack-xs" style="margin-bottom:0;">
                    <div class="mp-group" style="margin-bottom:0;">
                        <label class="mp-label">Debit (Rp)</label>
                        <input type="text" name="details[${idx}][debit]" class="mp-input row-debit"
                            style="text-align:right; font-weight:700;" inputmode="numeric" pattern="[0-9.]*"
                            value="${escapeHtml(formatDot(data.debit ?? 0))}">
                    </div>
                    <div class="mp-group" style="margin-bottom:0;">
                        <label class="mp-label">Credit (Rp)</label>
                        <input type="text" name="details[${idx}][credit]" class="mp-input row-credit"
                            style="text-align:right; font-weight:700;" inputmode="numeric" pattern="[0-9.]*"
                            value="${escapeHtml(formatDot(data.credit ?? 0))}">
                    </div>
                </div>
            </div>
        `;

        $container.append(cardHtml);
        recalcTotals();
        return $container.find('.mp-detail-card').last();
    }

    function reindexCards() {
        $container.find('.mp-detail-card').each(function (i) {
            $(this).find('.row-index').text(i + 1);
            $(this).find('.row-coa').attr('name', `details[${i}][coa_id]`);
            $(this).find('.row-desc').attr('name', `details[${i}][description]`);
            $(this).find('.row-debit').attr('name', `details[${i}][debit]`);
            $(this).find('.row-credit').attr('name', `details[${i}][credit]`);
        });
    }

    function recalcTotals() {
        let totalDebit = 0;
        let totalCredit = 0;
        const $cards = $container.find('.mp-detail-card');

        $cards.each(function () {
            totalDebit += toInt($(this).find('.row-debit').val());
            totalCredit += toInt($(this).find('.row-credit').val());
        });

        $('#totaldebit').val(formatDot(totalDebit));
        $('#totalcredit').val(formatDot(totalCredit));
        $('#form-row-count').text($cards.length);

        const diff = Math.abs(totalDebit - totalCredit);
        const $ind = $('#balance-indicator');
        const $stickyBal = $('#form-sticky-balance');

        if (totalDebit === 0 && totalCredit === 0) {
            $ind.attr('style', 'background:#f1f5f9; color:#64748b;').text('Selisih: Rp0');
            $stickyBal.text('Selisih: Rp0');
        } else if (diff === 0) {
            $ind.attr('style', 'background:#d1fae5; color:#065f46;').text('Balanced (' + formatRp(totalDebit) + ')');
            $stickyBal.text('Balanced (' + formatRp(totalDebit) + ')');
        } else {
            $ind.attr('style', 'background:#fee2e2; color:#dc2626;').text('Selisih: ' + formatRp(diff));
            $stickyBal.text('Selisih: ' + formatRp(diff));
        }
    }

    $('#btn-add-row-top, #btn-add-row-sticky').on('click', function () {
        const $newCard = addDetailCard({ debit: 0, credit: 0 });
        $newCard.find('.row-coa-display').focus();
    });

    $container.on('input', '.row-debit, .row-credit', function () {
        $(this).removeClass('is-invalid-field');
        $(this).val(formatDot($(this).val()));
        recalcTotals();
    });

    $container.on('click', '.btn-remove-row', function () {
        if ($container.find('.mp-detail-card').length <= 2) {
            warn('Minimal harus ada 2 baris jurnal (Debit & Credit).', 'Baris Minimal');
            return;
        }
        $(this).closest('.mp-detail-card').remove();
        reindexCards();
        recalcTotals();
    });

    $('#date').on('change input', function () { $(this).removeClass('is-invalid-field'); });

    $('#form-account-mutation').on('submit', function (e) {
        $('#date').removeClass('is-invalid-field');
        $container.find('.row-coa-display, .row-debit, .row-credit').removeClass('is-invalid-field');
        recalcTotals();

        const dateVal = String($('#date').val() || '').trim();
        if (!dateVal) {
            e.preventDefault();
            $('#date').addClass('is-invalid-field').focus();
            warn('Tanggal mutasi wajib diisi.', 'Tanggal Kosong');
            return;
        }

        const $cards = $container.find('.mp-detail-card');
        if ($cards.length < 2) {
            e.preventDefault();
            warn('Minimal harus ada 2 baris rincian jurnal.', 'Rincian Kurang');
            return;
        }

        let hasEmptyCoa = false;
        let hasZeroAmount = false;
        let hasBothDebitCredit = false;
        let firstInvalid = null;

        $cards.each(function () {
            const $c = $(this);
            const coaId = String($c.find('.row-coa').val() || '').trim();
            const $disp = $c.find('.row-coa-display');
            const $deb = $c.find('.row-debit');
            const $cred = $c.find('.row-credit');
            const dVal = toInt($deb.val());
            const cVal = toInt($cred.val());

            if (!coaId) {
                hasEmptyCoa = true;
                $disp.addClass('is-invalid-field');
                if (!firstInvalid) firstInvalid = $disp[0];
            }
            if (dVal <= 0 && cVal <= 0) {
                hasZeroAmount = true;
                $deb.addClass('is-invalid-field');
                $cred.addClass('is-invalid-field');
                if (!firstInvalid) firstInvalid = $deb[0];
            }
            if (dVal > 0 && cVal > 0) {
                hasBothDebitCredit = true;
                $deb.addClass('is-invalid-field');
                $cred.addClass('is-invalid-field');
                if (!firstInvalid) firstInvalid = $deb[0];
            }
        });

        if (hasEmptyCoa) {
            e.preventDefault();
            if (firstInvalid) firstInvalid.focus();
            warn('Akun COA wajib dipilih pada setiap baris jurnal.', 'Akun COA Belum Dipilih');
            return;
        }
        if (hasBothDebitCredit) {
            e.preventDefault();
            if (firstInvalid) firstInvalid.focus();
            warn('Pada satu baris, isi salah satu saja antara Debit atau Credit.', 'Input Ganda');
            return;
        }
        if (hasZeroAmount) {
            e.preventDefault();
            if (firstInvalid) firstInvalid.focus();
            warn('Nominal Debit atau Credit wajib lebih dari Rp0.', 'Nominal Kosong');
            return;
        }

        const status = $('#status').val();
        const totalDebit = toInt($('#totaldebit').val());
        const totalCredit = toInt($('#totalcredit').val());

        if (status === 'posted' && (totalDebit <= 0 || totalDebit !== totalCredit)) {
            e.preventDefault();
            warn('Untuk status Posted, Total Debit dan Credit harus lebih dari Rp0 dan seimbang.', 'Belum Balance');
            return;
        }

        $container.find('.row-debit, .row-credit').each(function () {
            $(this).val(String(toInt($(this).val())));
        });
    });

    if (Array.isArray(INITIAL_ROWS) && INITIAL_ROWS.length > 0) {
        INITIAL_ROWS.forEach(function (r) { addDetailCard(r); });
    } else {
        addDetailCard({ debit: 0, credit: 0 });
        addDetailCard({ debit: 0, credit: 0 });
    }
})(jQuery);
</script>
@endsection