<?php

namespace App\Http\Controllers;

use App\Models\AccountMutation;
use App\Models\AccountMutationLog;
use App\Models\Coa;
use App\Models\JournalEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

use function str_starts_with;

class AccountMutationController extends Controller
{
    private const DEFAULT_GROUP_ID = 1; // house1

    public function index(Request $request): View
    {
        return view('account-mutation.index', [
            'title' => 'Account Mutation',
            'breadcrumbs' => [
                route('dashboard') => 'Dashboard',
                'Account Mutation',
            ],
            'filters' => [
                'search' => $request->input('search', ''),
                'status' => $request->input('status', ''),
                'date_from' => $request->input('date_from', ''),
                'date_to' => $request->input('date_to', ''),
            ],
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = AccountMutation::forGroup(self::DEFAULT_GROUP_ID)
            ->with(['creator:id,name,username', 'updater:id,name,username']);

        if ($request->filled('search_value')) {
            $term = trim((string) $request->input('search_value'));
            $query->where(function ($sub) use ($term) {
                $sub->where('voucher_number', 'like', "%{$term}%")
                    ->orWhere('note', 'like', "%{$term}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->input('date_to'));
        }

        $sortBy = (string) $request->input('sort_by', 'date');
        if ($sortBy === 'total') {
            $query->orderByDesc('total')->orderByDesc('date')->orderByDesc('id');
        } else {
            $query->orderByDesc('date')->orderByDesc('id');
        }

        return DataTables::of($query)
            ->editColumn('date', function (AccountMutation $row) {
                return optional($row->date)->format('d M Y') ?? '-';
            })
            ->editColumn('voucher_number', function (AccountMutation $row) {
                $voucher = $row->voucher_number ?: '<span class="text-muted font-italic">Draft</span>';
                $note = $row->note ? '<div class="text-muted" style="font-size:0.75rem;">' . e($row->note) . '</div>' : '';
                return '<div class="font-weight-bold">' . $voucher . '</div>' . $note;
            })
            ->editColumn('total', function (AccountMutation $row) {
                return '<span class="font-weight-bold">Rp' . number_format((int) $row->total, 0, ',', '.') . '</span>';
            })
            ->editColumn('status', function (AccountMutation $row) {
                if ($row->status === 'posted') {
                    return '<span class="badge badge-pill px-2 py-1" style="background:#d1fae5;color:#059669;">Posted</span>';
                }
                return '<span class="badge badge-pill px-2 py-1" style="background:#ffedd5;color:#d97706;">Draft</span>';
            })
            ->addColumn('creator_info', function (AccountMutation $row) {
                $name = e($row->creator->name ?? 'Sistem');
                $time = $row->created_at ? $row->created_at->format('d M Y H:i') : '-';
                return '<div class="font-weight-semibold">' . $name . '</div>'
                    . '<div class="text-muted" style="font-size:0.75rem;"><i class="fa fa-clock-o mr-1"></i>' . $time . '</div>';
            })
            ->addColumn('updater_info', function (AccountMutation $row) {
                $name = e($row->updater->name ?? ($row->creator->name ?? 'Sistem'));
                $time = $row->updated_at ? $row->updated_at->format('d M Y H:i') : '-';
                return '<div class="font-weight-semibold">' . $name . '</div>'
                    . '<div class="text-muted" style="font-size:0.75rem;"><i class="fa fa-clock-o mr-1"></i>' . $time . '</div>';
            })
            ->addColumn('action', function (AccountMutation $row) {
                $editUrl = route('account-mutation.edit', $row->id);
                $deleteUrl = route('account-mutation.destroy', $row->id);
                $label = e($row->voucher_number ?: '#' . $row->id);

                return '<button type="button" class="btn btn-sm btn-soft-blue btn-history mr-1" '
                    . 'data-toggle="modal" data-target="#mutationHistoryModal" '
                    . 'data-mutation-id="' . $row->id . '" data-mutation-label="' . $label . '" title="History">'
                    . '<i class="fa fa-history"></i></button>'
                    . '<a href="' . $editUrl . '" class="btn btn-sm btn-soft-yellow mr-1" title="Edit">'
                    . '<i class="fa fa-pencil"></i></a>'
                    . '<form action="' . $deleteUrl . '" method="POST" class="d-inline form-delete-mutation" '
                    . 'data-mutation-label="' . $label . '">'
                    . csrf_field() . method_field('DELETE')
                    . '<button type="submit" class="btn btn-sm btn-light border text-danger" style="border-radius:12px;" title="Hapus">'
                    . '<i class="fa fa-trash"></i></button></form>';
            })
            ->rawColumns(['voucher_number', 'total', 'status', 'creator_info', 'updater_info', 'action'])
            ->make(true);
    }

    public function logs(AccountMutation $accountMutation): JsonResponse
    {
        abort_unless((int) $accountMutation->household_group_id === self::DEFAULT_GROUP_ID, 404);

        $logs = AccountMutationLog::where('account_mutation_id', $accountMutation->id)
            ->with('user:id,name,username')
            ->orderByDesc('id')
            ->get()
            ->map(function (AccountMutationLog $log) {
                return [
                    'action' => $log->action,
                    'user_name' => $log->user->name ?? 'Sistem',
                    'user_username' => $log->user->username ?? null,
                    'time' => $log->created_at ? $log->created_at->format('d M Y H:i:s') : '-',
                    'changes' => $log->changes ?? [],
                ];
            })
            ->values();

        return response()->json($logs);
    }

    public function quickCreate(): View
    {
        $columns = ['id', 'number', 'name'];
        if (Schema::hasColumn('coas', 'type')) {
            $columns[] = 'type';
        }

        $allCoas = Coa::forGroup(self::DEFAULT_GROUP_ID)
            ->active()
            ->orderBy('number')
            ->get($columns);

        $assetCoas = $allCoas->filter(function ($c) {
            $num = (string) ($c->number ?? '');
            return str_starts_with($num, '1.01.') || str_starts_with($num, '1.02.');
        })->values();

        $expenseCoas = $allCoas->filter(function ($c) {
            $num = (string) ($c->number ?? '');
            $type = strtolower((string) ($c->type ?? ''));
            return $type === 'expense' || str_starts_with($num, '5.');
        })->values();

        $incomeCoas = $allCoas->filter(function ($c) {
            $num = (string) ($c->number ?? '');
            $type = strtolower((string) ($c->type ?? ''));
            return $type === 'income' || str_starts_with($num, '4.');
        })->values();

        return view('account-mutation.quick', [
            'title' => 'Quick Entry',
            'breadcrumbs' => [
                route('dashboard') => 'Dashboard',
                route('account-mutation.index') => 'Account Mutation',
                'Quick Entry',
            ],
            'assetCoas' => $assetCoas,
            'expenseCoas' => $expenseCoas,
            'incomeCoas' => $incomeCoas,
        ]);
    }

    public function storeQuick(Request $request): JsonResponse|RedirectResponse
    {
        $rawItems = $request->input('items');

        if (is_array($rawItems) && count($rawItems) > 0) {
            $normalizedItems = [];
            $totalAmount = 0;

            foreach ($rawItems as $row) {
                $amt = (int) (preg_replace('/\D/', '', (string) ($row['amount'] ?? '0')) ?: 0);
                $desc = trim((string) ($row['description'] ?? ''));
                $normalizedItems[] = [
                    'amount' => $amt,
                    'description' => $desc,
                ];
                $totalAmount += $amt;
            }

            $request->merge([
                'items' => $normalizedItems,
                'amount' => $totalAmount,
                'description' => $normalizedItems[0]['description'] ?? '',
            ]);

            $validated = $request->validate([
                'entry_type' => ['required', Rule::in(['expense', 'income'])],
                'category_coa_id' => [
                    'required',
                    'integer',
                    Rule::exists('coas', 'id')->where(function ($q) {
                        $q->where('household_group_id', self::DEFAULT_GROUP_ID)->whereNull('deleted_at');
                    }),
                ],
                'asset_coa_id' => [
                    'required',
                    'integer',
                    Rule::exists('coas', 'id')->where(function ($q) {
                        $q->where('household_group_id', self::DEFAULT_GROUP_ID)->whereNull('deleted_at');
                    }),
                ],
                'date' => ['required', 'date'],
                'note' => ['nullable', 'string', 'max:1000'],
                'items' => ['required', 'array', 'min:1'],
                'items.*.amount' => ['required', 'integer', 'min:1'],
                'items.*.description' => ['required', 'string', 'max:255'],
            ], [
                'category_coa_id.required' => 'Kategori akun wajib dipilih.',
                'asset_coa_id.required' => 'Akun aset / sumber dana wajib dipilih.',
                'items.*.amount.min' => 'Nominal pada setiap baris harus lebih dari Rp0.',
                'items.*.description.required' => 'Ket / note pada setiap baris wajib diisi.',
            ]);
        } else {
            $rawAmount = preg_replace('/\D/', '', (string) $request->input('amount', '0'));
            $amount = (int) ($rawAmount !== '' ? $rawAmount : 0);

            $request->merge([
                'amount' => $amount,
            ]);

            $validated = $request->validate([
                'entry_type' => ['required', Rule::in(['expense', 'income'])],
                'amount' => ['required', 'integer', 'min:1'],
                'description' => ['required', 'string', 'max:255'],
                'category_coa_id' => [
                    'required',
                    'integer',
                    Rule::exists('coas', 'id')->where(function ($q) {
                        $q->where('household_group_id', self::DEFAULT_GROUP_ID)->whereNull('deleted_at');
                    }),
                ],
                'asset_coa_id' => [
                    'required',
                    'integer',
                    Rule::exists('coas', 'id')->where(function ($q) {
                        $q->where('household_group_id', self::DEFAULT_GROUP_ID)->whereNull('deleted_at');
                    }),
                ],
                'date' => ['required', 'date'],
                'note' => ['nullable', 'string', 'max:1000'],
            ], [
                'amount.min' => 'Nominal transaksi harus lebih dari Rp0.',
                'description.required' => 'Keterangan transaksi ("What was it for?") wajib diisi.',
                'category_coa_id.required' => 'Kategori akun wajib dipilih.',
                'asset_coa_id.required' => 'Akun aset / sumber dana wajib dipilih.',
            ]);

            $validated['items'] = [
                [
                    'amount' => (int) $validated['amount'],
                    'description' => trim((string) $validated['description']),
                ],
            ];
        }

        $coaMap = Coa::forGroup(self::DEFAULT_GROUP_ID)
            ->whereIn('id', [(int) $validated['asset_coa_id'], (int) $validated['category_coa_id']])
            ->get()
            ->keyBy('id');

        $assetCoa = $coaMap->get((int) $validated['asset_coa_id']);
        $categoryCoa = $coaMap->get((int) $validated['category_coa_id']);

        if (! $assetCoa || ! $categoryCoa) {
            return back()->withInput()->withErrors([
                'category_coa_id' => 'Akun COA tidak ditemukan pada grup aktif.',
            ]);
        }

        if ((int) $assetCoa->id === (int) $categoryCoa->id) {
            return back()->withInput()->withErrors([
                'category_coa_id' => 'Akun aset dan kategori akun tidak boleh sama.',
            ]);
        }

        $items = $validated['items'];
        $totalAmt = (int) collect($items)->sum('amount');
        $note = trim((string) ($validated['note'] ?? ''));
        $masterNote = $note !== ''
            ? $note
            : (count($items) === 1
                ? $items[0]['description']
                : collect($items)->pluck('description')->implode(' | '));

        $detailRows = [];
        if ($validated['entry_type'] === 'expense') {
            foreach ($items as $it) {
                $amt = (int) $it['amount'];
                $desc = (string) $it['description'];
                $detailRows[] = [
                    'coa_id' => $categoryCoa->id,
                    'account_number' => $categoryCoa->number,
                    'account_name' => $categoryCoa->name,
                    'description' => $desc,
                    'debit' => $amt,
                    'credit' => 0,
                ];
                $detailRows[] = [
                    'coa_id' => $assetCoa->id,
                    'account_number' => $assetCoa->number,
                    'account_name' => $assetCoa->name,
                    'description' => $desc,
                    'debit' => 0,
                    'credit' => $amt,
                ];
            }
        } else {
            foreach ($items as $it) {
                $amt = (int) $it['amount'];
                $desc = (string) $it['description'];
                $detailRows[] = [
                    'coa_id' => $assetCoa->id,
                    'account_number' => $assetCoa->number,
                    'account_name' => $assetCoa->name,
                    'description' => $desc,
                    'debit' => $amt,
                    'credit' => 0,
                ];
                $detailRows[] = [
                    'coa_id' => $categoryCoa->id,
                    'account_number' => $categoryCoa->number,
                    'account_name' => $categoryCoa->name,
                    'description' => $desc,
                    'debit' => 0,
                    'credit' => $amt,
                ];
            }
        }

        $mutation = null;

        DB::transaction(function () use ($validated, $masterNote, $totalAmt, $detailRows, &$mutation) {
            $userId = Auth::id();
            $voucherNumber = $this->generateVoucherNumber($validated['date']);

            $mutation = AccountMutation::create([
                'household_group_id' => self::DEFAULT_GROUP_ID,
                'voucher_number' => $voucherNumber,
                'date' => $validated['date'],
                'note' => $masterNote,
                'total' => $totalAmt,
                'status' => 'posted',
                'posted_by' => $userId,
                'posted_at' => now(),
            ]);

            foreach ($detailRows as $row) {
                $mutation->details()->create($row);
            }

            $this->syncJournalEntries($mutation, $detailRows, $userId);
        });

        $successMessage = 'Transaksi cepat berhasil disimpan & diposting ke jurnal.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $successMessage,
                'voucher_number' => optional($mutation)->voucher_number,
                'dashboard_url' => route('dashboard'),
            ]);
        }

        return redirect()->route('account-mutation.quick')
            ->with('status', $successMessage);
    }

    public function create(): View
    {
        $coas = Coa::forGroup(self::DEFAULT_GROUP_ID)
            ->active()
            ->orderBy('number')
            ->get(['id', 'number', 'name']);

        return view('account-mutation.form', [
            'title' => 'Buat Account Mutation',
            'breadcrumbs' => [
                route('dashboard') => 'Dashboard',
                route('account-mutation.index') => 'Account Mutation',
                'Tambah',
            ],
            'mutation' => new AccountMutation([
                'date' => now()->toDateString(),
                'status' => 'posted',
                'total' => 0,
            ]),
            'coas' => $coas,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $prepared = $this->prepareDetailsAndTotals($validated['details']);

        if ($validated['status'] === 'posted' && ! $prepared['is_balanced']) {
            return back()->withInput()->withErrors([
                'details' => 'Untuk status Posted, Total Debit dan Total Credit harus lebih dari 0 dan seimbang.',
            ]);
        }

        DB::transaction(function () use ($validated, $prepared) {
            $userId = Auth::id();
            $isPosted = $validated['status'] === 'posted';
            $voucherNumber = $isPosted ? $this->generateVoucherNumber($validated['date']) : null;

            $mutation = AccountMutation::create([
                'household_group_id' => self::DEFAULT_GROUP_ID,
                'voucher_number' => $voucherNumber,
                'date' => $validated['date'],
                'note' => $validated['note'] ?? null,
                'total' => $prepared['total'],
                'status' => $validated['status'],
                'posted_by' => $isPosted ? $userId : null,
                'posted_at' => $isPosted ? now() : null,
            ]);

            foreach ($prepared['rows'] as $row) {
                $mutation->details()->create($row);
            }

            if ($isPosted) {
                $this->syncJournalEntries($mutation, $prepared['rows'], $userId);
            }
        });

        return redirect()->route('account-mutation.index')
            ->with('status', 'Account Mutation berhasil disimpan.');
    }

    public function edit(AccountMutation $accountMutation): View
    {
        abort_unless((int) $accountMutation->household_group_id === self::DEFAULT_GROUP_ID, 404);

        $accountMutation->load('details');

        $coas = Coa::forGroup(self::DEFAULT_GROUP_ID)
            ->active()
            ->orderBy('number')
            ->get(['id', 'number', 'name']);

        return view('account-mutation.form', [
            'title' => 'Edit Account Mutation',
            'breadcrumbs' => [
                route('dashboard') => 'Dashboard',
                route('account-mutation.index') => 'Account Mutation',
                'Edit',
            ],
            'mutation' => $accountMutation,
            'coas' => $coas,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, AccountMutation $accountMutation): RedirectResponse
    {
        abort_unless((int) $accountMutation->household_group_id === self::DEFAULT_GROUP_ID, 404);

        $validated = $this->validatePayload($request);
        $prepared = $this->prepareDetailsAndTotals($validated['details']);

        if ($validated['status'] === 'posted' && ! $prepared['is_balanced']) {
            return back()->withInput()->withErrors([
                'details' => 'Untuk status Posted, Total Debit dan Total Credit harus lebih dari 0 dan seimbang.',
            ]);
        }

        DB::transaction(function () use ($accountMutation, $validated, $prepared) {
            $userId = Auth::id();
            $isPosted = $validated['status'] === 'posted';
            $voucherNumber = $isPosted
                ? ($accountMutation->voucher_number ?: $this->generateVoucherNumber($validated['date']))
                : null;

            $accountMutation->update([
                'voucher_number' => $voucherNumber,
                'date' => $validated['date'],
                'note' => $validated['note'] ?? null,
                'total' => $prepared['total'],
                'status' => $validated['status'],
                'posted_by' => $isPosted ? ($accountMutation->posted_by ?? $userId) : null,
                'posted_at' => $isPosted ? ($accountMutation->posted_at ?? now()) : null,
            ]);

            $accountMutation->details()->delete();
            foreach ($prepared['rows'] as $row) {
                $accountMutation->details()->create($row);
            }

            JournalEntry::where('account_mutation_id', $accountMutation->id)->delete();
            if ($isPosted) {
                $this->syncJournalEntries($accountMutation, $prepared['rows'], $userId);
            }
        });

        return redirect()->route('account-mutation.index')
            ->with('status', 'Account Mutation berhasil diperbarui.');
    }

    public function destroy(AccountMutation $accountMutation): RedirectResponse
    {
        abort_unless((int) $accountMutation->household_group_id === self::DEFAULT_GROUP_ID, 404);

        DB::transaction(function () use ($accountMutation) {
            JournalEntry::where('account_mutation_id', $accountMutation->id)->delete();
            $accountMutation->delete();
        });

        return redirect()->route('account-mutation.index')
            ->with('status', 'Account Mutation berhasil dihapus.');
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'date' => ['required', 'date'],
            'status' => ['required', Rule::in(['draft', 'posted'])],
            'note' => ['nullable', 'string', 'max:1000'],
            'details' => ['required', 'array', 'min:2'],
            'details.*.coa_id' => [
                'required',
                'integer',
                Rule::exists('coas', 'id')->where(function ($q) {
                    $q->where('household_group_id', self::DEFAULT_GROUP_ID)->whereNull('deleted_at');
                }),
            ],
            'details.*.description' => ['nullable', 'string', 'max:255'],
            'details.*.debit' => ['nullable', 'integer', 'min:0'],
            'details.*.credit' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function prepareDetailsAndTotals(array $rawDetails): array
    {
        $coaMap = Coa::forGroup(self::DEFAULT_GROUP_ID)
            ->whereIn('id', collect($rawDetails)->pluck('coa_id')->filter()->unique())
            ->get()
            ->keyBy('id');

        $rows = [];
        $totalDebit = 0;
        $totalCredit = 0;

        foreach ($rawDetails as $item) {
            $coaId = (int) $item['coa_id'];
            $coa = $coaMap->get($coaId);
            if (! $coa) {
                continue;
            }

            $debit = max(0, (int) ($item['debit'] ?? 0));
            $credit = max(0, (int) ($item['credit'] ?? 0));

            if ($debit === 0 && $credit === 0) {
                continue;
            }

            $totalDebit += $debit;
            $totalCredit += $credit;

            $rows[] = [
                'coa_id' => $coa->id,
                'account_number' => $coa->number,
                'account_name' => $coa->name,
                'description' => isset($item['description']) ? trim((string) $item['description']) : null,
                'debit' => $debit,
                'credit' => $credit,
            ];
        }

        $isBalanced = count($rows) >= 2 && $totalDebit > 0 && $totalDebit === $totalCredit;

        return [
            'rows' => $rows,
            'total' => max($totalDebit, $totalCredit),
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit,
            'is_balanced' => $isBalanced,
        ];
    }

    private function generateVoucherNumber(string $dateStr): string
    {
        $ts = strtotime($dateStr) ?: time();
        $ym = date('Y/m', $ts);
        $prefix = "MT/{$ym}/";

        $last = AccountMutation::withTrashed()
            ->where('household_group_id', self::DEFAULT_GROUP_ID)
            ->where('voucher_number', 'like', $prefix . '%')
            ->orderByDesc('voucher_number')
            ->value('voucher_number');

        $nextSeq = 1;
        if ($last) {
            $parts = explode('/', $last);
            $lastNum = (int) end($parts);
            if ($lastNum > 0) {
                $nextSeq = $lastNum + 1;
            }
        }

        return $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }

    private function syncJournalEntries(AccountMutation $mutation, array $rows, ?int $userId): void
    {
        foreach ($rows as $row) {
            JournalEntry::create([
                'household_group_id' => $mutation->household_group_id,
                'account_mutation_id' => $mutation->id,
                'number' => $mutation->voucher_number,
                'date' => $mutation->date,
                'coa_id' => $row['coa_id'],
                'description' => $row['description'] ?: $mutation->note,
                'debit' => $row['debit'],
                'credit' => $row['credit'],
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
        }
    }
}
