@extends('layouts.app')

@section('style')
<style>
    .coa-ac-wrap {
        position: relative;
    }

    .coa-ac-menu {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1050;
        display: none;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        margin-top: 3px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .coa-ac-option {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        text-align: left;
        background: #ffffff;
        border: 0;
        border-bottom: 1px solid #f1f5f9;
        padding: 6px 10px;
        font-size: 0.8rem;
        color: #1e293b;
        cursor: pointer;
    }

    .coa-ac-option:last-child {
        border-bottom: 0;
    }

    .coa-ac-option:hover,
    .coa-ac-option.active {
        background: #fef9c3;
        color: #0f172a;
    }

    .coa-ac-empty {
        padding: 6px 10px;
        font-size: 0.78rem;
        color: #64748b;
        background: #ffffff;
    }

    .is-invalid-field {
        border-color: #dc2626 !important;
        background-color: #fef2f2 !important;
    }
</style>
@endsection

@section('content')
    @php
        $isEdit = isset($mutation) && $mutation->exists;
    @endphp

    @if ($errors->any())
        <div class="alert alert-danger border-0 small mb-3" style="border-radius: 14px;">
            <i class="fa fa-exclamation-triangle mr-1"></i>{{ $errors->first() }}
        </div>
    @endif

    <form id="form-account-mutation" method="POST" novalidate
        action="{{ $isEdit ? route('account-mutation.update', $mutation->id) : route('account-mutation.store') }}">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="soft-card mb-3">
            <div class="soft-card-header d-flex align-items-center justify-content-between">
                <h6 class="font-weight-bold mb-0">
                    {{ $isEdit ? 'Edit Account Mutation' : 'Tambah Account Mutation' }}
                </h6>
                @if ($isEdit && $mutation->voucher_number)
                    <span class="badge badge-pill px-3 py-1" style="background:#e0f2fe; color:#0284c7;">
                        {{ $mutation->voucher_number }}
                    </span>
                @endif
            </div>

            <div class="soft-card-body">
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label for="date" class="small font-weight-bold">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="date" id="date" class="form-control form-control-sm"
                            style="border-radius: 12px;"
                            value="{{ old('date', $isEdit ? optional($mutation->date)->format('Y-m-d') : date('Y-m-d')) }}">
                    </div>

                    <div class="col-md-4 form-group">
                        <label for="status" class="small font-weight-bold">Status Posting</label>
                        <select name="status" id="status" class="form-control form-control-sm" style="border-radius: 12px;">
                            <option value="posted" {{ old('status', $mutation->status ?? 'posted') === 'posted' ? 'selected' : '' }}>
                                Posted (Masuk Jurnal / GL)
                            </option>
                            <option value="draft" {{ old('status', $mutation->status ?? 'posted') === 'draft' ? 'selected' : '' }}>
                                Draft (Simpan Dulu)
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4 form-group">
                        <label class="small font-weight-bold d-block">Keseimbangan Jurnal</label>
                        <span id="balance-indicator" class="badge badge-pill px-3 py-2 mt-1"
                            style="background:#f1f5f9; color:#64748b;">
                            Selisih: Rp0
                        </span>
                    </div>
                </div>

                <div class="form-group mb-0">
                    <label for="note" class="small font-weight-bold">Catatan</label>
                    <textarea name="note" id="note" rows="2" class="form-control form-control-sm"
                        style="border-radius: 12px;"
                        placeholder="Contoh: Gaji bulanan / alokasi Dana Darurat & Buy Home / belanja">{{ old('note', $isEdit ? trim((string) $mutation->note) : '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="soft-card mb-3">
            <div class="soft-card-header d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="font-weight-bold mb-0">Rincian Jurnal (Debit &amp; Credit)</h6>
                    <small class="text-muted">Setiap posting akan menulis baris ke jurnal / General Ledger</small>
                </div>
                <button type="button" class="btn btn-sm btn-soft-yellow" id="btn-add-row">
                    <i class="fa fa-plus mr-1"></i>Tambah Baris (F3)
                </button>
            </div>

            <div class="soft-card-body">
                <div class="table-responsive">
                    <table class="table table-hover small mb-0" id="table-mutation-detail">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%" class="text-center">#</th>
                                <th width="15%">Kode COA</th>
                                <th width="24%">Akun COA <span class="text-danger">*</span></th>
                                <th>Keterangan</th>
                                <th width="15%" class="text-right">Debit (Rp)</th>
                                <th width="15%" class="text-right">Credit (Rp)</th>
                                <th width="5%" class="text-center"></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-right font-weight-bold align-middle">Total</th>
                                <th>
                                    <input type="text" id="totaldebit"
                                        class="form-control form-control-sm text-right font-weight-bold money-input"
                                        style="border-radius: 10px;" value="0" readonly>
                                </th>
                                <th>
                                    <input type="text" id="totalcredit"
                                        class="form-control form-control-sm text-right font-weight-bold money-input"
                                        style="border-radius: 10px;" value="0" readonly>
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="d-flex align-items-center mt-4 pt-3 border-top" style="border-color: #f1f5f9 !important;">
                    <button type="submit" class="btn btn-sm btn-soft-yellow mr-2">
                        <i class="fa fa-save mr-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Mutasi' }}
                    </button>
                    <a href="{{ route('account-mutation.index') }}" class="btn btn-sm btn-light border"
                        style="border-radius: 12px;">Batal</a>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('script')
@php
    $coaList = ($coas ?? collect())->map(function ($c) {
        return [
            'id' => $c->id,
            'number' => $c->number,
            'name' => $c->name,
        ];
    })->values()->all();

    $initialRows = old('details');
    if (!is_array($initialRows)) {
        $initialRows = ($isEdit && $mutation->relationLoaded('details'))
            ? $mutation->details->map(function ($d) {
                return [
                    'coa_id' => $d->coa_id,
                    'account_number' => $d->account_number,
                    'description' => $d->description,
                    'debit' => $d->debit,
                    'credit' => $d->credit,
                ];
            })->values()->all()
            : [];
    }
@endphp

<script>
(function ($) {
    const COA_ITEMS = @json($coaList);
    const INITIAL_ROWS = @json($initialRows);
    const MAX_AUTOCOMPLETE = 5;
    const tbody = $('#table-mutation-detail tbody');

    const $floatingMenu = $('<div id="floating-coa-menu" class="coa-ac-menu" style="position:fixed; z-index:9999; display:none;"></div>').appendTo('body');
    let activeTarget = null;

    function notifyValidation(message, title = 'Data Belum Lengkap') {
        if (typeof window.swAlert === 'function') {
            return window.swAlert({
                title: title,
                text: message,
                icon: 'warning',
                confirmButtonText: 'OK',
                confirmButtonColor: '#d97706'
            });
        }
        if (typeof Swal !== 'undefined') {
            return Swal.fire({
                title: title,
                text: message,
                icon: 'warning',
                confirmButtonText: 'OK',
                confirmButtonColor: '#d97706'
            });
        }
        window.alert(message);
        return Promise.resolve({ isConfirmed: true });
    }

    function clearInvalidMarks() {
        $('#date').removeClass('is-invalid-field');
        tbody.find('.row-coa-search, .row-debit, .row-credit').removeClass('is-invalid-field');
    }

    function toMoney(val) {
        return window.MoneyInput ? window.MoneyInput.toInt(val) : (parseInt(String(val || '0').replace(/\D/g, ''), 10) || 0);
    }

    function fmtMoney(val) {
        return window.MoneyInput ? window.MoneyInput.format(val) : String(toMoney(val));
    }

    function escapeAttr(str) {
        if (str === null || str === undefined) return '';
        return String(str).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function findCoaById(id) {
        return COA_ITEMS.find(function (c) {
            return String(c.id) === String(id);
        }) || null;
    }

    function buildCoaOptions(selectedId) {
        let opts = '<option value="">-- Pilih COA --</option>';
        COA_ITEMS.forEach(function (c) {
            const sel = String(c.id) === String(selectedId) ? ' selected' : '';
            opts += `<option value="${c.id}" data-number="${escapeAttr(c.number)}"${sel}>${escapeAttr(c.number)} — ${escapeAttr(c.name)}</option>`;
        });
        return opts;
    }

    function positionFloatingMenu($input) {
        if (!$input || !$input.length) return;
        const rect = $input[0].getBoundingClientRect();
        const menuWidth = Math.max(rect.width, 280);
        let left = rect.left;

        if (left + menuWidth > window.innerWidth - 12) {
            left = Math.max(12, window.innerWidth - menuWidth - 12);
        }

        $floatingMenu.css({
            position: 'fixed',
            top: (rect.bottom + 3) + 'px',
            left: left + 'px',
            width: menuWidth + 'px',
            zIndex: 9999
        });
    }

    function hideFloatingMenu() {
        $floatingMenu.hide().empty();
        activeTarget = null;
    }

    function renderFloatingMenu(target, query) {
        activeTarget = target;
        const q = String(query || '').trim().toLowerCase();
        const matches = COA_ITEMS.filter(function (c) {
            if (!q) return true;
            return String(c.number || '').toLowerCase().includes(q) ||
                   String(c.name || '').toLowerCase().includes(q);
        }).slice(0, MAX_AUTOCOMPLETE);

        $floatingMenu.empty();

        if (!matches.length) {
            $floatingMenu.append('<div class="coa-ac-empty">Tidak ada akun COA cocok</div>');
            positionFloatingMenu(target.$search);
            $floatingMenu.show();
            return;
        }

        matches.forEach(function (c, idx) {
            const activeCls = idx === 0 ? ' active' : '';
            const btn = $(`
                <button type="button" class="coa-ac-option${activeCls}" data-id="${escapeAttr(c.id)}">
                    <span><strong>${escapeAttr(c.number)}</strong> — ${escapeAttr(c.name)}</span>
                </button>
            `);
            $floatingMenu.append(btn);
        });

        positionFloatingMenu(target.$search);
        $floatingMenu.show();
    }

    $floatingMenu.on('mousedown', '.coa-ac-option', function (e) {
        e.preventDefault();
        if (!activeTarget) return;

        const coa = findCoaById($(this).data('id'));
        if (!coa) return;

        activeTarget.$select.val(String(coa.id)).trigger('change');
        activeTarget.$numInput.val(coa.number || '');
        activeTarget.$search.val(`${coa.number} — ${coa.name}`).removeClass('is-invalid-field');
        hideFloatingMenu();
    });

    function bindRowAutocomplete($row, initialCoaId) {
        const target = {
            $search: $row.find('.row-coa-search'),
            $select: $row.find('.row-coa'),
            $numInput: $row.find('.row-number')
        };

        const initialCoa = findCoaById(initialCoaId);
        if (initialCoa) {
            target.$search.val(`${initialCoa.number} — ${initialCoa.name}`);
            if (!target.$numInput.val()) {
                target.$numInput.val(initialCoa.number || '');
            }
        }

        target.$search.on('focus', function () {
            renderFloatingMenu(target, $(this).val());
        });

        target.$search.on('input', function () {
            const val = $(this).val();
            const currentCoa = findCoaById(target.$select.val());
            const expectedLabel = currentCoa ? `${currentCoa.number} — ${currentCoa.name}` : '';

            if (!currentCoa || val.trim() !== expectedLabel.trim()) {
                target.$select.val('').trigger('change');
                target.$numInput.val('');
            }
            renderFloatingMenu(target, val);
        });

        target.$search.on('keydown', function (e) {
            if (e.key === 'Enter' && $floatingMenu.is(':visible')) {
                const $first = $floatingMenu.find('.coa-ac-option').first();
                if ($first.length) {
                    e.preventDefault();
                    $first.trigger('mousedown');
                }
            } else if (e.key === 'Escape') {
                hideFloatingMenu();
            }
        });
    }

    function addRow(data = {}) {
        const idx = tbody.find('tr').length;
        const debitFormatted = fmtMoney(data.debit ?? 0);
        const creditFormatted = fmtMoney(data.credit ?? 0);

        const rowHtml = `
            <tr>
                <td class="text-center align-middle row-index">${idx + 1}</td>
                <td>
                    <input type="text" class="form-control form-control-sm row-number" style="border-radius:10px;"
                        value="${escapeAttr(data.account_number || '')}" readonly>
                </td>
                <td>
                    <div class="coa-ac-wrap">
                        <input type="text" class="form-control form-control-sm row-coa-search"
                            style="border-radius:10px;" placeholder="Ketik kode / nama COA (maks. 5)..." autocomplete="off">
                        <select name="details[${idx}][coa_id]" class="d-none row-coa">
                            ${buildCoaOptions(data.coa_id || '')}
                        </select>
                    </div>
                </td>
                <td>
                    <input type="text" name="details[${idx}][description]" class="form-control form-control-sm"
                        style="border-radius:10px;" placeholder="Keterangan baris" value="${escapeAttr(data.description || '')}">
                </td>
                <td>
                    <input type="text" name="details[${idx}][debit]"
                        class="form-control form-control-sm text-right row-debit money-input" style="border-radius:10px;" value="${escapeAttr(debitFormatted)}">
                </td>
                <td>
                    <input type="text" name="details[${idx}][credit]"
                        class="form-control form-control-sm text-right row-credit money-input" style="border-radius:10px;" value="${escapeAttr(creditFormatted)}">
                </td>
                <td class="text-center align-middle">
                    <button type="button" class="btn btn-sm btn-light border text-danger btn-remove-row" style="border-radius:10px;" title="Hapus baris">
                        <i class="fa fa-times"></i>
                    </button>
                </td>
            </tr>
        `;

        tbody.append(rowHtml);
        const $newRow = tbody.find('tr').last();
        if (window.MoneyInput) {
            window.MoneyInput.scan($newRow[0]);
        }
        bindRowAutocomplete($newRow, data.coa_id || '');
        const $sel = $newRow.find('.row-coa option:selected');
        if ($sel.length && !$newRow.find('.row-number').val()) {
            $newRow.find('.row-number').val($sel.data('number') || '');
        }
        recalcTotals();
    }

    function reindexRows() {
        tbody.find('tr').each(function (i) {
            $(this).find('.row-index').text(i + 1);
            $(this).find('.row-coa').attr('name', `details[${i}][coa_id]`);
            $(this).find('input[name$="[description]"]').attr('name', `details[${i}][description]`);
            $(this).find('.row-debit').attr('name', `details[${i}][debit]`);
            $(this).find('.row-credit').attr('name', `details[${i}][credit]`);
        });
    }

    function recalcTotals() {
        let totalDebit = 0;
        let totalCredit = 0;

        tbody.find('tr').each(function () {
            totalDebit += toMoney($(this).find('.row-debit').val());
            totalCredit += toMoney($(this).find('.row-credit').val());
        });

        $('#totaldebit').val(fmtMoney(totalDebit));
        $('#totalcredit').val(fmtMoney(totalCredit));

        const diff = Math.abs(totalDebit - totalCredit);
        const indicator = $('#balance-indicator');
        if (totalDebit === 0 && totalCredit === 0) {
            indicator.attr('style', 'background:#f1f5f9; color:#64748b;').text('Selisih: Rp0');
        } else if (diff === 0) {
            indicator.attr('style', 'background:#d1fae5; color:#059669;').text('Balanced (Debit = Kredit)');
        } else {
            indicator.attr('style', 'background:#fee2e2; color:#dc2626;').text('Tidak Balance — Selisih: Rp' + fmtMoney(diff));
        }
    }

    $('#btn-add-row').on('click', function () { addRow(); });
    $(document).on('keydown', function (e) {
        if (e.key === 'F3') {
            e.preventDefault();
            addRow();
        }
    });

    tbody.on('change', '.row-coa', function () {
        const num = $(this).find('option:selected').data('number') || '';
        $(this).closest('tr').find('.row-number').val(num);
    });

    tbody.on('input', '.row-debit, .row-credit', function () {
        $(this).removeClass('is-invalid-field');
        recalcTotals();
    });

    tbody.on('input', '.row-coa-search', function () {
        $(this).removeClass('is-invalid-field');
    });

    $('#date').on('change input', function () {
        $(this).removeClass('is-invalid-field');
    });

    tbody.on('click', '.btn-remove-row', function () {
        if (tbody.find('tr').length <= 2) {
            notifyValidation('Minimal harus ada 2 baris jurnal (Debit & Credit).', 'Baris Minimal');
            return;
        }
        hideFloatingMenu();
        $(this).closest('tr').remove();
        reindexRows();
        recalcTotals();
    });

    $(document).on('mousedown', function (e) {
        if (!$(e.target).closest('.coa-ac-wrap, #floating-coa-menu').length) {
            hideFloatingMenu();
        }
    });

    $(window).on('scroll resize', function () {
        if ($floatingMenu.is(':visible') && activeTarget) {
            positionFloatingMenu(activeTarget.$search);
        }
    });

    $('.table-responsive').on('scroll', function () {
        if ($floatingMenu.is(':visible') && activeTarget) {
            positionFloatingMenu(activeTarget.$search);
        }
    });

    $('#form-account-mutation').on('submit', function (e) {
        clearInvalidMarks();
        recalcTotals();

        const dateVal = String($('#date').val() || '').trim();
        if (!dateVal) {
            e.preventDefault();
            $('#date').addClass('is-invalid-field').focus();
            notifyValidation('Tanggal mutasi wajib diisi terlebih dahulu.', 'Tanggal Kosong');
            return;
        }

        const $rows = tbody.find('tr');
        if ($rows.length < 2) {
            e.preventDefault();
            notifyValidation('Minimal harus ada 2 baris rincian jurnal sebelum menyimpan.', 'Rincian Jurnal Kurang');
            return;
        }

        let hasEmptyCoa = false;
        let hasZeroAmountRow = false;
        let hasBothDebitCreditRow = false;
        let firstInvalidEl = null;

        $rows.each(function (idx) {
            const $tr = $(this);
            const coaId = String($tr.find('.row-coa').val() || '').trim();
            const $coaSearch = $tr.find('.row-coa-search');
            const $debitInput = $tr.find('.row-debit');
            const $creditInput = $tr.find('.row-credit');
            const debitVal = toMoney($debitInput.val());
            const creditVal = toMoney($creditInput.val());

            if (!coaId) {
                hasEmptyCoa = true;
                $coaSearch.addClass('is-invalid-field');
                if (!firstInvalidEl) firstInvalidEl = $coaSearch[0];
            }

            if (debitVal <= 0 && creditVal <= 0) {
                hasZeroAmountRow = true;
                $debitInput.addClass('is-invalid-field');
                $creditInput.addClass('is-invalid-field');
                if (!firstInvalidEl) firstInvalidEl = $debitInput[0];
            }

            if (debitVal > 0 && creditVal > 0) {
                hasBothDebitCreditRow = true;
                $debitInput.addClass('is-invalid-field');
                $creditInput.addClass('is-invalid-field');
                if (!firstInvalidEl) firstInvalidEl = $debitInput[0];
            }
        });

        if (hasEmptyCoa) {
            e.preventDefault();
            if (firstInvalidEl) firstInvalidEl.focus();
            notifyValidation('Akun Detail COA wajib dipilih dari daftar pada setiap baris jurnal.', 'Akun COA Belum Dipilih');
            return;
        }

        if (hasBothDebitCreditRow) {
            e.preventDefault();
            if (firstInvalidEl) firstInvalidEl.focus();
            notifyValidation('Pada satu baris jurnal, isi salah satu saja antara Debit atau Credit.', 'Input Debit & Credit Ganda');
            return;
        }

        if (hasZeroAmountRow) {
            e.preventDefault();
            if (firstInvalidEl) firstInvalidEl.focus();
            notifyValidation('Nominal Debit atau Credit pada setiap baris wajib diisi (lebih dari Rp0).', 'Nominal Masih Kosong');
            return;
        }

        const status = $('#status').val();
        const totalDebit = toMoney($('#totaldebit').val());
        const totalCredit = toMoney($('#totalcredit').val());

        if (status === 'posted' && (totalDebit <= 0 || totalDebit !== totalCredit)) {
            e.preventDefault();
            notifyValidation(
                'Untuk status Posted, Total Debit dan Total Credit harus lebih dari Rp0 serta seimbang (selisih Rp0).',
                'Jurnal Belum Balance'
            );
        }
    });

    if (Array.isArray(INITIAL_ROWS) && INITIAL_ROWS.length > 0) {
        INITIAL_ROWS.forEach(function (r) { addRow(r); });
    } else {
        addRow({ debit: 0, credit: 0 });
        addRow({ debit: 0, credit: 0 });
    }
})(jQuery);
</script>
@endsection