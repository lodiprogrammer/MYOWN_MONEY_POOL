<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Facades\Schema;

use function str_starts_with;
use function stripos;

class DashboardController extends Controller
{
    private const DEFAULT_GROUP_ID = 1; // house1

    public function index(Request $request): View
    {
        $user = Auth::user();
        $groupId = self::DEFAULT_GROUP_ID;

        $month = (int)$request->input('month', now()->month);
        $year = (int)$request->input('year', now()->year);

        if ($month < 1 || $month > 12) {
            $month = (int) now()->month;
        }
        if ($year < 2000 || $year > 2100) {
            $year = (int) now()->year;
        }

        $selectedDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endOfSelectedMonth = $selectedDate->copy()->endOfMonth()->toDateString();

        $prevDate = $selectedDate->copy()->subMonth();
        $prevMonth = (int)$prevDate->month;
        $prevYear = (int)$prevDate->year;

        // 1. Saldo Akhir Kumulatif s.d. akhir bulan terpilih (untuk Kas 1.01.xx & Pools 1.02.xx)
        $assetRows = JournalEntry::query()
            ->join('coas', 'journal_entries.coa_id', '=', 'coas.id')
            ->where('journal_entries.household_group_id', $groupId)
            ->whereDate('journal_entries.date', '<=', $endOfSelectedMonth)
            ->where(function ($q) {
                $q->where('coas.number', 'like', '1.01.%')
                        ->orWhere('coas.number', 'like', '1.02.%');
            })
            ->select(
                'coas.id as coa_id',
                'coas.number',
                'coas.name',
                DB::raw('COALESCE(SUM(journal_entries.debit), 0) as total_debit'),
                DB::raw('COALESCE(SUM(journal_entries.credit), 0) as total_credit')
            )
            ->groupBy('coas.id', 'coas.number', 'coas.name')
            ->orderBy('coas.number')
            ->get();

        $cashAccounts = [];
        $poolAccounts = [];
        $totalCashBalance = 0;
        $totalPoolBalance = 0;

        foreach ($assetRows as $a) {
            $number = (string) ($a->number ?? '');
            $name = (string) ($a->name ?? '');
            $balance = (int) ($a->total_debit ?? 0) - (int) ($a->total_credit ?? 0);

            if (str_starts_with($number, '1.01.')) {
                $totalCashBalance += $balance;
                $cashAccounts[] = [
                    'label' => $number . ' — ' .$name,
                    'balance' => $balance,
                ];
            } elseif (str_starts_with($number, '1.02.')) {
                $totalPoolBalance += $balance;
                $poolAccounts[] = [
                    'label' => $number . ' — ' .$name,
                    'balance' => $balance,
                ];
            }
        }

        $totalAssetBalance = $totalCashBalance + $totalPoolBalance;

        // 2. Ringkasan mutasi bulan terpilih (Income, Expense, Belanja, Alokasi Pool bulan ini)
        $currentMonthRows = JournalEntry::query()
            ->join('coas', 'journal_entries.coa_id', '=', 'coas.id')
            ->where('journal_entries.household_group_id', $groupId)
            ->whereYear('journal_entries.date', $year)
            ->whereMonth('journal_entries.date', $month)
            ->select(
                'coas.id as coa_id',
                'coas.number',
                'coas.name',
                'coas.type',
                DB::raw('COALESCE(SUM(journal_entries.debit), 0) as total_debit'),
                DB::raw('COALESCE(SUM(journal_entries.credit), 0) as total_credit')
            )
            ->groupBy('coas.id', 'coas.number', 'coas.name', 'coas.type')
            ->orderBy('coas.number')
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
            $debit = (int) ($r->total_debit ?? 0);
            $credit = (int) ($r->total_credit ?? 0);

            if ($type === 'income') {
                $val = max(0, $credit - $debit);
                $totalIncome += $val;
            } elseif ($type === 'expense') {
                $val = max(0, $debit - $credit);
                $totalExpense += $val;

                if (str_starts_with($number, '5.01.01.01') || stripos($name, 'belanja') !== false) {
                    $totalShopping += $val;
                }

                if ($val > 0) {
                    $expenseBreakdown[] = [
                            'label' => $number . ' — ' .$name,
                            'amount' => $val,
                        ];
                }
            } elseif (str_starts_with($number, '1.02.')) {
                $val = max(0, $debit - $credit);
                $totalPoolAllocation += $val;
            }
        }

        // 3. Total pengeluaran bulan lalu (untuk perbandingan bulan kemarin vs bulan ini)
        $prevExpenseRow = JournalEntry::query()
            ->join('coas', 'journal_entries.coa_id', '=', 'coas.id')
            ->where('journal_entries.household_group_id', $groupId)
            ->where('coas.type', 'expense')
            ->whereYear('journal_entries.date', $prevYear)
            ->whereMonth('journal_entries.date', $prevMonth)
            ->selectRaw('COALESCE(SUM(journal_entries.debit), 0) - COALESCE(SUM(journal_entries.credit), 0) as net_expense')
            ->first();

