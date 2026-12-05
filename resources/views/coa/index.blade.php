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
            <form method="GET" action="{{ route('coa.index') }}" class="row mb-3">
                <div class="col-md-5 mb-2">
                    <input type="text" name="search" class="form-control form-control-sm" style="border-radius: 12px;"
                        placeholder="Cari nomor atau nama akun..." value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-4 mb-2">
                    <select name="type" class="form-control form-control-sm" style="border-radius: 12px;">
                        <option value="">-- Semua Tipe --</option>
                        @foreach (['asset' => 'Asset', 'liability' => 'Liability', 'equity' => 'Equity', 'income' => 'Income', 'expense' => 'Expense'] as $val => $label)
                            <option value="{{ $val }}" {{ ($filters['type'] ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2 d-flex">
                    <button type="submit" class="btn btn-sm btn-soft-blue mr-2">
                        <i class="fa fa-filter mr-1"></i>Filter
                    </button>
                    <a href="{{ route('coa.index') }}" class="btn btn-sm btn-light border" style="border-radius: 12px;">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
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
                    <tbody>
                        @forelse ($coas as $coa)
                            <tr>
                                <td class="font-weight-bold text-nowrap">{{ $coa->number }}</td>
                                <td>
                                    <div class="font-weight-semibold">{{ $coa->name }}</div>
                                    @if ($coa->group_id)
                                        <span class="text-muted" style="font-size: 0.75rem;">Group #{{ $coa->group_id }} · {{ strtoupper($coa->normal_balance) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-pill px-2 py-1" style="background:#e0f2fe; color:#0284c7;">
                                        {{ ucfirst($coa->type) }}
                                    </span>
                                </td>
                                <td>
                                    @if ($coa->is_active)
                                        <span class="badge badge-pill px-2 py-1" style="background:#d1fae5; color:#059669;">Aktif</span>
                                    @else
                                        <span class="badge badge-pill px-2 py-1" style="background:#f1f5f9; color:#64748b;">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <div class="font-weight-semibold">{{ $coa->creator->name ?? 'Sistem' }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        <i class="fa fa-clock-o mr-1"></i>{{ $coa->created_at ? $coa->created_at->format('d M Y H:i') : '-' }}
                                    </div>
                                </td>
                                <td class="text-nowrap">
                                    <div class="font-weight-semibold">{{ $coa->updater->name ?? ($coa->creator->name ?? 'Sistem') }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        <i class="fa fa-clock-o mr-1"></i>{{ $coa->updated_at ? $coa->updated_at->format('d M Y H:i') : '-' }}
                                    </div>
                                </td>
                                <td class="text-right text-nowrap">
                                    <button type="button"
                                        class="btn btn-sm btn-soft-blue btn-history"
                                        data-toggle="modal"
                                        data-target="#coaHistoryModal"
                                        data-coa-id="{{ $coa->id }}"
                                        data-coa-number="{{ $coa->number }}"
                                        data-coa-name="{{ $coa->name }}"
                                        title="Lihat History">
                                        <i class="fa fa-history"></i>
                                    </button>

                                    <a href="{{ route('coa.edit', $coa) }}" class="btn btn-sm btn-soft-yellow" title="Edit">
                                        <i class="fa fa-pencil"></i>
                                    </a>

                                    <form action="{{ route('coa.destroy', $coa) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Hapus COA {{ $coa->number }} - {{ $coa->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger" style="border-radius: 12px;" title="Hapus">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada data COA.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $coas->links() }}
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

@section('script')
@php
    $coaLogsMap = $coas->getCollection()->mapWithKeys(function ($item) {
        return [
            $item->id => $item->logs->map(function ($log) {
                return [
                    'action' => $log->action,
                    'user_name' => $log->user->name ?? 'Sistem',
                    'user_username' => $log->user->username ?? null,
                    'time' => $log->created_at ? $log->created_at->format('d M Y H:i:s') : '-',
                    'changes' => $log->changes ?? [],
                ];
            })->values()->all(),
        ];
    })->all();
@endphp

<script>
    (function () {
        const COA_LOGS = @json($coaLogsMap);
        const modalBody = document.getElementById('coaHistoryBody');
        const subtitleEl = document.getElementById('historyCoaSubtitle');

        function escapeHtml(str) {
            if (str === null || str === undefined) return '-';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function formatVal(val) {
            if (val === null || val === undefined || val === '') return '<span class="text-muted font-italic">kosong</span>';
            if (typeof val === 'boolean') return val ? 'Ya (Aktif)' : 'Tidak (Nonaktif)';
            return escapeHtml(val);
        }

        document.querySelectorAll('.btn-history').forEach((btn) => {
            btn.addEventListener('click', function () {
                const coaId = this.getAttribute('data-coa-id') || '';
                const number = this.getAttribute('data-coa-number') || '';
                const name = this.getAttribute('data-coa-name') || '';
                subtitleEl.textContent = number + ' — ' + name;

                const logs = Array.isArray(COA_LOGS[coaId]) ? COA_LOGS[coaId] : [];

                if (!logs.length) {
                    modalBody.innerHTML = '<p class="text-muted small mb-0">Belum ada log perubahan tercatat untuk akun ini.</p>';
                    return;
                }

                const html = logs.map((log) => {
                    const isCreate = log.action === 'created';
                    const isDelete = log.action === 'deleted';
                    const badgeStyle = isCreate
                        ? 'background:#d1fae5;color:#059669;'
                        : (isDelete ? 'background:#fee2e2;color:#dc2626;' : 'background:#ffedd5;color:#d97706;');
                    const actionLabel = isCreate ? 'DIBUAT' : (isDelete ? 'DIHAPUS' : 'DIUPDATE');

                    let changesHtml = '';
                    if (!isCreate && log.changes && typeof log.changes === 'object') {
                        const rows = Object.entries(log.changes).map(([field, diff]) => {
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

                modalBody.innerHTML = html;
            });
        });
    })();
</script>
@endsection