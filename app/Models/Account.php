<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Account extends Model
{
    protected $fillable = [
        'name',
        'user_id',
        'account_type_id',
        'is_credit_card',
        'billing_date',
    ];


    public function accountType(): BelongsTo
    {
        return $this->belongsTo(AccountType::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