        $prevMonthExpense = max(0, (int) ($prevExpenseRow->net_expense ?? 0));
        $expenseDiff = $totalExpense - $prevMonthExpense;
        $netCashflow = $totalIncome - $totalExpense;

        $jeTable = (new JournalEntry())->getTable();

        // Deteksi aman nama kolom note detail & note master pada tabel journal_entries
        $detailNoteCol = collect(['note', 'detail_note', 'description', 'memo', 'remark'])
            ->first(fn ($col) => Schema::hasColumn($jeTable, $col));

        $masterNoteCol = collect(['master_note', 'header_note', 'voucher_note', 'notes'])
            ->first(fn ($col) => Schema::hasColumn($jeTable, $col));

        $selectCols = [
            $jeTable . '.id',
            $jeTable . '.date',
            $jeTable . '.coa_id',
            $jeTable . '.debit',
            $jeTable . '.credit',
            'coas.number as coa_number',
            'coas.name as coa_name',
            'coas.type as coa_type',
        ];

        $selectCols[] = $detailNoteCol
            ? $jeTable . '.' . $detailNoteCol . ' as detail_note'
            : DB::raw("'' as detail_note");

        $selectCols[] = $masterNoteCol
            ? $jeTable . '.' . $masterNoteCol . ' as master_note'
            : DB::raw("'' as master_note");

        // Rincian baris mutasi Aset (1.01.% & 1.02.%) s.d. akhir bulan terpilih, urut tanggal desc
        $assetTxRows = JournalEntry::query()
            ->join('coas', $jeTable . '.coa_id', '=', 'coas.id')
            ->where($jeTable . '.household_group_id', $groupId)
            ->whereDate($jeTable . '.date', '<=', $endOfSelectedMonth)
            ->where(function ($q) {
                $q->where('coas.number', 'like', '1.01.%')
                    ->orWhere('coas.number', 'like', '1.02.%');
            })
            ->select($selectCols)
            ->orderByDesc($jeTable . '.date')
            ->orderByDesc($jeTable . '.id')
            ->get();

        $assetTransactions = [];
        $cashTransactions = [];
        $poolTransactions = [];

        foreach ($assetTxRows as $tx) {
            $num = (string) ($tx->coa_number ?? '');
            $debit = (int) ($tx->debit ?? 0);
            $credit = (int) ($tx->credit ?? 0);
            $net = $debit - $credit;

            $item = [
                'date' => (string) ($tx->date ?? ''),
                'coa' => $num . ' — ' . (string) ($tx->coa_name ?? ''),
                'debit' => $debit,
                'credit' => $credit,
                'amount' => $net,
                'detail_note' => (string) ($tx->detail_note ?? ''),
                'master_note' => (string) ($tx->master_note ?? ''),
            ];

            $assetTransactions[] = $item;

            if (str_starts_with($num, '1.01.')) {
                $cashTransactions[] = $item;
            } elseif (str_starts_with($num, '1.02.')) {
                $poolTransactions[] = $item;
            }
        }

        // Rincian baris mutasi Pengeluaran (coas.type = 'expense') bulan terpilih, urut tanggal desc
        $expenseTxRows = JournalEntry::query()
            ->join('coas', $jeTable . '.coa_id', '=', 'coas.id')
            ->where($jeTable . '.household_group_id', $groupId)
            ->where('coas.type', 'expense')
            ->whereYear($jeTable . '.date', $year)
            ->whereMonth($jeTable . '.date', $month)
            ->select($selectCols)
            ->orderByDesc($jeTable . '.date')
            ->orderByDesc($jeTable . '.id')
            ->get();

        $expenseTransactions = [];
        foreach ($expenseTxRows as $tx) {
            $num = (string) ($tx->coa_number ?? '');
            $debit = (int) ($tx->debit ?? 0);
            $credit = (int) ($tx->credit ?? 0);
            $netExpense = $debit - $credit;

            $expenseTransactions[] = [
                'date' => (string) ($tx->date ?? ''),
                'coa' => $num . ' — ' . (string) ($tx->coa_name ?? ''),
                'debit' => $debit,
                'credit' => $credit,
                'amount' => $netExpense,
                'detail_note' => (string) ($tx->detail_note ?? ''),
                'master_note' => (string) ($tx->master_note ?? ''),
            ];
        }

        $modalTransactions = [
            'assets' => $assetTransactions,
            'cash' => $cashTransactions,
            'pools' => $poolTransactions,
            'expenses' => $expenseTransactions,
        ];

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
