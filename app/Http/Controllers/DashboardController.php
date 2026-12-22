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

        // 1. Grup aktif user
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

        $activeGroup = $userGroupRows->first();
        $groupId = $activeGroup ? (int) $activeGroup->group_id : null;

        // 2. Anggota grup aktif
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

            // A. Saldo Kas (1.01.xx) & Pool (1.02.xx) langsung di-SUM per COA
            $balanceRows = JournalEntry::query()
                ->join('coas', $jeTable . '.coa_id', '=', 'coas.id')
                ->where($jeTable . '.household_group_id', $groupId)
                ->whereDate($jeTable . '.date', '<=', $endOfSelectedMonth)
                ->where(function ($q) {
                    $q->where('coas.number', 'like', '1.01.%')
                        ->orWhere('coas.number', 'like', '1.02.%');
                })
                ->select(
                    'coas.id as coa_id',
                    'coas.number',
                    'coas.name',
                    'coas.normal_balance',
                    DB::raw('COALESCE(SUM(' . $jeTable . '.debit), 0) as sum_debit'),
                    DB::raw('COALESCE(SUM(' . $jeTable . '.credit), 0) as sum_credit')
                )
                ->groupBy('coas.id', 'coas.number', 'coas.name', 'coas.normal_balance')
                ->orderBy('coas.number')
                ->get();

            foreach ($balanceRows as $br) {
                $number = (string) ($br->number ?? '');
                $name = (string) ($br->name ?? '');
                $debit = (int) ($br->sum_debit ?? 0);
                $credit = (int) ($br->sum_credit ?? 0);

                $endingBalance = strtolower((string) ($br->normal_balance ?? 'debit')) === 'credit'
                    ? ($credit - $debit)
                    : ($debit - $credit);

                $item = [
                    'coa_id' => (int) $br->coa_id,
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

            // B. Mutasi bulan terpilih (ambil kolom seperlunya saja)
            $monthQuery = JournalEntry::query()
                ->join('coas', $jeTable . '.coa_id', '=', 'coas.id');

            if ($hasJeMasterFk) {
                $monthQuery->leftJoin('account_mutations as am', function ($join) use ($jeTable, $hasMasterSoftDelete) {
                    $join->on('am.id', '=', $jeTable . '.account_mutation_id');
                    if ($hasMasterSoftDelete) {
                        $join->whereNull('am.deleted_at');
                    }
                });
            }

            $selectCols = [
                $jeTable . '.id',
                $jeTable . '.account_mutation_id',
                $jeTable . '.coa_id',
                $jeTable . '.date',
                $jeTable . '.debit',
                $jeTable . '.credit',
                'coas.number',
                'coas.name',
                'coas.type',
            ];

            if ($hasMasterTable && $hasJeMasterFk && Schema::hasColumn('account_mutations', 'note')) {
                $selectCols[] = 'am.note as master_note';
            } else {
                $selectCols[] = DB::raw("'' as master_note");
            }

            if ($hasMasterTable && $hasJeMasterFk && Schema::hasColumn('account_mutations', 'voucher_number')) {
                $selectCols[] = 'am.voucher_number as voucher_number';
            } else {
                $selectCols[] = DB::raw("'' as voucher_number");
            }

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
            $selectCols[] = $mutCreatorCol ? ($mutCreatorCol . ' as mut_creator_id') : DB::raw('NULL as mut_creator_id');
            $selectCols[] = $mutUpdaterCol ? ($mutUpdaterCol . ' as mut_updater_id') : DB::raw('NULL as mut_updater_id');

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
            $selectCols[] = $jeCreatorCol ? ($jeCreatorCol . ' as je_creator_id') : DB::raw('NULL as je_creator_id');
            $selectCols[] = $jeUpdaterCol ? ($jeUpdaterCol . ' as je_updater_id') : DB::raw('NULL as je_updater_id');

            $monthRows = $monthQuery
                ->where($jeTable . '.household_group_id', $groupId)
                ->whereYear($jeTable . '.date', $year)
                ->whereMonth($jeTable . '.date', $month)
                ->select($selectCols)
                ->orderByDesc($jeTable . '.date')
                ->orderByDesc($jeTable . '.id')
                ->get();

            // Ambil description dari account_mutation_details dengan token unik per baris detail
            // agar matching (account_mutation_id, coa_id, nominal debit/credit) tidak saling menimpa
            $detailPoolByMutAndCoaExact = [];
            $detailPoolByMutAndCoa = [];
            $detailNotesByMut = [];

            if ($hasDetailTable && $hasJeMasterFk && Schema::hasColumn('account_mutation_details', 'description')) {
                $mutIds = $monthRows->pluck('account_mutation_id')->filter()->unique()->values()->all();
                if (!empty($mutIds)) {
                    $detQuery = DB::table('account_mutation_details')
                        ->whereIn('account_mutation_id', $mutIds);
                    if ($hasDetailSoftDelete) {
                        $detQuery->whereNull('deleted_at');
                    }

                    $hasDetId = Schema::hasColumn('account_mutation_details', 'id');
                    $hasDetDebit = Schema::hasColumn('account_mutation_details', 'debit');
                    $hasDetCredit = Schema::hasColumn('account_mutation_details', 'credit');
                    $hasDetAmount = Schema::hasColumn('account_mutation_details', 'amount');

                    $detCols = ['account_mutation_id', 'coa_id', 'description'];
                    if ($hasDetId) {
                        $detCols[] = 'id';
                    }
                    if ($hasDetDebit) {
                        $detCols[] = 'debit';
                    }
                    if ($hasDetCredit) {
                        $detCols[] = 'credit';
                    }
                    if ($hasDetAmount) {
                        $detCols[] = 'amount';
                    }

                    $detOrderCol = $hasDetId ? 'id' : 'account_mutation_id';

                    $seq = 0;
                    foreach ($detQuery->select($detCols)->orderBy($detOrderCol)->get() as $dRow) {
                        $desc = trim((string) ($dRow->description ?? ''));
                        if ($desc === '') {
                            continue;
                        }

                        $seq++;
                        $token = $hasDetId ? ('id:' . (int) $dRow->id) : ('seq:' . $seq);
                        $mId = (int) $dRow->account_mutation_id;
                        $cId = (int) $dRow->coa_id;

                        $detDebit = $hasDetDebit ? (int) round((float) ($dRow->debit ?? 0)) : 0;
                        $detCredit = $hasDetCredit ? (int) round((float) ($dRow->credit ?? 0)) : 0;
                        $detAmount = $hasDetAmount ? (int) round((float) ($dRow->amount ?? 0)) : 0;

                        $entry = [
                            'token' => $token,
                            'description' => $desc,
                        ];

                        $detailPoolByMutAndCoa[$mId][$cId][] = $entry;
                        $detailNotesByMut[$mId][] = $desc;

                        $candidateKeys = [];
                        if ($detDebit > 0) {
                            $candidateKeys[] = 'd:' . $detDebit;
                            $candidateKeys[] = 'a:' . $detDebit;
                        }
                        if ($detCredit > 0) {
                            $candidateKeys[] = 'c:' . $detCredit;
                            $candidateKeys[] = 'a:' . $detCredit;
                        }
                        if ($detAmount > 0) {
                            $candidateKeys[] = 'a:' . $detAmount;
                            $candidateKeys[] = 'd:' . $detAmount;
                            $candidateKeys[] = 'c:' . $detAmount;
                        }

                        foreach (array_unique($candidateKeys) as $amtKey) {
                            $detailPoolByMutAndCoaExact[$mId][$cId][$amtKey][] = $entry;
                        }
                    }
                }
            }

            // Kumpulkan ID user input & update
            $involvedUserIds = [];
            $creditsByMutationId = [];

            foreach ($monthRows as $r) {
                $cUid = (int) ($r->mut_creator_id ?? ($r->je_creator_id ?? 0));
                $uUid = (int) ($r->mut_updater_id ?? ($r->je_updater_id ?? 0));
                if ($cUid > 0) {
                    $involvedUserIds[$cUid] = true;
                }
                if ($uUid > 0) {
                    $involvedUserIds[$uUid] = true;
                }

                $mutId = (int) ($r->account_mutation_id ?? 0);
                $credit = (int) ($r->credit ?? 0);
                if ($mutId > 0 && $credit > 0) {
                    $cNumber = trim((string) ($r->number ?? ''));
                    $cName = trim((string) ($r->name ?? 'Akun'));
                    $cLabel = $cNumber !== '' ? ($cNumber . ' — ' . $cName) : $cName;
                    $cKey = ($cNumber !== '' ? $cNumber . '|' : '') . $cName;

                    if (!isset($creditsByMutationId[$mutId][$cKey])) {
                        $creditsByMutationId[$mutId][$cKey] = [
                            'label' => $cLabel,
                            'amount' => 0,
                        ];
                    }
                    $creditsByMutationId[$mutId][$cKey]['amount'] += $credit;
                }
            }

            $userNamesMap = [];
            if (!empty($involvedUserIds) && Schema::hasTable('users')) {
                $uQuery = DB::table('users')->whereIn('id', array_keys($involvedUserIds));
                if (Schema::hasColumn('users', 'deleted_at')) {
                    $uQuery->whereNull('deleted_at');
                }
                foreach ($uQuery->select('id', 'name', 'username')->get() as $ur) {
                    $display = trim((string) ($ur->name ?? '')) ?: trim((string) ($ur->username ?? ''));
                    if ($display !== '') {
                        $userNamesMap[(int) $ur->id] = $display;
                    }
                }
            }

            $usedDetailTokens = [];
            $chartMap = [];

            foreach ($monthRows as $r) {
                $jeId = (int) ($r->id ?? 0);
                $mutId = (int) ($r->account_mutation_id ?? 0);
                $coaId = (int) ($r->coa_id ?? 0);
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

                $detailNote = '';
                if ($mutId > 0) {
                    $jeKeys = [];
                    if ($debit > 0) {
                        $jeKeys[] = 'd:' . $debit;
                        $jeKeys[] = 'a:' . $debit;
                    }
                    if ($credit > 0) {
                        $jeKeys[] = 'c:' . $credit;
                        $jeKeys[] = 'a:' . $credit;
                    }

                    // 1. Prioritas utama: mutasi + coa_id + nominal debit/credit (belum terpakai)
                    foreach ($jeKeys as $k) {
                        $candidates = $detailPoolByMutAndCoaExact[$mutId][$coaId][$k] ?? [];
                        foreach ($candidates as $cand) {
                            $tok = $cand['token'];
                            if (!isset($usedDetailTokens[$tok])) {
                                $usedDetailTokens[$tok] = true;
                                $detailNote = $cand['description'];
                                break 2;
                            }
                        }
                    }

                    // 2. Fallback: mutasi + coa_id (belum terpakai)
                    if ($detailNote === '' && !empty($detailPoolByMutAndCoa[$mutId][$coaId])) {
                        foreach ($detailPoolByMutAndCoa[$mutId][$coaId] as $cand) {
                            $tok = $cand['token'];
                            if (!isset($usedDetailTokens[$tok])) {
                                $usedDetailTokens[$tok] = true;
                                $detailNote = $cand['description'];
                                break;
                            }
                        }
                    }

                    // 3. Fallback terakhir: catatan pertama di mutasi yang sama
                    if ($detailNote === '' && !empty($detailNotesByMut[$mutId])) {
                        $detailNote = (string) $detailNotesByMut[$mutId][0];
                    }
                }

                if ($type === 'income') {
                    $totalIncome += max(0, $credit - $debit);
                } elseif ($type === 'expense') {
                    $val = $debit - $credit;
                    $label = $number . ' — ' . $name;

                    $totalExpense += max(0, $val);
                    if (str_starts_with($number, '5.01.01.01') || stripos($name, 'belanja') !== false) {
                        $totalShopping += max(0, $val);
                    }
                    if ($val > 0) {
                        $chartMap[$label] = ($chartMap[$label] ?? 0) + $val;
                    }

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
                        'detail_note' => $detailNote,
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
                    $totalPoolAllocation += max(0, $debit - $credit);
                }
            }

            foreach ($chartMap as $lbl => $amt) {
                $chartExpenseBreakdown[] = [
                    'label' => $lbl,
                    'amount' => $amt,
                ];
            }

            // C. Pengeluaran bulan lalu via agregasi SQL
            $prevRow = JournalEntry::query()
                ->join('coas', $jeTable . '.coa_id', '=', 'coas.id')
                ->where($jeTable . '.household_group_id', $groupId)
                ->where('coas.type', 'expense')
                ->whereYear($jeTable . '.date', $prevYear)
                ->whereMonth($jeTable . '.date', $prevMonth)
                ->selectRaw('COALESCE(SUM(' . $jeTable . '.debit - ' . $jeTable . '.credit), 0) as net_expense')
                ->first();

            $prevMonthExpense = max(0, (int) ($prevRow->net_expense ?? 0));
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
