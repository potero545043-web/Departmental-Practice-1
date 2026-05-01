<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        return view('payments.index', [
            'payments' => Payment::with('order.customer')->orderByDesc('created_at')->get(),
        ]);
    }

    public function create()
    {
        return view('payments.create', [
            'orders' => Order::with('customer')->where('status', '!=', 'Paid')->orderByDesc('created_at')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'nullable|string|max:255',
            'paid' => 'sometimes|boolean',
        ]);

        $payment = Payment::create([
            'order_id' => $data['order_id'],
            'amount' => $data['amount'],
            'method' => $data['method'] ?? 'Cash',
            'paid' => $request->boolean('paid'),
        ]);

        if ($payment->paid) {
            $payment->order->update(['status' => 'Paid']);
        }

        return redirect()->route('payments.index')->with('success', 'Payment transaction recorded successfully.');
    }

    public function update(Payment $payment)
    {
        $payment->update(['paid' => ! $payment->paid]);
        $payment->refresh();

        $payment->order->update([
            'status' => $payment->order->payments()->where('paid', true)->exists() ? 'Paid' : 'Unpaid',
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment status updated successfully.');
    }
}
