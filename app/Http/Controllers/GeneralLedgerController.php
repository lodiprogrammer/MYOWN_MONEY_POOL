<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GeneralLedgerController extends Controller
{
    private const DEFAULT_GROUP_ID = 1; // house1

    public function index(): View
    {
        $coas = Coa::forGroup(self::DEFAULT_GROUP_ID)
            ->active()
            ->orderBy('number')
            ->get(['id', 'number', 'name']);

        return view('general-ledger.index', [
            'title' => 'General Ledger',
            'breadcrumbs' => [
                route('dashboard') => 'Dashboard',
                'General Ledger',
            ],
            'coas' => $coas,
            'defaultMonth' => now()->format('m'),
            'defaultYear' => now()->format('Y'),
        ]);
    }

    public function print(Request $request): View
    {
        $groupId = self::DEFAULT_GROUP_ID;
        $month = $request->input('month');
        $year = (int) ($request->input('year') ?: now()->year);

        $accountIds = collect(explode(',', (string) $request->input('accounts', '')))
            ->map(fn ($v) => (int) trim($v))
            ->filter(fn ($v) => $v > 0)
            ->unique()
            ->values();

        $coaQuery = Coa::forGroup($groupId)->orderBy('number');
        if ($accountIds->isNotEmpty()) {
            $coaQuery->whereIn('id', $accountIds);
        }
        $coas = $coaQuery->get();

        // Tentukan batas awal periode untuk menghitung Initial Balance
        $periodStart = null;
        $periodEnd = null;
        $periodLabel = 'SEMUA PERIODE';

        if ($month && preg_match('/^(0[1-9]|1[0-2])$/', (string) $month)) {
            $periodStart = sprintf('%04d-%s-01', $year, $month);
            $periodEnd = date('Y-m-t', strtotime($periodStart));
            $periodLabel = date('F Y', strtotime($periodStart));
        } elseif ($request->filled('year')) {
            $periodStart = sprintf('%04d-01-01', $year);
            $periodEnd = sprintf('%04d-12-31', $year);
            $periodLabel = 'TAHUN ' . $year;
        }

        $tables = [];

        foreach ($coas as $coa) {
            $initDebit = 0;
            $initCredit = 0;

            if ($periodStart) {
                $initRow = JournalEntry::where('household_group_id', $groupId)
                    ->where('coa_id', $coa->id)
                    ->whereDate('date', '<', $periodStart)
                    ->selectRaw('COALESCE(SUM(debit), 0) as d, COALESCE(SUM(credit), 0) as c')
                    ->first();

                $initDebit = (int) ($initRow->d ?? 0);
                $initCredit = (int) ($initRow->c ?? 0);
            }

            $entriesQuery = JournalEntry::where('household_group_id', $groupId)
                ->where('coa_id', $coa->id)
                ->orderBy('date')
                ->orderBy('id');

            if ($periodStart && $periodEnd) {
                $entriesQuery->whereBetween('date', [$periodStart, $periodEnd]);
            }

            $entries = $entriesQuery->get();

            $runningNet = $initDebit - $initCredit;
            $periodDebit = 0;
            $periodCredit = 0;
            $details = [];

            foreach ($entries as $e) {
                $d = (int) $e->debit;
                $c = (int) $e->credit;
                $periodDebit += $d;
                $periodCredit += $c;
                $runningNet += ($d - $c);

                $details[] = [
                    'date' => optional($e->date)->format('Y-m-d') ?? '-',
                    'number' => $e->number,
                    'description' => $e->description ?: '-',
                    'totalDebit' => $d,
                    'totalCredit' => $c,
                    'totalDebitBalance' => $runningNet > 0 ? $runningNet : 0,
                    'totalCreditBalance' => $runningNet < 0 ? abs($runningNet) : 0,
                ];
            }

            $endingNet = ($initDebit - $initCredit) + ($periodDebit - $periodCredit);

            $tables[] = [
                'name' => $coa->name,
                'number' => $coa->number,
                'initialBalance' => [
                    'totalDebit' => $initDebit,
                    'totalCredit' => $initCredit,
                ],
                'details' => $details,
                'totalDebit' => $periodDebit,
                'totalCredit' => $periodCredit,
                'endingDebitBalance' => $endingNet > 0 ? $endingNet : 0,
                'endingCreditBalance' => $endingNet < 0 ? abs($endingNet) : 0,
            ];
        }

        $coaTitle = $accountIds->isEmpty()
            ? 'ALL ACCOUNTS'
            : $coas->map(fn ($c) => $c->number . ' - ' . $c->name)->implode(', ');

        return view('general-ledger.print', [
            'groupName' => 'MYOWN_MONEY_POOL — house1',
            'data' => [
                'chartOfAccount' => $coaTitle,
                'dates' => $periodLabel,
                'tables' => $tables,
            ],
        ]);
    }
}
