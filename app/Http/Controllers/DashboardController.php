<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Models\RiceProduct;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'riceProducts' => RiceProduct::count(),
            'customers' => Customer::count(),
            'orders' => Order::count(),
            'payments' => Payment::count(),
        ]);
    }
}
