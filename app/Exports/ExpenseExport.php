<?php

namespace App\Exports;

use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ExpenseExport implements FromView
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $query = Transaction::with(['account', 'category'])
            ->where('type', 'expense');

        if ($this->request->filled('start_date')) {
            $query->whereDate('date', '>=', $this->request->start_date);
        }

        if ($this->request->filled('end_date')) {
            $query->whereDate('date', '<=', $this->request->end_date);
        }

        $transactions = $query->orderBy('id', 'desc')->get();
        $totalExpense = $transactions->sum('amount');

        return view('pages.exports.expense_excel', [
            'transactions' => $transactions,
            'totalExpense' => $totalExpense,
            'startDate' => $this->request->start_date,
            'endDate' => $this->request->end_date,
        ]);
    }
}
