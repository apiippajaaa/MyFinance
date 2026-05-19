<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $account = Account::where('user_id', Auth::id())->get();

        return view('pages.account.index', compact('account'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.account.partials.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['balance'] = 0;

        Account::create($validated);

        return redirect()->route('accounts.index')->with('success', 'Akun berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Account $account)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Account $account)
    {

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($account->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit akun ini.');
        }

        return view('pages.account.partials.edit', compact('account'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Account $account)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($account->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah akun ini.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $account->update($validated);

        return redirect()->route('accounts.index')->with('success', 'Akun berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Account $account)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($account->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus akun ini.');
        }
        if ($account->balance > 0) {
            return redirect()
                ->route('accounts.index')
                ->with('error', 'Akun tidak dapat dihapus karena masih memiliki saldo. Silakan kosongkan saldo terlebih dahulu melalui menu transaksi.');
        }
        $account->delete();

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Akun berhasil dihapus!');
    }
}
