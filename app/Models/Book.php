<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'category',
        'copies_available',
    ];

    public function borrowTransactions()
    {
        return $this->belongsToMany(BorrowTransaction::class, 'book_borrow_transaction')->withTimestamps();
    }
}
