<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penalty extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrow_transaction_id',
        'amount',
        'paid',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid' => 'boolean',
    ];

    public function borrowTransaction()
    {
        return $this->belongsTo(BorrowTransaction::class);
    }
}
