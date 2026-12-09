<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

use function str_starts_with;
use function stripos;

class DashboardController extends Controller
{
    private const DEFAULT_GROUP_ID = 1; // house1

    public function index(Request $request): View
    {
        $user = Auth::user();
        $groupId = self::DEFAULT_GROUP_ID;

        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);

        if ($month < 1 || $month > 12) {
            $month = (int) now()->month;
        }
        if ($year < 2000 || $year > 2100) {
            $year = (int) now()->year;
        }

        $selectedDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endOfSelectedMonth = $selectedDate->copy()->endOfMonth()->toDateString();

        $prevDate = $selectedDate->copy()->subMonth();
        $prevMonth = (int) $prevDate->month;
        $prevYear = (int) $prevDate->year;

        $jeTable = (new JournalEntry())->getTable();
        $hasDetailTable = Schema::hasTable('account_mutation_details');
        $hasMasterTable = Schema::hasTable('account_mutations');

        $jeHasDetailId = $hasDetailTable && Schema::hasColumn($jeTable, 'account_mutation_detail_id');
        $detailHasJournalId = $hasDetailTable && Schema::hasColumn('account_mutation_details', 'journal_entry_id');
        $jeHasMasterId = $hasMasterTable && Schema::hasColumn($jeTable, 'account_mutation_id');

        $detailFkToMaster = null;
        if ($hasDetailTable && $hasMasterTable) {
            $detailFkToMaster = collect(['account_mutation_id', 'mutation_id'])
                ->first(fn ($col) => Schema::hasColumn('account_mutation_details', $col));
        }

        $hasDetailSoftDelete = $hasDetailTable && Schema::hasColumn('account_mutation_details', 'deleted_at');
        $hasMasterSoftDelete = $hasMasterTable && Schema::hasColumn('account_mutations', 'deleted_at');

        $applyMutationJoins = function ($query) use (
            $jeTable,
            $hasDetailTable,
            $hasMasterTable,
            $jeHasDetailId,
            $detailHasJournalId,
            $jeHasMasterId,
            $detailFkToMaster,
            $hasDetailSoftDelete,
            $hasMasterSoftDelete
        ) {
            if ($hasDetailTable && $detailHasJournalId) {
                $query->leftJoin('account_mutation_details as amd', function ($join) use ($jeTable, $hasDetailSoftDelete) {
                    $join->on('amd.journal_entry_id', '=', $jeTable . '.id');
                    if ($hasDetailSoftDelete) {
                        $join->whereNull('amd.deleted_at');
                    }
                });

                if ($hasMasterTable && $detailFkToMaster) {
                    $query->leftJoin('account_mutations as am', function ($join) use ($detailFkToMaster, $hasMasterSoftDelete) {
                        $join->on('am.id', '=', 'amd.' . $detailFkToMaster);
                        if ($hasMasterSoftDelete) {
                            $join->whereNull('am.deleted_at');
                        }
                    });
                }
            } elseif ($hasDetailTable && $jeHasDetailId) {
                $query->leftJoin('account_mutation_details as amd', function ($join) use ($jeTable, $hasDetailSoftDelete) {
                    $join->on('amd.id', '=', $jeTable . '.account_mutation_detail_id');
                    if ($hasDetailSoftDelete) {
                        $join->whereNull('amd.deleted_at');
                    }
                });

                if ($hasMasterTable && $detailFkToMaster) {
                    $query->leftJoin('account_mutations as am', function ($join) use ($detailFkToMaster, $hasMasterSoftDelete) {
                        $join->on('am.id', '=', 'amd.' . $detailFkToMaster);
                        if ($hasMasterSoftDelete) {
                            $join->whereNull('am.deleted_at');
                        }
                    });
                }
            } elseif ($hasMasterTable && $jeHasMasterId) {
                $query->leftJoin('account_mutations as am', function ($join) use ($jeTable, $hasMasterSoftDelete) {
                    $join->on('am.id', '=', $jeTable . '.account_mutation_id');
                    if ($hasMasterSoftDelete) {
                        $join->whereNull('am.deleted_at');
                    }
                });

                if ($hasDetailTable && $detailFkToMaster) {
                    $detailHasCoa = Schema::hasColumn('account_mutation_details', 'coa_id');
                    $jeHasCoa = Schema::hasColumn($jeTable, 'coa_id');

                    $query->leftJoin('account_mutation_details as amd', function ($join) use ($detailFkToMaster, $detailHasCoa, $jeHasCoa, $jeTable, $hasDetailSoftDelete) {
                        $join->on('amd.' . $detailFkToMaster, '=', 'am.id');
                        if ($detailHasCoa && $jeHasCoa) {
                            $join->on('amd.coa_id', '=', $jeTable . '.coa_id');
                        }
                        if ($hasDetailSoftDelete) {
                            $join->whereNull('amd.deleted_at');
                        }
                    });
                }
            }
        };

