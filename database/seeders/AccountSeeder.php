<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            $accounts = [
                [
                    'user_id' => $user->id,
                    'name' => 'Kas',
                    'type' => 'cash',
                    'balance' => 5000000,
                ],
                [
                    'user_id' => $user->id,
                    'name' => 'Bank Mandiri',
                    'type' => 'bank',
                    'balance' => 2000000,
                ],
                [
                    'user_id' => $user->id,
                    'name' => 'E-Wallet Dana',
                    'type' => 'ewallet',
                    'balance' => 150000,
                ],
            ];

            foreach ($accounts as $acc) {
                Account::create($acc);
            }
        }
    }
}
