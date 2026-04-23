<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BorrowTransaction;
use App\Models\Member;
use App\Models\Penalty;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'books' => Book::count(),
            'members' => Member::count(),
            'borrows' => BorrowTransaction::count(),
            'penalties' => Penalty::count(),
        ]);
    }
}