        $detailNoteExpr = ($hasDetailTable && Schema::hasColumn('account_mutation_details', 'description'))
            ? DB::raw('COALESCE(MAX(amd.description), \'\') as detail_note')
            : DB::raw("'' as detail_note");

        $masterNoteExpr = ($hasMasterTable && Schema::hasColumn('account_mutations', 'note'))
            ? DB::raw('COALESCE(MAX(am.note), \'\') as master_note')
            : DB::raw("'' as master_note");

        // 1. Saldo Akhir & Rincian Aset (Kas 1.01.% & Pools 1.02.%) s.d. akhir bulan terpilih (urut tanggal DESC)
        $assetQuery = JournalEntry::query()
            ->join('coas', $jeTable . '.coa_id', '=', 'coas.id');
        $applyMutationJoins($assetQuery);

        $assetRows = $assetQuery
            ->where($jeTable . '.household_group_id', $groupId)
            ->whereDate($jeTable . '.date', '<=', $endOfSelectedMonth)
            ->where(function ($q) {
                $q->where('coas.number', 'like', '1.01.%')
                    ->orWhere('coas.number', 'like', '1.02.%');
            })
            ->select(
                $jeTable . '.id',
                $jeTable . '.date',
                'coas.number',
                'coas.name',
                $jeTable . '.debit',
                $jeTable . '.credit',
                $detailNoteExpr,
                $masterNoteExpr
            )
            ->groupBy(
                $jeTable . '.id',
                $jeTable . '.date',
                'coas.number',
                'coas.name',
                $jeTable . '.debit',
                $jeTable . '.credit'
            )
            ->orderByDesc($jeTable . '.date')
            ->orderByDesc($jeTable . '.id')
            ->get();

        $cashAccounts = [];
        $poolAccounts = [];
        $totalCashBalance = 0;
        $totalPoolBalance = 0;

        foreach ($assetRows as $a) {
            $number = (string) ($a->number ?? '');
            $name = (string) ($a->name ?? '');
            $balance = (int) ($a->debit ?? 0) - (int) ($a->credit ?? 0);

            $row = [
                'date' => (string) ($a->date ?? ''),
                'label' => $number . ' — ' . $name,
                'balance' => $balance,
                'detail_note' => (string) ($a->detail_note ?? ''),
                'master_note' => (string) ($a->master_note ?? ''),
            ];

            if (str_starts_with($number, '1.01.')) {
                $totalCashBalance += $balance;
                $cashAccounts[] = $row;
            } elseif (str_starts_with($number, '1.02.')) {
                $totalPoolBalance += $balance;
                $poolAccounts[] = $row;
            }
        }

        $assetAccounts = array_merge($cashAccounts, $poolAccounts);
        $totalAssetBalance = $totalCashBalance + $totalPoolBalance;

        // 2. Ringkasan mutasi bulan terpilih (Income, Expense, Belanja, Alokasi Pool bulan ini)
        $monthQuery = JournalEntry::query()
            ->join('coas', $jeTable . '.coa_id', '=', 'coas.id');
        $applyMutationJoins($monthQuery);

