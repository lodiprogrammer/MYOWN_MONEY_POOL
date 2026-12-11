<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title : 'Form Account Mutation' }} — MoneyPool</title>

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
        }

        .mp-main {
            max-width: 760px;
            margin: 14px auto 0;
            padding: 0 14px;
        }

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

        /* Font minimal 16px di mobile biar Safari iPhone 12 tidak auto-zoom */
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
            color: #475569;
        }

        .mp-input.is-invalid-field {
            border-color: #dc2626 !important;
            background: #fef2f2 !important;
        }

        .mp-detail-card {
            background: #fafaf9;
            border: 1px solid #e7e5e4;
            border-radius: 14px;
            padding: 12px;
            margin-bottom: 12px;
        }

        .mp-btn-add {
            border: 0;
            border-radius: 14px;
            padding: 8px 12px;
            font-size: 13px;
            font-weight: 700;
            background: #fef08a;
            color: #713f12;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .mp-btn-remove {
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 6px 10px;
            background: #fef2f2;
            color: #dc2626;
            font-size: 13px;
            cursor: pointer;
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

        .mp-balance-pill {
            font-size: 12px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #64748b;
            white-space: nowrap;
        }

        /* Bottom Sheet COA */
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
        }

        .mp-sheet.is-open {
            transform: translateY(0);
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

        .mp-coa-item:hover {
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

    <div class="mp-page">
        <header class="mp-hero">
            <div class="mp-hero-inner">
                <a href="{{ route('account-mutation.index') }}" class="mp-back-link">
                    <i class="fa fa-arrow-left"></i>
                    <span>{{ $editing ? 'Edit Mutasi' : 'Tambah Mutasi' }}</span>
                </a>
                <a href="{{ route('account-mutation.quick') }}" class="mp-quick-pill">
                    <i class="fa fa-bolt"></i>
                    <span>Quick Entry</span>
                </a>
            </div>
        </header>

        <main class="mp-main">
            @if ($errors->any())
                <div style="background:#fee2e2; color:#991b1b; padding:12px 14px; border-radius:14px; margin-bottom:12px; font-size:13px; font-weight:600;">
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

                    <div class="mp-grid-2">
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
                        <label for="note" class="mp-label">Catatan</label>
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
                        <button type="button" class="mp-btn-add" id="btn-add-row">
                            <i class="fa fa-plus"></i><span>Baris</span>
                        </button>
                    </div>

                    <div id="mutation-detail-cards"></div>

                    <div style="background:#fafaf9; border:1px solid #e7e5e4; border-radius:14px; padding:12px; margin-top:8px;">
                        <div class="mp-grid-2">
                            <div>
                                <label class="mp-label">Total Debit</label>
                                <input type="text" id="totaldebit" class="mp-input" style="text-align:right; font-weight:700;" value="0" readonly>
                            </div>
                            <div>
                                <label class="mp-label">Total Credit</label>
                                <input type="text" id="totalcredit" class="mp-input" style="text-align:right; font-weight:700;" value="0" readonly>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top:16px;">
                        <button type="submit" class="mp-btn-submit">
                            <i class="fa fa-save"></i> {{ $editing ? 'Simpan Perubahan' : 'Simpan Mutasi' }}
                        </button>
                    </div>
                </section>
            </form>
        </main>
    </div>

    <div id="coaPickerBackdrop" class="mp-backdrop"></div>
    <div id="coaPickerSheet" class="mp-sheet" role="dialog" aria-modal="true">
        <div style="width:40px;height:4px;border-radius:999px;background:#d6d3d1;margin:0 auto 10px;"></div>
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
            <h6 style="margin:0; font-size:16px; font-weight:700; color:#1e293b;">Pilih Akun COA</h6>
            <button type="button" id="btnCloseCoaPicker" class="mp-btn-remove" style="background:#f5f5f4; border-color:#e7e5e4; color:#334155;">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <input type="text" id="coaPickerSearch" class="mp-input" placeholder="Ketik kode atau nama akun COA..." autocomplete="off">
        <div id="coaPickerList" class="mp-coa-list"></div>
    </div>

    {{-- Bottom Navigation: Home, PIN, Logout --}}
    <nav class="mp-bottom-nav" aria-label="Bottom Navigation">
        <div class="mp-bottom-inner">
            <a href="{{ route('dashboard') }}" class="mp-nav-link">
                <i class="fa fa-home"></i>
                <span>Home</span>
            </a>

            <a href="{{ route('account-mutation.quick') }}" class="mp-nav-link">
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
        const COA_ITEMS = {!! json_encode($coaList) !!};
        const INITIAL_ROWS = {!! json_encode($initialRows) !!};
        const $container = $('#mutation-detail-cards');

        let $activeCardForCoa = null;

        function notifyForm(message, title = 'Data Belum Lengkap') {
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

        function toInt(val) {
            const digits = String(val || '').replace(/\D/g, '');
            return digits ? (parseInt(digits, 10) || 0) : 0;
        }

        function formatDot(val) {
            return toInt(val).toLocaleString('id-ID');
        }

        function escapeAttr(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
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
                return `<button type="button" class="mp-coa-item" data-id="${escapeAttr(c.id)}">
                    <strong>${escapeAttr(c.number)}</strong> — ${escapeAttr(c.name)}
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
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                        <span style="font-size:13px; font-weight:700; color:#92400e;">Baris #<span class="row-index">${idx + 1}</span></span>
                        <button type="button" class="mp-btn-remove btn-remove-row" title="Hapus baris">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>

                    <div class="mp-grid-2">
                        <div class="mp-group">
                            <label class="mp-label">Kode COA</label>
                            <input type="text" class="mp-input row-number" value="${escapeAttr(codeVal)}" readonly>
                        </div>
                        <div class="mp-group">
                            <label class="mp-label">Akun COA *</label>
                            <input type="text" class="mp-input row-coa-display row-coa-picker-btn"
                                placeholder="Tap pilih COA..." value="${escapeAttr(displayLabel)}" readonly>
                            <select name="details[${idx}][coa_id]" style="display:none;" class="row-coa">
                                ${buildCoaOptions(data.coa_id || '')}
                            </select>
                        </div>
                    </div>

                    <div class="mp-group">
                        <label class="mp-label">Keterangan</label>
                        <input type="text" name="details[${idx}][description]" class="mp-input row-desc"
                            placeholder="Keterangan baris" value="${escapeAttr(data.description || '')}">
                    </div>

                    <div class="mp-grid-2" style="margin-bottom:0;">
                        <div class="mp-group" style="margin-bottom:0;">
                            <label class="mp-label">Debit (Rp)</label>
                            <input type="text" name="details[${idx}][debit]" class="mp-input row-debit"
                                style="text-align:right;" inputmode="numeric" pattern="[0-9.]*"
                                value="${escapeAttr(formatDot(data.debit ?? 0))}">
                        </div>
                        <div class="mp-group" style="margin-bottom:0;">
                            <label class="mp-label">Credit (Rp)</label>
                            <input type="text" name="details[${idx}][credit]" class="mp-input row-credit"
                                style="text-align:right;" inputmode="numeric" pattern="[0-9.]*"
                                value="${escapeAttr(formatDot(data.credit ?? 0))}">
                        </div>
                    </div>
                </div>
            `;

            $container.append(cardHtml);
            recalcTotals();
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

            $container.find('.mp-detail-card').each(function () {
                totalDebit += toInt($(this).find('.row-debit').val());
                totalCredit += toInt($(this).find('.row-credit').val());
            });

            $('#totaldebit').val(formatDot(totalDebit));
            $('#totalcredit').val(formatDot(totalCredit));

            const diff = Math.abs(totalDebit - totalCredit);
            const $ind = $('#balance-indicator');
            if (totalDebit === 0 && totalCredit === 0) {
                $ind.attr('style', 'background:#f1f5f9; color:#64748b;').text('Selisih: Rp0');
            } else if (diff === 0) {
                $ind.attr('style', 'background:#d1fae5; color:#065f46;').text('Balanced');
            } else {
                $ind.attr('style', 'background:#fee2e2; color:#dc2626;').text('Selisih: Rp' + formatDot(diff));
            }
        }

        $('#btn-add-row').on('click', function () {
            addDetailCard({ debit: 0, credit: 0 });
        });

        $container.on('input', '.row-debit, .row-credit', function () {
            $(this).removeClass('is-invalid-field');
            $(this).val(formatDot($(this).val()));
            recalcTotals();
        });

        $container.on('click', '.btn-remove-row', function () {
            if ($container.find('.mp-detail-card').length <= 2) {
                notifyForm('Minimal harus ada 2 baris jurnal (Debit & Credit).', 'Baris Minimal');
                return;
            }
            $(this).closest('.mp-detail-card').remove();
            reindexCards();
            recalcTotals();
        });

        $('#date').on('change input', function () {
            $(this).removeClass('is-invalid-field');
        });

        $('#form-account-mutation').on('submit', function (e) {
            $('#date').removeClass('is-invalid-field');
            $container.find('.row-coa-display, .row-debit, .row-credit').removeClass('is-invalid-field');
            recalcTotals();

            const dateVal = String($('#date').val() || '').trim();
            if (!dateVal) {
                e.preventDefault();
                $('#date').addClass('is-invalid-field').focus();
                notifyForm('Tanggal mutasi wajib diisi.', 'Tanggal Kosong');
                return;
            }

            const $cards = $container.find('.mp-detail-card');
            if ($cards.length < 2) {
                e.preventDefault();
                notifyForm('Minimal harus ada 2 baris rincian jurnal.', 'Rincian Kurang');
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
                notifyForm('Akun COA wajib dipilih pada setiap baris jurnal.', 'Akun COA Belum Dipilih');
                return;
            }

            if (hasBothDebitCredit) {
                e.preventDefault();
                if (firstInvalid) firstInvalid.focus();
                notifyForm('Pada satu baris, isi salah satu saja antara Debit atau Credit.', 'Input Ganda');
                return;
            }

            if (hasZeroAmount) {
                e.preventDefault();
                if (firstInvalid) firstInvalid.focus();
                notifyForm('Nominal Debit atau Credit wajib lebih dari Rp0.', 'Nominal Kosong');
                return;
            }

            const status = $('#status').val();
            const totalDebit = toInt($('#totaldebit').val());
            const totalCredit = toInt($('#totalcredit').val());

            if (status === 'posted' && (totalDebit <= 0 || totalDebit !== totalCredit)) {
                e.preventDefault();
                notifyForm('Untuk status Posted, Total Debit dan Credit harus lebih dari Rp0 dan seimbang.', 'Belum Balance');
                return;
            }

            $container.find('.row-debit, .row-credit').each(function () {
                $(this).val(String(toInt($(this).val())));
            });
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

        if (Array.isArray(INITIAL_ROWS) && INITIAL_ROWS.length > 0) {
            INITIAL_ROWS.forEach(function (r) {
                addDetailCard(r);
            });
        } else {
            addDetailCard({ debit: 0, credit: 0 });
            addDetailCard({ debit: 0, credit: 0 });
        }
    })(jQuery);
    </script>
</body>
</html>