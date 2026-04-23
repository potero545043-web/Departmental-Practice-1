<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_borrow_transaction')->withTimestamps();
    }

    public function penalty()
    {
        return $this->hasOne(Penalty::class);
    }

    public function getStatusLabelAttribute()
    {
        if ($this->return_date) {
            return $this->return_date->greaterThan($this->due_date) ? 'Overdue' : 'Returned';
        }

        return $this->due_date->isPast() ? 'Overdue' : 'Borrowed';
    }
}
