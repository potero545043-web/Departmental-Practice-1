<?php

namespace App\Http\Controllers;

use App\Models\RiceProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiceProductController extends Controller
{
    public function index()
    {
        return view('rice-products.index', [
            'riceProducts' => RiceProduct::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('rice-products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        RiceProduct::create($data);

        return redirect()->route('rice-products.index')->with('success', 'Rice product added successfully.');
    }

    public function edit(RiceProduct $riceProduct)
    {
        return view('rice-products.edit', compact('riceProduct'));
    }

    public function update(Request $request, RiceProduct $riceProduct)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        $riceProduct->update($data);

        return redirect()->route('rice-products.index')->with('success', 'Rice product updated successfully.');
    }

    public function destroy(RiceProduct $riceProduct)
    {
        DB::transaction(function () use ($riceProduct) {
            $riceProduct->orders()->detach();
            $riceProduct->delete();
        });

        return redirect()->route('rice-products.index')->with('success', 'Rice product deleted successfully.');
    }
}
