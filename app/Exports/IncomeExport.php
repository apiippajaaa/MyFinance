<?php

namespace App\Exports;

use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;

class IncomeExport implements FromView
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $query = Transaction::with(['account', 'category'])
            ->where('type', 'income');

        if ($this->request->filled('start_date')) {
            $query->whereDate('date', '>=', $this->request->start_date);
        }

        if ($this->request->filled('end_date')) {
            $query->whereDate('date', '<=', $this->request->end_date);
        }

        $transactions = $query->orderBy('id', 'desc')->get();
        $totalIncome = $transactions->sum('amount');

        return view('pages.exports.income_excel', compact('transactions', 'totalIncome'));
    }
}
