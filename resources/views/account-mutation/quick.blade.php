@extends('layouts.director', ['activeNav' => 'pin'])

@section('page_class', 'mp-page--form')

@section('head_extra')
<style>
    .mp-muted-note {
        color: var(--mp-text-muted);
    }

    .mp-voucher-chip {
        margin-left: 6px;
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

    .mp-picker-empty {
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
        $isEditQuick = isset($isEditQuick) && $isEditQuick && isset($editMutation);
        $safeExpenseCoas = isset($expenseCoas) ? $expenseCoas : [];
        $safeIncomeCoas = isset($incomeCoas) ? $incomeCoas : [];
        $safeAssetCoas = isset($assetCoas) ? $assetCoas : [];

        $oldEntryType = old('entry_type', $initialEntryType ?? 'expense');
        $oldCategoryId = old('category_coa_id', $initialCategoryId ?? '');
        $oldAssetId = old('asset_coa_id', $initialAssetId ?? '');
        $oldDate = old('date', $initialDate ?? date('Y-m-d'));
        $oldNote = old('note', $initialNote ?? '');
        $flashStatus = session('status');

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

        $oldItems = old('items');
        if (!is_array($oldItems) || count($oldItems) === 0) {
            $oldItems = (isset($initialItems) && is_array($initialItems) && count($initialItems) > 0)
                ? $initialItems
                : [
                    [
                        'amount' => old('amount', ''),
                        'description' => old('description', ''),
                    ],
                ];
        }
        $oldItems = array_map(function ($it) use ($normalizeMoney) {
            return [
                'amount' => $normalizeMoney($it['amount'] ?? 0),
                'description' => $it['description'] ?? '',
            ];
        }, $oldItems);

        $formAction = $isEditQuick
            ? route('account-mutation.update', $editMutation->id)
            : route('account-mutation.quick.store');
    @endphp

    @include('partials.page-hero', [
        'heroTitle'  => $isEditQuick ? 'Edit Quick Entry' : 'Quick Entry',
        'backUrl'    => route('account-mutation.index'),
        'groupBadge' => $groupBadge,
    ])

    <main class="mp-main mp-main--narrow">
        @if ($errors->any())
            <div class="mp-alert-error">
                <i class="fa fa-exclamation-triangle"></i> {{ $errors->first() }}
            </div>
        @endif

        <form id="quick-mutation-form" method="POST" action="{{ $formAction }}" novalidate>
            @csrf
            @if ($isEditQuick)
                @method('PUT')
                <input type="hidden" name="is_quick_edit" value="1">
            @endif
            <input type="hidden" name="entry_type" id="entry_type" value="{{ $oldEntryType }}">

            <section class="mp-card">
                <div class="mp-card-head">
                    <h2 class="mp-card-title">
                        Akun &amp; Tanggal
                        @if ($isEditQuick && !empty($editMutation->voucher_number))
                            <span class="mp-badge-group mp-voucher-chip">{{ $editMutation->voucher_number }}</span>
                        @endif
                    </h2>
                    <span class="mp-badge-group">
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
                            value="{{ $oldDate }}">
                    </div>

                    <div class="mp-group" id="group-note" style="margin-bottom:0;">
                        <label for="quick-note" class="mp-label">Catatan Master (Opsional)</label>
                        <input type="text"
                            name="note"
                            id="quick-note"
                            class="mp-input"
                            placeholder="Catatan umum (opsional)"
                            value="{{ $oldNote }}">
                    </div>
                </div>
            </section>

            <section class="mp-card">
                <div class="mp-card-head">
                    <div>
                        <h2 class="mp-card-title">Rincian Nominal &amp; Keterangan</h2>
                        <small class="mp-muted-note">Bisa tambah lebih dari 1 baris nominal + note</small>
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
                    <i class="fa fa-save"></i> {{ $isEditQuick ? 'Simpan Perubahan Quick Entry' : 'Simpan Mutasi Cepat' }}
                </button>
                @unless ($isEditQuick)
                    <a href="{{ route('account-mutation.create') }}" class="mp-link-full">
                        Pindah ke Mode Jurnal Lengkap
                    </a>
                @endunless
            </section>
        </form>
    </main>

    <div id="qmPickerBackdrop" class="mp-backdrop"></div>
    <div id="qmPickerSheet" class="mp-sheet" role="dialog" aria-modal="true" aria-labelledby="qmPickerTitle">
        <div class="mp-sheet-handle"></div>
        <div class="mp-sheet-head">
            <h6 class="mp-sheet-title" id="qmPickerTitle">Pilih Akun COA</h6>
            <button type="button" id="btnCloseQmPicker" class="mp-btn-del-item" aria-label="Tutup">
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

    function getThemeVar(name, fallback) {
        const el = document.querySelector('[data-mp-theme]') || document.documentElement;
        const val = getComputedStyle(el).getPropertyValue(name).trim();
        return val || fallback;
    }

    const IS_EDIT_QUICK = @json($isEditQuick);
    const EXPENSE_COAS = @json($safeExpenseCoas);
    const INCOME_COAS = @json($safeIncomeCoas);
    const ASSET_COAS = @json($safeAssetCoas);
    const OLD_CATEGORY_ID = @json($oldCategoryId);
    const OLD_ASSET_ID = @json($oldAssetId);
    const OLD_ITEMS = @json($oldItems);
    const FLASH_STATUS = @json($flashStatus);
    const DASHBOARD_URL = @json(route('dashboard'));

    const $typeInput = $('#entry_type');
    const $catSelect = $('#quick-category-id');
    const $catDisplay = $('#quick-category-display');
    const $assetSelect = $('#quick-asset-id');
    const $assetDisplay = $('#quick-asset-display');
    const $dateInput = $('#quick-date');
    const $itemsContainer = $('#quick-items-container');

    let pickerMode = null;

    function toAmountInt(val) {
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

    function formatDotThousands(val) {
        const n = toAmountInt(val);
        if (n <= 0) return '';
        return n.toLocaleString('id-ID');
    }

    function formatRp(n) {
        return 'Rp' + toAmountInt(n).toLocaleString('id-ID');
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
        const amtNum = toAmountInt(data.amount);
        const formattedAmt = amtNum > 0 ? formatDotThousands(amtNum) : '';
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
                            class="mp-input mp-num-input q-item-amount"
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
        const opt = Array.from($select[0].options).find(function (o) {
            return String(o.value) === val;
        });
        $display.val(opt ? opt.text.trim() : '');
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
            $('#qmPickerList').html('<div class="mp-picker-empty">Tidak ada akun COA cocok.</div>');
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
        const primaryColor = getThemeVar('--mp-primary-strong', '#c88d63');
        const secondaryColor = getThemeVar('--mp-primary-ink', '#5c3317');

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
            confirmButtonColor: primaryColor,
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
                confirmButtonColor: primaryColor,
                cancelButtonColor: secondaryColor,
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
        $('.mp-input').removeClass('is-invalid-field');

        const catId = String($catSelect.val() || '').trim();
        const assetId = String($assetSelect.val() || '').trim();
        const dateVal = String($dateInput.val() || '').trim();

        if (!catId) {
            e.preventDefault();
            $catDisplay.addClass('is-invalid-field').focus();
            warn('Akun kategori wajib dipilih terlebih dahulu.', 'Akun Belum Dipilih');
            return;
        }
        if (!assetId) {
            e.preventDefault();
            $assetDisplay.addClass('is-invalid-field').focus();
            warn('Akun aset (Kas / Pool) wajib dipilih terlebih dahulu.', 'Akun Aset Belum Dipilih');
            return;
        }
        if (!dateVal) {
            e.preventDefault();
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
            e.preventDefault();
            if ($firstInvalidEl) $firstInvalidEl.focus();
            warn(invalidMessage, 'Data Item Belum Lengkap');
            return;
        }

        if (grandTotal <= 0) {
            e.preventDefault();
            warn('Total nominal transaksi harus lebih dari Rp0.', 'Nominal Kosong');
            return;
        }

        reindexQuickItems();

        if (IS_EDIT_QUICK) {
            $itemsContainer.find('.q-item-amount').each(function () {
                $(this).val(String(toAmountInt($(this).val())));
            });
            return;
        }

        e.preventDefault();
        const $form = $(this);
        const $submitBtn = $form.find('button[type="submit"]');
        const originalBtnHtml = $submitBtn.html();

        const serializedParts = [
            '_token=' + encodeURIComponent($form.find('input[name="_token"]').val() || ''),
            'entry_type=' + encodeURIComponent($typeInput.val() || 'expense'),
            'category_coa_id=' + encodeURIComponent(catId),
            'asset_coa_id=' + encodeURIComponent(assetId),
            'date=' + encodeURIComponent(dateVal),
            'note=' + encodeURIComponent(String($('#quick-note').val() || '').trim())
        ];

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
                'Accept': 'application/json',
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
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                warn(errMsg, 'Gagal Menyimpan');
            }
        });
    });

    if (FLASH_STATUS && typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Berhasil',
            text: FLASH_STATUS,
            icon: 'success',
            confirmButtonColor: getThemeVar('--mp-primary-strong', '#c88d63')
        });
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