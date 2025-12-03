<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Order_item;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->with('orderItems.product')->orderByDesc('created_at')->get();

        return view('product.order', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
    {
        $validatedData = $request->validate([
            'product_id' => 'required|exists:products,id',
            'user_id' => 'required|exists:users,id',
            'quantity' => 'required|numeric|min:1',
        ]);

        $order = Order::create([
            'code' => 'ORD-' . strtoupper(Str::random(6)),
            'user_id' => Auth::id(),
        ]);

        try {
            $product = Product::findOrFail($validatedData['product_id']);

            Order_item::create([
                'order_id' => $order->id,
                'product_id' => $validatedData['product_id'],
                'quantity' => $validatedData['quantity'],
                'price' => $product->price_product,
            ]);

        } catch (\Exception $e) {
            $order->delete();
            return redirect()->back()->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }

        return redirect()->route('orders.index')->with('success', 'Transaksi berhasil dibuat!');

    }
    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
