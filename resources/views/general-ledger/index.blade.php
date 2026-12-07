@extends('layouts.app')

@section('style')
<style>
    .coa-autocomplete-wrapper {
        position: relative;
    }

    .coa-chips-box {
        min-height: 36px;
        padding: 6px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background-color: #f8fafc;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .coa-chip {
        display: inline-flex;
        align-items: center;
        background-color: #e0f2fe;
        color: #0284c7;
        border-radius: 999px;
        padding: 3px 10px;
        font-size: 0.8rem;
        font-weight: 600;
        line-height: 1.2;
    }

    .coa-chip-remove {
        background: transparent;
        border: 0;
        color: #0284c7;
        font-size: 0.95rem;
        line-height: 1;
        margin-left: 6px;
        padding: 0 2px;
        cursor: pointer;
        opacity: 0.8;
    }

    .coa-chip-remove:hover {
        opacity: 1;
        color: #0369a1;
    }

    .coa-dropdown-list {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1050;
        display: none;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        margin-top: 3px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .coa-dropdown-item {
        width: 100%;
        text-align: left;
        background: #ffffff;
        border: 0;
        border-bottom: 1px solid #f1f5f9;
        padding: 7px 12px;
        font-size: 0.85rem;
        color: #1e293b;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
    }

    .coa-dropdown-item:last-child {
        border-bottom: 0;
    }

    .coa-dropdown-item:hover,
    .coa-dropdown-item.active {
        background-color: #fef9c3;
        color: #0f172a;
    }
</style>
@endsection

@section('content')
    <div class="soft-card mb-3">
        <div class="soft-card-header d-flex align-items-center justify-content-between">
            <div>
                <h6 class="font-weight-bold mb-0">{{ $title ?? 'General Ledger' }}</h6>
                <small class="text-muted">Pilih periode dan akun COA untuk mencetak atau membuka buku besar</small>
            </div>
        </div>

        <div class="soft-card-body">
            <form method="GET" action="{{ route('general-ledger.print') }}" id="generalLedgerPrintForm" target="_blank">
                <div class="row">
                    {{-- Filter Bulan --}}
                    <div class="col-md-2 form-group">
                        <label for="filterMonth" class="small font-weight-bold">Bulan</label>
                        @php
                            $selectedMonth = request('month', $defaultMonth ?? now()->format('m'));
                        @endphp
                        <select name="month" id="filterMonth" class="form-control form-control-sm" style="border-radius: 12px;">
                            <option value="">Semua Bulan (Tahunan)</option>
                            @for($m = 1; $m <= 12; $m++)
                                @php $mVal = str_pad((string) $m, 2, '0', STR_PAD_LEFT); @endphp
                                <option value="{{ $mVal }}" {{ (string) $selectedMonth === $mVal ? 'selected' : '' }}>
                                    {{ $mVal }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{-- Filter Tahun --}}
                    <div class="col-md-2 form-group">
                        <label for="filterYear" class="small font-weight-bold">Tahun</label>
                        @php
                            $selectedYear = (int) request('year', $defaultYear ?? now()->format('Y'));
                        @endphp
                        <select name="year" id="filterYear" class="form-control form-control-sm" style="border-radius: 12px;">
                            @for($y = $selectedYear + 1; $y >= $selectedYear - 5; $y--)
                                <option value="{{ $y }}" {{ $selectedYear === $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{-- Filter Multi-Select COA Autocomplete (Limit 5 + Select All) --}}
                    <div class="col-md-8 form-group">
                        <div class="coa-autocomplete-wrapper" id="coaAutocompleteWrapper">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="coaSearchInput" class="small font-weight-bold mb-0">
                                    Akun COA <span class="text-muted font-weight-normal">(Bisa pilih lebih dari 1; kosongkan untuk semua akun)</span>
                                </label>
                                <div style="display: flex; gap: 6px;">
                                    <button type="button" class="btn btn-sm btn-soft-yellow py-0 px-2" id="btnSelectAllCoa" style="border-radius: 10px;">
                                        <i class="fa fa-check-square-o mr-1"></i>Select All
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light border py-0 px-2" id="btnClearAllCoa" style="border-radius: 10px;">
                                        <i class="fa fa-times mr-1"></i>Clear
                                    </button>
                                </div>
                            </div>

                            {{-- Chip / Tag Akun Terpilih --}}
                            <div id="selectedCoaChips" class="coa-chips-box mb-2"></div>

                            {{-- Input Pencarian Autocomplete --}}
                            <input type="text"
                                   id="coaSearchInput"
                                   class="form-control form-control-sm"
                                   style="border-radius: 12px;"
                                   placeholder="Ketik nomor atau nama akun COA (maks. 5 hasil)..."
                                   autocomplete="off">

                            {{-- Dropdown Hasil Autocomplete (Maks. 5 Item) --}}
                            <div id="coaAutocompleteList" class="coa-dropdown-list"></div>

                            {{-- Hidden input "accounts" format CSV ("1,2,3") sesuai print() --}}
                            <input type="hidden" name="accounts" id="coaAccountsCsv" value="{{ request('accounts', '') }}">

                            {{-- Sumber data COA dari controller --}}
                            <select id="coaSourceSelect" class="d-none" multiple>
                                @foreach($coas as $coa)
                                    @php
                                        $labelText = ($coa->number ? $coa->number . ' - ' : '') . $coa->name;
                                    @endphp
                                    <option value="{{ $coa->id }}"
                                            data-number="{{ $coa->number ?? '' }}"
                                            data-name="{{ $coa->name }}">
                                        {{ $labelText }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center mt-2 pt-3 border-top" style="border-color: #f1f5f9 !important; gap: 8px;">
                    <button type="submit" class="btn btn-sm btn-soft-yellow">
                        <i class="fa fa-print mr-1"></i>Cetak / Buka General Ledger
                    </button>
                    <a href="{{ route('general-ledger.index') }}" class="btn btn-sm btn-light border" style="border-radius: 12px;">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
<script>
$(function () {
    const MAX_RESULTS = 5;
    const $source = $('#coaSourceSelect');
    const $accountsCsv = $('#coaAccountsCsv');
    const $input = $('#coaSearchInput');
    const $list = $('#coaAutocompleteList');
    const $chips = $('#selectedCoaChips');
    const $btnSelectAll = $('#btnSelectAllCoa');
    const $btnClearAll = $('#btnClearAllCoa');
    const $form = $('#generalLedgerPrintForm');

    const allCoas = [];
    $source.find('option').each(function () {
        const $opt = $(this);
        allCoas.push({
            id: String($opt.val()),
            number: String($opt.data('number') || ''),
            name: String($opt.data('name') || $opt.text()),
            text: $.trim(String($opt.text()))
        });
    });

    const validIdSet = new Set(allCoas.map(function (c) { return c.id; }));

    function parseCsvIds(csvStr) {
        if (!csvStr) return [];
        const parts = String(csvStr).split(',');
        const seen = new Set();
        const result = [];

        parts.forEach(function (p) {
            const id = $.trim(p);
            if (id && validIdSet.has(id) && !seen.has(id)) {
                seen.add(id);
                result.push(id);
            }
        });

        return result;
    }

    let selectedIds = parseCsvIds($accountsCsv.val());

    function syncCsvInput() {
        $accountsCsv.val(selectedIds.join(','));
    }

    function setSelectedIds(ids) {
        const seen = new Set();
        const next = [];

        ids.forEach(function (rawId) {
            const id = String(rawId);
            if (validIdSet.has(id) && !seen.has(id)) {
                seen.add(id);
                next.push(id);
            }
        });

        selectedIds = next;
        syncCsvInput();
        renderChips();
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function renderChips() {
        $chips.empty();

        if (selectedIds.length === 0) {
            $chips.append('<span class="text-muted small">Semua akun COA (ALL ACCOUNTS)</span>');
            return;
        }

        selectedIds.forEach(function (id) {
            const coa = allCoas.find(function (item) {
                return item.id === id;
            });
            if (!coa) return;

            const chipHtml = `
                <span class="coa-chip" data-id="${escapeHtml(coa.id)}">
                    <span>${escapeHtml(coa.text)}</span>
                    <button type="button"
                            class="coa-chip-remove"
                            data-id="${escapeHtml(coa.id)}"
                            title="Hapus akun"
                            aria-label="Hapus akun">&times;</button>
                </span>
            `;
            $chips.append(chipHtml);
        });
    }

    function getFilteredMatches(keyword) {
        const q = String(keyword || '').trim().toLowerCase();

        return allCoas.filter(function (item) {
            if (selectedIds.includes(item.id)) return false;
            if (!q) return true;
            return item.text.toLowerCase().includes(q) ||
                   item.number.toLowerCase().includes(q) ||
                   item.name.toLowerCase().includes(q);
        });
    }

    function renderAutocomplete(keyword) {
        const matches = getFilteredMatches(keyword).slice(0, MAX_RESULTS);
        $list.empty();

        if (matches.length === 0) {
            $list.append('<div class="coa-ac-empty">Tidak ada akun COA cocok atau semua sudah terpilih</div>');
            $list.show();
            return;
        }

        matches.forEach(function (item, idx) {
            const activeClass = idx === 0 ? ' active' : '';
            const itemHtml = `
                <button type="button"
                        class="coa-dropdown-item${activeClass}"
                        data-id="${escapeHtml(item.id)}">
                    <span>${escapeHtml(item.text)}</span>
                    <span class="small font-weight-bold" style="color:#0284c7;"><i class="fa fa-plus"></i> Pilih</span>
                </button>
            `;
            $list.append(itemHtml);
        });

        $list.show();
    }

    $input.on('focus input', function () {
        renderAutocomplete($(this).val());
    });

    $input.on('keydown', function (e) {
        if (e.key === 'Enter' && $list.is(':visible')) {
            const $firstItem = $list.find('.coa-dropdown-item').first();
            if ($firstItem.length) {
                e.preventDefault();
                $firstItem.trigger('click');
            }
        } else if (e.key === 'Escape') {
            $list.hide();
        }
    });

    $list.on('click', '.coa-dropdown-item', function () {
        const id = String($(this).data('id'));
        setSelectedIds(selectedIds.concat(id));

        $input.val('').focus();
        renderAutocomplete('');
    });

    $chips.on('click', '.coa-chip-remove', function () {
        const removeId = String($(this).data('id'));
        setSelectedIds(selectedIds.filter(function (id) {
            return id !== removeId;
        }));

        if ($list.is(':visible')) {
            renderAutocomplete($input.val());
        }
    });

    $btnSelectAll.on('click', function () {
        setSelectedIds(allCoas.map(function (item) {
            return item.id;
        }));
        $list.hide();
    });

    $btnClearAll.on('click', function () {
        setSelectedIds([]);
        $input.val('');
        if ($list.is(':visible')) {
            renderAutocomplete('');
        }
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('#coaAutocompleteWrapper').length) {
            $list.hide();
        }
    });

    $form.on('submit', function () {
        syncCsvInput();
    });

    syncCsvInput();
    renderChips();
});
</script>
@endsection