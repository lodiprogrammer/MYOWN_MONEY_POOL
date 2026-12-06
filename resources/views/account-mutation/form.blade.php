@extends('layouts.app')

@section('content')
    @php
        $isEdit = isset($mutation) && $mutation->exists;
    @endphp

    @if ($errors->any())
        <div class="alert alert-danger border-0 small mb-3" style="border-radius: 14px;">
            <i class="fa fa-exclamation-triangle mr-1"></i>{{ $errors->first() }}
        </div>
    @endif

    <form id="form-account-mutation" method="POST"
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
                            value="{{ old('date', $isEdit ? optional($mutation->date)->format('Y-m-d') : date('Y-m-d')) }}"
                            required>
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
                                <th width="24%">Akun COA</th>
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
    const tbody = $('#table-mutation-detail tbody');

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

    function buildCoaOptions(selectedId) {
        let opts = '<option value="">-- Pilih COA --</option>';
        COA_ITEMS.forEach(function (c) {
            const sel = String(c.id) === String(selectedId) ? ' selected' : '';
            opts += `<option value="${c.id}" data-number="${escapeAttr(c.number)}"${sel}>${escapeAttr(c.number)} — ${escapeAttr(c.name)}</option>`;
        });
        return opts;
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
                    <select name="details[${idx}][coa_id]" class="form-control form-control-sm row-coa" style="border-radius:10px;" required>
                        ${buildCoaOptions(data.coa_id || '')}
                    </select>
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

    tbody.on('input', '.row-debit, .row-credit', recalcTotals);

    tbody.on('click', '.btn-remove-row', function () {
        if (tbody.find('tr').length <= 2) {
            alert('Minimal harus ada 2 baris jurnal (Debit & Credit).');
            return;
        }
        $(this).closest('tr').remove();
        reindexRows();
        recalcTotals();
    });

    $('#form-account-mutation').on('submit', function (e) {
        recalcTotals();
        const status = $('#status').val();
        const totalDebit = toMoney($('#totaldebit').val());
        const totalCredit = toMoney($('#totalcredit').val());

        if (status === 'posted' && (totalDebit <= 0 || totalDebit !== totalCredit)) {
            e.preventDefault();
            alert('Untuk status Posted, Total Debit dan Total Credit harus lebih dari 0 dan seimbang.');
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