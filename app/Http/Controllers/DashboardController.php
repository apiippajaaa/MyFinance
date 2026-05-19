<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();
        if (!$user) abort(403);

        // Ambil semua transaksi user
        $transactions = $user->transactions()->get();

        $total_balance = $user->accounts()->sum('balance');

        $income_this_month = $transactions
            ->where('type', 'income')
            ->whereBetween('date', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('amount');

        $expense_this_month = $transactions
            ->where('type', 'expense')
            ->whereBetween('date', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('amount');

        $recent_transactions = $transactions
            ->sortByDesc('date')
            ->take(5)
            ->values();

        // 🔹 Buat 6 bulan terakhir
        $months = collect(range(0, 5))->map(fn ($i) => now()->subMonths($i)->startOfMonth())->reverse();

        $chart_labels = $months->map(fn ($m) => $m->translatedFormat('M'));

        // 🔹 Grouping data langsung dari koleksi transaksi
        $chart_income = $months->map(function ($month) use ($transactions) {
            return $transactions
                ->where('type', 'income')
                ->filter(fn ($trx) => Carbon::parse($trx->date)->isSameMonth($month))
                ->sum('amount');
        });

        $chart_expense = $months->map(function ($month) use ($transactions) {
            return $transactions
                ->where('type', 'expense')
                ->filter(fn ($trx) => Carbon::parse($trx->date)->isSameMonth($month))
                ->sum('amount');
        });

        return view('pages.dashboard', [
            'total_balance' => $total_balance,
            'income_this_month' => $income_this_month,
            'expense_this_month' => $expense_this_month,
            'recent_transactions' => $recent_transactions,
            'chart_labels' => $chart_labels->values()->toArray(),
            'chart_income' => $chart_income->values()->toArray(),
            'chart_expense' => $chart_expense->values()->toArray(),
        ]);
    }
}
