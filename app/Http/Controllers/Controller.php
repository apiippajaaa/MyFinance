<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

abstract class Controller
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Pastikan user yang sedang login adalah pemilik data.
     * 
     * @param  mixed  $model
     * @param  string  $column
     * @return void
     */
    protected function ensureOwner($model, $column = 'user_id')
    {
        $user = Auth::user();

        if (!$user) {
            abort(403, 'Anda harus login untuk mengakses halaman ini.');
        }

        if ($model->{$column} !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses data ini.');
        }
    }
}
