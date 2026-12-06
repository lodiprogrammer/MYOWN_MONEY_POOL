<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>General Ledger — {{ $data['dates'] ?? '' }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11pt; color: #111; margin: 20px; }
        .judul { text-align: center; margin-bottom: 16px; }
        .judul2 { font-size: 13pt; font-weight: bold; line-height: 1.4; }
        table.gl-table { width: 100%; border-collapse: collapse; margin-bottom: 22px; font-size: 10pt; }
        th.header { background: #f3f4f6; border: 1px solid #9ca3af; padding: 6px 8px; }
        td.detail, td.detail2 { border: 1px solid #d1d5db; padding: 5px 8px; }
        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 12px;">
        <button onclick="window.print()">Print Sekarang</button>
    </div>

    <div class="judul">
        <div class="judul2">
            {{ $groupName ?? 'MYOWN_MONEY_POOL' }}<br>
            GENERAL LEDGER<br>
            {{ $data['chartOfAccount'] ?? 'ALL' }}<br>
            PERIODE <b>{{ strtoupper($data['dates'] ?? '') }}</b>
        </div>
        <hr style="border-top: 2px double #000; margin-top: 10px;">
    </div>

    @if (count($data['tables']) > 0)
        @foreach ($data['tables'] as $table)
            <table class="gl-table">
                <tbody>
                    <tr>
                        <th colspan="4" class="header text-left">{{ $table['name'] }}</th>
                        <th colspan="2" class="header text-left">{{ $table['number'] }}</th>
                    </tr>
                    <tr>
                        <th class="header text-center" style="width:12%">Date</th>
                        <th class="header text-center" style="width:16%">Voucher No.</th>
                        <th class="header text-left">Description</th>
                        <th class="header text-right" style="width:14%">Debit</th>
                        <th class="header text-right" style="width:14%">Credit</th>
                        <th class="header text-right" style="width:16%">Balance</th>
                    </tr>

                    @php
                        $initBal = ($table['initialBalance']['totalDebit'] ?? 0) - ($table['initialBalance']['totalCredit'] ?? 0);
                    @endphp
                    <tr>
                        <td class="detail text-center"></td>
                        <td class="detail text-center"></td>
                        <td class="detail text-left">Initial Balance</td>
                        <td class="detail text-right">0</td>
                        <td class="detail text-right">0</td>
                        <td class="detail text-right">
                            {{ $initBal > 0 ? number_format($initBal, 0, ',', '.') . ' DB' : ($initBal < 0 ? number_format(abs($initBal), 0, ',', '.') . ' CR' : '0') }}
                        </td>
                    </tr>

                    @php $prevDate = ''; @endphp
                    @foreach ($table['details'] as $row)
                        <tr>
                            @if ($prevDate !== $row['date'])
                                @php $prevDate = $row['date']; @endphp
                                <td class="detail2 text-center">{{ $row['date'] }}</td>
                            @else
                                <td class="detail2"></td>
                            @endif
                            <td class="detail text-center">{{ $row['number'] }}</td>
                            <td class="detail text-left">{{ $row['description'] }}</td>
                            <td class="detail text-right">{{ number_format($row['totalDebit'], 0, ',', '.') }}</td>
                            <td class="detail text-right">{{ number_format($row['totalCredit'], 0, ',', '.') }}</td>
                            <td class="detail text-right">
                                {{ $row['totalDebitBalance'] > 0 ? number_format($row['totalDebitBalance'], 0, ',', '.') . ' DB' : ($row['totalCreditBalance'] > 0 ? number_format($row['totalCreditBalance'], 0, ',', '.') . ' CR' : '0') }}
                            </td>
                        </tr>
                    @endforeach

                    <tr class="font-bold">
                        <td class="detail"></td>
                        <td colspan="2" class="detail text-center">Total</td>
                        <td class="detail text-right">{{ number_format($table['totalDebit'], 0, ',', '.') }}</td>
                        <td class="detail text-right">{{ number_format($table['totalCredit'], 0, ',', '.') }}</td>
                        <td class="detail"></td>
                    </tr>

                    <tr class="font-bold">
                        <td class="detail"></td>
                        <td colspan="2" class="detail text-center">Ending Balance</td>
                        <td class="detail text-right">0</td>
                        <td class="detail text-right">0</td>
                        <td class="detail text-right">
                            @php
                                $endDb = $table['endingDebitBalance'] ?? 0;
                                $endCr = $table['endingCreditBalance'] ?? 0;
                            @endphp
                            {{ $endDb > 0 ? number_format($endDb, 0, ',', '.') . ' DB' : ($endCr > 0 ? number_format($endCr, 0, ',', '.') . ' CR' : '0') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        @endforeach
    @else
        <p class="text-center">No data available</p>
    @endif

    <div style="margin-top: 20px; font-size: 9pt; text-align: center;">
        Printed on: {{ date('d-m-Y H:i:s') }}
    </div>
</body>
</html>