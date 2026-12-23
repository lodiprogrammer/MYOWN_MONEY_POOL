@extends('layouts.director')

@section('page_class', 'mp-page--form')

@section('head_extra')
<style>
    .mp-voucher-chip {
        margin-left: 6px;
        background: var(--mp-primary-soft-bg);
        color: var(--mp-primary-ink);
        border: 1px solid var(--mp-border);
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 999px;
        vertical-align: middle;
    }

    .mp-muted-note {
        color: var(--mp-text-muted);
    }

    .mp-balance-pill {
        font-size: 12px;
        font-weight: 800;
        padding: 5px 11px;
        border-radius: 999px;
        border: 1px solid var(--mp-border);
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .mp-balance-pill.is-neutral {
        background: var(--mp-surface-soft);
        color: var(--mp-text-muted);
    }

    .mp-balance-pill.is-balanced {
        background: var(--mp-accent-lime-bg);
        color: var(--mp-accent-lime-ink);
        border-color: var(--mp-lime);
    }

    .mp-balance-pill.is-unbalanced {
        background: var(--mp-accent-pink-bg, var(--mp-surface-soft));
        color: var(--mp-danger-ink);
        border-color: var(--mp-danger-ink);
    }

    .mp-sheet-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }

    .mp-sheet-title {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: var(--mp-text);
    }

    .mp-btn-close-picker {
        background: var(--mp-surface-soft);
        border: 1px solid var(--mp-border);
        color: var(--mp-text-soft);
    }

    .mp-coa-empty {
        text-align: center;
        color: var(--mp-text-muted);
        font-size: 13px;
        padding: 20px;
    }

    .mp-num-input {
        text-align: right;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }
</style>
@endsection

@section('content')
    @php
        $groupBadge = (isset($activeGroup) && !empty($activeGroup->group_name)) ? (string) $activeGroup->group_name : 'house1';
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

        $normalizeMoney = function ($v) {
            if (is_int($v) || is_float($v)) {
                return (int) round($v);
            }
            $s = trim((string) $v);
            if ($s === '') {
                return 0;
            }
            if (preg_match('/^-?\d+\.00$/', $s)) {
                return (int) substr($s, 0, -3);
            }
            $digits = preg_replace('/\D+/', '', $s);
            return $digits !== '' ? (int) $digits : 0;
        };

        $oldDetails = old('details');
        if (is_array($oldDetails)) {
            $initialRows = array_map(function ($d) use ($normalizeMoney) {
                return [
                    'coa_id' => $d['coa_id'] ?? '',
                    'account_number' => $d['account_number'] ?? '',
                    'description' => $d['description'] ?? '',
                    'debit' => $normalizeMoney($d['debit'] ?? 0),
                    'credit' => $normalizeMoney($d['credit'] ?? 0),
                ];
            }, $oldDetails);
        } elseif ($editing && isset($mutation) && $mutation->relationLoaded('details')) {
            $initialRows = $mutation->details->map(function ($d) use ($normalizeMoney) {
                return [
                    'coa_id' => $d->coa_id,
                    'account_number' => $d->account_number,
                    'description' => $d->description,
                    'debit' => $normalizeMoney($d->debit),
                    'credit' => $normalizeMoney($d->credit),
                ];
            })->values()->all();
        } else {
            $initialRows = [];
        }
    @endphp

    @include('partials.page-hero', [
        'heroTitle'  => $title ?? 'Form Mutasi',
        'backUrl'    => route('account-mutation.index'),
        'groupBadge' => $groupBadge,
    ])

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
                            <span class="mp-voucher-chip">{{ $voucherBadge }}</span>
                        @endif
                    </h2>
                    <span id="balance-indicator" class="mp-balance-pill is-neutral">Selisih: Rp0</span>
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
                        <small class="mp-muted-note">Minimal 2 baris seimbang (Debit &amp; Credit)</small>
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
                            <input type="text" id="totaldebit" class="mp-input mp-num-input" value="0" readonly>
                        </div>
                        <div style="margin-bottom:0; min-width:0;">
                            <label class="mp-label">Total Credit</label>
                            <input type="text" id="totalcredit" class="mp-input mp-num-input" value="0" readonly>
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
        <div class="mp-sheet-head">
            <h6 class="mp-sheet-title">Pilih Akun COA</h6>
            <button type="button" id="btnCloseCoaPicker" class="mp-btn-remove mp-btn-close-picker">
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
    'use strict';

    const shared = window.mpShared || {};
    const escapeHtml = shared.escapeHtml || function (v) {
        if (v === null || v === undefined) return '';
        return String(v).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    };
    const warn = shared.warn || function (msg, title) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ title: title || 'Perhatian', text: msg, icon: 'warning' });
        } else {
            window.alert((title ? title + ': ' : '') + msg);
        }
    };

    const COA_ITEMS = @json($coaList);
    const INITIAL_ROWS = @json($initialRows);
    const $container = $('#mutation-detail-cards');

    let $activeCardForCoa = null;

    function toInt(val) {
        if (typeof val === 'number' && Number.isFinite(val)) {
            return Math.round(val);
        }
        const str = String(val ?? '').trim();
        if (!str) return 0;
        if (/^-?\d+\.00$/.test(str)) {
            return parseInt(str.slice(0, -3), 10) || 0;
        }
        const digits = str.replace(/\D+/g, '');
        return digits ? (parseInt(digits, 10) || 0) : 0;
    }

    function formatDot(val) {
        return toInt(val).toLocaleString('id-ID');
    }

    function formatRp(n) {
        return 'Rp' + toInt(n).toLocaleString('id-ID');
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
            $('#coaPickerList').html('<div class="mp-coa-empty">Tidak ada akun COA cocok.</div>');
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
                        <input type="text" name="details[${idx}][debit]" class="mp-input mp-num-input row-debit"
                            inputmode="numeric" pattern="[0-9.]*"
                            value="${escapeHtml(formatDot(data.debit ?? 0))}">
                    </div>
                    <div class="mp-group" style="margin-bottom:0;">
                        <label class="mp-label">Credit (Rp)</label>
                        <input type="text" name="details[${idx}][credit]" class="mp-input mp-num-input row-credit"
                            inputmode="numeric" pattern="[0-9.]*"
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
        const $ind = $('#balance-indicator').removeClass('is-neutral is-balanced is-unbalanced');
        const $stickyBal = $('#form-sticky-balance');

        if (totalDebit === 0 && totalCredit === 0) {
            $ind.addClass('is-neutral').text('Selisih: Rp0');
            $stickyBal.text('Selisih: Rp0');
        } else if (diff === 0) {
            $ind.addClass('is-balanced').text('Balanced (' + formatRp(totalDebit) + ')');
            $stickyBal.text('Balanced (' + formatRp(totalDebit) + ')');
        } else {
            $ind.addClass('is-unbalanced').text('Selisih: ' + formatRp(diff));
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

        reindexCards();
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