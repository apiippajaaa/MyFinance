<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionsController extends Controller
{
    /**
     * Tampilkan daftar transaksi
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Transaction::where('user_id', $user->id);

        if ($request->filled('account_id')) {
            $query->where('account_id', $request->account_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        $transactions = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $accounts = Account::where('user_id', $user->id)->get();

        return view('pages.transaction.index', compact('transactions', 'accounts'));
    }




    /**
     * Form tambah transaksi baru
     */
    public function create()
    {
        $accounts = Account::where('user_id', Auth::id())->get();
        $categories = Category::where(function ($query) {
            $query->where('user_id', Auth::id())
                ->orWhereNull('user_id');
        })->get();

        return view('pages.transaction.partials.create', compact('accounts', 'categories'));
    }

    /**
     * Simpan transaksi baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'type' => 'required|in:income,expense,transfer',
            'related_account_id' => 'nullable|required_if:type,transfer|different:account_id|exists:accounts,id',

            'category_id' => 'nullable',
            'custom_category_name' => 'nullable|string|max:100',

            'date' => 'required|date',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        $validated['user_id'] = Auth::id();

        /*
    |--------------------------------------------------------------------------
    | VALIDASI & NORMALISASI KATEGORI
    |--------------------------------------------------------------------------
    | - Boleh kategori global (user_id NULL)
    | - Boleh kategori pribadi user
    | - Tidak boleh kategori user lain
    | - Type kategori harus sesuai transaksi
    */

        $category = null;

        if (is_numeric($request->category_id)) {
            $category = Category::where('id', $request->category_id)
                ->where(function ($q) {
                    $q->whereNull('user_id')
                        ->orWhere('user_id', Auth::id());
                })
                ->first();

            if (!$category) {
                return back()->with('error', 'Kategori tidak ditemukan.');
            }

            if ($category->type !== $request->type) {
                return back()->with('error', 'Kategori tidak sesuai dengan jenis transaksi.');
            }
        }

        if ($validated['type'] === 'transfer') {
            $validated['category_id'] = null;
            $validated['custom_category_name'] = 'Transfer';
        } elseif ($request->category_id === 'other') {
            if (!$request->filled('custom_category_name')) {
                return back()->with('error', 'Nama kategori wajib diisi.');
            }

            $validated['category_id'] = null;
        } elseif ($category) {
            // kategori numeric valid
            $validated['custom_category_name'] = $category->name;
        }

        /*
    |--------------------------------------------------------------------------
    | CEK SALDO
    |--------------------------------------------------------------------------
    */

        $account = Account::findOrFail($validated['account_id']);

        if (
            in_array($validated['type'], ['expense', 'transfer']) &&
            $account->balance < $validated['amount']
        ) {
            $amountFormatted  = number_format($validated['amount'], 0, ',', '.');
            $balanceFormatted = number_format($account->balance, 0, ',', '.');

            $message = "Saldo tidak cukup! ";

            if ($validated['type'] === 'expense') {
                $message .= "Anda mencoba pengeluaran Rp {$amountFormatted} dari akun '{$account->name}' ";
            } else {
                $related = Account::findOrFail($validated['related_account_id']);
                $message .= "Anda mencoba transfer Rp {$amountFormatted} dari '{$account->name}' ke '{$related->name}' ";
            }

            $message .= "dengan saldo saat ini Rp {$balanceFormatted}.";

            return back()->with('error', $message);
        }

        /*
    |--------------------------------------------------------------------------
    | SIMPAN TRANSAKSI & UPDATE SALDO
    |--------------------------------------------------------------------------
    */

        DB::transaction(function () use ($validated, $account) {
            Transaction::create($validated);

            match ($validated['type']) {
                'income'   => $account->increment('balance', $validated['amount']),
                'expense'  => $account->decrement('balance', $validated['amount']),
                'transfer' => tap(
                    Account::findOrFail($validated['related_account_id']),
                    fn ($related) => [
                        $account->decrement('balance', $validated['amount']),
                        $related->increment('balance', $validated['amount']),
                    ]
                ),
            };
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }




    /**
     * Form edit transaksi
     */
    public function edit(Transaction $transaction)
    {
        $this->ensureOwner($transaction);

        $accounts = Account::where('user_id', Auth::id())->get();
        $categories = Category::where(function ($query) {
            $query->where('user_id', Auth::id())
                ->orWhereNull('user_id');
        })->get();

        return view('pages.transaction.partials.edit', compact('transaction', 'accounts', 'categories'));
    }

    /**
     * Update transaksi
     */
    public function update(Request $request, Transaction $transaction)
    {
        $this->ensureOwner($transaction);

        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'type' => 'required|in:income,expense,transfer',
            'related_account_id' => 'nullable|required_if:type,transfer|different:account_id|exists:accounts,id',
            'category_id' => 'nullable',
            'custom_category' => 'nullable|string|max:100',
            'date' => 'required|date',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        $validated['user_id'] = auth()->id();

        // 🧩 Tangani kategori
        if ($request->type === 'transfer') {
            $validated['category_id'] = null;
            $validated['custom_category_name'] = 'Transfer';
        } elseif ($request->category_id === 'other' && $request->filled('custom_category')) {
            $validated['category_id'] = null;
            $validated['custom_category_name'] = $request->custom_category;
        } elseif (is_numeric($request->category_id)) {
            $category = Category::find($request->category_id);
            $validated['category_id'] = $category->id;
            $validated['custom_category_name'] = $category?->name;
        }

        DB::transaction(function () use ($transaction, $validated) {
            // rollback saldo lama
            $oldAccount = Account::find($transaction->account_id);
            $oldRelated = Account::find($transaction->related_account_id);
            $amount = $transaction->amount;

            switch ($transaction->type) {
                case 'income':
                    $oldAccount->decrement('balance', $amount);
                    break;
                case 'expense':
                    $oldAccount->increment('balance', $amount);
                    break;
                case 'transfer':
                    $oldAccount->increment('balance', $amount);
                    if ($oldRelated) $oldRelated->decrement('balance', $amount);
                    break;
            }

            // update transaksi
            $transaction->update($validated);

            $account = Account::find($validated['account_id']);

            switch ($validated['type']) {
                case 'income':
                    $account->increment('balance', $validated['amount']);
                    break;
                case 'expense':
                    if ($account->balance < $validated['amount']) {
                        throw new \Exception("Saldo tidak cukup untuk pengeluaran. Saldo saat ini: Rp " . number_format($account->balance, 0, ',', '.'));
                    }
                    $account->decrement('balance', $validated['amount']);
                    break;
                case 'transfer':
                    $related = Account::find($validated['related_account_id']);
                    if ($account->balance < $validated['amount']) {
                        throw new \Exception("Saldo tidak cukup untuk transfer dari '{$account->name}' ke '{$related->name}'. Saldo saat ini: Rp " . number_format($account->balance, 0, ',', '.'));
                    }
                    $account->decrement('balance', $validated['amount']);
                    $related->increment('balance', $validated['amount']);
                    break;
            }
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }




    /**
     * Hapus transaksi
     */
    public function destroy(Transaction $transaction)
    {
        $this->ensureOwner($transaction);

        DB::transaction(function () use ($transaction) {
            $account = Account::find($transaction->account_id);
            $related = Account::find($transaction->related_account_id);
            $amount = $transaction->amount;

            switch ($transaction->type) {
                case 'income':
                    $account->decrement('balance', $amount);
                    break;
                case 'expense':
                    $account->increment('balance', $amount);
                    break;
                case 'transfer':
                    $account->increment('balance', $amount);
                    if ($related) $related->decrement('balance', $amount);
                    break;
            }

            $transaction->delete();
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
