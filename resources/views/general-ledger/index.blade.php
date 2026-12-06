@extends('layouts.app')

@section('content')
    <div class="soft-card">
        <div class="soft-card-header">
            <h6 class="font-weight-bold mb-0"><i class="fa fa-book mr-2 text-info"></i>Filter General Ledger</h6>
            <small class="text-muted">Pilih periode &amp; akun COA untuk mencetak buku besar</small>
        </div>

        <div class="soft-card-body">
            <div class="form-group row">
                <label class="col-md-2 col-form-label small font-weight-bold">Periode</label>
                <div class="col-md-4 d-flex align-items-center mb-2 mb-md-0">
                    <select class="form-control form-control-sm mr-2" style="border-radius: 12px;" name="filtermonth" id="filtermonth">
                        <option value="">Semua Bulan</option>
                        <option value="01" {{ $defaultMonth === '01' ? 'selected' : '' }}>January</option>
                        <option value="02" {{ $defaultMonth === '02' ? 'selected' : '' }}>February</option>
                        <option value="03" {{ $defaultMonth === '03' ? 'selected' : '' }}>March</option>
                        <option value="04" {{ $defaultMonth === '04' ? 'selected' : '' }}>April</option>
                        <option value="05" {{ $defaultMonth === '05' ? 'selected' : '' }}>May</option>
                        <option value="06" {{ $defaultMonth === '06' ? 'selected' : '' }}>June</option>
                        <option value="07" {{ $defaultMonth === '07' ? 'selected' : '' }}>July</option>
                        <option value="08" {{ $defaultMonth === '08' ? 'selected' : '' }}>August</option>
                        <option value="09" {{ $defaultMonth === '09' ? 'selected' : '' }}>September</option>
                        <option value="10" {{ $defaultMonth === '10' ? 'selected' : '' }}>October</option>
                        <option value="11" {{ $defaultMonth === '11' ? 'selected' : '' }}>November</option>
                        <option value="12" {{ $defaultMonth === '12' ? 'selected' : '' }}>December</option>
                    </select>
                    <input type="number" class="form-control form-control-sm" style="border-radius: 12px; max-width: 110px;"
                        name="filteryear" id="filteryear" placeholder="YYYY" min="1900" max="2100" value="{{ $defaultYear }}">
                </div>

                <label class="col-md-2 col-form-label small font-weight-bold">Filter Accounts</label>
                <div class="col-md-4">
                    <div class="mb-2" id="selectedAccountsContainer" style="display: none;">
                        <div class="d-flex flex-wrap" id="selectedAccounts"></div>
                        <button type="button" class="btn btn-sm btn-light border mt-1" style="border-radius: 10px;" id="clearAllAccounts">
                            <i class="fa fa-times mr-1"></i>Clear All
                        </button>
                    </div>
                    <input type="hidden" id="textfilterids" name="textfilterids">
                    <select class="form-control form-control-sm" style="border-radius: 12px;" name="textfilter" id="textfilter" multiple size="5">
                        @foreach ($coas as $coa)
                            <option value="{{ $coa->id }}" data-label="{{ $coa->number }} — {{ $coa->name }}">
                                {{ $coa->number }} — {{ $coa->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">Pilih 1 atau beberapa akun COA (kosongkan jika ingin semua akun).</small>
                </div>
            </div>

            <div class="form-group row mt-3 mb-0">
                <div class="offset-md-2 col-md-10">
                    <button type="button" class="btn btn-sm btn-soft-blue" name="btn-print" id="btn-print">
                        <i class="fa fa-print mr-1"></i>Print General Ledger
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
(function ($) {
    const $select = $('#textfilter');
    const $container = $('#selectedAccountsContainer');
    const $tagsBox = $('#selectedAccounts');
    const $hiddenIds = $('#textfilterids');

    function syncSelectedTags() {
        const selected = [];
        $select.find('option:selected').each(function () {
            selected.push({
                id: $(this).val(),
                label: $(this).data('label') || $(this).text().trim()
            });
        });

        $hiddenIds.val(selected.map((s) => s.id).join(','));

        if (!selected.length) {
            $container.hide();
            $tagsBox.empty();
            return;
        }

        $container.show();
        $tagsBox.html(selected.map((s) =>
            `<span class="badge badge-pill px-2 py-1 mr-1 mb-1" style="background:#ffedd5;color:#d97706;">${s.label}</span>`
        ).join(''));
    }

    $select.on('change', syncSelectedTags);

    $('#clearAllAccounts').on('click', function () {
        $select.find('option').prop('selected', false);
        syncSelectedTags();
    });

    $('#btn-print').on('click', function () {
        const params = new URLSearchParams({
            month: $('#filtermonth').val() || '',
            year: $('#filteryear').val() || '',
            accounts: $('#textfilterids').val() || ''
        });
        window.open("{{ route('general-ledger.print') }}?" + params.toString(), '_blank');
    });
})(jQuery);
</script>
@endsection