        $currentMonthRows = $monthQuery
            ->where($jeTable . '.household_group_id', $groupId)
            ->whereYear($jeTable . '.date', $year)
            ->whereMonth($jeTable . '.date', $month)
            ->select(
                $jeTable . '.id',
                $jeTable . '.date',
                'coas.number',
                'coas.name',
                'coas.type',
                $jeTable . '.debit',
                $jeTable . '.credit',
                $detailNoteExpr,
                $masterNoteExpr
            )
            ->groupBy(
                $jeTable . '.id',
                $jeTable . '.date',
                'coas.number',
                'coas.name',
                'coas.type',
                $jeTable . '.debit',
                $jeTable . '.credit'
            )
            ->orderByDesc($jeTable . '.date')
            ->orderByDesc($jeTable . '.id')
            ->get();

        $totalIncome = 0;
        $totalExpense = 0;
        $totalShopping = 0;
        $totalPoolAllocation = 0;
        $expenseBreakdown = [];

        foreach ($currentMonthRows as $r) {
            $number = (string) ($r->number ?? '');
            $name = (string) ($r->name ?? '');
            $type = (string) ($r->type ?? '');
            $debit = (int) ($r->debit ?? 0);
            $credit = (int) ($r->credit ?? 0);

            if ($type === 'income') {
                $val = max(0, $credit - $debit);
                $totalIncome += $val;
            } elseif ($type === 'expense') {
                $val = $debit - $credit;
                $totalExpense += max(0, $val);

                if (str_starts_with($number, '5.01.01.01') || stripos($name, 'belanja') !== false) {
                    $totalShopping += max(0, $val);
                }

                $expenseBreakdown[] = [
                    'date' => (string) ($r->date ?? ''),
                    'label' => $number . ' — ' . $name,
                    'amount' => $val,
                    'detail_note' => (string) ($r->detail_note ?? ''),
                    'master_note' => (string) ($r->master_note ?? ''),
                ];
            } elseif (str_starts_with($number, '1.02.')) {
                $val = max(0, $debit - $credit);
                $totalPoolAllocation += $val;
            }
        }

        // 3. Total pengeluaran bulan lalu
        $prevExpenseRow = JournalEntry::query()
            ->join('coas', $jeTable . '.coa_id', '=', 'coas.id')
            ->where($jeTable . '.household_group_id', $groupId)
            ->where('coas.type', 'expense')
            ->whereYear($jeTable . '.date', $prevYear)
            ->whereMonth($jeTable . '.date', $prevMonth)
            ->selectRaw('COALESCE(SUM(' . $jeTable . '.debit), 0) - COALESCE(SUM(' . $jeTable . '.credit), 0) as net_expense')
            ->first();

        $prevMonthExpense = max(0, (int) ($prevExpenseRow->net_expense ?? 0));
        $expenseDiff = $totalExpense - $prevMonthExpense;
        $netCashflow = $totalIncome - $totalExpense;

        return view('dashboard.index', [
            'title' => 'Dashboard',
            'breadcrumbs' => [
                'Dashboard',
            ],
            'user' => $user,
            'selectedMonth' => $month,
            'selectedYear' => $year,
            'prevMonth' => $prevMonth,
            'prevYear' => $prevYear,
            'totalAssetBalance' => $totalAssetBalance,
            'totalCashBalance' => $totalCashBalance,
            'totalPoolBalance' => $totalPoolBalance,
            'assetAccounts' => $assetAccounts,
            'cashAccounts' => $cashAccounts,
            'poolAccounts' => $poolAccounts,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'prevMonthExpense' => $prevMonthExpense,
            'expenseDiff' => $expenseDiff,
            'totalShopping' => $totalShopping,
            'totalPoolAllocation' => $totalPoolAllocation,
            'netCashflow' => $netCashflow,
            'expenseBreakdown' => $expenseBreakdown,
        ]);
    }
}
