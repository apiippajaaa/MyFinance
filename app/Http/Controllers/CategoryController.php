<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::whereNull('user_id')
            ->orWhere('user_id', Auth::id())
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('pages.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.category.partials.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => [
                'required',
                'string',
                'max:100',
                function ($attribute, $value, $fail) use ($request) {
                    $userId = Auth::id();

                    $exists = \App\Models\Category::where('name', $value)
                        ->where('type', $request->type)
                        ->where(function ($q) use ($userId) {
                            $q->whereNull('user_id') // kategori global
                                ->orWhere('user_id', $userId); // kategori milik user
                        })
                        ->exists();

                    if ($exists) {
                        $fail('Kategori dengan nama dan tipe tersebut sudah ada.');
                    }
                },
            ],
            'type'  => 'required|in:income,expense',
            'color' => 'nullable|string|max:7', // hex color
            'icon'  => 'nullable|string|max:50',
        ]);

        $validated['user_id'] = Auth::id();

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori baru berhasil ditambahkan.');
    }



    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        // Pastikan kategori milik user
        if ($category->user_id !== Auth::id()) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori global tidak bisa diedit.');
        }

        return view('pages.category.partials.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        // Cegah edit kategori global
        if ($category->user_id !== Auth::id()) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori global tidak bisa diedit.');
        }

        $validated = $request->validate([
            'name'  => [
                'required',
                'string',
                'max:100',
                function ($attribute, $value, $fail) use ($request, $category) {
                    $userId = Auth::id();

                    // Cek apakah ada kategori lain dengan nama dan tipe sama
                    $exists = \App\Models\Category::where('name', $value)
                        ->where('type', $request->type)
                        ->where(function ($q) use ($userId) {
                            $q->whereNull('user_id')
                                ->orWhere('user_id', $userId);
                        })
                        ->where('id', '!=', $category->id) // abaikan kategori yang sedang diedit
                        ->exists();

                    if ($exists) {
                        $fail('Kategori dengan nama dan tipe tersebut sudah ada.');
                    }
                },
            ],
            'type'  => 'required|in:income,expense',
            'color' => 'nullable|string|max:7',
            'icon'  => 'nullable|string|max:50',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        if ($category->user_id !== Auth::id()) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori global tidak bisa dihapus.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
