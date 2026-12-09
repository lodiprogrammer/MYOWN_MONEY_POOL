@extends('layouts.app')

@section('content')
    <style>
        .clickable-card-btn {
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .clickable-card-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08);
        }
        .clickable-card-btn:focus {
            outline: 2px solid #0284c7;
            outline-offset: 2px;
        }
    </style>

    @php
        $assetList = $assetAccounts ?? array_merge($cashAccounts ?? [], $poolAccounts ?? []);
        $periodLabel = \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, 1)->translatedFormat('F Y');
        $endDateLabel = \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, 1)->endOfMonth()->translatedFormat('d M Y');

        $modalGroups = [
            'assets' => [
                'title' => 'Rincian Total Aset',
                'subtitle' => 'Penjumlahan saldo COA Kas & Pools s.d. ' . $endDateLabel,
                'total' => (int) ($totalAssetBalance ?? 0),
                'items' => $assetList,
            ],
            'cash' => [
                'title' => 'Rincian Total Kas',
                'subtitle' => 'Penjumlahan saldo COA Kas (1.01.xx) s.d. ' . $endDateLabel,
                'total' => (int) ($totalCashBalance ?? 0),
                'items' => $cashAccounts ?? [],
            ],
            'pools' => [
                'title' => 'Rincian Total Saldo Pools',
                'subtitle' => 'Penjumlahan saldo COA Pools (1.02.xx) s.d. ' . $endDateLabel,
                'total' => (int) ($totalPoolBalance ?? 0),
                'items' => $poolAccounts ?? [],
            ],
            'expenses' => [
                'title' => 'Rincian Pengeluaran (' . $periodLabel . ')',
                'subtitle' => 'Breakdown COA Expense bulan berjalan',
                'total' => (int) ($totalExpense ?? 0),
                'items' => array_map(function ($row) {
                    return [
                        'label' => $row['label'] ?? '-',
                        'balance' => (int) ($row['amount'] ?? 0),
                    ];
                }, $expenseBreakdown ?? []),
            ],
        ];
    @endphp

    {{-- Baris Tombol / Kartu Ringkasan (Klik salah satu -> Buka Modal) --}}
    <div class="row">
        <div class="col-md-4 mb-3">
            <div role="button"
                 tabindex="0"
                 class="stat-tile stat-tile-blue clickable-card-btn h-100"
                 data-toggle="modal"
                 data-target="#dashboardCoaModal"
                 data-modal-key="assets">
                <div class="d-flex align-items-center justify-content-between small font-weight-bold mb-1">
                    <span><i class="fa fa-university mr-1"></i>Total Aset</span>
                    <span><i class="fa fa-external-link"></i> Detail COA</span>
                </div>
                <div class="h5 font-weight-bold mb-1">
                    Rp {{ number_format($totalAssetBalance, 0, ',', '.') }}
                </div>
                <div class="small text-muted">Klik untuk lihat asal COA</div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div role="button"
                 tabindex="0"
                 class="stat-tile stat-tile-mint clickable-card-btn h-100"
                 data-toggle="modal"
                 data-target="#dashboardCoaModal"
                 data-modal-key="cash">
                <div class="d-flex align-items-center justify-content-between small font-weight-bold mb-1">
                    <span><i class="fa fa-money mr-1"></i>Total Kas</span>
                    <span><i class="fa fa-external-link"></i> Detail COA</span>
                </div>
                <div class="h5 font-weight-bold mb-1">
                    Rp {{ number_format($totalCashBalance, 0, ',', '.') }}
                </div>
                <div class="small text-muted">Klik untuk lihat asal COA Kas</div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div role="button"
                 tabindex="0"
                 class="stat-tile stat-tile-yellow clickable-card-btn h-100"
                 data-toggle="modal"
                 data-target="#dashboardCoaModal"
                 data-modal-key="pools">
                <div class="d-flex align-items-center justify-content-between small font-weight-bold mb-1">
                    <span><i class="fa fa-piggy-bank mr-1"></i>Total Saldo Pools</span>
                    <span><i class="fa fa-external-link"></i> Detail COA</span>
                </div>
                <div class="h5 font-weight-bold mb-1">
                    Rp {{ number_format($totalPoolBalance, 0, ',', '.') }}
                </div>
                <div class="small text-muted">Klik untuk lihat asal COA Pools</div>
            </div>
        </div>
    </div>

    {{-- Baris Ringkasan Bulanan --}}
    <div class="row">
        <div class="col-lg-6 mb-3">
            <div class="soft-card h-100">
                <div class="soft-card-header d-flex align-items-center justify-content-between">
                    <span class="font-weight-bold"><i class="fa fa-exchange mr-2 text-info"></i>Arus Kas ({{ $periodLabel }})</span>
                    <button type="button"
                            class="btn btn-sm btn-soft-yellow"
                            data-toggle="modal"
                            data-target="#dashboardCoaModal"
                            data-modal-key="expenses">
                        <i class="fa fa-list mr-1"></i>Detail Pengeluaran
                    </button>
                </div>
                <div class="soft-card-body small">
                    <div class="d-flex justify-content-between py-1 border-bottom" style="border-color:#f1f5f9 !important;">
                        <span class="text-muted">Pemasukan</span>
                        <strong class="text-success">Rp {{ number_format($totalIncome, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom" style="border-color:#f1f5f9 !important;">
                        <span class="text-muted">Pengeluaran</span>
                        <strong class="text-danger">Rp {{ number_format($totalExpense, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom" style="border-color:#f1f5f9 !important;">
                        <span class="text-muted">Alokasi Pool Bulan Ini</span>
                        <strong>Rp {{ number_format($totalPoolAllocation, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between pt-2">
                        <span class="font-weight-bold">Net Cashflow</span>
                        <strong class="{{ $netCashflow >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($netCashflow, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-3">
            <div class="soft-card h-100">
                <div class="soft-card-header d-flex align-items-center justify-content-between">
                    <span class="font-weight-bold"><i class="fa fa-shopping-bag mr-2 text-warning"></i>Pengeluaran per COA</span>
                    <span class="badge badge-pill px-3 py-1" style="background:#ffedd5; color:#d97706;">
                        Belanja: Rp {{ number_format($totalShopping, 0, ',', '.') }}
                    </span>
                </div>
                <div class="soft-card-body small">
                    @forelse ($expenseBreakdown as $exp)
                        <div class="d-flex justify-content-between py-1 border-bottom" style="border-color:#f1f5f9 !important;">
                            <span>{{ $exp['label'] }}</span>
                            <strong>Rp {{ number_format($exp['amount'], 0, ',', '.') }}</strong>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada pengeluaran tercatat pada {{ $periodLabel }}.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Rincian COA --}}
    <div class="modal fade" id="dashboardCoaModal" tabindex="-1" role="dialog" aria-labelledby="dashboardCoaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow" style="border-radius: 20px;">
                <div class="modal-header border-bottom" style="border-color: #f1f5f9 !important;">
                    <div>
                        <h6 class="modal-title font-weight-bold mb-0" id="dashboardCoaModalLabel">
                            <i class="fa fa-list-alt text-primary mr-2"></i><span id="modalCoaTitle">Rincian COA</span>
                        </h6>
                        <small class="text-muted" id="modalCoaSubtitle">-</small>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0 small">
                            <thead class="thead-light">
                                <tr>
                                    <th>COA</th>
                                    <th class="text-right">Nominal / Saldo</th>
                                    <th class="text-right">Persentase</th>
                                </tr>
                            </thead>
                            <tbody id="modalCoaBody"></tbody>
                            <tfoot>
                                <tr class="font-weight-bold" style="background:#fafaf9;">
                                    <td>Total</td>
                                    <td class="text-right" id="modalCoaTotal">Rp 0</td>
                                    <td class="text-right">100%</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="modal-footer border-top" style="border-color: #f1f5f9 !important;">
                    <a href="{{ route('general-ledger.index') }}" class="btn btn-sm btn-soft-blue">
                        <i class="fa fa-book mr-1"></i>Buka General Ledger
                    </a>
                    <button type="button" class="btn btn-sm btn-soft-yellow" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
    (function () {
        const MODAL_GROUPS = @json($modalGroups);
        const titleEl = document.getElementById('modalCoaTitle');
        const subtitleEl = document.getElementById('modalCoaSubtitle');
        const bodyEl = document.getElementById('modalCoaBody');
        const totalEl = document.getElementById('modalCoaTotal');
        const modalEl = document.getElementById('dashboardCoaModal');

        function formatRupiah(amount) {
            const num = Number(amount || 0);
            const sign = num < 0 ? '-' : '';
            return sign + 'Rp ' + Math.abs(num).toLocaleString('id-ID');
        }

        function escapeHtml(val) {
            if (val === null || val === undefined) return '';
            return String(val)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function renderModalByKey(key) {
            const data = MODAL_GROUPS[key];
            if (!data) return;

            titleEl.textContent = data.title || 'Rincian COA';
            subtitleEl.textContent = data.subtitle || '';
            totalEl.textContent = formatRupiah(data.total);

            const items = Array.isArray(data.items) ? data.items : [];
            const absTotal = Math.abs(Number(data.total || 0));

            if (!items.length) {
                bodyEl.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-3">Belum ada data COA pada kelompok ini.</td></tr>';
                return;
            }

            bodyEl.innerHTML = items.map((item) => {
                const val = Number(item.balance || 0);
                const pct = absTotal > 0 ? ((Math.abs(val) / absTotal) * 100).toFixed(1) + '%' : '0.0%';

                return '<tr>'
                    + '<td class="font-weight-semibold">' + escapeHtml(item.label) + '</td>'
                    + '<td class="text-right font-weight-bold text-nowrap">' + formatRupiah(val) + '</td>'
                    + '<td class="text-right text-muted text-nowrap">' + pct + '</td>'
                    + '</tr>';
            }).join('');
        }

        function openCoaModal(key) {
            renderModalByKey(key);

            if (window.jQuery && typeof window.jQuery(modalEl).modal === 'function') {
                window.jQuery(modalEl).modal('show');
                return;
            }

            // Fallback kalau $.fn.modal tidak tersedia
            if (modalEl) {
                modalEl.classList.add('show');
                modalEl.style.display = 'block';
                modalEl.removeAttribute('aria-hidden');
            }
        }

        function closeFallbackModal() {
            if (!modalEl) return;
            if (window.jQuery && typeof window.jQuery(modalEl).modal === 'function') {
                window.jQuery(modalEl).modal('hide');
            }
            modalEl.classList.remove('show');
            modalEl.style.display = 'none';
            modalEl.setAttribute('aria-hidden', 'true');
        }

        document.querySelectorAll('[data-modal-key]').forEach((el) => {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                openCoaModal(this.getAttribute('data-modal-key'));
            });

            el.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openCoaModal(this.getAttribute('data-modal-key'));
                }
            });
        });

        if (modalEl) {
            modalEl.querySelectorAll('[data-dismiss="modal"]').forEach((btn) => {
                btn.addEventListener('click', closeFallbackModal);
            });
            modalEl.addEventListener('click', function (e) {
                if (e.target === modalEl) {
                    closeFallbackModal();
                }
            });
        }
    })();
</script>
@endsection