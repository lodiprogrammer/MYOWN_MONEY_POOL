<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title : 'Quick Entry' }} — MoneyPool</title>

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

        /* Header sama persis dengan form.blade.php (create) */
        .mp-hero {
            background: linear-gradient(115deg, #fffbeb 0%, #fef3c7 52%, #fde68a 100%);
            border-bottom: 1px solid #e7e5e4;
            padding: 16px 18px 18px;
        }

        .mp-hero-inner {
            max-width: 760px;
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

        .mp-quick-pill {
            background: #d1fae5;
            color: #065f46;
            font-size: 12px;
            font-weight: 800;
            padding: 6px 12px;
            border-radius: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .mp-main {
            max-width: 760px;
            margin: 14px auto 0;
            padding: 0 14px;
        }

        /* Kartu & input sama persis dengan form.blade.php (create) */
        .mp-card {
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 14px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
        }

        .mp-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 12px;
        }

        .mp-card-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
        }

        .mp-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .mp-group {
            margin-bottom: 12px;
        }

        .mp-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 4px;
        }

        /* Minimal 16px agar Safari iPhone 12 tidak auto-zoom */
        .mp-input {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 16px;
            line-height: 1.35;
            color: #1e293b;
            background: #ffffff;
            outline: none;
        }

        .mp-input:focus {
            border-color: #d97706;
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.14);
        }

        .mp-input[readonly] {
            background: #fafaf9;
            color: #1e293b;
            cursor: pointer;
        }

        .mp-input.is-invalid-field {
            border-color: #dc2626 !important;
            background: #fef2f2 !important;
        }

        .mp-segment {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            background: #f5f5f4;
            padding: 4px;
            border-radius: 14px;
            margin-bottom: 14px;
        }

        .mp-seg-btn {
            border: 0;
            border-radius: 11px;
            padding: 9px 12px;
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

        .mp-btn-submit {
            width: 100%;
            border: 0;
            border-radius: 18px;
            padding: 14px 18px;
            font-size: 16px;
            font-weight: 700;
            background: linear-gradient(180deg, #fbbf24 0%, #d97706 100%);
            color: #ffffff;
            box-shadow: 0 8px 18px rgba(217, 119, 6, 0.25);
            cursor: pointer;
            transition: transform 0.12s ease;
        }

        .mp-btn-submit:active {
            transform: scale(0.98);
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

        /* Bottom Sheet Picker COA */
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
            max-width: 640px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 24px 24px 0 0;
            padding: 14px 16px 24px;
            z-index: 1070;
            transform: translateY(100%);
            transition: transform 0.25s ease;
            max-height: 76vh;
            display: flex;
            flex-direction: column;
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
            margin: 0 auto 10px;
        }

        .mp-coa-list {
            overflow-y: auto;
            margin-top: 10px;
        }

        .mp-coa-item {
            width: 100%;
            text-align: left;
            background: #ffffff;
            border: 0;
            border-bottom: 1px solid #f1f5f9;
            padding: 11px 10px;
            font-size: 15px;
            color: #1e293b;
            cursor: pointer;
        }

        .mp-coa-item:hover,
        .mp-coa-item:active {
            background: #fef9c3;
        }

        /* Bottom Bar: Home, PIN, Logout */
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
            max-width: 760px;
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
        $safeExpenseCoas = isset($expenseCoas) ? $expenseCoas : [];
        $safeIncomeCoas = isset($incomeCoas) ? $incomeCoas : [];
        $safeAssetCoas = isset($assetCoas) ? $assetCoas : [];
        $oldEntryType = old('entry_type', 'expense');
        $oldCategoryId = old('category_coa_id', '');
        $oldAssetId = old('asset_coa_id', '');
        $flashStatus = session('status');
    @endphp

    <div class="mp-page">
        <header class="mp-hero">
            <div class="mp-hero-inner">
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

        <main class="mp-main">
            @if ($errors->any())
                <div style="background:#fee2e2; color:#991b1b; padding:12px 14px; border-radius:14px; margin-bottom:12px; font-size:13px; font-weight:600;">
                    <i class="fa fa-exclamation-triangle"></i> {{ $errors->first() }}
                </div>
            @endif

            <form id="quick-mutation-form" method="POST" action="{{ route('account-mutation.quick.store') }}" novalidate>
                @csrf
                <input type="hidden" name="entry_type" id="entry_type" value="{{ $oldEntryType }}">

                <section class="mp-card">
                    <div class="mp-card-head">
                        <h2 class="mp-card-title">Informasi Transaksi Cepat</h2>
                        <span style="font-size:12px; font-weight:700; color:#065f46; background:#d1fae5; padding:4px 10px; border-radius:999px;">
                            Auto Balanced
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

                    <div class="mp-grid-2">
                        <div class="mp-group" id="group-amount">
                            <label for="quick-amount" class="mp-label">Nominal (Rp) *</label>
                            <input type="text"
                                name="amount"
                                id="quick-amount"
                                class="mp-input"
                                style="text-align:right; font-weight:700;"
                                inputmode="numeric"
                                pattern="[0-9.]*"
                                autocomplete="off"
                                placeholder="0"
                                value="{{ old('amount', '') }}">
                        </div>

                        <div class="mp-group" id="group-date">
                            <label for="quick-date" class="mp-label">Tanggal *</label>
                            <input type="date"
                                name="date"
                                id="quick-date"
                                class="mp-input"
                                value="{{ old('date', date('Y-m-d')) }}">
                        </div>
                    </div>

                    <div class="mp-group" id="group-description">
                        <label for="quick-description" class="mp-label">Keperluan / Deskripsi *</label>
                        <input type="text"
                            name="description"
                            id="quick-description"
                            class="mp-input"
                            autocomplete="off"
                            placeholder="Contoh: Beli galon / makan siang / gaji"
                            value="{{ old('description', '') }}">
                    </div>

                    <div class="mp-grid-2">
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

                    <div class="mp-group" id="group-note" style="margin-bottom:0;">
                        <label for="quick-note" class="mp-label">Catatan (Opsional)</label>
                        <textarea name="note"
                            id="quick-note"
                            rows="2"
                            class="mp-input"
                            placeholder="Catatan tambahan (opsional)">{{ old('note', '') }}</textarea>
                    </div>
                </section>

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
    </div>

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

    {{-- Bottom Navigation: Home, PIN, Logout --}}
    <nav class="mp-bottom-nav" aria-label="Bottom Navigation">
        <div class="mp-bottom-inner">
            <a href="{{ route('dashboard') }}" class="mp-nav-link">
                <i class="fa fa-home"></i>
                <span>Home</span>
            </a>

            <a href="{{ route('account-mutation.quick') }}" class="mp-nav-link is-active">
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
        const EXPENSE_COAS = {!! json_encode($safeExpenseCoas) !!};
        const INCOME_COAS = {!! json_encode($safeIncomeCoas) !!};
        const ASSET_COAS = {!! json_encode($safeAssetCoas) !!};
        const OLD_CATEGORY_ID = {!! json_encode($oldCategoryId) !!};
        const OLD_ASSET_ID = {!! json_encode($oldAssetId) !!};
        const FLASH_STATUS = {!! json_encode($flashStatus) !!};

        const $typeInput = $('#entry_type');
        const $amountInput = $('#quick-amount');
        const $descInput = $('#quick-description');
        const $catSelect = $('#quick-category-id');
        const $catDisplay = $('#quick-category-display');
        const $assetSelect = $('#quick-asset-id');
        const $assetDisplay = $('#quick-asset-display');
        const $dateInput = $('#quick-date');

        let pickerMode = null;

        function notifyQuick(message, title = 'Data Belum Lengkap') {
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

        function digitsOnly(val) {
            return String(val || '').replace(/\D/g, '');
        }

        function formatDotThousands(val) {
            const raw = digitsOnly(val);
            if (!raw) return '';
            const num = parseInt(raw, 10) || 0;
            if (num === 0 && raw === '0') return '';
            return num.toLocaleString('id-ID');
        }

        function escapeHtml(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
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

        $('#btn-seg-expense').on('click', function () {
            applyType('expense', false);
        });

        $('#btn-seg-income').on('click', function () {
            applyType('income', false);
        });

        $catDisplay.on('click', function () {
            openPicker('category');
        });

        $assetDisplay.on('click', function () {
            openPicker('asset');
        });

        $('#qmPickerSearch').on('input', function () {
            renderPickerItems($(this).val());
        });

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

        $amountInput.on('input', function () {
            $(this).removeClass('is-invalid-field');
            $(this).val(formatDotThousands($(this).val()));
        });

        if ($amountInput.val()) {
            $amountInput.val(formatDotThousands($amountInput.val()));
        }

        $('#quick-description, #quick-date').on('input change', function () {
            $(this).removeClass('is-invalid-field');
        });

        $('#quick-mutation-form').on('submit', function (e) {
            $('.mp-input').removeClass('is-invalid-field');

            const amt = parseInt(digitsOnly($amountInput.val()), 10) || 0;
            const desc = String($descInput.val() || '').trim();
            const catId = String($catSelect.val() || '').trim();
            const dateVal = String($dateInput.val() || '').trim();
            const assetId = String($assetSelect.val() || '').trim();

            if (amt <= 0) {
                e.preventDefault();
                $amountInput.addClass('is-invalid-field').focus();
                notifyQuick('Nominal transaksi wajib diisi lebih dari Rp0.', 'Nominal Kosong');
                return;
            }

            if (!desc) {
                e.preventDefault();
                $descInput.addClass('is-invalid-field').focus();
                notifyQuick('Keperluan / deskripsi transaksi wajib diisi.', 'Deskripsi Kosong');
                return;
            }

            if (!catId) {
                e.preventDefault();
                $catDisplay.addClass('is-invalid-field').focus();
                notifyQuick('Akun kategori wajib dipilih terlebih dahulu.', 'Akun Belum Dipilih');
                return;
            }

            if (!dateVal) {
                e.preventDefault();
                $dateInput.addClass('is-invalid-field').focus();
                notifyQuick('Tanggal transaksi wajib diisi.', 'Tanggal Kosong');
                return;
            }

            if (!assetId) {
                e.preventDefault();
                $assetDisplay.addClass('is-invalid-field').focus();
                notifyQuick('Akun aset (Kas / Pool) wajib dipilih terlebih dahulu.', 'Akun Aset Belum Dipilih');
                return;
            }

            $amountInput.val(String(amt));
        });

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

        if (FLASH_STATUS && typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Berhasil',
                text: FLASH_STATUS,
                icon: 'success',
                confirmButtonColor: '#d97706'
            });
        }

        if (OLD_ASSET_ID) {
            $assetSelect.val(String(OLD_ASSET_ID));
        }
        syncDisplayFromSelect($assetSelect, $assetDisplay);
        applyType($typeInput.val() || 'expense', true);
    })(jQuery);
    </script>
</body>
</html>