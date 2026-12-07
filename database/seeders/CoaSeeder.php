<?php

namespace Database\Seeders;

use App\Models\Coa;
use Illuminate\Database\Seeder;

class CoaSeeder extends Seeder
{
    public function run(): void
    {
        $groupId = 1; // house1

        $items = [
            // Kas & Dompet (type: asset, normal_balance: debit, group_id: 1)
            ['number' => '1.01.01.01', 'name' => 'Kas Lodi', 'type' => 'asset', 'normal_balance' => 'debit', 'group_id' => 1],
            ['number' => '1.01.01.02', 'name' => 'Kas Reggie', 'type' => 'asset', 'normal_balance' => 'debit', 'group_id' => 1],
            ['number' => '1.01.01.03', 'name' => 'Kas Bersama', 'type' => 'asset', 'normal_balance' => 'debit', 'group_id' => 1],

            // Pools / Sinking Fund (type: asset, normal_balance: debit, group_id: 2)
            ['number' => '1.02.01.01', 'name' => 'Pool Dana Darurat', 'type' => 'asset', 'normal_balance' => 'debit', 'group_id' => 2],
            ['number' => '1.02.01.02', 'name' => 'Pool Buy Home', 'type' => 'asset', 'normal_balance' => 'debit', 'group_id' => 2],
            ['number' => '1.02.01.03', 'name' => 'Pool Liburan Besar', 'type' => 'asset', 'normal_balance' => 'debit', 'group_id' => 2],
            ['number' => '1.02.01.04', 'name' => 'Pool Jalan-Jalan Kecil', 'type' => 'asset', 'normal_balance' => 'debit', 'group_id' => 2],
            ['number' => '1.02.01.05', 'name' => 'Pool Kesehatan / Obat', 'type' => 'asset', 'normal_balance' => 'debit', 'group_id' => 2],
            ['number' => '1.02.01.06', 'name' => 'Pool Perawatan Motor', 'type' => 'asset', 'normal_balance' => 'debit', 'group_id' => 2],
            ['number' => '1.02.01.07', 'name' => 'Pool Belanja Pribadi', 'type' => 'asset', 'normal_balance' => 'debit', 'group_id' => 2],

            // Pemasukan (type: income, normal_balance: credit, group_id: 4)
            ['number' => '4.01.01.01', 'name' => 'Pemasukan Gaji', 'type' => 'income', 'normal_balance' => 'credit', 'group_id' => 4],
            ['number' => '4.01.01.99', 'name' => 'Pemasukan Lain-lain', 'type' => 'income', 'normal_balance' => 'credit', 'group_id' => 4],

            // Pengeluaran (type: expense, normal_balance: debit, group_id: 5)
            ['number' => '5.01.01.01', 'name' => 'Pengeluaran Belanja', 'type' => 'expense', 'normal_balance' => 'debit', 'group_id' => 5],
            ['number' => '5.01.01.02', 'name' => 'Pengeluaran Makan & Jajan', 'type' => 'expense', 'normal_balance' => 'debit', 'group_id' => 5],
            ['number' => '5.01.01.03', 'name' => 'Pengeluaran Transport', 'type' => 'expense', 'normal_balance' => 'debit', 'group_id' => 5],
            ['number' => '5.01.01.04', 'name' => 'Pengeluaran Rumah Tangga', 'type' => 'expense', 'normal_balance' => 'debit', 'group_id' => 5],
            ['number' => '5.01.01.99', 'name' => 'Pengeluaran Lain-lain', 'type' => 'expense', 'normal_balance' => 'debit', 'group_id' => 5],
        ];

        foreach ($items as $item) {
            Coa::withTrashed()->updateOrCreate(
                [
                    'household_group_id' => $groupId,
                    'number' => $item['number'],
                ],
                [
                    'name' => $item['name'],
                    'type' => $item['type'],
                    'normal_balance' => $item['normal_balance'],
                    'group_id' => $item['group_id'],
                    'is_active' => true,
                    'deleted_at' => null,
                ]
            );
        }
    }
}
