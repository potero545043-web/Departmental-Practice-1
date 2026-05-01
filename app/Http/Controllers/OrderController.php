<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\RiceProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return view('orders.index', [
            'orders' => Order::with(['customer', 'riceProducts'])->orderByDesc('created_at')->get(),
        ]);
    }

    public function create()
    {
        return view('orders.create', [
            'customers' => Customer::orderBy('name')->get(),
            'riceProducts' => RiceProduct::where('stock_quantity', '>', 0)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'products' => 'required|array|min:1',
            'products.*' => 'required|exists:rice_products,id',
            'quantities' => 'required|array',
            'quantities.*' => 'nullable|numeric|min:0.1',
        ]);

        $productIds = $request->input('products');
        $quantities = $request->input('quantities');

        $products = RiceProduct::whereIn('id', $productIds)->get()->keyBy('id');

        $orderTotal = 0;

        foreach ($productIds as $productId) {
            $quantity = floatval($quantities[$productId] ?? 0);
            $product = $products->get($productId);

            if (! $product) {
                return back()->withErrors(['products' => 'Invalid rice product selected.'])->withInput();
            }

            if ($quantity <= 0) {
                return back()->withErrors(['quantities.' . $productId => 'Quantity must be at least 0.1 kg.'])->withInput();
            }

            if ($product->stock_quantity < $quantity) {
                return back()->withErrors(['quantities.' . $productId => "Only {$product->stock_quantity} kg available for {$product->name}."])->withInput();
            }

            $orderTotal += $quantity * $product->price_per_kg;
        }

        DB::transaction(function () use ($request, $products, $productIds, $quantities, &$orderTotal, &$order) {
            $order = Order::create([
                'customer_id' => $request->customer_id,
                'total_amount' => $orderTotal,
                'status' => 'Unpaid',
            ]);

            $attachData = [];

            foreach ($productIds as $productId) {
                $quantity = floatval($quantities[$productId]);
                $product = $products->get($productId);
                $lineTotal = $quantity * $product->price_per_kg;

                $attachData[$productId] = [
                    'quantity' => $quantity,
                    'price_per_kg' => $product->price_per_kg,
                    'line_total' => $lineTotal,
                ];

                $product->decrement('stock_quantity', $quantity);
            }

            $order->riceProducts()->attach($attachData);
        });

        return redirect()->route('orders.index')->with('success', 'Order saved successfully.');
    }

    public function show(Order $order)
    {
        return view('orders.show', [
            'order' => $order->load(['customer', 'riceProducts']),
        ]);
    }
}
