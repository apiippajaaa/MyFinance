<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gaji = Category::where('name', 'Gaji')->first();
        $makan = Category::where('name', 'Makan')->first();
        $belanja = Category::where('name', 'Belanja')->first();

        foreach (User::all() as $user) {
            $cash = Account::where('user_id', $user->id)->where('name', 'Kas')->first();
            $bank = Account::where('user_id', $user->id)->where('name', 'Bank Mandiri')->first();

            // 🔹 Income
            $income = Transaction::create([
                'user_id' => $user->id,
                'account_id' => $bank->id,
                'category_id' => $gaji->id,
                'type' => 'income',
                'amount' => 3_000_000,
                'description' => 'Gaji Bulanan',
                'date' => now(),
            ]);
            $bank->increment('balance', $income->amount);

            // 🔹 Expense
            $expense = Transaction::create([
                'user_id' => $user->id,
                'account_id' => $cash->id,
                'category_id' => $makan->id,
                'type' => 'expense',
                'amount' => 50_000,
                'description' => 'Makan siang',
                'date' => now(),
            ]);
            $cash->decrement('balance', $expense->amount);

            // 🔹 Transfer antar akun
            $transfer = Transaction::create([
                'user_id' => $user->id,
                'account_id' => $cash->id,
                'related_account_id' => $bank->id,
                'type' => 'transfer',
                'amount' => 500_000,
                'description' => 'Transfer dari Kas ke Bank Mandiri',
                'date' => now()->subDays(2),
            ]);
            $cash->decrement('balance', $transfer->amount);
            $bank->increment('balance', $transfer->amount);

            // 🔹 Custom kategori income
            $bonus = Transaction::create([
                'user_id' => $user->id,
                'account_id' => $bank->id,
                'category_id' => null,
                'custom_category_name' => 'Bonus freelance',
                'type' => 'income',
                'amount' => 800_000,
                'description' => 'Proyek desain logo',
                'date' => now()->subDays(10),
            ]);
            $bank->increment('balance', $bonus->amount);

            // 🔹 Custom kategori expense
            $loan = Transaction::create([
                'user_id' => $user->id,
                'account_id' => $cash->id,
                'category_id' => null,
                'custom_category_name' => 'Pinjaman teman',
                'type' => 'expense',
                'amount' => 100_000,
                'description' => 'Dipinjam oleh Dika',
                'date' => now()->subDays(15),
            ]);
            $cash->decrement('balance', $loan->amount);

            // 🔹 Data acak 6 bulan terakhir
            $months = collect(range(0, 5))->map(fn ($i) => now()->subMonths($i));

            foreach ($months as $month) {
                $income = Transaction::create([
                    'user_id' => $user->id,
                    'account_id' => $bank->id,
                    'category_id' => $gaji->id,
                    'type' => 'income',
                    'amount' => rand(250_000, 350_000),
                    'description' => 'Gaji Bulan ' . $month->format('F'),
                    'date' => $month->copy()->startOfMonth()->addDays(rand(1, 5)),
                ]);
                $bank->increment('balance', $income->amount);

                foreach (range(1, rand(3, 7)) as $j) {
                    $exp = Transaction::create([
                        'user_id' => $user->id,
                        'account_id' => $cash->id,
                        'category_id' => rand(0, 1) ? $makan->id : $belanja->id,
                        'type' => 'expense',
                        'amount' => rand(20_000, 200_000),
                        'description' => 'Pengeluaran harian',
                        'date' => $month->copy()->addDays(rand(1, 25)),
                    ]);
                    $cash->decrement('balance', $exp->amount);
                }
            }
        }
    }
}
