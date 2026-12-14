@extends('layouts.director', ['activeNav' => 'pin'])

@section('style')
<style>
    .mp-page {
        padding-bottom: 150px;
    }

    .mp-segment {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        background: #f5f5f4;
        padding: 4px;
        border-radius: 14px;
        margin-bottom: 16px;
    }

    .mp-seg-btn {
        border: 0;
        border-radius: 11px;
        padding: 10px 12px;
        font-size: 14px;
        font-weight: 700;
        background: transparent;
        color: #475569;
        cursor: pointer;
        transition: transform 0.12s ease, background 0.15s ease, color 0.15s ease;
    }

    .mp-seg-btn:active {
        transform: scale(0.96);
    }

    .mp-seg-btn.is-expense {
        background: linear-gradient(180deg, #fbbf24 0%, #d97706 100%);
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(217, 119, 6, 0.22);
    }

    .mp-seg-btn.is-income {
        background: #d1fae5;
        color: #065f46;
        box-shadow: 0 3px 10px rgba(6, 95, 70, 0.12);
    }

    .mp-item-card {
        background: #fafaf9;
        border: 1px solid #e7e5e4;
        border-radius: 14px;
        padding: 14px;
        margin-bottom: 12px;
        min-width: 0;
    }

    .mp-item-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }

    .mp-item-badge {
        font-size: 12px;
        font-weight: 800;
        color: #92400e;
        background: #fef3c7;
        padding: 4px 10px;
        border-radius: 999px;
    }

    .mp-btn-del-item {
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #dc2626;
        border-radius: 10px;
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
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

    .mp-total-preview {
        font-size: 12px;
        font-weight: 700;
        color: #78350f;
        min-width: 0;
    }

    .mp-total-preview strong {
        display: block;
        font-size: 15px;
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
        $safeExpenseCoas = isset($expenseCoas) ? $expenseCoas : [];
        $safeIncomeCoas = isset($incomeCoas) ? $incomeCoas : [];
        $safeAssetCoas = isset($assetCoas) ? $assetCoas : [];
        $oldEntryType = old('entry_type', 'expense');
        $oldCategoryId = old('category_coa_id', '');
        $oldAssetId = old('asset_coa_id', '');
        $flashStatus = session('status');

        $oldItems = old('items');
        if (!is_array($oldItems) || count($oldItems) === 0) {
            $oldItems = [
                [
                    'amount' => old('amount', ''),
                    'description' => old('description', ''),
                ],
            ];
        }
    @endphp

    <header class="mp-hero">
        <div class="mp-hero-inner mp-hero-inner--narrow">
            <a href="{{ route('account-mutation.index') }}" class="mp-back-link">
                <i class="fa fa-arrow-left"></i>
                <span>Quick Entry Mutasi</span>
            </a>
            <a href="{{ route('account-mutation.create') }}" class="mp-quick-pill">
                <i class="fa fa-plus-circle"></i>
                <span>Jurnal Lengkap</span>
            </a>
        </div>
    </header>

    <main class="mp-main mp-main--narrow">
        @if ($errors->any())
            <div class="mp-alert-error">
                <i class="fa fa-exclamation-triangle"></i> {{ $errors->first() }}
            </div>
        @endif

        <form id="quick-mutation-form" method="POST" action="{{ route('account-mutation.quick.store') }}" novalidate>
            @csrf
            <input type="hidden" name="entry_type" id="entry_type" value="{{ $oldEntryType }}">

            <section class="mp-card">
                <div class="mp-card-head">
                    <h2 class="mp-card-title">Akun &amp; Tanggal</h2>
                    <span style="font-size:12px; font-weight:700; color:#065f46; background:#d1fae5; padding:4px 10px; border-radius:999px;">
                        Sekali Pilih
                    </span>
                </div>

                <div class="mp-segment" role="tablist">
                    <button type="button" class="mp-seg-btn" data-type="expense" id="btn-seg-expense">
                        &#8599; Expense
                    </button>
                    <button type="button" class="mp-seg-btn" data-type="income" id="btn-seg-income">
                        &#8601; Income
                    </button>
                </div>

                <div class="mp-grid-2 mp-grid-2--stack-xs">
                    <div class="mp-group" id="group-category">
                        <label for="quick-category-display" class="mp-label" id="label-category">Akun Pengeluaran *</label>
                        <input type="text"
                            id="quick-category-display"
                            class="mp-input"
                            placeholder="Tap pilih kategori..."
                            readonly>
                        <select name="category_coa_id" id="quick-category-id" style="display:none;"></select>
                    </div>

                    <div class="mp-group" id="group-asset">
                        <label for="quick-asset-display" class="mp-label" id="label-asset">Dari Aset (Kas / Pool) *</label>
                        <input type="text"
                            id="quick-asset-display"
                            class="mp-input"
                            placeholder="Tap pilih kas / pool..."
                            readonly>
                        <select name="asset_coa_id" id="quick-asset-id" style="display:none;">
                            <option value="">-- Pilih Akun Kas / Pool --</option>
                            @foreach ($safeAssetCoas as $a)
                                <option value="{{ $a->id }}"
                                    {{ (string) $oldAssetId === (string) $a->id ? 'selected' : '' }}>
                                    {{ $a->number }} — {{ $a->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mp-grid-2 mp-grid-2--stack-xs" style="margin-bottom:0;">
                    <div class="mp-group" id="group-date" style="margin-bottom:0;">
                        <label for="quick-date" class="mp-label">Tanggal *</label>
                        <input type="date"
                            name="date"
                            id="quick-date"
                            class="mp-input"
                            value="{{ old('date', date('Y-m-d')) }}">
                    </div>

                    <div class="mp-group" id="group-note" style="margin-bottom:0;">
                        <label for="quick-note" class="mp-label">Catatan Master (Opsional)</label>
                        <input type="text"
                            name="note"
                            id="quick-note"
                            class="mp-input"
                            placeholder="Catatan umum (opsional)"
                            value="{{ old('note', '') }}">
                    </div>
                </div>
            </section>

            <section class="mp-card">
                <div class="mp-card-head">
                    <div>
                        <h2 class="mp-card-title">Rincian Nominal &amp; Keterangan</h2>
                        <small style="color:#64748b;">Bisa tambah lebih dari 1 baris nominal + note</small>
                    </div>
                    <button type="button" class="mp-btn mp-btn-soft-amber" id="btn-add-quick-item-top">
                        <i class="fa fa-plus"></i><span>Tambah</span>
                    </button>
                </div>

                <div id="quick-items-container"></div>
            </section>

            <div class="mp-fixed-add-bar">
                <div class="mp-total-preview">
                    <span>Total (<span id="quick-item-count">1</span> item)</span>
                    <strong id="quick-total-display">Rp0</strong>
                </div>
                <button type="button" class="mp-btn-sticky-add" id="btn-add-quick-item-sticky">
                    <i class="fa fa-plus-circle"></i>
                    <span>Tambah Baris</span>
                </button>
            </div>

            <section class="mp-card">
                <button type="submit" class="mp-btn-submit">
                    <i class="fa fa-save"></i> Simpan Mutasi Cepat
                </button>
                <a href="{{ route('account-mutation.create') }}" class="mp-link-full">
                    Pindah ke Mode Jurnal Lengkap
                </a>
            </section>
        </form>
    </main>

    <div id="qmPickerBackdrop" class="mp-backdrop"></div>
    <div id="qmPickerSheet" class="mp-sheet" role="dialog" aria-modal="true" aria-labelledby="qmPickerTitle">
        <div class="mp-sheet-handle"></div>
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
            <h6 style="margin:0; font-size:16px; font-weight:700; color:#1e293b;" id="qmPickerTitle">Pilih Akun COA</h6>
            <button type="button" id="btnCloseQmPicker" style="border:1px solid #fecaca; border-radius:10px; padding:6px 10px; background:#fef2f2; color:#dc2626; cursor:pointer;">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <input type="text" id="qmPickerSearch" class="mp-input" placeholder="Ketik kode atau nama akun COA..." autocomplete="off">
        <div id="qmPickerList" class="mp-coa-list"></div>
    </div>
@endsection

@section('script')
<script>
(function ($) {
    const { escapeHtml, digitsOnly, formatDotThousands, formatRp, warn } = window.mpShared;
    const EXPENSE_COAS = {!! json_encode($safeExpenseCoas) !!};
    const INCOME_COAS = {!! json_encode($safeIncomeCoas) !!};
    const ASSET_COAS = {!! json_encode($safeAssetCoas) !!};
    const OLD_CATEGORY_ID = {!! json_encode($oldCategoryId) !!};
    const OLD_ASSET_ID = {!! json_encode($oldAssetId) !!};
    const OLD_ITEMS = {!! json_encode($oldItems) !!};
    const FLASH_STATUS = {!! json_encode($flashStatus) !!};
    const DASHBOARD_URL = {!! json_encode(route('dashboard')) !!};

    const $typeInput = $('#entry_type');
    const $catSelect = $('#quick-category-id');
    const $catDisplay = $('#quick-category-display');
    const $assetSelect = $('#quick-asset-id');
    const $assetDisplay = $('#quick-asset-display');
    const $dateInput = $('#quick-date');
    const $itemsContainer = $('#quick-items-container');

    let pickerMode = null;

    function toAmountInt(val) {
        const d = digitsOnly(val);
        return d ? (parseInt(d, 10) || 0) : 0;
    }

    function recalcQuickTotal() {
        let total = 0;
        const $cards = $itemsContainer.find('.mp-item-card');
        $cards.each(function () {
            total += toAmountInt($(this).find('.q-item-amount').val());
        });
        $('#quick-item-count').text($cards.length);
        $('#quick-total-display').text(formatRp(total));
    }

    function reindexQuickItems() {
        $itemsContainer.find('.mp-item-card').each(function (idx) {
            $(this).find('.q-item-num').text(idx + 1);
            $(this).find('.q-item-amount').attr('name', `items[${idx}][amount]`);
            $(this).find('.q-item-desc').attr('name', `items[${idx}][description]`);
        });
        recalcQuickTotal();
    }

    function addQuickItemCard(data = {}) {
        const idx = $itemsContainer.find('.mp-item-card').length;
        const formattedAmt = data.amount ? formatDotThousands(data.amount) : '';
        const descVal = data.description || '';

        const html = `
            <div class="mp-item-card">
                <div class="mp-item-head">
                    <span class="mp-item-badge">Item #<span class="q-item-num">${idx + 1}</span></span>
                    <button type="button" class="mp-btn-del-item btn-remove-quick-item" title="Hapus baris">
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </div>
                <div class="mp-grid-2 mp-grid-2--stack-xs" style="margin-bottom:0;">
                    <div class="mp-group" style="margin-bottom:0;">
                        <label class="mp-label">Nominal (Rp) *</label>
                        <input type="text"
                            name="items[${idx}][amount]"
                            class="mp-input q-item-amount"
                            style="text-align:right; font-weight:700;"
                            inputmode="numeric"
                            pattern="[0-9.]*"
                            autocomplete="off"
                            placeholder="0"
                            value="${escapeHtml(formattedAmt)}">
                    </div>
                    <div class="mp-group" style="margin-bottom:0;">
                        <label class="mp-label">Ket / Note *</label>
                        <input type="text"
                            name="items[${idx}][description]"
                            class="mp-input q-item-desc"
                            autocomplete="off"
                            placeholder="Contoh: Galon / parkir / makan"
                            value="${escapeHtml(descVal)}">
                    </div>
                </div>
            </div>
        `;

        $itemsContainer.append(html);
        recalcQuickTotal();
        return $itemsContainer.find('.mp-item-card').last();
    }

    function getActiveCategoryList() {
        return $typeInput.val() === 'income' ? INCOME_COAS : EXPENSE_COAS;
    }

    function syncDisplayFromSelect($select, $display) {
        const val = String($select.val() || '');
        if (!val) {
            $display.val('');
            return;
        }
        const $opt = $select.find('option[value="' + val + '"]');
        $display.val($opt.length ? $opt.text().trim() : '');
    }

    function applyType(type, preserveCategory) {
        const isIncome = type === 'income';
        $typeInput.val(isIncome ? 'income' : 'expense');

        $('#btn-seg-expense').toggleClass('is-expense', !isIncome);
        $('#btn-seg-income').toggleClass('is-income', isIncome);

        $('#label-category').text(isIncome ? 'Akun Pemasukan *' : 'Akun Pengeluaran *');
        $('#label-asset').text(isIncome ? 'Masuk ke Aset (Kas / Pool) *' : 'Dari Aset (Kas / Pool) *');

        const list = getActiveCategoryList();
        const targetId = preserveCategory ? String($catSelect.val() || OLD_CATEGORY_ID || '') : '';

        let html = '<option value="">-- Pilih Kategori Akun --</option>';
        (Array.isArray(list) ? list : []).forEach(function (c) {
            const sel = String(c.id) === targetId ? ' selected' : '';
            html += `<option value="${c.id}"${sel}>${escapeHtml(c.number)} — ${escapeHtml(c.name)}</option>`;
        });
        $catSelect.html(html);
        syncDisplayFromSelect($catSelect, $catDisplay);
    }

    function renderPickerItems(query) {
        const q = String(query || '').trim().toLowerCase();
        const source = pickerMode === 'asset' ? ASSET_COAS : getActiveCategoryList();

        const filtered = (Array.isArray(source) ? source : []).filter(function (c) {
            if (!q) return true;
            return String(c.number || '').toLowerCase().includes(q) ||
                   String(c.name || '').toLowerCase().includes(q);
        });

        if (!filtered.length) {
            $('#qmPickerList').html('<div style="text-align:center; color:#64748b; font-size:13px; padding:20px;">Tidak ada akun COA cocok.</div>');
            return;
        }

        const html = filtered.map(function (c) {
            return `<button type="button" class="mp-coa-item" data-id="${escapeHtml(c.id)}">
                <strong>${escapeHtml(c.number)}</strong> — ${escapeHtml(c.name)}
            </button>`;
        }).join('');

        $('#qmPickerList').html(html);
    }

    function openPicker(mode) {
        pickerMode = mode;
        $('#qmPickerTitle').text(mode === 'asset' ? 'Pilih Akun Kas / Pool' : 'Pilih Akun COA');
        $('#qmPickerSearch').val('');
        renderPickerItems('');
        $('#qmPickerBackdrop').addClass('is-open');
        setTimeout(function () {
            $('#qmPickerSheet').addClass('is-open');
            $('#qmPickerSearch').focus();
        }, 10);
    }

    function closePicker() {
        $('#qmPickerSheet').removeClass('is-open');
        setTimeout(function () {
            $('#qmPickerBackdrop').removeClass('is-open');
            pickerMode = null;
        }, 220);
    }

    function resetItemsForNextEntry() {
        $itemsContainer.empty();
        addQuickItemCard({ amount: '', description: '' });
        $('#quick-note').val('');
        recalcQuickTotal();
        const $firstAmt = $itemsContainer.find('.q-item-amount').first();
        if ($firstAmt.length) {
            $firstAmt.focus();
        }
    }

    function showNextActionChoice(message) {
        if (typeof Swal === 'undefined') {
            if (window.confirm((message || 'Berhasil tersimpan.') + '\n\nKlik OK untuk input lagi, atau Cancel untuk ke Dashboard.')) {
                resetItemsForNextEntry();
            } else {
                window.location.href = DASHBOARD_URL;
            }
            return;
        }

        Swal.fire({
            title: 'Berhasil Tersimpan',
            text: message || 'Mutasi cepat berhasil disimpan.',
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: '#d97706',
            timer: 1400,
            timerProgressBar: true,
            showConfirmButton: true
        }).then(function () {
            return Swal.fire({
                title: 'Lanjut apa nih?',
                text: 'Apakah mau input lagi atau ke Dashboard?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: '<i class="fa fa-plus"></i> Input Lagi',
                cancelButtonText: '<i class="fa fa-home"></i> Ke Dashboard',
                confirmButtonColor: '#d97706',
                cancelButtonColor: '#059669',
                allowOutsideClick: false
            });
        }).then(function (choice) {
            if (choice && choice.isConfirmed) {
                resetItemsForNextEntry();
            } else {
                window.location.href = DASHBOARD_URL;
            }
        });
    }

    $('#btn-seg-expense').on('click', function () { applyType('expense', false); });
    $('#btn-seg-income').on('click', function () { applyType('income', false); });
    $catDisplay.on('click', function () { openPicker('category'); });
    $assetDisplay.on('click', function () { openPicker('asset'); });
    $('#qmPickerSearch').on('input', function () { renderPickerItems($(this).val()); });

    $(document).on('click', '.mp-coa-item', function () {
        const id = String($(this).data('id') || '');
        if (!id || !pickerMode) return;

        if (pickerMode === 'asset') {
            $assetSelect.val(id).trigger('change');
            syncDisplayFromSelect($assetSelect, $assetDisplay);
            $assetDisplay.removeClass('is-invalid-field');
        } else {
            $catSelect.val(id).trigger('change');
            syncDisplayFromSelect($catSelect, $catDisplay);
            $catDisplay.removeClass('is-invalid-field');
        }
        closePicker();
    });

    $('#btnCloseQmPicker, #qmPickerBackdrop').on('click', closePicker);

    $('#btn-add-quick-item-top, #btn-add-quick-item-sticky').on('click', function () {
        const $newCard = addQuickItemCard({ amount: '', description: '' });
        $newCard.find('.q-item-amount').focus();
    });

    $itemsContainer.on('click', '.btn-remove-quick-item', function () {
        if ($itemsContainer.find('.mp-item-card').length <= 1) {
            warn('Minimal harus ada 1 baris nominal & keterangan.', 'Baris Minimal');
            return;
        }
        $(this).closest('.mp-item-card').remove();
        reindexQuickItems();
    });

    $itemsContainer.on('input', '.q-item-amount', function () {
        $(this).removeClass('is-invalid-field');
        $(this).val(formatDotThousands($(this).val()));
        recalcQuickTotal();
    });

    $itemsContainer.on('input', '.q-item-desc', function () {
        $(this).removeClass('is-invalid-field');
    });

    $('#quick-date').on('input change', function () {
        $(this).removeClass('is-invalid-field');
    });

    $('#quick-mutation-form').on('submit', function (e) {
        e.preventDefault();
        $('.mp-input').removeClass('is-invalid-field');

        const catId = String($catSelect.val() || '').trim();
        const assetId = String($assetSelect.val() || '').trim();
        const dateVal = String($dateInput.val() || '').trim();

        if (!catId) {
            $catDisplay.addClass('is-invalid-field').focus();
            warn('Akun kategori wajib dipilih terlebih dahulu.', 'Akun Belum Dipilih');
            return;
        }
        if (!assetId) {
            $assetDisplay.addClass('is-invalid-field').focus();
            warn('Akun aset (Kas / Pool) wajib dipilih terlebih dahulu.', 'Akun Aset Belum Dipilih');
            return;
        }
        if (!dateVal) {
            $dateInput.addClass('is-invalid-field').focus();
            warn('Tanggal transaksi wajib diisi.', 'Tanggal Kosong');
            return;
        }

        let hasInvalidRow = false;
        let invalidMessage = '';
        let $firstInvalidEl = null;
        let grandTotal = 0;

        $itemsContainer.find('.mp-item-card').each(function (idx) {
            const $c = $(this);
            const $amtEl = $c.find('.q-item-amount');
            const $descEl = $c.find('.q-item-desc');
            const amt = toAmountInt($amtEl.val());
            const desc = String($descEl.val() || '').trim();

            if (amt <= 0) {
                hasInvalidRow = true;
                invalidMessage = `Nominal pada Item #${idx + 1} wajib diisi lebih dari Rp0.`;
                $amtEl.addClass('is-invalid-field');
                if (!$firstInvalidEl) $firstInvalidEl = $amtEl;
                return false;
            }

            if (!desc) {
                hasInvalidRow = true;
                invalidMessage = `Ket / note pada Item #${idx + 1} wajib diisi.`;
                $descEl.addClass('is-invalid-field');
                if (!$firstInvalidEl) $firstInvalidEl = $descEl;
                return false;
            }

            grandTotal += amt;
        });

        if (hasInvalidRow) {
            if ($firstInvalidEl) $firstInvalidEl.focus();
            warn(invalidMessage, 'Data Item Belum Lengkap');
            return;
        }

        if (grandTotal <= 0) {
            warn('Total nominal transaksi harus lebih dari Rp0.', 'Nominal Kosong');
            return;
        }

        const $form = $(this);
        const $submitBtn = $form.find('button[type="submit"]');
        const originalBtnHtml = $submitBtn.html();

        const serializedParts = [];
        serializedParts.push('_token=' + encodeURIComponent($form.find('input[name="_token"]').val() || ''));
        serializedParts.push('entry_type=' + encodeURIComponent($typeInput.val() || 'expense'));
        serializedParts.push('category_coa_id=' + encodeURIComponent(catId));
        serializedParts.push('asset_coa_id=' + encodeURIComponent(assetId));
        serializedParts.push('date=' + encodeURIComponent(dateVal));
        serializedParts.push('note=' + encodeURIComponent(String($('#quick-note').val() || '').trim()));

        $itemsContainer.find('.mp-item-card').each(function (idx) {
            const $c = $(this);
            const amt = toAmountInt($c.find('.q-item-amount').val());
            const desc = String($c.find('.q-item-desc').val() || '').trim();
            serializedParts.push(`items[${idx}][amount]=` + encodeURIComponent(String(amt)));
            serializedParts.push(`items[${idx}][description]=` + encodeURIComponent(desc));
        });

        $submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || ''
            },
            data: serializedParts.join('&'),
            success: function (res) {
                $submitBtn.prop('disabled', false).html(originalBtnHtml);
                showNextActionChoice((res && res.message) || 'Transaksi cepat berhasil disimpan & diposting ke jurnal.');
            },
            error: function (xhr) {
                $submitBtn.prop('disabled', false).html(originalBtnHtml);
                let errMsg = 'Gagal menyimpan mutasi cepat.';
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                warn(errMsg, 'Gagal Menyimpan');
            }
        });
    });

    if (FLASH_STATUS && typeof Swal !== 'undefined') {
        Swal.fire({ title: 'Berhasil', text: FLASH_STATUS, icon: 'success', confirmButtonColor: '#d97706' });
    }

    if (OLD_ASSET_ID) {
        $assetSelect.val(String(OLD_ASSET_ID));
    }
    syncDisplayFromSelect($assetSelect, $assetDisplay);
    applyType($typeInput.val() || 'expense', true);

    if (Array.isArray(OLD_ITEMS) && OLD_ITEMS.length > 0) {
        OLD_ITEMS.forEach(function (it) { addQuickItemCard(it); });
    } else {
        addQuickItemCard({ amount: '', description: '' });
    }
})(jQuery);
</script>
@endsection