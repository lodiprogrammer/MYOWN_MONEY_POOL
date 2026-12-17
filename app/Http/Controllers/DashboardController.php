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
    public function index(Request $request): View
    {
        $user = Auth::user();
        $userId = (int) ($user->id ?? 0);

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

        // Cek grup yang diikuti user saat ini via users -> group_user -> groups
        $userGroupRows = collect();
        if ($userId > 0 && Schema::hasTable('group_user') && Schema::hasTable('groups')) {
            $ugQuery = DB::table('users as us')
                ->join('group_user as gu', 'gu.user_id', '=', 'us.id')
                ->join('groups as gs', 'gs.id', '=', 'gu.group_id')
                ->where('us.id', $userId);

            if (Schema::hasColumn('users', 'deleted_at')) {
                $ugQuery->whereNull('us.deleted_at');
            }
            if (Schema::hasColumn('groups', 'deleted_at')) {
                $ugQuery->whereNull('gs.deleted_at');
            }

            $userGroupRows = $ugQuery
                ->select(
                    'gs.id as group_id',
                    'gs.name as group_name',
                    'gu.role'
                )
                ->orderByRaw("CASE WHEN gu.role = 'owner' THEN 0 ELSE 1 END")
                ->orderBy('gs.id')
                ->get();
        }

        $activeGroup = $userGroupRows->first(); // null jika user belum masuk grup mana pun
        $groupId = $activeGroup ? (int) $activeGroup->group_id : null;

        // Ambil seluruh anggota dari grup aktif user (jika user sudah punya grup)
        $groupMembers = collect();
        if ($groupId !== null && Schema::hasTable('group_user')) {
            $membersQuery = DB::table('users as us')
                ->leftJoin('group_user as gu', 'gu.user_id', '=', 'us.id')
                ->leftJoin('groups as gs', 'gs.id', '=', 'gu.group_id')
                ->where('gu.group_id', $groupId);

            if (Schema::hasColumn('users', 'deleted_at')) {
                $membersQuery->whereNull('us.deleted_at');
            }

            $groupMembers = $membersQuery
                ->select(
                    'us.id',
                    'us.name',
                    'us.username',
                    'gs.name as group_name',
                    'gu.role'
                )
                ->orderByRaw("CASE WHEN gu.role = 'owner' THEN 0 ELSE 1 END")
                ->orderBy('us.name')
                ->get();
        }

        $cashAccounts = [];
        $poolAccounts = [];
        $assetAccounts = [];
        $totalCashBalance = 0;
        $totalPoolBalance = 0;
        $totalAssetBalance = 0;

        $totalIncome = 0;
        $totalExpense = 0;
        $totalShopping = 0;
        $totalPoolAllocation = 0;
        $expenseBreakdown = [];
        $chartExpenseBreakdown = [];
        $prevMonthExpense = 0;
        $expenseDiff = 0;
        $netCashflow = 0;

        if ($groupId !== null) {
            $jeTable = (new JournalEntry())->getTable();
            $hasMasterTable = Schema::hasTable('account_mutations');
            $hasDetailTable = Schema::hasTable('account_mutation_details');
            $hasJeMasterFk = $hasMasterTable && Schema::hasColumn($jeTable, 'account_mutation_id');
            $hasMasterSoftDelete = $hasMasterTable && Schema::hasColumn('account_mutations', 'deleted_at');
            $hasDetailSoftDelete = $hasDetailTable && Schema::hasColumn('account_mutation_details', 'deleted_at');

            $applyDirectMutationJoins = function ($query) use (
                $jeTable,
                $hasMasterTable,
                $hasDetailTable,
                $hasJeMasterFk,
                $hasMasterSoftDelete,
                $hasDetailSoftDelete
            ) {
                if ($hasJeMasterFk) {
                    $query->leftJoin('account_mutations as am', function ($join) use ($jeTable, $hasMasterSoftDelete) {
                        $join->on('am.id', '=', $jeTable . '.account_mutation_id');
                        if ($hasMasterSoftDelete) {
                            $join->whereNull('am.deleted_at');
                        }
                    });

                    if ($hasDetailTable) {
                        $query->leftJoin('account_mutation_details as amd', function ($join) use ($jeTable, $hasDetailSoftDelete) {
                            $join->on('amd.account_mutation_id', '=', 'am.id')
                                ->on('amd.coa_id', '=', $jeTable . '.coa_id')
                                ->on('amd.debit', '=', $jeTable . '.debit')
                                ->on('amd.credit', '=', $jeTable . '.credit');
                            if ($hasDetailSoftDelete) {
                                $join->whereNull('amd.deleted_at');
                            }
                        });
                    }
                }
            };

            $masterNoteSelect = ($hasMasterTable && $hasJeMasterFk && Schema::hasColumn('account_mutations', 'note'))
                ? 'am.note as master_note'
                : DB::raw("'' as master_note");

            $voucherNumberSelect = ($hasMasterTable && $hasJeMasterFk && Schema::hasColumn('account_mutations', 'voucher_number'))
                ? 'am.voucher_number as voucher_number'
                : DB::raw("'' as voucher_number");

            $detailNoteSelect = ($hasDetailTable && $hasJeMasterFk && Schema::hasColumn('account_mutation_details', 'description'))
                ? 'amd.description as detail_note'
                : DB::raw("'' as detail_note");

            $mutCreatorCol = null;
            $mutUpdaterCol = null;
            if ($hasMasterTable && $hasJeMasterFk) {
                foreach (['created_by', 'user_id'] as $col) {
                    if (Schema::hasColumn('account_mutations', $col)) {
                        $mutCreatorCol = 'am.' . $col;
                        break;
                    }
                }
                foreach (['updated_by', 'modified_by', 'edited_by'] as $col) {
                    if (Schema::hasColumn('account_mutations', $col)) {
                        $mutUpdaterCol = 'am.' . $col;
                        break;
                    }
                }
            }
            $mutCreatorSelect = $mutCreatorCol
                ? ($mutCreatorCol . ' as mut_creator_id')
                : DB::raw('NULL as mut_creator_id');
            $mutUpdaterSelect = $mutUpdaterCol
                ? ($mutUpdaterCol . ' as mut_updater_id')
                : DB::raw('NULL as mut_updater_id');

            $jeCreatorCol = null;
            $jeUpdaterCol = null;
            foreach (['created_by', 'user_id'] as $col) {
                if (Schema::hasColumn($jeTable, $col)) {
                    $jeCreatorCol = $jeTable . '.' . $col;
                    break;
                }
            }
            foreach (['updated_by', 'modified_by', 'edited_by'] as $col) {
                if (Schema::hasColumn($jeTable, $col)) {
                    $jeUpdaterCol = $jeTable . '.' . $col;
                    break;
                }
            }
            $jeCreatorSelect = $jeCreatorCol
                ? ($jeCreatorCol . ' as je_creator_id')
                : DB::raw('NULL as je_creator_id');
            $jeUpdaterSelect = $jeUpdaterCol
                ? ($jeUpdaterCol . ' as je_updater_id')
                : DB::raw('NULL as je_updater_id');

            // 1. Saldo Akhir per COA s.d. akhir bulan terpilih (Kas 1.01.xx & Pools 1.02.xx)
            $coaJournalSums = [];
            $dedupQuery = JournalEntry::query()
                ->join('coas', $jeTable . '.coa_id', '=', 'coas.id');
            $applyDirectMutationJoins($dedupQuery);

            $dedupRows = $dedupQuery
                ->where($jeTable . '.household_group_id', $groupId)
                ->whereDate($jeTable . '.date', '<=', $endOfSelectedMonth)
                ->where(function ($q) {
                    $q->where('coas.number', 'like', '1.01.%')
                        ->orWhere('coas.number', 'like', '1.02.%');
                })
                ->select(
                    $jeTable . '.id as je_id',
                    'coas.id as coa_id',
                    'coas.number',
                    'coas.name',
                    'coas.normal_balance',
                    $jeTable . '.debit',
                    $jeTable . '.credit'
                )
                ->orderBy('coas.number')
                ->get();

            $seenJeIds = [];
            foreach ($dedupRows as $dr) {
                $jeId = (int) $dr->je_id;
                if (isset($seenJeIds[$jeId])) {
                    continue;
                }
                $seenJeIds[$jeId] = true;

                $cId = (int) $dr->coa_id;
                if (!isset($coaJournalSums[$cId])) {
                    $coaJournalSums[$cId] = [
                        'coa_id' => $cId,
                        'number' => (string) ($dr->number ?? ''),
                        'name' => (string) ($dr->name ?? ''),
                        'normal_balance' => (string) ($dr->normal_balance ?? 'debit'),
                        'debit' => 0,
                        'credit' => 0,
                    ];
                }
                $coaJournalSums[$cId]['debit'] += (int) ($dr->debit ?? 0);
                $coaJournalSums[$cId]['credit'] += (int) ($dr->credit ?? 0);
            }

            foreach ($coaJournalSums as $cInfo) {
                $number = $cInfo['number'];
                $name = $cInfo['name'];
                $debit = $cInfo['debit'];
                $credit = $cInfo['credit'];

                $endingBalance = strtolower($cInfo['normal_balance']) === 'credit'
                    ? ($credit - $debit)
                    : ($debit - $credit);

                $item = [
                    'coa_id' => $cInfo['coa_id'],
                    'number' => $number,
                    'name' => $name,
                    'label' => $number . ' — ' . $name,
                    'balance' => $endingBalance,
                ];

                if (str_starts_with($number, '1.01.')) {
                    $totalCashBalance += $endingBalance;
                    $cashAccounts[] = $item;
                } elseif (str_starts_with($number, '1.02.')) {
                    $totalPoolBalance += $endingBalance;
                    $poolAccounts[] = $item;
                }
            }

            $assetAccounts = array_merge($cashAccounts, $poolAccounts);
            $totalAssetBalance = $totalCashBalance + $totalPoolBalance;

            // 2. Ringkasan mutasi bulan terpilih + History Pengeluaran per detail
            $monthQuery = JournalEntry::query()
                ->join('coas', $jeTable . '.coa_id', '=', 'coas.id');
            $applyDirectMutationJoins($monthQuery);

            $currentMonthRows = $monthQuery
                ->where($jeTable . '.household_group_id', $groupId)
                ->whereYear($jeTable . '.date', $year)
                ->whereMonth($jeTable . '.date', $month)
                ->select(
                    $jeTable . '.*',
                    'coas.number',
                    'coas.name',
                    'coas.type',
                    $masterNoteSelect,
                    $voucherNumberSelect,
                    $detailNoteSelect,
                    $mutCreatorSelect,
                    $mutUpdaterSelect,
                    $jeCreatorSelect,
                    $jeUpdaterSelect
                )
                ->orderByDesc($jeTable . '.date')
                ->orderByDesc($jeTable . '.id')
                ->get();

            // Deduplikasi baris jurnal bulan terpilih per je.id agar LEFT JOIN ke amd tidak menggandakan
            $uniqueMonthRows = [];
            $seenMonthJeIds = [];
            $involvedUserIds = [];

            foreach ($currentMonthRows as $r) {
                $jeId = (int) ($r->id ?? 0);
                if ($jeId > 0) {
                    if (isset($seenMonthJeIds[$jeId])) {
                        continue;
                    }
                    $seenMonthJeIds[$jeId] = true;
                }
                $uniqueMonthRows[] = $r;

                $cUid = (int) ($r->mut_creator_id ?? ($r->je_creator_id ?? 0));
                $uUid = (int) ($r->mut_updater_id ?? ($r->je_updater_id ?? 0));
                if ($cUid > 0) {
                    $involvedUserIds[$cUid] = true;
                }
                if ($uUid > 0) {
                    $involvedUserIds[$uUid] = true;
                }
            }

            // Ambil nama akun input & update dari tabel users
            $userNamesMap = [];
            if (!empty($involvedUserIds) && Schema::hasTable('users')) {
                $uQuery = DB::table('users')->whereIn('id', array_keys($involvedUserIds));
                if (Schema::hasColumn('users', 'deleted_at')) {
                    $uQuery->whereNull('deleted_at');
                }
                $uRows = $uQuery->select('id', 'name', 'username')->get();
                foreach ($uRows as $ur) {
                    $display = trim((string) ($ur->name ?? '')) ?: trim((string) ($ur->username ?? ''));
                    if ($display !== '') {
                        $userNamesMap[(int) $ur->id] = $display;
                    }
                }
            }

            // Kelompokkan seluruh baris KREDIT (akun lawan) per account_mutation_id
            $creditsByMutationId = [];
            foreach ($uniqueMonthRows as $r) {
                $mutId = (int) ($r->account_mutation_id ?? 0);
                $credit = (int) ($r->credit ?? 0);
                if ($mutId <= 0 || $credit <= 0) {
                    continue;
                }

                $cNumber = trim((string) ($r->number ?? ''));
                $cName = trim((string) ($r->name ?? 'Akun'));
                $cLabel = $cNumber !== '' ? ($cNumber . ' — ' . $cName) : $cName;
                $cKey = ($cNumber !== '' ? $cNumber . '|' : '') . $cName;

                if (!isset($creditsByMutationId[$mutId])) {
                    $creditsByMutationId[$mutId] = [];
                }
                if (!isset($creditsByMutationId[$mutId][$cKey])) {
                    $creditsByMutationId[$mutId][$cKey] = [
                        'label' => $cLabel,
                        'amount' => 0,
                    ];
                }
                $creditsByMutationId[$mutId][$cKey]['amount'] += $credit;
            }

            $chartMap = [];
            $seenIncomeIds = [];
            $seenExpenseIds = [];
            $seenPoolAllocIds = [];

            foreach ($uniqueMonthRows as $r) {
                $jeId = (int) ($r->id ?? 0);
                $mutId = (int) ($r->account_mutation_id ?? 0);
                $number = (string) ($r->number ?? '');
                $name = (string) ($r->name ?? '');
                $type = (string) ($r->type ?? '');
                $debit = (int) ($r->debit ?? 0);
                $credit = (int) ($r->credit ?? 0);

                $cUid = (int) ($r->mut_creator_id ?? ($r->je_creator_id ?? 0));
                $uUid = (int) ($r->mut_updater_id ?? ($r->je_updater_id ?? 0));
                $creatorName = $userNamesMap[$cUid] ?? '-';
                $updaterName = $uUid > 0 ? ($userNamesMap[$uUid] ?? '') : '';

                $rawDate = (string) ($r->date ?? '');
                $dateOnly = $rawDate !== '' ? substr($rawDate, 0, 10) : '';
                $voucherNumber = trim((string) ($r->voucher_number ?? ''));

                if ($type === 'income') {
                    if ($jeId === 0 || !isset($seenIncomeIds[$jeId])) {
                        if ($jeId > 0) {
                            $seenIncomeIds[$jeId] = true;
                        }
                        $val = max(0, $credit - $debit);
                        $totalIncome += $val;
                    }
                } elseif ($type === 'expense') {
                    $val = $debit - $credit;
                    $label = $number . ' — ' . $name;

                    if ($jeId === 0 || !isset($seenExpenseIds[$jeId])) {
                        if ($jeId > 0) {
                            $seenExpenseIds[$jeId] = true;
                        }
                        $totalExpense += max(0, $val);

                        if (str_starts_with($number, '5.01.01.01') || stripos($name, 'belanja') !== false) {
                            $totalShopping += max(0, $val);
                        }

                        if ($val > 0) {
                            $chartMap[$label] = ($chartMap[$label] ?? 0) + $val;
                        }
                    }

                    // Susun akun lawan (kredit) pada voucher/mutasi yang sama
                    $counterparts = [];
                    if ($mutId > 0 && isset($creditsByMutationId[$mutId]) && $val > 0) {
                        $mutCreditList = array_values($creditsByMutationId[$mutId]);
                        $totalMutCredit = array_sum(array_column($mutCreditList, 'amount'));

                        if ($totalMutCredit > 0) {
                            foreach ($mutCreditList as $mc) {
                                $share = (int) round(((int) $mc['amount'] / $totalMutCredit) * $val);
                                if ($share > 0) {
                                    $counterparts[] = [
                                        'label' => $mc['label'],
                                        'amount' => $share,
                                    ];
                                }
                            }
                        }
                    }

                    $expenseBreakdown[] = [
                        'id' => $jeId,
                        'mutation_id' => $mutId,
                        'voucher_number' => $voucherNumber,
                        'date' => $dateOnly,
                        'label' => $label,
                        'amount' => $val,
                        'master_note' => (string) ($r->master_note ?? ''),
                        'detail_note' => (string) ($r->detail_note ?? ''),
                        'debits' => [
                            [
                                'label' => $label,
                                'amount' => max(0, $val),
                            ],
                        ],
                        'credits' => $counterparts,
                        'sources' => $counterparts,
                        'creator_name' => $creatorName,
                        'created_by_name' => $creatorName,
                        'updater_name' => $updaterName,
                        'updated_by_name' => $updaterName,
                    ];
                } elseif (str_starts_with($number, '1.02.')) {
                    if ($jeId === 0 || !isset($seenPoolAllocIds[$jeId])) {
                        if ($jeId > 0) {
                            $seenPoolAllocIds[$jeId] = true;
                        }
                        $val = max(0, $debit - $credit);
                        $totalPoolAllocation += $val;
                    }
                }
            }

            foreach ($chartMap as $lbl => $amt) {
                $chartExpenseBreakdown[] = [
                    'label' => $lbl,
                    'amount' => $amt,
                ];
            }

            // 3. Total pengeluaran bulan lalu (dedup per je.id bila join menghasilkan >1 baris)
            $prevRows = JournalEntry::query()
                ->join('coas', $jeTable . '.coa_id', '=', 'coas.id')
                ->where($jeTable . '.household_group_id', $groupId)
                ->where('coas.type', 'expense')
                ->whereYear($jeTable . '.date', $prevYear)
                ->whereMonth($jeTable . '.date', $prevMonth)
                ->select($jeTable . '.id as je_id', $jeTable . '.debit', $jeTable . '.credit')
                ->get();

            $seenPrevIds = [];
            $prevNetExpense = 0;
            foreach ($prevRows as $pr) {
                $pId = (int) $pr->je_id;
                if (isset($seenPrevIds[$pId])) {
                    continue;
                }
                $seenPrevIds[$pId] = true;
                $prevNetExpense += ((int) ($pr->debit ?? 0) - (int) ($pr->credit ?? 0));
            }

            $prevMonthExpense = max(0, $prevNetExpense);
            $expenseDiff = $totalExpense - $prevMonthExpense;
            $netCashflow = $totalIncome - $totalExpense;
        }

        return view('dashboard.index', [
            'title' => 'Dashboard',
            'breadcrumbs' => [
                'Dashboard',
            ],
            'user' => $user,
            'activeGroup' => $activeGroup,
            'userGroupRows' => $userGroupRows,
            'groupMembers' => $groupMembers,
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
            'chartExpenseBreakdown' => $chartExpenseBreakdown,
        ]);
    }
}
