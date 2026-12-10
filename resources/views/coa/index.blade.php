@extends('layouts.app')

@section('content')
    @if (session('status'))
        <div class="alert alert-success border-0 shadow-sm small mb-3" style="border-radius: 14px;">
            <i class="fa fa-check-circle mr-1"></i>{{ session('status') }}
        </div>
    @endif

    <div class="soft-card">
        <div class="soft-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h6 class="font-weight-bold mb-0">Daftar Chart of Accounts (COA)</h6>
                <small class="text-muted">Kas, Money Pools, Pemasukan &amp; Pengeluaran — Grup house1</small>
            </div>
            <a href="{{ route('coa.create') }}" class="btn btn-sm btn-soft-yellow">
                <i class="fa fa-plus mr-1"></i>Tambah COA
            </a>
        </div>

        <div class="soft-card-body">
            {{-- Filter --}}
            <form id="coa-filter-form" class="row mb-3" onsubmit="return false;">
                <div class="col-md-5 mb-2">
                    <input type="text" name="search" id="filter-search" class="form-control form-control-sm"
                        style="border-radius: 12px;" placeholder="Cari nomor atau nama akun..."
                        value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-4 mb-2">
                    <select name="type" id="filter-type" class="form-control form-control-sm" style="border-radius: 12px;">
                        <option value="">-- Semua Tipe --</option>
                        @foreach (['asset' => 'Asset', 'liability' => 'Liability', 'equity' => 'Equity', 'income' => 'Income', 'expense' => 'Expense'] as $val => $label)
                            <option value="{{ $val }}" {{ ($filters['type'] ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2 d-flex">
                    <button type="button" id="btn-filter" class="btn btn-sm btn-soft-blue mr-2">
                        <i class="fa fa-filter mr-1"></i>Filter
                    </button>
                    <button type="button" id="btn-reset" class="btn btn-sm btn-light border" style="border-radius: 12px;">Reset</button>
                </div>
            </form>


            <div class="table-responsive" style="position: relative;">

                {{-- SKELETON AWAL — tampil sebelum DataTables load --}}
                <div id="coa-skeleton-init" class="dt-skeleton-overlay is-active">
                    @for ($i = 0; $i < 10; $i++)
                        <div class="dt-skeleton-row">
                            <div><div class="dt-skeleton-block is-code"></div></div>
                            <div>
                                <div class="dt-skeleton-block is-name"></div>
                                <div class="dt-skeleton-block is-subname"></div>
                            </div>
                            <div><div class="dt-skeleton-block is-pill"></div></div>
                            <div><div class="dt-skeleton-block is-pill"></div></div>
                            <div>
                                <div class="dt-skeleton-block is-user"></div>
                                <div class="dt-skeleton-block is-time"></div>
                            </div>
                            <div>
                                <div class="dt-skeleton-block is-user"></div>
                                <div class="dt-skeleton-block is-time"></div>
                            </div>
                            <div class="dt-skeleton-actions">
                                <div class="dt-skeleton-block is-action-btn"></div>
                                <div class="dt-skeleton-block is-action-btn"></div>
                                <div class="dt-skeleton-block is-action-btn"></div>
                            </div>
                        </div>
                    @endfor
                </div>

                <table id="coa-table" class="table table-hover align-middle mb-0 small" style="width:100%;">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Akun</th>
                            <th>Tipe</th>
                            <th>Status</th>
                            <th>Dibuat Oleh</th>
                            <th>Terakhir Update</th>
                            <th class="text-right" style="min-width: 175px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>            
        </div>
    </div>

    {{-- Modal History COA --}}
    <div class="modal fade" id="coaHistoryModal" tabindex="-1" role="dialog" aria-labelledby="coaHistoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow" style="border-radius: 20px;">
                <div class="modal-header border-bottom" style="border-color: #f1f5f9 !important;">
                    <div>
                        <h6 class="modal-title font-weight-bold mb-0" id="coaHistoryModalLabel">
                            <i class="fa fa-history text-warning mr-2"></i>Riwayat Perubahan COA
                        </h6>
                        <small class="text-muted" id="historyCoaSubtitle">-</small>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="coaHistoryBody">
                    <p class="text-muted small mb-0">Memuat riwayat...</p>
                </div>
                <div class="modal-footer border-top" style="border-color: #f1f5f9 !important;">
                    <button type="button" class="btn btn-sm btn-light border" style="border-radius: 12px;" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('style')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    <style>
        #coa-table_wrapper .dataTables_length select,
        #coa-table_wrapper .dataTables_filter input {
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        #coa-table_wrapper .dataTables_filter input:focus,
        #coa-table_wrapper .dataTables_length select:focus {
            outline: none;
            border-color: #fbbf24;
            box-shadow: 0 0 0 2px #fef3c7;
        }
        #coa-table_wrapper .dataTables_info,
        #coa-table_wrapper .dataTables_length,
        #coa-table_wrapper .dataTables_filter {
            font-size: .875rem;
            color: #475569;
        }
        #coa-table_wrapper .dataTables_filter {
            display: none;
        }
        #coa-table tbody td {
            vertical-align: middle;
        }
    </style>
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

    <script>
        (function () {
            const table = $('#coa-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                order: [[0, 'asc']],
                ajax: {
                    url: "{{ route('coa.data') }}",
                    type: 'GET',
                    data: function (d) {
                        d.search_value = $('#filter-search').val();
                        d.type = $('#filter-type').val();
                    }
                },
                columns: [
                    { data: 'number', name: 'number' },
                    { data: 'name', name: 'name' },
                    { data: 'type', name: 'type' },
                    { data: 'is_active', name: 'is_active' },
                    { data: 'creator_info', name: 'creator.name', orderable: false, searchable: false },
                    { data: 'updater_info', name: 'updater.name', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right' },
                ],
                language: {
                    emptyTable: 'Belum ada data COA.',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ akun',
                    infoEmpty: 'Tidak ada data',
                    infoFiltered: '(difilter dari _MAX_ total)',
                    lengthMenu: 'Tampilkan _MENU_ baris',
                    paginate: {
                        previous: '&laquo;',
                        next: '&raquo;'
                    }
                }
            });

            // ============================================================
            // SKELETON LOADING
            // ============================================================
            const $wrapper = $('#coa-table_wrapper');

            const $skeleton = $('<div class="dt-skeleton-overlay"></div>');
            $wrapper.append($skeleton);

            function buildSkeletonRows(count) {
                let html = '';
                for (let i = 0; i < count; i++) {
                    html += '<div class="dt-skeleton-row">'
                        // Kolom 1: Kode
                        + '  <div><div class="dt-skeleton-block is-code"></div></div>'
                        // Kolom 2: Nama Akun (judul + subjudul)
                        + '  <div>'
                        + '    <div class="dt-skeleton-block is-name"></div>'
                        + '    <div class="dt-skeleton-block is-subname"></div>'
                        + '  </div>'
                        // Kolom 3: Tipe (pill)
                        + '  <div><div class="dt-skeleton-block is-pill"></div></div>'
                        // Kolom 4: Status (pill)
                        + '  <div><div class="dt-skeleton-block is-pill"></div></div>'
                        // Kolom 5: Dibuat Oleh (user + waktu)
                        + '  <div>'
                        + '    <div class="dt-skeleton-block is-user"></div>'
                        + '    <div class="dt-skeleton-block is-time"></div>'
                        + '  </div>'
                        // Kolom 6: Terakhir Update (user + waktu)
                        + '  <div>'
                        + '    <div class="dt-skeleton-block is-user"></div>'
                        + '    <div class="dt-skeleton-block is-time"></div>'
                        + '  </div>'
                        // Kolom 7: Aksi (3 tombol)
                        + '  <div class="dt-skeleton-actions">'
                        + '    <div class="dt-skeleton-block is-action-btn"></div>'
                        + '    <div class="dt-skeleton-block is-action-btn"></div>'
                        + '    <div class="dt-skeleton-block is-action-btn"></div>'
                        + '  </div>'
                        + '</div>';
                }
                return html;
            }

            $('#coa-table').on('preXhr.dt', function () {
                const rows = table.page.len() || 10;
                $skeleton.html(buildSkeletonRows(Math.min(rows, 10))).addClass('is-active');
                window._skeletonShownAt = Date.now();
            });

            $('#coa-table').on('xhr.dt', function () {
                const elapsed = Date.now() - (window._skeletonShownAt || 0);
                const minVisible = 300; // ms
                const delay = Math.max(0, minVisible - elapsed);

                setTimeout(function () {
                    $skeleton.removeClass('is-active');
                    const $initSkel = $('#coa-skeleton-init');
                    if ($initSkel.length) {
                        $initSkel.fadeOut(150, function () { $(this).remove(); });
                    }
                }, delay + 100);
            });

            // ============================================================
            // FILTER
            // ============================================================
            $('#btn-filter').on('click', function () {
                table.ajax.reload();
            });

            $('#filter-search').on('keypress', function (e) {
                if (e.which === 13) {
                    e.preventDefault();
                    table.ajax.reload();
                }
            });

            $('#filter-type').on('change', function () {
                table.ajax.reload();
            });

            $('#btn-reset').on('click', function () {
                $('#filter-search').val('');
                $('#filter-type').val('');
                table.ajax.reload();
            });

            // ============================================================
            // MODAL HISTORY
            // ============================================================
            $('#coa-table tbody').on('click', '.btn-history', function () {
                const coaId = $(this).data('coa-id');
                const number = $(this).data('coa-number');
                const name = $(this).data('coa-name');

                $('#historyCoaSubtitle').text(number + ' — ' + name);
                $('#coaHistoryBody').html('<p class="text-muted small mb-0"><i class="fa fa-spinner fa-spin mr-1"></i>Memuat riwayat...</p>');

                $.get("{{ url('coa') }}/" + coaId + "/logs", function (logs) {
                    if (!Array.isArray(logs) || !logs.length) {
                        $('#coaHistoryBody').html('<p class="text-muted small mb-0">Belum ada log perubahan tercatat untuk akun ini.</p>');
                        return;
                    }
                    $('#coaHistoryBody').html(renderLogs(logs));
                }).fail(function () {
                    $('#coaHistoryBody').html('<p class="text-danger small mb-0">Gagal memuat riwayat.</p>');
                });
            });

            function escapeHtml(str) {
                if (str === null || str === undefined) return '-';
                return String(str)
                    .replace(/&/g, '&amp;').replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            }

            function formatVal(val) {
                if (val === null || val === undefined || val === '') return '<span class="text-muted font-italic">kosong</span>';
                if (typeof val === 'boolean') return val ? 'Ya (Aktif)' : 'Tidak (Nonaktif)';
                return escapeHtml(val);
            }

            function renderLogs(logs) {
                return logs.map(function (log) {
                    const isCreate = log.action === 'created';
                    const isDelete = log.action === 'deleted';
                    const badgeStyle = isCreate
                        ? 'background:#d1fae5;color:#059669;'
                        : (isDelete ? 'background:#fee2e2;color:#dc2626;' : 'background:#ffedd5;color:#d97706;');
                    const actionLabel = isCreate ? 'DIBUAT' : (isDelete ? 'DIHAPUS' : 'DIUPDATE');

                    let changesHtml = '';
                    if (!isCreate && log.changes && typeof log.changes === 'object') {
                        const rows = Object.entries(log.changes).map(function (entry) {
                            const field = entry[0], diff = entry[1];
                            return '<li class="mb-1"><strong>' + escapeHtml(field) + '</strong>: '
                                + '<span class="text-danger">' + formatVal(diff.old) + '</span>'
                                + ' <i class="fa fa-long-arrow-right mx-1 text-muted"></i> '
                                + '<span class="text-success font-weight-semibold">' + formatVal(diff.new) + '</span></li>';
                        }).join('');
                        if (rows) {
                            changesHtml = '<ul class="list-unstyled small mb-0 mt-2 pl-2 border-left" style="border-color:#e2e8f0 !important;">' + rows + '</ul>';
                        }
                    }

                    return '<div class="p-3 mb-2" style="background:#fafaf9;border-radius:14px;border:1px solid #f1f5f9;">'
                        + '<div class="d-flex flex-wrap align-items-center justify-content-between">'
                        + '  <div>'
                        + '    <span class="badge badge-pill px-2 py-1 mr-2" style="' + badgeStyle + '">' + actionLabel + '</span>'
                        + '    <strong class="small">' + escapeHtml(log.user_name) + '</strong>'
                        + (log.user_username ? ' <span class="text-muted small">(@' + escapeHtml(log.user_username) + ')</span>' : '')
                        + '  </div>'
                        + '  <span class="text-muted small"><i class="fa fa-clock-o mr-1"></i>' + escapeHtml(log.time) + '</span>'
                        + '</div>'
                        + changesHtml
                        + '</div>';
                }).join('');
            }
        })();

        document.addEventListener('submit', async function (e) {
                const form = e.target.closest('.form-delete-coa');
                if (!form) return;

                e.preventDefault();

                const coaLabel = form.getAttribute('data-coa-label') || 'COA ini';

                if (typeof window.swConfirm === 'function') {
                    const result = await window.swConfirm({
                        title: 'Hapus COA?',
                        text: 'Yakin ingin menghapus COA ' + coaLabel + '? Tindakan ini tidak bisa dibatalkan.',
                        icon: 'warning',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#94a3b8'
                    });

                    if (result && result.isConfirmed) {
                        form.submit();
                    }
                    return;
                }

                if (window.confirm('Hapus COA ' + coaLabel + '?')) {
                    form.submit();
                }
            }, true);        
    </script>
@endsection