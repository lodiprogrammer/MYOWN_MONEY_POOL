@extends('layouts.app')

@section('style')
<style>
    .quick-shell {
        max-width: 480px;
        margin: 0 auto;
    }

    .quick-card {
        background: #fafaf9;
        border: 1px solid #e7e5e4;
        border-radius: 24px;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .quick-header {
        background: #ffffff;
        padding: 18px 20px 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    .quick-handle {
        width: 38px;
        height: 4px;
        border-radius: 999px;
        background: #cbd5e1;
        margin: 0 auto 12px;
    }

    .quick-body {
        padding: 18px 20px 22px;
    }

    .type-segmented {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        background: #f1f5f9;
        padding: 5px;
        border-radius: 16px;
        margin-bottom: 16px;
    }

    .type-seg-btn {
        border: 0;
        border-radius: 12px;
        padding: 10px 12px;
        font-size: 0.92rem;
        font-weight: 700;
        background: transparent;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .type-seg-btn.is-active-expense {
        background: #d1fae5;
        color: #065f46;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.18);
    }

    .type-seg-btn.is-active-income {
        background: #fef08a;
        color: #713f12;
        box-shadow: 0 2px 8px rgba(234, 179, 8, 0.2);
    }

    .quick-field-box {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 10px 14px;
        margin-bottom: 12px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .quick-field-box:focus-within {
        border-color: #0f766e;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1);
    }

    .quick-field-box.is-invalid-box {
        border-color: #dc2626 !important;
        background: #fef2f2;
    }

    .quick-field-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        color: #64748b;
        margin-bottom: 2px;
    }

    /* Minimal 16px agar iOS Safari (iPhone 13) tidak auto-zoom */
    .quick-input,
    .quick-select,
    .quick-textarea {
        width: 100%;
        border: 0;
        background: transparent;
        padding: 2px 0;
        font-size: 16px;
        line-height: 1.35;
        color: #0f172a;
        outline: none;
    }

    .quick-amount-row {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .quick-amount-prefix {
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f766e;
    }

    .quick-amount-input {
        font-size: 1.35rem;
        font-weight: 800;
        color: #0f172a;
    }

    .quick-submit-btn {
        width: 100%;
        border: 0;
        border-radius: 16px;
        padding: 14px 18px;
        font-size: 1rem;
        font-weight: 700;
        background: #14532d;
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(20, 83, 45, 0.24);
        cursor: pointer;
        transition: transform 0.12s ease, opacity 0.15s ease;
    }

    .quick-submit-btn:active {
        transform: scale(0.99);
    }
</style>
@endsection

@section('content')
    <div class="quick-shell">
        <div class="d-flex align-items-center justify-content-between mb-2 px-1">
            <a href="{{ route('account-mutation.index') }}" class="small font-weight-semibold text-muted">
                <i class="fa fa-arrow-left mr-1"></i>Daftar Mutasi
            </a>
            <a href="{{ route('account-mutation.create') }}" class="small font-weight-bold text-primary">
                Mode Jurnal Lengkap <i class="fa fa-external-link ml-1"></i>
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger border-0 small mb-3" style="border-radius: 14px;">
                <i class="fa fa-exclamation-triangle mr-1"></i>{{ $errors->first() }}
            </div>
        @endif

        <div class="quick-card">
            <div class="quick-header">
                <div class="quick-handle"></div>
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <h5 class="font-weight-bold mb-1" style="color:#0f172a;">A little entry.</h5>
                        <div class="small text-muted">Input cepat mutasi harian — otomatis jadi jurnal balanced.</div>
                    </div>
                    <button type="button" id="btn-close-quick" class="btn btn-sm btn-light border"
                        style="border-radius: 12px;" title="Kembali">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            </div>

            <form id="quick-entry-form" method="POST" action="{{ route('account-mutation.quick.store') }}" novalidate>
                @csrf
                <input type="hidden" name="entry_type" id="entry_type" value="{{ old('entry_type', 'expense') }}">

                <div class="quick-body">
                    {{-- Toggle Expense / Income --}}
                    <div class="type-segmented" role="tablist">
                        <button type="button" class="type-seg-btn" data-type="expense" id="btn-type-expense">
                            &#8599; Expense
                        </button>
                        <button type="button" class="type-seg-btn" data-type="income" id="btn-type-income">
                            &#8601; Income
                        </button>
                    </div>

                    {{-- Amount (Auto format ribuan) --}}
                    <div class="quick-field-box" id="box-amount">
                        <label for="quick-amount" class="quick-field-label">Amount (Rp) *</label>
                        <div class="quick-amount-row">
                            <span class="quick-amount-prefix">Rp</span>
                            <input type="text"
                                name="amount"
                                id="quick-amount"
                                class="quick-input quick-amount-input"
                                inputmode="numeric"
                                pattern="[0-9.]*"
                                autocomplete="off"
                                placeholder="0"
                                value="{{ old('amount', '') }}">
                        </div>
                    </div>

                    {{-- What was it for? --}}
                    <div class="quick-field-box" id="box-description">
                        <label for="quick-description" class="quick-field-label">What was it for? *</label>
                        <input type="text"
                            name="description"
                            id="quick-description"
                            class="quick-input"
                            autocomplete="off"
                            placeholder="Contoh: Beli galon / makan siang / gaji"
                            value="{{ old('description', '') }}">
                    </div>

                    {{-- Category (Akun Beban / Pendapatan) --}}
                    <div class="quick-field-box" id="box-category">
                        <label for="quick-category" class="quick-field-label" id="label-category">Category (Akun Pengeluaran) *</label>
                        <select name="category_coa_id" id="quick-category" class="quick-select">
                            <option value="">-- Pilih Kategori Akun --</option>
                        </select>
                    </div>

                    {{-- Date --}}
                    <div class="quick-field-box" id="box-date">
                        <label for="quick-date" class="quick-field-label">Date *</label>
                        <input type="date"
                            name="date"
                            id="quick-date"
                            class="quick-input"
                            value="{{ old('date', date('Y-m-d')) }}">
                    </div>

                    {{-- Asset / Payment Method (Kas & Pools) --}}
                    <div class="quick-field-box" id="box-asset">
                        <label for="quick-asset" class="quick-field-label" id="label-asset">Dari Aset (Kas / Pools) *</label>
                        <select name="asset_coa_id" id="quick-asset" class="quick-select">
                            <option value="">-- Pilih Akun Kas / Pool --</option>
                            @foreach ($assetCoas as $a)
                                <option value="{{ $a->id }}" {{ (string) old('asset_coa_id') === (string) $a->id ? 'selected' : '' }}>
                                    {{ $a->number }} — {{ $a->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Note (optional) --}}
                    <div class="quick-field-box" id="box-note">
                        <label for="quick-note" class="quick-field-label">Note (optional)</label>
                        <textarea name="note"
                            id="quick-note"
                            rows="2"
                            class="quick-textarea"
                            placeholder="Catatan tambahan (opsional)">{{ old('note', '') }}</textarea>
                    </div>

                    <button type="submit" class="quick-submit-btn mt-2">
                        <i class="fa fa-check-circle mr-1"></i>Save transaction
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
<script>
(function ($) {
    const EXPENSE_COAS = @json($expenseCoas);
    const INCOME_COAS = @json($incomeCoas);
    const OLD_CATEGORY_ID = @json(old('category_coa_id', ''));

    const $typeInput = $('#entry_type');
    const $amountInput = $('#quick-amount');
    const $descInput = $('#quick-description');
    const $catSelect = $('#quick-category');
    const $assetSelect = $('#quick-asset');
    const $dateInput = $('#quick-date');

    function notifyQuick(message, title = 'Data Belum Lengkap') {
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

    function applyTypeState(type, preserveCategory) {
        const isIncome = type === 'income';
        $typeInput.val(isIncome ? 'income' : 'expense');

        $('#btn-type-expense').toggleClass('is-active-expense', !isIncome);
        $('#btn-type-income').toggleClass('is-active-income', isIncome);

        $('#label-category').text(isIncome ? 'Category (Akun Pemasukan) *' : 'Category (Akun Pengeluaran) *');
        $('#label-asset').text(isIncome ? 'Masuk ke Aset (Kas / Pools) *' : 'Dari Aset (Kas / Pools) *');

        const list = isIncome ? INCOME_COAS : EXPENSE_COAS;
        const currentVal = preserveCategory ? String($catSelect.val() || OLD_CATEGORY_ID || '') : '';

        let html = '<option value="">-- Pilih Kategori Akun --</option>';
        list.forEach(function (c) {
            const sel = String(c.id) === currentVal ? ' selected' : '';
            html += `<option value="${c.id}"${sel}>${c.number} — ${c.name}</option>`;
        });
        $catSelect.html(html);
    }

    $('#btn-type-expense').on('click', function () {
        applyTypeState('expense', false);
    });

    $('#btn-type-income').on('click', function () {
        applyTypeState('income', false);
    });

    // Auto-format ribuan saat mengetik nominal di HP / desktop
    $amountInput.on('input', function () {
        $('#box-amount').removeClass('is-invalid-box');
        const formatted = formatDotThousands($(this).val());
        $(this).val(formatted);
    });

    if ($amountInput.val()) {
        $amountInput.val(formatDotThousands($amountInput.val()));
    }

    $('#quick-description, #quick-category, #quick-asset, #quick-date').on('input change', function () {
        $(this).closest('.quick-field-box').removeClass('is-invalid-box');
    });

    $('#btn-close-quick').on('click', function () {
        window.location.href = "{{ route('account-mutation.index') }}";
    });

    $('#quick-entry-form').on('submit', function (e) {
        $('.quick-field-box').removeClass('is-invalid-box');

        const amt = parseInt(digitsOnly($amountInput.val()), 10) || 0;
        const desc = String($descInput.val() || '').trim();
        const catId = String($catSelect.val() || '').trim();
        const assetId = String($assetSelect.val() || '').trim();
        const dateVal = String($dateInput.val() || '').trim();

        if (amt <= 0) {
            e.preventDefault();
            $('#box-amount').addClass('is-invalid-box');
            $amountInput.focus();
            notifyQuick('Nominal transaksi (Amount) wajib diisi lebih dari Rp0.', 'Nominal Kosong');
            return;
        }

        if (!desc) {
            e.preventDefault();
            $('#box-description').addClass('is-invalid-box');
            $descInput.focus();
            notifyQuick('Keterangan ("What was it for?") wajib diisi.', 'Keterangan Kosong');
            return;
        }

        if (!catId) {
            e.preventDefault();
            $('#box-category').addClass('is-invalid-box');
            $catSelect.focus();
            notifyQuick('Kategori akun wajib dipilih terlebih dahulu.', 'Kategori Belum Dipilih');
            return;
        }

        if (!dateVal) {
            e.preventDefault();
            $('#box-date').addClass('is-invalid-box');
            $dateInput.focus();
            notifyQuick('Tanggal transaksi wajib diisi.', 'Tanggal Kosong');
            return;
        }

        if (!assetId) {
            e.preventDefault();
            $('#box-asset').addClass('is-invalid-box');
            $assetSelect.focus();
            notifyQuick('Akun aset (Kas / Pools) wajib dipilih terlebih dahulu.', 'Akun Aset Belum Dipilih');
            return;
        }

        // Kirim angka bersih tanpa titik agar validasi integer Laravel mulus
        $amountInput.val(String(amt));
    });

    applyTypeState($typeInput.val() || 'expense', true);
})(jQuery);
</script>
@endsection