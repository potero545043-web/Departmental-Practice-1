<?php

namespace App\Http\Controllers;

use App\Models\Penalty;
use Illuminate\Http\Request;

class PenaltyController extends Controller
{
    public function index()
    {
        return view('penalties.index', [
            'penalties' => Penalty::with(['borrowTransaction.member'])->orderByDesc('created_at')->get(),
        ]);
    }

    public function update(Request $request, Penalty $penalty)
    {
        $penalty->update([
            'paid' => $request->boolean('paid'),
        ]);

        return back()->with('success', 'Penalty payment status updated.');
    }
}
