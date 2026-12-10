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
                <h6 class="font-weight-bold mb-0">Account Mutation (Jurnal &amp; Mutasi)</h6>
                <small class="text-muted">Pemasukan, pengeluaran &amp; mutasi kas/pool — Grup house1</small>
            </div>
            <div class="d-flex align-items-center">
                <a href="{{ route('account-mutation.quick') }}" class="btn btn-sm btn-soft-blue mr-2">
                    <i class="fa fa-mobile mr-1"></i>Quick Entry
                </a>
                <a href="{{ route('account-mutation.create') }}" class="btn btn-sm btn-soft-yellow">
                    <i class="fa fa-plus mr-1"></i>Tambah Mutasi
                </a>
            </div>
        </div>

        <div class="soft-card-body">
            {{-- Filter --}}
            <form id="mutation-filter-form" class="row mb-3" onsubmit="return false;">
                <div class="col-md-4 mb-2">
                    <input type="text" name="search" id="filter-search" class="form-control form-control-sm"
                        style="border-radius: 12px;" placeholder="Cari no. voucher atau catatan..."
                        value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-2 mb-2">
                    <select name="status" id="filter-status" class="form-control form-control-sm" style="border-radius: 12px;">
                        <option value="">-- Status --</option>
                        <option value="posted" {{ ($filters['status'] ?? '') === 'posted' ? 'selected' : '' }}>Posted</option>
                        <option value="draft" {{ ($filters['status'] ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <input type="date" name="date_from" id="filter-date-from" class="form-control form-control-sm"
                        style="border-radius: 12px;" value="{{ $filters['date_from'] ?? '' }}">
                </div>
                <div class="col-md-2 mb-2">
                    <input type="date" name="date_to" id="filter-date-to" class="form-control form-control-sm"
                        style="border-radius: 12px;" value="{{ $filters['date_to'] ?? '' }}">
                </div>
                <div class="col-md-2 mb-2 d-flex">
                    <button type="button" id="btn-filter" class="btn btn-sm btn-soft-blue mr-1">
                        <i class="fa fa-filter"></i>
                    </button>
                    <button type="button" id="btn-reset" class="btn btn-sm btn-light border" style="border-radius: 12px;">Reset</button>
                </div>
            </form>

            <div class="table-responsive" style="position: relative;">
                {{-- SKELETON AWAL --}}
                <div id="mutation-skeleton-init" class="dt-skeleton-overlay is-active">
                    @for ($i = 0; $i < 10; $i++)
                        <div class="dt-skeleton-row">
                            <div><div class="dt-skeleton-block is-code"></div></div>
                            <div>
                                <div class="dt-skeleton-block is-name"></div>
                                <div class="dt-skeleton-block is-subname"></div>
                            </div>
                            <div><div class="dt-skeleton-block is-code"></div></div>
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

                <table id="mutation-table" class="table table-hover align-middle mb-0 small" style="width:100%;">
                    <thead class="thead-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Voucher / Catatan</th>
                            <th class="text-right">Total</th>
                            <th>Status</th>
                            <th>Dibuat Oleh</th>
                            <th>Terakhir Update</th>
                            <th class="text-right" style="min-width: 155px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal History Mutasi --}}
    <div class="modal fade" id="mutationHistoryModal" tabindex="-1" role="dialog" aria-labelledby="mutationHistoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow" style="border-radius: 20px;">
                <div class="modal-header border-bottom" style="border-color: #f1f5f9 !important;">
                    <div>
                        <h6 class="modal-title font-weight-bold mb-0" id="mutationHistoryModalLabel">
                            <i class="fa fa-history text-warning mr-2"></i>Riwayat Perubahan Mutasi
                        </h6>
                        <small class="text-muted" id="historyMutationSubtitle">-</small>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="mutationHistoryBody">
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
        #mutation-table_wrapper .dataTables_length select,
        #mutation-table_wrapper .dataTables_filter input {
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        #mutation-table_wrapper .dataTables_filter input:focus,
        #mutation-table_wrapper .dataTables_length select:focus {
            outline: none;
            border-color: #fbbf24;
            box-shadow: 0 0 0 2px #fef3c7;
        }
        #mutation-table_wrapper .dataTables_info,
        #mutation-table_wrapper .dataTables_length,
        #mutation-table_wrapper .dataTables_filter {
            font-size: .875rem;
            color: #475569;
        }
        #mutation-table_wrapper .dataTables_filter {
            display: none;
        }
        #mutation-table tbody td {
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
            function escapeHtml(val) {
                if (val === null || val === undefined || val === '') return '-';
                return String(val)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function renderLogs(logs) {
                return logs.map(function (log) {
                    const action = escapeHtml(log.action || 'update');
                    const userName = escapeHtml(log.user_name || 'Sistem');
                    const time = escapeHtml(log.time || '-');
                    const changes = log.changes && typeof log.changes === 'object' ? log.changes : {};
                    const rowsHtml = Object.keys(changes).map(function (field) {
                        const pair = changes[field] || {};
                        const oldVal = escapeHtml(typeof pair === 'object' ? JSON.stringify(pair.old ?? '-') : '-');
                        const newVal = escapeHtml(typeof pair === 'object' ? JSON.stringify(pair.new ?? '-') : JSON.stringify(pair));
                        return '<tr>'
                            + '<td class="font-weight-semibold">' + escapeHtml(field) + '</td>'
                            + '<td class="text-muted">' + oldVal + '</td>'
                            + '<td class="font-weight-semibold">' + newVal + '</td>'
                            + '</tr>';
                    }).join('');

                    const tableHtml = rowsHtml
                        ? '<div class="table-responsive mt-2"><table class="table table-sm table-bordered mb-0 small">'
                            + '<thead class="thead-light"><tr><th>Field</th><th>Sebelum</th><th>Sesudah</th></tr></thead>'
                            + '<tbody>' + rowsHtml + '</tbody></table></div>'
                        : '';

                    return '<div class="p-3 mb-2 border" style="border-radius:14px;border-color:#f1f5f9 !important;background:#fafaf9;">'
                        + '<div class="d-flex justify-content-between align-items-center small">'
                        + '<div><span class="badge badge-pill px-2 py-1 mr-2" style="background:#e0f2fe;color:#0284c7;">' + action + '</span>'
                        + '<strong>' + userName + '</strong></div>'
                        + '<span class="text-muted">' + time + '</span>'
                        + '</div>'
                        + tableHtml
                        + '</div>';
                }).join('');
            }

            const table = $('#mutation-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                order: [[0, 'desc']],
                ajax: {
                    url: "{{ route('account-mutation.data') }}",
                    type: 'GET',
                    data: function (d) {
                        d.search_value = $('#filter-search').val();
                        d.status = $('#filter-status').val();
                        d.date_from = $('#filter-date-from').val();
                        d.date_to = $('#filter-date-to').val();
                    }
                },
                columns: [
                    { data: 'date', name: 'date' },
                    { data: 'voucher_number', name: 'voucher_number' },
                    { data: 'total', name: 'total', className: 'text-right' },
                    { data: 'status', name: 'status' },
                    { data: 'creator_info', name: 'creator.name', orderable: false, searchable: false },
                    { data: 'updater_info', name: 'updater.name', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right' },
                ],
                language: {
                    emptyTable: 'Belum ada data Account Mutation.',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ mutasi',
                    infoEmpty: 'Tidak ada data',
                    infoFiltered: '(difilter dari _MAX_ total)',
                    lengthMenu: 'Tampilkan _MENU_ baris',
                    paginate: {
                        previous: '&laquo;',
                        next: '&raquo;'
                    }
                }
            });

            const $wrapper = $('#mutation-table_wrapper');
            const $skeleton = $('<div class="dt-skeleton-overlay"></div>');
            $wrapper.append($skeleton);

            function buildSkeletonRows(count) {
                let html = '';
                for (let i = 0; i < count; i++) {
                    html += '<div class="dt-skeleton-row">'
                        + '  <div><div class="dt-skeleton-block is-code"></div></div>'
                        + '  <div><div class="dt-skeleton-block is-name"></div><div class="dt-skeleton-block is-subname"></div></div>'
                        + '  <div><div class="dt-skeleton-block is-code"></div></div>'
                        + '  <div><div class="dt-skeleton-block is-pill"></div></div>'
                        + '  <div><div class="dt-skeleton-block is-user"></div><div class="dt-skeleton-block is-time"></div></div>'
                        + '  <div><div class="dt-skeleton-block is-user"></div><div class="dt-skeleton-block is-time"></div></div>'
                        + '  <div class="dt-skeleton-actions">'
                        + '    <div class="dt-skeleton-block is-action-btn"></div>'
                        + '    <div class="dt-skeleton-block is-action-btn"></div>'
                        + '    <div class="dt-skeleton-block is-action-btn"></div>'
                        + '  </div>'
                        + '</div>';
                }
                return html;
            }

            $('#mutation-table').on('preXhr.dt', function () {
                const rows = table.page.len() || 10;
                $skeleton.html(buildSkeletonRows(Math.min(rows, 10))).addClass('is-active');
                window._skeletonShownAt = Date.now();
            });

            $('#mutation-table').on('xhr.dt', function () {
                const elapsed = Date.now() - (window._skeletonShownAt || 0);
                const delay = Math.max(0, 300 - elapsed);
                setTimeout(function () {
                    $skeleton.removeClass('is-active');
                    const $initSkel = $('#mutation-skeleton-init');
                    if ($initSkel.length) {
                        $initSkel.fadeOut(150, function () { $(this).remove(); });
                    }
                }, delay + 100);
            });

            $('#btn-filter').on('click', function () { table.ajax.reload(); });
            $('#filter-search').on('keypress', function (e) {
                if (e.which === 13) { e.preventDefault(); table.ajax.reload(); }
            });
            $('#filter-status, #filter-date-from, #filter-date-to').on('change', function () { table.ajax.reload(); });
            $('#btn-reset').on('click', function () {
                $('#filter-search, #filter-date-from, #filter-date-to').val('');
                $('#filter-status').val('');
                table.ajax.reload();
            });

            $('#mutation-table tbody').on('click', '.btn-history', function () {
                const id = $(this).data('mutation-id');
                const label = $(this).data('mutation-label');
                $('#historyMutationSubtitle').text('Mutasi ' + label);
                $('#mutationHistoryBody').html('<p class="text-muted small mb-0"><i class="fa fa-spinner fa-spin mr-1"></i>Memuat riwayat...</p>');

                $.get("{{ url('account-mutation') }}/" + id + "/logs", function (logs) {
                    if (!Array.isArray(logs) || !logs.length) {
                        $('#mutationHistoryBody').html('<p class="text-muted small mb-0">Belum ada log perubahan tercatat.</p>');
                        return;
                    }
                    $('#mutationHistoryBody').html(renderLogs(logs));
                }).fail(function () {
                    $('#mutationHistoryBody').html('<p class="text-danger small mb-0">Gagal memuat riwayat perubahan.</p>');
                });
            });

            document.addEventListener('submit', async function (e) {
                const form = e.target.closest('.form-delete-mutation');
                if (!form) return;

                e.preventDefault();
                const label = form.getAttribute('data-mutation-label') || 'mutasi ini';

                if (typeof window.swConfirm === 'function') {
                    const res = await window.swConfirm({
                        title: 'Hapus Mutasi?',
                        text: 'Yakin ingin menghapus mutasi ' + label + '? Data jurnal terkait juga akan dihapus.',
                        icon: 'warning',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#94a3b8'
                    });
                    if (res && res.isConfirmed) {
                        form.submit();
                    }
                    return;
                }

                if (window.confirm('Hapus mutasi ' + label + '?')) {
                    form.submit();
                }
            }, true);
        })();
    </script>
@endsection