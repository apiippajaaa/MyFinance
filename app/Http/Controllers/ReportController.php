<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Account;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\IncomeExport;

class ReportController extends Controller
{
    /**
     * Menampilkan laporan utama (summary + grafik)
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        if (!$user) abort(403);

        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());
        $accountId = $request->get('account_id');

        $query = $user->transactions()
            ->whereBetween('date', [$startDate, $endDate]);

        // Filter berdasarkan akun jika dipilih
        if ($accountId) {
            $query->where('account_id', $accountId);
        }

        $transactions = $query->get();

        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        // 🔹 Harian
        $dailyTrends = $transactions
            ->groupBy(fn ($trx) => \Carbon\Carbon::parse($trx->date)->format('d M'))
            ->map(fn ($group) => [
                'day' => $group->first()->date->format('d M'),
                'income' => $group->where('type', 'income')->sum('amount'),
                'expense' => $group->where('type', 'expense')->sum('amount'),
            ])
            ->values();

        // 🔹 Per kategori
        $categoryReport = $transactions
            ->where('type', 'expense')
            ->groupBy('category_id')
            ->map(fn ($group) => [
                'category' => $group->first()->category,
                'total' => $group->sum('amount'),
            ])
            ->values();

        // 🔹 Ambil 10 terbaru
        $latestIncome = $transactions->where('type', 'income')->sortByDesc('date')->take(10);
        $latestExpense = $transactions->where('type', 'expense')->sortByDesc('date')->take(10);
        $latestTransactions = $transactions->sortByDesc('date')->take(10);

        return view('pages.report.index', [
            'accounts' => $user->accounts,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'dailyTrends' => $dailyTrends,
            'categoryReport' => $categoryReport,
            'latestIncome' => $latestIncome,
            'latestExpense' => $latestExpense,
            'latestTransactions' => $latestTransactions,
        ]);
    }


    /**
     * Laporan per kategori (opsional, bisa dikembangkan)
     */
    public function category(Request $request)
    {
        $user = Auth::user();
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        $categories = Category::where('user_id', $user->id)->get();

        $data = $categories->map(function ($cat) use ($user, $startDate, $endDate) {
            $total = Transaction::where('user_id', $user->id)
                ->where('category_id', $cat->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->sum('amount');
            return [
                'category' => $cat->name,
                'type' => $cat->type,
                'total' => $total,
            ];
        });

        return view('reports.category', compact('startDate', 'endDate', 'data'));
    }

    /**
     * Laporan bulanan (opsional, untuk grafik tren)
     */
    public function monthly()
    {
        $user = Auth::user();

        $monthly = Transaction::where('user_id', $user->id)
            ->selectRaw('YEAR(date) as year, MONTH(date) as month, type, SUM(amount) as total')
            ->groupBy('year', 'month', 'type')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('reports.monthly', compact('monthly'));
    }



    public function income(Request $request)
    {
        $user = Auth::user();

        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        $transactions = Transaction::where('user_id', $user->id)
            ->where('type', 'income')
            ->whereBetween('date', [$startDate, $endDate])
            ->with(['account', 'category'])
            ->latest()
            ->paginate(20);

        $totalIncome = $transactions->sum('amount');

        return view('pages.report.income', compact('transactions', 'startDate', 'endDate', 'totalIncome'));
    }

    public function expense(Request $request)
    {
        $user = Auth::user();

        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        $transactions = Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereBetween('date', [$startDate, $endDate])
            ->with(['account', 'category'])
            ->latest()
            ->paginate(20);

        $totalExpense = $transactions->sum('amount');

        return view('pages.report.expense', compact('transactions', 'startDate', 'endDate', 'totalExpense'));
    }

    public function transactions(Request $request)
    {
        $user = Auth::user();

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // 🔹 Query dasar (tanpa pagination)
        $baseQuery = Transaction::where('user_id', $user->id)
            ->with(['account', 'category'])
            ->latest();

        // 🔹 Terapkan filter hanya jika user isi tanggal
        if ($startDate && $endDate) {
            $baseQuery->whereBetween('date', [$startDate, $endDate]);
        } elseif ($startDate) {
            $baseQuery->whereDate('date', '>=', $startDate);
        } elseif ($endDate) {
            $baseQuery->whereDate('date', '<=', $endDate);
        }

        // 🔹 Untuk pagination
        $transactions = (clone $baseQuery)->paginate(20);

        // 🔹 Untuk total seluruh data (tanpa batas pagination)
        $totalData = (clone $baseQuery)->count();

        // 🔹 Untuk total jumlah uang
        $totalAmount = (clone $baseQuery)->sum('amount');

        return view('pages.report.transaction', [
            'transactions' => $transactions,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'total' => $totalData,
            'totalAmount' => $totalAmount,
        ]);
    }
}
