<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check() ? redirect('/dashboard') : redirect('/login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('accounts', AccountController::class);
    Route::resource('categories', CategoryController::class);

    Route::resource('transactions', TransactionsController::class);

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/category', [ReportController::class, 'category'])->name('reports.category');
    Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');

    Route::get('/reports/income', [ReportController::class, 'income'])->name('reports.income');
    Route::get('/reports/expense', [ReportController::class, 'expense'])->name('reports.expense');
    Route::get('/reports/transaction', [ReportController::class, 'transactions'])->name('reports.transactions');

    Route::get('/laporan/pemasukan/export-excel', [ExportController::class, 'incomeExportExcel'])->name('income.export.excel');
    Route::get('/laporan/pemasukan/export-pdf', [ExportController::class, 'incomeExportPdf'])->name('income.export.pdf');
    Route::get('/laporan/pengeluaran/export-excel', [ExportController::class, 'expenseExportExcel'])->name('expense.export.excel');
    Route::get('/laporan/pengeluaran/export-pdf', [ExportController::class, 'expenseExportPdf'])->name('expense.export.pdf');
    Route::get('/laporan/transaksi/export-excel', [ExportController::class, 'transactionExportExcel'])->name('transaction.export.excel');
    Route::get('/laporan/transaksi/export-pdf', [ExportController::class, 'transactionExportPdf'])->name('transaction.export.pdf');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.update-photo');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.delete-photo');
});

require __DIR__ . '/auth.php';
