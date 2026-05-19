<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\IncomeExport;
use App\Exports\ExpenseExport;
use App\Exports\TransactionExport;
use App\Models\Transaction;

class ExportController extends Controller
{
    // EXPORT PEMASUKAN
    public function incomeExportExcel(Request $request)
    {
        $fileName = 'laporan_pemasukan_' . now()->format('Y-m-d_His') . '.xlsx';
        return Excel::download(new IncomeExport($request), $fileName);
    }

    public function incomeExportPdf(Request $request)
    {
        $query = \App\Models\Transaction::with(['account', 'category'])
            ->where('type', 'income');

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        $transactions = $query->orderBy('id', 'desc')->get();
        $totalIncome = $transactions->sum('amount');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pages.exports.income_pdf', compact(
            'transactions',
            'totalIncome',
            'startDate',
            'endDate'
        ));

        return $pdf->download('laporan_pemasukan_' . now()->format('Y-m-d_His') . '.pdf');
    }

    // EXPORT PENGELUARAN
    public function expenseExportExcel(Request $request)
    {
        $fileName = 'laporan_pengeluaran_' . now()->format('Y-m-d_His') . '.xlsx';
        return Excel::download(new ExpenseExport($request), $fileName);
    }

    public function expenseExportPdf(Request $request)
    {
        $query = Transaction::with(['account', 'category'])
            ->where('type', 'expense'); // bedanya ini expense

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        $transactions = $query->orderBy('id', 'desc')->get();
        $totalExpense = $transactions->sum('amount');

        $pdf = Pdf::loadView('pages.exports.expense_pdf', compact(
            'transactions',
            'totalExpense',
            'startDate',
            'endDate'
        ));

        return $pdf->download('laporan_pengeluaran_' . now()->format('Y-m-d_His') . '.pdf');
    }

    // EXPORT TRANSAKSI
    public function transactionExportExcel(Request $request)
    {
        $fileName = 'laporan_transaksi_' . now()->format('Y-m-d_His') . '.xlsx';
        return Excel::download(new TransactionExport($request), $fileName);
    }

    public function transactionExportPdf(Request $request)
    {
        $query = Transaction::with(['account', 'category']);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        if ($request->filled('start_date')) $query->whereDate('date', '>=', $startDate);
        if ($request->filled('end_date')) $query->whereDate('date', '<=', $endDate);

        $transactions = $query->latest('date')->get();
        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $pdf = Pdf::loadView('pages.exports.transaction_pdf', compact(
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance',
            'startDate',
            'endDate'
        ));

        return $pdf->download('laporan_transaksi_' . now()->format('Y-m-d_His') . '.pdf');
    }
}
