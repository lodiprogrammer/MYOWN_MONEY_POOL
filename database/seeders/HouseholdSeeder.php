<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class HouseholdSeeder extends Seeder
{
    public function run(): void
    {
        $group = Group::firstOrCreate(['name' => 'house1']);

        $members = [
            ['name' => 'Lodi',   'username' => 'lodi',   'env' => 'SEED_PASSWORD_LODI',   'role' => 'owner'],
            ['name' => 'Reggie', 'username' => 'reggie', 'env' => 'SEED_PASSWORD_REGGIE', 'role' => 'member'],
        ];

        foreach ($members as $m) {
            $user = User::firstOrNew(['username' => $m['username']]);

            if (! $user->exists) {
                $plain = env($m['env']) ?: Str::password(16, symbols: false);
                $user->name = $m['name'];
                $user->password = $plain; // di-hash otomatis oleh cast 'hashed'
                $user->save();

                if (! env($m['env'])) {
                    $this->command->warn("{$m['username']} password: {$plain}  (catat sekarang)");
                }
            }

            $user->groups()->syncWithoutDetaching([$group->id => ['role' => $m['role']]]);
        }
    }
}
