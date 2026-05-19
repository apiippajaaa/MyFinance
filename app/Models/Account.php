<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'balance',
        'description',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function outgoingTransfers()
    {
        return $this->hasMany(Transaction::class, 'account_id')->where('type', 'transfer');
    }

    public function incomingTransfers()
    {
        return $this->hasMany(Transaction::class, 'related_account_id')->where('type', 'transfer');
    }

    public function balances()
    {
        return $this->hasMany(AccountBalance::class);
    }
}
