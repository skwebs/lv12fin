<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'debited_account_id',
        'credited_account_id',
        'category_id',
        'amount',
        'date',
        'time',
        'settlement_date',
        'description',
    ];

    public function debitedAccount()
    {
        return $this->belongsTo(Account::class, 'debited_account_id');
    }

    public function creditedAccount()
    {
        return $this->belongsTo(Account::class, 'credited_account_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
